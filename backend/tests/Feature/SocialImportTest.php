<?php

namespace Tests\Feature;

use App\Enums\SocialPostStatus;
use App\Enums\UserRole;
use App\Filament\Admin\Resources\SocialPostResource\Pages\ListSocialPosts;
use App\Models\SocialPost;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

class SocialImportTest extends CkTestCase
{
    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->dir = sys_get_temp_dir().'/ck-import-'.uniqid();
        mkdir($this->dir.'/media', 0777, true);
        foreach (['a.png', 'b.png'] as $name) {
            $fake = UploadedFile::fake()->image($name, 1080, 1350); // keep a reference: the temp file goes when it does
            copy($fake->getPathname(), "{$this->dir}/media/{$name}");
        }
        file_put_contents("{$this->dir}/caption.txt", "Karpet kotor? Kami ambil.\n");
    }

    private function manifest(array $posts): string
    {
        $path = "{$this->dir}/posts.json";
        file_put_contents($path, json_encode(['root' => '.', 'timezone' => 'Asia/Kuala_Lumpur', 'posts' => $posts]));

        return $path;
    }

    private function carousel(string $title, ?string $at): array
    {
        return ['key' => $title, 'title' => $title, 'type' => 'carousel', 'at' => $at, 'media' => ['media/a.png', 'media/b.png'], 'caption' => 'caption.txt'];
    }

    public function test_it_schedules_future_posts_and_keeps_the_rest_as_drafts(): void
    {
        $future = now()->addDays(3)->format('Y-m-d H:i');
        $path = $this->manifest([
            $this->carousel('Akan datang', $future),
            $this->carousel('Sudah lepas', now()->subDay()->format('Y-m-d H:i')),
            $this->carousel('Standby', null),
            ['title' => 'Story', 'type' => 'story', 'at' => $future, 'media' => ['media/a.png'], 'caption' => 'caption.txt'],
        ]);

        $this->artisan('social:import', ['manifest' => $path, '--schedule' => true])->assertSuccessful();

        $post = SocialPost::where('title', 'Akan datang')->first();
        $this->assertSame(SocialPostStatus::Scheduled, $post->status);
        $this->assertSame('Karpet kotor? Kami ambil.', $post->caption);
        $this->assertCount(2, $post->media);
        Storage::disk('public')->assertExists($post->media);
        $this->assertSame(SocialPostStatus::Draft, SocialPost::where('title', 'Sudah lepas')->first()->status);
        $this->assertSame(SocialPostStatus::Draft, SocialPost::where('title', 'Standby')->first()->status);
        $this->assertNull(SocialPost::where('title', 'Story')->first()->caption); // stories have no caption
    }

    public function test_drafts_first_then_schedule_promotes_them_without_duplicates(): void
    {
        $path = $this->manifest([$this->carousel('Satu', now()->addDay()->format('Y-m-d H:i'))]);

        $this->artisan('social:import', ['manifest' => $path])->assertSuccessful();
        $this->assertSame(SocialPostStatus::Draft, SocialPost::first()->status);

        $this->artisan('social:import', ['manifest' => $path, '--schedule' => true])->assertSuccessful();
        $this->artisan('social:import', ['manifest' => $path, '--schedule' => true])->assertSuccessful();

        $this->assertSame(1, SocialPost::count());
        $this->assertSame(SocialPostStatus::Scheduled, SocialPost::first()->status);
    }

    public function test_one_bad_post_imports_nothing(): void
    {
        $path = $this->manifest([
            $this->carousel('Baik', null),
            ['title' => 'Rosak', 'type' => 'reel', 'at' => null, 'media' => ['media/a.png'], 'caption' => 'caption.txt'], // reel needs a video
        ]);

        $this->artisan('social:import', ['manifest' => $path, '--schedule' => true])->assertFailed();

        $this->assertSame(0, SocialPost::count());
    }

    public function test_the_admin_button_imports_the_calendar(): void
    {
        $path = $this->manifest([$this->carousel('Dari butang', now()->addDay()->format('Y-m-d H:i'))]);
        config(['cucikarpet.social_manifest' => $path]);
        $this->actingAs($this->user(UserRole::Admin));
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(ListSocialPosts::class)
            ->callAction('importSchedule', data: ['schedule' => true])
            ->assertNotified('Jadual diimport');

        $this->assertSame(SocialPostStatus::Scheduled, SocialPost::where('title', 'Dari butang')->first()->status);
    }

    public function test_the_admin_button_says_when_the_calendar_is_not_deployed(): void
    {
        config(['cucikarpet.social_manifest' => $this->dir.'/missing.json']);
        $this->actingAs($this->user(UserRole::Admin));
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(ListSocialPosts::class)
            ->callAction('importSchedule', data: ['schedule' => true])
            ->assertNotified('Fail jadual tiada');

        $this->assertSame(0, SocialPost::count());
    }

    public function test_dry_run_saves_nothing(): void
    {
        $path = $this->manifest([$this->carousel('Satu', now()->addDay()->format('Y-m-d H:i'))]);

        $this->artisan('social:import', ['manifest' => $path, '--schedule' => true, '--dry-run' => true])->assertSuccessful();

        $this->assertSame(0, SocialPost::count());
    }
}
