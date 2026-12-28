<?php

namespace App\Actions\Social;

use Illuminate\Http\RedirectResponse;
use Laravel\Socialite\Facades\Socialite;

class RedirectToSocialProviderAction
{
    public function __construct(
        private readonly ConfigureSocialiteProviderAction $configureProvider,
    ) {}

    public function execute(string $provider): RedirectResponse
    {
        $this->configureProvider->execute($provider);

        return Socialite::driver($provider)->redirect();
    }
}
