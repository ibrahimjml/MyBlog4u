<?php

namespace App\Actions\Blog;

use App\DTOs\UpdatePostDTO;
use App\Enums\PostStatus;
use App\Helpers\DeleteFile;
use App\Models\Post;
use App\Traits\ImageUploadTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class UpdatePostAction
{
    use ImageUploadTrait;

    public function __construct(
        private SyncPostTagsAction $syncPostTagsAction,
        private ResolvePostStatusAction $resolveStatusAction,
    ) {
    }

    public function execute(Post $post, UpdatePostDTO $dto): ?Post
    {
        $newImage = null;
        $oldImage = $post->getOriginal('image_path');

        try {
            DB::transaction(function () use ($post, $dto, &$newImage, &$oldImage) {
                $status = $this->resolveStatusAction->handle($dto->status);
                $data = array_merge($dto->toArray(), ['status' => $status]);

                if ($dto->removeImage) {
                    DeleteFile::existImage('uploads/'.$oldImage);
                    $data['image_path'] = $newImage;
                } elseif ($dto->image) {
                    $imageSlug = Str::slug($dto->title);

                    $newImage = $this->uploadImage($dto->image, $imageSlug);

                    $data['image_path'] = $newImage;
                }

                if ($dto->status === PostStatus::PUBLISHED && ! $post->published_at) {
                    $data['published_at'] = now();
                }

                if ($dto->status !== PostStatus::PUBLISHED) {
                    $data['published_at'] = null;
                }

                $post->update($data);

                $this->syncPostTagsAction->syncTag($post, $dto->hashtags);

                $post->categories()->sync($dto->categories);
            });

            if ($newImage && $oldImage) {
                DeleteFile::existImage('uploads/'.$oldImage);
            }

            return $post->fresh();
        } catch (\Throwable $e) {
            if ($newImage) {
                DeleteFile::existImage('uploads/'.$newImage);
            }
            Log::error('Error updating post ID '.$post->id.': '.$e->getMessage());

            return null;
        }
    }
}
