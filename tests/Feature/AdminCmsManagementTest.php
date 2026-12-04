<?php

namespace Tests\Feature;

use App\Models\HomepageSection;
use App\Models\MediaAsset;
use App\Models\OfficialDocument;
use App\Models\SitePage;
use App\Models\User;
use Database\Seeders\AdminCmsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCmsManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminCmsSeeder::class);
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_open_all_new_cms_screens(): void
    {
        $routes = [
            route('admin.homepage.index'),
            route('admin.media.index'),
            route('admin.pages.index'),
            route('admin.documents.index'),
            route('admin.coatings.index'),
            route('admin.sectors.index'),
            route('admin.gallery.index'),
            route('admin.catalog.index'),
            route('admin.settings.edit'),
            route('admin.design.edit'),
        ];

        foreach ($routes as $url) {
            $this->actingAs($this->admin)->get($url)->assertOk();
        }
    }

    public function test_homepage_section_edit_and_visibility_toggle_reflect_live_on_homepage(): void
    {
        $hero = HomepageSection::query()->where('key', 'hero')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.homepage.update', $hero), [
                'label' => $hero->label,
                'title' => 'CANLI TEST HERO BAŞLIĞI',
                'subtitle' => 'Canlı test alt açıklaması.',
                'cta_primary_text' => 'Test Keşfet',
                'cta_primary_url' => '#kaplama-teknolojileri',
                'sort_order' => 1,
                'is_visible' => 1,
            ])
            ->assertRedirect(route('admin.homepage.index'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('CANLI TEST HERO BAŞLIĞI')
            ->assertSee('Canlı test alt açıklaması.')
            ->assertSee('Test Keşfet')
            ->assertSee('/videos/hero-kaplama-hatti.mp4', false)
            ->assertSee('/videos/uretim-tava-kaplama.mp4', false)
            ->assertDontSee('/storage/videos/', false);

        $videoSec = HomepageSection::query()->where('key', 'video_showcase')->firstOrFail();
        $this->actingAs($this->admin)
            ->patch(route('admin.homepage.toggle', $videoSec))
            ->assertRedirect(route('admin.homepage.index'));

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('id="uretim-hatti"', false);
    }

    public function test_media_library_upload_update_soft_delete_and_restore(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('test-kaplama.jpg', 800, 600);

        $this->actingAs($this->admin)
            ->post(route('admin.media.store'), [
                'type' => 'image',
                'title' => 'Test Stüdyo Fotoğrafı',
                'alt_text' => 'Test alt metin',
                'usage_hint' => 'Test Alanı',
                'file' => $file,
            ])
            ->assertRedirect(route('admin.media.index', ['filter' => 'image']));

        $asset = MediaAsset::query()->where('title', 'Test Stüdyo Fotoğrafı')->firstOrFail();
        Storage::disk('public')->assertExists($asset->file_path);

        $this->actingAs($this->admin)
            ->put(route('admin.media.update', $asset), [
                'title' => 'Güncel Stüdyo Fotoğrafı',
                'alt_text' => 'Güncel alt',
            ])
            ->assertRedirect(route('admin.media.index'));

        $this->assertDatabaseHas('media_assets', ['id' => $asset->id, 'title' => 'Güncel Stüdyo Fotoğrafı']);

        // Soft delete -> Restore -> Force delete
        $this->actingAs($this->admin)->delete(route('admin.media.destroy', $asset))->assertRedirect();
        $this->assertSoftDeleted('media_assets', ['id' => $asset->id]);

        $this->actingAs($this->admin)->post(route('admin.media.restore', $asset->id))->assertRedirect();
        $this->assertNotSoftDeleted('media_assets', ['id' => $asset->id]);
    }

    public function test_official_document_crud_soft_delete_restore_and_live_about_sync(): void
    {
        $doc = OfficialDocument::query()->where('slug', 'isletme-kayit-belgesi')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.documents.update', $doc), [
                'slug' => $doc->slug,
                'eyebrow' => $doc->eyebrow,
                'title' => 'İşletme Kayıt Belgesi (Güncel)',
                'subtitle' => $doc->subtitle,
                'description' => 'Güncellenmiş resmi işletme kayıt açıklaması.',
                'facts_text' => "Kayıt No: TR-34-K-273082\nİlk Veriliş Tarihi: 16/04/2024",
                'sort_order' => 1,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.documents.index'));

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('İşletme Kayıt Belgesi (Güncel)')
            ->assertSee('TR-34-K-273082')
            ->assertDontSee('ISO 9001');

        // Soft delete & restore
        $this->actingAs($this->admin)->delete(route('admin.documents.destroy', $doc))->assertRedirect();
        $this->assertSoftDeleted('official_documents', ['id' => $doc->id]);
        $this->actingAs($this->admin)->post(route('admin.documents.restore', $doc->id))->assertRedirect();
        $this->assertNotSoftDeleted('official_documents', ['id' => $doc->id]);
    }

    public function test_site_page_seo_update_works(): void
    {
        $page = SitePage::query()->where('slug', 'home')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.pages.update', $page), [
                'name' => 'Ana Sayfa',
                'hero_title' => 'Ana Sayfa Başlık',
                'seo_title' => 'DAS KAPLAMA — Güncel SEO',
                'seo_description' => 'Güncel meta açıklaması.',
                'sort_order' => 1,
                'is_published' => 1,
            ])
            ->assertRedirect(route('admin.pages.index'));

        $this->assertDatabaseHas('site_pages', [
            'slug' => 'home',
            'seo_title' => 'DAS KAPLAMA — Güncel SEO',
        ]);
    }
}
