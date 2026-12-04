<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfficialDocument;
use App\Services\ImageUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DocumentController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageUploader,
    ) {
    }

    public function index(): View
    {
        return view('admin.documents.index', [
            'documents' => OfficialDocument::query()->orderBy('sort_order')->orderBy('id')->get(),
            'trashed' => OfficialDocument::onlyTrashed()->latest('deleted_at')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.documents.form', [
            'document' => new OfficialDocument(['is_active' => true, 'sort_order' => 10]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateDocument($request);
        $data['slug'] = filled($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['title']);
        $data['pages'] = $this->handleUploadedPages($request, []);
        $data['pdf_path'] = $request->hasFile('pdf_file')
            ? $request->file('pdf_file')->store('documents', 'public')
            : null;

        OfficialDocument::query()->create($data);

        return redirect()
            ->route('admin.documents.index')
            ->with('success', 'Yeni belge kaydı oluşturuldu.');
    }

    public function edit(OfficialDocument $document): View
    {
        return view('admin.documents.form', [
            'document' => $document,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, OfficialDocument $document): RedirectResponse
    {
        $data = $this->validateDocument($request, $document->id);
        $data['slug'] = filled($data['slug']) ? Str::slug($data['slug']) : $document->slug;

        $existingPages = $document->pages ?? [];
        if ($request->boolean('replace_pages') && $request->hasFile('page_images')) {
            $existingPages = [];
        }
        $data['pages'] = $this->handleUploadedPages($request, $existingPages);

        if ($request->hasFile('pdf_file')) {
            $data['pdf_path'] = $request->file('pdf_file')->store('documents', 'public');
        }

        $document->update($data);

        return redirect()
            ->route('admin.documents.index')
            ->with('success', '"' . $document->title . '" belgesi güncellendi.');
    }

    public function destroy(OfficialDocument $document): RedirectResponse
    {
        $document->delete();

        return redirect()
            ->route('admin.documents.index')
            ->with('success', '"' . $document->title . '" çöp kutusuna taşındı (geri alınabilir).');
    }

    public function restore(int $id): RedirectResponse
    {
        $doc = OfficialDocument::onlyTrashed()->findOrFail($id);
        $doc->restore();

        return redirect()
            ->route('admin.documents.index')
            ->with('success', '"' . $doc->title . '" geri yüklendi.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateDocument(Request $request, ?int $ignoreId = null): array
    {
        $uniqueSlug = 'unique:official_documents,slug' . ($ignoreId ? ',' . $ignoreId : '');

        $validated = $request->validate([
            'slug' => ['nullable', 'string', 'max:120', $uniqueSlug],
            'eyebrow' => ['nullable', 'string', 'max:140'],
            'title' => ['required', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'facts_text' => ['nullable', 'string', 'max:4000'],
            'results_text' => ['nullable', 'string', 'max:4000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
            'pdf_file' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'page_images' => ['nullable', 'array', 'max:10'],
            'page_images.*' => ['image', 'mimes:jpeg,png,webp', 'max:8192'],
        ]);

        return [
            'slug' => $validated['slug'] ?? null,
            'eyebrow' => $validated['eyebrow'] ?? null,
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'facts' => $this->parseFacts($validated['facts_text'] ?? ''),
            'results' => $this->parseResults($validated['results_text'] ?? ''),
            'sort_order' => (int) $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ];
    }

    /**
     * @param  list<array<string, string>>  $existing
     * @return list<array<string, string>>
     */
    private function handleUploadedPages(Request $request, array $existing): array
    {
        if (! $request->hasFile('page_images')) {
            return $existing;
        }

        $pages = $existing;
        foreach ($request->file('page_images') as $file) {
            $path = $this->imageUploader->upload($file, 'documents/pages', 1600, 88);
            $num = count($pages) + 1;
            $pages[] = [
                'src' => $path,
                'label' => 'Sayfa ' . $num,
                'caption' => 'Sayfa ' . $num,
            ];
        }

        return $pages;
    }

    /**
     * Parse lines "Etiket: Değer" into structured facts array.
     *
     * @return list<array{label: string, value: string}>
     */
    private function parseFacts(string $text): array
    {
        $rows = [];
        foreach (preg_split('/\r\n|\r|\n/', trim($text)) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || ! str_contains($line, ':')) {
                continue;
            }
            [$label, $value] = array_map('trim', explode(':', $line, 2));
            if ($label !== '' && $value !== '') {
                $rows[] = ['label' => $label, 'value' => $value];
            }
        }

        return $rows;
    }

    /**
     * Parse lines "Analiz | Sonuç | Durum" into structured results array.
     *
     * @return list<array{test: string, result: string, status: string}>
     */
    private function parseResults(string $text): array
    {
        $rows = [];
        foreach (preg_split('/\r\n|\r|\n/', trim($text)) ?: [] as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line));
            if (count($parts) >= 2) {
                $rows[] = [
                    'test' => $parts[0],
                    'result' => $parts[1],
                    'status' => $parts[2] ?? 'Uygun',
                ];
            }
        }

        return $rows;
    }
}
