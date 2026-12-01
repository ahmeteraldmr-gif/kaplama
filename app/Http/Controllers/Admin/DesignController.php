<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\ThemeService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DesignController extends Controller
{
    public function __construct(
        private readonly ThemeService $themeService,
    ) {
    }

    /**
     * Show the dynamic design settings page (TASARIM AYARLARI).
     */
    public function edit(): View
    {
        return view('admin.design.edit', [
            'settings' => SiteSetting::current(),
            'presets' => $this->themeService->presets(),
            'fonts' => $this->themeService->availableFonts(),
        ]);
    }

    /**
     * Update custom colors, typography, radii, and light/dark mode.
     */
    public function update(Request $request): RedirectResponse
    {
        $fontKeys = array_keys($this->themeService->availableFonts());

        $validated = $request->validate([
            'theme_mode' => ['required', Rule::in(['light', 'dark'])],
            'color_primary' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'color_secondary' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'color_accent' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'color_background' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'color_surface' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'color_text' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'color_text_muted' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'color_button' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'font_heading' => ['required', Rule::in($fontKeys)],
            'font_body' => ['required', Rule::in($fontKeys)],
            'button_radius' => ['required', 'integer', 'min:0', 'max:999'],
            'card_radius' => ['required', 'integer', 'min:0', 'max:48'],
        ]);

        $settings = SiteSetting::current();
        $validated['theme_preset'] = 'custom';
        $settings->update($validated);

        return redirect()
            ->route('admin.design.edit')
            ->with('success', 'Tasarım ayarları kaydedildi ve tüm siteye uygulandı.');
    }

    /**
     * Apply one of the built-in color presets with a single click.
     */
    public function applyPreset(Request $request): RedirectResponse
    {
        $presets = $this->themeService->presets();

        $validated = $request->validate([
            'preset' => ['required', Rule::in(array_keys($presets))],
        ]);

        $presetKey = $validated['preset'];
        $preset = $presets[$presetKey];

        $settings = SiteSetting::current();
        $settings->update([
            'theme_preset' => $presetKey,
            'theme_mode' => $preset['theme_mode'],
            'color_primary' => $preset['color_primary'],
            'color_secondary' => $preset['color_secondary'],
            'color_accent' => $preset['color_accent'],
            'color_background' => $preset['color_background'],
            'color_surface' => $preset['color_surface'],
            'color_text' => $preset['color_text'],
            'color_text_muted' => $preset['color_text_muted'],
            'color_button' => $preset['color_button'],
        ]);

        return redirect()
            ->route('admin.design.edit')
            ->with('success', '"' . $preset['name'] . '" renk paleti tüm siteye uygulandı.');
    }
}
