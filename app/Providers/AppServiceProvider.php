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
        $defaults = [
            'site_facebook' => 'https://www.facebook.com/profile.php?id=61566912421177',
            'site_linkedin' => 'https://www.linkedin.com/company/104719756/admin/dashboard/',
            'site_x' => 'https://x.com/ONFP_Officiel/',
            'site_youtube' => 'https://www.youtube.com/@CelluleCommunicationONFP',
            'site_instagram' => 'https://www.instagram.com/onfp.sn/',
            'site_whatsapp' => 'https://wa.me/221772911838',
        ];

        $storedSettings = [];

        if (Schema::hasTable('settings')) {
            $storedSettings = app(SiteSettingsService::class)->all('general');
        }

        View::share(
            'siteSettings',
            array_merge($defaults, $storedSettings)
        );
    }
}
