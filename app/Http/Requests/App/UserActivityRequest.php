<?php

namespace App\Http\Requests\App;

use App\Enums\UserActivityType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserActivityRequest extends FormRequest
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
            'type'          => ['sometimes', 'nullable', Rule::enum(UserActivityType::class)],
            'perpage'       => ['sometimes', 'integer', 'min:1', 'max:50'],
            'activity_page' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
