<?php

namespace App\Http\Requests\App;

use App\Enums\Dashboard\PostOverviewSort;
use App\Enums\Dashboard\PostOverviewTab;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostsOverviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'sort' => ['sometimes', 'nullable', Rule::enum(PostOverviewSort::class)],
            'tab' => ['sometimes', 'nullable', Rule::enum(PostOverviewTab::class)],
            'perpage' => ['sometimes', 'integer', 'min:1', 'max:50'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
