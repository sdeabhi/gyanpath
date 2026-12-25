<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\Category;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $categoriesBySlug = Category::query()->pluck('id', 'slug');

        foreach (config('gyanpath.initial_subjects', []) as $item) {
            $categoryId = $categoriesBySlug->get($item['category_slug']);

            if (! $categoryId) {
                continue;
            }

            Subject::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categoryId,
                    'name_en' => $item['name_en'],
                    'name_hi' => $item['name_hi'] ?? null,
                    'status' => ContentStatus::Published->value,
                    'sort_order' => $item['sort_order'] ?? 0,
                ]
            );
        }
    }
}
