<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_loads_successfully_with_seeded_subjects(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('GyanPath');
        $response->assertSee('Reasoning');
        $response->assertSee('INDIAN CONSTITUTION');
        $response->assertSee('View all 49 subjects');
        $response->assertSee('<link rel="canonical"', false);
    }
}
