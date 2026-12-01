<?php

namespace App\Services;

use App\Models\SiteSetting;

class ThemeService
{
    /**
     * Built-in color presets selectable with one click in the admin panel.
     *
     * @return array<string, array{
     *     name: string,
     *     description: string,
     *     theme_mode: string,
     *     color_primary: string,
     *     color_secondary: string,
     *     color_accent: string,
     *     color_background: string,
     *     color_surface: string,
     *     color_text: string,
     *     color_text_muted: string,
     *     color_button: string
     * }>
     */
    public function presets(): array
    {
        return [
            'midnight-gold' => [
                'name' => 'Midnight Gold',
                'description' => 'Derin antrasit zemin üzerinde sıcak altın vurgu ve taş tonlu açık yüzeyler.',
                'theme_mode' => 'light',
                'color_primary' => '#101820',
                'color_secondary' => '#1C2935',
                'color_accent' => '#D4A853',
                'color_background' => '#F4F2ED',
                'color_surface' => '#FFFFFF',
                'color_text' => '#202833',
                'color_text_muted' => '#8A929B',
                'color_button' => '#D4A853',
            ],
            'royal-blue' => [
                'name' => 'Royal Blue',
                'description' => 'Kurumsal lacivert tonlar ve net kobalt mavisi vurgular.',
                'theme_mode' => 'light',
                'color_primary' => '#0B1D3A',
                'color_secondary' => '#142E54',
                'color_accent' => '#3B82F6',
                'color_background' => '#F3F6FA',
                'color_surface' => '#FFFFFF',
                'color_text' => '#1E293B',
                'color_text_muted' => '#64748B',
                'color_button' => '#2563EB',
            ],
            'modern-black' => [
                'name' => 'Modern Black',
                'description' => 'Monokrom siyah, koyu grafit yüzeyler ve keskin platin kontrast.',
                'theme_mode' => 'dark',
                'color_primary' => '#09090B',
                'color_secondary' => '#18181B',
                'color_accent' => '#E4E4E7',
                'color_background' => '#0F1013',
                'color_surface' => '#18181B',
                'color_text' => '#F4F4F5',
                'color_text_muted' => '#A1A1AA',
                'color_button' => '#E4E4E7',
            ],
            'elegant-white' => [
                'name' => 'Elegant White',
                'description' => 'Ferah beyaz arka plan, yumuşak taş kartlar ve zarif bronz detaylar.',
                'theme_mode' => 'light',
                'color_primary' => '#1E293B',
                'color_secondary' => '#334155',
                'color_accent' => '#B45309',
                'color_background' => '#FFFFFF',
                'color_surface' => '#F8FAFC',
                'color_text' => '#0F172A',
                'color_text_muted' => '#64748B',
                'color_button' => '#1E293B',
            ],
            'forest-green' => [
                'name' => 'Forest Green',
                'description' => 'Zümrüt koyu yeşil zemin ile sıcak pirinç ve doğal krem dengesi.',
                'theme_mode' => 'light',
                'color_primary' => '#0F241D',
                'color_secondary' => '#18382D',
                'color_accent' => '#C59B42',
                'color_background' => '#F4F6F2',
                'color_surface' => '#FFFFFF',
                'color_text' => '#1A2B24',
                'color_text_muted' => '#6B7D74',
                'color_button' => '#18382D',
            ],
        ];
    }

    /**
     * Curated Google Fonts options for headings and body text.
     *
     * @return array<string, string>
     */
    public function availableFonts(): array
    {
        return [
            'Plus Jakarta Sans' => 'Plus Jakarta Sans (Modern Kurumsal)',
            'Inter' => 'Inter (Temiz & Okunaklı)',
            'Montserrat' => 'Montserrat (Güçlü Geometrik)',
            'Playfair Display' => 'Playfair Display (Klasik & Lüks)',
            'Cormorant Garamond' => 'Cormorant Garamond (Prestij Serif)',
            'Poppins' => 'Poppins (Modern Dengeli)',
            'Manrope' => 'Manrope (Minimalist Teknik)',
            'DM Sans' => 'DM Sans (Net & Çağdaş)',
        ];
    }

    /**
     * Build Google Fonts stylesheet URL for the active heading and body fonts.
     */
    public function googleFontsUrl(SiteSetting $setting): string
    {
        $families = array_unique([
            $setting->font_heading ?: 'Plus Jakarta Sans',
            $setting->font_body ?: 'Inter',
        ]);

        $queryParts = [];
        foreach ($families as $family) {
            $encoded = str_replace(' ', '+', trim($family));
            $queryParts[] = "family={$encoded}:wght@400;500;600;700;800";
        }

        return 'https://fonts.googleapis.com/css2?' . implode('&', $queryParts) . '&display=swap';
    }

