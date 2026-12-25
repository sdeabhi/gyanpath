<?php

namespace Database\Seeders\Reasoning;

use App\Enums\ContentStatus;
use App\Models\Chapter;
use App\Models\Subject;
use Database\Seeders\Concerns\SeedsSafely;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReasoningChapterSeeder extends Seeder
{
    use SeedsSafely;

    /**
     * @var array<int, string>
     */
    private const FILL_IF_BLANK = [
        'title_hi',
        'description_en',
        'description_hi',
        'meta_title_en',
        'meta_title_hi',
        'meta_description_en',
        'meta_description_hi',
    ];

    public function run(): void
    {
        $subject = Subject::query()->where('slug', 'reasoning')->first();

        if (! $subject) {
            $this->command?->warn('Reasoning subject not found. Run SubjectSeeder first.');

            return;
        }

        /** @var array<int, array<string, mixed>> $chapters */
        $chapters = require database_path('seeders/Data/Reasoning/chapters.php');
        $stats = ['created' => 0, 'filled' => 0, 'skipped' => 0];

        DB::transaction(function () use ($subject, $chapters, &$stats): void {
            foreach ($chapters as $item) {
                $result = $this->seedRecordSafely(
                    Chapter::class,
                    [
                        'subject_id' => $subject->id,
                        'slug' => $item['slug'],
                    ],
                    [
                        'title_en' => $item['title_en'],
                        'title_hi' => $item['title_hi'],
                        'description_en' => $item['description_en'],
                        'description_hi' => $item['description_hi'],
                        'meta_title_en' => $item['meta_title_en'],
                        'meta_title_hi' => $item['meta_title_hi'],
                        'meta_description_en' => $item['meta_description_en'],
                        'meta_description_hi' => $item['meta_description_hi'],
                        'status' => ContentStatus::Published->value,
                        'sort_order' => (int) $item['sort_order'],
                    ],
                    self::FILL_IF_BLANK,
                );

                $stats[$result['status']]++;
            }
        });

        $this->command?->info(sprintf(
            'ReasoningChapterSeeder: %d created, %d filled missing fields, %d preserved unchanged.',
            $stats['created'],
            $stats['filled'],
            $stats['skipped'],
        ));
    }
}
