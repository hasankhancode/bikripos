<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageUploadService
{
    public function replace(
        ?UploadedFile $file,
        int $tenantId,
        string $folder,
        ?string $oldPath = null,
    ): ?string {
        if (! $file) {
            return $oldPath;
        }

        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        $stored = $file->store("tenants/{$tenantId}/{$folder}", 'public');

        return is_string($stored) ? $stored : $oldPath;
    }

    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
