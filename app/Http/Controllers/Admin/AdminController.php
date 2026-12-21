<?php

namespace App\Http\Controllers\Admin;


use App\Services\Admin\DashboardStatsService;
use App\Http\Controllers\Controller;


class AdminController extends Controller
{
  public function __construct(protected DashboardStatsService $stats){}
  public function admin()
  {
    $year = request('year', date('Y'));
    $data = $this->stats->getStats($year);
    $analytics = $this->stats->getGoogleAnalytics();

    return view('admin.adminpanel', [
      'stats' => $this->stats->getCardStats(),
      'data' => $data,
      'site_analytics' => $analytics['site_analytics'],
      'visitors_by_country' => $analytics['visitors_by_country'],
      'most_visited_pages' => $analytics['most_visited_pages'],
      'top_browsers' => $analytics['top_browsers'],
      'top_referrers' => $analytics['top_referres'],
    ]);
  }

}
