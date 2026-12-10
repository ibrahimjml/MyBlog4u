<?php

namespace App\Http\Requests\App;

use Illuminate\Foundation\Http\FormRequest;

class SaveBookmarkPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'post' => ['required', 'string', 'exists:posts,slug'],
        ];
    }
}
