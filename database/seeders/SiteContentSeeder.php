<?php

namespace Database\Seeders;

use App\Models\CoatingType;
use App\Models\GalleryImage;
use App\Models\Sector;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    /**
     * Import initial coatings, sectors, and gallery images from verified source config.
     */
    public function run(): void
    {
        static::ensureSeeded();
    }

    /**
     * Idempotently populate coatings, sectors, and gallery tables when empty.
     */
    public static function ensureSeeded(): void
    {
        $source = config('das_source', []);

        if (CoatingType::query()->doesntExist()) {
            $order = 1;
            foreach (($source['coatings'] ?? []) as $coating) {
                CoatingType::query()->create([
                    'slug' => $coating['slug'],
                    'number' => $coating['number'] ?? sprintf('%02d', $order),
                    'list_title' => $coating['list_title'],
                    'short_name' => $coating['short_name'],
                    'name' => $coating['name'],
                    'anchor' => $coating['anchor'] ?? $coating['slug'],
                    'home_summary' => $coating['home_summary'] ?? '',
                    'paragraphs' => $coating['paragraphs'] ?? [],
                    'specs' => $coating['specs'] ?? [],
                    'temperature_resistance' => $coating['temperature_resistance'] ?? null,
                    'chemical_resistance' => $coating['chemical_resistance'] ?? null,
                    'card_image_path' => $coating['card_image'] ?? null,
                    'banner_image_path' => $coating['banner_image'] ?? null,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]);
            }
        }

        if (Sector::query()->doesntExist()) {
            $order = 1;
            foreach (($source['sectors'] ?? []) as $sector) {
                Sector::query()->create([
                    'slug' => $sector['slug'] ?? null,
                    'number' => $sector['number'] ?? sprintf('%02d', $order),
                    'name' => $sector['name'],
                    'description' => $sector['description'] ?? null,
                    'image_path' => $sector['image'] ?? null,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]);
            }
        }

        if (GalleryImage::query()->whereIn('category', ['gida', 'endustriyel'])->doesntExist()) {
            $order = 1;
            foreach (($source['gallery']['gida'] ?? []) as $idx => $imgPath) {
                GalleryImage::query()->create([
                    'category' => 'gida',
                    'title' => 'Gıda Uygulaması #' . ($idx + 1),
                    'caption' => 'Gıda ve Mutfak Ekipmanları Kaplama Uygulamaları',
                    'image_path' => $imgPath,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]);
            }

            foreach (($source['gallery']['endustriyel'] ?? []) as $idx => $imgPath) {
                GalleryImage::query()->create([
                    'category' => 'endustriyel',
                    'title' => 'Endüstriyel Uygulama #' . ($idx + 1),
                    'caption' => 'Endüstriyel Yüzey ve Kaplama Uygulamaları',
                    'image_path' => $imgPath,
                    'sort_order' => $order++,
                    'is_active' => true,
                ]);
            }
        }
    }
}
