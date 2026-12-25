<?php

namespace Database\Seeders\India;

use App\Enums\ContentStatus;
use App\Models\Category;
use App\Models\Subject;
use App\Services\Content\NavigationService;
use Database\Seeders\Concerns\SeedsSafely;
use Illuminate\Support\Facades\DB;

trait SeedsStateGKSubjects
{
    use SeedsSafely;

    /**
     * @var array<int, string>
     */
    private const SUBJECT_FILL_IF_BLANK = [
        'name_hi',
        'description_en',
        'description_hi',
        'meta_title_en',
        'meta_title_hi',
        'meta_description_en',
        'meta_description_hi',
    ];

    /**
     * Seed subjects under the existing `state-gk` category without overwriting reviewed data.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @param  array<int, string>|null  $onlySlugs
     * @return array{created: int, filled: int, skipped: int}
     */
    protected function seedSubjectsUnderStateGk(array $items, ?array $onlySlugs = null): array
    {
        $category = Category::query()->where('slug', 'state-gk')->first();

        if (! $category) {
            $category = Category::query()->create([
                'slug' => 'state-gk',
                'name_en' => 'State GK',
                'name_hi' => 'राज्य सामान्य ज्ञान',
                'description_en' => 'State-specific general knowledge, history, culture, and current affairs.',
                'description_hi' => 'राज्य-विशेष सामान्य ज्ञान, इतिहास, संस्कृति और समसामयिकी।',
                'status' => ContentStatus::Published->value,
                'sort_order' => 2,
            ]);
        }

        $stats = ['created' => 0, 'filled' => 0, 'skipped' => 0];

        DB::transaction(function () use ($items, $onlySlugs, $category, &$stats): void {
            foreach ($items as $item) {
                $slug = (string) $item['slug'];

                if ($onlySlugs !== null && ! in_array($slug, $onlySlugs, true)) {
                    continue;
                }

                $result = $this->seedRecordSafely(
                    Subject::class,
                    ['slug' => $slug],
                    [
                        'category_id' => $category->id,
                        'name_en' => $item['name_en'],
                        'name_hi' => $item['name_hi'] ?? null,
                        'description_en' => $item['description_en'] ?? null,
                        'description_hi' => $item['description_hi'] ?? null,
                        'meta_title_en' => $item['meta_title_en'] ?? null,
                        'meta_title_hi' => $item['meta_title_hi'] ?? null,
                        'meta_description_en' => $item['meta_description_en'] ?? null,
                        'meta_description_hi' => $item['meta_description_hi'] ?? null,
                        'status' => ContentStatus::Published->value,
                        'sort_order' => (int) ($item['sort_order'] ?? 0),
                    ],
                    self::SUBJECT_FILL_IF_BLANK,
                );

                $stats[$result['status']]++;
            }
        });

        NavigationService::clearCache();

        return $stats;
    }
}
