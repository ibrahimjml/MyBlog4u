<?php

namespace App\Actions\Blog;

use App\Helpers\EditorImagePath;
use App\Models\Post;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DeleteEmbeddedPostAction
{
    public function execute(Post $post)
    {
        if (empty($post->description)) {
            return;
        }

        libxml_use_internal_errors(true);

        $dom = new \DOMDocument;
        $dom->loadHTML($post->description);

        foreach ($dom->getElementsByTagName('img') as $img) {
            $path = EditorImagePath::fromUrl($img->getAttribute('src'));

            if ($path === null) {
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
}
