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
                'seo_title' => 'DAS Kaplama | Endüstriyel Kaplama Çözümleri',
                'seo_description' => 'DAS Kaplama — PTFE, PFA, FEP, Halar, Rilsan ve endüstriyel yapışmaz kaplama teknolojilerinde güvenilir yüzey çözümleri.',
            ]);

        $pageSeoDefaults = [
            'hakkimizda' => [
                'seo_title' => 'Hakkımızda, Tesis & Belgeler | DAS Kaplama',
                'seo_description' => '500 m² kapalı alanda otomatik sprey hattı ile hizmet veren DAS Kaplama üretim tesisi, İşletme Kayıt Belgesi (TR-34-K-273082) ve Intertek migrasyon raporu.',
            ],
            'kaplama-teknolojileri' => [
                'seo_title' => 'Kaplama Teknolojileri | DAS Kaplama',
                'seo_description' => 'PTFE, FEP, PFA, Xylan, Halar, Rilsan, Silikon, Granit ve Seramik endüstriyel kaplama teknolojilerinin teknik özellikleri ve sıcaklık dayanımları.',
            ],
            'kaplama-cesitleri' => [
                'seo_title' => 'Kaplama Çeşitleri | DAS Kaplama',
                'seo_description' => 'Endüstriyel kullanım için PTFE, FEP, PFA, Xylan, Halar, Rilsan, Silikon, Granit ve Seramik kaplama çeşitleri ve teknik dayanım parametreleri.',
            ],
            'sektorler' => [
                'seo_title' => 'Sektörler | DAS Kaplama',
                'seo_description' => 'Gıda, evsel ürünler, mutfak ekipmanları, tekstil, kimya, ambalaj ve genel endüstriyel ekipmanlar için kaplama uygulamaları — DAS Kaplama.',
            ],
            'galeri' => [
                'seo_title' => 'Fotoğraf ve Video Galerisi | DAS Kaplama',
                'seo_description' => 'DAS Kaplama gıda ve endüstriyel yüzey kaplama uygulama fotoğrafları ile otomatik kaplama hattı üretim videoları.',
            ],
            'katalog' => [
                'seo_title' => 'Dijital Ürün ve Uygulama Kataloğu | DAS Kaplama',
                'seo_description' => 'DAS Kaplama dijital kataloğu: kaplama çeşitleri, yüzey hazırlığı, laboratuvar kontrolleri, sektörel uygulamalar ve indirilebilir PDF katalog.',
            ],
            'iletisim' => [
                'seo_title' => 'İletişim ve Teklif Al | DAS Kaplama',
                'seo_description' => 'DAS Kaplama Beylikdüzü İstanbul üretim tesisi iletişim bilgileri, telefon, WhatsApp, konum haritası ve online teklif formu.',
            ],
        ];

        foreach ($pageSeoDefaults as $slug => $seoData) {
            SitePage::query()->where('slug', $slug)->update($seoData);
        }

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
        $settingsUpdate = [];
        if ($settings->site_title === 'DAS KAPLAMA' || empty($settings->site_title)) {
            $settingsUpdate['site_title'] = 'DAS Kaplama';
        }
        if (filled($aboutContent)) {
            $settingsUpdate['about_title'] = $aboutCfg['title'] ?? 'DAS ENDÜSTRİYEL KAPLAMA';
            $settingsUpdate['about_content'] = $aboutContent;
        }
        if ($settingsUpdate !== []) {
            $settings->update($settingsUpdate);
        }
    }
}
