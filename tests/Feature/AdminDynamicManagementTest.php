<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDynamicManagementTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create([
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_manage_pages_and_public_page_respects_status(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = $this->adminUser();

        $about = Page::query()->where('slug', 'about')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.pages.index'))
            ->assertOk()
            ->assertSee('About Us');

        $this->actingAs($admin)
            ->putJson(route('admin.pages.update', $about), [
                'slug' => 'about',
                'title_en' => 'About GyanPath Platform',
                'content_en' => 'Updated dynamic about page content.',
                'status' => ContentStatus::Published->value,
                'sort_order' => 1,
            ])
            ->assertOk()
            ->assertJsonPath('data.title_en', 'About GyanPath Platform');

        $this->get(route('pages.about'))
            ->assertOk()
            ->assertSee('About GyanPath Platform')
            ->assertSee('Updated dynamic about page content.');

        // Unpublishing hides the public page
        $this->actingAs($admin)
            ->putJson(route('admin.pages.update', $about), [
                'slug' => 'about',
                'title_en' => 'About GyanPath Platform',
                'status' => ContentStatus::Draft->value,
                'sort_order' => 1,
            ])
            ->assertOk();

        $this->get(route('pages.about'))->assertNotFound();

        // Newly created custom page is publicly accessible at /{slug} and clickable in admin
        $this->actingAs($admin)
            ->postJson(route('admin.pages.store'), [
                'title_en' => 'Abhinandan Prajapati',
                'title_hi' => 'अभिनंदन प्रजापति',
                'slug' => 'Abhinandan-prajapati',
                'content_en' => 'Custom page body.',
                'status' => ContentStatus::Published->value,
                'sort_order' => 0,
            ])
            ->assertCreated()
            ->assertJsonPath('data.slug', 'abhinandan-prajapati');

        $this->get('/abhinandan-prajapati')
            ->assertOk()
            ->assertSee('Abhinandan Prajapati')
            ->assertSee('Custom page body.');

        // Case-insensitive lookup keeps previously mixed-case URLs working
        $this->get('/Abhinandan-prajapati')
            ->assertOk()
            ->assertSee('Abhinandan Prajapati');

        // Reserved system slugs are blocked
        $this->actingAs($admin)
            ->postJson(route('admin.pages.store'), [
                'title_en' => 'Fake Admin',
                'slug' => 'admin',
                'status' => ContentStatus::Published->value,
                'sort_order' => 0,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['slug']);

        // Non-existent slug still returns 404
        $this->get('/does-not-exist-page')->assertNotFound();
    }

    public function test_admin_can_update_site_settings_and_frontend_reflects_changes(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('Branding & Hero Copy');

        $this->actingAs($admin)
            ->putJson(route('admin.settings.update'), [
                'settings' => [
                    'hero_headline' => ['value_en' => 'Master Every Competitive Exam'],
                    'ads_enabled' => ['value_en' => '0'],
                    'announcement_enabled' => ['value_en' => '1'],
                    'announcement_text' => ['value_en' => 'New Reasoning Mock Test Live!'],
                    'home_featured_subjects_count' => ['value_en' => '4'],
                    'home_recent_lessons_count' => ['value_en' => '2'],
                ],
            ])
            ->assertOk();

        $this->assertSame('Master Every Competitive Exam', SiteSetting::getValue('hero_headline'));
        $this->assertFalse(SiteSetting::getBool('ads_enabled'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Master Every Competitive Exam')
            ->assertSee('New Reasoning Mock Test Live!')
            ->assertDontSee('728×90 Featured Banner Placeholder');
    }

    public function test_admin_media_library_uploads_valid_image_blocks_unsafe_files_and_deletes(): void
    {
        Storage::fake('public');
        $admin = $this->adminUser();

        // Reject unsafe SVG/PHP uploads
        $this->actingAs($admin)
            ->postJson(route('admin.media.store'), [
                'file' => UploadedFile::fake()->create('exploit.svg', 10, 'image/svg+xml'),
            ])
            ->assertStatus(422);

        $this->actingAs($admin)
            ->postJson(route('admin.media.store'), [
                'file' => UploadedFile::fake()->create('shell.php', 10, 'text/x-php'),
            ])
            ->assertStatus(422);

        // Upload valid PNG image
        $uploadResponse = $this->actingAs($admin)
            ->postJson(route('admin.media.store'), [
                'file' => UploadedFile::fake()->image('diagram.png', 400, 300),
            ])
            ->assertCreated();

        $filename = (string) $uploadResponse->json('data.filename');
        Storage::disk('public')->assertExists("media/{$filename}");

        $this->actingAs($admin)
            ->get(route('admin.media.index'))
            ->assertOk()
            ->assertSee($filename);

        // Path traversal rejected
        $this->actingAs($admin)
            ->deleteJson(route('admin.media.destroy', 'bad.php'))
            ->assertNotFound();

        // Valid delete succeeds
        $this->actingAs($admin)
            ->deleteJson(route('admin.media.destroy', $filename))
            ->assertOk();

        Storage::disk('public')->assertMissing("media/{$filename}");
    }
}
