<?php

namespace App\Services;

use App\Models\CoatingType;
use App\Models\GalleryImage;
use App\Models\Sector;
use App\Models\SiteSetting;
use Database\Seeders\SiteContentSeeder;

class SiteSourceResolver
{
    /**
     * Resolve public asset path relative to public/ for asset() helper compatibility.
     */
    public static function assetRelativePath(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        $clean = ltrim($path, '/');

        if (
            str_starts_with($clean, 'catalog-assets/')
            || str_starts_with($clean, 'images/')
            || str_starts_with($clean, 'source-assets/')
            || str_starts_with($clean, 'storage/')
        ) {
            return $clean;
        }

        return 'storage/' . $clean;
    }

    /**
     * Build unified site content combining verified source defaults with admin DB edits.
     *
     * @return array<string, mixed>
     */
    public function resolve(): array
    {
        SiteContentSeeder::ensureSeeded();

        $source = config('das_source', []);
        $settings = SiteSetting::current();
        $defaults = SiteSetting::defaultAttributes();

        // Sync active Coatings from DB
        $dbCoatings = CoatingType::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($dbCoatings->isNotEmpty()) {
            $source['coatings'] = $dbCoatings->map(function (CoatingType $coating): array {
                $arr = $coating->toTemplateArray();
                $arr['card_image'] = self::assetRelativePath($coating->card_image_path);
                $arr['banner_image'] = self::assetRelativePath($coating->banner_image_path);

                return $arr;
            })->values()->all();
        }

        // Sync active Sectors from DB
        $dbSectors = Sector::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($dbSectors->isNotEmpty()) {
            $source['sectors'] = $dbSectors->map(function (Sector $sector): array {
                $arr = $sector->toTemplateArray();
                $arr['image'] = self::assetRelativePath($sector->image_path);

                return $arr;
            })->values()->all();
        }

        // Sync active Gallery Images from DB
        $dbGalleryGida = GalleryImage::query()
            ->where('is_active', true)
            ->where('category', 'gida')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->pluck('image_path')
            ->map(fn (string $p): ?string => self::assetRelativePath($p))
            ->filter()
            ->values()
            ->all();

        $dbGalleryIndustrial = GalleryImage::query()
            ->where('is_active', true)
            ->where('category', 'endustriyel')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->pluck('image_path')
            ->map(fn (string $p): ?string => self::assetRelativePath($p))
            ->filter()
            ->values()
            ->all();

        if ($dbGalleryGida !== []) {
            $source['gallery']['gida'] = $dbGalleryGida;
        }
        if ($dbGalleryIndustrial !== []) {
            $source['gallery']['endustriyel'] = $dbGalleryIndustrial;
        }

        // Apply Admin SiteSetting overrides only when explicitly customized beyond neutral placeholders
        if (filled($settings->brand_name) && $settings->brand_name !== $defaults['brand_name']) {
            $source['company']['name'] = $settings->brand_name;
        }
        if (filled($settings->logo_path)) {
            $source['company']['logo_icon'] = self::assetRelativePath($settings->logo_path);
        }
        if (filled($settings->phone)) {
            $source['company']['phone'] = $settings->phone;
            $source['company']['phone_href'] = preg_replace('/[^+\d]/', '', $settings->phone);
        }
        if (filled($settings->whatsapp)) {
            $waDigits = preg_replace('/[^\d]/', '', $settings->whatsapp);
            if ($waDigits !== '') {
                $source['company']['whatsapp_href'] = 'https://wa.me/' . $waDigits;
            }
        }
        if (filled($settings->email)) {
            $source['company']['email'] = $settings->email;
        }
        if (filled($settings->address)) {
            $source['company']['address'] = $settings->address;
        }

        if (filled($settings->hero_image_path)) {
            $source['home']['hero']['image'] = self::assetRelativePath($settings->hero_image_path);
        }
        if (filled($settings->hero_eyebrow) && $settings->hero_eyebrow !== $defaults['hero_eyebrow']) {
            $source['home']['hero']['eyebrow'] = $settings->hero_eyebrow;
        }
        if (filled($settings->hero_title) && $settings->hero_title !== $defaults['hero_title']) {
            $source['home']['hero']['title'] = $settings->hero_title;
        }
        if (filled($settings->hero_subtitle) && $settings->hero_subtitle !== $defaults['hero_subtitle']) {
            $source['home']['hero']['description'] = $settings->hero_subtitle;
        }

        if (filled($settings->about_title) && $settings->about_title !== $defaults['about_title']) {
            $source['home']['about']['title'] = $settings->about_title;
        }
        if (filled($settings->about_content) && $settings->about_content !== $defaults['about_content']) {
            $paragraphs = preg_split('/\r\n\r\n|\n\n/', trim($settings->about_content)) ?: [$settings->about_content];
            $source['home']['about']['paragraphs'] = array_values(array_filter(array_map('trim', $paragraphs)));
        }

        return $source;
    }
}
