<?php

namespace App\Http\Controllers\User;

use App\DTOs\Dashboard\PostsOverviewDTO;
use App\DTOs\Dashboard\StatsFilterDTO;
use App\Enums\FollowerStatus;
use App\Enums\NotificationType;
use App\Http\Controllers\Controller;
use App\Http\Middleware\CheckIfBlocked;
use App\Http\Requests\App\PostsOverviewRequest;
use App\Http\Requests\App\StatsRequest;
use App\Models\Post;
use App\Queries\NotificationQuery;
use App\Repositories\Interfaces\DashboardInterface;
use App\Repositories\Interfaces\UserInterface;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
  public function __construct(
    protected UserInterface $repo,
    protected DashboardInterface $dashboard,
  ){
    $this->middleware(['auth', 'verified', CheckIfBlocked::class]);
   }

  public function overview(PostsOverviewRequest $request)
  {
    $user = $request->user();
    $filter = PostsOverviewDTO::fromRequest($request);
    $posts = $this->dashboard->getPostsOverview($user, $filter);
    $totals = $this->dashboard->getOverviewTotals($user);

    return view('dashboard.overview', $this->sharedData(array_merge($totals, [
      'posts' => $posts,
      'filter' => $filter,
    ])));
  }

  public function stats(StatsRequest $request)
  {
    $user = $request->user();
    $filter = StatsFilterDTO::fromRequest($request);
    $stats = $this->dashboard->getUserStats($user, $filter->period);

    return view('dashboard.stats', $this->sharedData([
      'stats' => $stats,
      'filter' => $filter,
      'period' => $filter->period,
    ]));
  }

  public function postStats(Post $post, StatsRequest $request)
  {
    $this->authorize('viewStats', $post);

    $filter = StatsFilterDTO::fromRequest($request);
    $stats = $this->dashboard->getPostStats($post, $filter->period);

    return view('dashboard.post-stats', $this->sharedData([
      'post' => $post,
      'stats' => $stats,
      'filter' => $filter,
      'period' => $filter->period,
    ]));
  }

  public function followers()
  {
    $followers = $this->baseQueryFollowers(FollowerStatus::ACCEPTED)
                      ->paginate(12);

    return view('dashboard.followers', $this->sharedData([
      'people' => $followers,
    ]));
  }

  public function notifications(Request $request)
  {
    $type = $request->query('type');
    $type = in_array($type, [null, '', 'all'], true) ? null : $type;

    $notifications = NotificationQuery::getAll($request->user(), $type);

    if ($request->ajax() || $request->expectsJson()) {
      $html = view('dashboard.partials.notifications-ajax', [
        'notifications' => $notifications,
      ])->render();

      return infinite_scroll_response($html, $notifications);
    }

    return view('dashboard.notifications', $this->sharedData([
      'notifications' => $notifications,
      'filters' => NotificationType::filterOptions(),
      'activeType' => $type ?? 'all',
    ]));
  }

  public function pending_followers()
  {
    $pending_followers = request()->user()
      ->pendingFollowers()
      ->wherePivot('status', FollowerStatus::PENDING->value)
      ->latest('followers.created_at')
      ->paginate(12);
    return view('dashboard.pending-followers', $this->sharedData([
      'people' => $pending_followers,
    ]));
  }

  public function followings()
  {
    $followings = request()->user()
      ->followings()
      ->wherePivot('status', FollowerStatus::ACCEPTED)
      ->latest('followers.created_at')
      ->paginate(12);

    return view('dashboard.followings', $this->sharedData([
      'people' => $followings,
    ]));
  }

  private function sharedData(array $data = [])
    {
      $user = request()->user();
      $user->loadCount(['posts', 'followers', 'followings','pendingFollowers','profileViews','likes','comments']);
      return array_merge([
        'user' => $user,
        'total_posts' => $user->posts_count,
      ], $data);
    }

  private function baseQueryFollowers(FollowerStatus $status)
  {
    return request()->user()
      ->followers()
      ->wherePivot('status', $status->value)
      ->latest('followers.created_at');
  }
}
