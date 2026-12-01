<?php

return [
    /*
    |--------------------------------------------------------------------------
    | DAS KAPLAMA — Ana Sayfa İçerik Yapılandırması (Geçici / Düzenlenebilir)
    |--------------------------------------------------------------------------
    | Tüm başlıklar, açıklamalar, kaplama teknolojileri ve sektör metinleri
    | sonradan tek noktadan kolayca güncellenebilmesi için burada toplanmıştır.
    */

    'brand' => [
        'name' => 'DAS KAPLAMA',
        'subtitle' => 'Yüzey Teknolojileri',
        'footer_description' => 'Endüstriyel yüzey ve kaplama teknolojilerinde yüksek performans, sürdürülebilir kalite ve mühendislik odaklı çözümler.',
        'contact_email' => 'info@daskaplama.com',
        'contact_phone' => 'Telefon bilgisi daha sonra eklenecek',
        'contact_address' => 'Adres bilgisi daha sonra eklenecek',
    ],

    'navbar' => [
        'links' => [
            ['label' => 'Ana Sayfa', 'href' => '#hero'],
            ['label' => 'Kurumsal', 'href' => '#kurumsal'],
            ['label' => 'Kaplama Teknolojileri', 'href' => '#kaplama-teknolojileri'],
            ['label' => 'Uygulamalarımız', 'href' => '#uygulamalar'],
            ['label' => 'İletişim', 'href' => '#iletisim'],
        ],
        'cta_label' => 'Teklif Al',
        'cta_href' => '#iletisim',
    ],

    'hero' => [
        'eyebrow' => 'ENDÜSTRİYEL YÜZEY MÜHENDİSLİĞİ',
        'title' => 'YÜZEYLERDE YENİ BİR STANDART.',
        'subtitle' => 'Endüstriyel kaplama teknolojilerinde uzmanlık, kalite ve güven.',
        'primary_cta' => [
            'label' => 'Hizmetlerimizi Keşfedin',
            'href' => '#kaplama-teknolojileri',
        ],
        'secondary_cta' => [
            'label' => 'Teklif Alın',
            'href' => '#iletisim',
        ],
        'image' => 'images/hero-industrial.jpg',
    ],

    'corporate' => [
        'kicker' => 'KURUMSAL',
        'title' => 'YÜZEY TEKNOLOJİLERİNDE UZMANLIK.',
        'lead' => 'Üretim hatlarınızda verimliliği artıran, sürtünme ve korozyonu minimize eden teknik kaplama çözümleri sunuyoruz.',
        'body' => 'DAS KAPLAMA olarak metal ve teknik ekipman yüzeylerini çalışma koşullarına özel formülasyonlarla koruma altına alıyoruz. Her proje için altlık malzeme analizi, kontrollü ön yüzey hazırlığı ve yüksek hassasiyetli fırınlama süreçleriyle uzun ömürlü performans sağlıyoruz. (Bu alandaki kurumsal tanıtım metni firmanıza göre kolayca güncellenebilir.)',
        'metrics' => [
            ['label' => 'Proses Hassasiyeti', 'value' => 'Mikron Düzeyinde Kontrol'],
            ['label' => 'Uygulama Disiplini', 'value' => 'Endüstriyel Standartlara Uygun'],
            ['label' => 'Süreç Yönetimi', 'value' => 'Projeye Özel Teknik Çözüm'],
        ],
        'image' => 'images/corporate-process.jpg',
        'image_caption' => 'Kontrollü yüzey hazırlığı ve teknik kaplama kalite doğrulama süreci.',
    ],

    'coatings' => [
        [
            'code' => '01',
            'name' => 'PTFE',
            'image' => 'images/coating-fluoropolymer.jpg',
            'short_description' => 'Düşük sürtünme katsayısı, üstün yapışmazlık ve yüksek kimyasal direnç sunan floropolimer kaplama çözümü.',
            'detail_description' => 'PTFE kaplama sistemleri; kalıplar, ısıtma plakaları ve yapışma istenmeyen tüm endüstriyel temas yüzeyleri için geliştirilmiştir. Geçici teknik açıklama alanıdır; firma verilerinize göre güncellenecektir.',
        ],
        [
            'code' => '02',
            'name' => 'FEP',
            'image' => 'images/coating-halar.jpg',
            'short_description' => 'Pürüzsüz, gözeneksiz yüzey yapısı ve kimyasal geçirimsizliğiyle öne çıkan eriyik işlenebilir floropolimer kaplama.',
            'detail_description' => 'FEP kaplamalar özellikle yüksek yüzey kalitesi, kolay temizlenebilirlik ve kimyasal bariyer gerektiren makine parçalarında tercih edilir. Geçici teknik açıklama alanıdır.',
        ],
        [
            'code' => '03',
            'name' => 'PFA',
            'image' => 'images/coating-fluoropolymer.jpg',
            'short_description' => 'Zorlu asidik ortamlarda ve yüksek sıcaklıklarda uzun süreli bariyer koruması sağlayan yüksek performanslı kaplama.',
            'detail_description' => 'PFA kaplama; kimya ve proses ekipmanlarında ağır korozyon koşullarına karşı kalın film ve yüksek termal kararlılık sağlar. Geçici teknik açıklama alanıdır.',
        ],
        [
            'code' => '04',
            'name' => 'XYLAN',
            'image' => 'images/coating-xylan.jpg',
            'short_description' => 'Aşınma dayanımı, kontrollü tork ve korozyon korumasını bir arada sunan endüstriyel matris kaplama.',
            'detail_description' => 'XYLAN kaplamalar bağlantı elemanları, valfler ve hareketli mekanik aksamlarda kuru yağlama ve uzun servis ömrü sunar. Geçici teknik açıklama alanıdır.',
        ],
        [
            'code' => '05',
            'name' => 'HALAR',
            'image' => 'images/coating-halar.jpg',
            'short_description' => 'Agresif kimyasallara, solventlere ve aşındırıcı akışkanlara karşı geliştirilmiş kalın film ECTFE koruma sistemi.',
            'detail_description' => 'HALAR (ECTFE) kaplama; reaktör, tank, santrifüj ve boru hatlarında yüksek kimyasal bariyer koruması sağlar. Geçici teknik açıklama alanıdır.',
        ],
        [
            'code' => '06',
            'name' => 'SİLİKON',
            'image' => 'images/coating-ceramic.jpg',
            'short_description' => 'Yüksek elastikiyet, termal şok direnci ve yapışmazlık performansı gerektiren uygulamalar için silikon bazlı kaplama.',
            'detail_description' => 'SİLİKON kaplama sistemleri; fırın tavaları, ambalaj silindirleri ve esnek temas yüzeyleri için optimize edilir. Geçici teknik açıklama alanıdır.',
        ],
        [
            'code' => '07',
            'name' => 'GRANİT',
            'image' => 'images/coating-ceramic.jpg',
            'short_description' => 'Takviyeli yüzey sertliği, çizilme direnci ve çok katmanlı yapışmazlık performansı sunan granitik kaplama.',
            'detail_description' => 'GRANİT efektli güçlendirilmiş kaplamalar yüksek mekanik aşınma ve uzun ömürlü kullanım beklentileri için uygulanır. Geçici teknik açıklama alanıdır.',
        ],
        [
            'code' => '08',
            'name' => 'SERAMİK',
            'image' => 'images/coating-ceramic.jpg',
            'short_description' => 'Yüksek yüzey sertliği, termal dayanım ve aşınma koruması sağlayan teknik inorganik seramik kaplama.',
            'detail_description' => 'SERAMİK kaplama; yüksek sıcaklık altında çalışan parçalar ve yoğun sürtünmeye maruz kalan yüzeyler için uygundur. Geçici teknik açıklama alanıdır.',
        ],
        [
            'code' => '09',
            'name' => 'RİLSAN',
            'image' => 'images/coating-rilsan.jpg',
            'short_description' => 'Darbe, aşınma ve dış ortam korozyonuna karşı yüksek esneklik sunan poliamid 11 (PA11) esaslı teknik kaplama.',
            'detail_description' => 'RİLSAN (PA11) kaplama; tel sepetler, boru aksamları, tekstil ve gıda taşıma ekipmanlarında darbe emici koruma sağlar. Geçici teknik açıklama alanıdır.',
        ],
    ],

    'sectors' => [
        [
            'number' => '01',
            'name' => 'Kimya',
            'headline' => 'Agresif Kimyasallara Karşı Kesintisiz Bariyer',
            'description' => 'Reaktörler, mikser kanatları, vana gövdeleri ve proses borularında asit ve solventlere karşı yüksek kimyasal direnç.',
            'image' => 'images/sector-chemical-food.jpg',
        ],
        [
            'number' => '02',
            'name' => 'Gıda',
            'headline' => 'Hijyenik, Yapışmaz ve Kolay Temizlenebilir Yüzeyler',
            'description' => 'Endüstriyel fırın ekipmanları, hamur kesim bıçakları, kalıplar ve taşıma hatlarında kesintisiz gıda prosesi performansı.',
            'image' => 'images/sector-food.jpg',
        ],
        [
            'number' => '03',
            'name' => 'Tekstil',
            'headline' => 'Boyama ve Terbiye Hatlarında Düşük Sürtünme',
            'description' => 'Kurutma ve boyamaya maruz kalan silindirlerde boya birikmesini önleyen pürüzsüz ve aşınmaya dirençli kaplamalar.',
            'image' => 'images/sector-textile-packaging.jpg',
        ],
        [
            'number' => '04',
            'name' => 'Ambalaj',
            'headline' => 'Yüksek Hızlı Isıl Yapıştırma Çeneleri ve Kalıplar',
            'description' => 'Ambalaj makinelerindeki yapıştırma çeneleri ve bıçaklarda film yapışmasını önleyen kararlı yüzey çözümleri.',
            'image' => 'images/coating-xylan.jpg',
        ],
        [
            'number' => '05',
            'name' => 'Endüstriyel Ekipmanlar',
            'headline' => 'Ağır Çalışma Koşullarında Uzun Servis Ömrü',
            'description' => 'Kalıplar, miller, kızaklar ve özel üretim makine aksamlarında sürtünme azaltıcı ve korozyon önleyici mühendislik.',
            'image' => 'images/hero-industrial.jpg',
        ],
    ],

    'gallery' => [
        [
            'size' => 'wide',
            'image' => 'images/hero-industrial.jpg',
            'category' => 'Üretim Hattı',
            'title' => 'Yüksek Kapasiteli Endüstriyel Kaplama Prosesi',
        ],
        [
            'size' => 'tall',
            'image' => 'images/corporate-process.jpg',
            'category' => 'Hassas Parçalar',
            'title' => 'Teknik Valf ve Mil Yüzey Uygulamaları',
        ],
        [
            'size' => 'standard',
            'image' => 'images/coating-fluoropolymer.jpg',
            'category' => 'Floropolimer',
            'title' => 'Silindir ve Tambur Yapışmazlık Kaplamaları',
        ],
        [
            'size' => 'standard',
            'image' => 'images/sector-chemical-food.jpg',
            'category' => 'Proses Ekipmanları',
            'title' => 'Kimya ve Gıda Tesisleri İçin Korozyon Koruması',
        ],
        [
            'size' => 'wide',
            'image' => 'images/sector-textile-packaging.jpg',
            'category' => 'Sektörel Çözümler',
            'title' => 'Tekstil ve Ambalaj Makineleri Yüzey İşlemleri',
        ],
    ],

    'cta' => [
        'kicker' => 'TEKNİK DANIŞMANLIK & TEKLİF',
        'title' => 'PROJENİZ İÇİN DOĞRU KAPLAMA ÇÖZÜMÜNÜ BULALIM.',
        'subtitle' => 'Parça geometriniz, çalışma sıcaklığı ve proses beklentilerinizi paylaşın; uzman ekibimiz en uygun kaplama sistemini belirlesin.',
        'button_label' => 'Teklif Al',
        'button_href' => '/iletisim',
    ],
];
