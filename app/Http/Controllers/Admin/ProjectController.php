<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\ImageUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageUploader,
    ) {
    }

    /**
     * List all projects and references.
     */
    public function index(): View
    {
        $projects = Project::query()->orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.projects.index', [
            'projects' => $projects,
        ]);
    }

    /**
     * Show the create project form.
     */
    public function create(): View
    {
        return view('admin.projects.form', [
            'project' => new Project(['is_active' => true, 'is_featured' => true, 'sort_order' => 0]),
        ]);
    }

    /**
     * Store a newly created project.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProject($request);
        $data['slug'] = $this->uniqueSlug(($data['slug'] ?? '') !== '' ? $data['slug'] : $data['title']);

        if ($request->hasFile('cover_image')) {
            $data['cover_image_path'] = $this->imageUploader->upload($request->file('cover_image'), 'projects', 1400, 84);
        }

        unset($data['cover_image']);
        Project::query()->create($data);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Proje / referans başarıyla eklendi.');
    }

    /**
     * Show the edit project form.
     */
    public function edit(Project $project): View
    {
        return view('admin.projects.form', [
            'project' => $project,
        ]);
    }

    /**
     * Update an existing project.
     */
    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $this->validateProject($request);
        $data['slug'] = $this->uniqueSlug(($data['slug'] ?? '') !== '' ? $data['slug'] : $data['title'], $project->id);

        if ($request->boolean('remove_cover_image')) {
            $this->imageUploader->delete($project->cover_image_path);
            $data['cover_image_path'] = null;
        }
        if ($request->hasFile('cover_image')) {
            $data['cover_image_path'] = $this->imageUploader->upload(
                $request->file('cover_image'),
                'projects',
                1400,
                84,
                $project->cover_image_path
            );
        }

        unset($data['cover_image'], $data['remove_cover_image']);
        $project->update($data);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Proje güncellendi.');
    }

    /**
     * Delete a project and its cover image.
     */
    public function destroy(Project $project): RedirectResponse
    {
        $this->imageUploader->delete($project->cover_image_path);
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Proje silindi.');
    }

    /**
     * Validate project attributes.
     *
     * @return array<string, mixed>
     */
    private function validateProject(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:180'],
            'client_name' => ['nullable', 'string', 'max:160'],
            'category' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:160'],
            'completion_year' => ['nullable', 'string', 'max:20'],
            'summary' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:10000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:6144'],
            'seo_title' => ['nullable', 'string', 'max:160'],
            'seo_description' => ['nullable', 'string', 'max:320'],
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        return $validated;
    }

    /**
     * Generate a unique slug for projects.
     */
    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'proje';
        $slug = $base;
        $counter = 2;

        while (Project::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
