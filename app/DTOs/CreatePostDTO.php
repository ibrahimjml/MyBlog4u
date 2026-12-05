<?php

namespace App\DTOs;

use App\Enums\PostStatus;
use App\Http\Requests\App\CreatePostRequest as AppCreateRequest;
use App\Support\UserTimezone;
use Carbon\CarbonInterface;
use Illuminate\Http\UploadedFile;

class CreatePostDTO
{
    public function __construct(
       public readonly string $title,
       public readonly string $shortExcerpt,
       public readonly string $description,
       public readonly ?UploadedFile $image,
       public readonly ?bool $allowComments,
       public readonly int $userId,
       public readonly ?string $hashtags, 
       public readonly array $categories,
       public readonly PostStatus $status,
       public readonly ?bool $isFeatured = false,
       public readonly ?CarbonInterface $scheduledAt = null,
    ){}

    public static function fromAppRequest(AppCreateRequest $request): CreatePostDTO
    {
        $title = htmlspecialchars(strip_tags($request->validated('title')));
        $shortExcerpt = htmlspecialchars(strip_tags($request->validated('short_excerpt')));
        $allowComments = $request->boolean('enabled');
        $featured = $request->boolean('featured');
        $status = PostStatus::from($request->validated('status'));
        $scheduledAt = $request->filled('scheduled_at')
            ? app(UserTimezone::class)->toApp($request->validated('scheduled_at'))
            : null;
       
        return new self(
           title: $title,
           shortExcerpt: $shortExcerpt,
           description: $request->validated('description'),
           status: $status,
           image: $request->file('image'),
           allowComments: $allowComments,
           userId: auth()->id(),
           hashtags: $request->filled('hashtag') ? $request->validated('hashtag') : null,
           categories: $request->validated('categories') ?? [],
           isFeatured: $featured,
           scheduledAt: $scheduledAt,
       );
    }
    public function toArray()
    {
      return [
        'title'          => $this->title,
        'short_excerpt'  => $this->shortExcerpt,
        'description'    => $this->description,
        'allow_comments' => $this->allowComments,
        'user_id'        => $this->userId,
        'is_featured'    => $this->isFeatured,
        'status'          => $this->status,
        'scheduled_at'   => $this->scheduledAt,
      ];
    }
}
