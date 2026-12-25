<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('gyanpath.initial_categories', []) as $item) {
            Category::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name_en' => $item['name_en'],
                    'name_hi' => $item['name_hi'] ?? null,
                    'description_en' => $item['description_en'] ?? null,
                    'description_hi' => $item['description_hi'] ?? null,
                    'status' => ContentStatus::Published->value,
                    'sort_order' => $item['sort_order'] ?? 0,
                ]
            );
        }
    }
}
