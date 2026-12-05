<?php

namespace App\Actions\Blog;

use App\DTOs\CreatePostDTO;
use App\Enums\PostStatus;
use App\Events\PostCreatedEvent;
use App\Helpers\DeleteFile;
use App\Jobs\SendPostModerationWhatsappJob;
use App\Models\Post;
use App\Traits\ImageUploadTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CreatePostAction
{
    use ImageUploadTrait;

    public function __construct(
        private AttachPostTagsAction $attachPostTagsAction,
        private ResolvePostStatusAction $resolveStatusAction,
    ) {
    }

    public function execute(CreatePostDTO $dto): ?Post
    {
        $imageslug = Str::slug($dto->title);
        $newimage = null;
        $post = null;

        try {
            $post = DB::transaction(function () use ($dto, $imageslug, &$newimage) {
                if ($dto->image) {
                    $newimage = $this->uploadImage($dto->image, $imageslug);
                }
                $status = $this->resolveStatusAction->handle($dto->status, auth()->user());

                $post = Post::create(array_merge($dto->toArray(), [
                    'image_path' => $newimage,
                    'status' => $status,
                    'scheduled_at' => $status === PostStatus::SCHEDULED ? $dto->scheduledAt : null,
                    'published_at' => $status === PostStatus::PUBLISHED ? now() : null,
                ]));

                if (n8n_webhook_enabled() && $status === PostStatus::PENDING) {
                    dispatch(new SendPostModerationWhatsappJob($post));
                }

                if ($dto->hashtags) {
                    $this->attachPostTagsAction->attachTag($post, $dto->hashtags);
                }
                if ($dto->categories) {
                    $post->categories()->sync($dto->categories);
                }

                return $post;
            });

            DB::afterCommit(function () use ($post) {
                if ($post->status !== PostStatus::PUBLISHED) {
                    return;
                }

                try {
                    event(new PostCreatedEvent($post));
                } catch (\Throwable $e) {
                    Log::error('PostCreatedEvent failed for post ID '.$post->id.': '.$e->getMessage());
                }
            });

            return $post;
        } catch (\Throwable $e) {
            DeleteFile::existImage('uploads/'.$newimage);
            Log::error('Error creating post: '.$e->getMessage().'. Deleted image: '.($newimage ?? 'none'));

            return null;
        }
    }
}
