<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sector;
use App\Services\CatalogStorageService;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SectorController extends Controller
{
    public function __construct(
        private readonly CatalogStorageService $storageService,
    ) {
    }

    /**
     * List all managed industrial sectors.
     */
    public function index(): View
    {
        SiteContentSeeder::ensureSeeded();

        return view('admin.sectors.index', [
            'sectors' => Sector::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    /**
     * Show create sector form.
     */
    public function create(): View
    {
        SiteContentSeeder::ensureSeeded();
        $nextOrder = (int) Sector::query()->max('sort_order') + 1;

        return view('admin.sectors.form', [
            'sector' => new Sector([
                'number' => sprintf('%02d', $nextOrder),
                'sort_order' => $nextOrder,
                'is_active' => true,
            ]),
        ]);
    }

    /**
     * Store a new sector record.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateSector($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storageService->uploadImage($request->file('image'), 'sectors');
        }

        unset($data['image'], $data['remove_image']);
        Sector::query()->create($data);

        return redirect()
            ->route('admin.sectors.index')
            ->with('success', 'Yeni sektör eklendi.');
    }

    /**
     * Show edit sector form.
     */
    public function edit(Sector $sector): View
    {
        return view('admin.sectors.form', [
            'sector' => $sector,
        ]);
    }

    /**
     * Update an existing sector record.
     */
    public function update(Request $request, Sector $sector): RedirectResponse
    {
        $data = $this->validateSector($request);
        $oldImage = $sector->image_path;

        if ($request->boolean('remove_image')) {
            $data['image_path'] = null;
        }
        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storageService->uploadImage($request->file('image'), 'sectors');
        }

        unset($data['image'], $data['remove_image']);
        $sector->update($data);

        if ($oldImage !== null && $oldImage !== $sector->image_path) {
            $this->storageService->deleteUnreferenced($oldImage);
        }

        return redirect()
            ->route('admin.sectors.edit', $sector)
            ->with('success', 'Sektör güncellendi.');
    }

    /**
     * Delete a sector record and unused storage image.
     */
    public function destroy(Sector $sector): RedirectResponse
    {
        $oldImage = $sector->image_path;
        $sector->delete();

        $this->storageService->deleteUnreferenced($oldImage);

        return redirect()
            ->route('admin.sectors.index')
            ->with('success', 'Sektör silindi.');
    }

    /**
     * Validate sector form fields.
     *
     * @return array<string, mixed>
     */
    private function validateSector(Request $request): array
    {
        $validated = $request->validate([
            'number' => ['required', 'string', 'max:20'],
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:140'],
            'description' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:6144'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
