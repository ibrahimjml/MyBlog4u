<?php

namespace App\Http\Controllers;

use App\Actions\Reports\CreateReportAction;
use App\DTOs\ReportsDTO;
use App\Enums\PostStatus;
use App\Http\Middleware\CheckIfBlocked;
use App\Http\Requests\App\ReportRequest;
use App\Models\BookmarkList;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified', CheckIfBlocked::class]);
    }

    public function post(Post $post, ReportRequest $request, CreateReportAction $reportAction): RedirectResponse
    {
        $this->authorize('report', $post);

        if ($post->status !== PostStatus::PUBLISHED) {
            return back();
        }

        return $this->createReport($request, $reportAction, $post, 'post');
    }

    public function profile(User $user, ReportRequest $request, CreateReportAction $reportAction): RedirectResponse
    {
        $profile = $user->profile;
        abort_if(! $profile, 404);

        $this->authorize('report', $profile);

        return $this->createReport($request, $reportAction, $profile, 'profile');
    }

    public function comment(Comment $comment, ReportRequest $request, CreateReportAction $reportAction): RedirectResponse
    {
        $this->authorize('report', $comment);

        return $this->createReport($request, $reportAction, $comment, 'comment');
    }

    public function bookmarkList(int $bookmarkList, ReportRequest $request, CreateReportAction $reportAction): RedirectResponse
    {
        $list = BookmarkList::query()->findOrFail($bookmarkList);

        abort_if_user_not_activated($list->user);
        abort_if_user_blocked($list->user);

        $this->authorize('report', $list);

        return $this->createReport($request, $reportAction, $list, 'list');
    }

    private function createReport(
        ReportRequest $request,
        CreateReportAction $reportAction,
        Model $reportable,
        string $label
    ): RedirectResponse {
        $dto = ReportsDTO::fromRequest($request);

        if (! $reportAction->execute($dto, $reportable)) {
            toastr()->error("You already reported this {$label}", ['timeOut' => 1000]);

            return back();
        }

        toastr()->success("{$label} report success", ['timeOut' => 1000]);

        return back();
    }
}
