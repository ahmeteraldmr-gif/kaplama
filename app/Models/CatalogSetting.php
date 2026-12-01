<?php

namespace App\Models;

use App\Services\CatalogStorageService;
use Illuminate\Database\Eloquent\Model;

class CatalogSetting extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'hero_eyebrow',
        'hero_title',
        'hero_description',
        'hero_image_path',
        'pdf_path',
        'pdf_filename',
        'pdf_button_text',
        'show_pdf_download',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'show_pdf_download' => 'boolean',
        ];
    }

    /**
     * Retrieve or initialize catalog appearance and PDF settings.
     */
    public static function current(): self
    {
        $setting = static::query()->first();

        if ($setting !== null) {
            return $setting;
        }

        $meta = config('digital_catalog.meta', []);

        return static::query()->create([
            'hero_eyebrow' => $meta['hero_eyebrow'] ?? 'DAS ENDÜSTRİYEL KAPLAMA — KATALOG 2024',
            'hero_title' => $meta['hero_title'] ?? 'DİJİTAL ÜRÜN & UYGULAMA KATALOĞU',
            'hero_description' => $meta['hero_description'] ?? '',
            'hero_image_path' => $meta['hero_image'] ?? 'images/hero-industrial.jpg',
            'pdf_path' => $meta['pdf_path'] ?? 'source-assets/2024/11/DAS-Katalog-2024-1.pdf',
            'pdf_filename' => $meta['pdf_filename'] ?? 'DAS-Katalog-2024-1.pdf',
            'pdf_button_text' => 'Orijinal Katalog PDF İndir',
            'show_pdf_download' => true,
        ]);
    }

    /**
     * Get the public hero background image URL.
     */
    public function heroImageUrl(): ?string
    {
        return CatalogStorageService::url($this->hero_image_path);
    }

    /**
     * Get the public downloadable PDF URL.
     */
    public function pdfUrl(): ?string
    {
        return CatalogStorageService::url($this->pdf_path);
    }
}
