<?php

namespace App\Providers;

use App\Services\SiteSettingsService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        $siteSettings = [];

        if (Schema::hasTable('settings')) {
            $siteSettings = app(SiteSettingsService::class)->all('general');
        }

        View::share('siteSettings', $siteSettings);
    }
}
