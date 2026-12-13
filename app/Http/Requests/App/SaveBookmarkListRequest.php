<?php

namespace App\Http\Requests\App;

use App\Models\BookmarkList;
use Illuminate\Foundation\Http\FormRequest;

class SaveBookmarkListRequest extends FormRequest
{
    private ?BookmarkList $resolvedList = null;

    public function authorize(): bool
    {
        $user = $this->user();
        $list = $this->bookmarkList();

        if ($user === null || $list === null) {
            return false;
        }

        if ($this->isMethod('delete')) {
            return $list->savers()->whereKey($user->id)->exists();
        }

        return $list->is_public && ! $list->isOwnedBy($user);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [];
    }

    public function bookmarkList(): ?BookmarkList
    {
        if ($this->resolvedList !== null) {
            return $this->resolvedList;
        }

        $uuid = $this->route('listUuid');

        if (! is_string($uuid) || $uuid === '') {
            return null;
        }

        return $this->resolvedList = BookmarkList::query()->where('uuid', $uuid)->first();
    }
}
