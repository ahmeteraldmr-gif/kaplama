<?php

namespace Tests\Feature;

use App\Models\CatalogCategory;
use App\Models\CatalogItem;
use App\Models\CatalogItemImage;
use App\Models\CatalogSetting;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'is_admin' => true,
        ]);
    }

    public function test_catalog_admin_routes_block_guests_and_non_admins(): void
    {
        $this->seed(CatalogSeeder::class);
        $item = CatalogItem::query()->firstOrFail();

        $this->get(route('admin.catalog.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.catalog.settings.edit'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.catalog.categories.index'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.catalog.items.store'), [])->assertRedirect(route('admin.login'));
        $this->put(route('admin.catalog.items.update', $item), [])->assertRedirect(route('admin.login'));
        $this->delete(route('admin.catalog.items.destroy', $item))->assertRedirect(route('admin.login'));

        $nonAdmin = User::factory()->create(['is_admin' => false]);

        $this->actingAs($nonAdmin)->get(route('admin.catalog.index'))->assertForbidden();
        $this->actingAs($nonAdmin)->get(route('admin.catalog.settings.edit'))->assertForbidden();
        $this->actingAs($nonAdmin)->post(route('admin.catalog.categories.store'), ['name' => 'Test'])->assertForbidden();
        $this->actingAs($nonAdmin)->put(route('admin.catalog.settings.update'), [])->assertForbidden();
    }

    public function test_admin_can_create_edit_reorder_toggle_and_delete_catalog_item_with_storage_cleanup(): void
    {
        Storage::fake('public');
        $this->seed(CatalogSeeder::class);
        $admin = $this->createAdmin();
        $category = CatalogCategory::query()->firstOrFail();

        $primaryFile = UploadedFile::fake()->image('kaplama-numune.jpg', 900, 700);
        $galleryFile1 = UploadedFile::fake()->image('ek-detay-1.png', 800, 600);
        $galleryFile2 = UploadedFile::fake()->image('ek-detay-2.jpg', 800, 600);

        $createResponse = $this->actingAs($admin)->post(route('admin.catalog.items.store'), [
            'catalog_category_id' => $category->id,
            'title' => 'Özel Teflon Tambur Kaplama',
            'subtitle' => 'SPECIAL PTFE DRUM',
            'page_ref' => 'Sayfa 9',
            'description' => 'Endüstriyel tambur yüzeyi için özel yapışmaz kaplama.',
            'specs_title' => 'Teknik Detaylar',
            'specs_text' => "Yüksek yapışmazlık\nKolay temizlenebilir yüzey",
            'sort_order' => 25,
            'is_published' => '1',
            'is_featured' => '1',
            'primary_image' => $primaryFile,
            'gallery_images' => [$galleryFile1, $galleryFile2],
        ]);

        $createdItem = CatalogItem::query()->where('title', 'Özel Teflon Tambur Kaplama')->firstOrFail();
        $createResponse->assertRedirect(route('admin.catalog.items.edit', $createdItem));

        $createdItem->load('images');
        $this->assertNotNull($createdItem->primary_image_path);
        Storage::disk('public')->assertExists($createdItem->primary_image_path);
        $this->assertCount(2, $createdItem->images);
        foreach ($createdItem->images as $img) {
            Storage::disk('public')->assertExists($img->image_path);
        }

        // Reflects automatically on visitor /katalog page
        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertDontSee('<iframe', false)
            ->assertSee('Özel Teflon Tambur Kaplama')
            ->assertSee('Endüstriyel tambur yüzeyi için özel yapışmaz kaplama.')
            ->assertSee('Yüksek yapışmazlık');

        // Edit title, description, replace primary image
        $oldPrimaryPath = $createdItem->primary_image_path;
        $newPrimaryFile = UploadedFile::fake()->image('yeni-tambur.jpg', 920, 720);

        $this->actingAs($admin)->put(route('admin.catalog.items.update', $createdItem), [
            'catalog_category_id' => $category->id,
            'title' => 'Güncellenmiş Tambur Kaplama',
            'subtitle' => 'UPDATED PTFE DRUM',
            'description' => 'Güncellenmiş tambur açıklaması.',
            'specs_text' => "Güncellenmiş teknik bilgi",
            'sort_order' => 1,
            'is_published' => '1',
            'primary_image' => $newPrimaryFile,
        ])->assertRedirect(route('admin.catalog.items.edit', $createdItem));

        $createdItem->refresh();
        $this->assertSame('Güncellenmiş Tambur Kaplama', $createdItem->title);
        $this->assertNotSame($oldPrimaryPath, $createdItem->primary_image_path);
        Storage::disk('public')->assertMissing($oldPrimaryPath);
        Storage::disk('public')->assertExists($createdItem->primary_image_path);

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('Güncellenmiş Tambur Kaplama')
            ->assertDontSee('Özel Teflon Tambur Kaplama');

        // Toggle published -> hides item from /katalog
        $this->actingAs($admin)
            ->patch(route('admin.catalog.items.toggle-published', $createdItem))
            ->assertRedirect(route('admin.catalog.index'));

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertDontSee('Güncellenmiş Tambur Kaplama');

        // Bulk reorder works cleanly
        $this->actingAs($admin)
            ->patch(route('admin.catalog.order'), [
                'orders' => [$createdItem->id => 99],
            ])
            ->assertRedirect(route('admin.catalog.index'));
        $this->assertSame(99, $createdItem->fresh()->sort_order);

        // Delete item -> removes DB row + all storage files
        $galleryPaths = $createdItem->images->pluck('image_path')->all();
        $currentPrimary = $createdItem->primary_image_path;

        $this->actingAs($admin)
            ->delete(route('admin.catalog.items.destroy', $createdItem))
            ->assertRedirect(route('admin.catalog.index'));

        $this->assertDatabaseMissing('catalog_items', ['id' => $createdItem->id]);
        Storage::disk('public')->assertMissing($currentPrimary);
        foreach ($galleryPaths as $path) {
            Storage::disk('public')->assertMissing($path);
        }
    }

    public function test_admin_can_manage_multi_gallery_images_order_replace_and_delete(): void
    {
        Storage::fake('public');
        $this->seed(CatalogSeeder::class);
        $admin = $this->createAdmin();
        $item = CatalogItem::query()->firstOrFail();

        $imgA = UploadedFile::fake()->image('galeri-a.jpg', 700, 500);
        $imgB = UploadedFile::fake()->image('galeri-b.jpg', 700, 500);

        $this->actingAs($admin)
            ->post(route('admin.catalog.items.images.store', $item), [
                'images' => [$imgA, $imgB],
                'caption' => 'Yeni Galeri Çekimi',
            ])
            ->assertRedirect(route('admin.catalog.items.edit', $item));

        $added = CatalogItemImage::query()
            ->where('catalog_item_id', $item->id)
            ->where('caption', 'Yeni Galeri Çekimi')
            ->get();

        $this->assertCount(2, $added);
        $targetImg = $added->firstOrFail();
        $originalPath = $targetImg->image_path;
        Storage::disk('public')->assertExists($originalPath);

        // Replace image, update caption and sort_order
        $replacement = UploadedFile::fake()->image('galeri-yeni.png', 750, 550);

        $this->actingAs($admin)
            ->patch(route('admin.catalog.items.images.update', [$item, $targetImg]), [
                'caption' => 'Revize Fotoğraf Başlığı',
                'sort_order' => 2,
                'replacement_image' => $replacement,
            ])
            ->assertRedirect(route('admin.catalog.items.edit', $item));

        $targetImg->refresh();
        $this->assertSame('Revize Fotoğraf Başlığı', $targetImg->caption);
        $this->assertSame(2, $targetImg->sort_order);
        Storage::disk('public')->assertMissing($originalPath);
        Storage::disk('public')->assertExists($targetImg->image_path);

        // Delete gallery image -> cleans file on disk
        $newPath = $targetImg->image_path;
        $this->actingAs($admin)
            ->delete(route('admin.catalog.items.images.destroy', [$item, $targetImg]))
            ->assertRedirect(route('admin.catalog.items.edit', $item));

        $this->assertDatabaseMissing('catalog_item_images', ['id' => $targetImg->id]);
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_admin_can_manage_categories_appearance_and_pdf_visibility(): void
    {
        Storage::fake('public');
        $this->seed(CatalogSeeder::class);
        $admin = $this->createAdmin();

        // Create and update category
        $this->actingAs($admin)->post(route('admin.catalog.categories.store'), [
            'name' => 'Özel Savunma Sanayi',
            'subtitle' => 'DEFENSE COATINGS',
            'page_ref' => 'Sayfa 10',
            'sort_order' => 12,
            'is_active' => '1',
        ])->assertRedirect(route('admin.catalog.categories.index'));

        $category = CatalogCategory::query()->where('name', 'Özel Savunma Sanayi')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.catalog.categories.update', $category), [
            'name' => 'Savunma & Havacılık',
            'subtitle' => 'AEROSPACE',
            'page_ref' => 'Sayfa 11',
            'sort_order' => 9,
            'is_active' => '1',
        ])->assertRedirect(route('admin.catalog.categories.index'));

        $this->assertSame('Savunma & Havacılık', $category->fresh()->name);

        // Update appearance & replace PDF
        $newPdf = UploadedFile::fake()->create('das-yeni-katalog-2026.pdf', 512, 'application/pdf');
        $heroImg = UploadedFile::fake()->image('hero-yeni.jpg', 1600, 900);

        $this->actingAs($admin)->put(route('admin.catalog.settings.update'), [
            'hero_eyebrow' => 'YENİ SEZON 2026',
            'hero_title' => 'GÜNCELLENMİŞ DİJİTAL KATALOG',
            'hero_description' => 'Yönetim panelinden güncellenen açıklama.',
            'hero_image' => $heroImg,
            'pdf' => $newPdf,
            'pdf_filename' => 'DAS-Katalog-2026.pdf',
            'pdf_button_text' => 'Yeni Kataloğu İndir',
            'show_pdf_download' => '1',
        ])->assertRedirect(route('admin.catalog.settings.edit'));

        $settings = CatalogSetting::current();
        $this->assertNotNull($settings->pdf_path);
        Storage::disk('public')->assertExists($settings->pdf_path);
        Storage::disk('public')->assertExists($settings->hero_image_path);

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('GÜNCELLENMİŞ DİJİTAL KATALOG')
            ->assertSee('Yönetim panelinden güncellenen açıklama.')
            ->assertSee('Yeni Kataloğu İndir')
            ->assertSee('DAS-Katalog-2026.pdf');

        // Hide PDF download button cleanly
        $this->actingAs($admin)->put(route('admin.catalog.settings.update'), [
            'hero_eyebrow' => 'YENİ SEZON 2026',
            'hero_title' => 'GÜNCELLENMİŞ DİJİTAL KATALOG',
            'hero_description' => 'PDF gizlenmiş görünüm.',
            'pdf_filename' => 'DAS-Katalog-2026.pdf',
            'pdf_button_text' => 'Yeni Kataloğu İndir',
        ])->assertRedirect(route('admin.catalog.settings.edit'));

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertDontSee('Yeni Kataloğu İndir')
            ->assertDontSee('DAS-Katalog-2026.pdf');

        // Deleting empty category works safely
        $this->actingAs($admin)
            ->delete(route('admin.catalog.categories.destroy', $category))
            ->assertRedirect(route('admin.catalog.categories.index'));

        $this->assertDatabaseMissing('catalog_categories', ['id' => $category->id]);
    }
}
