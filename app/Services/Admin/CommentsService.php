<?php

namespace App\Services\Admin;

use App\Models\Comment;
use Illuminate\Pagination\LengthAwarePaginator;

class CommentsService
{
    public function paginate(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        return Comment::query()
            ->with([
                'user:id,name,username,avatar',
                'post:id,title,slug,image_path,user_id',
                'parent:id,user_id,content',
            ])
            ->withCount('replies')
            ->when(! empty($filters['search']), function ($query) use ($filters): void {
                $search = '%'.trim($filters['search']).'%';

                $query->where(function ($query) use ($search): void {
                    $query->where('content', 'like', $search)
                        ->orWhereHas('user', function ($query) use ($search): void {
                            $query->where('name', 'like', $search)
                                ->orWhere('username', 'like', $search);
                        })
                        ->orWhereHas('post', function ($query) use ($search): void {
                            $query->where('title', 'like', $search);
                        });
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }
}
