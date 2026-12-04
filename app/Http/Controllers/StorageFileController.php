<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class StorageFileController extends Controller
{
    /**
     * Safe fallback to serve public disk files when shared hosting disables symlinks.
     * When public/storage symlink exists, Apache serves files directly before hitting Laravel.
     */
    public function show(string $path): BinaryFileResponse|Response
    {
        $cleanPath = ltrim($path, '/');

        if ($cleanPath === '' || str_contains($cleanPath, '..') || str_contains($cleanPath, "\0")) {
            abort(404);
        }

        $baseDir = realpath(storage_path('app/public'));

        if ($baseDir === false) {
            abort(404);
        }

        $targetFile = realpath($baseDir . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $cleanPath));

        if (
            $targetFile === false
            || ! str_starts_with($targetFile, $baseDir . DIRECTORY_SEPARATOR)
            || ! is_file($targetFile)
        ) {
            abort(404);
        }

        $ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'ico', 'mp4', 'webm', 'pdf'];

        if (! in_array($ext, $allowed, true)) {
            abort(403);
        }

        return response()->file($targetFile, [
            'Cache-Control' => 'public, max-age=2592000',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
