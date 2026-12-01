<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use App\Models\Project;
use App\Services\CatalogStorageService;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function __construct(
        private readonly CatalogStorageService $storageService,
    ) {
    }

    /**
     * Display gallery images management page.
     */
    public function index(Request $request): View
    {
        SiteContentSeeder::ensureSeeded();

        $categoryFilter = trim((string) $request->query('category', ''));

        $query = GalleryImage::query()
            ->with('project')
            ->orderBy('sort_order')
            ->orderByDesc('id');

        if ($categoryFilter !== '') {
            $query->where('category', $categoryFilter);
        }

        return view('admin.gallery.index', [
            'images' => $query->get(),
            'projects' => Project::query()->orderBy('title')->get(),
            'selectedCategory' => $categoryFilter,
        ]);
    }

    /**
     * Upload one or more gallery images.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => ['nullable', 'exists:projects,id'],
            'category' => ['nullable', 'string', 'in:genel,gida,endustriyel'],
            'title' => ['nullable', 'string', 'max:160'],
            'caption' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'images' => ['required', 'array', 'min:1', 'max:12'],
            'images.*' => ['image', 'mimes:jpeg,png,webp', 'max:6144'],
        ], [
            'images.required' => 'Lütfen en az bir görsel seçiniz.',
        ]);

        $nextOrder = (int) ($validated['sort_order'] ?? 0);
        $category = $validated['category'] ?? 'genel';

        foreach ($request->file('images', []) as $file) {
            $path = $this->storageService->uploadImage($file, 'gallery');

            GalleryImage::query()->create([
                'project_id' => $validated['project_id'] ?? null,
                'category' => $category,
                'title' => $validated['title'] ?? null,
                'caption' => $validated['caption'] ?? null,
                'image_path' => $path,
                'sort_order' => $nextOrder++,
                'is_active' => true,
            ]);
        }

        return redirect()
            ->route('admin.gallery.index')
            ->with('success', 'Galeri görselleri optimize edilerek yüklendi.');
    }

    /**
     * Update an existing gallery image metadata or replace its file.
     */
    public function update(Request $request, GalleryImage $galleryImage): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'in:genel,gida,endustriyel'],
            'title' => ['nullable', 'string', 'max:160'],
            'caption' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'replacement_image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:6144'],
        ]);

        $oldPath = $galleryImage->image_path;
        $newPath = $oldPath;

        if ($request->hasFile('replacement_image')) {
            $newPath = $this->storageService->uploadImage($request->file('replacement_image'), 'gallery');
        }

        $galleryImage->update([
            'category' => $validated['category'],
            'title' => $validated['title'] ?? null,
            'caption' => $validated['caption'] ?? null,
            'sort_order' => (int) $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
            'image_path' => $newPath,
        ]);

        if ($newPath !== $oldPath) {
            $this->storageService->deleteUnreferenced($oldPath);
        }

        return redirect()
            ->route('admin.gallery.index')
            ->with('success', 'Galeri görseli güncellendi.');
    }

    /**
     * Delete a gallery image safely.
     */
    public function destroy(GalleryImage $galleryImage): RedirectResponse
    {
        $path = $galleryImage->image_path;
        $galleryImage->delete();

        $this->storageService->deleteUnreferenced($path);

        return redirect()
            ->route('admin.gallery.index')
            ->with('success', 'Görsel galeriden kaldırıldı.');
    }
}
