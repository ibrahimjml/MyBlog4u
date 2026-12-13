<?php
namespace App\Services;

use App\Models\Category;
use App\Models\Hashtag;
use App\Models\Post;
use App\Models\User;
use App\Services\Sitemap\SitemapManager;
use Illuminate\Support\Facades\Cache;

class ClearCacheService
{
  public function clearPostCaches(Post $post)
  {
    $this->clearSitemapCaches();

    Cache::forget('active_hashtags');
    Cache::tags(["tag_posts_paginated","tag_posts_sliders"])->flush();

    Cache::tags(['category_posts_paginated','category_posts_sliders'])->flush();
    Cache::forget('categories');
    
    Cache::tags(["Not-following"])->flush();
    Cache::tags(['who_to_follow'])->flush();
    
    Cache::tags(["blog_posts_paginated"])->flush();

    Cache::tags(["post:{$post->id}:comments"])->flush();
        
    Cache::forget("post:{$post->id}:more_articles");

    Cache::forget("latest_blogs:except:{$post->id}");

    Cache::forget("home_feed_latest");
    Cache::tags(['trending_tags'])->flush();
    
    Cache::tags(["search_posts"])->flush();

    // clear user profile home|activities 
    Cache::tags(["profile_home:{$post->user_id}"])->flush();
    Cache::tags(["user_activities:{$post->user_id}"])->flush();
    // clear user dashboard posts
    Cache::tags(["user_posts:{$post->user_id}"])->flush();

    $this->clearBookmarkListCaches();
  }
  public function clearTagsCaches(Hashtag $hashtag)
  {
    $this->clearSitemapCaches();
    Cache::tags(["tag_posts_paginated",'tags_results',"tag_posts_sliders"])->flush();
    Cache::tags(['trending_tags'])->flush();
    Cache::forget('active_hashtags');
  }

  public function clearCategoriesCaches(Category $category)
  {
     $this->clearSitemapCaches();
     Cache::tags(['category_posts_paginated','categories_type_results','category_posts_sliders'])->flush();
     Cache::forget('categories');
  }
  
  public function clearUserCaches()
  {
     Cache::tags(['users_results'])->flush();

     Cache::tags(["post_comments"])->flush();
     Cache::forget('home_feed_latest');
     Cache::tags(['trending_tags'])->flush();

     $this->clearBookmarkListCaches();

     $this->clearSitemapCaches();
  }

  public function clearUserConnectionsCaches(User $user): void
  {
     Cache::tags(["user_connections:{$user->id}"])->flush();
     $this->clearUserActivitiesCaches($user);
  }

  public function clearUserActivitiesCaches(User $user): void
  {
     Cache::tags(["user_activities:{$user->id}"])->flush();
  }

  public function clearBookmarkListCaches(?int $userId = null, ?int $listId = null): void
  {
     if ($userId !== null) {
        Cache::tags(["bookmark_lists:user:{$userId}"])->flush();
     }

     if ($listId !== null) {
        Cache::tags(["bookmark_lists:list:{$listId}"])->flush();
     }

     Cache::tags(['bookmark_lists'])->flush();
  }

  public function clearPublicContentCaches()
  {
     Cache::tags([
       'blog_posts_paginated',
       'search_posts',
       'tag_posts_paginated',
       'tag_posts_sliders',
       'category_posts_paginated',
       'category_posts_sliders',
       'latest_blogs',
       'more_articles',
       'who_to_follow',
       'trending_tags',
       'bookmark_lists',
     ])->flush();

     Cache::forget('active_hashtags');
     Cache::forget('categories');
     Cache::forget('featuredPosts');
     Cache::forget('home_feed_latest');

     $this->clearSitemapCaches();
  }

  public function clearScrapedDataNews()
  {
    collect(['latest-news','latest-sources'])->each(fn ($key) => Cache::forget($key));
    Cache::tags(['news_paginated','news_type_results'])->flush();
  }

  /** Clear every cached sitemap URL after model changes. */
  public function clearSitemapCaches(): void
  {
    $prefix = (string) config('sitemap.cache.key', 'sitemap.');

    foreach (SitemapManager::getKeys() as $key) {
      foreach (SitemapManager::allowedExtensions() as $extension) {
        Cache::forget($prefix . $key . '.' . $extension);
      }
    }
  }
}
