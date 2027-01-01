<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Services\Admin\CommentsService;
use Illuminate\Http\Request;

class CommentsController extends Controller
{
    public function __construct(private CommentsService $service)
    {
    }

    public function index(Request $request)
    {
        $comments = $this->service->paginate($request->only('search'));

        return view('admin.comments.index', [
            'comments' => $comments,
        ]);
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();

        return response()->json([
            'deleted' => true,
            'message' => 'Comment deleted successfully',
        ]);
    }
}
