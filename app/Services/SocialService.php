<?php

namespace App\Services;

use App\Enums\Socials\SocialLoginStyle;
use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SocialService
{
    public static function setting(string $key, bool $default = false): string
    {
        if (! Schema::hasTable('settings')) {
            return (string) $default;
        }

        return (string) Setting::get('social_login_' . $key, $default);
    }

    public static function isEnabled(): bool
    {
        return (bool) self::setting('enable', false);
    }

    public static function getStyle(): SocialLoginStyle
    {
        if (! Schema::hasTable('settings')) {
            return SocialLoginStyle::DEFAULT;
        }

        $style = (string) Setting::get('social_login_style', SocialLoginStyle::DEFAULT->value);

        return SocialLoginStyle::tryFrom($style) ?? SocialLoginStyle::DEFAULT;
    }

    public static function hasAnyProviderEnable(): bool
    {
        foreach (self::getProviderKeys() as $value) {
            if (self::getProviderEnabled($value)) {
                return true;
            }
        }

        return false;
    }

    public static function hasAnyProviderEnabled(): bool
    {
        return self::hasAnyProviderEnable();
    }

    public static function getProviderKeys(): array
    {
        return array_keys(self::getProviders());
    }

    public static function getProviders(): array
    {
        return [
            'facebook' => self::getDataProviderDefault(),
            'google' => self::getDataProviderDefault(),
            'github' => self::getDataProviderDefault(),
            'linkedin' => self::getDataProviderDefault(),
            'linkedin-openid' => self::getDataProviderDefault(),
        ];
    }

    public static function getDataProviderDefault(): array
    {
        return [
            'data' => [
                'app_id',
                'app_secret',
            ],
            'disable' => [
                'app_secret',
            ],
        ];
    }

    public static function getProviderEnabled(string $provider): bool
    {
        return (bool) self::setting($provider . '_enable');
    }

    public static function isProviderEnabled(string $provider): bool
    {
        return in_array($provider, self::getProviderKeys(), true)
            && self::getProviderEnabled($provider);
    }

    public static function getProviderKeysEnabled(): array
    {
        return collect(self::getProviderKeys())
            ->filter(function ($key) {
                return self::getProviderEnabled($key);
            })
            ->toArray();
    }

    public static function getEnabledProviders(): array
    {
        if (! self::isEnabled()) {
            return [];
        }

        return collect(self::getProviderKeysEnabled())
            ->mapWithKeys(fn (string $provider) => [$provider => self::getProviderMeta($provider)])
            ->all();
    }

    public static function getProviderMeta(string $provider): array
    {
        return self::providerMeta()[$provider] ?? [
            'label' => Str::headline($provider),
            'icon' => 'link',
            'color' => '#64748b',
            'developer_url' => null,
        ];
    }

    public static function getProviderName(string $provider): string
    {
        return self::getProviderMeta($provider)['label'];
    }

    public static function providerMeta(): array
    {
        return [
            'facebook' => [
                'label' => 'Facebook',
                'icon' => 'facebook-f',
                'color' => '#1877f2',
                'developer_url' => 'https://developers.facebook.com/apps',
            ],
            'google' => [
                'label' => 'Google',
                'icon' => 'google',
                'color' => '#db4437',
                'developer_url' => 'https://console.cloud.google.com/apis/credentials',
            ],
            'github' => [
                'label' => 'GitHub',
                'icon' => 'github',
                'color' => '#24292e',
                'developer_url' => 'https://github.com/settings/developers',
            ],
            'linkedin' => [
                'label' => 'LinkedIn',
                'icon' => 'linkedin-in',
                'color' => '#0a66c2',
                'developer_url' => 'https://www.linkedin.com/developers/apps',
            ],
            'linkedin-openid' => [
                'label' => 'LinkedIn OpenID Connect',
                'icon' => 'linkedin-in',
                'color' => '#0a66c2',
                'developer_url' => 'https://www.linkedin.com/developers/apps',
            ],
        ];
    }
}
