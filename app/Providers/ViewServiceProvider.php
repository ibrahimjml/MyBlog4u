<?php

namespace App\Providers;

use App\Queries\AuthFollowingQuery;
use App\Queries\CustomPagesQuery;
use App\Queries\NotificationQuery;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
  /**
   * Register services.
   */
  public function register(): void
  {
    //
  }

  /**
   * Bootstrap services.
   */
  public function boot(): void
  {
    $this->setNotificationsMenuData();
    $this->sendFollowingsIdsToView();
    $this->sendCustomPagesToFooter();
  }

  private function setNotificationsMenuData()
  {
    view::composer('partials.notifications-menu', function ($view) {
      $view->with(NotificationQuery::getMenuData(auth()->user()));
    });
  }
  
  private function sendFollowingsIdsToView()
  {
    view::composer('*', function ($view) {
      $view->with('authFollowings', AuthFollowingQuery::getFollowingStatuses(auth()->user()));
    });
  }

  private function sendCustomPagesToFooter()
  {
    view()->composer(['components.footer'], function ($view) {
        $data = CustomPagesQuery::get();

        $view->with([
          'custom_pages' => $data['custom_pages'],
          'categories' => $data['categories']
        ]);
     });
  }

}
