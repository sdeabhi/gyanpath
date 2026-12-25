<?php

namespace App\Services\Content;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class NavigationService
{
    public const CACHE_KEY = 'gyanpath.navigation.published';

    /**
     * Fetch published categories with their published subjects for sidebar/header navigation.
     */
    public function getPublishedNavigation(): Collection
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(30), function (): Collection {
            return Category::query()
                ->published()
                ->ordered()
                ->with(['subjects' => function ($query): void {
                    $query->published()->ordered();
                }])
                ->get();
        });
    }

    /**
     * Clear the cached public navigation tree after category/subject mutations.
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
