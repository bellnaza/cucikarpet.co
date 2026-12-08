<?php

namespace App\Services;

use App\Enums\SocialPostStatus;
use App\Enums\SocialPostType;
use App\Models\SocialPost;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Moves scheduled Instagram posts forward one step per run. Runs every minute from cron
 * (`social:publish`), which on cPanel may only live ~50 seconds, so it never waits for
 * Instagram: a video is sent on one run and published on a later one, once processed.
 *
 *   Scheduled ──send──▶ Publishing ──Instagram says FINISHED──▶ Published
 *        └──────────── a permanent error at any step ────────────▶ Failed
 */
class SocialPublisher
{
    public const MAX_ATTEMPTS = 3; // errors before a post stops as Failed

    public const PROCESSING_TIMEOUT_MINUTES = 30;

    public function __construct(private Instagram $ig) {}

    /** @return array{sent: int, published: int, failed: int} */
    public function tick(): array
    {
        $count = ['sent' => 0, 'published' => 0, 'failed' => 0];
        if (! $this->ig->configured()) {
            return $count;
        }

        // Posts already with Instagram first, then anything newly due (oldest first).
        $posts = SocialPost::where('status', SocialPostStatus::Publishing)->orderBy('id')->get()
            ->concat(SocialPost::due()->orderBy('scheduled_at')->limit(10)->get());

        foreach ($posts as $post) {
            $this->run($post);
            match ($post->status) {
                SocialPostStatus::Publishing => $count['sent']++,
                SocialPostStatus::Published => $count['published']++,
                SocialPostStatus::Failed => $count['failed']++,
                default => null,
            };
        }

        return $count;
    }

    /** One step for one post; also used by "Terbit sekarang". */
    public function run(SocialPost $post): void
    {
        try {
            if ($post->status === SocialPostStatus::Scheduled) {
                $this->send($post);
            }
            if ($post->status === SocialPostStatus::Publishing) {
                $this->advance($post); // images are usually FINISHED at once: publish on the same run
            }
        } catch (InstagramException $e) {
            $this->handleError($post, $e);
        } catch (RuntimeException $e) {  // our own checks (wrong files): never worth retrying
            $this->fail($post, $e->getMessage());
        }
    }

    private function send(SocialPost $post): void
    {
        $files = array_values($post->media ?? []);
        [$min, $max] = $post->type->fileCount();
        if (count($files) < $min || count($files) > $max) {
            throw new RuntimeException("{$post->type->getLabel()} perlu {$min}".($max > $min ? "–{$max}" : '').' fail, ada '.count($files).'.');
        }

        $caption = $post->type->hasCaption() ? (string) $post->caption : null;

        $container = match ($post->type) {
            SocialPostType::Feed => $this->ig->createContainer(['image_url' => $this->url($post, 0), 'caption' => $caption]),
            SocialPostType::Reel => $this->ig->createContainer([
                'media_type' => 'REELS', 'video_url' => $this->url($post, 0, video: true), 'caption' => $caption, 'share_to_feed' => 'true',
            ]),
            SocialPostType::Story => $this->ig->createContainer($this->isVideo($files[0])
                ? ['media_type' => 'STORIES', 'video_url' => $this->url($post, 0, video: true)]
                : ['media_type' => 'STORIES', 'image_url' => $this->url($post, 0)]),
            SocialPostType::Carousel => $this->ig->createContainer([
                'media_type' => 'CAROUSEL',
                'caption' => $caption,
                'children' => collect($files)->keys()->map(fn (int $i) => $this->ig->createContainer($this->isVideo($files[$i])
                    ? ['media_type' => 'VIDEO', 'video_url' => $this->url($post, $i, video: true), 'is_carousel_item' => 'true']
                    : ['image_url' => $this->url($post, $i), 'is_carousel_item' => 'true']))->implode(','),
            ]),
        };

        $post->fill([
            'status' => SocialPostStatus::Publishing, 'ig_container_id' => $container,
            'container_created_at' => now(), 'error' => null,
        ])->save();
    }

