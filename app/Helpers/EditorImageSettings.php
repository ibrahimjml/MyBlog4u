<?php

namespace App\Helpers;

use App\Models\Setting;
use Throwable;

/**
 * Resolves the runtime configuration for rich text editor images.
 *
 * Values are managed from the admin image optimization page and persisted in
 * the settings table. Config values are only used as fallbacks so existing
 * installations keep working before an administrator saves the new fields.
 */
final class EditorImageSettings
{
    public const DIRECTORY_KEY = 'editor_image_directory';

    public const MAX_WIDTH_KEY = 'editor_image_max_width';

    public const MAX_HEIGHT_KEY = 'editor_image_max_height';

    public const SOURCE_MAX_WIDTH_KEY = 'editor_image_source_max_width';

    public const SOURCE_MAX_HEIGHT_KEY = 'editor_image_source_max_height';

    public const DEFAULT_DIRECTORY = 'images';

    /**
     * Build the storage directory for editor images.
     *
     * All editor images are stored directly inside the configured base
     * directory: "{base}/{file}". The directory is managed from the admin
     * image optimization page.
     */
    public static function directory(): string
    {
        return self::baseDirectory();
    }

    /**
     * Resolve the base directory that holds editor images.
     */
    public static function baseDirectory(): string
    {
        $directory = trim(
            (string) self::value(
                self::DIRECTORY_KEY,
                config('posts.editor_images.directory', self::DEFAULT_DIRECTORY)
            ),
            '/'
        );

        return self::sanitizeDirectory($directory);
    }

    /**
     * Maximum width an inline editor image may be inserted at.
     */
    public static function maxWidth(): int
    {
        return max(1, (int) self::value(
            self::MAX_WIDTH_KEY,
            config('posts.editor_images.max_width', 1920)
        ));
    }

    /**
     * Maximum height an inline editor image may be inserted at.
     */
    public static function maxHeight(): int
    {
        return max(1, (int) self::value(
            self::MAX_HEIGHT_KEY,
            config('posts.editor_images.max_height', 1920)
        ));
    }

    /**
     * Maximum source width accepted before scaling the upload down.
     */
    public static function sourceMaxWidth(): int
    {
        return max(0, (int) self::value(
            self::SOURCE_MAX_WIDTH_KEY,
            config('posts.editor_images.source_max_width', 6000)
        ));
    }

    /**
     * Maximum source height accepted before scaling the upload down.
     */
    public static function sourceMaxHeight(): int
    {
        return max(0, (int) self::value(
            self::SOURCE_MAX_HEIGHT_KEY,
            config('posts.editor_images.source_max_height', 6000)
        ));
    }

    /**
     * Read a setting, falling back when the database is unavailable or empty.
     */
    private static function value(string $key, mixed $default): mixed
    {
        try {
            $value = Setting::get($key);
        } catch (Throwable) {
            return $default;
        }

        return ($value === null || $value === '') ? $default : $value;
    }

    /**
     * Ensure the configured directory cannot escape the media disk root.
     */
    private static function sanitizeDirectory(string $directory): string
    {
        $segments = array_filter(
            explode('/', $directory),
            static fn (string $segment): bool => $segment !== '' && $segment !== '.' && $segment !== '..'
        );

        if ($segments === []) {
            return self::DEFAULT_DIRECTORY;
        }

        foreach ($segments as $segment) {
            if (! preg_match('/^[A-Za-z0-9._-]+$/', $segment)) {
                return self::DEFAULT_DIRECTORY;
            }
        }

        return implode('/', $segments);
    }
}
