<?php

namespace App\Actions\BookmarkList;

use App\DTOs\BookmarkList\BookmarkListData;
use App\Models\BookmarkList;
use App\Models\User;
use Illuminate\Support\Str;

class CreateBookmarkListAction
{
    public function execute(User $user, BookmarkListData $data): BookmarkList
    {
        return $user->bookmarkLists()->create([
            'name' => $data->name,
            'slug' => $this->uniqueSlug($user, Str::slug($data->name)),
            'description' => $data->description,
            'is_public' => $data->isPublic,
        ]);
    }

    private function uniqueSlug(User $user, string $base): string
    {
        $base = $base !== '' ? $base : 'list';
        $slug = $base;
        $suffix = 1;

        while (BookmarkList::slugExists($user, $slug)) {
            $slug = $base.'-'.(++$suffix);
        }

        return $slug;
    }
}
