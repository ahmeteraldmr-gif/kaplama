<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use App\Services\ImageUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomepageController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageUploader,
    ) {
    }

    public function index(): View
    {
        return view('admin.homepage.index', [
            'sections' => HomepageSection::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function edit(HomepageSection $section): View
    {
        return view('admin.homepage.edit', [
            'section' => $section,
        ]);
    }

    public function update(Request $request, HomepageSection $section): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'eyebrow' => ['nullable', 'string', 'max:160'],
            'title' => ['nullable', 'string', 'max:220'],
            'subtitle' => ['nullable', 'string', 'max:2000'],
            'body' => ['nullable', 'string', 'max:5000'],
            'cta_primary_text' => ['nullable', 'string', 'max:100'],
            'cta_primary_url' => ['nullable', 'string', 'max:255'],
            'cta_secondary_text' => ['nullable', 'string', 'max:100'],
            'cta_secondary_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_visible' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:8192'],
            'poster' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:8192'],
            'video' => ['nullable', 'file', 'mimes:mp4,webm', 'max:51200'],
            'remove_video' => ['nullable', 'boolean'],
            'remove_image' => ['nullable', 'boolean'],
            'remove_poster' => ['nullable', 'boolean'],
        ]);

        $validated['is_visible'] = $request->boolean('is_visible');

        if ($request->boolean('remove_image')) {
            $this->deleteStoredPath($section->image_path);
            $validated['image_path'] = null;
        }
        if ($request->hasFile('image')) {
            $validated['image_path'] = $this->imageUploader->upload(
                $request->file('image'),
                'homepage',
                1600,
                86,
                $this->isStoragePath($section->image_path) ? $section->image_path : null
            );
        }

        if ($request->boolean('remove_poster')) {
            $this->deleteStoredPath($section->poster_path);
            $validated['poster_path'] = null;
        }
        if ($request->hasFile('poster')) {
            $validated['poster_path'] = $this->imageUploader->upload(
                $request->file('poster'),
                'homepage/posters',
                1600,
                85,
                $this->isStoragePath($section->poster_path) ? $section->poster_path : null
            );
        }

        if ($request->boolean('remove_video')) {
            $this->deleteStoredPath($section->video_path);
            $validated['video_path'] = null;
        }
        if ($request->hasFile('video')) {
            $this->deleteStoredPath($section->video_path);
            $validated['video_path'] = $request->file('video')->store('homepage/videos', 'public');
        }

        unset($validated['image'], $validated['poster'], $validated['video'], $validated['remove_video'], $validated['remove_image'], $validated['remove_poster']);

        $section->update($validated);

        if ($section->key === 'corporate') {
            $combinedContent = collect([$section->subtitle, $section->body])
                ->filter(fn (?string $part): bool => filled($part))
                ->implode("\n\n");

            $corpAbout = \App\Models\CorporateSection::query()->where('key', 'about')->first();
            if ($corpAbout !== null) {
                $corpAbout->update([
                    'eyebrow' => $section->eyebrow ?: $corpAbout->eyebrow,
                    'title' => $section->title ?: $corpAbout->title,
                    'content' => $combinedContent !== '' ? $combinedContent : $corpAbout->content,
                    'image_path' => $section->image_path ?? $corpAbout->image_path,
                    'is_visible' => $section->is_visible,
                ]);
            }

            if ($combinedContent !== '' || filled($section->title)) {
                \App\Models\SiteSetting::current()->update(array_filter([
                    'about_title' => $section->title,
                    'about_content' => $combinedContent !== '' ? $combinedContent : null,
                ], fn (?string $v): bool => filled($v)));
            }
        } elseif ($section->key === 'approach') {
            \App\Models\CorporateSection::query()
                ->where('key', 'approach')
                ->update([
                    'eyebrow' => $section->eyebrow,
                    'title' => $section->title,
                    'content' => $section->subtitle,
                    'is_visible' => $section->is_visible,
                ]);
        }

        return redirect()
            ->route('admin.homepage.index')
            ->with('success', '"' . $section->label . '" bölümü güncellendi.');
    }

    public function toggleVisibility(HomepageSection $section): RedirectResponse
    {
        $section->update(['is_visible' => ! $section->is_visible]);

        return redirect()
            ->route('admin.homepage.index')
            ->with('success', '"' . $section->label . '" ' . ($section->is_visible ? 'yayına alındı.' : 'gizlendi.'));
    }

    private function isStoragePath(?string $path): bool
    {
        if (empty($path)) {
            return false;
        }

        return ! str_starts_with($path, 'images/')
            && ! str_starts_with($path, 'videos/')
            && ! str_starts_with($path, 'source-assets/');
    }

    private function deleteStoredPath(?string $path): void
    {
        if ($this->isStoragePath($path) && Storage::disk('public')->exists((string) $path)) {
            Storage::disk('public')->delete((string) $path);
        }
    }
}
