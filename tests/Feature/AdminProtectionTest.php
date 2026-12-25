<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_user_receives_forbidden(): void
    {
        $student = User::factory()->create([
            'role' => UserRole::Student,
            'is_active' => true,
        ]);

        $this->actingAs($student)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_user_can_access_dashboard_and_all_sidebar_modules(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::factory()->create([
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('GyanPath Admin')
            ->assertSee('Content Status Overview')
            ->assertSee('Categories')
            ->assertSee('Subjects')
            ->assertSee('Chapters')
            ->assertSee('Topics')
            ->assertSee('Lessons')
            ->assertSee('Questions')
            ->assertSee('Quizzes')
            ->assertSee('SEO Manager')
            ->assertSee('Media Library')
            ->assertSee('Localization')
            ->assertSee('Settings');

        $moduleRoutes = [
            'admin.categories.index',
            'admin.subjects.index',
            'admin.chapters.index',
            'admin.topics.index',
            'admin.lessons.index',
            'admin.tags.index',
            'admin.questions.index',
            'admin.question-options.index',
            'admin.quizzes.index',
            'admin.pages.index',
            'admin.users.index',
            'admin.seo.index',
            'admin.media.index',
            'admin.localization.index',
            'admin.settings.index',
        ];

        foreach ($moduleRoutes as $routeName) {
            $this->actingAs($admin)
                ->get(route($routeName))
                ->assertOk();
        }
    }

    public function test_admin_module_routes_redirect_guests(): void
    {
        $this->get(route('admin.subjects.index'))
            ->assertRedirect(route('admin.login'));
    }
}
