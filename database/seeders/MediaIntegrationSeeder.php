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
     * Sync clean, categorized real DAS KAPLAMA workshop, mold, coating, sector, and catalog photos into DB.
     */
    public function run(): void
    {
        $source = config('das_source', []);

        // 1. Update CoatingType records with unique, clean product/application visuals
        foreach (($source['coatings'] ?? []) as $coating) {
            CoatingType::query()
                ->where('slug', $coating['slug'])
                ->update([
                    'card_image_path' => $coating['card_image'] ?? null,
                    'banner_image_path' => $coating['banner_image'] ?? null,
                ]);
        }

        // 2. Update Sector records with unique, clean real photos
        foreach (($source['sectors'] ?? []) as $sector) {
            Sector::query()
                ->where('name', $sector['name'])
                ->update([
                    'image_path' => $sector['image'] ?? null,
                ]);
        }

        // 3. Remove promotional social-media poster graphics from GalleryImage & CatalogItemImage
        $posterPaths = [
            'images/das-media/kaplama-ptfe-fep-rilsan-ozet.jpg',
            'images/das-media/kaplama-ptfe-hazne.jpg',
            'images/das-media/kaplama-ptfe-kalip.jpg',
            'images/das-media/kaplama-rilsan-beyaz.jpg',
            'images/das-media/kaplama-rilsan-gri.jpg',
            'images/das-media/kaplama-teflon-islem.jpg',
            'images/das-media/kaplama-teflon-nedir.jpg',
            'images/das-media/kaplama-teflon-tava-bilgi.jpg',
            'images/das-media/kaplama-xylan-civata.jpg',
            'images/das-media/kurumsal-das-antet.jpg',
            'images/das-media/sektor-ambalaj-kalip.jpg',
            'images/das-media/sektor-endustriyel-helezon.jpg',
            'images/das-media/sektor-gida-balik-kutusu.jpg',
            'images/das-media/sektor-gida-jelibon-kalip.jpg',
            'images/das-media/sektor-mutfak-endustriyel-dikey.jpg',
            'images/das-media/sektor-mutfak-endustriyel-yatay.jpg',
            'images/das-media/sektor-mutfak-pankek-dikey.jpg',
            'images/das-media/sektor-mutfak-pankek.jpg',
            'images/das-media/sektor-mutfak-tava-grubu.jpg',
            'images/das-media/sektor-tekstil-silindir.jpg',
        ];

        GalleryImage::query()->whereIn('image_path', $posterPaths)->delete();
        CatalogItemImage::query()->whereIn('image_path', $posterPaths)->delete();

        // 4. Idempotently add clean, real photos to GalleryImage (gida & endustriyel)
        $gidaPhotos = [
            'images/das-media/sektor-gida-mavi-kasa.jpg' => 'Gıdaya Uygun Delikli Kasa Kaplama',
            'images/das-media/sektor-gida-bubble-waffle.jpg' => 'Bubble Waffle Kalıbı Yapışmaz Kaplama',
            'images/das-media/urun-ikili-kek-kalibi.jpg' => 'Çift Renkli Endüstriyel Kek Kalıbı',
            'images/das-media/urun-yesil-karistirici-palet.jpg' => 'Gıda Karıştırıcı Palet Kaplaması',
        ];

        $order = 1;
        foreach ($gidaPhotos as $path => $title) {
            GalleryImage::query()->firstOrCreate(
                ['image_path' => $path],
                [
                    'category' => 'gida',
                    'title' => $title,
                    'caption' => 'Gıda ve Mutfak Ekipmanları Gerçek Uygulama Fotoğrafları',
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }

        $industrialPhotos = [
            'images/das-media/tesis-atolye-silindir-rafi.jpg' => 'Üretim Atölyesi — Kaplamalı Silindir Rafı',
            'images/das-media/tesis-tekstil-silindir.jpg' => 'Tekstil Sanayi Silindir Kaplama Uygulaması',
            'images/das-media/tesis-granit-kaplama-raf.jpg' => 'Granit Kaplama Atölye Uygulaması',
            'images/das-media/tesis-rilsan-beyaz-parca.jpg' => 'Rilsan Beyaz Kaplama Bitmiş Ürün',
            'images/das-media/tesis-kalip-hazirlik.jpg' => 'Kaplama Öncesi Metal Kalıp Yüzey Hazırlığı',
            'images/das-media/tesis-ikili-kalip-rafi.jpg' => 'Kaplama Sonrası Kalıp Kontrol Rafı',
            'images/das-media/kaplama-fep-kalip.jpg' => 'F.E.P. Kaplama Uygulamalı Kalıp Yüzeyi',
            'images/das-media/urun-yesil-pimler.jpg' => 'Kaplamalı Çoklu Endüstriyel Pim Dizisi',
            'images/das-media/sektor-ayakkabi-dortlu-kalip.jpg' => 'Dörtlü Ayakkabı Taban Kalıbı Kaplama',
            'images/das-media/urun-delikli-kalip-plaka.jpg' => 'Çok Gözlü Delikli Endüstriyel Kalıp Plakası',
            'images/das-media/urun-siyah-eldiven-kalibi.jpg' => 'Siyah Kaplamalı Endüstriyel Eldiven Kalıbı',
            'images/das-media/urun-yesil-oluklu-kalip.jpg' => 'Yeşil Kaplamalı Oluklu Endüstriyel Kalıp',
            'images/das-media/urun-siyah-yesil-parca.jpg' => 'Siyah ve Yeşil Kaplamalı Karşılaştırmalı Parçalar',
        ];

        $order = 1;
        foreach ($industrialPhotos as $path => $title) {
            GalleryImage::query()->firstOrCreate(
                ['image_path' => $path],
                [
                    'category' => 'endustriyel',
                    'title' => $title,
                    'caption' => 'Tesis, Kalıp ve Endüstriyel Kaplama Uygulamaları',
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }

        // 5. Append clean real workshop/product photos into Digital Catalog item galleries
        $catalogAdditions = [
            'ptfe-hassas-kalip-plaka' => [
                ['src' => 'images/das-media/urun-siyah-yesil-parca.jpg', 'caption' => 'Siyah ve Yeşil Kaplamalı Özel Parçalar'],
                ['src' => 'images/das-media/urun-yesil-pimler.jpg', 'caption' => 'Kaplamalı Hassas Pimler'],
                ['src' => 'images/das-media/urun-delikli-kalip-plaka.jpg', 'caption' => 'Çok Gözlü Endüstriyel Kalıp Plakası'],
            ],
            'tekstil-silindir-gruplari' => [
                ['src' => 'images/das-media/tesis-tekstil-silindir.jpg', 'caption' => 'Atölye Tekstil Silindir Kaplama Uygulaması'],
                ['src' => 'images/das-media/tesis-atolye-silindir-rafi.jpg', 'caption' => 'Silindir Fırınlama ve Kaplama Rafı'],
            ],
            'gida-firin-ekmek-tepsileri' => [
                ['src' => 'images/das-media/sektor-gida-bubble-waffle.jpg', 'caption' => 'Bubble Waffle Kalıbı Yapışmaz Kaplama'],
                ['src' => 'images/das-media/urun-ikili-kek-kalibi.jpg', 'caption' => 'Çift Renkli Kek Kalıbı Kaplama'],
                ['src' => 'images/das-media/sektor-gida-mavi-kasa.jpg', 'caption' => 'Gıdaya Uygun Delikli Kasa Kaplama'],
            ],
            'ayakkabi-kaucuk-kaliplari' => [
                ['src' => 'images/das-media/sektor-ayakkabi-dortlu-kalip.jpg', 'caption' => 'Dörtlü Ayakkabı Taban Kalıbı Kaplama'],
            ],
            'diger-sektorler-endustriyel' => [
                ['src' => 'images/das-media/tesis-rilsan-beyaz-parca.jpg', 'caption' => 'Rilsan Beyaz Kaplama Uygulaması'],
                ['src' => 'images/das-media/kaplama-fep-kalip.jpg', 'caption' => 'F.E.P. Kalıp Kaplama'],
                ['src' => 'images/das-media/tesis-granit-kaplama-raf.jpg', 'caption' => 'Granit Kaplama Uygulaması'],
                ['src' => 'images/das-media/urun-siyah-eldiven-kalibi.jpg', 'caption' => 'Siyah Kaplamalı Endüstriyel Eldiven Kalıbı'],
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
