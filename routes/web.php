<?php

use App\Http\Controllers\Admin\CustomPageController;
use App\Http\Controllers\Admin\Scraping\ScrapSettingController;
use App\Http\Controllers\BookmarkListController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HashtagController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReportCommentController;
use App\Http\Controllers\ReportPostController;
use App\Http\Controllers\ReportProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TinyMCEController;
use App\Http\Controllers\User\AccountSettingController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\InfoSettingController;
use App\Http\Controllers\User\LibraryController;
use App\Http\Controllers\User\PinController;
use App\Http\Controllers\User\PrivacySettingController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\QrcodeController;
use App\Http\Controllers\User\SessionsSettingController;
use App\Http\Controllers\User\TrustedDeviceController;
use App\Http\Controllers\User\TwoFactorSettingController;
use App\Http\Controllers\User\UserFollowingController;
use App\Http\Controllers\User\UserListController;
use App\Http\Middleware\CheckIfBlocked;
use App\Services\Sitemap\SitemapManager;
use Illuminate\Support\Facades\Route;

/*======================== Home Feed ========================*/
Route::get('/', HomeController::class)->name('home');
/*======================== Sitemap(xml,rss) ========================*/
Route::get('/{key}.{extension}', SitemapController::class)
    ->where('key', '^' . collect(SitemapManager::getKeys())
        ->map(fn (string $key) => '(?:'.preg_quote($key, '/').')')->implode('|').'$')
    ->whereIn('extension', SitemapManager::allowedExtensions())
    ->name('public.sitemap.index');

Route::controller(PostController::class)
    ->middleware(CheckIfBlocked::class)
    ->group(function () {
/*======================== Image Preview(og graph, main cover) ========================*/
Route::get('/post/{type}/{post:slug}.png', 'generateCover')
    ->whereIn('type', ['cover', 'og'])
    ->name('posts.cover');
/*======================== Blog Feed ========================*/
Route::get('/blog', 'blogpost')->name('blog');
Route::get('/post/{post:slug}', 'viewPost')->name('single.post');
Route::get('/createpage', 'createpage')->name('createpage');
Route::post('/create', 'create')->name('create');
Route::get('/post/edit/{slug}', 'editpost')
   ->middleware('password.confirm')
   ->name('edit.post');
Route::put('/post/update/{slug}', 'update')
    ->middleware('password.confirm')
    ->name('update.post');
Route::put('/post/{slug}/status', 'toggleStatus')
    ->middleware('password.confirm')
    ->name('toggle.post.status');
Route::delete('/post/{slug}', 'delete')
   ->middleware('password.confirm')
   ->name('delete.post');
Route::post('/post/{slug}/restore', 'restore')
   ->name('restore.post');
});
/*======================== Hashtag ========================*/
Route::get('/hashtag/{hashtag:name}', HashtagController::class)->name('viewhashtag');
/*======================== Category ========================*/
Route::get('/category/{category:name}', CategoryController::class)->name('viewcategory');
/*======================== Scraped News ========================*/
Route::get('/discover-news', NewsController::class)->name('news');
/*======================== Global Cron to Scrap News ========================*/
Route::get('/scraping/cron/{token}', [ScrapSettingController::class, 'cronRun'])->name('cron.run');
/*======================== Custom Pages ========================*/
Route::get('/c/{page:slug}', [CustomPageController::class, 'show'])->name('custom.page');


/*======================== Rich Editor ========================*/
Route::middleware(['auth', 'verified', CheckIfBlocked::class])->group(function () {
    Route::post('/upload-image', [TinyMCEController::class, 'uploadImage'])
        ->middleware('throttle:10,1')
        ->name('tinymce.upload');
    Route::post('/image-delete', [TinyMCEController::class, 'deleteImage'])
        ->middleware('throttle:60,1')
        ->name('tinymce.delete');
});
/*======================== User Dashboard ========================*/
Route::controller(DashboardController::class)
    ->prefix('dashboard')
    ->name('dashboard.')->group(function () {
        Route::get('/', 'overview')->name('index');
        Route::get('/posts/{post:slug}/stats', 'postStats')->name('post.stats');
        Route::get('/stats', 'stats')->name('stats');
        Route::get('/followers', 'followers')->name('followers');
        Route::get('/notifications', 'notifications')->name('notifications');
        Route::get('/pending-followers', 'pending_followers')->name('pending.followers');
        Route::get('/followings', 'followings')->name('followings');
    });
