<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminApiFiltersTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create([
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);
    }

    public function test_admin_json_api_supports_full_crud_lifecycle(): void
    {
        $admin = $this->adminUser();

        $createResponse = $this->actingAs($admin)
            ->postJson(route('admin.categories.store'), [
                'name_en' => 'Teaching Exams',
                'name_hi' => 'शिक्षण परीक्षाएं',
                'status' => ContentStatus::Published->value,
                'sort_order' => 5,
            ])
            ->assertCreated()
            ->assertJsonPath('data.slug', 'teaching-exams');

        $categoryId = $createResponse->json('data.id');

        $this->actingAs($admin)
            ->putJson(route('admin.categories.update', $categoryId), [
                'slug' => 'teaching-exams',
                'name_en' => 'CTET & Teaching Exams',
                'status' => ContentStatus::Draft->value,
                'sort_order' => 6,
            ])
            ->assertOk()
            ->assertJsonPath('data.name_en', 'CTET & Teaching Exams')
            ->assertJsonPath('data.status', 'draft');

        $this->actingAs($admin)
            ->deleteJson(route('admin.categories.destroy', $categoryId))
            ->assertOk()
            ->assertJsonStructure(['message']);

        $this->assertDatabaseMissing('categories', ['id' => $categoryId]);
    }

    public function test_admin_api_filters_and_safely_whitelists_sorting(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = $this->adminUser();

        $stateGk = Category::query()->where('slug', 'state-gk')->firstOrFail();

        $this->actingAs($admin)
            ->getJson(route('admin.subjects.index', [
                'category_id' => $stateGk->id,
                'sort' => 'name_en',
                'direction' => 'asc',
            ]))
            ->assertOk()
            ->assertJsonPath('meta.total', 36)
            ->assertJsonPath('data.0.slug', 'andaman-and-nicobar-islands-gk')
            ->assertJsonPath('data.1.slug', 'andhra-pradesh-gk');

        // Invalid sort column must safely fall back instead of throwing SQL error
        $this->actingAs($admin)
            ->getJson(route('admin.subjects.index', [
                'sort' => 'nonexistent_column; DROP TABLE subjects;--',
                'direction' => 'sideways',
            ]))
            ->assertOk()
            ->assertJsonPath('meta.total', 49);

        // Role + active filter on users
        User::factory()->create(['role' => UserRole::Editor, 'is_active' => false]);

        $this->actingAs($admin)
            ->getJson(route('admin.users.index', ['role' => 'editor', 'is_active' => 'false']))
            ->assertOk()
            ->assertJsonPath('meta.total', 1);

        // Self-delete returns 422 JSON for API clients
        $this->actingAs($admin)
            ->deleteJson(route('admin.users.destroy', $admin))
            ->assertStatus(422)
            ->assertJsonStructure(['message']);
    }

    public function test_admin_html_filter_bar_and_validation_summary_render(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->get(route('admin.subjects.index'))
            ->assertOk()
            ->assertSee('admin-filter-category_id', false)
            ->assertSee('admin-list-sort', false)
            ->assertSee('admin-list-direction', false);

        $subject = Subject::query()->firstOrFail();
        $this->actingAs($admin)
            ->from(route('admin.subjects.edit', $subject))
            ->put(route('admin.subjects.update', $subject), ['name_en' => ''])
            ->assertRedirect(route('admin.subjects.edit', $subject))
            ->assertSessionHasErrors(['name_en']);
    }
}
