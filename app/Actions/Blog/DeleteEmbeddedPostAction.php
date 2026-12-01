<?php

namespace App\Actions\Blog;

use App\Models\Post;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DeleteEmbeddedPostAction
{
    public function execute(Post $post)
    {
        if (empty($post->description)) {
            return;
        }

        libxml_use_internal_errors(true);

        $dom = new \DOMDocument();
        $dom->loadHTML($post->description);

        foreach ($dom->getElementsByTagName('img') as $img) {
            $path = $this->resolveStoragePath($img->getAttribute('src'));

            if ($path === '') {
                continue;
            }

            if (Storage::disk(media_driver())->exists($path)) {
                Storage::disk(media_driver())->delete($path);

                Log::info("Deleted TinyMCE image {$path}");
            } else {
                Log::warning("TinyMCE image not found {$path}");
            }
        }

        libxml_clear_errors();
    }

    private function resolveStoragePath(string $src): string
    {
        $path = ltrim((string) parse_url($src, PHP_URL_PATH), '/');

        if (media_driver() === 'public' && Str::startsWith($path, 'storage/')) {
            $path = Str::after($path, 'storage/');
        }

        return $path;
    }
}
