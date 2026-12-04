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
}
