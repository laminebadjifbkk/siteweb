<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SiteSettingsService
{
    private const CACHE_PREFIX = 'site_settings';

    /**
     * Récupérer tous les paramètres d'un groupe.
     */
    public function all(string $group = 'general'): array
    {
        return Cache::rememberForever(
            $this->cacheKey($group),
            function () use ($group) {
                return Setting::query()
                    ->where('group', $group)
                    ->pluck('value', 'key')
                    ->all();
            }
        );
    }

    /**
     * Récupérer un paramètre par sa clé.
     */
    public function get(
        string $key,
        mixed $default = null,
        string $group = 'general'
    ): mixed {
        $settings = $this->all($group);

        return $settings[$key] ?? $default;
    }

    /**
     * Invalider le cache d'un groupe.
     */
    public function clearCache(string $group = 'general'): void
    {
        Cache::forget($this->cacheKey($group));
    }

    /**
     * Construire la clé de cache.
     */
    private function cacheKey(string $group): string
    {
        return self::CACHE_PREFIX . '.' . $group;
    }
}
