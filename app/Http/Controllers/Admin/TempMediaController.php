<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Serve draft uploads from the temp disk so the block builder can preview
 * them before the post is saved and RelocateTempUploadsAction moves them to
 * the public disk. Admin-panel access only; temp files are deleted daily.
 */
final class TempMediaController
{
    /**
     * Stream a temp upload inline, with range support for video seeking.
     */
    public function __invoke(Request $request, string $path): BinaryFileResponse
    {
        $path = ltrim($path, '/');

        if ($path === '' || str_contains($path, '..') || ! str_starts_with($path, 'uploads/')) {
            abort(404);
        }

        $disk = Storage::disk('temp');

        if (! $disk->exists($path)) {
            abort(404);
        }

        return response()->file($disk->path($path), [
            'Content-Type' => $disk->mimeType($path) ?: 'application/octet-stream',
            'Content-Disposition' => 'inline',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }
}
