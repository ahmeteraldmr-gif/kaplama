<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CorporateSection;
use App\Models\SiteSetting;
use App\Services\ImageUploadService;
use Database\Seeders\CorporateSectionsSeeder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AboutController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageUploader,
    ) {
    }

    /**
     * Show the independent Corporate Identity management screen under Hakkımızda.
     */
    public function edit(): View
    {
        if (CorporateSection::query()->count() === 0) {
            (new CorporateSectionsSeeder())->run();
        }

        return view('admin.about.edit', [
            'settings' => SiteSetting::current(),
            'defaults' => SiteSetting::defaultAttributes(),
            'sections' => CorporateSection::query()->orderBy('sort_order')->orderBy('id')->get()->keyBy('key'),
        ]);
    }

    /**
     * Update ONLY the Mission section (does not touch Vision or other sections).
     */
    public function updateMission(Request $request): RedirectResponse
    {
        $settings = SiteSetting::current();

        $validated = $request->validate([
            'mission_eyebrow' => ['nullable', 'string', 'max:140'],
            'mission_title' => ['required', 'string', 'max:160'],
            'mission_subtitle' => ['nullable', 'string', 'max:255'],
            'mission_content' => ['required', 'string', 'max:5000'],
            'mission_sort_order' => ['nullable', 'integer', 'min:1', 'max:99'],
            'mission_image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:8192'],
            'remove_mission_image' => ['nullable', 'boolean'],
            'mission_visible' => ['nullable', 'boolean'],
        ], [
            'mission_title.required' => 'Misyon başlığı zorunludur.',
            'mission_content.required' => 'Misyon açıklaması zorunludur.',
        ]);

        $payload = [
            'mission_title' => $validated['mission_title'],
            'mission_content' => $validated['mission_content'],
            'mission_visible' => $request->boolean('mission_visible'),
        ];

        if ($request->boolean('remove_mission_image')) {
            if ($this->isUploadedStoragePath($settings->mission_image_path)) {
                $this->imageUploader->delete($settings->mission_image_path);
            }
            $payload['mission_image_path'] = '';
        }

        if ($request->hasFile('mission_image')) {
            $payload['mission_image_path'] = $this->imageUploader->upload(
                $request->file('mission_image'),
                'about/mission',
                1600,
                86,
                $this->isUploadedStoragePath($settings->mission_image_path) ? $settings->mission_image_path : null
            );
        }

        $settings->update($payload);

        $section = CorporateSection::query()->where('key', 'mission')->first();
        if ($section !== null) {
            $section->update([
                'eyebrow' => $validated['mission_eyebrow'] ?? $section->eyebrow,
                'title' => $validated['mission_title'],
                'subtitle' => $validated['mission_subtitle'] ?? $section->subtitle,
                'content' => $validated['mission_content'],
                'image_path' => array_key_exists('mission_image_path', $payload) ? $payload['mission_image_path'] : $section->image_path,
                'sort_order' => $validated['mission_sort_order'] ?? $section->sort_order,
                'is_visible' => $payload['mission_visible'],
            ]);
        }

        return redirect()
            ->route('admin.about.edit')
            ->with('success_mission', 'Misyonumuz bölümü güncellendi ve canlı siteye yansıtıldı.');
    }

    /**
     * Update ONLY the Vision section (does not touch Mission or other sections).
     */
    public function updateVision(Request $request): RedirectResponse
    {
        $settings = SiteSetting::current();

        $validated = $request->validate([
            'vision_eyebrow' => ['nullable', 'string', 'max:140'],
            'vision_title' => ['required', 'string', 'max:160'],
            'vision_subtitle' => ['nullable', 'string', 'max:255'],
            'vision_content' => ['required', 'string', 'max:5000'],
            'vision_sort_order' => ['nullable', 'integer', 'min:1', 'max:99'],
            'vision_image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:8192'],
            'remove_vision_image' => ['nullable', 'boolean'],
            'vision_visible' => ['nullable', 'boolean'],
        ], [
            'vision_title.required' => 'Vizyon başlığı zorunludur.',
            'vision_content.required' => 'Vizyon açıklaması zorunludur.',
        ]);

        $payload = [
            'vision_title' => $validated['vision_title'],
            'vision_content' => $validated['vision_content'],
            'vision_visible' => $request->boolean('vision_visible'),
        ];

        if ($request->boolean('remove_vision_image')) {
            if ($this->isUploadedStoragePath($settings->vision_image_path)) {
                $this->imageUploader->delete($settings->vision_image_path);
            }
            $payload['vision_image_path'] = '';
        }

        if ($request->hasFile('vision_image')) {
            $payload['vision_image_path'] = $this->imageUploader->upload(
                $request->file('vision_image'),
                'about/vision',
                1600,
                86,
                $this->isUploadedStoragePath($settings->vision_image_path) ? $settings->vision_image_path : null
            );
        }

        $settings->update($payload);

        $section = CorporateSection::query()->where('key', 'vision')->first();
        if ($section !== null) {
            $section->update([
                'eyebrow' => $validated['vision_eyebrow'] ?? $section->eyebrow,
                'title' => $validated['vision_title'],
                'subtitle' => $validated['vision_subtitle'] ?? $section->subtitle,
                'content' => $validated['vision_content'],
                'image_path' => array_key_exists('vision_image_path', $payload) ? $payload['vision_image_path'] : $section->image_path,
                'sort_order' => $validated['vision_sort_order'] ?? $section->sort_order,
                'is_visible' => $payload['vision_visible'],
            ]);
        }

        return redirect()
            ->route('admin.about.edit')
            ->with('success_vision', 'Vizyonumuz bölümü güncellendi ve canlı siteye yansıtıldı.');
    }

    /**
     * Independently update any other corporate section (about, values, approach, documents).
     */
    public function updateSection(Request $request, CorporateSection $section): RedirectResponse
    {
        $validated = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:140'],
            'title' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string', 'max:6000'],
            'items_text' => ['nullable', 'string', 'max:6000'],
            'sort_order' => ['required', 'integer', 'min:1', 'max:99'],
            'is_visible' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:8192'],
            'remove_image' => ['nullable', 'boolean'],
            'step_numbers' => ['nullable', 'array', 'max:8'],
            'step_numbers.*' => ['nullable', 'string', 'max:16'],
            'step_titles' => ['nullable', 'array', 'max:8'],
            'step_titles.*' => ['nullable', 'string', 'max:160'],
            'step_descriptions' => ['nullable', 'array', 'max:8'],
            'step_descriptions.*' => ['nullable', 'string', 'max:600'],
            'step_images' => ['nullable', 'array', 'max:8'],
            'step_images.*' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:8192'],
            'step_remove_images' => ['nullable', 'array'],
        ], [
            'title.required' => 'Bölüm başlığı zorunludur.',
        ]);

        $payload = [
            'eyebrow' => $validated['eyebrow'] ?? null,
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'content' => $validated['content'] ?? null,
            'sort_order' => (int) $validated['sort_order'],
            'is_visible' => $request->boolean('is_visible'),
        ];

        if ($request->has('step_titles')) {
            $existingItems = is_array($section->items) ? $section->items : [];
            $stepNumbers = $request->input('step_numbers', []);
            $stepTitles = $request->input('step_titles', []);
            $stepDescs = $request->input('step_descriptions', []);
            $stepRemove = $request->input('step_remove_images', []);
            $stepFiles = $request->file('step_images', []);

            $structuredItems = [];
            foreach ($stepTitles as $idx => $rawTitle) {
                $cleanTitle = trim((string) $rawTitle);
                $cleanDesc = trim((string) ($stepDescs[$idx] ?? ''));
                $cleanNum = trim((string) ($stepNumbers[$idx] ?? sprintf('%02d', $idx + 1)));

                if ($cleanTitle === '' && $cleanDesc === '') {
                    continue;
                }

                $currentImg = $existingItems[$idx]['image'] ?? null;

                if (! empty($stepRemove[$idx])) {
                    if ($this->isUploadedStoragePath($currentImg)) {
                        $this->imageUploader->delete($currentImg);
                    }
                    $currentImg = null;
                }

                if (isset($stepFiles[$idx]) && $stepFiles[$idx] !== null) {
                    $currentImg = $this->imageUploader->upload(
                        $stepFiles[$idx],
                        'about/' . $section->key . '/step-' . ($idx + 1),
                        1400,
                        86,
                        $this->isUploadedStoragePath($currentImg) ? $currentImg : null
                    );
                }

                $structuredItems[] = [
                    'number' => $cleanNum !== '' ? $cleanNum : sprintf('%02d', $idx + 1),
                    'title' => $cleanTitle,
                    'description' => $cleanDesc,
                    'image' => $currentImg,
                ];
            }

            $payload['items'] = $structuredItems;
        } elseif ($request->has('items_text')) {
            $payload['items'] = $this->parseItems((string) ($validated['items_text'] ?? ''));
        }

        if ($request->boolean('remove_image')) {
            if ($this->isUploadedStoragePath($section->image_path)) {
                $this->imageUploader->delete($section->image_path);
            }
            $payload['image_path'] = '';
        }

        if ($request->hasFile('image')) {
            $payload['image_path'] = $this->imageUploader->upload(
                $request->file('image'),
                'about/' . $section->key,
                1600,
                86,
                $this->isUploadedStoragePath($section->image_path) ? $section->image_path : null
            );
        }

        $section->update($payload);

        if ($section->key === 'approach') {
            \App\Models\HomepageSection::query()
                ->where('key', 'approach')
                ->update([
                    'eyebrow' => $section->eyebrow,
                    'title' => $section->title,
                    'subtitle' => $section->content,
                    'is_visible' => $section->is_visible,
                ]);
        } elseif ($section->key === 'about') {
            $firstPara = preg_split('/\r\n\r\n|\n\n/', trim((string) ($section->content ?? '')))[0] ?? $section->subtitle;
            \App\Models\HomepageSection::query()
                ->where('key', 'corporate')
                ->update([
                    'eyebrow' => $section->eyebrow,
                    'title' => $section->title,
                    'subtitle' => $firstPara,
                    'body' => $section->content,
                    'image_path' => $section->image_path,
                    'is_visible' => $section->is_visible,
                ]);

            SiteSetting::current()->update([
                'about_title' => $section->title,
                'about_content' => $section->content,
            ]);
        }

        return redirect()
            ->route('admin.about.edit')
            ->with('success_section_' . $section->key, '"' . $section->label . '" bölümü güncellendi ve canlı siteye yansıtıldı.');
    }

    /**
     * Quickly toggle a corporate section's visibility without changing its content.
     */
    public function toggleSection(CorporateSection $section): RedirectResponse
    {
        $section->update(['is_visible' => ! $section->is_visible]);

        if ($section->key === 'mission') {
            SiteSetting::current()->update(['mission_visible' => $section->is_visible]);
        } elseif ($section->key === 'vision') {
            SiteSetting::current()->update(['vision_visible' => $section->is_visible]);
        } elseif ($section->key === 'approach') {
            \App\Models\HomepageSection::query()
                ->where('key', 'approach')
                ->update(['is_visible' => $section->is_visible]);
        }

        return redirect()
            ->route('admin.about.edit')
            ->with('success', '"' . $section->label . '" ' . ($section->is_visible ? 'yayına alındı.' : 'gizlendi.'));
    }

    /**
     * Create a new custom corporate section for /hakkimizda.
     */
    public function storeSection(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:140'],
            'title' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string', 'max:6000'],
            'items_text' => ['nullable', 'string', 'max:6000'],
            'sort_order' => ['required', 'integer', 'min:1', 'max:99'],
            'is_visible' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:8192'],
        ], [
            'title.required' => 'Yeni bölüm başlığı zorunludur.',
        ]);

        $baseKey = Str::slug($validated['title']);
        $key = $baseKey !== '' ? substr($baseKey, 0, 50) : 'ozel-bolum';
        $suffix = 1;
        while (CorporateSection::query()->where('key', $key)->exists()) {
            $key = substr($baseKey ?: 'ozel-bolum', 0, 46) . '-' . $suffix++;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->imageUploader->upload($request->file('image'), 'about/' . $key, 1600, 86);
        }

        $section = CorporateSection::query()->create([
            'key' => $key,
            'label' => $validated['title'],
            'eyebrow' => $validated['eyebrow'] ?? 'KURUMSAL',
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'content' => $validated['content'] ?? null,
            'items' => filled($validated['items_text'] ?? null) ? $this->parseItems((string) $validated['items_text']) : [],
            'image_path' => $imagePath,
            'sort_order' => (int) $validated['sort_order'],
            'is_visible' => $request->boolean('is_visible', true),
        ]);

        return redirect()
            ->route('admin.about.edit')
            ->with('success', '"' . $section->title . '" yeni kurumsal bölüm olarak eklendi.');
    }

    /**
     * Delete a custom corporate section (core sections are protected from accidental deletion).
     */
    public function destroySection(CorporateSection $section): RedirectResponse
    {
        $coreKeys = ['about', 'mission', 'vision', 'values', 'approach', 'documents'];
        if (in_array($section->key, $coreKeys, true)) {
            return redirect()
                ->route('admin.about.edit')
                ->with('error', 'Temel kurumsal bölümler silinemez; görünürlüğünü gizleyebilirsiniz.');
        }

        if ($this->isUploadedStoragePath($section->image_path)) {
            $this->imageUploader->delete($section->image_path);
        }

        $title = $section->title;
        $section->delete();

        return redirect()
            ->route('admin.about.edit')
            ->with('success', '"' . $title . '" bölümü silindi.');
    }

    /**
     * Parse lines of "Başlık | Açıklama" into structured array items.
     *
     * @return list<array{title: string, description: string}>
     */
    private function parseItems(string $text): array
    {
        $items = [];
        $lines = preg_split('/\r\n|\r|\n/', trim($text)) ?: [];

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line, 2));
            $items[] = [
                'title' => $parts[0] ?? '',
                'description' => $parts[1] ?? '',
            ];
        }

        return $items;
    }

    private function isUploadedStoragePath(?string $path): bool
    {
        if (empty($path)) {
            return false;
        }

        return ! str_starts_with($path, 'images/')
            && ! str_starts_with($path, 'source-assets/')
            && ! str_starts_with($path, 'catalog-assets/');
    }
}
