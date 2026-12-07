<?php

namespace App\Providers;

use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Older MySQL/MariaDB on shared hosting limit index keys to 767–1000 bytes;
        // 191 utf8mb4 characters (764 bytes) fits every engine and row format.
        Schema::defaultStringLength(191);

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        // Plain cPanel/Apache has no proxy in front, so trust none unless configured
        // (e.g. a CDN). Otherwise X-Forwarded-For could spoof IPs and dodge throttles.
        if ($proxies = config('cucikarpet.trusted_proxies')) {
            TrustProxies::at($proxies);
        }

        // Filament remembers the sidebar as open by default, so on a phone the
        // menu covers the page on first load. Start it closed below the lg breakpoint.
        FilamentView::registerRenderHook(PanelsRenderHook::SCRIPTS_AFTER, fn (): string => <<<'HTML'
            <script>
                document.addEventListener('alpine:initialized', () => {
                    if (window.matchMedia('(max-width: 1023px)').matches) window.Alpine.store('sidebar').close()
                })
            </script>
            HTML);
    }
}
