<?php

namespace App\Http\Controllers\User;

use App\Enums\FollowingList;
use App\Http\Controllers\Controller;
use App\Http\Middleware\CheckIfBlocked;
use App\Http\Requests\App\UpdateFollowingListRequest;
use App\Services\ClearCacheService;

class PrivacySettingController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified', CheckIfBlocked::class]);
    }

    /**
     * account privacy page
     **/
    public function account_privacy()
    {
        return view('profile-settings.account-privacy', [
          'user' => request()->user()
        ]);
    }

    public function profile_visibility()
    {
        $visibility = request()->boolean('visibility', true);
        $user = request()->user();
        $user->profile()->update(['is_public' => $visibility]);
        if ($user->profile->is_public === false) {
            toastr()->info('profile is now private', ['timeOut' => 1000]);
        } else {
            toastr()->success('profile is now public', ['timeOut' => 1000]);
        }

        return back();
    }

    public function following_list_visibility(UpdateFollowingListRequest $request)
    {
        $user = $request->user();
        $visibility = FollowingList::from($request->validated('following_list'));

        $user->profile()->update(['following_list' => $visibility->value]);

        app(ClearCacheService::class)->clearUserConnectionsCaches($user);

        toastr()->success(
            $visibility->isHidden()
                ? 'Following list is now hidden'
                : 'Following list is now visible to everuone',
            ['timeOut' => 1000]
        );

        return back();
    }
}
