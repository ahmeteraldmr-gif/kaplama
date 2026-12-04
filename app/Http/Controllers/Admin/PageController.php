<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SitePage;
use App\Services\ImageUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageUploader,
    ) {
    }

    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => SitePage::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function edit(SitePage $sitePage): View
    {
        return view('admin.pages.edit', [
            'page' => $sitePage,
        ]);
    }

    public function update(Request $request, SitePage $sitePage): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'hero_title' => ['nullable', 'string', 'max:200'],
            'hero_subtitle' => ['nullable', 'string', 'max:1000'],
            'seo_title' => ['nullable', 'string', 'max:180'],
            'seo_description' => ['nullable', 'string', 'max:360'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_published' => ['nullable', 'boolean'],
            'hero_image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:8192'],
        ]);

        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('hero_image')) {
            $validated['hero_image_path'] = $this->imageUploader->upload(
                $request->file('hero_image'),
                'pages',
                1600,
                85
            );
        }

        unset($validated['hero_image']);

        $sitePage->update($validated);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', '"' . $sitePage->name . '" sayfa ve SEO ayarları güncellendi.');
    }
}
