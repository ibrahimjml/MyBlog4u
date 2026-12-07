<?php

namespace App\Actions\Blog;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Models\PostModeration;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class ResolvePostStatusAction
{
  public function handle(PostStatus $status, ?User $author = null, ?PostStatus $currentStatus = null): PostStatus
  {
    $author ??= auth()->user();

    if ($currentStatus === $status) {
      return $status;
    }

    return match ($status) {
      PostStatus::DRAFT => PostStatus::DRAFT,

      PostStatus::SCHEDULED => PostStatus::SCHEDULED,

      PostStatus::PUBLISHED => (PostModeration::rules()->enable_auto_approve
        || ($author && Gate::forUser($author)->allows('bypassModeration', Post::class)))
      ? PostStatus::PUBLISHED
      : PostStatus::PENDING,

      default => PostStatus::PENDING,
    };
  }
}
