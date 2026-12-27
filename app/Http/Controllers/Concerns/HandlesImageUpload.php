<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait HandlesImageUpload
{
    protected function replaceImage(
        Request $request,
        string $inputKey,
        string $directory,
        ?string $existingPath = null,
        bool $removeFlag = false,
    ): ?string {
        if ($request->hasFile($inputKey)) {
            $newPath = $request->file($inputKey)->store($directory, 'public');

            if (! is_string($newPath) || $newPath === '') {
                throw new \RuntimeException("Gagal menyimpan gambar pada field {$inputKey}.");
            }

            $this->deleteStoredImage($existingPath);

            return $newPath;
        }

        if ($removeFlag) {
            $this->deleteStoredImage($existingPath);

            return null;
        }

        return $existingPath;
    }

    protected function deleteStoredImage(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
