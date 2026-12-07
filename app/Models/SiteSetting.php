<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'brand_name',
        'site_title',
        'site_tagline',
        'site_description',
        'logo_path',
        'favicon_path',
        'hero_image_path',
        'hero_eyebrow',
        'hero_title',
        'hero_subtitle',
        'hero_cta_text',
        'about_title',
        'about_subtitle',
        'about_content',
        'about_approach_title',
        'about_approach_content',
        'mission_title',
        'mission_content',
        'mission_image_path',
        'mission_visible',
        'vision_title',
        'vision_content',
        'vision_image_path',
        'vision_visible',
        'services_section_title',
        'services_section_subtitle',
        'projects_section_title',
        'projects_section_subtitle',
        'why_us_section_title',
        'why_us_section_subtitle',
        'why_us_items',
        'phone',
        'whatsapp',
        'email',
        'address',
        'footer_text',
        'working_hours',
        'map_embed_url',
        'social_instagram',
        'social_linkedin',
        'social_facebook',
        'social_youtube',
        'seo_home_title',
        'seo_home_description',
        'seo_services_title',
        'seo_services_description',
        'seo_projects_title',
        'seo_projects_description',
        'seo_contact_title',
        'seo_contact_description',
        'theme_preset',
        'theme_mode',
        'color_primary',
        'color_secondary',
        'color_accent',
        'color_background',
        'color_surface',
        'color_text',
        'color_text_muted',
        'color_button',
        'font_heading',
        'font_body',
        'button_radius',
        'card_radius',
        'animations_enabled',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'why_us_items' => 'array',
            'button_radius' => 'integer',
            'card_radius' => 'integer',
            'animations_enabled' => 'boolean',
            'mission_visible' => 'boolean',
            'vision_visible' => 'boolean',
        ];
    }

    /**
     * Retrieve the active site settings record, creating neutral defaults if missing.
     */
    public static function current(): self
    {
        $setting = static::query()->first();

        if ($setting !== null) {
            return $setting;
        }

        return static::query()->create(static::defaultAttributes());
    }

    /**
     * Neutral structural defaults without fabricated company data.
     *
     * @return array<string, mixed>
     */
    public static function defaultAttributes(): array
    {
        return [
            'brand_name' => 'DAS KAPLAMA',
            'site_title' => 'DAS KAPLAMA',
            'site_tagline' => 'Kurumsal Yüzey ve Kaplama Çözümleri',
            'site_description' => 'DAS KAPLAMA kurumsal web platformu. İçerikler ve görseller yönetim panelinden güncellenebilir.',
            'hero_eyebrow' => 'DAS KAPLAMA',
            'hero_title' => 'Kalite ve Estetiği Bir Araya Getiren Yüzey Çözümleri',
            'hero_subtitle' => 'Kurumsal yaklaşımımız, titiz işçiliğimiz ve güven odaklı hizmet anlayışımızla projelerinize değer katıyoruz.',
            'hero_cta_text' => 'İletişime Geçin',
            'about_title' => 'Hakkımızda',
            'about_subtitle' => 'Kurumsal Yaklaşım ve Güven',
            'about_content' => 'DAS KAPLAMA marka tanıtımı ve kurumsal tarihçe metni yönetim panelinden düzenlenebilir.',
            'about_approach_title' => 'Kurumsal Yaklaşımımız',
            'about_approach_content' => 'Planlama, uygulama ve son kontrol aşamalarında şeffaf iletişim ve yüksek kalite standartlarıyla çalışıyoruz.',
            'mission_title' => 'Misyonumuz',
            'mission_content' => "Müşterilerimizin ihtiyaçlarını doğru analiz ederek PTFE, FEP, PFA ve diğer endüstriyel kaplama teknolojilerinde yüksek kalite standartlarına uygun çözümler sunmak.\n\nGüven, kalite, zamanında teslimat ve müşteri memnuniyetini temel alarak üretim süreçlerinin verimliliğini artırmak, ürün ömrünü uzatmak ve uzun vadeli iş ortaklıkları kurmak.",
            'mission_image_path' => 'images/about-mission.jpg',
            'mission_visible' => true,
            'vision_title' => 'Vizyonumuz',
            'vision_content' => 'Endüstriyel kaplama ve yüzey teknolojileri alanında yenilikçi, kaliteli ve sürdürülebilir çözümler sunarak sektörümüzde öncü ve güvenilir bir marka olmak. Teknolojiyi ve uzmanlığımızı sürekli geliştirerek müşterilerimizin üretim süreçlerine değer katmak ve ulusal ve uluslararası pazarda tercih edilen bir çözüm ortağı haline gelmek.',
            'vision_image_path' => 'images/about-vision.jpg',
            'vision_visible' => true,
            'services_section_title' => 'Hizmetlerimiz',
            'services_section_subtitle' => 'Yönetim panelinden eklenen güncel hizmet ve çözümlerimiz.',
            'projects_section_title' => 'Projelerimiz ve Referanslarımız',
            'projects_section_subtitle' => 'Tamamlanan çalışmalar ve görsel referans galerisi.',
            'why_us_section_title' => 'Neden Biz?',
            'why_us_section_subtitle' => 'Her projede benimsediğimiz temel değerler.',
            'why_us_items' => [
                [
                    'title' => 'Kalite',
                    'description' => 'Her aşamada standartlara uygun malzeme ve özenli uygulama disiplini.',
                ],
                [
                    'title' => 'Güven',
                    'description' => 'Söz verilen takvime sadakat ve şeffaf süreç bilgilendirmesi.',
                ],
                [
                    'title' => 'Profesyonellik',
                    'description' => 'Deneyimli ekip ve projeye özel planlanan teknik yaklaşım.',
                ],
                [
                    'title' => 'Müşteri Memnuniyeti',
                    'description' => 'Teslimat öncesi ve sonrası kesintisiz destek ve sürdürülebilir memnuniyet.',
                ],
            ],
            'theme_preset' => 'midnight-gold',
            'theme_mode' => 'light',
            'color_primary' => '#101820',
            'color_secondary' => '#1C2935',
            'color_accent' => '#D4A853',
            'color_background' => '#F4F2ED',
            'color_surface' => '#FFFFFF',
            'color_text' => '#202833',
            'color_text_muted' => '#8A929B',
            'color_button' => '#D4A853',
            'font_heading' => 'Plus Jakarta Sans',
            'font_body' => 'Inter',
            'button_radius' => 8,
            'card_radius' => 14,
        ];
    }
}
