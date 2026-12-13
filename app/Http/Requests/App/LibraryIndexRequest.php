<?php

namespace App\Http\Requests\App;

use App\Enums\BookmarkList\LibraryTab;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LibraryIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tab' => ['nullable', Rule::enum(LibraryTab::class)],
        ];
    }

    public function resolvedTab(): LibraryTab
    {
        return LibraryTab::tryFrom((string) $this->input('tab')) ?? LibraryTab::default();
    }
}
