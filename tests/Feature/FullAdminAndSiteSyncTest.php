<?php

namespace Tests\Feature;

use App\Models\CoatingType;
use App\Models\GalleryImage;
use App\Models\Sector;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FullAdminAndSiteSyncTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'is_admin' => true,
        ]);
    }

    public function test_new_admin_modules_reject_guests_and_non_admins(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('admin.coatings.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.sectors.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('admin.login'));

        $nonAdmin = User::factory()->create(['is_admin' => false]);

        $this->actingAs($nonAdmin)->get(route('admin.coatings.index'))->assertForbidden();
        $this->actingAs($nonAdmin)->get(route('admin.sectors.index'))->assertForbidden();
        $this->actingAs($nonAdmin)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_admin_can_manage_coatings_and_changes_reflect_on_public_pages(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
        $admin = $this->createAdmin();

        $cardFile = UploadedFile::fake()->image('yeni-kaplama-card.jpg', 800, 600);
        $bannerFile = UploadedFile::fake()->image('yeni-kaplama-banner.jpg', 1200, 700);

        $this->actingAs($admin)
            ->post(route('admin.coatings.store'), [
                'number' => '10',
                'short_name' => 'ELASTOMER',
                'list_title' => 'Elastomer Özel Kaplama',
                'name' => 'ELASTOMER Özel Endüstriyel Kaplama',
                'home_summary' => 'Özel darbe ve aşınma direnci sağlayan kaplama çözümü.',
                'paragraphs_text' => "Yüksek esneklik ve sızdırmazlık sağlar.",
                'specs_text' => "Esneklik: Yüksek\nUygulama: Sprey",
                'temperature_resistance' => '180 C',
                'chemical_resistance' => 'Asit ve bazlara karşı dirençli',
                'sort_order' => 10,
                'is_active' => '1',
                'card_image' => $cardFile,
                'banner_image' => $bannerFile,
            ])
            ->assertRedirect(route('admin.coatings.index'));

        $coating = CoatingType::query()->where('short_name', 'ELASTOMER')->firstOrFail();
        Storage::disk('public')->assertExists($coating->card_image_path);
        Storage::disk('public')->assertExists($coating->banner_image_path);

        $this->get(route('technologies.index'))
            ->assertOk()
            ->assertSee('ELASTOMER Özel Endüstriyel Kaplama')
            ->assertSee('Yüksek esneklik ve sızdırmazlık sağlar.');

        $this->get(route('coatings.show', $coating->slug))
            ->assertOk()
            ->assertSee('ELASTOMER Özel Endüstriyel Kaplama')
            ->assertSee('180 C');

        $oldCard = $coating->card_image_path;
        $oldBanner = $coating->banner_image_path;

        $this->actingAs($admin)
            ->delete(route('admin.coatings.destroy', $coating))
            ->assertRedirect(route('admin.coatings.index'));

        $this->assertDatabaseMissing('coating_types', ['id' => $coating->id]);
        Storage::disk('public')->assertMissing($oldCard);
        Storage::disk('public')->assertMissing($oldBanner);
    }

    public function test_admin_can_manage_sectors_and_gallery_syncs_to_public_gallery(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
        $admin = $this->createAdmin();

        $sectorImg = UploadedFile::fake()->image('otomotiv-sektor.jpg', 900, 600);

        $this->actingAs($admin)
            ->post(route('admin.sectors.store'), [
                'number' => '07',
                'name' => 'Otomotiv Kalıp Sanayi',
                'description' => 'Otomotiv kalıp ve fikstür kaplamaları.',
                'sort_order' => 7,
                'is_active' => '1',
                'image' => $sectorImg,
            ])
            ->assertRedirect(route('admin.sectors.index'));

        $sector = Sector::query()->where('name', 'Otomotiv Kalıp Sanayi')->firstOrFail();
        Storage::disk('public')->assertExists($sector->image_path);

        $this->get(route('sectors.index'))
            ->assertOk()
            ->assertSee('Otomotiv Kalıp Sanayi');

        // Upload & update categorized gallery image
        $galFile = UploadedFile::fake()->image('yeni-galeri.jpg', 800, 600);
        $this->actingAs($admin)
            ->post(route('admin.gallery.store'), [
                'category' => 'endustriyel',
                'title' => 'Test Galeri Fotoğrafı',
                'images' => [$galFile],
            ])
            ->assertRedirect(route('admin.gallery.index'));

        $gal = GalleryImage::query()->where('title', 'Test Galeri Fotoğrafı')->firstOrFail();
        Storage::disk('public')->assertExists($gal->image_path);

        $this->get(route('gallery.index'))
            ->assertOk()
            ->assertSee('storage/' . $gal->image_path);

        // Clean up
        $sectorPath = $sector->image_path;
        $galPath = $gal->image_path;
        $this->actingAs($admin)->delete(route('admin.sectors.destroy', $sector));
        $this->actingAs($admin)->delete(route('admin.gallery.destroy', $gal));
        Storage::disk('public')->assertMissing($sectorPath);
        Storage::disk('public')->assertMissing($galPath);
    }

    public function test_admin_site_settings_changes_reflect_on_public_pages(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'brand_name' => 'DAS KAPLAMA PRO',
                'site_title' => 'DAS KAPLAMA — Test SEO Başlığı',
                'site_description' => 'Güncel test meta açıklaması.',
                'hero_eyebrow' => 'ENDÜSTRİYEL UZMANLIK',
                'hero_title' => 'GÜNCEL HERO BAŞLIĞI',
                'hero_subtitle' => 'Güncellenmiş ana sayfa alt açıklaması.',
                'hero_cta_text' => 'Teklif Al',
                'about_title' => 'GÜNCEL HAKKIMIZDA BAŞLIĞI',
                'about_content' => 'Yönetim panelinden güncellenmiş kurumsal paragraf.',
                'services_section_title' => 'Hizmetler',
                'projects_section_title' => 'Projeler',
                'why_us_section_title' => 'Neden Biz',
                'phone' => '+90 212 999 88 77',
                'email' => 'yeni@daskaplama.test',
                'address' => 'Beylikdüzü Yeni Tesis Adresi',
                'seo_home_title' => 'Özel Ana Sayfa SEO',
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Özel Ana Sayfa SEO')
            ->assertSee('GÜNCEL HERO BAŞLIĞI')
            ->assertSee('Güncellenmiş ana sayfa alt açıklaması.')
            ->assertSee('yeni@daskaplama.test');

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('GÜNCEL HAKKIMIZDA BAŞLIĞI')
            ->assertSee('Yönetim panelinden güncellenmiş kurumsal paragraf.');

        $this->get(route('contact.index'))
            ->assertOk()
            ->assertSee('+90 212 999 88 77')
            ->assertSee('yeni@daskaplama.test')
            ->assertSee('Beylikdüzü Yeni Tesis Adresi');
    }

    public function test_admin_can_manage_users_with_self_protection(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Yeni Editör',
                'email' => 'editor@daskaplama.test',
                'password' => 'StrongPass2026!',
                'password_confirmation' => 'StrongPass2026!',
                'is_admin' => '1',
            ])
            ->assertRedirect(route('admin.users.index'));

        $created = User::query()->where('email', 'editor@daskaplama.test')->firstOrFail();
        $this->assertTrue($created->is_admin);

        // Self-demotion prevented
        $this->actingAs($admin)
            ->put(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
            ])
            ->assertSessionHasErrors('is_admin');

        // Self-deletion prevented
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertSessionHasErrors('user');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Deleting another user succeeds
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $created))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }
}
