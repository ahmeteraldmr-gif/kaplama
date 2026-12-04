<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatalogItem;
use App\Models\CatalogItemImage;
use App\Models\CoatingType;
use App\Models\GalleryImage;
use App\Models\HomepageSection;
use App\Models\MediaAsset;
use App\Models\OfficialDocument;
use App\Models\Sector;
use App\Models\SiteSetting;
use App\Services\ImageUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageUploader,
    ) {
    }

    public function index(Request $request): View
    {
        $filter = (string) $request->query('filter', 'all');
        $usageMap = $this->buildUsageMap();

        if ($filter === 'trash') {
            $assets = MediaAsset::onlyTrashed()->latest('deleted_at')->get();
        } else {
            $query = MediaAsset::query()->orderBy('sort_order')->latest('id');
            if ($filter === 'image' || $filter === 'video') {
                $query->where('type', $filter);
            }
            $assets = $query->get();

            if ($filter === 'unused') {
                $assets = $assets->filter(fn (MediaAsset $a): bool => empty($usageMap[$a->file_path]))->values();
            }
        }

        return view('admin.media.index', [
            'assets' => $assets,
            'usageMap' => $usageMap,
            'filter' => $filter,
            'counts' => [
                'all' => MediaAsset::query()->count(),
                'image' => MediaAsset::query()->where('type', 'image')->count(),
                'video' => MediaAsset::query()->where('type', 'video')->count(),
                'trash' => MediaAsset::onlyTrashed()->count(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $type = $request->input('type', 'image');

        $rules = [
            'title' => ['required', 'string', 'max:160'],
            'alt_text' => ['nullable', 'string', 'max:220'],
            'caption' => ['nullable', 'string', 'max:500'],
            'type' => ['required', 'in:image,video'],
            'usage_hint' => ['nullable', 'string', 'max:160'],
            'poster' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:6144'],
        ];

        if ($type === 'video') {
            $rules['file'] = ['required', 'file', 'mimes:mp4,webm', 'max:51200'];
        } else {
            $rules['file'] = ['required', 'image', 'mimes:jpeg,png,webp', 'max:8192'];
        }

        $validated = $request->validate($rules);

        $uploadedFile = $request->file('file');
        $mime = $uploadedFile->getMimeType();
        $size = (int) $uploadedFile->getSize();

        if ($type === 'video') {
            $filePath = $uploadedFile->store('media/videos', 'public');
        } else {
            $filePath = $this->imageUploader->upload($uploadedFile, 'media/images', 1600, 86);
        }

        $posterPath = null;
        if ($request->hasFile('poster')) {
            $posterPath = $this->imageUploader->upload($request->file('poster'), 'media/posters', 1200, 84);
        }

        MediaAsset::query()->create([
            'title' => $validated['title'],
            'alt_text' => $validated['alt_text'] ?? $validated['title'],
            'caption' => $validated['caption'] ?? null,
            'type' => $type,
            'file_path' => $filePath,
            'poster_path' => $posterPath,
            'mime_type' => $mime,
            'file_size' => $size,
            'usage_hint' => $validated['usage_hint'] ?? null,
        ]);

        return redirect()
            ->route('admin.media.index', ['filter' => $type])
            ->with('success', ($type === 'video' ? 'Video' : 'Fotoğraf') . ' medya kütüphanesine yüklendi.');
    }

    public function update(Request $request, MediaAsset $mediaAsset): RedirectResponse
    {
        $rules = [
            'title' => ['required', 'string', 'max:160'],
            'alt_text' => ['nullable', 'string', 'max:220'],
            'caption' => ['nullable', 'string', 'max:500'],
            'usage_hint' => ['nullable', 'string', 'max:160'],
            'poster' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:6144'],
            'file' => $mediaAsset->type === 'video'
                ? ['nullable', 'file', 'mimes:mp4,webm', 'max:51200']
                : ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:8192'],
        ];

        $validated = $request->validate($rules);

        $data = [
            'title' => $validated['title'],
            'alt_text' => $validated['alt_text'] ?? null,
            'caption' => $validated['caption'] ?? null,
            'usage_hint' => $validated['usage_hint'] ?? null,
        ];

        if ($request->hasFile('file')) {
            $oldPath = $mediaAsset->file_path;
            $file = $request->file('file');
            $data['mime_type'] = $file->getMimeType();
            $data['file_size'] = (int) $file->getSize();
            $data['file_path'] = $mediaAsset->type === 'video'
                ? $file->store('media/videos', 'public')
                : $this->imageUploader->upload($file, 'media/images', 1600, 86);

            if ($oldPath && $oldPath !== $data['file_path'] && ! str_starts_with($oldPath, 'images/') && ! str_starts_with($oldPath, 'videos/') && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        if ($request->hasFile('poster')) {
            $oldPoster = $mediaAsset->poster_path;
            $data['poster_path'] = $this->imageUploader->upload($request->file('poster'), 'media/posters', 1200, 84);

            if ($oldPoster && $oldPoster !== $data['poster_path'] && ! str_starts_with($oldPoster, 'images/') && Storage::disk('public')->exists($oldPoster)) {
                Storage::disk('public')->delete($oldPoster);
            }
        }

        $mediaAsset->update($data);

        return redirect()
            ->route('admin.media.index')
            ->with('success', '"' . $mediaAsset->title . '" medya kaydı güncellendi.');
    }

    public function destroy(MediaAsset $mediaAsset): RedirectResponse
    {
        $mediaAsset->delete();

        return redirect()
            ->route('admin.media.index')
            ->with('success', '"' . $mediaAsset->title . '" çöp kutusuna taşındı (geri alınabilir).');
    }

    public function restore(int $id): RedirectResponse
    {
        $asset = MediaAsset::onlyTrashed()->findOrFail($id);
        $asset->restore();

        return redirect()
            ->route('admin.media.index')
            ->with('success', '"' . $asset->title . '" geri yüklendi.');
    }

    public function forceDestroy(int $id): RedirectResponse
    {
        $asset = MediaAsset::onlyTrashed()->findOrFail($id);
        $usageMap = $this->buildUsageMap();

        if (! empty($usageMap[$asset->file_path])) {
            return redirect()
                ->route('admin.media.index', ['filter' => 'trash'])
                ->with('error', '"' . $asset->title . '" hâlâ aktif sayfalarda kullanıldığı için kalıcı olarak silinemedi: ' . implode(', ', $usageMap[$asset->file_path]));
        }

        foreach ([$asset->file_path, $asset->poster_path] as $path) {
            if ($path && ! str_starts_with($path, 'images/') && ! str_starts_with($path, 'videos/') && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $title = $asset->title;
        $asset->forceDelete();

        return redirect()
            ->route('admin.media.index', ['filter' => 'trash'])
            ->with('success', '"' . $title . '" kalıcı olarak silindi.');
    }

    /**
     * Map file_path => list of human-readable places where that asset is currently referenced.
     *
     * @return array<string, list<string>>
     */
    private function buildUsageMap(): array
    {
        $map = [];
        $add = function (?string $path, string $place) use (&$map): void {
            if (empty($path)) {
                return;
            }
            $map[$path] ??= [];
            if (! in_array($place, $map[$path], true)) {
                $map[$path][] = $place;
            }
        };

        foreach (HomepageSection::query()->get() as $sec) {
            $add($sec->image_path, 'Ana Sayfa: ' . $sec->label);
            $add($sec->video_path, 'Ana Sayfa Video: ' . $sec->label);
            $add($sec->poster_path, 'Ana Sayfa Poster: ' . $sec->label);
        }

        foreach (CoatingType::query()->get() as $c) {
            $add($c->card_image_path, 'Kaplama: ' . $c->short_name);
            $add($c->banner_image_path, 'Kaplama: ' . $c->short_name);
        }

        foreach (Sector::query()->get() as $s) {
            $add($s->image_path, 'Sektör: ' . $s->name);
        }

        foreach (GalleryImage::query()->get() as $g) {
            $add($g->image_path, 'Galeri (' . strtoupper($g->category) . ')');
        }

        foreach (OfficialDocument::query()->get() as $d) {
            foreach (($d->pages ?? []) as $p) {
                $add($p['src'] ?? null, 'Belge: ' . $d->title);
            }
        }

        foreach (CatalogItem::query()->get() as $ci) {
            $add($ci->primary_image_path, 'Katalog: ' . $ci->title);
        }
        foreach (CatalogItemImage::query()->with('item')->get() as $cii) {
            $add($cii->image_path, 'Katalog: ' . ($cii->item?->title ?? 'Öğe'));
        }

        $settings = SiteSetting::query()->first();
        if ($settings) {
            $add($settings->logo_path, 'Site Logosu');
            $add($settings->favicon_path, 'Favicon');
            $add($settings->hero_image_path, 'Hero Görseli');
        }

        return $map;
    }
}
