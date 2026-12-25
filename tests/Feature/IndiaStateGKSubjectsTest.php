<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\Category;
use App\Models\Subject;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\India\StateGKSubjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IndiaStateGKSubjectsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_28_states_and_8_union_territories_are_seeded_without_duplicates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(StateGKSubjectSeeder::class);

        $states = require database_path('seeders/Data/India/states.php');
        $uts = require database_path('seeders/Data/India/union_territories.php');

        $this->assertCount(28, $states);
        $this->assertCount(8, $uts);

        $stateGk = Category::query()->where('slug', 'state-gk')->firstOrFail();
        $seededSubjects = Subject::query()->where('category_id', $stateGk->id)->get();

        $this->assertCount(36, $seededSubjects);

        // No duplicate slugs across all subjects
        $allSlugs = Subject::query()->pluck('slug')->all();
        $this->assertCount(count(array_unique($allSlugs)), $allSlugs);

        // Reuses existing GyanPath slugs instead of duplicating UP / Bihar
        $this->assertDatabaseHas('subjects', ['slug' => 'uttar-pradesh-gk', 'category_id' => $stateGk->id]);
        $this->assertDatabaseHas('subjects', ['slug' => 'bihar-gk', 'category_id' => $stateGk->id]);

        // Every state & UT subject has bilingual fields and unique SEO metadata
        $metaTitlesEn = [];
        $metaTitlesHi = [];
        $metaDescsEn = [];
        $metaDescsHi = [];

        foreach ($seededSubjects as $subject) {
            $this->assertNotEmpty($subject->name_en);
            $this->assertNotEmpty($subject->name_hi);
            $this->assertNotEmpty($subject->description_en);
            $this->assertNotEmpty($subject->description_hi);
            $this->assertNotEmpty($subject->meta_title_en);
            $this->assertNotEmpty($subject->meta_title_hi);
            $this->assertNotEmpty($subject->meta_description_en);
            $this->assertNotEmpty($subject->meta_description_hi);

            $metaTitlesEn[] = $subject->meta_title_en;
            $metaTitlesHi[] = $subject->meta_title_hi;
            $metaDescsEn[] = $subject->meta_description_en;
            $metaDescsHi[] = $subject->meta_description_hi;
        }

        $this->assertCount(36, array_unique($metaTitlesEn));
        $this->assertCount(36, array_unique($metaTitlesHi));
        $this->assertCount(36, array_unique($metaDescsEn));
        $this->assertCount(36, array_unique($metaDescsHi));
    }

    public function test_seeders_are_idempotent_and_preserve_reviewed_edits(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(StateGKSubjectSeeder::class);

        $up = Subject::query()->where('slug', 'uttar-pradesh-gk')->firstOrFail();
        $up->update([
            'name_en' => 'UP Special GK (Reviewed)',
            'description_en' => 'Manually reviewed UP GK description.',
            'meta_title_en' => 'Custom Reviewed UP GK SEO Title',
        ]);

        // Run seeder a second time
        $this->seed(StateGKSubjectSeeder::class);

        $stateGk = Category::query()->where('slug', 'state-gk')->firstOrFail();
        $this->assertSame(36, Subject::query()->where('category_id', $stateGk->id)->count());

        $up->refresh();
        $this->assertSame('UP Special GK (Reviewed)', $up->name_en);
        $this->assertSame('Manually reviewed UP GK description.', $up->description_en);
        $this->assertSame('Custom Reviewed UP GK SEO Title', $up->meta_title_en);
    }

    public function test_public_state_and_ut_subject_pages_render_unique_seo_meta(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(StateGKSubjectSeeder::class);

        $this->get(route('subjects.show', 'maharashtra-gk'))
            ->assertOk()
            ->assertSee('Maharashtra GK')
            ->assertSee('Maharashtra GK in Hindi &amp; English', false);

        $this->get(route('subjects.show', 'ladakh-gk'))
            ->assertOk()
            ->assertSee('Ladakh GK')
            ->assertSee('Ladakh GK in Hindi &amp; English', false);

        // Draft subjects remain hidden publicly
        Subject::query()->where('slug', 'goa-gk')->update(['status' => ContentStatus::Draft->value]);
        $this->get(route('subjects.show', 'goa-gk'))->assertNotFound();
    }
}
