<?php

namespace App\Helpers;

use App\Models\CustomPage;
use App\Queries\CustomPagesQuery;

class SearchListHelper
{
    /**
     * Return the built-in pages shown in the search suggestions.
     *
     * @return array<int, array{icon: string, name: string, path: ?string}>
     */
    public static function getPages(): array
    {
        $user = auth()->user();

        $pages = [
            [
                'icon' => 'fas fa-home', 
                'name' => 'Home feed', 
                'path' => route('home')
            ],
            [
                'icon' => 'fas fa-pen', 
                'name' => 'Write a post', 
                'path' => $user ? route('createpage') : route('login')
            ],
            [
                'icon' => 'fas fa-image', 
                'name' => 'Blog', 
                'path' => route('blog')
            ],
            [
                'icon' => 'fas fa-rss', 
                'name' => 'Latest News', 
                'path' => route('news')
            ],
            [
                'icon' => 'far fa-user', 
                'name' => 'Profile', 
                'path' => $user ? route('profile.home', $user->username) : route('login')
            ],
            [
                'icon' => 'fas fa-cog', 
                'name' => 'Settings', 
                'path' => $user ? route('info') : route('login')
            ],
        ];

        $pages[] = $user
            ? [
                'icon' => 'far fa-bookmark', 
                'name' => 'My Library', 
                'path' => route('library-list.index')
            ]
            : [
                'icon' => 'far fa-bookmark', 
                'name' => 'My Saved', 
                'path' => route('bookmarks')
            ];

        return $pages;
    }

    /**
     * Return the active custom pages shown in the search suggestions.
     *
     * @return array<int, array{icon: string, name: string, path: ?string}>
     */
    public static function getOthers(): array
    {
        $custom_pages = CustomPagesQuery::get()['custom_pages'];
        return $custom_pages
                ->map(fn (CustomPage $page): array => [
                    'icon' => 'fas fa-palette',
                    'name' => $page->title,
                    'path' => route('custom.page', $page->slug),
                ])
                ->all();
    }

    /**
     * Filter menu items by authentication and normalize their shape.
     *
     * @param  array<int, array{icon: string, name: string, path: ?string, requiresAuth: bool}>  $items
     * @return array<int, array{icon: string, name: string, path: ?string}>
     */
    private static function buildItems(array $items): array
    {
        $isAuthenticated = auth()->check();

        $visible = array_filter(
            $items,
            fn (array $item): bool => ! $item['requiresAuth'] || $isAuthenticated
        );

        return array_values(array_map(
            fn (array $item): array => [
                'icon' => $item['icon'],
                'name' => $item['name'],
                'path' => $item['path'],
            ],
            $visible
        ));
    }

    /**
     * Return the menu groups shown in the search list.
     *
     * @return array<int, array{title: string, items: array<int, array{icon: string, name: string, path: ?string}>}>
     */
    public static function getMenuGroups(): array
    {
        return [
            [
                'title' => 'Go To',
                'items' => self::getGoToItems(),
            ],
            [
                'title' => 'Actions',
                'items' => self::getActionItems(),
            ],
            [
                'title' => 'Settings',
                'items' => self::getSettingItems(),
            ],
        ];
    }

    /**
     * Return the "Go To" items shown in the search list.
     *
     * @return array<int, array{icon: string, name: string, path: ?string}>
     */
    public static function getGoToItems(): array
    {
        $user = auth()->user();

        return self::buildItems([
            [
                'icon' => 'far fa-user', 
                'name' => 'Go to profile page', 
                'path' => $user ? route('profile.home', $user->username) : null, 
                'requiresAuth' => true
            ],
            [
                'icon' => 'fas fa-tachometer-alt', 
                'name' => 'Go to my dashboard', 
                'path' => route('dashboard.index'), 
                'requiresAuth' => true
            ],
            [
                'icon' => 'fas fa-chart-line', 
                'name' => 'Go to my stats', 
                'path' => route('dashboard.stats'), 
                'requiresAuth' => true
            ],
            [
                'icon' => 'far fa-bookmark', 
                'name' => 'Go to my library', 
                'path' => route('library-list.index'), 
                'requiresAuth' => true
            ],
            [
                'icon' => 'fas fa-home', 
                'name' => 'Go to home page', 
                'path' => route('home'), 
                'requiresAuth' => false
            ],
            [
                'icon' => 'fas fa-image', 
                'name' => 'Go to blog page', 
                'path' => route('blog'), 
                'requiresAuth' => false
            ],
            [
                'icon' => 'fas fa-rss', 
                'name' => 'Go to news page', 
                'path' => route('news'), 
                'requiresAuth' => false
            ],
        ]);
    }

    /**
     * Return the "Actions" items shown in the search list.
     *
     * @return array<int, array{icon: string, name: string, path: ?string}>
     */
    public static function getActionItems(): array
    {
        return self::buildItems([
            [
                'icon' => 'fas fa-pen', 
                'name' => 'Edit bio', 
                'path' => route('info'), 
                'requiresAuth' => true
            ],
            [
                'icon' => 'fas fa-pen', 
                'name' => 'Create a new post', 
                'path' => route('createpage'), 
                'requiresAuth' => true
            ],
        ]);
    }

    /**
     * Return the "Settings" items shown in the search list.
     *
     * @return array<int, array{icon: string, name: string, path: ?string}>
     */
    public static function getSettingItems(): array
    {
        return self::buildItems([
            [
                'icon' => 'fas fa-id-card', 
                'name' => 'Profile info setting', 
                'path' => route('info'), 
                'requiresAuth' => true
            ],
            [
                'icon' => 'fas fa-cog',
                 'name' => 'Account setting', 
                 'path' => route('account'), 
                 'requiresAuth' => true
            ],
            [
                'icon' => 'fas fa-shield-alt', 
                'name' => 'Privacy setting',
                'path' => route('account.privacy'),
                'requiresAuth' => true
              ],
            [
                'icon' => 'fas fa-lock', 
                'name' => 'Twofactor setting', 
                'path' => route('two.factor.view'), 
                'requiresAuth' => true
            ],
            [
                'icon' => 'fas fa-desktop', 
                'name' => 'Active sessions setting', 
                'path' => route('active.sessions'), 
                'requiresAuth' => true
            ],
        ]);
    }
}
