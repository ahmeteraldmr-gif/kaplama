<?php

namespace Database\Seeders;

use App\Models\HomepageSection;
use App\Models\MediaAsset;
use App\Models\OfficialDocument;
use App\Models\SitePage;
use Illuminate\Database\Seeder;

class AdminCmsSeeder extends Seeder
{
    public function run(): void
    {
        $source = config('das_source', []);

        // 1. Seed Homepage Sections (ordered, visible, editable videos/posters/copy/CTAs)
        $sections = [
            [
                'key' => 'hero',
                'label' => 'Hero (Üst Video Girişi)',
                'eyebrow' => 'DAS KAPLAMA',
                'title' => 'Kaplamada Uzmanlık, Üretimde Mükemmellik',
                'subtitle' => 'Yüzey teknolojilerinde uzmanlık, kaliteli uygulama ve endüstriyel çözümler.',
                'cta_primary_text' => 'Kaplamalarımızı Keşfedin',
                'cta_primary_url' => '#kaplama-teknolojileri',
                'cta_secondary_text' => 'Teklif İsteyin',
                'cta_secondary_url' => '/iletisim',
                'video_path' => 'videos/hero-kaplama-hatti.mp4',
                'poster_path' => 'images/hero-industrial.jpg',
                'is_visible' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'corporate',
                'label' => 'Kurumsal / Hakkımızda Özeti',
                'eyebrow' => 'HAKKIMIZDA',
                'title' => 'DAS ENDÜSTRİYEL KAPLAMA',
                'subtitle' => $source['home']['about']['paragraphs'][0] ?? null,
                'cta_primary_text' => 'Hakkımızda Sayfasına Git',
                'cta_primary_url' => '/hakkimizda',
                'image_path' => 'images/corporate-process.jpg',
                'is_visible' => true,
                'sort_order' => 2,
            ],
            [
                'key' => 'coatings',
                'label' => 'Kaplamalar Seçim & Karşılaştırma',
                'eyebrow' => 'KAPLAMA ÇEŞİTLERİMİZ',
                'title' => 'Kaplamalar',
                'subtitle' => 'Parçanızın göreceği çalışma sıcaklığını ve ondan beklediğiniz özelliği seçin, uygun kaplamalar anında öne çıksın. Kesin seçimi çalışma ortamınızı dinledikten sonra birlikte yaparız.',
                'cta_primary_text' => 'Bu bilgilerle teklif isteyin',
                'cta_primary_url' => '/iletisim',
                'cta_secondary_text' => 'Karşılaştırma & teknik detaylar',
                'cta_secondary_url' => '/kaplama-teknolojileri',
                'is_visible' => true,
                'sort_order' => 3,
            ],
            [
                'key' => 'sectors',
                'label' => 'Sektörler Vitrini',
                'eyebrow' => 'SEKTÖRLER',
                'title' => 'Kaplamaların kullanıldığı uygulama alanları',
                'cta_primary_text' => 'Tüm Sektörler',
                'cta_primary_url' => '/sektorler',
                'is_visible' => true,
                'sort_order' => 4,
            ],
            [
                'key' => 'video_showcase',
                'label' => 'Üretim Hattı Video Bölümü',
                'eyebrow' => 'ÜRETİM SÜRECİ & OTOMASYON',
                'title' => 'Otomatik Tünel Sistem Kaplama Teknolojisi',
                'subtitle' => '500 m² kapalı alanda konumlanan otomatik tünel sistem yıkama, yakma, kumlama, püskürtme ve pişirme ünitelerimizle her parçada homojen yüzey kalitesi sağlıyoruz.',
                'body' => 'Günde 1.000 adet ekmek tavası ve 30 m² tekstil silindir yüzeyi kaplama kapasitemizle endüstriyel seri üretimde hız, tekrarlanabilirlik ve uzun ömürlü yapışmazlık sunuyoruz.',
                'cta_primary_text' => 'Tesisimizi İnceleyin',
                'cta_primary_url' => '/hakkimizda',
                'cta_secondary_text' => 'Teklif İsteyin',
                'cta_secondary_url' => '/iletisim',
                'video_path' => 'videos/uretim-tava-kaplama.mp4',
                'poster_path' => 'images/corporate-process.jpg',
                'is_visible' => true,
                'sort_order' => 5,
            ],
            [
                'key' => 'approach',
                'label' => 'Çalışma Anlayışımız (4 Aşamalı Süreç)',
                'eyebrow' => 'ÜRETİM VE UYGULAMA DİSİPLİNİ',
                'title' => 'Her Yüzeyde, Doğru Uygulama.',
                'subtitle' => 'Her kaplama uygulamasını parçanın özelliklerine ve ihtiyaçlarına göre değerlendiriyor; hazırlıktan son kontrole kadar tüm aşamalarda tutarlı ve kaliteli sonuç hedefliyoruz.',
                'cta_primary_text' => 'Hakkımızda & Sürecimiz',
                'cta_primary_url' => '/hakkimizda#calisma-anlayisimiz',
                'is_visible' => true,
                'sort_order' => 6,
            ],
            [
                'key' => 'gallery',
                'label' => 'Uygulama Galerisi',
                'eyebrow' => 'UYGULAMALARIMIZ',
                'title' => 'Kaplama Uygulama Galerisi',
                'cta_primary_text' => 'Tüm Galeri',
                'cta_primary_url' => '/galeri',
                'is_visible' => true,
                'sort_order' => 7,
            ],
            [
                'key' => 'cta',
                'label' => 'Alt İletişim & Teklif Bandı',
                'eyebrow' => 'ADRES VE İLETİŞİM',
                'title' => 'DAS ENDÜSTRİYEL KAPLAMA',
                'subtitle' => $source['contact']['intro'] ?? null,
                'cta_primary_text' => 'İletişim & Teklif Al',
                'cta_primary_url' => '/iletisim',
                'cta_secondary_text' => 'Katalog (PDF)',
                'cta_secondary_url' => '/katalog',
                'is_visible' => true,
                'sort_order' => 8,
            ],
        ];

        foreach ($sections as $sec) {
            HomepageSection::query()->firstOrCreate(['key' => $sec['key']], $sec);
        }

        // 2. Seed Managed Public Pages & SEO
        $pages = [
            ['slug' => 'home', 'name' => 'Ana Sayfa', 'hero_title' => 'Kaplamada Uzmanlık, Üretimde Mükemmellik', 'hero_subtitle' => 'Yüzey teknolojilerinde uzmanlık, kaliteli uygulama ve endüstriyel çözümler.', 'seo_title' => 'DAS Kaplama | Endüstriyel Kaplama Çözümleri', 'seo_description' => 'DAS Kaplama — PTFE, PFA, FEP, Halar, Rilsan ve endüstriyel yapışmaz kaplama teknolojilerinde güvenilir yüzey çözümleri.', 'sort_order' => 1],
            ['slug' => 'hakkimizda', 'name' => 'Hakkımızda, Tesis & Belgeler', 'hero_title' => 'Hakkımızda, Tesis & Belgeler', 'hero_subtitle' => 'DAS ENDÜSTRİYEL KAPLAMA', 'seo_title' => 'Hakkımızda, Tesis & Belgeler | DAS Kaplama', 'seo_description' => '500 m² kapalı alanda otomatik sprey hattı ile hizmet veren DAS Kaplama üretim tesisi, İşletme Kayıt Belgesi (TR-34-K-273082) ve Intertek migrasyon raporu.', 'sort_order' => 2],
            ['slug' => 'kaplama-teknolojileri', 'name' => 'Kaplama Teknolojileri', 'hero_title' => 'KAPLAMA TEKNOLOJİLERİ', 'hero_subtitle' => $source['home']['coatings_intro'] ?? '', 'seo_title' => 'Kaplama Teknolojileri | DAS Kaplama', 'seo_description' => 'PTFE, FEP, PFA, Xylan, Halar, Rilsan, Silikon, Granit ve Seramik endüstriyel kaplama teknolojilerinin teknik özellikleri ve sıcaklık dayanımları.', 'sort_order' => 3],
            ['slug' => 'kaplama-cesitleri', 'name' => 'Kaplama Çeşitleri', 'hero_title' => 'Kaplama Çeşitleri', 'hero_subtitle' => $source['home']['coatings_intro'] ?? '', 'seo_title' => 'Kaplama Çeşitleri | DAS Kaplama', 'seo_description' => 'Endüstriyel kullanım için PTFE, FEP, PFA, Xylan, Halar, Rilsan, Silikon, Granit ve Seramik kaplama çeşitleri ve teknik dayanım parametreleri.', 'sort_order' => 4],
            ['slug' => 'sektorler', 'name' => 'Sektörler', 'hero_title' => 'Sektörler', 'hero_subtitle' => 'Kaplama, parçanın çalıştığı ortama ve yüke göre seçilir. Aşağıda hizmet verdiğimiz sektörler ve her birinde kapladığımız başlıca ekipmanlar yer alır.', 'seo_title' => 'Sektörler | DAS Kaplama', 'seo_description' => 'Gıda, evsel ürünler, mutfak ekipmanları, tekstil, kimya, ambalaj ve genel endüstriyel ekipmanlar için kaplama uygulamaları — DAS Kaplama.', 'sort_order' => 5],
            ['slug' => 'galeri', 'name' => 'Fotoğraf & Video Galerisi', 'hero_title' => 'FOTOĞRAF GALERİSİ', 'hero_subtitle' => 'Gıda ve endüstriyel uygulama fotoğrafları ile üretim hattı videoları.', 'seo_title' => 'Fotoğraf ve Video Galerisi | DAS Kaplama', 'seo_description' => 'DAS Kaplama gıda ve endüstriyel yüzey kaplama uygulama fotoğrafları ile otomatik kaplama hattı üretim videoları.', 'sort_order' => 6],
            ['slug' => 'katalog', 'name' => 'Dijital Katalog', 'hero_title' => 'DİJİTAL ÜRÜN & UYGULAMA KATALOĞU', 'hero_subtitle' => 'Kaplama çeşitleri, yüzey hazırlığı ve sektörel uygulamalar.', 'seo_title' => 'Dijital Ürün ve Uygulama Kataloğu | DAS Kaplama', 'seo_description' => 'DAS Kaplama dijital kataloğu: kaplama çeşitleri, yüzey hazırlığı, laboratuvar kontrolleri, sektörel uygulamalar ve indirilebilir PDF katalog.', 'sort_order' => 7],
            ['slug' => 'iletisim', 'name' => 'İletişim & Teklif', 'hero_title' => 'İletişim', 'hero_subtitle' => $source['contact']['intro'] ?? '', 'seo_title' => 'İletişim ve Teklif Al | DAS Kaplama', 'seo_description' => 'DAS Kaplama Beylikdüzü İstanbul üretim tesisi iletişim bilgileri, telefon, WhatsApp, konum haritası ve online teklif formu.', 'sort_order' => 8],
        ];

        foreach ($pages as $pg) {
            SitePage::query()->firstOrCreate(['slug' => $pg['slug']], array_merge($pg, ['is_published' => true]));
        }

        // 3. Seed Official Documents (NO ISO claims — verbatim Business Registration + Intertek Migration Report)
        $docs = $source['documents'] ?? [];
        $docMap = [
            'isletme-kayit-belgesi' => array_merge($docs['isletme_kayit'] ?? [], ['sort_order' => 1]),
            'migrasyon-testi-raporu' => array_merge($docs['migrasyon_raporu'] ?? [], ['sort_order' => 2]),
        ];

        foreach ($docMap as $slug => $d) {
            if (empty($d['title'])) {
                continue;
            }
            OfficialDocument::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    'eyebrow' => $d['eyebrow'] ?? null,
                    'title' => $d['title'],
                    'subtitle' => $d['subtitle'] ?? null,
                    'description' => $d['description'] ?? null,
                    'pdf_path' => $d['pdf_path'] ?? null,
                    'pages' => $d['pages'] ?? [],
                    'facts' => $d['facts'] ?? [],
                    'results' => $d['results'] ?? [],
                    'sort_order' => $d['sort_order'],
                    'is_active' => true,
                ]
            );
        }

        // 4. Seed Media Library with Videos + Studio Photography
        $initialMedia = [
            ['title' => 'Hero Kaplama Hattı Videosu', 'alt_text' => 'Otomatik konveyör kaplama hattı', 'type' => 'video', 'file_path' => 'videos/hero-kaplama-hatti.mp4', 'poster_path' => 'images/hero-industrial.jpg', 'mime_type' => 'video/mp4', 'usage_hint' => 'Ana Sayfa Hero'],
            ['title' => 'Otomatik Tava Kaplama Videosu', 'alt_text' => 'Döner tabla tava püskürtme hattı', 'type' => 'video', 'file_path' => 'videos/uretim-tava-kaplama.mp4', 'poster_path' => 'images/corporate-process.jpg', 'mime_type' => 'video/mp4', 'usage_hint' => 'Ana Sayfa Üretim Hattı'],
            ['title' => 'Bubble Waffle PTFE Kalıbı', 'alt_text' => 'Mat siyah PTFE kaplı waffle kalıbı', 'type' => 'image', 'file_path' => 'images/studio/studio-gida-waffle.jpg', 'mime_type' => 'image/jpeg', 'usage_hint' => 'Galeri & Evsel'],
            ['title' => 'Çift Renkli Kek Kalıbı', 'alt_text' => 'Siyah ve yeşil PTFE kaplı kek kalıbı', 'type' => 'image', 'file_path' => 'images/studio/studio-gida-kek-kalibi.jpg', 'mime_type' => 'image/jpeg', 'usage_hint' => 'FEP & Galeri'],
            ['title' => 'Delikli Baget & Ekmek Tepsisi', 'alt_text' => 'PTFE kaplı delikli ekmek pişirme tepsisi', 'type' => 'image', 'file_path' => 'images/studio/studio-gida-ekmek-tepsi.jpg', 'mime_type' => 'image/jpeg', 'usage_hint' => 'Gıda Sanayi'],
            ['title' => 'Gıda İşleme Mavi Kasası', 'alt_text' => 'Mavi gıdaya uygun delikli kasa', 'type' => 'image', 'file_path' => 'images/studio/studio-gida-mavi-kasa.jpg', 'mime_type' => 'image/jpeg', 'usage_hint' => 'Gıda Galerisi'],
            ['title' => 'Gıda Karıştırıcı Palet', 'alt_text' => 'Yeşil PTFE kaplı karıştırıcı palet', 'type' => 'image', 'file_path' => 'images/studio/studio-gida-karistirici.jpg', 'mime_type' => 'image/jpeg', 'usage_hint' => 'Gıda Galerisi'],
            ['title' => 'Endüstriyel Tava & Izgara Grubu', 'alt_text' => 'PTFE ve granit kaplı mutfak tavaları', 'type' => 'image', 'file_path' => 'images/studio/studio-mutfak-tavalar.jpg', 'mime_type' => 'image/jpeg', 'usage_hint' => 'Mutfak Ekipmanları'],
            ['title' => 'PTFE Kaplı Gıda Haznesi', 'alt_text' => 'Paslanmaz gıda işleme haznesi', 'type' => 'image', 'file_path' => 'images/studio/studio-gida-sut-kazani.jpg', 'mime_type' => 'image/jpeg', 'usage_hint' => 'PFA & Gıda'],
            ['title' => 'Rilsan Beyaz Çelik Braket', 'alt_text' => 'Beyaz Rilsan polyamid kaplı parça', 'type' => 'image', 'file_path' => 'images/studio/studio-kaplama-rilsan-beyaz.jpg', 'mime_type' => 'image/jpeg', 'usage_hint' => 'Rilsan Kaplama'],
            ['title' => 'Granit Efektli Endüstriyel Kalıp', 'alt_text' => 'Granit kaplamalı kalıp bloğu', 'type' => 'image', 'file_path' => 'images/studio/studio-kaplama-granit.jpg', 'mime_type' => 'image/jpeg', 'usage_hint' => 'Granit Kaplama'],
            ['title' => 'Rilsan Sepet & Merdane', 'alt_text' => 'Rilsan kaplı tel sepet ve merdaneler', 'type' => 'image', 'file_path' => 'images/coating-rilsan.jpg', 'mime_type' => 'image/jpeg', 'usage_hint' => 'Rilsan & Endüstriyel'],
            ['title' => 'PTFE Endüstriyel Silindirler', 'alt_text' => 'PTFE kaplı silindir grubu', 'type' => 'image', 'file_path' => 'images/coating-fluoropolymer.jpg', 'mime_type' => 'image/jpeg', 'usage_hint' => 'PTFE & Ambalaj'],
        ];

        foreach ($initialMedia as $idx => $m) {
            $full = public_path($m['file_path']);
            $size = is_file($full) ? (int) filesize($full) : 0;

            MediaAsset::query()->firstOrCreate(
                ['file_path' => $m['file_path']],
                array_merge($m, ['file_size' => $size, 'sort_order' => $idx + 1])
            );
        }

        // 5. Seed Independent Corporate Identity Sections (/hakkimizda)
        (new CorporateSectionsSeeder())->run();
    }
}
