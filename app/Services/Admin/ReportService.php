<?php

namespace App\Services\Admin;

use App\Enums\ReportStatus;
use App\Events\ReportStatusUpdateEvent;
use App\Models\BookmarkList;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Report;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Pagination\LengthAwarePaginator;

class ReportService
{
    public function paginate(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        return Report::query()
            ->with([
                'reporter:id,name,username,avatar',
                'reportable' => function (MorphTo $morphTo): void {
                    $morphTo->morphWith([
                        Post::class => ['user:id,name,username,avatar'],
                        Profile::class => ['user:id,name,username,avatar'],
                        Comment::class => ['user:id,name,username,avatar', 'post:id,title,slug,image_path'],
                        BookmarkList::class => ['user:id,name,username,avatar'],
                    ]);
                },
            ])
            ->when(! empty($filters['status']), fn ($query) => $query->where('status', $filters['status']))
            ->when(! empty($filters['type']), fn ($query) => $query->where('reportable_type', $filters['type']))
            ->when(! empty($filters['search']), function ($query) use ($filters): void {
                $search = '%'.trim($filters['search']).'%';

                $query->where(function ($query) use ($search): void {
                    $query->where('reason', 'like', $search)
                        ->orWhere('other', 'like', $search)
                        ->orWhereHas('reporter', function ($query) use ($search): void {
                            $query->where('name', 'like', $search)
                                ->orWhere('username', 'like', $search);
                        });
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function updateStatus(Report $report, ReportStatus $status): Report
    {
        $report->status = $status;
        $report->save();

        event(new ReportStatusUpdateEvent($report));

        return $report;
    }

    public function delete(Report $report): void
    {
        $report->delete();
    }
}
