<?php

namespace App\Http\Controllers\User;

use App\Actions\BookmarkList\ClearListPostsAction;
use App\Actions\BookmarkList\DeleteBookmarkListAction;
use App\Actions\BookmarkList\DetachPostFromListAction;
use App\Actions\BookmarkList\SetPostNoteAction;
use App\Actions\BookmarkList\UpdateBookmarkListAction;
use App\DTOs\BookmarkList\BookmarkListData;
use App\Enums\BookmarkList\LibraryTab;
use App\Http\Controllers\Controller;
use App\Http\Middleware\CheckIfBlocked;
use App\Http\Requests\App\BookmarkListPostRequest;
use App\Http\Requests\App\ClearBookmarkListRequest;
use App\Http\Requests\App\DeleteBookmarkListRequest;
use App\Http\Requests\App\LibraryIndexRequest;
use App\Http\Requests\App\ShowBookmarkListRequest;
use App\Http\Requests\App\UpdateBookmarkListRequest;
use App\Http\Resources\BookmarkListResource;
use App\Models\BookmarkList;
use App\Models\Post;
use App\Models\User;
use App\Repositories\Interfaces\BookmarkListInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class LibraryController extends Controller
{
    public function __construct(
        private BookmarkListInterface $lists,
        private UpdateBookmarkListAction $updateList,
        private DeleteBookmarkListAction $deleteList,
        private ClearListPostsAction $clearPosts,
        private DetachPostFromListAction $detachPost,
        private SetPostNoteAction $setNote,
    ) {
        $this->middleware(['auth', 'verified', CheckIfBlocked::class]);
    }

    public function index(LibraryIndexRequest $request): View
    {
        $user = $request->user();
        $tab = $request->resolvedTab();

        return view('dashboard.library.index', $this->payload($user, [
            'tab' => $tab,
            'lists' => $tab === LibraryTab::OWNED
                ? $this->lists->libraryForUser($user)
                : collect(),
            'savedLists' => $tab === LibraryTab::SAVED
                ? $this->lists->savedListsForUser($user)
                : collect(),
        ]));
    }

    public function show(ShowBookmarkListRequest $request, BookmarkList $list): View
    {
        $user = $request->user();

        return view('dashboard.library.library-list', $this->payload($user, [
            'list' => $list,
            'posts' => $this->lists->paginateListPosts($list, 10),
        ]));
    }

    public function update(UpdateBookmarkListRequest $request, BookmarkList $list): BookmarkListResource
    {
        $updated = $this->updateList->execute(
            $list,
            BookmarkListData::fromUpdateRequest($request, $list),
        );

        return new BookmarkListResource($updated);
    }

    public function destroy(DeleteBookmarkListRequest $request, BookmarkList $list): JsonResponse
    {
        $this->deleteList->execute($list);

        return response()->json(['status' => 'deleted']);
    }

    public function clear(ClearBookmarkListRequest $request, BookmarkList $list): JsonResponse
    {
        $this->clearPosts->execute($list);

        return response()->json(['status' => 'cleared']);
    }

    public function removePost(BookmarkListPostRequest $request, BookmarkList $list, Post $post): JsonResponse
    {
        $this->detachPost->execute($list, (int) $post->id);

        return response()->json(['status' => 'removed']);
    }

    public function updateNote(BookmarkListPostRequest $request, BookmarkList $list, Post $post): JsonResponse
    {
        $note = $request->validated('note');

        $this->setNote->execute($list, (int) $post->id, $note);

        return response()->json([
            'status' => 'saved',
            'note' => filled($note) ? trim($note) : null,
        ]);
    }


    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function payload(User $user, array $data = []): array
    {
        $user->loadCount(['posts', 'followers', 'followings', 'pendingFollowers']);

        return array_merge([
            'user' => $user,
            'total_posts' => $user->posts_count,
        ], $data);
    }
}
