<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSubjectsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_subjects_page_renders_all_seeded_subject_cards(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('subjects.index'))
            ->assertOk()
            ->assertSee('All Subjects')
            ->assertSee('49 Subjects')
            ->assertSee('Reasoning')
            ->assertSee('Uttar Pradesh GK')
            ->assertSee('Economics')
            ->assertSee('<link rel="canonical"', false);
    }

    public function test_all_subjects_page_filters_by_category_and_search(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('subjects.index', ['category' => 'state-gk']))
            ->assertOk()
            ->assertSee('Uttar Pradesh GK')
            ->assertSee('Bihar GK')
            ->assertDontSee('Explore Economics');

        $this->get(route('subjects.index', ['q' => 'Constitution']))
            ->assertOk()
            ->assertSee('Indian Constitution')
            ->assertDontSee('Explore Reasoning');
    }
}
