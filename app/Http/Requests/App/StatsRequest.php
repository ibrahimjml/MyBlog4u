<?php

namespace App\Http\Requests\App;

use App\Enums\Dashboard\StatsPeriod;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StatsRequest extends FormRequest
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
            'period' => ['sometimes', 'nullable', Rule::enum(StatsPeriod::class)],
        ];
    }

    public function resolvedPeriod(): StatsPeriod
    {
        return StatsPeriod::tryFrom((string) $this->input('period')) ?? StatsPeriod::WEEK;
    }
}
