<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleSwitchingTest extends TestCase
{
    use RefreshDatabase;

    public function test_language_switching_persists_in_session_and_renders_hindi(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('locale.switch', 'hi'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('locale', 'hi');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('सभी विषय', false);

        $this->get(route('locale.switch', 'en'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('locale', 'en');
    }

    public function test_unsupported_locale_returns_not_found(): void
    {
        $this->get(route('locale.switch', 'fr'))
            ->assertNotFound();
    }
}
