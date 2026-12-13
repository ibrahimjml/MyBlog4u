<?php

namespace App\Http\Controllers\User;

use App\Actions\BookmarkList\SaveBookmarkListAction;
use App\Actions\BookmarkList\UnsaveBookmarkListAction;
use App\Http\Controllers\Controller;
use App\Http\Middleware\CheckIfBlocked;
use App\Http\Requests\App\SaveBookmarkListRequest;
use Illuminate\Http\JsonResponse;

class UserListController extends Controller
{
    public function __construct(
        private SaveBookmarkListAction $saveList,
        private UnsaveBookmarkListAction $unsaveList,
    ) {
        $this->middleware(['auth', 'verified', CheckIfBlocked::class]);
    }

    public function store(SaveBookmarkListRequest $request): JsonResponse
    {
        $list = $request->bookmarkList();

        $this->saveList->execute($request->user(), $list);

        return response()->json([
            'status' => 'saved',
            'savers_count' => $list->savers()->count(),
        ]);
    }

    public function destroy(SaveBookmarkListRequest $request): JsonResponse
    {
        $list = $request->bookmarkList();

        $this->unsaveList->execute($request->user(), $list);

        return response()->json([
            'status' => 'unsaved',
            'savers_count' => $list->savers()->count(),
        ]);
    }
}
