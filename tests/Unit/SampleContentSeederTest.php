<?php

namespace Tests\Unit;

use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\Tag;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SampleContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SampleContentSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_sample_content_seeder_populates_seo_rich_reasoning_and_up_gk_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(SampleContentSeeder::class);
        $this->seed(SampleContentSeeder::class);

        $reasoning = Subject::query()->where('slug', 'reasoning')->firstOrFail();
        $upGk = Subject::query()->where('slug', 'uttar-pradesh-gk')->firstOrFail();

        $this->assertSame(16, Tag::query()->count());
        $this->assertSame(40, $reasoning->chapters()->count());
        $this->assertSame(2, $upGk->chapters()->count());
        $this->assertSame(23, Lesson::query()->count());
        $this->assertSame(34, Question::query()->count());
        $this->assertSame(136, QuestionOption::query()->count());
        $this->assertSame(4, Quiz::query()->where('subject_id', $reasoning->id)->count());

        $this->assertSame(0, Chapter::query()->whereNull('meta_title_en')->orWhereNull('meta_description_en')->count());
        $this->assertSame(0, Lesson::query()->whereNull('meta_title_en')->orWhereNull('meta_description_en')->count());
        $this->assertSame(0, Quiz::query()->whereNull('meta_title_en')->orWhereNull('meta_description_en')->count());

        $mixedMock = Quiz::query()->where('slug', 'ssc-reasoning-mixed-mock-test')->firstOrFail();
        $this->assertSame(16, $mixedMock->questions()->count());

        $this->get(route('lessons.show', 'reasoning-mathematical-operations-bodmas'))
            ->assertOk()
            ->assertSee('Mathematical Operations BODMAS Reasoning | GyanPath', false)
            ->assertSee('<meta name="description"', false)
            ->assertSee('<link rel="canonical"', false);
    }
}
