<?php

use App\Services\DepositService;
use App\Services\SocialPublisher;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// cPanel has no long-running workers: the cron runs `schedule:run` every minute,
// which sends any queued customer emails and then exits.
Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3')
    ->everyMinute()
    ->withoutOverlapping();

// Website bookings whose deposit was never paid: check SecurePay once more, then cancel.
Artisan::command('deposits:expire', function (DepositService $deposits) {
    $this->info($deposits->expireUnpaid().' unpaid booking(s) cancelled');
})->purpose('Cancel website bookings whose deposit was not paid in time');

Schedule::command('deposits:expire')->everyFiveMinutes()->withoutOverlapping();

// Instagram posts scheduled in Admin > Instagram: send the ones that are due, and publish
// the ones Instagram has finished processing. One step per post per run; never waits.
Artisan::command('social:publish', function (SocialPublisher $publisher) {
    $n = $publisher->tick();
    $this->info("{$n['sent']} sedang diproses, {$n['published']} diterbitkan, {$n['failed']} gagal");
})->purpose('Publish scheduled Instagram posts');

Schedule::command('social:publish')->everyMinute()->withoutOverlapping();
