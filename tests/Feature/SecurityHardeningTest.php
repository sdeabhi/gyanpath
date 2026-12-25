<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Subject;
use App\Models\Topic;
use App\Models\User;
use App\Services\Content\NavigationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create([
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);
    }

    public function test_security_headers_and_rate_limit_headers_are_applied(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("script-src 'self' 'nonce-", $csp);
        $this->assertStringNotContainsString("script-src 'self' 'unsafe-inline'", $csp);

        $searchResponse = $this->get(route('search', ['q' => 'test']));
        $searchResponse->assertOk();
        $this->assertSame('60', $searchResponse->headers->get('X-RateLimit-Limit'));
    }

    public function test_unauthenticated_json_request_returns_401_json(): void
    {
        $this->getJson(route('admin.categories.index'))
            ->assertStatus(401)
            ->assertExactJson(['message' => 'Unauthenticated.']);
    }

    public function test_strong_password_and_last_admin_protections_are_enforced(): void
    {
        $admin = $this->adminUser();

        // Weak password rejected
        $this->actingAs($admin)
            ->postJson(route('admin.users.store'), [
                'name' => 'Weak User',
                'email' => 'weak@gyanpath.test',
                'password' => 'simple123',
                'password_confirmation' => 'simple123',
                'role' => UserRole::Editor->value,
                'preferred_locale' => 'en',
                'is_active' => true,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['password']);

        // Cannot demote or deactivate self
        $this->actingAs($admin)
            ->putJson(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => UserRole::Editor->value,
                'preferred_locale' => 'en',
                'is_active' => true,
            ])
            ->assertStatus(422);

        $this->actingAs($admin)
            ->putJson(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => UserRole::Admin->value,
                'preferred_locale' => 'en',
                'is_active' => false,
            ])
            ->assertStatus(422);

        // Two admins: deleting/deactivating the second is allowed, then the last remaining stays protected
        $otherAdmin = $this->adminUser();
        $this->actingAs($admin)
            ->deleteJson(route('admin.users.destroy', $otherAdmin))
            ->assertOk();

        $this->actingAs($admin)
            ->deleteJson(route('admin.users.destroy', $admin))
            ->assertStatus(422);
    }

    public function test_like_wildcards_are_escaped_literally_in_admin_and_search(): void
    {
        $admin = $this->adminUser();

        Category::query()->create([
            'slug' => 'normal-cat',
            'name_en' => 'General Knowledge',
            'status' => ContentStatus::Published->value,
        ]);

        // '%' must NOT match 'General Knowledge'
        $this->actingAs($admin)
            ->getJson(route('admin.categories.index', ['q' => '%']))
            ->assertOk()
            ->assertJsonPath('meta.total', 0);

        $this->actingAs($admin)
            ->getJson(route('admin.categories.index', ['q' => 'General_Knowledge']))
            ->assertOk()
            ->assertJsonPath('meta.total', 0);

        Subject::query()->create([
            'category_id' => Category::query()->firstOrFail()->id,
            'slug' => 'quantum-mechanics',
            'name_en' => 'Quantum Mechanics',
            'status' => ContentStatus::Published->value,
        ]);

        $this->get(route('search', ['q' => '%']))
            ->assertOk()
            ->assertViewHas('subjects', fn ($subjects): bool => $subjects->isEmpty())
            ->assertViewHas('lessons', fn ($lessons): bool => $lessons->isEmpty());
    }

    public function test_navigation_cache_is_populated_and_invalidated_on_admin_write(): void
    {
        Cache::flush();
        $service = app(NavigationService::class);
        $admin = $this->adminUser();

        $cat = Category::query()->create([
            'slug' => 'general-studies',
            'name_en' => 'General Studies',
            'status' => ContentStatus::Published->value,
            'sort_order' => 1,
        ]);
        Subject::query()->create([
            'category_id' => $cat->id,
            'slug' => 'history',
            'name_en' => 'History',
            'status' => ContentStatus::Published->value,
            'sort_order' => 1,
        ]);

        // First call populates plain array cache (safe with serializable_classes => false)
        $first = $service->getPublishedNavigation();
        $this->assertTrue(Cache::has(NavigationService::CACHE_KEY));
        $cachedRaw = Cache::get(NavigationService::CACHE_KEY);
        $this->assertIsArray($cachedRaw);
        $this->assertIsArray($cachedRaw[0]['attributes']);
        $this->assertIsArray($cachedRaw[0]['subjects'][0]);

        // Second call hydrates Eloquent models & relations cleanly from plain arrays
        $second = $service->getPublishedNavigation();
        $this->assertSame($first->first()->slug, $second->first()->slug);
        $this->assertSame('history', $second->first()->subjects->first()->slug);

        // Stale non-array cache value is safely rebuilt instead of returning __PHP_Incomplete_Class
        Cache::put(NavigationService::CACHE_KEY, new \stdClass, now()->addMinutes(5));
        $recovered = $service->getPublishedNavigation();
        $this->assertSame('general-studies', $recovered->first()->slug);

        $this->actingAs($admin)
            ->postJson(route('admin.categories.store'), [
                'name_en' => 'New Nav Category',
                'status' => ContentStatus::Published->value,
                'sort_order' => 2,
            ])
            ->assertCreated();

        $this->assertFalse(Cache::has(NavigationService::CACHE_KEY));
    }

    public function test_lesson_index_api_omits_heavy_content_and_quiz_filter_includes_chapter(): void
    {
        $admin = $this->adminUser();

        $cat = Category::query()->create(['slug' => 'gk', 'name_en' => 'GK', 'status' => 'published']);
        $subject = Subject::query()->create(['category_id' => $cat->id, 'slug' => 'hist', 'name_en' => 'History', 'status' => 'published']);
        $chapter = Chapter::query()->create(['subject_id' => $subject->id, 'slug' => 'ancient', 'title_en' => 'Ancient', 'status' => 'published']);
        $topic = Topic::query()->create(['chapter_id' => $chapter->id, 'slug' => 'ivc', 'title_en' => 'IVC', 'status' => 'published']);
        Lesson::query()->create([
            'topic_id' => $topic->id,
            'slug' => 'harappa',
            'content_type' => 'lesson',
            'title_en' => 'Harappa',
            'content_en' => 'Very long lesson body content...',
            'reading_time_minutes' => 5,
            'status' => 'published',
            'sort_order' => 1,
        ]);

        $response = $this->actingAs($admin)
            ->getJson(route('admin.lessons.index'))
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'harappa');

        $this->assertArrayNotHasKey('content_en', $response->json('data.0'));
        $this->assertArrayNotHasKey('content_hi', $response->json('data.0'));

        $this->actingAs($admin)
            ->get(route('admin.quizzes.index'))
            ->assertOk()
            ->assertSee('admin-filter-chapter_id', false);

        $this->actingAs($admin)
            ->get(route('admin.questions.index'))
            ->assertOk()
            ->assertSee('admin-filter-chapter_id', false)
            ->assertSee('admin-filter-topic_id', false);

        $this->actingAs($admin)
            ->get(route('admin.question-options.index'))
            ->assertOk()
            ->assertSee('admin-filter-question_id', false);

        // Oversized lesson body rejected with 422
        $this->actingAs($admin)
            ->postJson(route('admin.lessons.store'), [
                'topic_id' => $topic->id,
                'content_type' => 'lesson',
                'title_en' => 'Too Large',
                'content_en' => str_repeat('a', 200001),
                'reading_time_minutes' => 5,
                'status' => 'draft',
                'sort_order' => 1,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['content_en']);

        // OpenAPI spec synced with 401, 429, and minLength 12
        $this->getJson(route('api.openapi'))
            ->assertOk()
            ->assertJsonPath('components.schemas.UserInput.properties.password.minLength', 12)
            ->assertJsonPath('paths./admin/categories.get.responses.401.description', 'Unauthenticated JSON response')
            ->assertJsonPath('paths./admin/categories.get.responses.429.description', 'Rate limit exceeded (120/min)');
    }
}
