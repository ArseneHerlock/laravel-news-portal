<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SiteSettingsService
{
    public const CACHE_KEY = 'huit.site_settings';

    /** @var array<string, string>|null */
    private ?array $memo = null;

    /**
     * Load site settings from cache/DB merged with config defaults.
     *
     * @return array<string, string>
     */
    public function all(): array
    {
        if ($this->memo !== null) {
            return $this->memo;
        }

        $defaults = config('huit.defaults.settings', []);

        try {
            $stored = Cache::rememberForever(self::CACHE_KEY, function (): array {
                return Setting::pluck('value', 'key')
                    ->filter(fn ($v) => $v !== null && $v !== '')
                    ->all();
            });

            return $this->memo = array_merge($defaults, $stored);
        } catch (\Throwable) {
            return $defaults;
        }
    }

    /**
     * Persist settings key/value pairs and invalidate cache.
     *
     * @param  array<string, string|null>  $pairs
     */
    public function updateMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => (string) ($value ?? '')]);
        }

        $this->clearCache();
    }

    public function clearCache(): void
    {
        $this->memo = null;
        Cache::forget(self::CACHE_KEY);
    }
}