    private function advance(SocialPost $post): void
    {
        $status = $this->ig->containerStatus($post->ig_container_id);

        if ($status === 'FINISHED') {
            $mediaId = $this->ig->publish($post->ig_container_id);
            $this->published($post, $mediaId);
        } elseif ($status === 'PUBLISHED') {
            $this->published($post, $post->ig_media_id); // went out on a run that then died; don't post twice
        } elseif (in_array($status, ['ERROR', 'EXPIRED'], true)) {
            $this->fail($post, "Instagram tak dapat proses media ({$status}). Semak format fail: video MP4 H.264, gambar JPEG/PNG.");
        } elseif ($post->container_created_at?->lt(now()->subMinutes(self::PROCESSING_TIMEOUT_MINUTES))) {
            $this->fail($post, 'Instagram masih memproses media selepas '.self::PROCESSING_TIMEOUT_MINUTES.' minit.');
        }
        // else IN_PROGRESS: look again next minute
    }

    private function published(SocialPost $post, ?string $mediaId): void
    {
        $post->fill([
            'status' => SocialPostStatus::Published, 'ig_media_id' => $mediaId, 'published_at' => now(), 'error' => null,
            'permalink' => $mediaId ? $this->ig->permalink($mediaId) : null,
        ])->save();
    }

    private function handleError(SocialPost $post, InstagramException $e): void
    {
        Log::warning('Instagram publish error', ['post' => $post->id, 'http' => $e->httpStatus, 'code' => $e->metaCode, 'message' => $e->getMessage()]);

        $post->attempts++; // every error counts, at any step, so a post can never retry forever
        if ($this->isTemporary($e) && $post->attempts < self::MAX_ATTEMPTS) {
            // Leave the status as it is (Scheduled or Publishing): the next run tries this step again.
            $post->fill(['error' => 'Cuba lagi: '.$e->getMessage()])->save();

            return;
        }
        $this->fail($post, $e->getMessage());
    }

    /**
     * Is this error worth trying again on the next run, or should the post stop as Failed
     * so the admin sees it? Retrying a permanent error wastes the publishing limit and hides
     * the problem; failing a temporary one means a post someone counted on never goes out.
     */
    private function isTemporary(InstagramException $e): bool
    {
        return $e->httpStatus === 0                       // no reply: network dropped or timed out
            || $e->httpStatus >= 500                      // Meta's servers having trouble
            || in_array($e->metaCode, [2, 4, 32], true)   // service unavailable, rate limits
            || $e->transient;                             // Meta itself says try again
    }

    private function fail(SocialPost $post, string $message): void
    {
        $post->fill(['status' => SocialPostStatus::Failed, 'error' => $message])->save();
    }

    private function isVideo(string $path): bool
    {
        return in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['mp4', 'mov'], true);
    }

    /** Public URL Instagram downloads the file from. PNG images become JPEG first: Instagram only takes JPEG. */
    private function url(SocialPost $post, int $i, bool $video = false): string
    {
        $disk = Storage::disk('public');
        $path = $post->media[$i];
        if (! $disk->exists($path)) {
            throw new RuntimeException("Fail tiada: {$path}");
        }
        if ($video !== $this->isVideo($path)) {
            throw new RuntimeException($video ? "{$post->type->getLabel()} perlukan video MP4: {$path}" : "Perlukan gambar, bukan video: {$path}");
        }
        if (! $video && ! in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['jpg', 'jpeg'], true)) {
            $path = $this->toJpeg($disk->path($path), "social/jpeg/{$post->id}-{$i}.jpg");
        }

        return $disk->url($path);
    }

    private function toJpeg(string $source, string $target): string
    {
        $img = @imagecreatefromstring((string) file_get_contents($source));
        if (! $img) {
            throw new RuntimeException('Gambar tak dapat dibaca: '.basename($source));
        }
        // Transparent PNG areas would turn black in JPEG: lay the image on white.
        $out = imagecreatetruecolor(imagesx($img), imagesy($img));
        imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
        imagecopy($out, $img, 0, 0, 0, 0, imagesx($img), imagesy($img));

        $disk = Storage::disk('public');
        $disk->makeDirectory(dirname($target));
        imagejpeg($out, $disk->path($target), 92);

        return $target;
    }
}
