<?php

namespace App\Console\Commands;

use App\Enums\SocialPostStatus;
use App\Enums\SocialPostType;
use App\Models\SocialPost;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Load a content calendar (social/schedule/posts.json) into Admin › Instagram.
 *
 *   php artisan social:import ~/repositories/cucikarpet.co/social/schedule/posts.json            (drafts, to review)
 *   php artisan social:import ~/repositories/cucikarpet.co/social/schedule/posts.json --schedule (goes out on time)
 *
 * Each post is matched by its title, so running it again skips posts already there, except
 * that --schedule turns drafts it imported earlier into scheduled posts.
 * A time already in the past, or no time at all, stays a draft. The `social:publish`
 * cron then publishes scheduled posts when their time comes.
 */
class SocialImport extends Command
{
    protected $signature = 'social:import {manifest : path to posts.json}
        {--schedule : schedule posts that have a time (otherwise everything comes in as a draft)}
        {--dry-run : check the files and show what would happen, without saving anything}';

    protected $description = 'Import a content calendar (posts.json) into Admin › Instagram';

    public function handle(): int
    {
        $manifest = (string) $this->argument('manifest');
        $data = is_file($manifest) ? json_decode((string) file_get_contents($manifest), true) : null;
        if (! is_array($data) || ! is_array($data['posts'] ?? null)) {
            $this->error("Not a posts.json: {$manifest}");

            return self::FAILURE;
        }
        $root = realpath(dirname($manifest).'/'.($data['root'] ?? '.')) ?: dirname($manifest);
        $tz = $data['timezone'] ?? 'Asia/Kuala_Lumpur';

        // First check every post, then save: a mistake in post 20 must not leave posts 1–19 imported.
        foreach ($data['posts'] as $i => $post) {
            try {
                $this->importOne($post, $root, $tz, save: false);
            } catch (RuntimeException $e) {
                $this->error('#'.($i + 1).' '.($post['title'] ?? '?').': '.$e->getMessage());

                return self::FAILURE;
            }
        }

        $rows = [];
        $counts = ['scheduled' => 0, 'draft' => 0, 'skipped' => 0];
        foreach ($data['posts'] as $post) {
            [$status, $note] = $this->importOne($post, $root, $tz, save: ! $this->option('dry-run'));
            $counts[$status]++;
            $rows[] = [$post['at'] ?? '—', $post['type'], $post['title'], $status.($note ? " ({$note})" : '')];
        }

        $this->table(['Masa', 'Jenis', 'Tajuk', 'Hasil'], $rows);
        $this->info(($this->option('dry-run') ? '[dry run] ' : '')
            ."{$counts['scheduled']} dijadual, {$counts['draft']} draf, {$counts['skipped']} sudah ada.");

        return self::SUCCESS;
    }

    /** @return array{0: string, 1: ?string} [scheduled|draft|skipped, note] */
    private function importOne(array $post, string $root, string $tz, bool $save): array
    {
        $title = trim((string) ($post['title'] ?? ''));
        $type = SocialPostType::tryFrom((string) ($post['type'] ?? ''));
        if ($title === '' || ! $type) {
            throw new RuntimeException('needs a title and a type (feed, carousel, reel, story)');
        }

        $files = array_map(fn ($m) => $root.'/'.$m, (array) ($post['media'] ?? []));
        [$min, $max] = $type->fileCount();
        if (count($files) < $min || count($files) > $max) {
            throw new RuntimeException("{$type->getLabel()} takes {$min}–{$max} files, got ".count($files));
        }
        foreach ($files as $f) {
            if (! is_file($f)) {
                throw new RuntimeException("file not found: {$f}");
            }
            $mime = mime_content_type($f) ?: '';
            if (! in_array($mime, $type->accepts(), true)) {
                throw new RuntimeException("{$type->getLabel()} does not take {$mime}: {$f}");
            }
        }

        $caption = null;
        if ($type->hasCaption() && ! empty($post['caption'])) {
            $path = $root.'/'.$post['caption'];
            if (! is_file($path)) {
                throw new RuntimeException("caption not found: {$path}");
            }
            $caption = trim((string) file_get_contents($path));
            if (mb_strlen($caption) > 2200) {
                throw new RuntimeException('caption is over 2200 characters');
            }
        }

        $at = ! empty($post['at']) ? Carbon::parse($post['at'], $tz)->setTimezone(config('app.timezone')) : null;

        if ($existing = SocialPost::where('title', $title)->first()) {
            // A draft imported earlier and reviewed: --schedule now sends it out, at the time set in
            // the admin if someone changed it there, else the calendar's time.
            $when = $existing->scheduled_at ?? $at;
            if ($this->option('schedule') && $existing->status === SocialPostStatus::Draft && $when?->isFuture()) {
                if ($save) {
                    $existing->update(['status' => SocialPostStatus::Scheduled, 'scheduled_at' => $when]);
                }

                return ['scheduled', 'draf dijadualkan'];
            }

            return ['skipped', null];
        }

        $note = null;
        $status = SocialPostStatus::Draft;
        if ($this->option('schedule') && $at) {
            $at->isFuture() ? $status = SocialPostStatus::Scheduled : $note = 'masa sudah lepas';
        }

        if (! $save) {
            return [$status === SocialPostStatus::Scheduled ? 'scheduled' : 'draft', $note];
        }

        $key = preg_replace('/[^a-z0-9-]+/', '-', strtolower((string) ($post['key'] ?? $title)));
        $media = [];
        foreach ($files as $n => $f) {
            $media[] = Storage::disk('public')->putFileAs("social/import/{$key}", $f, sprintf('%02d-%s', $n + 1, basename($f)));
        }

        SocialPost::create([
            'title' => $title,
            'type' => $type,
            'caption' => $caption,
            'media' => $media,
            'scheduled_at' => $at,
            'status' => $status,
        ]);

        return [$status === SocialPostStatus::Scheduled ? 'scheduled' : 'draft', $note];
    }
}
