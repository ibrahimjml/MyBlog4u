<?php

namespace App\Actions\Social;

use App\Enums\Socials\SocialLoginStyle;
use App\Models\Setting;
use App\Services\SocialService;
use Illuminate\Support\Facades\DB;

class UpdateSocialSettingsAction
{
    public function execute(array $data): void
    {
        $values = [
            'social_login_enable' => $this->booleanValue($data['social_login_enable'] ?? false),
            'social_login_style' => $data['social_login_style'] ?? SocialLoginStyle::DEFAULT->value,
        ];

        foreach (array_keys(SocialService::getProviders()) as $provider) {
            $prefix = 'social_login_' . $provider . '_';

            $values[$prefix . 'enable'] = $this->booleanValue($data[$prefix . 'enable'] ?? false);
            $values[$prefix . 'app_id'] = (string) ($data[$prefix . 'app_id'] ?? '');
            $values[$prefix . 'app_secret'] = (string) ($data[$prefix . 'app_secret'] ?? '');
        }

        DB::transaction(function () use ($values): void {
            foreach ($values as $key => $value) {
                Setting::query()->updateOrCreate(
                    ['key' => $key],
                    ['value' => $value],
                );
            }
        });
    }

    private function booleanValue(mixed $value): string
    {
        return filter_var($value, FILTER_VALIDATE_BOOLEAN) ? '1' : '0';
    }
}
