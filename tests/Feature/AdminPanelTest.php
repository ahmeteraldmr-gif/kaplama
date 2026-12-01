<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\GalleryImage;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'is_admin' => true,
        ]);
    }

    public function test_admin_routes_require_authentication_and_admin_role(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $regularUser = User::factory()->create(['is_admin' => false]);

        $this->actingAs($regularUser)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Genel Bakış');
    }

    public function test_admin_can_login_via_login_form(): void
    {
        User::factory()->create([
            'email' => 'yonetici@daskapalam.test',
            'password' => 'Secret1234!',
            'is_admin' => true,
        ]);

        $this->post(route('admin.login.attempt'), [
            'email' => 'yonetici@daskapalam.test',
            'password' => 'Secret1234!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_admin_can_update_site_settings_and_upload_logo(): void
    {
        Storage::fake('public');
        SiteSetting::query()->create(SiteSetting::defaultAttributes());
        $admin = $this->createAdmin();

        $logo = UploadedFile::fake()->image('logo.png', 300, 120);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'brand_name' => 'DAS KAPALAM',
                'site_title' => 'DAS KAPALAM Kurumsal',
                'site_tagline' => 'Yüzey Teknolojileri',
                'site_description' => 'Güncellenmiş kurumsal açıklama.',
                'hero_title' => 'Yeni Hero Başlığı',
                'hero_subtitle' => 'Yeni alt açıklama.',
                'hero_cta_text' => 'Teklif İste',
                'about_title' => 'Hakkımızda',
                'services_section_title' => 'Hizmetlerimiz',
                'projects_section_title' => 'Projelerimiz',
                'why_us_section_title' => 'Neden Biz?',
                'email' => 'iletisim@daskapalam.test',
                'logo' => $logo,
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $settings = SiteSetting::current();
        $this->assertSame('DAS KAPALAM Kurumsal', $settings->site_title);
        $this->assertSame('Yeni Hero Başlığı', $settings->hero_title);
        $this->assertNotNull($settings->logo_path);
        Storage::disk('public')->assertExists($settings->logo_path);

        $this->get(route('services.index'))
            ->assertOk()
            ->assertSee('Teklif İste');
    }

    public function test_admin_can_apply_preset_and_customize_design_dynamically(): void
    {
        SiteSetting::query()->create(SiteSetting::defaultAttributes());
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.design.preset'), ['preset' => 'royal-blue'])
            ->assertRedirect(route('admin.design.edit'));

        $this->get(route('services.index'))
            ->assertOk()
            ->assertSee('--color-primary: #0B1D3A;', false)
            ->assertSee('--color-accent: #3B82F6;', false);

        $this->actingAs($admin)
            ->put(route('admin.design.update'), [
                'theme_mode' => 'dark',
                'color_primary' => '#112233',
                'color_secondary' => '#223344',
                'color_accent' => '#E5B84B',
                'color_background' => '#0E141B',
                'color_surface' => '#18222D',
                'color_text' => '#F8FAFC',
                'color_text_muted' => '#94A3B8',
                'color_button' => '#E5B84B',
                'font_heading' => 'Montserrat',
                'font_body' => 'DM Sans',
                'button_radius' => 16,
                'card_radius' => 20,
            ])
            ->assertRedirect(route('admin.design.edit'));

        $this->get(route('services.index'))
            ->assertOk()
            ->assertSee('--color-primary: #112233;', false)
            ->assertSee('--color-accent: #E5B84B;', false)
            ->assertSee('--radius-button: 16px;', false)
            ->assertSee('--radius-card: 20px;', false)
            ->assertSee("--font-heading: 'Montserrat'", false);
    }

    public function test_admin_can_manage_services_projects_gallery_and_messages(): void
    {
        Storage::fake('public');
        SiteSetting::query()->create(SiteSetting::defaultAttributes());
        $admin = $this->createAdmin();

        // Service CRUD
        $this->actingAs($admin)
            ->post(route('admin.services.store'), [
                'title' => 'Test Kaplama Hizmeti',
                'category' => 'Endüstriyel',
                'short_description' => 'Kısa test açıklaması.',
                'description' => 'Uzun test açıklaması.',
                'specs_text' => "Kalınlık: 20 µm\nStandart: ISO 9001",
                'image' => UploadedFile::fake()->image('service.jpg', 800, 600),
                'is_active' => '1',
                'is_featured' => '1',
            ])
            ->assertRedirect(route('admin.services.index'));

        $service = Service::query()->firstOrFail();
        $this->assertSame('test-kaplama-hizmeti', $service->slug);
        Storage::disk('public')->assertExists($service->image_path);

        // Project CRUD
        $this->actingAs($admin)
            ->post(route('admin.projects.store'), [
                'title' => 'Test Referans Projesi',
                'client_name' => 'Test Holding',
                'category' => 'Mimari',
                'summary' => 'Proje özeti.',
                'cover_image' => UploadedFile::fake()->image('project.jpg', 1000, 750),
                'is_active' => '1',
                'is_featured' => '1',
            ])
            ->assertRedirect(route('admin.projects.index'));

        $project = Project::query()->firstOrFail();
        Storage::disk('public')->assertExists($project->cover_image_path);

        // Gallery Upload & Delete
        $this->actingAs($admin)
            ->post(route('admin.gallery.store'), [
                'project_id' => $project->id,
                'title' => 'Uygulama Görseli',
                'images' => [UploadedFile::fake()->image('gal.png', 900, 700)],
            ])
            ->assertRedirect(route('admin.gallery.index'));

        $galleryImage = GalleryImage::query()->firstOrFail();
        Storage::disk('public')->assertExists($galleryImage->image_path);

        $this->actingAs($admin)
            ->delete(route('admin.gallery.destroy', $galleryImage))
            ->assertRedirect(route('admin.gallery.index'));
        $this->assertDatabaseMissing(GalleryImage::class, ['id' => $galleryImage->id]);

        // Contact Message Management
        $msg = ContactMessage::query()->create([
            'name' => 'Zeynep Yıldız',
            'email' => 'zeynep@test.local',
            'message' => 'Test mesaj içeriği en az on karakter.',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.messages.read', $msg))
            ->assertRedirect(route('admin.messages.index'));
        $this->assertTrue($msg->fresh()->is_read);

        $this->actingAs($admin)
            ->delete(route('admin.messages.destroy', $msg))
            ->assertRedirect(route('admin.messages.index'));
        $this->assertDatabaseMissing(ContactMessage::class, ['id' => $msg->id]);
    }
}
