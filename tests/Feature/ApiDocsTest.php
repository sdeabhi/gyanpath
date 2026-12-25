<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiDocsTest extends TestCase
{
    use RefreshDatabase;

    public function test_swagger_ui_and_openapi_spec_load_in_testing_environment(): void
    {
        $this->get(route('api.docs'))
            ->assertOk()
            ->assertSee('noindex, nofollow', false)
            ->assertSee('swagger-ui', false);

        $this->getJson(route('api.openapi'))
            ->assertOk()
            ->assertJsonPath('openapi', '3.0.3')
            ->assertJsonPath('info.title', config('app.name').' API')
            ->assertJsonStructure([
                'openapi',
                'info',
                'servers',
                'tags',
                'paths' => [
                    '/admin/categories',
                    '/admin/subjects',
                    '/admin/chapters',
                    '/admin/topics',
                    '/admin/lessons',
                    '/admin/tags',
                    '/admin/questions',
                    '/admin/question-options',
                    '/admin/quizzes',
                    '/admin/users',
                    '/admin/login',
                    '/sitemap.xml',
                ],
                'components' => [
                    'securitySchemes',
                    'parameters',
                    'schemas' => [
                        'PaginationMeta',
                        'PaginationLinks',
                        'PaginatedResponse',
                    ],
                ],
            ]);
    }

    public function test_swagger_docs_are_restricted_to_admins_in_production(): void
    {
        $originalEnv = app()->environment();
        app()->detectEnvironment(fn () => 'production');

        try {
            $this->get(route('api.docs'))->assertForbidden();
            $this->getJson(route('api.openapi'))->assertForbidden();

            $student = User::factory()->create(['role' => UserRole::Student, 'is_active' => true]);
            $this->actingAs($student)->get(route('api.docs'))->assertForbidden();

            $admin = User::factory()->create(['role' => UserRole::Admin, 'is_active' => true]);
            $this->actingAs($admin)->get(route('api.docs'))->assertOk();
            $this->actingAs($admin)->getJson(route('api.openapi'))->assertOk();
        } finally {
            app()->detectEnvironment(fn () => $originalEnv);
        }
    }
}
