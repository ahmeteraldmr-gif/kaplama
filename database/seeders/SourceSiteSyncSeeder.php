<?php

namespace Database\Seeders;

use App\Models\CorporateSection;
use App\Models\HomepageSection;
use App\Models\OfficialDocument;
use App\Models\SitePage;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SourceSiteSyncSeeder extends Seeder
{
    /**
     * Non-destructively align the database with the verified live source copy
     * from https://demo.acboz.com/daskaplama/public/.
     */
    public function run(): void
    {
        $aboutCfg = config('das_source.home.about', []);
        $aboutParagraphs = $aboutCfg['paragraphs'] ?? [];
        $aboutContent = implode("\n\n", $aboutParagraphs);
        $heroTitle = (string) config('das_source.home.hero.title', 'Kaplamada Uzmanlık, Üretimde Mükemmellik');

        HomepageSection::query()
            ->where('key', 'hero')
            ->update([
                'title' => $heroTitle,
            ]);

        HomepageSection::query()
            ->where('key', 'corporate')
            ->update([
                'eyebrow' => 'HAKKIMIZDA',
                'title' => $aboutCfg['title'] ?? 'DAS ENDÜSTRİYEL KAPLAMA',
                'subtitle' => $aboutParagraphs[0] ?? null,
                'body' => collect(array_slice($aboutParagraphs, 1))->implode("\n\n") ?: null,
            ]);

        SitePage::query()
            ->where('slug', 'home')
            ->update([
                'hero_title' => $heroTitle,
            ]);

        CorporateSection::query()
            ->where('key', 'about')
            ->update([
                'eyebrow' => config('das_source.company.legal_name', 'DAS ENDÜSTRİYEL KAPLAMA'),
                'title' => $aboutCfg['title'] ?? 'DAS ENDÜSTRİYEL KAPLAMA',
                'content' => $aboutContent,
                'items' => $aboutCfg['facts'] ?? [],
            ]);

        CorporateSection::query()
            ->where('key', 'values')
            ->update([
                'items' => [
                    [
                        'title' => 'Kalite',
                        'description' => 'Her uygulamada yüksek kalite standartlarını ve yoğun moleküler ham madde kullanımını esas alırız.',
                    ],
                    [
                        'title' => 'Güven',
                        'description' => 'Şeffaf iletişim, söz verilen teslimat sürelerine sadakat ve uzun vadeli iş ortaklıkları kurarız.',
                    ],
                    [
                        'title' => 'Uzmanlık & Yenilikçilik',
                        'description' => 'PTFE, FEP, PFA, Halar, Rilsan ve diğer floropolimer sistemlerinde gelişen teknolojileri yakından takip ederiz.',
                    ],
                ],
            ]);

        $docs = config('das_source.documents', []);
        if (! empty($docs['isletme_kayit']['description'])) {
            OfficialDocument::query()
                ->where('slug', 'isletme-kayit-belgesi')
                ->update(['description' => $docs['isletme_kayit']['description']]);
        }
        if (! empty($docs['migrasyon_raporu']['description'])) {
            OfficialDocument::query()
                ->where('slug', 'migrasyon-testi-raporu')
                ->update(['description' => $docs['migrasyon_raporu']['description']]);
        }

        $settings = SiteSetting::current();
        if (filled($aboutContent)) {
            $settings->update([
                'about_title' => $aboutCfg['title'] ?? 'DAS ENDÜSTRİYEL KAPLAMA',
                'about_content' => $aboutContent,
            ]);
        }
    }
}
