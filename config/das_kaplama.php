<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Firma ve İletişim Bilgileri (Taslak)
    |--------------------------------------------------------------------------
    | Gerçek firma bilgilerinizi ilettiğinizde bu alanları güncelleyebilirsiniz.
    */
    'company' => [
        'name' => 'Das Kaplama',
        'tagline' => 'Endüstriyel Yüzey İşlem ve Kaplama Teknolojileri',
        'description' => 'Endüstriyel metal ve teknik parçalarda yüksek korozyon direnci, aşınma koruması ve estetik yüzey kalitesi sunan profesyonel kaplama çözümleri.',
        'phone' => '+90 (216) 000 00 00',
        'whatsapp' => '+90 (532) 000 00 00',
        'email' => 'info@daskaplama.com',
        'address' => 'İMES / Organize Sanayi Bölgesi, Örnek Cad. No: 12, İstanbul',
        'working_hours' => 'Pazartesi - Cumartesi: 08:30 - 18:00',
        'founded_year' => '2012',
    ],

    /*
    |--------------------------------------------------------------------------
    | Ana Sayfa Öne Çıkan Metrikler (Taslak)
    |--------------------------------------------------------------------------
    */
    'stats' => [
        [
            'value' => '12+ Yıl',
            'label' => 'Endüstriyel Tecrübe',
        ],
        [
            'value' => '8+ Proses',
            'label' => 'Yüzey İşlem Hattı',
        ],
        [
            'value' => 'TR-34-K-273082',
            'label' => 'İşletme Kayıt Belgesi',
        ],
        [
            'value' => '720+ Saat',
            'label' => 'Tuz Testi Dayanımı',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Kaplama Çeşitleri (Taslak İçerik)
    |--------------------------------------------------------------------------
    */
    'coatings' => [
        [
            'slug' => 'elektro-galvaniz-cinko-kaplama',
            'code' => 'DK-01',
            'name' => 'Elektro Galvaniz (Çinko) Kaplama',
            'category' => 'Korozyon Koruma',
            'finish_tone' => 'silver',
            'thickness' => '8 - 25 µm',
            'standard' => 'ISO 2081 / DIN 50961',
            'salt_spray' => '240 - 480 Saat',
            'summary' => 'Çelik ve demir esaslı parçalarda yüksek korozyon direnci sağlayan mavi, sarı, siyah ve kalın film pasivasyon seçenekli çinko kaplama prosesi.',
            'description' => 'Elektro galvaniz kaplama, seri üretim bağlantı elemanları ve sac metal parçalarda ekonomik ve güvenilir korozyon koruması sunar. Askı ve tambur hatlarımız ile farklı geometri ve ölçülerdeki parçalara homojen kaplama kalınlığı uygulanmaktadır.',
            'highlights' => [
                'Mavi (Cr+3), Sarı (Cr+3) ve Siyah pasivasyon seçenekleri',
                'Askı ve dolap (tambur) hatlarında seri üretim kapasitesi',
                'Lak ve sealer uygulaması ile artırılmış tuz testi dayanımı',
                'RoHS ve REACH uyumlu çevre dostu kimyasallar',
            ],
            'applications' => ['Otomotiv Bağlantı Elemanları', 'Elektrik Pano Aksesuarları', 'Makine Parçaları', 'Yapı Donanımları'],
        ],
        [
            'slug' => 'cinko-nikel-alasim-kaplama',
            'code' => 'DK-02',
            'name' => 'Çinko-Nikel (Zn-Ni) Alaşım Kaplama',
            'category' => 'Yüksek Korozyon',
            'finish_tone' => 'titanium',
            'thickness' => '8 - 15 µm',
            'standard' => 'ISO 19598 / DIN 50979',
            'salt_spray' => '720 - 1000+ Saat',
            'summary' => 'Zorlu çevre koşulları ve yüksek sıcaklık altında üstün korozyon performansı sağlayan %12-15 nikel oranlı alaşım kaplama.',
            'description' => 'Özellikle otomotiv ve savunma sanayi şartnamelerine uygun geliştirilen çinko-nikel kaplama, standart çinko kaplamalara kıyasla çok daha uzun ömürlü koruma ve termal şok direnci sunar.',
            'highlights' => [
                '%12 - %15 kontrollü nikel alaşım oranı',
                'Şeffaf ve siyah pasivasyon alternatifleri',
                'Yüksek motor bölgesi sıcaklıklarına karşı kararlılık',
                'Sürtünme katsayısı kontrollü tork/gerilim uyumu',
            ],
            'applications' => ['Otomotiv Şasi ve Motor Parçaları', 'Savunma Sanayi', 'Hidrolik Rakorlar', 'Ağır Vasıta'],
        ],
        [
            'slug' => 'sert-eloksal-ve-anodizasyon',
            'code' => 'DK-03',
            'name' => 'Alüminyum Eloksal & Sert Eloksal',
            'category' => 'Hafif Metal & Aşınma',
            'finish_tone' => 'bronze',
            'thickness' => '15 - 60 µm',
            'standard' => 'MIL-A-8625 / ISO 10074',
            'salt_spray' => '500+ Saat',
            'summary' => 'Alüminyum alaşımlarda yüzey sertliğini, aşınma direncini ve dekoratif estetiği artıran doğal, siyah ve bronz eloksal işlemleri.',
            'description' => 'Alüminyum yüzeyinde kontrollü oksit tabakası oluşturarak hem mekanik aşınmaya karşı yüksek sertlik hem de dış ortam koşullarına karşı kalıcı koruma elde edilir.',
            'highlights' => [
                '400 - 550 HV yüzey sertliğine ulaşan sert eloksal',
                'Mat, saten, parlak ve kimyasal polisaj ön işlemleri',
                'Doğal gümüş, siyah, titanyum ve bronz renk seçenekleri',
                'Elektriksel yalıtkanlık ve yüksek ısı dağılımı',
            ],
            'applications' => ['Savunma & Havacılık', 'Otomasyon ve Robotik', 'Medikal Cihaz Gövdeleri', 'Mimari Profiller'],
        ],
        [
            'slug' => 'akimsiz-nikel-ve-krom-kaplama',
            'code' => 'DK-04',
            'name' => 'Akımsız Nikel & Teknik Krom Kaplama',
            'category' => 'Aşınma & Hassas Tolerans',
            'finish_tone' => 'chrome',
            'thickness' => '5 - 50 µm',
            'standard' => 'ASTM B733 / ISO 4527',
            'salt_spray' => '500+ Saat',
            'summary' => 'Karmaşık geometrili kalıp ve makine elemanlarında dahi her noktada eşit kalınlık ve yüksek aşınma direnci sağlayan teknik kaplama.',
            'description' => 'Elektrik akımı gerektirmeyen kimyasal redüksiyon yöntemi sayesinde kör delikler, diş dipleri ve keskin köşelerde dahi mikron düzeyinde homojen kaplama kalınlığı elde edilir.',
            'highlights' => [
                '±1-2 mikron tolerans ile köşe birikmesiz homojen kaplama',
                'Isıl işlem sonrası 900 HV üzeri yüzey sertliği',
                'Mükemmel kimyasal ve aşınma direnci',
                'Yüksek kayganlık ve yapışma önleyici yüzey karakteristiği',
            ],
            'applications' => ['Plastik & Metal Enjeksiyon Kalıpları', 'Valf ve Pompa Milleri', 'Hassas CNC Parçalar', 'Gıda ve Paketleme Makineleri'],
        ],
        [
            'slug' => 'siyah-oksit-karartma-ve-fosfat',
            'code' => 'DK-05',
            'name' => 'Siyah Oksit (Karartma) & Fosfat Kaplama',
            'category' => 'Tolerans Koruyucu',
            'finish_tone' => 'dark',
            'thickness' => '1 - 5 µm',
            'standard' => 'MIL-DTL-13924 / ISO 9717',
            'salt_spray' => '72 - 120 Saat (Yağlı)',
            'summary' => 'Parça ölçülerinde değişiklik yapmadan mat siyah görünüm, ışık yansıma kontrolü ve yağ tutucu yüzey sağlayan kimyasal dönüşüm kaplaması.',
            'description' => 'Hassas toleranslı dişli, kalıp, mil ve silah/makine parçalarında boyutsal değişim yaratmadan estetik siyah yüzey ve koruyucu yağ filmi tutuculuğu sağlar.',
            'highlights' => [
                'Boyutsal toleransları bozmayan mikron altı dönüşüm tabakası',
                'Çinko fosfat ve mangan fosfat seçenekleri',
                'Rodaj kolaylığı ve yağ tutma kabiliyeti',
                'Işık yansımasını azaltan mat siyah yüzey',
            ],
            'applications' => ['Dişli ve Transmisyon Elemanları', 'Kalıp Setleri ve Pim Grupları', 'El Aletleri', 'Optik ve Mekanik Aksamlar'],
        ],
        [
            'slug' => 'kalay-gumus-ve-bakir-kaplama',
            'code' => 'DK-06',
            'name' => 'Kalay, Bakır & Gümüş İletken Kaplamalar',
            'category' => 'Elektrik & İletkenlik',
            'finish_tone' => 'copper',
            'thickness' => '3 - 20 µm',
            'standard' => 'ASTM B545 / ASTM B700',
            'salt_spray' => 'Proses Özelinde',
            'summary' => 'Bara, kontak, terminal ve elektronik bileşenlerde yüksek elektriksel iletkenlik, lehimlenebilirlik ve temas direnci optimizasyonu.',
            'description' => 'Enerji dağıtım sistemleri ve elektronik bağlantılar için bakır ve pirinç altlıklar üzerine mat/parlak kalay, gümüş veya alt katman bakır kaplama çözümleri uygulanır.',
            'highlights' => [
                'Yüksek akım taşıma kapasitesi ve düşük temas direnci',
                'Oksidasyona karşı kararlı lehimlenebilir yüzey',
                'Büyük ebatlı bakır baralar için özel askı düzenekleri',
                'Whisker oluşumunu minimize eden kontrollü banyo parametreleri',
            ],
            'applications' => ['Enerji Dağıtım Baraları', 'Şalt ve Trafo Ekipmanları', 'Otomotiv Soket ve Terminalleri', 'Topraklama Aksamları'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Katalog & Teknik Dokümanlar (Taslak İçerik)
    |--------------------------------------------------------------------------
    */
    'catalog' => [
        'brochures' => [
            [
                'code' => 'KAT-2026-GENEL',
                'title' => 'Das Kaplama Genel Kurumsal & Proses Kataloğu',
                'category' => 'Genel Katalog',
                'format' => 'PDF • Taslak',
                'pages' => '24 Sayfa',
                'updated' => '2026',
                'summary' => 'Tüm kaplama hatlarımız, banyo ölçüleri, minimum/maksimum parça kapasiteleri ve kalite kontrol laboratuvarı imkanları.',
                'file_ready' => false,
            ],
            [
                'code' => 'TDS-ZN-2026',
                'title' => 'Elektro Galvaniz & Çinko-Nikel Teknik Föyü',
                'category' => 'Teknik Föy',
                'format' => 'PDF • Taslak',
                'pages' => '8 Sayfa',
                'updated' => '2026',
                'summary' => 'ISO 2081 ve ISO 19598 standartlarına göre tuz testi süreleri, pasivasyon tipleri ve hidrojen kırılganlığı giderme prosesleri.',
                'file_ready' => false,
            ],
            [
                'code' => 'TDS-ALU-2026',
                'title' => 'Alüminyum Eloksal & Sert Eloksal Şartname Rehberi',
                'category' => 'Teknik Föy',
                'format' => 'PDF • Taslak',
                'pages' => '10 Sayfa',
                'updated' => '2026',
                'summary' => '6000 ve 7000 serisi alüminyum alaşımlarda eloksal kalınlık toleransları, yüzey sertliği ve renk kartelası.',
                'file_ready' => false,
            ],
            [
                'code' => 'KALITE-2026',
                'title' => 'Kalite Kontrol, X-Ray Ölçüm & Tuz Testi Prosedürleri',
                'category' => 'Kalite & Test',
                'format' => 'PDF • Taslak',
                'pages' => '6 Sayfa',
                'updated' => '2026',
                'summary' => 'X-Ray kaplama kalınlığı ölçümü, nötr tuz püskürtme testi (NSS) ve yapışma kontrol yöntemlerimiz.',
                'file_ready' => false,
            ],
        ],
        'matrix' => [
            [
                'code' => 'DK-01',
                'process' => 'Elektro Galvaniz (Çinko)',
                'category' => 'Korozyon Koruma',
                'base_metals' => 'Çelik, Demir, Döküm',
                'thickness' => '8 - 25 µm',
                'salt_spray' => '240 - 480 Saat',
                'max_size' => '2800 × 1200 × 800 mm',
                'standard' => 'ISO 2081',
            ],
            [
                'code' => 'DK-02',
                'process' => 'Çinko-Nikel Alaşım',
                'category' => 'Yüksek Korozyon',
                'base_metals' => 'Çelik, Alaşımlı Çelik',
                'thickness' => '8 - 15 µm',
                'salt_spray' => '720 - 1000+ Saat',
                'max_size' => '2400 × 1000 × 750 mm',
                'standard' => 'ISO 19598',
            ],
            [
                'code' => 'DK-03',
                'process' => 'Alüminyum Eloksal / Sert Eloksal',
                'category' => 'Hafif Metal & Aşınma',
                'base_metals' => 'Alüminyum (5xxx, 6xxx, 7xxx)',
                'thickness' => '15 - 60 µm',
                'salt_spray' => '500+ Saat',
                'max_size' => '3000 × 1200 × 900 mm',
                'standard' => 'MIL-A-8625',
            ],
            [
                'code' => 'DK-04',
                'process' => 'Akımsız Nikel',
                'category' => 'Aşınma & Hassas Tolerans',
                'base_metals' => 'Çelik, Alüminyum, Bakır, Pirinç',
                'thickness' => '5 - 50 µm',
                'salt_spray' => '500+ Saat',
                'max_size' => '1500 × 900 × 800 mm',
                'standard' => 'ASTM B733',
            ],
            [
                'code' => 'DK-05',
                'process' => 'Siyah Oksit & Fosfat',
                'category' => 'Tolerans Koruyucu',
                'base_metals' => 'Karbon Çelik, Takım Çeliği',
                'thickness' => '1 - 5 µm',
                'salt_spray' => '72 - 120 Saat',
                'max_size' => '1800 × 900 × 700 mm',
                'standard' => 'ISO 9717',
            ],
            [
                'code' => 'DK-06',
                'process' => 'Kalay & Gümüş Kaplama',
                'category' => 'Elektrik & İletkenlik',
                'base_metals' => 'Bakır, Pirinç, Bronz',
                'thickness' => '3 - 20 µm',
                'salt_spray' => 'Standart Özel',
                'max_size' => '2200 × 1000 × 800 mm',
                'standard' => 'ASTM B545',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Sektörler (Taslak İçerik)
    |--------------------------------------------------------------------------
    */
    'sectors' => [
        [
            'code' => 'SEC-01',
            'name' => 'Otomotiv ve Yan Sanayi',
            'summary' => 'Şasi, bağlantı elemanları, fren sistemleri ve motor aksamları için yüksek tuz testi dayanımlı OEM şartnamelerine uygun kaplamalar.',
            'coatings' => ['Çinko-Nikel Alaşım', 'Elektro Galvaniz', 'Mangan Fosfat'],
            'parts' => 'Cıvata & somun grupları, braketler, hidrolik borular, yakıt hattı bağlantı elemanları',
        ],
        [
            'code' => 'SEC-02',
            'name' => 'Savunma ve Havacılık',
            'summary' => 'Hassas toleranslı alüminyum ve çelik bileşenler için yansımasız, yüksek sertlikte ve çevresel koşullara tam dayanıklı yüzey işlemleri.',
            'coatings' => ['Sert Eloksal', 'Akımsız Nikel', 'Siyah Oksit'],
            'parts' => 'Optik gövdeler, mekanik kilit aksamları, yapısal alüminyum bloklar, konnektörler',
        ],
        [
            'code' => 'SEC-03',
            'name' => 'Makine, Otomasyon ve Kalıp',
            'summary' => 'Sürtünme ve aşınmayı azaltan, kalıp ömrünü uzatan ve korozyona karşı makine verimliliğini koruyan teknik kaplama çözümleri.',
            'coatings' => ['Akımsız Nikel', 'Siyah Oksit', 'Sert Eloksal'],
            'parts' => 'Enjeksiyon kalıpları, lineer kızaklar, piston milleri, CNC otomasyon komponentleri',
        ],
        [
            'code' => 'SEC-04',
            'name' => 'Elektrik, Elektronik ve Enerji',
            'summary' => 'Enerji iletim baraları, şalt cihazları ve pano donanımları için düşük temas dirençli ve oksidasyona dayanıklı iletken yüzeyler.',
            'coatings' => ['Kalay Kaplama', 'Gümüş Kaplama', 'Elektro Galvaniz'],
            'parts' => 'Bakır baralar, kablo pabuçları, pano kilit ve menteşeleri, topraklama ekipmanları',
        ],
        [
            'code' => 'SEC-05',
            'name' => 'Yapı, Bağlantı Elemanları & Donanım',
            'summary' => 'İç ve dış cephe montaj sistemleri, endüstriyel raf ve bağlantı elemanları için uzun ömürlü ve estetik yüzey koruması.',
            'coatings' => ['Elektro Galvaniz', 'Alüminyum Eloksal', 'Çinko-Nikel'],
            'parts' => 'Dübel ve ankrajlar, cephe bağlantı aparatları, ray sistemleri, kilit mekanizmaları',
        ],
        [
            'code' => 'SEC-06',
            'name' => 'Medikal ve Gıda Teknolojileri',
            'summary' => 'Sterilizasyon kimyasallarına ve nemli çalışma ortamlarına karşı dayanıklı, temizlenebilir ve pürüzsüz yüzey teknolojileri.',
            'coatings' => ['Akımsız Nikel', 'Sert Eloksal', 'Pasivasyon'],
            'parts' => 'Cerrahi ekipman gövdeleri, dolum nozulları, analiz cihazı şasileri, paslanmaz aksamlar',
        ],
    ],
];
