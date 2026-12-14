<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_contains_verbatim_source_content(): void
    {
        $response = $this->get(route('home'))->assertOk();

        $response
            ->assertSee('Kaplamada Uzmanlık, Üretimde Mükemmellik')
            ->assertSee('DAS ENDÜSTRİYEL KAPLAMA')
            ->assertSee('Das Endüstriyel Kaplama 2021 yılında kurulmuş olup 500 m2 kapalı alanda')
            ->assertSee('Bu teknik kapasiteyi, doğru ham madde kullanımıyla birleştirerek müşterinin ihtiyacına en doğru şekilde cevap vermektedir.')
            ->assertSee('TR-34-K-273082')
            ->assertDontSee('ISO 9001')
            ->assertDontSee('ISO 14001')
            ->assertDontSee('ISO 22000')
            ->assertSee('Kaplamalar')
            ->assertSee('PTFE')
            ->assertSee('PFA')
            ->assertSee('FEP')
            ->assertSee('Halar')
            ->assertSee('Rilsan')
            ->assertSee('Xylan')
            ->assertSee('Silikon')
            ->assertSee('Granit')
            ->assertSee('Seramik')
            ->assertSee('+260 °C')
            ->assertSee('Kimya Sanayi')
            ->assertSee('Tekstil Sanayi')
            ->assertSee('Gıda Sanayi')
            ->assertSee('Mutfak Ekipmanları')
            ->assertSee('Ambalaj Sanayi')
            ->assertSee('Yakuplu Mah. Safir Sk. Haramidere Sanayi Sitesi Blok No: 13 Kapı No: 106 BEYLİKDÜZÜ/İSTANBUL')
            ->assertSee('daskaplama@gmail.com')
            ->assertSee('+(90) 507 192 1434');
    }

    public function test_all_source_pages_and_coating_slugs_render_successfully(): void
    {
        $routes = [
            route('about'),
            route('technologies.index'),
            route('coatings.index'),
            route('coatings.ptfe'),
            route('coatings.fep'),
            route('coatings.pfa'),
            route('coatings.xylan'),
            route('coatings.halar'),
            route('coatings.rilsan'),
            route('sectors.index'),
            route('sectors.evsel'),
            route('sectors.gida'),
            route('sectors.mutfak'),
            route('sectors.mutfak2'),
            route('gallery.index'),
            route('catalog.index'),
            route('contact.index'),
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_all_referenced_source_assets_exist_locally(): void
    {
        $source = config('das_source');
        $paths = [
            $source['company']['logo_banner'],
            $source['company']['logo_icon'],
            $source['company']['certificate_image'],
            $source['company']['certificate_pdf'],
            $source['company']['catalog_pdf'],
            $source['home']['hero']['image'],
            $source['home']['about']['image'],
        ];

        foreach ($source['coatings'] as $coating) {
            if (! empty($coating['card_image'])) {
                $paths[] = $coating['card_image'];
            }
            if (! empty($coating['banner_image'])) {
                $paths[] = $coating['banner_image'];
            }
        }

        foreach (array_merge($source['evsel_images'], $source['gallery']['gida'], $source['gallery']['endustriyel']) as $img) {
            $paths[] = $img;
        }

        foreach (array_unique($paths) as $relativePath) {
            $this->assertFileExists(public_path($relativePath), "Missing asset: {$relativePath}");
        }
    }

    public function test_cms_services_and_projects_routes_still_work(): void
    {
        SiteSetting::query()->create(SiteSetting::defaultAttributes());

        $service = Service::query()->create([
            'title' => 'Örnek Yüzey İşlemi',
            'slug' => 'ornek-yuzey-islemi',
            'category' => 'Teknik',
            'short_description' => 'Kısa hizmet özeti.',
            'description' => 'Detaylı hizmet açıklaması.',
            'is_active' => true,
            'is_featured' => true,
        ]);

        $project = Project::query()->create([
            'title' => 'Örnek Referans Projesi',
            'slug' => 'ornek-referans-projesi',
            'client_name' => 'Örnek Kurum',
            'category' => 'Endüstriyel',
            'summary' => 'Proje özeti.',
            'is_active' => true,
            'is_featured' => true,
        ]);

        $this->get(route('services.index'))->assertOk();
        $this->get(route('services.show', $service->slug))->assertOk();
        $this->get(route('projects.index'))->assertOk();
        $this->get(route('projects.show', $project->slug))->assertOk();
    }

    public function test_contact_form_validates_and_persists_message(): void
    {
        $this->post(route('contact.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $response = $this->post(route('contact.store'), [
            'name' => 'Ahmet Kaya',
            'email' => 'ahmet@kayamuhendislik.test',
            'phone' => '0500 000 00 00',
            'subject' => 'Teklif Talebi',
            'message' => 'Kurumsal proje hakkında detaylı bilgi ve fiyat teklifi talep ediyoruz.',
        ]);

        $response
            ->assertRedirect(route('contact.index'))
            ->assertSessionHas('contact_success');

        $this->assertDatabaseHas(ContactMessage::class, [
            'name' => 'Ahmet Kaya',
            'email' => 'ahmet@kayamuhendislik.test',
            'subject' => 'Teklif Talebi',
        ]);
    }

    public function test_digital_catalog_renders_without_pdf_embed_and_contains_verbatim_pdf_content(): void
    {
        $response = $this->get(route('catalog.index'))->assertOk();

        $response
            ->assertDontSee('<iframe', false)
            ->assertDontSee('<embed', false)
            ->assertDontSee('<object', false)
            ->assertSee('DİJİTAL ÜRÜN &amp; UYGULAMA KATALOĞU', false)
            ->assertSee('DAS-Katalog-2024-1.pdf')
            ->assertSee('KAPLAMA ÇEŞİTLERİ')
            ->assertSee('YÜZEY HAZIRLIĞI')
            ->assertSee('ÖNEMLİ DETAYLAR')
            ->assertSee('KİMYA BOYA SANAYİ')
            ->assertSee('AMBALAJ SANAYİ')
            ->assertSee('AYAKKABI KAUÇUK')
            ->assertSee('TR-34-K-273082')
            ->assertSee('FS10245806')
            ->assertSee('14.06.2024')
            ->assertSee('+90 507 192 14 34');
    }

    public function test_all_digital_catalog_images_exist_locally(): void
    {
        $catalog = config('digital_catalog');
        $paths = [
            $catalog['meta']['hero_image'],
            $catalog['meta']['pdf_path'],
        ];

        foreach ($catalog['items'] as $item) {
            $paths[] = $item['image'];
            foreach (($item['gallery'] ?? []) as $galleryItem) {
                $paths[] = $galleryItem['src'];
            }
        }

        foreach (array_unique($paths) as $relativePath) {
            $this->assertFileExists(public_path($relativePath), "Missing catalog asset: {$relativePath}");
        }
    }
}
