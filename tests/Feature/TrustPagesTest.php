<?php

namespace Tests\Feature;

use Database\Seeders\PageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrustPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_trust_and_policy_pages_load_successfully(): void
    {
        $this->seed(PageSeeder::class);

        $routes = [
            'pages.about' => 'About Us',
            'pages.contact' => 'Contact Us',
            'pages.privacy' => 'Privacy Policy',
            'pages.terms' => 'Terms and Conditions',
            'pages.disclaimer' => 'Disclaimer',
            'pages.editorial' => 'Editorial Policy',
        ];

        foreach ($routes as $name => $heading) {
            $this->get(route($name))
                ->assertOk()
                ->assertSee($heading);
        }
    }
}
