<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatalogCategory;
use App\Models\CatalogItem;
use App\Models\CatalogItemImage;
use App\Models\CatalogSetting;
use App\Services\CatalogStorageService;
use Database\Seeders\CatalogSeeder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CatalogController extends Controller
{
    public function __construct(
        private readonly CatalogStorageService $storageService,
    ) {
    }

    /**
     * Display catalog items overview and quick management actions.
     */
    public function index(Request $request): View
    {
        CatalogSeeder::ensureSeeded();

        $categoryId = $request->integer('category');
        $search = trim((string) $request->query('q', ''));

        $itemsQuery = CatalogItem::query()
            ->with(['category', 'images'])
            ->orderBy('sort_order')
            ->orderBy('id');

        if ($categoryId > 0) {
            $itemsQuery->where('catalog_category_id', $categoryId);
        }

        if ($search !== '') {
            $itemsQuery->where(function ($query) use ($search): void {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('subtitle', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        return view('admin.catalog.index', [
            'items' => $itemsQuery->get(),
            'categories' => CatalogCategory::query()->orderBy('sort_order')->orderBy('id')->get(),
            'settings' => CatalogSetting::current(),
            'stats' => [
                'total_items' => CatalogItem::query()->count(),
                'published_items' => CatalogItem::query()->where('is_published', true)->count(),
                'featured_items' => CatalogItem::query()->where('is_featured', true)->count(),
                'categories' => CatalogCategory::query()->count(),
                'images' => CatalogItemImage::query()->count(),
            ],
            'selectedCategory' => $categoryId,
            'search' => $search,
        ]);
    }

    /**
     * Bulk update item sort orders.
     */
    public function updateOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'orders' => ['required', 'array'],
            'orders.*' => ['integer', 'min:0', 'max:9999'],
        ]);

        foreach ($validated['orders'] as $itemId => $order) {
            CatalogItem::query()
                ->whereKey((int) $itemId)
                ->update(['sort_order' => (int) $order]);
        }

        return redirect()
            ->route('admin.catalog.index')
            ->with('success', 'Katalog ürün sıralaması güncellendi.');
    }

    /**
     * Show create catalog item form.
     */
    public function create(): View
    {
        CatalogSeeder::ensureSeeded();

        return view('admin.catalog.items.form', [
            'item' => new CatalogItem([
                'is_published' => true,
                'is_featured' => false,
                'sort_order' => (int) CatalogItem::query()->max('sort_order') + 1,
            ]),
            'categories' => CatalogCategory::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    /**
     * Store a newly created catalog item and optional primary/gallery images.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateItem($request);
        $data['slug'] = $this->uniqueItemSlug(($data['slug'] ?? '') !== '' ? $data['slug'] : $data['title']);
        $data['specs'] = $this->parseSpecsLines($request->input('specs_text'));

        if ($request->hasFile('primary_image')) {
            $data['primary_image_path'] = $this->storageService->uploadImage(
                $request->file('primary_image'),
                'catalog/items'
            );
        }

        unset($data['primary_image'], $data['specs_text'], $data['remove_primary_image'], $data['gallery_images']);

        $item = CatalogItem::query()->create($data);

        if ($request->hasFile('gallery_images')) {
            $sortOrder = 1;
            foreach ($request->file('gallery_images', []) as $file) {
                $path = $this->storageService->uploadImage($file, 'catalog/items');
                CatalogItemImage::query()->create([
                    'catalog_item_id' => $item->id,
                    'image_path' => $path,
                    'caption' => null,
                    'sort_order' => $sortOrder++,
                ]);
            }
        }

        return redirect()
            ->route('admin.catalog.items.edit', $item)
            ->with('success', 'Yeni katalog ürünü eklendi.');
    }

    /**
     * Show edit form for a catalog item and its image gallery.
     */
    public function edit(CatalogItem $catalogItem): View
    {
        $catalogItem->load(['category', 'images']);

        return view('admin.catalog.items.form', [
            'item' => $catalogItem,
            'categories' => CatalogCategory::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    /**
     * Update catalog item details and primary image.
     */
    public function update(Request $request, CatalogItem $catalogItem): RedirectResponse
    {
        $data = $this->validateItem($request, $catalogItem->id);
        $data['slug'] = $this->uniqueItemSlug(
            ($data['slug'] ?? '') !== '' ? $data['slug'] : $data['title'],
            $catalogItem->id
        );
        $data['specs'] = $this->parseSpecsLines($request->input('specs_text'));

        $oldPrimaryPath = $catalogItem->primary_image_path;

        if ($request->boolean('remove_primary_image')) {
            $data['primary_image_path'] = null;
        }

        if ($request->hasFile('primary_image')) {
            $data['primary_image_path'] = $this->storageService->uploadImage(
                $request->file('primary_image'),
                'catalog/items'
            );
        }

        unset($data['primary_image'], $data['specs_text'], $data['remove_primary_image'], $data['gallery_images']);

        $catalogItem->update($data);

        if (
            ($request->boolean('remove_primary_image') || $request->hasFile('primary_image'))
            && $oldPrimaryPath !== null
            && $oldPrimaryPath !== $catalogItem->primary_image_path
        ) {
            $this->storageService->deleteUnreferenced($oldPrimaryPath);
        }

        return redirect()
            ->route('admin.catalog.items.edit', $catalogItem)
            ->with('success', 'Katalog ürünü güncellendi.');
    }

    /**
     * Delete catalog item and clean up unreferenced storage images.
     */
    public function destroy(CatalogItem $catalogItem): RedirectResponse
    {
        $catalogItem->load('images');
        $pathsToCheck = [];

        if ($catalogItem->primary_image_path !== null) {
            $pathsToCheck[] = $catalogItem->primary_image_path;
        }

        foreach ($catalogItem->images as $galleryImage) {
            $pathsToCheck[] = $galleryImage->image_path;
        }

        $catalogItem->delete();

        foreach (array_unique($pathsToCheck) as $path) {
            $this->storageService->deleteUnreferenced($path);
        }

        return redirect()
            ->route('admin.catalog.index')
            ->with('success', 'Katalog ürünü ve ilişkili görselleri silindi.');
    }

    /**
     * Toggle published visibility status of an item.
     */
    public function togglePublished(CatalogItem $catalogItem): RedirectResponse
    {
        $catalogItem->update([
            'is_published' => ! $catalogItem->is_published,
        ]);

        return redirect()
            ->route('admin.catalog.index')
            ->with('success', 'Ürün yayın durumu güncellendi.');
    }

    /**
     * Toggle featured status of an item.
     */
    public function toggleFeatured(CatalogItem $catalogItem): RedirectResponse
    {
        $catalogItem->update([
            'is_featured' => ! $catalogItem->is_featured,
        ]);

        return redirect()
            ->route('admin.catalog.index')
            ->with('success', 'Öne çıkan durumu güncellendi.');
    }

    /**
     * Upload one or more gallery photos for an item.
     */
    public function storeImages(Request $request, CatalogItem $catalogItem): RedirectResponse
    {
        $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:15'],
            'images.*' => ['image', 'mimes:jpeg,png,webp', 'max:6144'],
            'caption' => ['nullable', 'string', 'max:220'],
        ], [
            'images.required' => 'Lütfen en az bir görsel dosyası seçiniz.',
        ]);

        $nextOrder = (int) $catalogItem->images()->max('sort_order') + 1;
        $defaultCaption = trim((string) $request->input('caption', ''));

        foreach ($request->file('images', []) as $file) {
            $path = $this->storageService->uploadImage($file, 'catalog/items');

            CatalogItemImage::query()->create([
                'catalog_item_id' => $catalogItem->id,
                'image_path' => $path,
                'caption' => $defaultCaption !== '' ? $defaultCaption : null,
                'sort_order' => $nextOrder++,
            ]);
        }

        return redirect()
            ->route('admin.catalog.items.edit', $catalogItem)
            ->with('success', 'Yeni galeri görselleri yüklendi.');
    }

    /**
     * Update a gallery image caption, sort order, or replace its file.
     */
    public function updateImage(Request $request, CatalogItem $catalogItem, CatalogItemImage $image): RedirectResponse
    {
        abort_if($image->catalog_item_id !== $catalogItem->id, 404);

        $validated = $request->validate([
            'caption' => ['nullable', 'string', 'max:220'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'replacement_image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:6144'],
        ]);

        $oldPath = $image->image_path;
        $newPath = $oldPath;

        if ($request->hasFile('replacement_image')) {
            $newPath = $this->storageService->uploadImage($request->file('replacement_image'), 'catalog/items');
        }

        $image->update([
            'caption' => $validated['caption'] ?? null,
            'sort_order' => (int) $validated['sort_order'],
            'image_path' => $newPath,
        ]);

        if ($newPath !== $oldPath) {
            $this->storageService->deleteUnreferenced($oldPath);
        }

        return redirect()
            ->route('admin.catalog.items.edit', $catalogItem)
            ->with('success', 'Galeri görseli güncellendi.');
    }

    /**
     * Delete a single gallery photo and clean up unused storage file.
     */
    public function destroyImage(CatalogItem $catalogItem, CatalogItemImage $image): RedirectResponse
    {
        abort_if($image->catalog_item_id !== $catalogItem->id, 404);

        $path = $image->image_path;
        $image->delete();

        $this->storageService->deleteUnreferenced($path);

        return redirect()
            ->route('admin.catalog.items.edit', $catalogItem)
            ->with('success', 'Galeri görseli silindi.');
    }

    /**
     * Display categories management screen.
     */
    public function categories(): View
    {
        CatalogSeeder::ensureSeeded();

        return view('admin.catalog.categories.index', [
            'categories' => CatalogCategory::query()
                ->withCount('items')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    /**
     * Create a new catalog category.
     */
    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:180'],
            'page_ref' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        CatalogCategory::query()->create([
            'name' => $validated['name'],
            'slug' => $this->uniqueCategorySlug(($validated['slug'] ?? '') !== '' ? $validated['slug'] : $validated['name']),
            'subtitle' => $validated['subtitle'] ?? null,
            'page_ref' => $validated['page_ref'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? ((int) CatalogCategory::query()->max('sort_order') + 1)),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.catalog.categories.index')
            ->with('success', 'Yeni katalog kategorisi oluşturuldu.');
    }

    /**
     * Update an existing catalog category.
     */
    public function updateCategory(Request $request, CatalogCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'subtitle' => ['nullable', 'string', 'max:180'],
            'page_ref' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'subtitle' => $validated['subtitle'] ?? null,
            'page_ref' => $validated['page_ref'] ?? null,
            'sort_order' => (int) $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.catalog.categories.index')
            ->with('success', 'Kategori güncellendi.');
    }

    /**
     * Delete a category if it contains no catalog items.
     */
    public function destroyCategory(CatalogCategory $category): RedirectResponse
    {
        if ($category->items()->exists()) {
            return redirect()
                ->route('admin.catalog.categories.index')
                ->withErrors(['category' => 'Bu kategoriye bağlı ürünler bulunduğu için silinemez. Önce ürünleri başka kategoriye taşıyın veya silin.']);
        }

        $category->delete();

        return redirect()
            ->route('admin.catalog.categories.index')
            ->with('success', 'Kategori silindi.');
    }

    /**
     * Edit catalog appearance and PDF download settings.
     */
    public function editSettings(): View
    {
        CatalogSeeder::ensureSeeded();

        return view('admin.catalog.settings.edit', [
            'settings' => CatalogSetting::current(),
        ]);
    }

    /**
     * Update catalog appearance and PDF management settings.
     */
    public function updateSettings(Request $request): RedirectResponse
    {
        $settings = CatalogSetting::current();

        $validated = $request->validate([
            'hero_eyebrow' => ['required', 'string', 'max:180'],
            'hero_title' => ['required', 'string', 'max:200'],
            'hero_description' => ['nullable', 'string', 'max:1000'],
            'hero_image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:6144'],
            'pdf' => ['nullable', 'file', 'mimes:pdf', 'max:30720'],
            'pdf_filename' => ['required', 'string', 'max:180'],
            'pdf_button_text' => ['required', 'string', 'max:120'],
            'show_pdf_download' => ['nullable', 'boolean'],
        ]);

        $oldHeroPath = $settings->hero_image_path;
        $oldPdfPath = $settings->pdf_path;

        $updateData = [
            'hero_eyebrow' => $validated['hero_eyebrow'],
            'hero_title' => $validated['hero_title'],
            'hero_description' => $validated['hero_description'] ?? '',
            'pdf_filename' => $validated['pdf_filename'],
            'pdf_button_text' => $validated['pdf_button_text'],
            'show_pdf_download' => $request->boolean('show_pdf_download'),
        ];

        if ($request->boolean('remove_hero_image')) {
            $updateData['hero_image_path'] = 'images/hero-industrial.jpg';
        }

        if ($request->hasFile('hero_image')) {
            $updateData['hero_image_path'] = $this->storageService->uploadImage(
                $request->file('hero_image'),
                'catalog/hero'
            );
        }

        if ($request->boolean('remove_pdf')) {
            $updateData['pdf_path'] = null;
            $updateData['show_pdf_download'] = false;
        }

        if ($request->hasFile('pdf')) {
            $updateData['pdf_path'] = $this->storageService->uploadPdf($request->file('pdf'));
        }

        $settings->update($updateData);

        if ($oldHeroPath !== null && $oldHeroPath !== $settings->hero_image_path) {
            $this->storageService->deleteUnreferenced($oldHeroPath);
        }

        if ($oldPdfPath !== null && $oldPdfPath !== $settings->pdf_path) {
            $this->storageService->deleteUnreferenced($oldPdfPath);
        }

        return redirect()
            ->route('admin.catalog.settings.edit')
            ->with('success', 'Katalog görünüm ve PDF ayarları kaydedildi.');
    }

    /**
     * Validate request attributes for catalog item creation or update.
     *
     * @return array<string, mixed>
     */
    private function validateItem(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'catalog_category_id' => ['required', 'exists:catalog_categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:160'],
            'subtitle' => ['nullable', 'string', 'max:220'],
            'page_ref' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:5000'],
            'specs_title' => ['nullable', 'string', 'max:200'],
            'specs_text' => ['nullable', 'string', 'max:5000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'primary_image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:6144'],
            'gallery_images' => ['nullable', 'array', 'max:15'],
            'gallery_images.*' => ['image', 'mimes:jpeg,png,webp', 'max:6144'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_published'] = $request->boolean('is_published');
        $validated['is_featured'] = $request->boolean('is_featured');

        return $validated;
    }

    /**
     * Convert textarea lines into a normalized array of specification lines.
     *
     * @return list<string>
     */
    private function parseSpecsLines(?string $specsText): array
    {
        if ($specsText === null || trim($specsText) === '') {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $specsText) ?: [];
        $cleaned = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed !== '') {
                $cleaned[] = $trimmed;
            }
        }

        return $cleaned;
    }

    /**
     * Generate a unique slug for catalog items.
     */
    private function uniqueItemSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source);
        $base = $base !== '' ? $base : 'katalog-urunu';
        $slug = $base;
        $counter = 2;

        while (
            CatalogItem::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    /**
     * Generate a unique slug for catalog categories.
     */
    private function uniqueCategorySlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source);
        $base = $base !== '' ? $base : 'kategori';
        $slug = $base;
        $counter = 2;

        while (
            CatalogCategory::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
