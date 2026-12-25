<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\Category;
use App\Models\Subject;
use App\Services\Content\NavigationService;
use Database\Seeders\Concerns\SeedsSafely;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectSeeder extends Seeder
{
    use SeedsSafely;

    /**
     * @var array<int, string>
     */
    private const FILL_IF_BLANK = [
        'name_hi',
        'description_en',
        'description_hi',
        'meta_title_en',
        'meta_title_hi',
        'meta_description_en',
        'meta_description_hi',
    ];

    public function run(): void
    {
        $categoriesBySlug = Category::query()->pluck('id', 'slug');

        DB::transaction(function () use ($categoriesBySlug): void {
            foreach (config('gyanpath.initial_subjects', []) as $item) {
                $categoryId = $categoriesBySlug->get($item['category_slug']);

                if (! $categoryId) {
                    continue;
                }

                $this->seedRecordSafely(
                    Subject::class,
                    ['slug' => $item['slug']],
                    [
                        'category_id' => $categoryId,
                        'name_en' => $item['name_en'],
                        'name_hi' => $item['name_hi'] ?? null,
                        'description_en' => $item['description_en'] ?? null,
                        'description_hi' => $item['description_hi'] ?? null,
                        'meta_title_en' => $item['meta_title_en'] ?? null,
                        'meta_title_hi' => $item['meta_title_hi'] ?? null,
                        'meta_description_en' => $item['meta_description_en'] ?? null,
                        'meta_description_hi' => $item['meta_description_hi'] ?? null,
                        'status' => ContentStatus::Published->value,
                        'sort_order' => $item['sort_order'] ?? 0,
                    ],
                    self::FILL_IF_BLANK,
                );
            }
        });

        NavigationService::clearCache();
    }
}
