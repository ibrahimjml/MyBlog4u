<?php

namespace App\Actions\Social;

use App\Actions\ActiveSession\CreateActiveSessionAction;
use App\Actions\BookmarkList\MigrateGuestBookmarksAction;
use App\Actions\TwoFactor\EnsureGlobalTwoFactorEnabled;
use App\Actions\TwoFactor\PrepareTwoFactorChallenge;
use App\Actions\TwoFactor\SkipChallengeForTrustedDevice;
use App\DTOs\Auth\LoginContext;
use App\DTOs\Auth\LoginUserDTO;
use App\Enums\Auth\LoginResults;
use App\Exceptions\Auth\LoginException;
use App\Models\User;
use Illuminate\Pipeline\Pipeline;

class LoginSocialUserAction
{
    public function execute(User $user): LoginResults
    {
        if ($user->is_blocked) {
            throw LoginException::blocked();
        }

        if (! $user->activation?->completed) {
            throw LoginException::notActivated();
        }

        $dto = new LoginUserDTO(
            login: $user->email,
            password: '',
            loginType: 'email',
            remember: true,
        );

        $context = app(Pipeline::class)
            ->send(new LoginContext($dto, $user, bySocialLogin: true))
            ->through([
                EnsureGlobalTwoFactorEnabled::class,
                SkipChallengeForTrustedDevice::class,
                PrepareTwoFactorChallenge::class,
                CreateActiveSessionAction::class,
                MigrateGuestBookmarksAction::class,
            ])
            ->thenReturn();

        $result = $context->result ?? LoginResults::SUCCESS;

        if ($result === LoginResults::SUCCESS) {
            session()->put('auth.social_login', true);
        }

        return $result;
    }
}
