<?php

namespace Database\Seeders;

use App\Models\CatalogCategory;
use App\Models\CatalogItem;
use App\Models\CatalogItemImage;
use App\Models\CatalogSetting;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    /**
     * Featured item slugs from the initial 2024 PDF catalog showcase.
     *
     * @var list<string>
     */
    private const FEATURED_SLUGS = [
        'ptfe-hassas-kalip-plaka',
        'xylan-baglanti-elemanlari',
        'gida-firin-ekmek-tepsileri',
        'ayakkabi-kaucuk-kaliplari',
    ];

    /**
     * Seed catalog settings, categories, items, and gallery images from digital_catalog config.
     */
    public function run(): void
    {
        static::ensureSeeded();
    }

    /**
     * Idempotent initial import of the 2024 PDF catalog into the database.
     */
    public static function ensureSeeded(): void
    {
        if (CatalogSetting::query()->exists() && CatalogCategory::query()->exists()) {
            return;
        }

        $config = config('digital_catalog', []);
        $meta = $config['meta'] ?? [];

        if (CatalogSetting::query()->doesntExist()) {
            CatalogSetting::query()->create([
                'hero_eyebrow' => $meta['hero_eyebrow'] ?? 'DAS ENDÜSTRİYEL KAPLAMA — KATALOG 2024',
                'hero_title' => $meta['hero_title'] ?? 'DİJİTAL ÜRÜN & UYGULAMA KATALOĞU',
                'hero_description' => $meta['hero_description'] ?? '',
                'hero_image_path' => $meta['hero_image'] ?? 'images/hero-industrial.jpg',
                'pdf_path' => $meta['pdf_path'] ?? 'source-assets/2024/11/DAS-Katalog-2024-1.pdf',
                'pdf_filename' => $meta['pdf_filename'] ?? 'DAS-Katalog-2024-1.pdf',
                'pdf_button_text' => 'Orijinal Katalog PDF İndir',
                'show_pdf_download' => true,
            ]);
        }

        if (CatalogCategory::query()->exists()) {
            return;
        }

        $categoryMap = [];
        $catOrder = 1;

        foreach (($config['categories'] ?? []) as $cat) {
            if (($cat['id'] ?? '') === 'all') {
                continue;
            }

            $createdCategory = CatalogCategory::query()->create([
                'slug' => $cat['id'],
                'name' => $cat['label'],
                'subtitle' => $cat['subtitle'] ?? null,
                'page_ref' => $cat['page_ref'] ?? null,
                'sort_order' => $catOrder++,
                'is_active' => true,
            ]);

            $categoryMap[$cat['id']] = $createdCategory->id;
        }

        $itemOrder = 1;

        foreach (($config['items'] ?? []) as $item) {
            $categoryId = $categoryMap[$item['category'] ?? ''] ?? reset($categoryMap);
            if (! $categoryId) {
                continue;
            }

            $catalogItem = CatalogItem::query()->create([
                'catalog_category_id' => $categoryId,
                'slug' => $item['id'],
                'title' => $item['title'],
                'subtitle' => $item['subtitle'] ?? null,
                'page_ref' => $item['page_ref'] ?? null,
                'primary_image_path' => $item['image'] ?? null,
                'description' => $item['description'] ?? null,
                'specs_title' => $item['specs_title'] ?? null,
                'specs' => $item['specs'] ?? [],
                'sort_order' => $itemOrder++,
                'is_published' => true,
                'is_featured' => in_array($item['id'], self::FEATURED_SLUGS, true),
            ]);

            $galleryOrder = 1;
            foreach (($item['gallery'] ?? []) as $galleryEntry) {
                CatalogItemImage::query()->create([
                    'catalog_item_id' => $catalogItem->id,
                    'image_path' => $galleryEntry['src'],
                    'caption' => $galleryEntry['caption'] ?? null,
                    'sort_order' => $galleryOrder++,
                ]);
            }
        }
    }
}
