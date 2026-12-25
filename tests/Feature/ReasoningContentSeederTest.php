<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\Reasoning\ReasoningContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReasoningContentSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_nine_reasoning_chapters_seed_deep_bilingual_seo_content(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(ReasoningContentSeeder::class);
        // Second run must be 100% idempotent
        $this->seed(ReasoningContentSeeder::class);

        $chapterSlugs = [
            'alphabet-test-word-formation',
            'coding-decoding-letter-patterns',
            'analogy-similarity',
            'classification-odd-one-out',
            'number-series',
            'letter-continuous-series',
            'missing-number-matrix',
            'blood-relations',
            'direction-sense-distance',
        ];

        $chapters = Chapter::query()->whereIn('slug', $chapterSlugs)->get();
        $this->assertCount(9, $chapters);

        $topicIds = Topic::query()->whereIn('chapter_id', $chapters->pluck('id'))->pluck('id');
        $this->assertCount(32, $topicIds);

        $lessons = Lesson::query()->whereIn('topic_id', $topicIds)->get();
        $this->assertCount(32, $lessons);

        foreach ($lessons as $lesson) {
            $this->assertNotEmpty($lesson->title_en);
            $this->assertNotEmpty($lesson->title_hi);
            $this->assertNotEmpty($lesson->summary_en);
            $this->assertNotEmpty($lesson->summary_hi);
            $this->assertNotEmpty($lesson->content_en);
            $this->assertNotEmpty($lesson->content_hi);
            $this->assertNotEmpty($lesson->meta_title_en);
            $this->assertNotEmpty($lesson->meta_title_hi);
            $this->assertNotEmpty($lesson->meta_description_en);
            $this->assertNotEmpty($lesson->meta_description_hi);
            $this->assertGreaterThan(200, mb_strlen($lesson->content_en));
        }

        $questions = Question::query()->whereIn('topic_id', $topicIds)->with('options')->get();
        $this->assertCount(96, $questions);
        $this->assertSame(384, QuestionOption::query()->whereIn('question_id', $questions->pluck('id'))->count());

        foreach ($questions as $question) {
            $this->assertCount(4, $question->options);
            $this->assertSame(1, $question->options->where('is_correct', true)->count());
            $this->assertNotEmpty($question->question_hi);
            $this->assertNotEmpty($question->explanation_en);
            $this->assertNotEmpty($question->explanation_hi);
        }

        // Public SSR lesson pages render cleanly
        $this->get(route('lessons.show', 'reasoning-alphabet-ejoty-opposite-pairs'))
            ->assertOk()
            ->assertSee('EJOTY Trick')
            ->assertSee('Opposite Letter Pairs');

        $this->get(route('lessons.show', 'reasoning-number-set-triplet-analogy'))
            ->assertOk()
            ->assertSee('Number Set Similarity');
    }

    public function test_content_seeder_preserves_manually_reviewed_lessons(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(ReasoningContentSeeder::class);

        $lesson = Lesson::query()->where('slug', 'reasoning-alphabet-ejoty-opposite-pairs')->firstOrFail();
        $lesson->update(['title_en' => 'EJOTY Guide (Reviewed)']);

        $this->seed(ReasoningContentSeeder::class);

        $this->assertSame('EJOTY Guide (Reviewed)', $lesson->fresh()->title_en);
    }
}
