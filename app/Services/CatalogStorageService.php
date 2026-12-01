<?php

namespace App\Services;

use App\Models\CatalogItem;
use App\Models\CatalogItemImage;
use App\Models\CatalogSetting;
use App\Models\CoatingType;
use App\Models\GalleryImage;
use App\Models\Sector;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CatalogStorageService
{
    public function __construct(
        private readonly ImageUploadService $imageUploader,
    ) {
    }

    /**
     * Resolve public browser URL for either static seed assets or Laravel Storage files.
     */
    public static function url(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        $clean = ltrim($path, '/');

        if (
            str_starts_with($clean, 'catalog-assets/')
            || str_starts_with($clean, 'images/')
            || str_starts_with($clean, 'source-assets/')
        ) {
            return asset($clean);
        }

        return asset('storage/' . $clean);
    }

    /**
     * Check whether a path is managed inside Laravel's public storage disk.
     */
    public static function isManagedDiskPath(?string $path): bool
    {
        if ($path === null || $path === '') {
            return false;
        }

        $clean = ltrim($path, '/');

        return ! str_starts_with($clean, 'catalog-assets/')
            && ! str_starts_with($clean, 'images/')
            && ! str_starts_with($clean, 'source-assets/');
    }

    /**
     * Upload and optimize a catalog item or hero image onto the public storage disk.
     */
    public function uploadImage(UploadedFile $file, string $subdirectory = 'catalog/items', ?string $previousPath = null): string
    {
        $newPath = $this->imageUploader->upload($file, $subdirectory, 1600, 86, null);

        if ($previousPath !== null && $previousPath !== $newPath) {
            $this->deleteUnreferenced($previousPath);
        }

        return $newPath;
    }

    /**
     * Upload a catalog PDF onto the public storage disk and remove unused previous PDF.
     */
    public function uploadPdf(UploadedFile $file, ?string $previousPath = null): string
    {
        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $filename = ($base !== '' ? $base : 'katalog') . '-' . Str::random(8) . '.pdf';
        $storedPath = $file->storeAs('catalog/pdfs', $filename, 'public');

        if ($previousPath !== null && $previousPath !== $storedPath) {
            $this->deleteUnreferenced($previousPath);
        }

        return $storedPath;
    }

    /**
     * Delete a managed storage file only if no other catalog record still references it.
     */
    public function deleteUnreferenced(?string $path, ?int $ignoreItemId = null, ?int $ignoreGalleryId = null, ?int $ignoreSettingId = null): void
    {
        if (! self::isManagedDiskPath($path)) {
            return;
        }

        $itemRefs = CatalogItem::query()
            ->when($ignoreItemId !== null, fn ($q) => $q->where('id', '!=', $ignoreItemId))
            ->where('primary_image_path', $path)
            ->count();

        $galleryRefs = CatalogItemImage::query()
            ->when($ignoreGalleryId !== null, fn ($q) => $q->where('id', '!=', $ignoreGalleryId))
            ->where('image_path', $path)
            ->count();

        $settingRefs = CatalogSetting::query()
            ->when($ignoreSettingId !== null, fn ($q) => $q->where('id', '!=', $ignoreSettingId))
            ->where(function ($query) use ($path): void {
                $query->where('hero_image_path', $path)
                    ->orWhere('pdf_path', $path);
            })
            ->count();

        $coatingRefs = CoatingType::query()
            ->where('card_image_path', $path)
            ->orWhere('banner_image_path', $path)
            ->count();

        $sectorRefs = Sector::query()->where('image_path', $path)->count();
        $siteGalleryRefs = GalleryImage::query()->where('image_path', $path)->count();

        if (
            $itemRefs === 0
            && $galleryRefs === 0
            && $settingRefs === 0
            && $coatingRefs === 0
            && $sectorRefs === 0
            && $siteGalleryRefs === 0
            && Storage::disk('public')->exists($path)
        ) {
            Storage::disk('public')->delete($path);
        }
    }
}
