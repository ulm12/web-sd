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
            $this->deleteStoredImage($existingPath);

            return $request->file($inputKey)->store($directory, 'public');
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
