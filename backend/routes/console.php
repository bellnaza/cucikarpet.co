<?php

use App\Services\DepositService;
use App\Services\Instagram;
use App\Services\InstagramException;
use App\Services\SocialPublisher;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// cPanel has no long-running workers: the cron runs `schedule:run` every minute,
// which sends any queued customer emails and then exits.
// withoutOverlapping(N): the lock lasts N minutes, not Laravel's default 24 hours, so a run the host
// kills half-way (shared hosting does) can't hold the queue up for a day.
Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3')
    ->everyMinute()
    ->withoutOverlapping(5);

// Website bookings whose deposit was never paid: check SecurePay once more, then cancel.
Artisan::command('deposits:expire', function (DepositService $deposits) {
    $this->info($deposits->expireUnpaid().' unpaid booking(s) cancelled');
})->purpose('Cancel website bookings whose deposit was not paid in time');

Schedule::command('deposits:expire')->everyFiveMinutes()->withoutOverlapping(10);

// Instagram posts scheduled in Admin > Instagram: send the ones that are due, and publish
// the ones Instagram has finished processing. One step per post per run; never waits.
Artisan::command('social:publish', function (SocialPublisher $publisher) {
    $n = $publisher->tick();
    $this->info("{$n['sent']} sedang diproses, {$n['published']} diterbitkan, {$n['failed']} gagal");
})->purpose('Publish scheduled Instagram posts');

Schedule::command('social:publish')->everyMinute()->withoutOverlapping(5);

// Read-only check of the Instagram connection: posts nothing and never prints the token.
Artisan::command('social:check', function (Instagram $ig) {
    $token = (string) config('services.instagram.access_token');
    if (! $ig->configured()) {
        $this->error('Belum disambung: isi INSTAGRAM_USER_ID dan INSTAGRAM_ACCESS_TOKEN dalam .env, kemudian `php artisan config:clear`.');

        return 1;
    }
    if (! str_starts_with($token, 'EAA')) {
        $this->warn('Token tak bermula dengan EAA. Kod ini guna graph.facebook.com, jadi perlukan System User token dari Business Settings.');
    }

    try {
        $a = $ig->account();
        $this->info("✓ Akaun: @{$a['username']}".(isset($a['followers_count']) ? " · {$a['followers_count']} pengikut" : '').(isset($a['media_count']) ? " · {$a['media_count']} post" : ''));
    } catch (InstagramException $e) {
        $this->error('✗ '.$e->getMessage());
        $this->line(match (true) {
            $e->metaCode === 190 => '  Token salah atau tamat tempoh: jana semula di Business Settings.',
            $e->httpStatus === 0 => '  Server tak dapat sampai ke graph.facebook.com. Cuba lagi sebentar.',
            default => '  Semak INSTAGRAM_USER_ID: nombor akaun Instagram (biasanya bermula 1784), bukan @handle atau ID Page.',
        });

        return 1;
    }

    try {
        $missing = array_diff(['instagram_basic', 'instagram_content_publish'], $granted = $ig->permissions());
        $missing
            ? $this->error('✗ Kebenaran kurang: '.implode(', ', $missing).' (ada: '.implode(', ', $granted).')')
            : $this->info('✓ Kebenaran: '.implode(', ', $granted));
    } catch (InstagramException $e) {
        $this->warn('? Kebenaran tak dapat disemak: '.$e->getMessage());
    }

    try {
        $l = $ig->publishingLimit();
        $this->info("✓ Had terbit: {$l['used']} / {$l['max']} dalam 24 jam");
    } catch (InstagramException $e) {
        $this->warn('? Had terbit tak dapat disemak: '.$e->getMessage());
    }

    return 0;
})->purpose('Check the Instagram connection without posting');