    /**
     * Build centralized CSS custom properties block from database settings.
     */
    public function buildCssVariables(SiteSetting $setting): string
    {
        $primary = $this->sanitizeHex($setting->color_primary, '#101820');
        $secondary = $this->sanitizeHex($setting->color_secondary, '#1C2935');
        $accent = $this->sanitizeHex($setting->color_accent, '#D4A853');
        $background = $this->sanitizeHex($setting->color_background, '#F4F2ED');
        $surface = $this->sanitizeHex($setting->color_surface, '#FFFFFF');
        $text = $this->sanitizeHex($setting->color_text, '#202833');
        $textMuted = $this->sanitizeHex($setting->color_text_muted, '#8A929B');
        $button = $this->sanitizeHex($setting->color_button, $accent);

        $isDark = $setting->theme_mode === 'dark';

        if ($isDark && $this->isLightColor($background)) {
            $background = $primary;
            $surface = $secondary;
            $text = '#F4F4F5';
            $textMuted = '#A1A1AA';
        } elseif (! $isDark && ! $this->isLightColor($background)) {
            $background = '#F4F2ED';
            $surface = '#FFFFFF';
            $text = '#202833';
            $textMuted = '#6B7280';
        }

        $buttonText = $this->isLightColor($button) ? '#101820' : '#FFFFFF';
        $accentText = $this->isLightColor($accent) ? '#101820' : '#FFFFFF';
        $primaryText = $this->isLightColor($primary) ? '#101820' : '#FFFFFF';
        $borderColor = $isDark ? 'rgba(255, 255, 255, 0.12)' : 'rgba(16, 24, 32, 0.1)';
        $surfaceMuted = $isDark ? $this->adjustBrightness($secondary, 10) : $this->adjustBrightness($background, -6);

        $fontHeading = $this->sanitizeFont($setting->font_heading, 'Plus Jakarta Sans');
        $fontBody = $this->sanitizeFont($setting->font_body, 'Inter');
        $btnRadius = max(0, min(999, (int) $setting->button_radius));
        $cardRadius = max(0, min(48, (int) $setting->card_radius));

        return ":root {\n"
            . "    --color-primary: {$primary};\n"
            . "    --color-secondary: {$secondary};\n"
            . "    --color-accent: {$accent};\n"
            . "    --color-accent-hover: " . $this->adjustBrightness($accent, -14) . ";\n"
            . "    --color-accent-soft: " . $this->hexToRgba($accent, 0.14) . ";\n"
            . "    --color-bg: {$background};\n"
            . "    --color-surface: {$surface};\n"
            . "    --color-surface-muted: {$surfaceMuted};\n"
            . "    --color-text: {$text};\n"
            . "    --color-text-muted: {$textMuted};\n"
            . "    --color-button: {$button};\n"
            . "    --color-button-hover: " . $this->adjustBrightness($button, -14) . ";\n"
            . "    --color-button-text: {$buttonText};\n"
            . "    --color-accent-text: {$accentText};\n"
            . "    --color-primary-text: {$primaryText};\n"
            . "    --color-border: {$borderColor};\n"
            . "    --font-heading: '{$fontHeading}', -apple-system, BlinkMacSystemFont, sans-serif;\n"
            . "    --font-body: '{$fontBody}', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;\n"
            . "    --radius-button: {$btnRadius}px;\n"
            . "    --radius-card: {$cardRadius}px;\n"
            . '}';
    }

    /**
     * Validate hex color string.
     */
    public function sanitizeHex(?string $value, string $fallback): string
    {
        if ($value !== null && preg_match('/^#[0-9A-Fa-f]{6}$/', trim($value)) === 1) {
            return strtoupper(trim($value));
        }

        return $fallback;
    }

    /**
     * Sanitize font family against known safe choices.
     */
    private function sanitizeFont(?string $font, string $fallback): string
    {
        $fonts = $this->availableFonts();

        if ($font !== null && array_key_exists($font, $fonts)) {
            return $font;
        }

        return $fallback;
    }

    /**
     * Determine whether a hex color is perceptually light.
     */
    private function isLightColor(string $hex): bool
    {
        [$r, $g, $b] = $this->hexToRgb($hex);
        $luminance = (0.299 * $r + 0.587 * $g + 0.114 * $b) / 255;

        return $luminance > 0.58;
    }

    /**
     * Adjust hex color brightness by delta (-255..255).
     */
    private function adjustBrightness(string $hex, int $delta): string
    {
        [$r, $g, $b] = $this->hexToRgb($hex);
        $r = max(0, min(255, $r + $delta));
        $g = max(0, min(255, $g + $delta));
        $b = max(0, min(255, $b + $delta));

        return sprintf('#%02X%02X%02X', $r, $g, $b);
    }

    /**
     * Convert hex color to rgba() string.
     */
    private function hexToRgba(string $hex, float $alpha): string
    {
        [$r, $g, $b] = $this->hexToRgb($hex);

        return sprintf('rgba(%d, %d, %d, %.2f)', $r, $g, $b, $alpha);
    }

    /**
     * @return array{0: int, 1: int, 2: int}
     */
    private function hexToRgb(string $hex): array
    {
        $clean = ltrim($hex, '#');

        return [
            hexdec(substr($clean, 0, 2)),
            hexdec(substr($clean, 2, 2)),
            hexdec(substr($clean, 4, 2)),
        ];
    }
}
