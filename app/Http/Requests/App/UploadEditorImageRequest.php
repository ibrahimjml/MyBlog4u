<?php

namespace App\Http\Requests\App;

use App\Helpers\EditorImageSettings;
use App\Rules\MaxImageDimensions;
use App\Rules\MaxImageUpload;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UploadEditorImageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $maxWidth = EditorImageSettings::maxWidth();
        $maxHeight = EditorImageSettings::maxHeight();

        return [
            'tiny-image' => [
                'required',
                'image',
                'mimes:jpeg,jpg,png,gif,webp',
                new MaxImageUpload,
                new MaxImageDimensions,
            ],
            'width' => ['required', 'integer', 'min:1', "max:{$maxWidth}"],
            'height' => ['required', 'integer', 'min:1', "max:{$maxHeight}"],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        $maxWidth = EditorImageSettings::maxWidth();
        $maxHeight = EditorImageSettings::maxHeight();

        return [
            'width.required' => 'The image width is required.',
            'height.required' => 'The image height is required.',
            'width.max' => "The image width may not be greater than {$maxWidth} pixels.",
            'height.max' => "The image height may not be greater than {$maxHeight} pixels.",
        ];
    }
}
