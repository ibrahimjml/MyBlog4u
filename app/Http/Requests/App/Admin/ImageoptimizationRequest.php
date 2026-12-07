<?php

namespace App\Http\Requests\App\Admin;

use App\Enums\ImageTypes;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ImageoptimizationRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'enable_image_optimization' => 'sometimes|boolean',
            'image_compression_quality' => 'sometimes|integer|min:0|max:100',
            'image_output_format' => ['sometimes', Rule::enum(ImageTypes::class)],
            'image_max_upload_size' => 'sometimes|numeric|min:0.01',

            // Rich text editor (TinyMCE) image constraints.
            'editor_image_directory' => ['sometimes', 'string', 'max:100', 'regex:/^[A-Za-z0-9._\-\/]+$/', 'not_regex:/\.\./'],
            'editor_image_max_width' => 'sometimes|integer|min:1|max:20000',
            'editor_image_max_height' => 'sometimes|integer|min:1|max:20000',
            'editor_image_source_max_width' => 'sometimes|integer|min:0|max:50000',
            'editor_image_source_max_height' => 'sometimes|integer|min:0|max:50000',
        ];
    }
}
