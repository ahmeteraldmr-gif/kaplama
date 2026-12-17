<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\SiteSourceResolver;
use Database\Seeders\AdminCmsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeploymentReadinessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminCmsSeeder::class);
    }

    public function test_all_primary_public_routes_return_ok(): void
    {
        $paths = [
            '/',
            '/hakkimizda',
            '/kaplama-teknolojileri',
            '/kaplama-cesitleri',
            '/p-t-f-e-kaplama-polytetra-fluoro-ethylene',
            '/f-e-p-kaplama-fluorinated-ethylene-propylene',
            '/p-f-a-perfluoro-alkoxy',
            '/xylan',
            '/halar',
            '/rilsan',
            '/sektorler',
            '/galeri',
            '/katalog',
            '/iletisim',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_custom_404_and_admin_access_protection(): void
    {
        $this->get('/olmayan-sayfa-test-404')
            ->assertNotFound()
            ->assertSee('Aradığınız sayfa bulunamadı');

        $this->get('/admin')->assertRedirect(route('admin.login'));

        $regularUser = User::factory()->create(['is_admin' => false]);
        $this->actingAs($regularUser)
            ->get('/admin')
            ->assertForbidden()
            ->assertSee('Bu alana erişim yetkiniz yok');
    }

    public function test_storage_fallback_blocks_traversal_and_sensitive_files(): void
    {
        foreach (['/storage/../.env', '/storage/../../composer.json', '/storage/nonexistent.php'] as $path) {
            $status = $this->get($path)->getStatusCode();
            $this->assertTrue(in_array($status, [403, 404], true), "Expected 403/404 for {$path}, got {$status}");
        }
    }

    public function test_site_source_resolver_resolves_subdirectory_safe_urls(): void
    {
        $this->assertSame('#kaplama-teknolojileri', SiteSourceResolver::resolveUrl('#kaplama-teknolojileri'));
        $this->assertSame('https://example.com/test', SiteSourceResolver::resolveUrl('https://example.com/test'));
        $this->assertSame(url('/iletisim'), SiteSourceResolver::resolveUrl('/iletisim'));
    }

    public function test_favicons_and_seo_tags_are_configured_across_public_pages(): void
    {
        foreach ([
            'favicon.ico',
            'apple-touch-icon.png',
            'images/favicon-48.png',
            'images/favicon-96.png',
            'images/favicon-192.png',
            'images/favicon.png',
            'images/das-kaplama-brand-square-1200x1200.png',
            'images/das-kaplama-og-preview-1200x630.png',
        ] as $asset) {
            $full = public_path($asset);
            $this->assertFileExists($full);
            $this->assertGreaterThan(0, filesize($full), "{$asset} must not be empty");
        }

        $searchLogoInfo = getimagesize(public_path('images/das-kaplama-brand-square-1200x1200.png'));
        $this->assertSame(1200, $searchLogoInfo[0] ?? 0);
        $this->assertSame(1200, $searchLogoInfo[1] ?? 0);

        $ogImageInfo = getimagesize(public_path('images/das-kaplama-og-preview-1200x630.png'));
        $this->assertSame(1200, $ogImageInfo[0] ?? 0);
        $this->assertSame(630, $ogImageInfo[1] ?? 0);

        $this->assertFileDoesNotExist(public_path('images/favicon-64.png'));

        $home = $this->get('/')->assertOk();
        $home
            ->assertSee('<title>DAS Kaplama | Endüstriyel Kaplama Çözümleri</title>', false)
            ->assertSee('<meta property="og:site_name" content="DAS Kaplama">', false)
            ->assertSee('images/das-kaplama-brand-square-1200x1200.png', false)
            ->assertSee('images/das-kaplama-og-preview-1200x630.png', false)
            ->assertSee('"image":[', false)
            ->assertSee('<meta property="og:image:width" content="1200">', false)
            ->assertSee('<meta property="og:image:height" content="630">', false)
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('"@type":"WebSite"', false)
            ->assertSee('"@type":"Organization"', false)
            ->assertSee('"name":"DAS Kaplama"', false)
            ->assertSee('images/favicon-48.png', false)
            ->assertSee('images/favicon-96.png', false)
            ->assertSee('images/favicon-192.png', false)
            ->assertSee('apple-touch-icon.png', false)
            ->assertDontSee('favicon-64.png', false);

        foreach ([
            '/hakkimizda' => 'Hakkımızda, Tesis &amp; Belgeler | DAS Kaplama',
            '/kaplama-teknolojileri' => 'Kaplama Teknolojileri | DAS Kaplama',
            '/sektorler' => 'Sektörler | DAS Kaplama',
            '/galeri' => 'Fotoğraf ve Video Galerisi | DAS Kaplama',
            '/katalog' => 'Dijital Ürün ve Uygulama Kataloğu | DAS Kaplama',
            '/iletisim' => 'İletişim ve Teklif Al | DAS Kaplama',
            '/gida-sanayi' => 'Gıda Sanayi Kaplamaları | DAS Kaplama',
            '/evsel-ekipmanlar' => 'Evsel Ekipmanlar Kaplama Çözümleri | DAS Kaplama',
            '/mutfak-ekipmanlari' => 'Mutfak Ekipmanları Kaplamaları | DAS Kaplama',
        ] as $path => $expectedTitle) {
            $resp = $this->get($path)->assertOk();
            $resp->assertSee('<title>' . $expectedTitle . '</title>', false);
            $resp->assertSee('<link rel="canonical"', false);
            $resp->assertSee('<meta property="og:site_name" content="DAS Kaplama">', false);
        }

        $this->get('/kaplama-cesitleri/silikon')
            ->assertOk()
            ->assertSee('<meta name="description" content="SİLİKON Kaplama — DAS Kaplama endüstriyel yüzey kaplama teknik özellikleri ve uygulama alanları.">', false);

        $sitemap = $this->get('/sitemap.xml')->assertOk();
        $this->assertStringContainsString('application/xml', (string) $sitemap->headers->get('Content-Type'));
        $sitemap
            ->assertSee('<loc>' . rtrim(url('/'), '/') . '/</loc>', false)
            ->assertSee('/hakkimizda</loc>', false)
            ->assertSee('/kaplama-cesitleri/silikon</loc>', false)
            ->assertSee('/iletisim</loc>', false)
            ->assertDontSee('/mutfak-ekipmanlari-2</loc>', false)
            ->assertDontSee('/admin</loc>', false);

        $robots = file_get_contents(public_path('robots.txt')) ?: '';
        $this->assertStringContainsString('User-agent: Googlebot', $robots);
        $this->assertStringContainsString('User-agent: Googlebot-Image', $robots);
        $this->assertStringContainsString('Allow: /', $robots);
        $this->assertStringContainsString('Sitemap: https://daskaplama.com/sitemap.xml', $robots);

        $verificationPath = public_path('googlef0844b1fd54b011f.html');
        $this->assertFileExists($verificationPath);
        $this->assertSame('google-site-verification: googlef0844b1fd54b011f.html', trim((string) file_get_contents($verificationPath)));
    }
}
