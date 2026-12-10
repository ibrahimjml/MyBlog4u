<?php

namespace App\Http\Requests\App;

use App\Models\BookmarkList;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBookmarkListRequest extends FormRequest
{
    public function authorize(): bool
    {
        $list = $this->route('list');

        return $list instanceof BookmarkList
            && $this->user()?->can('update', $list) === true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'description' => ['sometimes', 'nullable', 'string', 'max:500'],
            'is_public' => ['sometimes', 'boolean'],
        ];
    }
}
