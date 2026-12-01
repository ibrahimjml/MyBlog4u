<?php

namespace App\Http\Controllers\API;

use App\Actions\Blog\DeletePostAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PostRequest;
use App\Http\Requests\Api\PostUpdateRequest;
use App\Http\Resources\PostResource;
use App\Http\Resources\PostViewResource;
use App\Models\Post;
use Illuminate\Support\Str;

class PostControllerApi extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['viewpost', 'blog']);
    }

    public function blog()
    {
        return PostResource::collection(Post::paginate(5));
    }

    public function viewpost(Post $post)
    {
        return new PostViewResource($post);
    }

    public function create(PostRequest $request)
    {

        if ($request->hasFile('image')) {
            $slug = Str::slug($request->input('title'));
            $imagefile = $request->file('image');
            $imagename = uniqid().'-'.$slug.'.'.$imagefile->getClientOriginalExtension();
            $imagefile->move(public_path('images'), $imagename);
        }
        $post = Post::create([
            'user_id' => auth()->id(),
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'slug' => Str::slug($request->input('title')),
            'image_path' => $imagename,
        ]);

        return response([
            'data' => new PostViewResource($post),
        ], 200);
    }

    public function update(PostUpdateRequest $request, Post $post)
    {

        $this->authorize('update', $post);

        $post->update([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'slug' => Str::slug($request->input('title')),
        ]);

        return response([
            'data' => new PostViewResource($post),
        ], 200);
    }

    public function destroy(Post $post, DeletePostAction $deletePostAction)
    {
        $this->authorize('delete', $post);

        if (! $deletePostAction->execute($post)) {
            return response([
                'data' => 'Failed to delete post, please try again.',
            ], 500);
        }

        return response([
            'data' => 'Post has been successfully deleted.',
        ], 200);
    }
}
