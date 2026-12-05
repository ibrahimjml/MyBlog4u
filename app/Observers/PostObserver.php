<?php

namespace App\Observers;

use App\Actions\Blog\DeleteNotificationIfPostUnpublished;
use App\Events\ActiveSessionActivityEvent;
use App\Models\Post;
use App\Services\ClearCacheService;
use App\Traits\SluggableTrait;
use Illuminate\Support\Str;

class PostObserver
{
    use SluggableTrait;

    public function creating(Post $post)
    {
        $slug = Str::slug($post->title);
        $post->slug = $this->create($slug);
    }

    public function created(Post $post)
    {
        app(ClearCacheService::class)->clearPostCaches($post);

        ActiveSessionActivityEvent::dispatchForCurrentUser();
    }

    public function updating(Post $post)
    {
        if ($post->isDirty('title')) {
            $slug = Str::slug($post->title);
            $post->slug = $this->create($slug);
        }
    }

    public function updated(Post $post)
    {
        app(DeleteNotificationIfPostUnpublished::class)->handle($post);

        app(ClearCacheService::class)->clearPostCaches($post);

        ActiveSessionActivityEvent::dispatchForCurrentUser();
    }

    public function deleted(Post $post)
    {
        app(ClearCacheService::class)->clearPostCaches($post);

        ActiveSessionActivityEvent::dispatchForCurrentUser();
    }
}
