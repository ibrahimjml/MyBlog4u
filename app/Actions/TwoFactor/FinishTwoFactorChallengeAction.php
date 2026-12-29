<?php

namespace App\Actions\TwoFactor;

use App\Actions\ActiveSession\CreateActiveSessionAction;
use App\Actions\BookmarkList\MigrateGuestBookmarksAction;
use App\Contracts\Services\TrustedDeviceService as TrustedDeviceContract;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FinishTwoFactorChallengeAction
{
    public function __construct(
        protected TrustedDeviceContract $trustedDevices,
        protected CompleteTwoFactorLoginAction $completeChallenge,
        protected CreateActiveSessionAction $createActiveSession,
        protected MigrateGuestBookmarksAction $migrateGuestBookmarks,
    ) {
    }

    public function handle(User $user, Request $request): RedirectResponse
    {
        $remember = (bool) $request->session()->pull('2fa:remember', false);
        $bySocial = (bool) $request->session()->pull('2fa:social:login', false);

        $this->completeChallenge->handle($user, $remember);

        if($bySocial) {
            session()->put('auth.social_login', true);
        }

        $this->createActiveSession->create($request);
        $this->migrateGuestBookmarks->execute($user);

        $response = redirect()->intended(
            $user->is_admin ? route('admin.panel') : route('home')
        );

        if ($request->boolean('trust_device')) {
            $response = $response->withCookie($this->trustedDevices->issue($user, $request));
        }

        $request->session()->forget([
            '2fa:user:id',
            '2fa:remember',
            '2fa:social:login'
        ]);

        toastr()->success('Logged in successfully', ['timeOut' => 1000]);

        return $response;
    }
}
