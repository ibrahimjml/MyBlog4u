<?php

namespace App\Http\Controllers\Admin;


use App\Enums\Dashboard\AnalyticsPeriod;
use App\Services\Admin\DashboardStatsService;
use App\Http\Controllers\Controller;


class AdminController extends Controller
{
  public function __construct(protected DashboardStatsService $stats){}
  public function admin()
  {
    $year = request('year', date('Y'));
    $analyticsPeriod = AnalyticsPeriod::fromRequest(request('analytics_period'));
    $data = $this->stats->getStats($year);
    $analytics = $this->stats->getGoogleAnalytics($analyticsPeriod);

    return view('admin.adminpanel', [
      'stats'               => $this->stats->getCardStats(),
      'data'                => $data,
      'recentPosts'         => $this->stats->getRecentPosts(),
      'recentReports'       => $this->stats->getRecentReports(),
      'analyticsPeriod'     => $analyticsPeriod,
      'analyticsPeriods'    => AnalyticsPeriod::cases(),
      'site_analytics'      => $analytics['site_analytics'],
      'visitors_by_country' => $analytics['visitors_by_country'],
      'most_visited_pages'  => $analytics['most_visited_pages'],
      'top_browsers'        => $analytics['top_browsers'],
      'top_referrers'       => $analytics['top_referres'],
    ]);
  }

}
