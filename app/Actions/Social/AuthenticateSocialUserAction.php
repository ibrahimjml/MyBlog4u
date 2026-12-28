<?php

namespace App\Actions\Social;

use App\DTOs\Auth\SocialLoginResult;
use App\Enums\Auth\LoginResults;
use App\Exceptions\Auth\LoginException;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Throwable;

class AuthenticateSocialUserAction
{
    public function __construct(
        private readonly ConfigureSocialiteProviderAction $configureProvider,
        private readonly ResolveSocialUserAction $resolveUser,
        private readonly LoginSocialUserAction $loginUser,
    ) {}

    public function execute(string $provider): SocialLoginResult
    {
        $this->configureProvider->execute($provider);

        try {
            $oauth = Socialite::driver($provider)->user();
        } catch (InvalidStateException) {
            return SocialLoginResult::failure('InvalidStateException occurred while trying to login');
        } catch (Throwable $exception) {
            Log::warning('Social login failed.', [
                'provider' => $provider,
                'message' => $exception->getMessage(),
            ]);

            return SocialLoginResult::failure(
                $exception->getMessage() ?: 'An error occurred while trying to login'
            );
        }

        if (! $oauth->getEmail()) {
            return SocialLoginResult::failure('Cannot login, no email provided!');
        }

        try {
            $user = $this->resolveUser->execute($oauth);
            $result = $this->loginUser->execute($user);
        } catch (LoginException $exception) {
            return SocialLoginResult::failure($exception->getMessage());
        } catch (Throwable $exception) {
            Log::error('Social login account resolution failed.', [
                'provider' => $provider,
                'message' => $exception->getMessage(),
            ]);

            return SocialLoginResult::failure('An error occurred while trying to login');
        }

        $requireTwoFactor = $result === LoginResults::TWO_FACTOR_REQUIRED;

        $redirect = $requireTwoFactor
            ? route('2fa.confirmation')
            : (session()->pull('url.intended') ?: ($user->is_admin ? route('admin.panel') : route('home')));

        return SocialLoginResult::success(
            'Logged in successfully.',
            $redirect,
            $requireTwoFactor,
        );
    }
}
