<?php

namespace App\Actions\Social;

use App\Services\SocialService;

class ConfigureSocialiteProviderAction
{
    public function execute(string $provider): void
    {
        config()->set([
            'services.' . $provider => [
                'client_id' => SocialService::setting($provider . '_app_id'),
                'client_secret' => SocialService::setting($provider . '_app_secret'),
                'redirect' => route('auth.social.callback', $provider),
            ],
        ]);
    }
}
