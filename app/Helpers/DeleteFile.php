<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

class DeleteFile
{
    public static function cleanImage(string $path, string $default)
    {
        $filename = basename($path);
        if ($filename !== $default && Storage::disk(media_driver())->exists($path)) {
            Storage::disk(media_driver())->delete($path);
        }
    }

    public static function existImage(string $path): void
    {
        $filename = basename($path);

        if ($filename && Storage::disk(media_driver())->exists($path)) {
            Storage::disk(media_driver())->delete($path);
        }
    }

    /**
     * Delete a managed editor image from a trusted editor URL.
     */
    public static function deleteEditorImage(?string $src): bool
    {
        $path = EditorImagePath::fromUrl($src);

        if ($path === null) {
            return false;
        }

        $disk = Storage::disk(media_driver());

        if (! $disk->exists($path)) {
            return false;
        }

        return $disk->delete($path);
    }
}
