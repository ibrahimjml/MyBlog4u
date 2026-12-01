<?php

namespace App\Http\Controllers;

use App\Actions\Comment\CreateCommentAction;
use App\Actions\Comment\CreateReplyAction;
use App\Actions\Comment\DeleteCommentAction;
use App\Actions\Comment\UpdateCommentAction;
use App\Exceptions\CommentException;
use App\Exceptions\CommentReplyException;
use App\Http\Middleware\CheckIfBlocked;
use App\Http\Requests\App\CreateCommentRequest;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Repositories\Interfaces\PostInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function __construct(
        protected CreateCommentAction $createCommentAction,
        protected CreateReplyAction $createReplyAction,
        protected UpdateCommentAction $updateCommentAction,
        protected DeleteCommentAction $deleteCommentAction,
    ) {
        $this->middleware(['auth', 'verified', CheckIfBlocked::class]);
    }

    public function loadMore(Post $post, PostInterface $repo)
    {
        $page = request()->get('comments_page', 1);
        $perpage = request()->get('perpage', 5);
        $comments = $repo->getPaginatedComments($post, $page, $perpage);
        attach_author_cards($comments);

        if (request()->ajax()) {
            $html = view('comments.comments', ['comments' => $comments])->render();

            return infinite_scroll_response($html, $comments);
        }

        abort(404);
    }

    public function search_mentioned(Request $request)
    {
        $q = trim($request->get('q'));

        if ($q === '') {
            return response()->json([]);
        }

        return User::where('id', '!=', auth()->id())
            ->where(function (Builder $query) use ($q) {
                $query->whereAny(['name', 'username'], 'like', "%{$q}%");
            })
            ->take(8)
            ->get()
            ->map(fn ($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'avatar' => $user->avatar_url,
            ])
            ->values();
    }

    public function createComment(Post $post, CreateCommentRequest $request)
    {
        try {

            $dto = $request->toDTO($post->id);
            $comment = $this->createCommentAction->execute($post, $dto);

            return response()->json([
                'commented' => true,
                'html' => view('comments.comments', ['comments' => [$comment]])->render(),
            ]);

        } catch (CommentException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ]);
        }

    }

    public function reply(Comment $comment, CreateCommentRequest $request)
    {
        try {

            $dto = $request->toDTO($comment->post_id);
            $reply = $this->createReplyAction->execute($comment, $dto);

            return response()->json([
                'replied' => true,
                'html' => view('comments.replies', ['comments' => [$reply]])->render(),
            ]);

        } catch (CommentReplyException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 422);
        }
    }

    public function editComment(CreateCommentRequest $request, Comment $comment)
    {
        $this->authorize('edit', $comment);
        
        $dto = $request->toDTO($comment->post_id);
        $this->updateCommentAction->execute($comment, $dto);

        return response()->json([
            'Edited' => true,
        ]);

    }

    public function deleteComment(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $this->deleteCommentAction->execute($comment);

        return response()->json([
            'deleted' => true,
        ]);
    }
}
