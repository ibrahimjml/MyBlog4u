<?php

namespace App\Http\Controllers\User;

use App\DTOs\User\FollowingListDTO;
use App\Enums\FollowingTab;
use App\Http\Controllers\Controller;
use App\Http\Middleware\CheckIfBlocked;
use App\Http\Requests\App\FollowingListRequest;
use App\Models\User;
use App\Services\User\FollowingListService;

class UserFollowingController extends Controller
{
    public function __construct(
        private FollowingListService $service
    ){
        $this->middleware(CheckIfBlocked::class);
    }

    public function following(FollowingListRequest $request, User $user)
    {
        return $this->respond($request, $user, FollowingTab::FOLLOWING);
    }

    public function followers(FollowingListRequest $request, User $user)
    {
        return $this->respond($request, $user, FollowingTab::FOLLOWERS);
    }

    private function respond(FollowingListRequest $request, User $user, FollowingTab $tab)
    {
        abort_if_user_not_activated($user);
        abort_if_user_blocked($user);

        $dto  = FollowingListDTO::fromRequest($request, $tab);
        $page = $this->service->page($user, $request->user(), $dto);

        return infinite_scroll_response($page['html'], $page['paginator'], [
            'hidden' => $page['hidden'],
            'tab'    => $tab->value,
        ]);
    }
}
