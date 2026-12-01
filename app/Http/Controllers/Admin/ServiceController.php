<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\ImageUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageUploader,
    ) {
    }

    /**
     * List all services in the admin panel.
     */
    public function index(): View
    {
        $services = Service::query()->orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.services.index', [
            'services' => $services,
        ]);
    }

    /**
     * Show the create service form.
     */
    public function create(): View
    {
        return view('admin.services.form', [
            'service' => new Service(['is_active' => true, 'is_featured' => true, 'sort_order' => 0]),
        ]);
    }

    /**
     * Store a newly created service.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateService($request);
        $data['slug'] = $this->uniqueSlug(($data['slug'] ?? '') !== '' ? $data['slug'] : $data['title']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->imageUploader->upload($request->file('image'), 'services', 1200, 84);
        }

        unset($data['image'], $data['specs_text']);
        Service::query()->create($data);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Hizmet başarıyla eklendi.');
    }

    /**
     * Show the edit service form.
     */
    public function edit(Service $service): View
    {
        return view('admin.services.form', [
            'service' => $service,
        ]);
    }

    /**
     * Update an existing service.
     */
    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $this->validateService($request);
        $data['slug'] = $this->uniqueSlug(($data['slug'] ?? '') !== '' ? $data['slug'] : $data['title'], $service->id);

        if ($request->boolean('remove_image')) {
            $this->imageUploader->delete($service->image_path);
            $data['image_path'] = null;
        }
        if ($request->hasFile('image')) {
            $data['image_path'] = $this->imageUploader->upload(
                $request->file('image'),
                'services',
                1200,
                84,
                $service->image_path
            );
        }

        unset($data['image'], $data['remove_image'], $data['specs_text']);
        $service->update($data);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Hizmet güncellendi.');
    }

    /**
     * Delete a service and its uploaded image.
     */
    public function destroy(Service $service): RedirectResponse
    {
        $this->imageUploader->delete($service->image_path);
        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Hizmet silindi.');
    }

    /**
     * Validate request attributes and parse line-based specs.
     *
     * @return array<string, mixed>
     */
    private function validateService(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:180'],
            'category' => ['nullable', 'string', 'max:120'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:10000'],
            'specs_text' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:5120'],
            'seo_title' => ['nullable', 'string', 'max:160'],
            'seo_description' => ['nullable', 'string', 'max:320'],
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['specs'] = $this->parseSpecs($validated['specs_text'] ?? null);

        return $validated;
    }

    /**
     * Parse "Key: Value" lines into an associative array.
     *
     * @return array<string, string>|null
     */
    private function parseSpecs(?string $text): ?array
    {
        if ($text === null || trim($text) === '') {
            return null;
        }

        $specs = [];
        foreach (preg_split('/\r\n|\r|\n/', $text) as $line) {
            if (str_contains($line, ':')) {
                [$k, $v] = explode(':', $line, 2);
                $k = trim($k);
                $v = trim($v);
                if ($k !== '' && $v !== '') {
                    $specs[$k] = $v;
                }
            }
        }

        return $specs !== [] ? $specs : null;
    }

    /**
     * Generate a unique slug for services.
     */
    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'hizmet';
        $slug = $base;
        $counter = 2;

        while (Service::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
