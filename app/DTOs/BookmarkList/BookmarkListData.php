<?php

namespace App\DTOs\BookmarkList;

use App\Http\Requests\App\CreateBookmarkListRequest;
use App\Http\Requests\App\UpdateBookmarkListRequest;
use App\Models\BookmarkList;

class BookmarkListData
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $description,
        public readonly bool $isPublic,
    ) {}

    public static function fromCreateRequest(CreateBookmarkListRequest $request): self
    {
        $validated = $request->validated();

        return new self(
            name: trim((string) $validated['name']),
            description: self::normalizeDescription($validated['description'] ?? null),
            isPublic: (bool) ($validated['is_public'] ?? false),
        );
    }

    public static function fromUpdateRequest(UpdateBookmarkListRequest $request, BookmarkList $list): self
    {
        $validated = $request->validated();

        return new self(
            name: array_key_exists('name', $validated) && filled($validated['name'])
                ? trim((string) $validated['name'])
                : $list->name,
            description: array_key_exists('description', $validated)
                ? self::normalizeDescription($validated['description'])
                : $list->description,
            isPublic: array_key_exists('is_public', $validated)
                ? (bool) $validated['is_public']
                : (bool) $list->is_public,
        );
    }

    private static function normalizeDescription(?string $description): ?string
    {
        return filled($description) ? trim($description) : null;
    }
}
