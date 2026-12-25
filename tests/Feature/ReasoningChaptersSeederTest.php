<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\Subject;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\Reasoning\ReasoningChapterSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReasoningChaptersSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_40_categorized_reasoning_chapters_are_seeded_without_duplicates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(ReasoningChapterSeeder::class);

        $data = require database_path('seeders/Data/Reasoning/chapters.php');
        $this->assertCount(40, $data);

        $bySection = collect($data)->countBy('section');
        $this->assertSame(22, $bySection->get('verbal'));
        $this->assertSame(8, $bySection->get('logical'));
        $this->assertSame(10, $bySection->get('non-verbal'));

        $reasoning = Subject::query()->where('slug', 'reasoning')->firstOrFail();
        $chapters = Chapter::query()->where('subject_id', $reasoning->id)->ordered()->get();

        $this->assertCount(40, $chapters);
        $this->assertCount(40, $chapters->pluck('slug')->unique());
        $this->assertCount(40, $chapters->pluck('title_en')->unique());
        $this->assertCount(40, $chapters->pluck('title_hi')->unique());
        $this->assertCount(40, $chapters->pluck('meta_title_en')->unique());
        $this->assertCount(40, $chapters->pluck('meta_title_hi')->unique());
        $this->assertCount(40, $chapters->pluck('meta_description_en')->unique());
        $this->assertCount(40, $chapters->pluck('meta_description_hi')->unique());

        foreach ($chapters as $chapter) {
            $this->assertMatchesRegularExpression('/^[a-z0-9-]+$/', $chapter->slug);
            $this->assertMatchesRegularExpression('/[\x{0900}-\x{097F}]/u', $chapter->title_hi);
            $this->assertNotEmpty($chapter->description_en);
            $this->assertNotEmpty($chapter->description_hi);
        }

        // Public subject hub renders all 40 chapters cleanly
        $this->get(route('subjects.show', 'reasoning'))
            ->assertOk()
            ->assertSee('Alphabet Test')
            ->assertSee('Statement &amp; Assumptions', false)
            ->assertSee('Mirror &amp; Water Images', false)
            ->assertSee('Figure Matrix');
    }

    public function test_reasoning_chapter_seeder_is_idempotent_and_preserves_edits(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(ReasoningChapterSeeder::class);

        $chapter = Chapter::query()->where('slug', 'syllogism')->firstOrFail();
        $chapter->update([
            'title_en' => 'Syllogism (Reviewed)',
            'meta_title_en' => 'Custom Reviewed Syllogism Title',
        ]);

        // Re-running does not duplicate or overwrite
        $this->seed(ReasoningChapterSeeder::class);

        $reasoning = Subject::query()->where('slug', 'reasoning')->firstOrFail();
        $this->assertSame(40, Chapter::query()->where('subject_id', $reasoning->id)->count());

        $chapter->refresh();
        $this->assertSame('Syllogism (Reviewed)', $chapter->title_en);
        $this->assertSame('Custom Reviewed Syllogism Title', $chapter->meta_title_en);
    }
}
