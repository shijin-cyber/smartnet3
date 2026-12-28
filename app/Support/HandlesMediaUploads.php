<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesMediaUploads
{
    protected function storeUploadedMedia(UploadedFile $file, string $directory, ?string $previousPath = null): string
    {
        if ($previousPath && ! str_starts_with($previousPath, 'http') && Storage::disk('public')->exists($previousPath)) {
            // Keep seeded assets intact if needed, or replace cleanly
            if (! str_starts_with($previousPath, 'cms/brand/') && ! str_starts_with($previousPath, 'cms/pages/') && ! str_starts_with($previousPath, 'cms/services/') && ! str_starts_with($previousPath, 'cms/gallery/') && ! str_starts_with($previousPath, 'cms/team/')) {
                Storage::disk('public')->delete($previousPath);
            }
        }

        return $file->store($directory, 'public');
    }

    protected function handleSingleImageInput(Request $request, string $field, string $directory, ?string $currentPath): ?string
    {
        if ($request->boolean("remove_{$field}")) {
            return null;
        }

        if ($request->hasFile($field)) {
            return $this->storeUploadedMedia($request->file($field), $directory, $currentPath);
        }

        return $currentPath;
    }
}