/*======================== Library ========================*/
Route::controller(LibraryController::class)
   ->prefix('dashboard')
   ->as('library-list.')
   ->middleware(['auth', 'verified', CheckIfBlocked::class])
   ->group(function(){
Route::get('library', 'index')
    ->name('index');
Route::get('library/{list}', 'show')
    ->name('show');
Route::patch('{list}', 'update')->name('update');
Route::delete('{list}', 'destroy')->name('destroy');
Route::delete('{list}/posts', 'clear')->name('clear');
Route::delete('{list}/posts/{post:slug}', 'removePost')
     ->scopeBindings()
     ->name('posts.remove');
Route::put('{list}/posts/{post:slug}/note', 'updateNote')
     ->scopeBindings()
     ->name('posts.note');
});    

/*======================== User Profile ========================*/
Route::controller(ProfileController::class)
    ->prefix('/@{user:username}')
    ->name('profile.')
    ->group(function () {

        Route::get('/', 'Home')->name('home');
        Route::get('activity', 'activity')->name('activity');
        Route::get('/about', 'aboutme')->name('aboutme');
        Route::get('lists', 'lists')->name('lists');
        Route::get('list/{listSlug}', 'bookmarkList')->name('list');

    });
/*======================== User Connections(following,followers) ========================*/
Route::controller(UserFollowingController::class)
    ->prefix('/@{user:username}')
    ->name('profile.')
    ->group(function () {
        Route::get('following', 'following')->name('following');
        Route::get('followers', 'followers')->name('followers');
});
/*======================== User Settings ========================*/
Route::prefix('settings')
    ->middleware('password.confirm')
    ->group(function () {

Route::controller(InfoSettingController::class)
    ->group(function () {
        Route::get('info', 'profile_info')->name('info');
        Route::put('info', 'update_info')->name('update.info');
        Route::delete('delete/avatar', 'delete_avatar')->name('avatar.destroy');
        Route::delete('delete/cover', 'delete_cover')->name('cover.destroy');
        Route::delete('delete/custom-link/{id}', 'destroy_link')->name('destroy.customlink');
});
/*======================== User Account Management ========================*/
Route::controller(AccountSettingController::class)
    ->group(function () {
        Route::get('account', 'profile_account')->name('account');
        Route::put('account', 'update_account')->name('update.account');
        Route::delete('account-delete', 'deleteaccount')->name('account.delete');
});
/*======================== User Privacy Management ========================*/
Route::controller(PrivacySettingController::class)
    ->group(function () {
        Route::get('privacy', 'account_privacy')->name('account.privacy');
        Route::post('privacy', 'profile_visibility')->name('profile.visibility');
        Route::post('privacy/following-list', 'following_list_visibility')->name('privacy.following-list');
});
/*======================== User Active Sessions Management ========================*/
Route::controller(SessionsSettingController::class)
    ->group(function () {
        Route::get('sessions', 'active_sessions')->name('active.sessions');
        Route::delete('sessions/{activeSession}', 'logout_session')->name('active.sessions.destroy');
    });

/*======================== User Two Factor Management ========================*/
Route::controller(TwoFactorSettingController::class)
    ->group(function () {
        Route::get('security', 'two_factor_view')->name('two.factor.view');
        Route::post('/enable-2fa', 'enable2fa')->name('enable.2fa');
        Route::post('/confirm-2fa', 'confirmTwofactor')->name('confirm.2fa');
        Route::put('/disable-2fa', 'disable2fa')->name('disable.2fa');
        Route::get('/download-recovery-codes', 'downloadRecoveryCodes')->name('download.recovery.codes');
        Route::put('/regenerate-recovery-codes', 'regenerate')->name('regenerate.recovery.codes');
    });
/*======================== User Trusted Devices Management ========================*/
Route::controller(TrustedDeviceController::class)
    ->prefix('trusted-devices')
    ->as('trusted-devices.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::delete('{device}', 'destroy')->name('destroy');
        Route::delete('/', 'destroyAll')->name('destroy-all');
    });
});
/*======================== User Profile Qrcode ========================*/
Route::get('/qr-code', QrcodeController::class)->name('qr-code.image');
/*======================== User Profile Toggle Pin/Unpin ========================*/
Route::post('/toggle/{post}/pin', [PinController::class, 'togglePin'])->name('toggle.pin');
Route::controller(PublicController::class)
    ->group(function () {
/*======================== Toggle Like ========================*/
Route::post('/post/{post}/like', 'like');
/*======================== Follow ========================*/
Route::post('/user/{user}/togglefollow', 'toggleFollow')->name('toggle.follow');
Route::post('/follow-request/accept/{follower}', 'accept')->name('follow.accept');
Route::delete('/follow-request/reject/{follower}', 'reject')->name('follow.reject');
Route::delete('/follower/remove/{follower}', 'removeFollower')->name('follower.remove');
Route::post('/following/unfollow/{user}', 'unfollow')->name('following.unfollow');
/*======================== Bookmark Save for(guest,auth) ========================*/
Route::post('/saved-post', 'save')->name('saved-post');
/*======================== Bookmarks(guest) ========================*/
Route::get('/bookmarks', 'getsavedposts')->name('bookmarks');
});
/*======================== Ajax User Lists ========================*/
Route::controller(BookmarkListController::class)
    ->prefix('bookmark-lists')
    ->name('bookmark-lists.')
    ->middleware(['auth', 'verified', CheckIfBlocked::class])
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::post('sync', 'sync')->name('sync');
    });
