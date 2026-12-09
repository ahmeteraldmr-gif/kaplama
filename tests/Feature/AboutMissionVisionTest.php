<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\AdminCmsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AboutMissionVisionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminCmsSeeder::class);
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_about_page_displays_independent_mission_and_vision_sections(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('id="misyonumuz"', false)
            ->assertSee('id="vizyonumuz"', false)
            ->assertSee('Misyonumuz')
            ->assertSee('Vizyonumuz');
    }

    public function test_updating_mission_does_not_affect_vision_and_persists_live(): void
    {
        Storage::fake('public');

        $initialVisionTitle = SiteSetting::current()->vision_title;
        $initialVisionContent = SiteSetting::current()->vision_content;

        $this->actingAs($this->admin)
            ->put(route('admin.about.mission.update'), [
                'mission_title' => 'Özel Test Misyon Başlığı',
                'mission_content' => 'Bağımsız misyon açıklama metni doğrulaması.',
                'mission_image' => UploadedFile::fake()->image('misyon-test.jpg', 800, 600),
                'mission_visible' => 1,
            ])
            ->assertRedirect(route('admin.about.edit'));

        $fresh = SiteSetting::current()->fresh();
        $this->assertSame('Özel Test Misyon Başlığı', $fresh->mission_title);
        $this->assertSame($initialVisionTitle, $fresh->vision_title);
        $this->assertSame($initialVisionContent, $fresh->vision_content);
        Storage::disk('public')->assertExists($fresh->mission_image_path);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Özel Test Misyon Başlığı')
            ->assertSee('Bağımsız misyon açıklama metni doğrulaması.')
            ->assertSee('id="vizyonumuz"', false);
    }

    public function test_updating_vision_does_not_affect_mission_and_visibility_toggles_independently(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.about.mission.update'), [
                'mission_title' => 'Sabit Misyon Başlığı',
                'mission_content' => 'Sabit misyon içeriği.',
                'mission_visible' => 1,
            ])
            ->assertRedirect(route('admin.about.edit'));

        $this->actingAs($this->admin)
            ->put(route('admin.about.vision.update'), [
                'vision_title' => 'Özel Test Vizyon Başlığı',
                'vision_content' => 'Bağımsız vizyon açıklama metni doğrulaması.',
                'vision_visible' => 1,
            ])
            ->assertRedirect(route('admin.about.edit'));

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Sabit Misyon Başlığı')
            ->assertSee('Özel Test Vizyon Başlığı')
            ->assertSee('Bağımsız vizyon açıklama metni doğrulaması.');

        // Hide Vision only -> Mission must remain visible
        $this->actingAs($this->admin)
            ->put(route('admin.about.vision.update'), [
                'vision_title' => 'Özel Test Vizyon Başlığı',
                'vision_content' => 'Bağımsız vizyon açıklama metni doğrulaması.',
            ])
            ->assertRedirect(route('admin.about.edit'));

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('id="misyonumuz"', false)
            ->assertSee('Sabit Misyon Başlığı')
            ->assertDontSee('id="vizyonumuz"', false);
    }

    public function test_values_and_approach_sections_render_and_are_independently_manageable(): void
    {
        foreach ([route('home'), route('about')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('id="calisma-anlayisimiz"', false)
                ->assertSee('ÜRETİM VE UYGULAMA DİSİPLİNİ')
                ->assertSee('Her Yüzeyde, Doğru Uygulama.')
                ->assertSee('İhtiyaç ve Yüzey Analizi')
                ->assertSee('Yüzey Hazırlığı')
                ->assertSee('Kaplama Uygulaması')
                ->assertSee('Son Kontrol');
        }

        $approach = \App\Models\CorporateSection::query()->where('key', 'approach')->firstOrFail();

        Storage::fake('public');
        $stepPhoto = UploadedFile::fake()->image('asama-1-test.jpg', 800, 600);

        $this->actingAs($this->admin)
            ->put(route('admin.about.section.update', $approach), [
                'eyebrow' => 'ÜRETİM VE UYGULAMA DİSİPLİNİ',
                'title' => 'Özel Süreç Başlığı Testi',
                'content' => 'Güncellenmiş süreç açıklama metni.',
                'sort_order' => 5,
                'is_visible' => 1,
                'step_numbers' => ['01', '02', '03', '04'],
                'step_titles' => ['Ön İnceleme Testi', 'Yüzey Hazırlığı', 'Kaplama Uygulaması', 'Son Kontrol'],
                'step_descriptions' => ['Test aşama açıklaması.', 'Açıklama 2.', 'Açıklama 3.', 'Açıklama 4.'],
                'step_images' => [0 => $stepPhoto],
            ])
            ->assertRedirect(route('admin.about.edit'));

        foreach ([route('home'), route('about')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('Özel Süreç Başlığı Testi')
                ->assertSee('Ön İnceleme Testi')
                ->assertSee('Test aşama açıklaması.');
        }

        // Toggle visibility off for approach -> hides cleanly on both home & about while values stay visible
        $this->actingAs($this->admin)
            ->patch(route('admin.about.section.toggle', $approach))
            ->assertRedirect(route('admin.about.edit'));

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('id="calisma-anlayisimiz"', false);

        $this->get(route('about'))
            ->assertOk()
            ->assertDontSee('id="calisma-anlayisimiz"', false)
            ->assertSee('id="degerlerimiz"', false);
    }

    public function test_admin_can_create_and_delete_custom_corporate_section_while_core_sections_are_protected(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.about.section.store'), [
                'eyebrow' => 'SÜRDÜRÜLEBİLİRLİK',
                'title' => 'Çevre ve Kalite Politikamız',
                'subtitle' => 'Test alt başlık',
                'content' => 'Özel kurumsal bölüm içerik doğrulaması.',
                'items_text' => "Enerji Verimliliği | Kontrollü fırın prosesleri",
                'sort_order' => 7,
                'is_visible' => 1,
            ])
            ->assertRedirect(route('admin.about.edit'));

        $custom = \App\Models\CorporateSection::query()->where('title', 'Çevre ve Kalite Politikamız')->firstOrFail();

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Çevre ve Kalite Politikamız')
            ->assertSee('Özel kurumsal bölüm içerik doğrulaması.')
            ->assertSee('Enerji Verimliliği');

        // Core section cannot be permanently deleted
        $mission = \App\Models\CorporateSection::query()->where('key', 'mission')->firstOrFail();
        $this->actingAs($this->admin)
            ->delete(route('admin.about.section.destroy', $mission))
            ->assertRedirect(route('admin.about.edit'));
        $this->assertDatabaseHas('corporate_sections', ['key' => 'mission']);

        // Custom section deletes cleanly
        $this->actingAs($this->admin)
            ->delete(route('admin.about.section.destroy', $custom))
            ->assertRedirect(route('admin.about.edit'));
        $this->assertDatabaseMissing('corporate_sections', ['id' => $custom->id]);
    }

    public function test_about_copy_syncs_across_home_and_about_when_edited_from_any_admin_screen(): void
    {
        $about = \App\Models\CorporateSection::query()->where('key', 'about')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.about.section.update', $about), [
                'eyebrow' => 'KURUMSAL DENEYİM',
                'title' => 'GÜNCEL KURUMSAL HAKKIMIZDA BAŞLIĞI',
                'content' => 'Bu paragraf Hakkımızda yönetiminden güncellendi ve hem ana sayfada hem hakkımızda sayfasında görünmelidir.',
                'sort_order' => 1,
                'is_visible' => 1,
            ])
            ->assertRedirect(route('admin.about.edit'));

        foreach ([route('home'), route('about')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('GÜNCEL KURUMSAL HAKKIMIZDA BAŞLIĞI')
                ->assertSee('Bu paragraf Hakkımızda yönetiminden güncellendi ve hem ana sayfada hem hakkımızda sayfasında görünmelidir.');
        }

        // Also test updating via /admin/anasayfa corporate card syncs back to /hakkimizda
        $hpCorp = \App\Models\HomepageSection::query()->where('key', 'corporate')->firstOrFail();
        $this->actingAs($this->admin)
            ->put(route('admin.homepage.update', $hpCorp), [
                'label' => $hpCorp->label,
                'eyebrow' => 'HAKKIMIZDA',
                'title' => 'ANA SAYFADAN GÜNCELLENEN BAŞLIK',
                'subtitle' => 'Ana sayfa yönetiminden kaydedilen gerçek kurumsal metin.',
                'sort_order' => 2,
                'is_visible' => 1,
            ])
            ->assertRedirect(route('admin.homepage.index'));

        foreach ([route('home'), route('about')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('ANA SAYFADAN GÜNCELLENEN BAŞLIK')
                ->assertSee('Ana sayfa yönetiminden kaydedilen gerçek kurumsal metin.');
        }
    }

    public function test_rilsan_page_contains_updated_pa11_copy_and_approach_defaults_imageless(): void
    {
        $this->get(route('coatings.rilsan'))
            ->assertOk()
            ->assertSee('poliamid 11 (PA11) esaslı')
            ->assertSee('elektriksel yalıtım özelliği');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('dk-proc-grid is-typographic', false);
    }
}
