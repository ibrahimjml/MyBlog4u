<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookmarkListResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'is_public' => (bool) $this->is_public,
            'is_default' => $this->isDefault(),
            'posts_count' => (int) ($this->posts_count ?? 0),
            'savers_count' => (int) ($this->savers_count ?? 0),
            'contains_post' => (bool) ($this->contains_post ?? false),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