/*======================== Save User Lists ========================*/
Route::controller(UserListController::class)
    ->prefix('user-list')
    ->name('user-list.')
    ->middleware(['auth', 'verified', CheckIfBlocked::class])
    ->group(function () {
        Route::post('{listUuid}/save', 'store')->name('save')->whereUuid('listUuid');
        Route::delete('{listUuid}/save', 'destroy')->name('unsave')->whereUuid('listUuid');
    });
/*======================== Global Search with Recent ========================*/
Route::controller(SearchController::class)
    ->prefix('search')
    ->group(function () {
        Route::get('/', 'search')->name('blog.search')->middleware('throttle:180,1');
        Route::get('/suggestions', 'suggestions')->name('search.suggestions')->middleware('throttle:60,1');
        Route::post('/log', 'log')->name('search.log')->middleware(['auth', 'throttle:60,1']);
        Route::delete('/history', 'clear')->name('search.history.clear')->middleware(['auth', 'throttle:10,1']);
    });
/*======================== Comments ========================*/
Route::controller(CommentController::class)
    ->group(function () {
Route::get('/posts/{post}/comments', 'loadMore')->name('posts.comments.load');
Route::post('/comment/{post}', 'createComment')->name('comment.create');
Route::post('/reply/{comment}', 'reply')->name('comment.reply');
Route::put('/comment/edit/{comment}', 'editComment')->name('edit.comment');
Route::delete('/comment/{comment}', 'deleteComment')->name('delete.comment');
/*======================== User Mentions ========================*/
Route::get('/users/search', 'search_mentioned')->name('comment.users.search');
});
/*======================== Reports ========================*/
Route::prefix('/reports')->group(function () {
    Route::post('/post/{post}', [ReportPostController::class, 'report_post'])->name('post.report');
    Route::post('/profile/{user:username}', [ReportProfileController::class, 'report_profile'])->name('profile.report');
    Route::post('/comment/{comment}', [ReportCommentController::class, 'report_comment'])->name('comment.report');
});

/*======================== Notifications ========================*/
Route::controller(NotificationController::class)
    ->group(function () {
Route::get('/notifications/{id}/read', 'markasread')->name('notifications.read');
Route::get('/notifications/read/all', 'markallasread')->name('notifications.readall');
Route::delete('/notifications/{id}/delete', 'delete')->name('notifications.delete');
Route::delete('/notifications/deleteAll', 'deleteAll')->name('notifications.deleteAll');
Route::get('/notification/render/{notification}', 'render')->name('render');
});