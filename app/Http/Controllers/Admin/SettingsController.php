<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\ImageUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageUploader,
    ) {
    }

    /**
     * Show the general, homepage, contact, social, and SEO settings form.
     */
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => SiteSetting::current(),
        ]);
    }

    /**
     * Persist general, homepage, contact, social, and SEO settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $settings = SiteSetting::current();

        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:120'],
            'site_title' => ['required', 'string', 'max:160'],
            'site_tagline' => ['nullable', 'string', 'max:180'],
            'site_description' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:4096'],
            'favicon' => ['nullable', 'image', 'mimes:png,webp,jpeg', 'max:1024'],
            'hero_image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:6144'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_favicon' => ['nullable', 'boolean'],
            'remove_hero_image' => ['nullable', 'boolean'],
            'footer_text' => ['nullable', 'string', 'max:255'],
            'animations_enabled' => ['nullable', 'boolean'],

            'hero_eyebrow' => ['nullable', 'string', 'max:120'],
            'hero_title' => ['required', 'string', 'max:220'],
            'hero_subtitle' => ['nullable', 'string', 'max:1000'],
            'hero_cta_text' => ['required', 'string', 'max:80'],

            'about_title' => ['required', 'string', 'max:160'],
            'about_subtitle' => ['nullable', 'string', 'max:220'],
            'about_content' => ['nullable', 'string', 'max:5000'],
            'about_approach_title' => ['nullable', 'string', 'max:160'],
            'about_approach_content' => ['nullable', 'string', 'max:3000'],

            'services_section_title' => ['required', 'string', 'max:160'],
            'services_section_subtitle' => ['nullable', 'string', 'max:500'],
            'projects_section_title' => ['required', 'string', 'max:160'],
            'projects_section_subtitle' => ['nullable', 'string', 'max:500'],
            'why_us_section_title' => ['required', 'string', 'max:160'],
            'why_us_section_subtitle' => ['nullable', 'string', 'max:500'],
            'why_us_titles' => ['nullable', 'array', 'max:6'],
            'why_us_titles.*' => ['nullable', 'string', 'max:100'],
            'why_us_descriptions' => ['nullable', 'array', 'max:6'],
            'why_us_descriptions.*' => ['nullable', 'string', 'max:400'],

            'phone' => ['nullable', 'string', 'max:60'],
            'whatsapp' => ['nullable', 'string', 'max:60'],
            'email' => ['nullable', 'email', 'max:160'],
            'address' => ['nullable', 'string', 'max:500'],
            'working_hours' => ['nullable', 'string', 'max:160'],
            'map_embed_url' => ['nullable', 'url', 'max:1000'],

            'social_instagram' => ['nullable', 'url', 'max:255'],
            'social_linkedin' => ['nullable', 'url', 'max:255'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'social_youtube' => ['nullable', 'url', 'max:255'],

            'seo_home_title' => ['nullable', 'string', 'max:160'],
            'seo_home_description' => ['nullable', 'string', 'max:320'],
            'seo_services_title' => ['nullable', 'string', 'max:160'],
            'seo_services_description' => ['nullable', 'string', 'max:320'],
            'seo_projects_title' => ['nullable', 'string', 'max:160'],
            'seo_projects_description' => ['nullable', 'string', 'max:320'],
            'seo_contact_title' => ['nullable', 'string', 'max:160'],
            'seo_contact_description' => ['nullable', 'string', 'max:320'],
        ]);

        if ($request->boolean('remove_logo')) {
            $this->imageUploader->delete($settings->logo_path);
            $validated['logo_path'] = null;
        }
        if ($request->hasFile('logo')) {
            $validated['logo_path'] = $this->imageUploader->upload(
                $request->file('logo'),
                'branding',
                600,
                90,
                $settings->logo_path
            );
        }

        if ($request->boolean('remove_hero_image')) {
            $this->imageUploader->delete($settings->hero_image_path);
            $validated['hero_image_path'] = null;
        }
        if ($request->hasFile('hero_image')) {
            $validated['hero_image_path'] = $this->imageUploader->upload(
                $request->file('hero_image'),
                'branding',
                1920,
                84,
                $settings->hero_image_path
            );
        }

        $whyItems = [];
        $titles = $request->input('why_us_titles', []);
        $descriptions = $request->input('why_us_descriptions', []);
        foreach ($titles as $index => $title) {
            $cleanTitle = trim((string) $title);
            $cleanDesc = trim((string) ($descriptions[$index] ?? ''));
            if ($cleanTitle !== '' || $cleanDesc !== '') {
                $whyItems[] = [
                    'title' => $cleanTitle,
                    'description' => $cleanDesc,
                ];
            }
        }
        if ($whyItems !== []) {
            $validated['why_us_items'] = $whyItems;
        }

        if ($request->boolean('remove_favicon')) {
            $this->imageUploader->delete($settings->favicon_path);
            $validated['favicon_path'] = null;
        }
        if ($request->hasFile('favicon')) {
            $validated['favicon_path'] = $this->imageUploader->upload(
                $request->file('favicon'),
                'branding',
                256,
                92,
                $settings->favicon_path
            );
        }

        if ($request->has('animations_enabled')) {
            $validated['animations_enabled'] = $request->boolean('animations_enabled');
        }

        unset(
            $validated['logo'],
            $validated['favicon'],
            $validated['hero_image'],
            $validated['remove_logo'],
            $validated['remove_favicon'],
            $validated['remove_hero_image'],
            $validated['why_us_titles'],
            $validated['why_us_descriptions']
        );

        $settings->update($validated);

        $aboutSection = \App\Models\CorporateSection::query()->where('key', 'about')->first();
        if ($aboutSection !== null) {
            $defaults = SiteSetting::defaultAttributes();
            $aboutSync = [];
            if (filled($validated['about_title'] ?? null) && $validated['about_title'] !== $defaults['about_title']) {
                $aboutSync['title'] = $validated['about_title'];
            }
            if (filled($validated['about_content'] ?? null) && $validated['about_content'] !== $defaults['about_content']) {
                $aboutSync['content'] = $validated['about_content'];
            }
            if ($aboutSync !== []) {
                $aboutSection->update($aboutSync);
                \App\Models\HomepageSection::query()
                    ->where('key', 'corporate')
                    ->update(array_filter([
                        'title' => $aboutSync['title'] ?? null,
                        'subtitle' => $aboutSync['content'] ?? null,
                        'body' => $aboutSync['content'] ?? null,
                    ], fn (?string $v): bool => filled($v)));
            }
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Site ayarları ve içerikler başarıyla güncellendi.');
    }
}
