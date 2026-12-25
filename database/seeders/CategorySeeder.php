<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\Category;
use App\Services\Content\NavigationService;
use Database\Seeders\Concerns\SeedsSafely;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    use SeedsSafely;

    public function run(): void
    {
        DB::transaction(function (): void {
            foreach (config('gyanpath.initial_categories', []) as $item) {
                $this->seedRecordSafely(
                    Category::class,
                    ['slug' => $item['slug']],
                    [
                        'name_en' => $item['name_en'],
                        'name_hi' => $item['name_hi'] ?? null,
                        'description_en' => $item['description_en'] ?? null,
                        'description_hi' => $item['description_hi'] ?? null,
                        'status' => ContentStatus::Published->value,
                        'sort_order' => $item['sort_order'] ?? 0,
                    ],
                    ['name_hi', 'description_en', 'description_hi'],
                );
            }
        });

        NavigationService::clearCache();
    }
}
