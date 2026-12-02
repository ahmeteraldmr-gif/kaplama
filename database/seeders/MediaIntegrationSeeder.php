<?php

namespace Database\Seeders;

use App\Models\CatalogItem;
use App\Models\CatalogItemImage;
use App\Models\CoatingType;
use App\Models\GalleryImage;
use App\Models\Sector;
use Illuminate\Database\Seeder;

class MediaIntegrationSeeder extends Seeder
{
    /**
     * Sync newly imported real DAS KAPLAMA workshop, coating, sector, and catalog photos into DB.
     */
    public function run(): void
    {
        $source = config('das_source', []);

        // 1. Update CoatingType records with newly integrated real DAS visuals
        foreach (($source['coatings'] ?? []) as $coating) {
            CoatingType::query()
                ->where('slug', $coating['slug'])
                ->update([
                    'card_image_path' => $coating['card_image'] ?? null,
                    'banner_image_path' => $coating['banner_image'] ?? null,
                ]);
        }

        // 2. Update Sector records with newly integrated real DAS visuals
        foreach (($source['sectors'] ?? []) as $sector) {
            Sector::query()
                ->where('name', $sector['name'])
                ->update([
                    'image_path' => $sector['image'] ?? null,
                ]);
        }

        // 3. Idempotently add new real photos to GalleryImage (gida & endustriyel)
        $gidaPhotos = [
            'images/das-media/sektor-gida-jelibon-kalip.jpg' => 'Jelibon Üretimine Özel PTFE Kalıp',
            'images/das-media/sektor-gida-balik-kutusu.jpg' => 'Balık Kutusu Kaplama Uygulaması',
            'images/das-media/sektor-gida-mavi-kasa.jpg' => 'Gıdaya Uygun Delikli Kasa Kaplama',
            'images/das-media/sektor-gida-bubble-waffle.jpg' => 'Waffle Kalıbı Yapışmaz Kaplama',
            'images/das-media/sektor-mutfak-pankek.jpg' => 'Pankek Tavası Gıdaya Uygun Kaplama',
            'images/das-media/urun-ikili-kek-kalibi.jpg' => 'Çift Renkli Kek Kalıbı Kaplama',
        ];

        $order = 1;
        foreach ($gidaPhotos as $path => $title) {
            GalleryImage::query()->firstOrCreate(
                ['image_path' => $path],
                [
                    'category' => 'gida',
                    'title' => $title,
                    'caption' => 'Gıda ve Mutfak Ekipmanları Kaplama Uygulamaları',
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }

        $industrialPhotos = [
            'images/das-media/urun-yesil-pimler.jpg' => 'Yeşil Kaplamalı Hassas Pimler',
            'images/das-media/sektor-ayakkabi-dortlu-kalip.jpg' => 'Dörtlü Ayakkabı Taban Kalıbı',
            'images/das-media/kaplama-ptfe-kalip.jpg' => 'PTFE Kalıp Kaplama Uygulaması',
            'images/das-media/kaplama-ptfe-fep-rilsan-ozet.jpg' => 'PTFE, FEP & Rilsan Kaplama Örnekleri',
            'images/das-media/kaplama-teflon-islem.jpg' => 'Teflon Kaplama Uygulama Süreci',
            'images/das-media/kaplama-teflon-nedir.jpg' => 'Endüstriyel Teflon Kaplama Özellikleri',
            'images/das-media/sektor-endustriyel-helezon.jpg' => 'Helezon Kaplama Uygulaması',
            'images/das-media/sektor-tekstil-silindir.jpg' => 'Tekstil Silindir Kaplama',
            'images/das-media/sektor-ambalaj-kalip.jpg' => 'Endüstriyel Kalıp Kaplama',
            'images/das-media/urun-delikli-kalip-plaka.jpg' => 'Delikli Endüstriyel Kalıp Plakası',
            'images/das-media/urun-siyah-eldiven-kalibi.jpg' => 'Siyah Kaplamalı Eldiven Kalıbı',
            'images/das-media/urun-yesil-oluklu-kalip.jpg' => 'Yeşil Oluklu Endüstriyel Kalıp',
            'images/das-media/urun-siyah-yesil-parca.jpg' => 'Siyah ve Yeşil Kaplamalı Özel Parçalar',
            'images/das-media/urun-yesil-karistirici-palet.jpg' => 'Yeşil Kaplamalı Karıştırıcı Palet',
            'images/das-media/kurumsal-das-antet.jpg' => 'DAS Endüstriyel Kaplama Kurumsal',
        ];

        $order = 1;
        foreach ($industrialPhotos as $path => $title) {
            GalleryImage::query()->firstOrCreate(
                ['image_path' => $path],
                [
                    'category' => 'endustriyel',
                    'title' => $title,
                    'caption' => 'Endüstriyel Yüzey ve Kaplama Uygulamaları',
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }

        // 4. Append matching real workshop photos into Digital Catalog item galleries
        $catalogAdditions = [
            'ptfe-hassas-kalip-plaka' => [
                ['src' => 'images/das-media/kaplama-ptfe-hazne.jpg', 'caption' => 'Hazne PTFE Kaplama Uygulaması'],
                ['src' => 'images/das-media/kaplama-ptfe-kalip.jpg', 'caption' => 'PTFE Kalıp Kaplama (Öncesi / Sonrası)'],
                ['src' => 'images/das-media/urun-yesil-pimler.jpg', 'caption' => 'Yeşil Kaplamalı Yivli Pimler'],
            ],
            'xylan-baglanti-elemanlari' => [
                ['src' => 'images/das-media/kaplama-xylan-civata.jpg', 'caption' => 'Xylan Cıvata Kaplama'],
            ],
            'tekstil-silindir-gruplari' => [
                ['src' => 'images/das-media/sektor-tekstil-silindir.jpg', 'caption' => 'Tekstil Silindir Kaplama'],
                ['src' => 'images/das-media/tesis-tekstil-silindir.jpg', 'caption' => 'Atölye Silindir Kaplama Uygulaması'],
                ['src' => 'images/das-media/urun-siyah-eldiven-kalibi.jpg', 'caption' => 'Siyah Kaplamalı Eldiven Kalıbı'],
            ],
            'gida-firin-ekmek-tepsileri' => [
                ['src' => 'images/das-media/sektor-gida-jelibon-kalip.jpg', 'caption' => 'Jelibon Üretimine Özel Gıdaya Uygun PTFE Kalıp'],
                ['src' => 'images/das-media/sektor-gida-balik-kutusu.jpg', 'caption' => 'Balık Kutusu Kaplama'],
                ['src' => 'images/das-media/sektor-gida-bubble-waffle.jpg', 'caption' => 'Waffle Kalıbı Kaplama'],
            ],
            'ayakkabi-kaucuk-kaliplari' => [
                ['src' => 'images/das-media/sektor-ayakkabi-dortlu-kalip.jpg', 'caption' => 'Dörtlü Ayakkabı Taban Kalıbı Kaplama'],
            ],
            'diger-sektorler-endustriyel' => [
                ['src' => 'images/das-media/sektor-endustriyel-helezon.jpg', 'caption' => 'Helezon Kaplama'],
                ['src' => 'images/das-media/kaplama-rilsan-beyaz.jpg', 'caption' => 'Rilsan Beyaz Kaplama'],
                ['src' => 'images/das-media/kaplama-fep-kalip.jpg', 'caption' => 'FEP Kalıp Kaplama'],
            ],
        ];

        foreach ($catalogAdditions as $slug => $images) {
            $item = CatalogItem::query()->where('slug', $slug)->first();
            if ($item === null) {
                continue;
            }

            $nextOrder = (int) $item->images()->max('sort_order') + 1;
            foreach ($images as $img) {
                CatalogItemImage::query()->firstOrCreate(
                    [
                        'catalog_item_id' => $item->id,
                        'image_path' => $img['src'],
                    ],
                    [
                        'caption' => $img['caption'],
                        'sort_order' => $nextOrder++,
                    ]
                );
            }
        }
    }
}
