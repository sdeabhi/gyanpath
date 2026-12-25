<?php

namespace App\Services\Content;

use App\Models\Category;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class NavigationService
{
    public const CACHE_KEY = 'gyanpath.navigation.published';

    /**
     * Fetch published categories with their published subjects for sidebar/header navigation.
     *
     * Caches plain arrays instead of Eloquent objects to stay safe with Laravel 13's
     * default `'serializable_classes' => false` cache security setting.
     */
    public function getPublishedNavigation(): Collection
    {
        $cached = Cache::get(self::CACHE_KEY);

        if (! is_array($cached)) {
            $cached = Category::query()
                ->published()
                ->ordered()
                ->with(['subjects' => function ($query): void {
                    $query->published()->ordered();
                }])
                ->get()
                ->map(fn (Category $category): array => [
                    'attributes' => $category->getAttributes(),
                    'subjects' => $category->subjects
                        ->map(fn (Subject $subject): array => $subject->getAttributes())
                        ->all(),
                ])
                ->all();

            Cache::put(self::CACHE_KEY, $cached, now()->addMinutes(30));
        }

        $categories = Category::hydrate(array_column($cached, 'attributes'));

        foreach ($categories as $index => $category) {
            $subjectRows = $cached[$index]['subjects'] ?? [];
            $category->setRelation('subjects', Subject::hydrate($subjectRows));
        }

        return $categories;
    }

    /**
     * Clear the cached public navigation tree after category/subject mutations.
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
