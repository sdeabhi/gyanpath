<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\Category;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_category_routes_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('categories.index'))
            ->assertOk()
            ->assertSee('Competitive Exams');

        $this->get(route('categories.show', 'competitive-exams'))
            ->assertOk()
            ->assertSee('Reasoning')
            ->assertSee('Mathematics');
    }

    public function test_draft_category_returns_not_found(): void
    {
        $category = Category::query()->create([
            'slug' => 'draft-cat',
            'name_en' => 'Draft Category',
            'status' => ContentStatus::Draft->value,
        ]);

        $this->get(route('categories.show', $category->slug))
            ->assertNotFound();
    }
}
