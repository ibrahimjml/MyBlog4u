<?php

namespace App\Http\Controllers;

use App\Actions\BookmarkList\CreateBookmarkListAction;
use App\Actions\BookmarkList\SavePostToDefaultListAction;
use App\Actions\BookmarkList\SyncPostBookmarkListsAction;
use App\DTOs\BookmarkList\BookmarkListData;
use App\Http\Middleware\CheckIfBlocked;
use App\Http\Requests\App\CreateBookmarkListRequest;
use App\Http\Requests\App\SaveBookmarkPostRequest;
use App\Http\Requests\App\SyncBookmarkPostRequest;
use App\Http\Resources\BookmarkListResource;
use App\Models\Post;
use App\Repositories\Interfaces\BookmarkListInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BookmarkListController extends Controller
{
    public function __construct(
        private BookmarkListInterface $lists,
        private SavePostToDefaultListAction $saveDefault,
        private SyncPostBookmarkListsAction $syncPost,
        private CreateBookmarkListAction $createList,

    ) {
        $this->middleware(['auth', 'verified', CheckIfBlocked::class]);
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $slug = $request->query('post');
        $postId = $this->postId(is_string($slug) ? $slug : null);

        $lists = $postId !== null
            ? $this->lists->listsWithPostState($request->user(), $postId)
            : $this->lists->libraryForUser($request->user());

        return BookmarkListResource::collection($lists);
    }

    public function saveDefault(SaveBookmarkPostRequest $request): JsonResponse
    {
        $list = $this->saveDefault->execute(
            $request->user(),
            $this->postId($request->validated('post')),
        );

        return response()->json([
            'status' => 'saved',
            'uuid' => $list->uuid,
        ]);
    }

    public function sync(SyncBookmarkPostRequest $request): JsonResponse
    {
        $this->syncPost->execute(
            $request->user(),
            $this->postId($request->validated('post')),
            array_values($request->validated('list_uuids', [])),
        );

        return response()->json(['status' => 'synced']);
    }

    public function store(CreateBookmarkListRequest $request): JsonResponse
    {
        $list = $this->createList->execute(
            $request->user(),
            BookmarkListData::fromCreateRequest($request),
        );

        return (new BookmarkListResource($list))->response()->setStatusCode(201);
    }

    
    private function postId(?string $slug): ?int
    {
        if (! filled($slug)) {
            return null;
        }

        return Post::query()->whereSlug($slug)->value('id')
              ?? throw new ModelNotFoundException();
    }
}
