<?php

namespace App\Services\Admin;

use App\Enums\Dashboard\AnalyticsPeriod;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Google\Analytics\Data\V1beta\OrderBy;
use Google\Analytics\Data\V1beta\OrderBy\MetricOrderBy;
use Illuminate\Support\Facades\DB;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period as AnalyticsRange;

class DashboardStatsService
{
  public function getCardStats(): array
  {
    return [
      'user'          => DB::table('users')->count(),
      'post'          => DB::table('posts')->count(),
      'likes'         => DB::table('likes')->count(),
      'hashtags'      => DB::table('hashtags')->count(),
      'categories'    => DB::table('categories')->count(),
      'comments'      => DB::table('comments')->count(),
      'blocked'       => DB::table('users')->where('is_blocked', 1)->count(),
      'reports'       => DB::table('reports')->count(),
      'pending_posts' => Post::query()->pending()->notTrashed()->count(),
      'pending_users' => User::query()
                             ->whereDoesntHave('activation', fn ($query) => $query->where('completed', true))
                             ->count(),
    ];
  }

  public function getRecentPosts(int $limit = 5)
  {
    return Post::query()
      ->with('user')
      ->notTrashed()
      ->latest()
      ->limit($limit)
      ->get();
  }

  public function getRecentReports(int $limit = 5)
  {
    return Report::query()
      ->with(['reporter', 'reportable'])
      ->latest()
      ->limit($limit)
      ->get();
  }

  public function getStats($year)
  {
    $registeredusers = User::select(DB::raw('COUNT(*) as count'), DB::raw('MONTHNAME(created_at) as month'))
                            ->whereYear('created_at', $year)
                            ->groupBy(DB::raw('MONTH(created_at)'), DB::raw('MONTHNAME(created_at)'))
                            ->pluck('count', 'month')
                            ->toArray();
    $numberofposts = Post::select(DB::raw('COUNT(*) as count'), DB::raw('MONTHNAME(created_at) as month'))
                            ->whereYear('created_at', $year)
                            ->groupBy(DB::raw('MONTH(created_at)'), DB::raw('MONTHNAME(created_at)'))
                            ->pluck('count', 'month')
                            ->toArray();
    return [
      'registeredusers' => $registeredusers,
      'numberofposts'   => $numberofposts
    ];
  }
  public function getGoogleAnalytics(?AnalyticsPeriod $period = null)
  {
    $period ??= AnalyticsPeriod::THIS_MONTH;
    [$start, $end] = $period->range();
    $range = AnalyticsRange::create($start, $end);

    return [
      'site_analytics'      => $this->getSiteAnalytics($range),
      'visitors_by_country' => $this->getVisitorsByCountry($range),
      'most_visited_pages'  => $this->getMostVisitedPages($range),
      'top_browsers'        => $this->getTopBrowsers($range),
      'top_referres'        => $this->getTopReferres($range),
    ];
  }

  private function getSiteAnalytics(AnalyticsRange $range)
  {
    if (! config('analytics.analytics_enabled')) {
      return [
        'visitors' => 0,
        'page_views' => 0,
        'bounce_rate' => 0.0,
        'days' => 0,
      ];
    }

    $analytics = Analytics::fetchTotalVisitorsAndPageViews($range);

    return [
      'visitors'    => (int) $analytics->sum('activeUsers'),
      'page_views'  => (int) $analytics->sum('screenPageViews'),
      'bounce_rate' => $this->calculateBounceRate($range),
      'days'        => $analytics->count(),
    ];
  }

  private function getMostVisitedPages(AnalyticsRange $range)
  {
    if (! config('analytics.analytics_enabled')) return [];
    $analytics = Analytics::fetchMostVisitedPages($range);

    return $analytics
      ->filter(fn ($item) =>
        ! str_contains($item['fullPageUrl'], 'gtm_latency') &&
        ! str_contains($item['fullPageUrl'], 'gtm_debug') &&
        ! str_contains($item['fullPageUrl'], 'gtm_preview')
      )
      ->map(fn ($item) => [
        'url'        => $item['fullPageUrl'],
        'title'      => $item['pageTitle'],
        'page_views' => (int) $item['screenPageViews'],
      ])->values()->toArray();
  }

  private function getTopBrowsers(AnalyticsRange $range)
  {
    if (! config('analytics.analytics_enabled')) return [];
    $analytics = Analytics::fetchTopBrowsers($range);

    return $analytics->map(fn ($item) => [
      'browser'    => $item['browser'],
      'page_views' => (int) $item['screenPageViews'],
    ])->values()->toArray();
  }

  private function getTopReferres(AnalyticsRange $range)
  {
    if (! config('analytics.analytics_enabled')) return [];

    $response = Analytics::get(
      period: $range,
      metrics: ['screenPageViews'],
      dimensions: ['sessionSource'],
      orderBy: [
        new OrderBy([
          'metric' => new MetricOrderBy(['metric_name' => 'screenPageViews']),
          'desc'   => true,
        ]),
      ],
      maxResults: 10,
    );

    return $response
      ->filter(fn ($row) =>
        ! empty($row['sessionSource']) &&
        $row['sessionSource'] !== '(not set)'
      )
      ->map(fn ($row) => [
        'source'     => $row['sessionSource'],
        'page_views' => (int) $row['screenPageViews'],
      ])
      ->values()
      ->toArray();
  }

  private function getVisitorsByCountry(AnalyticsRange $range): array|null
  {
    if (! config('analytics.analytics_enabled')) return null;

    $response = Analytics::get(
      period: $range,
      metrics: ['activeUsers'],
      dimensions: ['countryId', 'country'],
      orderBy: [
        new OrderBy([
          'metric' => new MetricOrderBy(['metric_name' => 'activeUsers']),
          'desc'   => true,
        ]),
      ],
    );

    return $response
      ->filter(fn ($row) =>
        ! empty($row['countryId']) &&
        $row['countryId'] !== 'ZZ' &&
        $row['country'] !== '(not set)' &&
        $row['countryId'] !== '(not set)'
      )
      ->map(fn ($row) => [
        'code'     => strtolower($row['countryId']),
        'name'     => $row['country'],
        'visitors' => (int) $row['activeUsers'],
      ])
      ->values()
      ->toArray();
  }

  private function calculateBounceRate(AnalyticsRange $range): float
  {
    $data = Analytics::get($range, ['bounceRate']);

    return isset($data[0]['bounceRate']) ? round((float) $data[0]['bounceRate'] * 100, 2) : 0.0;
  }
}
