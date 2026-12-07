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
                'title' => 'Çalışma Anlayışımız',
                'subtitle' => 'Ön analizden yüzey hazırlığına, otomatik uygulama hattından son kontrole kadar kontrollü süreç yönetimi.',
                'content' => 'Her endüstriyel parça kendi çalışma sıcaklığına, kimyasal ortamına ve mekanik yüküne göre değerlendirilir. 500 m² kapalı tesisimizdeki otomatik tünel sistem altyapısıyla tekrarlanabilir ve homojen yüzey kalitesi sağlarız.',
                'items' => [
                    [
                        'title' => '01 · İhtiyaç & Ortam Analizi',
                        'description' => 'Parçanın maruz kalacağı sıcaklık, kimyasal ve aşınma şartlarını dinleyerek en doğru kaplama tipini birlikte belirleriz.',
                    ],
                    [
                        'title' => '02 · Yüzey Hazırlığı',
                        'description' => 'Otomatik tünel sistem yıkama, yakma ve hassas kumlama işlemleriyle yüzeyi kaplamaya ideal pürüzlülükte hazırlarız.',
                    ],
                    [
                        'title' => '03 · Kontrollü Uygulama & Pişirme',
                        'description' => 'Homojen püskürtme ve kontrollü kürleme/pişirme üniteleriyle yüksek yapışmazlık ve dayanım kazandırırız.',
                    ],
                    [
                        'title' => '04 · Kalite Kontrol & Teslimat',
                        'description' => 'Her partiyi yüzey bütünlüğü ve müşteri teknik beklentilerine göre kontrol ederek zamanında sevk ederiz.',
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
