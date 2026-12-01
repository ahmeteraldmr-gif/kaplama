<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploadService
{
    /**
     * Store and optimize an uploaded image on the public disk.
     * Resizes oversized images using GD and saves optimized WebP (or fallback format).
     */
    public function upload(
        UploadedFile $file,
        string $directory,
        int $maxWidth = 1600,
        int $quality = 84,
        ?string $previousPath = null
    ): string {
        $directory = trim($directory, '/');
        $realPath = $file->getRealPath();
        $mime = $file->getMimeType() ?: '';

        if ($realPath !== false && extension_loaded('gd') && $this->supportsGdOptimization($mime)) {
            $storedPath = $this->optimizeAndSaveWithGd($realPath, $mime, $directory, $maxWidth, $quality);

            if ($storedPath !== null) {
                $this->delete($previousPath);

                return $storedPath;
            }
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = Str::uuid()->toString() . '.' . $extension;
        $storedPath = $file->storeAs($directory, $filename, 'public');
        $this->delete($previousPath);

        return $storedPath;
    }

    /**
     * Delete an existing stored file if present.
     */
    public function delete(?string $path): void
    {
        if ($path !== null && $path !== '' && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Determine whether GD can process the given MIME type.
     */
    private function supportsGdOptimization(string $mime): bool
    {
        return in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true);
    }

    /**
     * Load, resize if needed, and encode the image cleanly via GD.
     */
    private function optimizeAndSaveWithGd(
        string $realPath,
        string $mime,
        string $directory,
        int $maxWidth,
        int $quality
    ): ?string {
        $source = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($realPath),
            'image/png' => @imagecreatefrompng($realPath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($realPath) : false,
            default => false,
        };

        if ($source === false) {
            return null;
        }

        $origWidth = imagesx($source);
        $origHeight = imagesy($source);

        if ($origWidth <= 0 || $origHeight <= 0) {
            imagedestroy($source);

            return null;
        }

        $targetImage = $source;
        if ($origWidth > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = (int) round(($origHeight / $origWidth) * $newWidth);
            $resized = imagecreatetruecolor($newWidth, $newHeight);

            if ($resized !== false) {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
                imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);
                imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
                imagedestroy($source);
                $targetImage = $resized;
            }
        } else {
            imagealphablending($targetImage, false);
            imagesavealpha($targetImage, true);
        }

        $useWebp = function_exists('imagewebp');
        $extension = $useWebp ? 'webp' : ($mime === 'image/png' ? 'png' : 'jpg');
        $relativePath = $directory . '/' . Str::uuid()->toString() . '.' . $extension;

        ob_start();
        if ($useWebp) {
            imagewebp($targetImage, null, $quality);
        } elseif ($mime === 'image/png') {
            imagepng($targetImage, null, 7);
        } else {
            imagejpeg($targetImage, null, $quality);
        }
        $binary = ob_get_clean();
        imagedestroy($targetImage);

        if ($binary === false || $binary === '') {
            return null;
        }

        Storage::disk('public')->put($relativePath, $binary);

        return $relativePath;
    }
}
