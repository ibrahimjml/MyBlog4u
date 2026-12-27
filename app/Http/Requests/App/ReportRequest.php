<?php

namespace App\Http\Requests\App;

use App\Enums\ReportReason;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ReportRequest extends FormRequest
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
            'report_reason' => ['required', new Enum(ReportReason::class)],
            'other' => [
                'nullable',
                'string',
                'required_if:report_reason,'.ReportReason::Other->value,
            ],
        ];
    }
}
