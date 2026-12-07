<?php

namespace App\Helpers;

use Illuminate\Support\Str;

/**
 * Resolves trusted storage paths from editor image URLs.
 *
 * Only files created by the editor upload flow are accepted. This prevents
 * path traversal and deletion of arbitrary files from client supplied URLs.
 */
final class EditorImagePath
{
    private const FILENAME_PATTERN = '/^TinyMCE[.-][A-Za-z0-9]+\.(?:jpe?g|png|gif|webp)$/i';

    /**
     * Resolve a storage path from an editor image URL.
     *
     * Editor images live directly inside the configured base directory:
     * "{base}/{file}".
     */
    public static function fromUrl(?string $url): ?string
    {
        $url = trim((string) $url);

        if ($url === '') {
            return null;
        }

        $path = ltrim((string) parse_url($url, PHP_URL_PATH), '/');

        if ($path === '') {
            return null;
        }

        if (media_driver() === 'public') {
            $storagePosition = strpos($path, 'storage/');

            if ($storagePosition !== false) {
                $path = substr($path, $storagePosition + strlen('storage/'));
            }
        }

        $base = EditorImageSettings::baseDirectory();

        if (! Str::startsWith($path, $base.'/')) {
            return null;
        }

        $relative = substr($path, strlen($base) + 1);
        $segments = explode('/', $relative);

        if (count($segments) !== 1) {
            return null;
        }

        $filename = $segments[0];

        if (! preg_match(self::FILENAME_PATTERN, $filename)) {
            return null;
        }

        return $base.'/'.$relative;
    }
}
