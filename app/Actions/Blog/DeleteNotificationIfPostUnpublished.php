<?php

namespace App\Actions\Blog;

use App\Actions\DeletePostNotificationsAction;
use App\Enums\PostStatus;
use App\Models\Post;

class DeleteNotificationIfPostUnpublished
{
    public function __construct(
        private DeletePostNotificationsAction $event
    ){}

    public function handle(Post $post)
    {
        $wasPublished = $post->getOriginal('status') === PostStatus::PUBLISHED;

        if ($wasPublished && $post->status !== PostStatus::PUBLISHED) {
            $this->event->execute($post);
        }
    }
}
