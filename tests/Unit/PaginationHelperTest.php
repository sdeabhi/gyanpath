<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use App\Models\Subject;
use App\Models\User;
use App\Support\PaginationHelper;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class PaginationHelperTest extends TestCase
{
    use RefreshDatabase;

    public function test_per_page_clamps_values_to_configured_bounds(): void
    {
        $this->assertSame(1, PaginationHelper::perPage(Request::create('/?per_page=0'), 'admin'));
        $this->assertSame(100, PaginationHelper::perPage(Request::create('/?per_page=999'), 'admin'));
        $this->assertSame(25, PaginationHelper::perPage(Request::create('/?per_page=25'), 'admin'));
        $this->assertSame(15, PaginationHelper::perPage(Request::create('/?per_page=invalid'), 'admin'));
    }

    public function test_to_api_array_returns_standardized_payload(): void
    {
        $this->seed(DatabaseSeeder::class);

        $paginator = PaginationHelper::paginate(Subject::query()->ordered(), Request::create('/?per_page=5&page=2'), 'api', 5);
        $payload = PaginationHelper::toApiArray($paginator, fn (Subject $s) => ['slug' => $s->slug]);

        $this->assertCount(5, $payload['data']);
        $this->assertSame(49, $payload['meta']['total']);
        $this->assertSame(10, $payload['meta']['last_page']);
        $this->assertSame(5, $payload['meta']['per_page']);
        $this->assertArrayHasKey('first', $payload['links']);
        $this->assertArrayHasKey('prev', $payload['links']);
        $this->assertArrayHasKey('next', $payload['links']);
        $this->assertArrayHasKey('last', $payload['links']);
    }

    public function test_admin_table_supports_json_api_pagination_and_html_component(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::factory()->create([
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->getJson(route('admin.subjects.index', ['per_page' => 5, 'page' => 2]))
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('meta.current_page', 2)
            ->assertJsonPath('meta.per_page', 5)
            ->assertJsonPath('meta.total', 49)
            ->assertJsonPath('meta.last_page', 10)
            ->assertJsonPath('meta.has_more', true);

        $this->actingAs($admin)
            ->get(route('admin.subjects.index', ['per_page' => 5]))
            ->assertOk()
            ->assertSee('data-api-pagination', false)
            ->assertSee('data-per-page-select', false)
            ->assertSee('aria-label="Pagination"', false);
    }
}
