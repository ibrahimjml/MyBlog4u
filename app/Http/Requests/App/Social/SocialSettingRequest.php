<?php

namespace App\Http\Requests\App\Social;

use App\Enums\Socials\SocialLoginStyle;
use App\Services\SocialService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SocialSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $providers = SocialService::getProviders();

        $rules = [
            'social_login_enable' => ['nullable', 'boolean'],
            'social_login_style' => ['required', Rule::Enum(SocialLoginStyle::class)],
        ];

        foreach (array_keys($providers) as $provider) {
            $rules = array_merge($rules, $this->generateRule($provider));
        }

        return $rules;
    }

    protected function generateRule(string $provider): array
    {
        $enableKey = sprintf('social_login_%s_enable', $provider);

        $rule = ['nullable', 'required_if:' . $enableKey . ',1'];

        return [
            $enableKey => ['nullable', 'boolean'],
            sprintf('social_login_%s_app_id', $provider) => $rule,
            sprintf('social_login_%s_app_secret', $provider) => $rule,
        ];
    }
}
