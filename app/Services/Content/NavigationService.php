<?php

namespace App\Services\Content;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

class NavigationService
{
    /**
     * Fetch published categories with their published subjects for sidebar/header navigation.
     */
    public function getPublishedNavigation(): Collection
    {
        return Category::query()
            ->published()
            ->ordered()
            ->with(['subjects' => function ($query): void {
                $query->published()->ordered();
            }])
            ->get();
    }
}
