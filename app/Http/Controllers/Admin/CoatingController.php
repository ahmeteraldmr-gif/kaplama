<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoatingType;
use App\Services\CatalogStorageService;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CoatingController extends Controller
{
    public function __construct(
        private readonly CatalogStorageService $storageService,
    ) {
    }

    /**
     * List all managed coating types.
     */
    public function index(): View
    {
        SiteContentSeeder::ensureSeeded();

        return view('admin.coatings.index', [
            'coatings' => CoatingType::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    /**
     * Show create coating form.
     */
    public function create(): View
    {
        SiteContentSeeder::ensureSeeded();
        $nextOrder = (int) CoatingType::query()->max('sort_order') + 1;

        return view('admin.coatings.form', [
            'coating' => new CoatingType([
                'number' => sprintf('%02d', $nextOrder),
                'sort_order' => $nextOrder,
                'is_active' => true,
            ]),
        ]);
    }

    /**
     * Store a newly created coating type.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCoating($request);
        $data['slug'] = $this->uniqueSlug(($data['slug'] ?? '') !== '' ? $data['slug'] : $data['name']);
        $data['anchor'] = ($data['anchor'] ?? '') !== '' ? Str::slug($data['anchor']) : Str::slug($data['short_name']);
        $data['paragraphs'] = $this->parseLines($request->input('paragraphs_text'));
        $data['specs'] = $this->parseSpecs($request->input('specs_text'));

        if ($request->hasFile('card_image')) {
            $data['card_image_path'] = $this->storageService->uploadImage($request->file('card_image'), 'coatings/cards');
        }
        if ($request->hasFile('banner_image')) {
            $data['banner_image_path'] = $this->storageService->uploadImage($request->file('banner_image'), 'coatings/banners');
        }

        unset($data['card_image'], $data['banner_image'], $data['paragraphs_text'], $data['specs_text'], $data['remove_card_image'], $data['remove_banner_image']);

        CoatingType::query()->create($data);

        return redirect()
            ->route('admin.coatings.index')
            ->with('success', 'Yeni kaplama çeşidi eklendi.');
    }

    /**
     * Show edit coating form.
     */
    public function edit(CoatingType $coating): View
    {
        return view('admin.coatings.form', [
            'coating' => $coating,
        ]);
    }

    /**
     * Update an existing coating type.
     */
    public function update(Request $request, CoatingType $coating): RedirectResponse
    {
        $data = $this->validateCoating($request);
        $data['slug'] = $this->uniqueSlug(($data['slug'] ?? '') !== '' ? $data['slug'] : $data['name'], $coating->id);
        $data['anchor'] = ($data['anchor'] ?? '') !== '' ? Str::slug($data['anchor']) : Str::slug($data['short_name']);
        $data['paragraphs'] = $this->parseLines($request->input('paragraphs_text'));
        $data['specs'] = $this->parseSpecs($request->input('specs_text'));

        $oldCard = $coating->card_image_path;
        $oldBanner = $coating->banner_image_path;

        if ($request->boolean('remove_card_image')) {
            $data['card_image_path'] = null;
        }
        if ($request->hasFile('card_image')) {
            $data['card_image_path'] = $this->storageService->uploadImage($request->file('card_image'), 'coatings/cards');
        }

        if ($request->boolean('remove_banner_image')) {
            $data['banner_image_path'] = null;
        }
        if ($request->hasFile('banner_image')) {
            $data['banner_image_path'] = $this->storageService->uploadImage($request->file('banner_image'), 'coatings/banners');
        }

        unset($data['card_image'], $data['banner_image'], $data['paragraphs_text'], $data['specs_text'], $data['remove_card_image'], $data['remove_banner_image']);

        $coating->update($data);

        if ($oldCard !== null && $oldCard !== $coating->card_image_path) {
            $this->storageService->deleteUnreferenced($oldCard);
        }
        if ($oldBanner !== null && $oldBanner !== $coating->banner_image_path) {
            $this->storageService->deleteUnreferenced($oldBanner);
        }

        return redirect()
            ->route('admin.coatings.edit', $coating)
            ->with('success', 'Kaplama çeşidi güncellendi.');
    }

    /**
     * Delete a coating type and remove unreferenced images.
     */
    public function destroy(CoatingType $coating): RedirectResponse
    {
        $oldCard = $coating->card_image_path;
        $oldBanner = $coating->banner_image_path;

        $coating->delete();

        $this->storageService->deleteUnreferenced($oldCard);
        $this->storageService->deleteUnreferenced($oldBanner);

        return redirect()
            ->route('admin.coatings.index')
            ->with('success', 'Kaplama çeşidi silindi.');
    }

    /**
     * Validate request attributes for coating type forms.
     *
     * @return array<string, mixed>
     */
    private function validateCoating(Request $request): array
    {
        $validated = $request->validate([
            'number' => ['required', 'string', 'max:20'],
            'list_title' => ['required', 'string', 'max:160'],
            'short_name' => ['required', 'string', 'max:80'],
            'name' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:160'],
            'anchor' => ['nullable', 'string', 'max:80'],
            'home_summary' => ['nullable', 'string', 'max:2000'],
            'paragraphs_text' => ['nullable', 'string', 'max:12000'],
            'specs_text' => ['nullable', 'string', 'max:4000'],
            'temperature_resistance' => ['nullable', 'string', 'max:1000'],
            'chemical_resistance' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'card_image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:6144'],
            'banner_image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:6144'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }

    /**
     * Split textarea into trimmed non-empty paragraphs.
     *
     * @return list<string>
     */
    private function parseLines(?string $text): array
    {
        if ($text === null || trim($text) === '') {
            return [];
        }

        $rows = preg_split('/\r\n|\r|\n/', $text) ?: [];
        $result = [];
        foreach ($rows as $row) {
            $trimmed = trim($row);
            if ($trimmed !== '') {
                $result[] = $trimmed;
            }
        }

        return $result;
    }

    /**
     * Parse key:value spec lines into associative array.
     *
     * @return array<string, string>
     */
    private function parseSpecs(?string $text): array
    {
        if ($text === null || trim($text) === '') {
            return [];
        }

        $rows = preg_split('/\r\n|\r|\n/', $text) ?: [];
        $specs = [];
        foreach ($rows as $row) {
            if (! str_contains($row, ':')) {
                continue;
            }
            [$k, $v] = array_pad(explode(':', $row, 2), 2, '');
            $key = trim($k);
            $val = trim($v);
            if ($key !== '' && $val !== '') {
                $specs[$key] = $val;
            }
        }

        return $specs;
    }

    /**
     * Generate a unique slug for coating type.
     */
    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source);
        $base = $base !== '' ? $base : 'kaplama';
        $slug = $base;
        $counter = 2;

        while (
            CoatingType::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
