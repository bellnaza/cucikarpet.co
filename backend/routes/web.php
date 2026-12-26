<?php

use App\Http\Controllers\AreaController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TrackingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::get('/', [BookingController::class, 'home'])->name('home');
Route::get('/en', [BookingController::class, 'home'])->defaults('lang', 'en')->name('home.en');
// One page per service area, e.g. /cuci-karpet-shah-alam (config/areas.php).
Route::get('/cuci-karpet-{area}', [AreaController::class, 'show'])->whereIn('area', array_keys(config('areas')))->name('area');

// Pages Google should index. Tracking pages and the panels stay out (noindex).
Route::get('/sitemap.xml', function () {
    $base = rtrim(config('app.url'), '/');
    $urls = collect(['/', '/en'])->merge(array_map(fn ($area) => '/cuci-karpet-'.$area, array_keys(config('areas'))))
        ->map(fn ($path) => '<url><loc>'.e($base.$path).'</loc></url>')->implode('');

    return response(
        '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$urls."</urlset>\n",
        headers: ['Content-Type' => 'application/xml; charset=utf-8'],
    );
})->name('sitemap');

// cucikarpet.co/whatsapp → our WhatsApp chat. One short link for the site, emails and print;
// the number lives only in config (CK_WHATSAPP). ?text= is passed on as the pre-filled message.
Route::get('/whatsapp', function (Request $request) {
    $text = Str::limit(trim((string) $request->query('text')), 300, '');

    return redirect()->away('https://wa.me/'.config('cucikarpet.whatsapp').($text !== '' ? '?text='.rawurlencode($text) : ''));
})->name('whatsapp');

Route::post('/tempah', [BookingController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('booking.store');
Route::get('/tempah/slot', [BookingController::class, 'slots'])
    ->middleware('throttle:60,1')
    ->name('booking.slots');

// SecurePay posts here (server-to-server and via the customer's browser). CSRF-exempt: see bootstrap/app.php.
Route::post('/bayaran/callback', [PaymentController::class, 'callback'])->middleware('throttle:60,1')->name('payment.callback');
Route::post('/bayaran/kembali', [PaymentController::class, 'return'])->middleware('throttle:30,1')->name('payment.return');
Route::get('/bayaran/kembali/{token}', [PaymentController::class, 'back'])->name('payment.back');

// Customer's order page.
Route::get('/semak', [TrackingController::class, 'form'])->name('track.form');
Route::post('/semak', [TrackingController::class, 'find'])->middleware('throttle:10,1')->name('track.find');
Route::get('/semak/{token}', [TrackingController::class, 'show'])->name('track.show');
Route::post('/semak/{token}/bayar', [TrackingController::class, 'pay'])->middleware('throttle:10,1')->name('track.pay');
Route::post('/semak/{token}/batal', [TrackingController::class, 'cancel'])->middleware('throttle:5,1')->name('track.cancel');
