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
            || is_file(public_path($clean))
        ) {
            return $clean;
        }

        return 'storage/' . $clean;
    }

    /**
     * Resolve internal leading-slash URLs so subdirectory deployments (e.g. /daskaplama/public) work cleanly.
     */
    public static function resolveUrl(?string $url): ?string
    {
        if ($url === null || $url === '') {
            return null;
        }

        if (
            str_starts_with($url, '#')
            || str_starts_with($url, 'http://')
            || str_starts_with($url, 'https://')
            || str_starts_with($url, 'mailto:')
            || str_starts_with($url, 'tel:')
        ) {
            return $url;
        }

        if (str_starts_with($url, '/')) {
            return url($url);
        }

        return $url;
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

        $selectorMeta = $source['coating_selector'] ?? [];

        if ($dbCoatings->isNotEmpty()) {
            $source['coatings'] = $dbCoatings->map(function (CoatingType $coating) use ($selectorMeta): array {
                $arr = $coating->toTemplateArray();
                $arr['card_image'] = self::assetRelativePath($coating->card_image_path);
                $arr['banner_image'] = self::assetRelativePath($coating->banner_image_path);
                $arr['selector'] = $selectorMeta[$arr['anchor'] ?? ''] ?? null;

                return $arr;
            })->values()->all();
        } else {
            $source['coatings'] = array_map(function (array $arr) use ($selectorMeta): array {
                $arr['selector'] = $selectorMeta[$arr['anchor'] ?? ''] ?? null;

                return $arr;
            }, $source['coatings'] ?? []);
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

        // Sync official documents (İşletme Kayıt Belgesi & Migrasyon Testi Raporu) with Admin Catalog items
        if (! empty($source['documents'])) {
            $docSlugs = collect($source['documents'])->pluck('catalog_slug')->filter()->values()->all();
            if ($docSlugs !== []) {
                $dbDocs = \App\Models\CatalogItem::query()
                    ->with('images')
                    ->whereIn('slug', $docSlugs)
                    ->where('is_published', true)
                    ->get()
                    ->keyBy('slug');

                foreach ($source['documents'] as $docKey => $docData) {
                    $slug = $docData['catalog_slug'] ?? null;
                    if (! $slug || ! $dbDocs->has($slug)) {
                        continue;
                    }

                    $dbItem = $dbDocs->get($slug);
                    $source['documents'][$docKey]['title'] = $dbItem->title;
                    if (filled($dbItem->subtitle)) {
                        $source['documents'][$docKey]['subtitle'] = $dbItem->subtitle;
                    }
                    if (filled($dbItem->description)) {
                        $source['documents'][$docKey]['description'] = $dbItem->description;
                    }
                    if ($dbItem->images->isNotEmpty()) {
                        $source['documents'][$docKey]['pages'] = $dbItem->images
                            ->sortBy('sort_order')
                            ->values()
                            ->map(fn ($img, int $i): array => [
                                'src' => self::assetRelativePath($img->image_path) ?? $img->image_path,
                                'label' => $dbItem->images->count() > 1 ? 'Sayfa ' . ($i + 1) : 'Belge Görseli',
                                'caption' => $img->caption ?: ($dbItem->title . ' — Sayfa ' . ($i + 1)),
                            ])
                            ->all();
                    }
                }
            }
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

        // Independent Mission & Vision blocks for /hakkimizda
        $missionRaw = filled($settings->mission_content ?? null)
            ? (string) $settings->mission_content
            : (string) ($defaults['mission_content'] ?? '');
        $missionImageRaw = $settings->mission_image_path !== null
            ? $settings->mission_image_path
            : ($defaults['mission_image_path'] ?? null);

        $source['about_mission'] = [
            'title' => filled($settings->mission_title ?? null)
                ? (string) $settings->mission_title
                : (string) ($defaults['mission_title'] ?? 'Misyonumuz'),
            'paragraphs' => array_values(array_filter(array_map(
                'trim',
                preg_split('/\r\n\r\n|\n\n/', trim($missionRaw)) ?: []
            ))),
            'image' => filled($missionImageRaw) ? self::assetRelativePath((string) $missionImageRaw) : null,
            'is_visible' => $settings->mission_visible !== null ? (bool) $settings->mission_visible : true,
        ];

        $visionRaw = filled($settings->vision_content ?? null)
            ? (string) $settings->vision_content
            : (string) ($defaults['vision_content'] ?? '');
        $visionImageRaw = $settings->vision_image_path !== null
            ? $settings->vision_image_path
            : ($defaults['vision_image_path'] ?? null);

        $source['about_vision'] = [
            'title' => filled($settings->vision_title ?? null)
                ? (string) $settings->vision_title
                : (string) ($defaults['vision_title'] ?? 'Vizyonumuz'),
            'paragraphs' => array_values(array_filter(array_map(
                'trim',
                preg_split('/\r\n\r\n|\n\n/', trim($visionRaw)) ?: []
            ))),
            'image' => filled($visionImageRaw) ? self::assetRelativePath((string) $visionImageRaw) : null,
            'is_visible' => $settings->vision_visible !== null ? (bool) $settings->vision_visible : true,
        ];

        // Sync OfficialDocument table (Admin -> Belgeler & Analiz Raporları) into $source['documents']
        if (\Illuminate\Support\Facades\Schema::hasTable('official_documents')) {
            $officialDocs = \App\Models\OfficialDocument::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            if ($officialDocs->isNotEmpty()) {
                $mappedDocs = [];
                foreach ($officialDocs as $doc) {
                    $key = match ($doc->slug) {
                        'isletme-kayit-belgesi' => 'isletme_kayit',
                        'migrasyon-testi-raporu' => 'migrasyon_raporu',
                        default => $doc->slug,
                    };

                    $mappedDocs[$key] = [
                        'slug' => $doc->slug,
                        'eyebrow' => $doc->eyebrow,
                        'title' => $doc->title,
                        'subtitle' => $doc->subtitle,
                        'description' => $doc->description,
                        'pdf_path' => self::assetRelativePath($doc->pdf_path) ?? $doc->pdf_path,
                        'pages' => collect($doc->pages ?? [])->map(fn (array $p): array => [
                            'src' => self::assetRelativePath($p['src'] ?? null) ?? ($p['src'] ?? ''),
                            'label' => $p['label'] ?? 'Sayfa',
                            'caption' => $p['caption'] ?? $doc->title,
                        ])->all(),
                        'facts' => $doc->facts ?? [],
                        'results' => $doc->results ?? [],
                    ];
                }
                $source['documents'] = $mappedDocs;
            }
        }

        // Sync HomepageSection table (Admin -> Ana Sayfa & Videolar) into $source['homepage_sections']
        if (\Illuminate\Support\Facades\Schema::hasTable('homepage_sections')) {
            $hpSections = \App\Models\HomepageSection::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            if ($hpSections->isNotEmpty()) {
                $source['homepage_sections'] = $hpSections->mapWithKeys(fn (\App\Models\HomepageSection $s): array => [
                    $s->key => [
                        'key' => $s->key,
                        'label' => $s->label,
                        'eyebrow' => $s->eyebrow,
                        'title' => $s->title,
                        'subtitle' => $s->subtitle,
                        'body' => $s->body,
                        'cta_primary_text' => $s->cta_primary_text,
                        'cta_primary_url' => self::resolveUrl($s->cta_primary_url),
                        'cta_secondary_text' => $s->cta_secondary_text,
                        'cta_secondary_url' => self::resolveUrl($s->cta_secondary_url),
                        'image_path' => self::assetRelativePath($s->image_path) ?? $s->image_path,
                        'video_path' => self::assetRelativePath($s->video_path) ?? $s->video_path,
                        'poster_path' => self::assetRelativePath($s->poster_path) ?? $s->poster_path,
                        'is_visible' => (bool) $s->is_visible,
                        'sort_order' => (int) $s->sort_order,
                    ],
                ])->all();
            }
        }

        // Sync CorporateSection table (Admin -> Hakkımızda Kurumsal Bölümler)
        if (\Illuminate\Support\Facades\Schema::hasTable('corporate_sections')) {
            $corpSections = \App\Models\CorporateSection::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            if ($corpSections->isNotEmpty()) {
                $source['corporate_sections'] = $corpSections->mapWithKeys(function (\App\Models\CorporateSection $sec): array {
                    $rawContent = (string) ($sec->content ?? '');
                    $items = is_array($sec->items)
                        ? array_map(function (array $item): array {
                            if (! empty($item['image'])) {
                                $item['image'] = self::assetRelativePath((string) $item['image']) ?? $item['image'];
                            }

                            return $item;
                        }, $sec->items)
                        : [];

                    return [
                        $sec->key => [
                            'key' => $sec->key,
                            'label' => $sec->label,
                            'eyebrow' => $sec->eyebrow,
                            'title' => $sec->title,
                            'subtitle' => $sec->subtitle,
                            'content' => $sec->content,
                            'paragraphs' => array_values(array_filter(array_map(
                                'trim',
                                preg_split('/\r\n\r\n|\n\n/', trim($rawContent)) ?: []
                            ))),
                            'items' => $items,
                            'image' => filled($sec->image_path) ? self::assetRelativePath($sec->image_path) : null,
                            'sort_order' => (int) $sec->sort_order,
                            'is_visible' => (bool) $sec->is_visible,
                        ],
                    ];
                })->all();
            }
        }

        // Sync SitePage table (Admin -> Sayfalar & SEO)
        if (\Illuminate\Support\Facades\Schema::hasTable('site_pages')) {
            $source['pages'] = \App\Models\SitePage::query()
                ->get()
                ->mapWithKeys(fn (\App\Models\SitePage $p): array => [
                    $p->slug => [
                        'name' => $p->name,
                        'hero_title' => $p->hero_title,
                        'hero_subtitle' => $p->hero_subtitle,
                        'seo_title' => $p->seo_title,
                        'seo_description' => $p->seo_description,
                        'is_published' => (bool) $p->is_published,
                    ],
                ])->all();
        }

        if (filled($settings->favicon_path ?? null)) {
            $source['company']['favicon'] = self::assetRelativePath($settings->favicon_path);
        }
        if (filled($settings->footer_text ?? null)) {
            $source['company']['copyright'] = $settings->footer_text;
        }
        $source['animations_enabled'] = (bool) ($settings->animations_enabled ?? true);

        return $source;
    }
}
