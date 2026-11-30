<?php

namespace App\Http\Requests\App;

use Illuminate\Foundation\Http\FormRequest;

class FollowingListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'search'  => ['sometimes', 'nullable', 'string', 'max:100'],
            'perpage' => ['sometimes', 'integer', 'min:1', 'max:50'],
            'page'    => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
