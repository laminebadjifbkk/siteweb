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
            'site_meta_title' => 'ONFP | Office National de Formation Professionnelle',
            'site_meta_description' => 'L’Office National de Formation Professionnelle accompagne le développement des compétences et de la formation professionnelle au Sénégal.',
            'site_canonical_base' => 'https://www.onfp.sn',
            'site_og_image' => null,
            'site_og_title' => '',
            'site_og_description' => '',
            'site_allow_indexing' => '1',
            'site_google_verification' => '',
            'site_bing_verification' => '',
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
