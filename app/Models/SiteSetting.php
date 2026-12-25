<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    public const CACHE_KEY = 'gyanpath.site_settings';

    protected $fillable = [
        'key',
        'group',
        'type',
        'value_en',
        'value_hi',
    ];

    /**
     * Load all site settings as a cached associative array keyed by setting key.
     *
     * @return array<string, array{value_en: ?string, value_hi: ?string, type: string, group: string}>
     */
    public static function allCached(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(30), function (): array {
            if (! Schema::hasTable('site_settings')) {
                return [];
            }

            return self::query()
                ->get(['key', 'group', 'type', 'value_en', 'value_hi'])
                ->mapWithKeys(fn (self $setting): array => [
                    $setting->key => [
                        'group' => $setting->group,
                        'type' => $setting->type,
                        'value_en' => $setting->value_en,
                        'value_hi' => $setting->value_hi,
                    ],
                ])
                ->all();
        });
    }

    public static function getValue(string $key, ?string $default = null, ?string $locale = null): ?string
    {
        $settings = self::allCached();
        if (! isset($settings[$key])) {
            return $default;
        }

        $activeLocale = $locale ?? app()->getLocale();
        $localizedKey = "value_{$activeLocale}";
        $value = $settings[$key][$localizedKey] ?? null;

        if ($value === null || $value === '') {
            $value = $settings[$key]['value_en'] ?? null;
        }

        return ($value !== null && $value !== '') ? $value : $default;
    }

    public static function getBool(string $key, bool $default = false): bool
    {
        $value = self::getValue($key);
        if ($value === null) {
            return $default;
        }

        return in_array(strtolower(trim($value)), ['1', 'true', 'yes', 'on'], true);
    }

    public static function getInt(string $key, int $default = 0, int $min = 1, int $max = 100): int
    {
        $value = self::getValue($key);
        if ($value === null || ! is_numeric($value)) {
            return $default;
        }

        return min($max, max($min, (int) $value));
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
