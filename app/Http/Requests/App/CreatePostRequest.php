<?php

namespace App\Http\Requests\App;

use App\Enums\PostStatus;
use App\Rules\FutureScheduleDate;
use App\Rules\MaxImageUpload;
use App\Rules\NoEmbeddedEditorImages;
use App\Rules\ValidHashtag;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreatePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

        'title' => 'required|string|regex:/^[A-Za-z0-9\s]+$/|max:70|min:6',
        'short_excerpt' => 'required|string|max:200|min:10',
        'description' => ['required', 'string', new NoEmbeddedEditorImages],
        'categories' => 'nullable|array|min:1|max:4', 
        'categories.*' => 'integer|exists:categories,id',
        'hashtag' => ['nullable', 'string',new ValidHashtag(5)],
        'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', new MaxImageUpload()],
        'status' => ['required', Rule::in(array_keys(PostStatus::forUserCreation()))],
        'timezone' => ['nullable', 'string', 'timezone'],
        'scheduled_at' => [
            'nullable',
            'date',
            new FutureScheduleDate(),
            'required_if:status,'.PostStatus::SCHEDULED->value,
        ],
        'enabled' => 'nullable|boolean',
        'featured' => 'nullable|boolean',
        ];
    }

    public function messages()
    {
        return [
            'title.regex' => 'The title may only contain letters, numbers, and spaces.',
            'categories.max' => 'Categories are greater than 4'
        ];
    }
}
