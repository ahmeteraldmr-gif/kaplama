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
     * Sync unified dark-slate studio product photography across coatings, sectors, gallery, and catalog.
     */
    public function run(): void
    {
        $source = config('das_source', []);

        // 1. Update CoatingType records with unified dark-slate studio visuals
        foreach (($source['coatings'] ?? []) as $coating) {
            CoatingType::query()
                ->where('slug', $coating['slug'])
                ->update([
                    'card_image_path' => $coating['card_image'] ?? null,
                    'banner_image_path' => $coating['banner_image'] ?? null,
                ]);
        }

        // 2. Update Sector records with unified dark-slate studio visuals
        foreach (($source['sectors'] ?? []) as $sector) {
            Sector::query()
                ->where('name', $sector['name'])
                ->update([
                    'image_path' => $sector['image'] ?? null,
                ]);
        }

        // 3. Replace cluttered carpet/workshop-floor gallery photos with unified dark-slate studio set
        $gidaStudio = [
            'images/studio/studio-gida-waffle.jpg' => 'Bubble Waffle Kalıbı — Mat Siyah PTFE Kaplama',
            'images/studio/studio-gida-kek-kalibi.jpg' => 'Çift Renkli Endüstriyel Kek Kalıbı — PTFE Kaplama',
            'images/studio/studio-gida-ekmek-tepsi.jpg' => 'Delikli Baget ve Ekmek Pişirme Tepsileri',
            'images/studio/studio-gida-mavi-kasa.jpg' => 'Gıdaya Uygun Delikli İşleme Kasası Kaplaması',
            'images/studio/studio-gida-karistirici.jpg' => 'Endüstriyel Gıda Karıştırıcı Palet Kaplaması',
            'images/studio/studio-mutfak-tavalar.jpg' => 'Endüstriyel Mutfak Tava ve Izgara Grubu',
            'images/studio/studio-gida-sut-kazani.jpg' => 'Gıda ve Süt Sanayi PTFE Kaplı Hazne',
            'images/sector-food.jpg' => 'Gıda Üretim Hattı Yapışmaz Yüzey Uygulaması',
        ];

        $industrialStudio = [
            'images/coating-rilsan.jpg' => 'Rilsan Polyamid — Tel Sepet ve Merdane Kaplaması',
            'images/studio/studio-kaplama-rilsan-beyaz.jpg' => 'Rilsan Beyaz — Korozyon Dayanımlı Çelik Braket',
            'images/studio/studio-kaplama-granit.jpg' => 'Granit Efektli — Ağır Hizmet Endüstriyel Kalıp',
            'images/coating-fluoropolymer.jpg' => 'P.T.F.E. — Endüstriyel Silindir ve Merdane Kaplaması',
            'images/coating-xylan.jpg' => 'Xylan — Kuru Yağlamalı Bağlantı Elemanları',
            'images/coating-halar.jpg' => 'Halar — Agresif Kimyasal Dayanımlı Yüzey Kaplama',
            'images/coating-silikon.jpg' => 'Silikon — Yapışmaz Endüstriyel Yüzey Uygulaması',
            'images/coating-seramik.jpg' => 'Seramik — Yüksek Aşınma Dayanımlı Kaplama',
            'images/coating-ceramic.jpg' => 'Seramik — Endüstriyel Parça Yüzey Kaplaması',
            'images/sector-textile-packaging.jpg' => 'Tekstil & Ambalaj — Silindir Kaplama Uygulaması',
            'images/sector-chemical-food.jpg' => 'Kimya Sanayi — Kimyasal Dirençli Ekipmanlar',
            'images/corporate-process.jpg' => 'Endüstriyel Kaplama Süreci & Kalite Kontrol',
        ];

        $keepPaths = array_merge(array_keys($gidaStudio), array_keys($industrialStudio));
        GalleryImage::query()->whereNotIn('image_path', $keepPaths)->delete();

        $order = 1;
        foreach ($gidaStudio as $path => $title) {
            GalleryImage::query()->updateOrCreate(
                ['image_path' => $path],
                [
                    'category' => 'gida',
                    'title' => $title,
                    'caption' => 'Gıda ve Mutfak Ekipmanları Stüdyo Uygulama Galerisi',
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }

        $order = 1;
        foreach ($industrialStudio as $path => $title) {
            GalleryImage::query()->updateOrCreate(
                ['image_path' => $path],
                [
                    'category' => 'endustriyel',
                    'title' => $title,
                    'caption' => 'Endüstriyel Kaplama Stüdyo Uygulama Galerisi',
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );
        }

        // 4. Sync clean studio photos into Digital Catalog item galleries
        $catalogStudioAdditions = [
            'ptfe-hassas-kalip-plaka' => [
                ['src' => 'images/coating-fluoropolymer.jpg', 'caption' => 'PTFE Endüstriyel Silindir ve Kalıp Uygulaması'],
                ['src' => 'images/studio/studio-gida-kek-kalibi.jpg', 'caption' => 'Çift Renkli Çok Gözlü PTFE Kalıp'],
            ],
            'gida-firin-ekmek-tepsileri' => [
                ['src' => 'images/studio/studio-gida-ekmek-tepsi.jpg', 'caption' => 'Delikli Baget ve Ekmek Pişirme Tepsileri'],
                ['src' => 'images/studio/studio-gida-waffle.jpg', 'caption' => 'Bubble Waffle Kalıbı Yapışmaz Kaplama'],
                ['src' => 'images/studio/studio-gida-mavi-kasa.jpg', 'caption' => 'Gıdaya Uygun Delikli Kasa Kaplama'],
            ],
            'diger-sektorler-endustriyel' => [
                ['src' => 'images/studio/studio-kaplama-rilsan-beyaz.jpg', 'caption' => 'Rilsan Beyaz Kaplama Uygulaması'],
                ['src' => 'images/studio/studio-kaplama-granit.jpg', 'caption' => 'Granit Kaplama Uygulaması'],
                ['src' => 'images/studio/studio-gida-sut-kazani.jpg', 'caption' => 'PTFE Kaplı Paslanmaz Gıda Haznesi'],
            ],
        ];

        CatalogItemImage::query()->where('image_path', 'like', 'images/das-media/%')->delete();

        // 5. Sync official Business Registration Certificate & Intertek Migration Report in Catalog (Admin-manageable)
        $regItem = CatalogItem::query()->where('slug', 'sertifika-isletme-kayit-belgesi')->first();
        if ($regItem !== null) {
            $regItem->update([
                'title' => 'İşletme Kayıt Belgesi',
                'subtitle' => 'T.C. Beylikdüzü Kaymakamlığı — İlçe Tarım ve Orman Müdürlüğü',
                'description' => '5996 sayılı Kanunun 30 uncu maddesine dayanılarak metal esaslı madde ve malzeme üretimi faaliyet konusuyla düzenlenen resmi işletme kayıt belgemizdir (Kayıt No: TR-34-K-273082, İlk Veriliş: 16/04/2024).',
                'primary_image_path' => 'images/documents/isletme-kayit-belgesi-sayfa-1.jpg',
                'specs' => [
                    'Kayıt No: TR-34-K-273082',
                    'İlk Veriliş Tarihi: 16/04/2024',
                    'Faaliyet Konusu: Metal esaslı madde ve malzeme üretimi',
                    'Yasal Dayanak: 5996 sayılı Kanunun 30 uncu maddesi',
                ],
            ]);
            $regItem->images()->delete();
            CatalogItemImage::query()->create([
                'catalog_item_id' => $regItem->id,
                'image_path' => 'images/documents/isletme-kayit-belgesi-sayfa-1.jpg',
                'caption' => 'İşletme Kayıt Belgesi — Kayıt No: TR-34-K-273082 (16/04/2024)',
                'sort_order' => 1,
            ]);
        }

        $migItem = CatalogItem::query()->where('slug', 'sertifika-intertek-muayene-raporu')->first();
        if ($migItem !== null) {
            $migItem->update([
                'title' => 'Migrasyon Testi Raporu',
                'subtitle' => 'Intertek İstanbul Özel Gıda Kontrol Laboratuvarı — Muayene ve Analiz Raporu',
                'description' => 'PTFE kaplama numuneleri (12 adet) üzerinde gerçekleştirilen FTIR yapı tayini ve 3 ardışık kullanım döngüsünde (100°C, 4 saat) HPLC Bisfenol A migrasyonu tayini laboratuvar analiz raporudur (Rapor No: FS10327469 R1, Tarih: 02.09.2026).',
                'primary_image_path' => 'images/documents/migrasyon-testi-raporu-sayfa-1.jpg',
                'specs' => [
                    'Rapor / Revizyon No: FS10327469 R1 (02.09.2026)',
                    'Laboratuvar: Intertek İstanbul (TÜRKAK AB-0532-T)',
                    'FTIR Yapı Tayini: Polytetrafluoroethylene (PTFE)',
                    'Bisfenol A Migrasyonu (I, II, III. Kullanım, 100°C / 4 saat): Tespit Edilemedi — Uygun (Pass)',
                ],
            ]);
            $migItem->images()->delete();
            $migCaptions = [
                1 => 'Sayfa 1/4 — Müşteri, Numune ve Rapor Bilgileri (FS10327469 R1)',
                2 => 'Sayfa 2/4 — FTIR Yapı Tayini (PTFE) ve I. Kullanım Bisfenol A Migrasyon Analizi',
                3 => 'Sayfa 3/4 — II. ve III. Kullanım Bisfenol A Migrasyon Sonuçları (Uygun / Pass)',
                4 => 'Sayfa 4/4 — TÜRKAK Akreditasyon (AB-0532-T), Mevzuat Referansı ve E-İmza Onayı',
            ];
            foreach ($migCaptions as $pageNo => $cap) {
                CatalogItemImage::query()->create([
                    'catalog_item_id' => $migItem->id,
                    'image_path' => 'images/documents/migrasyon-testi-raporu-sayfa-' . $pageNo . '.jpg',
                    'caption' => $cap,
                    'sort_order' => $pageNo,
                ]);
            }
        }

        foreach ($catalogStudioAdditions as $slug => $images) {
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
