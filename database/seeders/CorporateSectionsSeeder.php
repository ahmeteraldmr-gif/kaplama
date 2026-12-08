<?php

namespace Database\Seeders;

use App\Models\CorporateSection;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class CorporateSectionsSeeder extends Seeder
{
    /**
     * Seed independent corporate identity sections for /hakkimizda using verified company data only.
     */
    public function run(): void
    {
        $settings = SiteSetting::current();
        $defaults = SiteSetting::defaultAttributes();
        $aboutCfg = config('das_source.home.about', []);

        $sections = [
            [
                'key' => 'about',
                'label' => '1. Hakkımızda (Kurumsal & Tesis)',
                'eyebrow' => config('das_source.company.legal_name', 'DAS ENDÜSTRİYEL KAPLAMA'),
                'title' => $aboutCfg['title'] ?? 'DAS ENDÜSTRİYEL KAPLAMA',
                'subtitle' => '2021 yılından bu yana 500 m² kapalı alanda endüstriyel yüzey kaplama ve pişirme çözümleri.',
                'content' => implode("\n\n", $aboutCfg['paragraphs'] ?? []),
                'items' => $aboutCfg['facts'] ?? [],
                'image_path' => $aboutCfg['image'] ?? 'images/corporate-process.jpg',
                'sort_order' => 1,
                'is_visible' => true,
            ],
            [
                'key' => 'mission',
                'label' => '2. Misyonumuz',
                'eyebrow' => 'KURUMSAL MİSYON',
                'title' => $settings->mission_title ?: ($defaults['mission_title'] ?? 'Misyonumuz'),
                'subtitle' => null,
                'content' => $settings->mission_content ?: ($defaults['mission_content'] ?? ''),
                'items' => null,
                'image_path' => $settings->mission_image_path !== null ? $settings->mission_image_path : ($defaults['mission_image_path'] ?? 'images/about-mission.jpg'),
                'sort_order' => 2,
                'is_visible' => $settings->mission_visible !== null ? (bool) $settings->mission_visible : true,
            ],
            [
                'key' => 'vision',
                'label' => '3. Vizyonumuz',
                'eyebrow' => 'GELECEK HEDEFLERİMİZ',
                'title' => $settings->vision_title ?: ($defaults['vision_title'] ?? 'Vizyonumuz'),
                'subtitle' => null,
                'content' => $settings->vision_content ?: ($defaults['vision_content'] ?? ''),
                'items' => null,
                'image_path' => $settings->vision_image_path !== null ? $settings->vision_image_path : ($defaults['vision_image_path'] ?? 'images/about-vision.jpg'),
                'sort_order' => 3,
                'is_visible' => $settings->vision_visible !== null ? (bool) $settings->vision_visible : true,
            ],
            [
                'key' => 'values',
                'label' => '4. Değerlerimiz',
                'eyebrow' => 'TEMEL DEĞERLERİMİZ',
                'title' => 'Kurumsal Değerlerimiz',
                'subtitle' => 'Her kaplama uygulamasında ve müşteri iş birliğinde esas aldığımız temel ilkeler.',
                'content' => 'DAS Endüstriyel Kaplama olarak tüm üretim ve uygulama süreçlerimizi kalite, güven, teknik uzmanlık ve sürdürülebilir müşteri memnuniyeti ilkeleri üzerine kuruyoruz.',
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
                    [
                        'title' => 'Müşteri Memnuniyeti',
                        'description' => 'Parçanın çalışma koşullarını doğru analiz ederek üretim verimliliğini artıran en uygun kaplama çözümünü sunarız.',
                    ],
                ],
                'image_path' => null,
                'sort_order' => 4,
                'is_visible' => true,
            ],
            [
                'key' => 'approach',
                'label' => '5. Çalışma Anlayışımız',
                'eyebrow' => 'ÜRETİM VE UYGULAMA DİSİPLİNİ',
                'title' => 'Her Yüzeyde, Doğru Uygulama.',
                'subtitle' => null,
                'content' => 'Her kaplama uygulamasını parçanın özelliklerine ve ihtiyaçlarına göre değerlendiriyor; hazırlıktan son kontrole kadar tüm aşamalarda tutarlı ve kaliteli sonuç hedefliyoruz.',
                'items' => [
                    [
                        'number' => '01',
                        'title' => 'İhtiyaç ve Yüzey Analizi',
                        'description' => 'Parçanın kullanım koşulları ve kaplama ihtiyacının değerlendirilmesi.',
                        'image' => 'images/das-media/tesis-ikili-kalip-rafi.jpg',
                    ],
                    [
                        'number' => '02',
                        'title' => 'Yüzey Hazırlığı',
                        'description' => 'Uygulama öncesinde yüzeyin kaplama işlemine uygun hale getirilmesi.',
                        'image' => 'images/das-media/tesis-kalip-hazirlik.jpg',
                    ],
                    [
                        'number' => '03',
                        'title' => 'Kaplama Uygulaması',
                        'description' => 'Belirlenen kaplama türünün uygun uygulama süreciyle parçaya uygulanması.',
                        'image' => 'images/das-media/tesis-tekstil-silindir.jpg',
                    ],
                    [
                        'number' => '04',
                        'title' => 'Son Kontrol',
                        'description' => 'Tamamlanan uygulamanın yüzey bütünlüğü ve kalite açısından kontrol edilmesi.',
                        'image' => 'images/das-media/urun-delikli-kalip-plaka.jpg',
                    ],
                ],
                'image_path' => null,
                'sort_order' => 5,
                'is_visible' => true,
            ],
            [
                'key' => 'documents',
                'label' => '6. Belgelerimiz',
                'eyebrow' => 'RESMİ KAYIT VE LABORATUVAR ANALİZİ',
                'title' => 'İşletme Kayıt Belgesi & Migrasyon Testi Raporu',
                'subtitle' => 'T.C. Beylikdüzü Kaymakamlığı İşletme Kayıt Belgesi ve Intertek Laboratuvar Analiz Raporu.',
                'content' => null,
                'items' => null,
                'image_path' => null,
                'sort_order' => 6,
                'is_visible' => true,
            ],
        ];

        foreach ($sections as $sec) {
            CorporateSection::query()->firstOrCreate(['key' => $sec['key']], $sec);
        }
    }
}
