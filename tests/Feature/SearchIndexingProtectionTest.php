<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchIndexingProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_production_environment_blocks_all_search_engine_indexing(): void
    {
        $home = $this->get(route('home'));
        $home->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet')
            ->assertSee('<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">', false);

        $robots = $this->get(route('robots'));
        $robots->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet')
            ->assertSee("User-agent: *\nDisallow: /", false)
            ->assertDontSee('Sitemap:');

        $this->get(route('sitemap'))
            ->assertNotFound()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
    }

    public function test_production_environment_enables_indexing_and_sitemap(): void
    {
        $originalEnv = app()->environment();
        app()->detectEnvironment(fn (): string => 'production');

        try {
            $home = $this->get(route('home'));
            $home->assertOk()
                ->assertHeaderMissing('X-Robots-Tag')
                ->assertSee('<meta name="robots" content="index, follow">', false);

            $robots = $this->get(route('robots'));
            $robots->assertOk()
                ->assertHeaderMissing('X-Robots-Tag')
                ->assertSee('Allow: /', false)
                ->assertSee('Disallow: /admin/', false)
                ->assertSee('Disallow: /api/', false)
                ->assertSee('Disallow: /search', false)
                ->assertSee('Sitemap: '.route('sitemap'), false);

            $this->get(route('sitemap'))
                ->assertOk()
                ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
                ->assertSee('<urlset', false);
        } finally {
            app()->detectEnvironment(fn (): string => $originalEnv);
        }
    }
}
