<?php

namespace Tests\Feature;

use App\Enums\SocialPostStatus;
use App\Enums\SocialPostType;
use App\Enums\UserRole;
use App\Models\SocialPost;
use App\Services\SocialPublisher;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class SocialPublishTest extends CkTestCase
{
    private const API = 'https://graph.facebook.com/v23.0/';

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        config(['services.instagram' => ['user_id' => '1784', 'access_token' => 'test-token', 'graph_version' => 'v23.0']]);
    }

    private function file(string $name): string
    {
        $path = 'social/'.$name;
        str_ends_with($name, '.mp4')
            ? Storage::disk('public')->put($path, 'not really a video')
            : Storage::disk('public')->putFileAs('social', UploadedFile::fake()->image($name, 1080, 1350), $name);

        return $path;
    }

    private function socialPost(SocialPostType $type, array $files, array $extra = []): SocialPost
    {
        return SocialPost::create([
            'title' => 'Ujian', 'type' => $type, 'caption' => 'Karpet 6 × 9 kaki, RM172.80.', 'media' => array_map(fn ($f) => $this->file($f), $files),
            'scheduled_at' => now()->subMinute(), 'status' => SocialPostStatus::Scheduled, ...$extra,
        ]);
    }

    /** Fake Meta: every container gets the next id; status replies come from $statuses in order. */
    private function fakeInstagram(array $statuses = ['FINISHED']): void
    {
        $n = 0;
        Http::fake([
            self::API.'1784/media' => function () use (&$n) { return Http::response(['id' => 'c'.++$n]); },
            self::API.'1784/media_publish' => Http::response(['id' => 'm1']),
            self::API.'m1*' => Http::response(['permalink' => 'https://www.instagram.com/p/abc/']),
            self::API.'c*' => Http::sequence(array_map(fn ($s) => ['status_code' => $s], $statuses)),
        ]);
    }

    public function test_a_feed_png_is_sent_as_jpeg_and_published_on_the_same_run(): void
    {
        $this->fakeInstagram();
        $post = $this->socialPost(SocialPostType::Feed, ['hero.png']);

        $this->assertSame(['sent' => 0, 'published' => 1, 'failed' => 0], app(SocialPublisher::class)->tick());

        $post->refresh();
        $this->assertSame(SocialPostStatus::Published, $post->status);
        $this->assertSame('m1', $post->ig_media_id);
        $this->assertSame('https://www.instagram.com/p/abc/', $post->permalink);
        Storage::disk('public')->assertExists("social/jpeg/{$post->id}-0.jpg");
        Http::assertSent(fn (Request $r) => $r->url() === self::API.'1784/media'
            && str_ends_with($r['image_url'], "/storage/social/jpeg/{$post->id}-0.jpg")
            && $r['caption'] === 'Karpet 6 × 9 kaki, RM172.80.'
            && $r->hasHeader('Authorization', 'Bearer test-token'));
    }

    public function test_a_reel_waits_for_instagram_to_process_the_video(): void
    {
        $this->fakeInstagram(['IN_PROGRESS', 'FINISHED']);
        $post = $this->socialPost(SocialPostType::Reel, ['ukur.mp4']);
        $publisher = app(SocialPublisher::class);

        $publisher->tick();
        $this->assertSame(SocialPostStatus::Publishing, $post->refresh()->status);
        Http::assertSent(fn (Request $r) => ($r['media_type'] ?? null) === 'REELS' && $r['share_to_feed'] === 'true');
        Http::assertNotSent(fn (Request $r) => str_ends_with($r->url(), 'media_publish'));

        $publisher->tick(); // next minute: Instagram is done
        $this->assertSame(SocialPostStatus::Published, $post->refresh()->status);
        Http::assertSentCount(5); // create, status, status, publish, permalink
    }

    public function test_a_carousel_sends_each_slide_in_order_then_the_album(): void
    {
        $this->fakeInstagram();
        $post = $this->socialPost(SocialPostType::Carousel, ['01.png', '02.png', '03.png']);

        app(SocialPublisher::class)->tick();

        $this->assertSame(SocialPostStatus::Published, $post->refresh()->status);
        Http::assertSent(fn (Request $r) => ($r['media_type'] ?? null) === 'CAROUSEL' && $r['children'] === 'c1,c2,c3');
        Http::assertSent(fn (Request $r) => ($r['is_carousel_item'] ?? null) === 'true' && str_ends_with($r['image_url'] ?? '', "{$post->id}-2.jpg"));
    }

    public function test_a_story_is_sent_without_a_caption(): void
    {
        $this->fakeInstagram();
        $this->socialPost(SocialPostType::Story, ['story.png']);

        app(SocialPublisher::class)->tick();

        Http::assertSent(fn (Request $r) => ($r['media_type'] ?? null) === 'STORIES' && ! isset($r['caption']));
    }

    public function test_wrong_files_fail_before_calling_instagram(): void
    {
        $this->fakeInstagram();
        $one = $this->socialPost(SocialPostType::Carousel, ['only.png']);
        $video = $this->socialPost(SocialPostType::Feed, ['clip.mp4']);

        $this->assertSame(2, app(SocialPublisher::class)->tick()['failed']);

        $this->assertStringContainsString('perlu 2–10 fail', $one->refresh()->error);
        $this->assertStringContainsString('Perlukan gambar', $video->refresh()->error);
        Http::assertNothingSent();
    }

    public function test_media_instagram_cannot_process_fails(): void
    {
        $this->fakeInstagram(['ERROR']);
        $post = $this->socialPost(SocialPostType::Reel, ['bad.mp4']);

        app(SocialPublisher::class)->tick();

        $this->assertSame(SocialPostStatus::Failed, $post->refresh()->status);
        $this->assertStringContainsString('ERROR', $post->error);
    }

    public function test_a_bad_request_fails_with_metas_message(): void
    {
        Http::fake([self::API.'*' => Http::response(['error' => ['message' => 'Invalid parameter', 'code' => 100]], 400)]);
        $post = $this->socialPost(SocialPostType::Feed, ['hero.png']);

        app(SocialPublisher::class)->tick();

        $this->assertSame(SocialPostStatus::Failed, $post->refresh()->status);
        $this->assertSame('Instagram create container: Invalid parameter', $post->error);
    }

    public function test_drafts_future_posts_and_a_missing_token_do_nothing(): void
    {
        $this->fakeInstagram();
        $this->socialPost(SocialPostType::Feed, ['a.png'], ['status' => SocialPostStatus::Draft, 'scheduled_at' => null]);
        $this->socialPost(SocialPostType::Feed, ['b.png'], ['scheduled_at' => now()->addHour()]);
        app(SocialPublisher::class)->tick();
        Http::assertNothingSent();

        config(['services.instagram.access_token' => null]);
        $this->socialPost(SocialPostType::Feed, ['c.png']);
        app(SocialPublisher::class)->tick();
        Http::assertNothingSent();
    }

    public function test_a_server_error_is_retried_on_the_next_run(): void
    {
        Http::fake([
            self::API.'1784/media' => Http::sequence()->push(['error' => ['message' => 'Service unavailable']], 503)->push(['id' => 'c1']),
            self::API.'c1*' => Http::response(['status_code' => 'FINISHED']),
            self::API.'1784/media_publish' => Http::response(['id' => 'm1']),
            self::API.'m1*' => Http::response(['permalink' => 'https://www.instagram.com/p/abc/']),
        ]);
        $post = $this->socialPost(SocialPostType::Feed, ['hero.png']);
        $publisher = app(SocialPublisher::class);

        $publisher->tick();
        $post->refresh();
        $this->assertSame(SocialPostStatus::Scheduled, $post->status);
        $this->assertStringStartsWith('Cuba lagi:', $post->error);

        $publisher->tick();
        $this->assertSame(SocialPostStatus::Published, $post->refresh()->status);
        $this->assertNull($post->error);
    }

    public function test_no_reply_at_all_is_retried_not_crashed(): void
    {
        Http::fake([self::API.'*' => fn () => throw new ConnectionException('Connection timed out')]);
        $post = $this->socialPost(SocialPostType::Feed, ['hero.png']);

        app(SocialPublisher::class)->tick();

        $this->assertSame(SocialPostStatus::Scheduled, $post->refresh()->status);
        $this->assertStringContainsString('tiada jawapan', $post->error);
    }

    public function test_a_rate_limit_gives_up_after_three_errors(): void
    {
        Http::fake([self::API.'*' => Http::response(['error' => ['message' => 'Application request limit reached', 'code' => 4]], 400)]);
        $post = $this->socialPost(SocialPostType::Feed, ['hero.png']);
        $publisher = app(SocialPublisher::class);

        $publisher->tick();
        $publisher->tick();
        $this->assertSame(SocialPostStatus::Scheduled, $post->refresh()->status);

        $publisher->tick();
        $this->assertSame(SocialPostStatus::Failed, $post->refresh()->status);
        $this->assertSame(3, $post->attempts);
    }

    public function test_a_status_check_that_keeps_failing_cannot_retry_forever(): void
    {
        Http::fake([
            self::API.'1784/media' => Http::response(['id' => 'c1']),
            self::API.'c1*' => Http::response(['error' => ['message' => 'Internal error']], 500),
        ]);
        $post = $this->socialPost(SocialPostType::Reel, ['ukur.mp4']);
        $publisher = app(SocialPublisher::class);

        foreach (range(1, 5) as $run) {
            $publisher->tick();
        }

        $this->assertSame(SocialPostStatus::Failed, $post->refresh()->status);
        $this->assertSame(3, $post->attempts);
    }

    public function test_an_expired_token_fails_at_once(): void
    {
        Http::fake([self::API.'*' => Http::response(['error' => ['message' => 'Error validating access token', 'code' => 190]], 400)]);
        $post = $this->socialPost(SocialPostType::Feed, ['hero.png']);

        app(SocialPublisher::class)->tick();

        $this->assertSame(SocialPostStatus::Failed, $post->refresh()->status);
        $this->assertSame(1, $post->attempts);
    }

    public function test_admin_pages_load(): void
    {
        $admin = $this->user(UserRole::Admin);
        $post = $this->socialPost(SocialPostType::Feed, ['hero.png'], ['title' => 'Post Hero', 'status' => SocialPostStatus::Draft]);

        $this->actingAs($admin)->get('/admin/social-posts')->assertOk()->assertSee('Post Hero');
        $this->actingAs($admin)->get('/admin/social-posts/create')->assertOk();
        $this->actingAs($admin)->get("/admin/social-posts/{$post->id}/edit")->assertOk();
    }
}
