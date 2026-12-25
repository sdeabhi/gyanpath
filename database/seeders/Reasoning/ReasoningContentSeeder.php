<?php

namespace Database\Seeders\Reasoning;

use App\Enums\ContentStatus;
use App\Enums\ContentType;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Subject;
use App\Models\Tag;
use App\Models\Topic;
use Database\Seeders\Concerns\SeedsSafely;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReasoningContentSeeder extends Seeder
{
    use SeedsSafely;

    public function run(): void
    {
        $subject = Subject::query()->where('slug', 'reasoning')->first();

        if (! $subject) {
            $this->command?->warn('Reasoning subject not found. Run DatabaseSeeder first.');

            return;
        }

        $chaptersBySlug = Chapter::query()
            ->where('subject_id', $subject->id)
            ->pluck('id', 'slug');

        $tagsBySlug = Tag::query()->pluck('id', 'slug');
        $files = glob(database_path('seeders/Data/Reasoning/Content/*.php')) ?: [];
        sort($files);

        $stats = ['topics' => 0, 'lessons' => 0, 'questions' => 0, 'skipped_chapters' => 0];

        DB::transaction(function () use ($files, $subject, $chaptersBySlug, $tagsBySlug, &$stats): void {
            foreach ($files as $file) {
                /** @var array<string, mixed> $payload */
                $payload = require $file;
                $chapterSlug = (string) ($payload['chapter_slug'] ?? '');
                $chapterId = $chaptersBySlug->get($chapterSlug);

                if (! $chapterId) {
                    $stats['skipped_chapters']++;

                    continue;
                }

                foreach ($payload['topics'] ?? [] as $index => $tData) {
                    $topicResult = $this->seedRecordSafely(
                        Topic::class,
                        ['chapter_id' => $chapterId, 'slug' => $tData['slug']],
                        [
                            'title_en' => $tData['title_en'],
                            'title_hi' => $tData['title_hi'],
                            'description_en' => $tData['summary_en'],
                            'description_hi' => $tData['summary_hi'],
                            'status' => ContentStatus::Published->value,
                            'sort_order' => $index + 1,
                        ],
                        ['title_hi', 'description_en', 'description_hi'],
                    );

                    /** @var Topic $topic */
                    $topic = $topicResult['model'];
                    if ($topicResult['status'] === 'created') {
                        $stats['topics']++;
                    }

                    $lessonResult = $this->seedRecordSafely(
                        Lesson::class,
                        ['slug' => $tData['lesson_slug']],
                        [
                            'topic_id' => $topic->id,
                            'content_type' => ContentType::Lesson->value,
                            'title_en' => $tData['lesson_title_en'],
                            'title_hi' => $tData['lesson_title_hi'],
                            'summary_en' => $tData['summary_en'],
                            'summary_hi' => $tData['summary_hi'],
                            'content_en' => $tData['content_en'],
                            'content_hi' => $tData['content_hi'],
                            'meta_title_en' => $tData['meta_title_en'],
                            'meta_title_hi' => $tData['meta_title_hi'],
                            'meta_description_en' => $tData['summary_en'],
                            'meta_description_hi' => $tData['summary_hi'],
                            'reading_time_minutes' => (int) ($tData['reading_time_minutes'] ?? 7),
                            'status' => ContentStatus::Published->value,
                            'sort_order' => 1,
                            'published_at' => now(),
                        ],
                        [
                            'title_hi',
                            'summary_en',
                            'summary_hi',
                            'content_en',
                            'content_hi',
                            'meta_title_en',
                            'meta_title_hi',
                            'meta_description_en',
                            'meta_description_hi',
                        ],
                    );

                    /** @var Lesson $lesson */
                    $lesson = $lessonResult['model'];
                    if ($lessonResult['status'] === 'created') {
                        $stats['lessons']++;
                    }

                    $tagIds = collect($tData['tags'] ?? [])
                        ->map(fn (string $slug): ?int => $tagsBySlug->get($slug))
                        ->filter()
                        ->values()
                        ->all();

                    if (! empty($tagIds)) {
                        $lesson->tags()->syncWithoutDetaching($tagIds);
                    }

                    foreach ($tData['questions'] ?? [] as $qData) {
                        $qResult = $this->seedRecordSafely(
                            Question::class,
                            ['topic_id' => $topic->id, 'question_en' => $qData['question_en']],
                            [
                                'subject_id' => $subject->id,
                                'chapter_id' => $chapterId,
                                'difficulty' => $qData['difficulty'] ?? 'medium',
                                'question_hi' => $qData['question_hi'],
                                'explanation_en' => $qData['explanation_en'],
                                'explanation_hi' => $qData['explanation_hi'],
                                'status' => ContentStatus::Published->value,
                            ],
                            ['question_hi', 'explanation_en', 'explanation_hi'],
                        );

                        /** @var Question $question */
                        $question = $qResult['model'];
                        if ($qResult['status'] === 'created') {
                            $stats['questions']++;
                        }

                        foreach ($qData['options'] as $optIndex => $opt) {
                            $this->seedRecordSafely(
                                QuestionOption::class,
                                ['question_id' => $question->id, 'sort_order' => $optIndex + 1],
                                [
                                    'option_en' => $opt['en'],
                                    'option_hi' => $opt['hi'],
                                    'is_correct' => (bool) $opt['correct'],
                                ],
                                ['option_hi'],
                            );
                        }
                    }
                }
            }
        });

        $this->command?->info(sprintf(
            'ReasoningContentSeeder: %d topics, %d lessons, %d MCQs created (%d missing chapters skipped).',
            $stats['topics'],
            $stats['lessons'],
            $stats['questions'],
            $stats['skipped_chapters'],
        ));
    }
}
