<?php

namespace Database\Seeders;

use App\Models\CorporateSection;
use App\Models\HomepageSection;
use Illuminate\Database\Seeder;

class ApproachRedesignSeeder extends Seeder
{
    /**
     * Safely update the Çalışma Anlayışımız 4-stage flow and register its homepage placement without erasing existing data.
     */
    public function run(): void
    {
        (new CorporateSectionsSeeder())->run();

        $approachItems = [
            [
                'number' => '01',
                'title' => 'İhtiyaç ve Yüzey Analizi',
                'description' => 'Parçanın kullanım koşulları ve kaplama ihtiyacının değerlendirilmesi.',
                'image' => null,
            ],
            [
                'number' => '02',
                'title' => 'Yüzey Hazırlığı',
                'description' => 'Uygulama öncesinde yüzeyin kaplama işlemine uygun hale getirilmesi.',
                'image' => null,
            ],
            [
                'number' => '03',
                'title' => 'Kaplama Uygulaması',
                'description' => 'Belirlenen kaplama türünün uygun uygulama süreciyle parçaya uygulanması.',
                'image' => null,
            ],
            [
                'number' => '04',
                'title' => 'Son Kontrol',
                'description' => 'Tamamlanan uygulamanın yüzey bütünlüğü ve kalite açısından kontrol edilmesi.',
                'image' => null,
            ],
        ];

        CorporateSection::query()
            ->where('key', 'approach')
            ->update([
                'eyebrow' => 'ÜRETİM VE UYGULAMA DİSİPLİNİ',
                'title' => 'Her Yüzeyde, Doğru Uygulama.',
                'subtitle' => null,
                'content' => 'Her kaplama uygulamasını parçanın özelliklerine ve ihtiyaçlarına göre değerlendiriyor; hazırlıktan son kontrole kadar tüm aşamalarda tutarlı ve kaliteli sonuç hedefliyoruz.',
                'items' => $approachItems,
                'is_visible' => true,
            ]);

        if (! HomepageSection::query()->where('key', 'approach')->exists()) {
            $gallery = HomepageSection::query()->where('key', 'gallery')->first();
            $cta = HomepageSection::query()->where('key', 'cta')->first();
            if ($gallery && $gallery->sort_order === 6) {
                $gallery->update(['sort_order' => 7]);
            }
            if ($cta && $cta->sort_order <= 7) {
                $cta->update(['sort_order' => 8]);
            }

            HomepageSection::query()->create([
                'key' => 'approach',
                'label' => 'Çalışma Anlayışımız (4 Aşamalı Süreç)',
                'eyebrow' => 'ÜRETİM VE UYGULAMA DİSİPLİNİ',
                'title' => 'Her Yüzeyde, Doğru Uygulama.',
                'subtitle' => 'Her kaplama uygulamasını parçanın özelliklerine ve ihtiyaçlarına göre değerlendiriyor; hazırlıktan son kontrole kadar tüm aşamalarda tutarlı ve kaliteli sonuç hedefliyoruz.',
                'cta_primary_text' => 'Hakkımızda & Sürecimiz',
                'cta_primary_url' => '/hakkimizda#calisma-anlayisimiz',
                'is_visible' => true,
                'sort_order' => 6,
            ]);
        }
    }
}
