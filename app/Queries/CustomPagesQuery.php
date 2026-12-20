<?php

namespace App\Queries;

use App\Enums\CustomPageStatus;
use App\Models\Category;
use App\Models\CustomPage;
use Illuminate\Support\Facades\Cache;

class CustomPagesQuery
{
	/**
     * get custom pages query.
     */
    public static function get(): array
    {
       $customPages = Cache::rememberForever('custom_pages', function () {
          return CustomPage::query()
              ->where('is_active', CustomPageStatus::ACTIVE->value)
              ->where('show_in_footer', true)
              ->orderBy('order')
              ->orderBy('title')
              ->get();
        });
       $categories = Cache::rememberForever('categories_footer', function () {
        return Category::query()
          ->orderBy('is_featured', 'desc')
          ->take(5)
          ->get();
      });
       return [
          'custom_pages' => $customPages,
          'categories'  => $categories
       ];
    }
}