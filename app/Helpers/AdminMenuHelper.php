<?php

namespace App\Helpers;

use Closure;

class AdminMenuHelper
{
    /**
     * Build the admin sidebar menu groups, filtered by the current user's permissions.
     *
     * @return array<int, array{title: string, items: array<int, array<string, mixed>>}>
     */
    public static function getMenuGroups(): array
    {
        $groups = [];

        foreach (self::menuDefinition() as $group) {
            $items = self::buildItems($group['items']);

            if ($items === []) {
                continue;
            }

            $groups[] = [
                'title' => $group['title'],
                'items' => $items,
            ];
        }

        return $groups;
    }

    /**
     * Return the admin dashboard stat cards, filtered by the current user's permissions.
     *
     * @param  array<string, int>  $values
     * @return array<int, array{key: string, label: string, icon: string, color: string, permission: ?string, value: int}>
     */
    public static function getStats(array $values = []): array
    {
        $user = auth()->user();
        $stats = [];

        foreach (self::statDefinition() as $stat) {
            if (! self::can($stat['permission'], $user)) {
                continue;
            }

            $stats[] = [
                'key'        => $stat['key'],
                'label'      => $stat['label'],
                'icon'       => $stat['icon'],
                'color'      => $stat['color'],
                'permission' => $stat['permission'],
                'value'      => $values[$stat['key']] ?? 0,
            ];
        }

        return $stats;
    }

    /**
     * @return array<int, array{title: string, items: array<int, array{label: string, icon: string, url: string, route: string, permission: ?string, active: bool}>}>
     */
    private static function menuDefinition(): array
    {
        return [
            [
                'title' => 'Overview',
                'items' => self::getOverviewItems()
            ],
            [
                'title' => 'Content Management',
                'items' => self::getContentManagementItems(),
            ],
            [
                'title' => 'Users and Privileges',
                'items' => self::getPrivilegesItems()
            ],
            [
                'title' => 'Monetization',
                'items' => self::getMonetizationItems()
            ],
            [
                'title' => 'Automation',
                'items' => self::getAutomationItems()
            ],
            [
                'title' => 'System Settings',
                'items' => self::getSystemSettingItems()
            ],
            [
                'title' => 'Optimization',
                'items' => self::getOptimizationItems()
            ],
            [
                'title' => 'Site',
                'items' => self::getSiteItems()
            ],
        ];
    }

    private static function getOverviewItems()
    {
       return [
           self::item('Dashboard', 'fas fa-home', 'admin.panel', 'Access'),
           self::item('Notifications', 'fas fa-bell', 'admin.notifications.index', 'notifications.view', [
                        'badge' => fn ($user) => $user?->unreadNotifications()->count() ?? 0,
                    ]),
       ];
    }
    
    private static function getContentManagementItems()
    {
        return [
             self::item('Posts', 'fas fa-image', 'admin.posts.page', 'post.view'),
             self::item('Post Moderation', 'fas fa-shield-alt', 'admin.posts.moderation.index', 'postmoderation.view'),
             self::item('Tags', 'fas fa-tag', 'admin.tags.index', 'tag.view'),
             self::item('Categories', 'fas fa-list', 'admin.categories.index', 'category.view'),
             self::dropdown('Reports', 'fas fa-file-alt', 'admin.reports.*', [
                 self::item('Post Reports', 'fas fa-file-alt', 'admin.reports.posts.index', 'postreport.view'),
                 self::item('Profile Reports', 'fas fa-file-alt', 'admin.reports.profiles.index', 'profilereport.view'),
                 self::item('Comments Reports', 'fas fa-file-alt', 'admin.reports.comments.index', 'commentreport.view'),
             ]),
             self::item('Featured', 'fas fa-star', 'admin.posts.featured.page', 'post.view'),
             self::item('Slides', 'fas fa-image', 'admin.slides.index', 'slide.view'),
             self::item('Custom pages', 'fas fa-file-alt', 'admin.custom-pages.index', 'custompage.view'),
        ];
    }
    
    private static function getPrivilegesItems()
    {
        return [
           self::item('Users', 'fas fa-user', 'admin.users.page', 'user.view'),
           self::item('Roles', 'fas fa-user-tag', 'admin.roles.index', 'role.view'),
           self::item('Permissions', 'fas fa-key', 'admin.permissions.index', 'permission.view'),
        ];
    }
    
    private static function getMonetizationItems()
    {
        return [
          self::item('Ad Placements', 'fas fa-ad', 'admin.ads.index', 'ad.view'),
        ];
    }
    
    private static function getAutomationItems()
    {
       return [
             self::item('Web Scraping', 'fas fa-spider', 'admin.scraping.index', 'scrap.view'),
             self::item('Cron Scrap', 'fas fa-clock', 'admin.scraping.setting.index', 'cron.view'),
       ];
    }
    
    private static function getSystemSettingItems()
    {
       return [
            self::item('API Rate Limits', 'fas fa-rocket', 'admin.api-limits.index', 'limit.view'),
            self::item('Auth & Security', 'fas fa-shield-alt', 'admin.settings.auth.index', 'authsecurity.view'),
            self::item('Media Setting', 'fas fa-image', 'admin.settings.media.index', 'media.view'),
            self::item('smtp mail', 'fas fa-envelope', 'admin.settings.smtp', 'smtp.view'),
            self::item('Backups', 'fas fa-database', 'admin.settings.backup.view', 'backup.view'),
            self::item('Notification settings', 'fas fa-bell', 'admin.settings.notification.view', 'notifications.view'),
            self::item('Google Analytics', 'fas fa-signal', 'admin.analytics.index', 'analytics.view'),
                
       ];
    }
    
    private static function getOptimizationItems()
    {
       return [
            self::item('Image Optimization', 'fas fa-image', 'admin.optimize.image.optimization', 'imageoptimization.view'),
            self::item('SEO Tools', 'fas fa-search', 'admin.seo.index', 'seo.view'),
            self::item('Maintenance', 'fas fa-cogs', 'admin.optimize.maintenance', 'maintenance.view'),
                
       ];
    }
    
    private static function getSiteItems()
    {
        return [
            self::item('View Site', 'fas fa-globe', 'home'),
                [
                    'label'      => 'Log out',
                    'icon'       => 'fas fa-sign-out-alt',
                    'url'        => route('logout'),
                    'route'      => 'logout',
                    'permission' => null,
                    'active'   => false,
                    'method'   => 'POST',
                    'form_id'  => 'logoutAdmin',
                ],
            ];
    }
    /**
     * @return array<int, array{key: string, label: string, icon: string, color: string, permission: string}>
     */
    private static function statDefinition(): array
    {
        return [
            [
                'key'        => 'post', 
                'label'      => 'Posts', 
                'icon'       => 'far fa-image', 
                'color'      => 'bg-yellow-500', 
                'permission' => 'post.view'
            ],
            [
                'key'        => 'likes', 
                'label'      => 'Likes', 
                'icon'       => 'far fa-heart', 
                'color'      => 'bg-red-500', 
                'permission' => 'post.view'
            ],
            [
                'key'        => 'comments', 
                'label'      => 'Comments', 
                'icon'       => 'far fa-comment', 
                'color'      => 'bg-green-500', 
                'permission' => 'post.view'
            ],
            [
                'key'        => 'hashtags', 
                'label'      => 'Tags', 
                'icon'       => 'fas fa-tag', 
                'color'      => 'bg-blue-500', 
                'permission' => 'tag.view'
            ],
            [
                'key'        => 'categories', 
                'label'      => 'Categories', 
                'icon'       => 'fas fa-list', 
                'color'      => 'bg-blue-500', 
                'permission' => 'category.view'
            ],
            [
                'key'        => 'postreports', 
                'label'      => 'Post Reports', 
                'icon'       => 'fas fa-file-alt', 
                'color'      => 'bg-yellow-500', 
                'permission' => 'postreport.view'
            ],
            [
                'key'        => 'commentreports', 
                'label'      => 'Comment Reports', 
                'icon'       => 'fas fa-file-alt', 
                'color'      => 'bg-green-500', 
                'permission' => 'commentreport.view'
            ],
            [
                'key'        => 'profilereports', 
                'label'      => 'Profile Reports', 
                'icon'       => 'fas fa-file-alt', 
                'color'      => 'bg-blue-500', 
                'permission' => 'profilereport.view'
            ],
            [
                'key'        => 'user', 
                'label'      => 'Users', 
                'icon'       => 'far fa-user', 
                'color'      => 'bg-gray-500', 
                'permission' => 'user.view'
            ],
            [
                'key'        => 'blocked', 
                'label'      => 'Blocked', 
                'icon'       => 'fa fa-ban', 
                'color'      => 'bg-yellow-500', 
                'permission' => 'user.view'
            ]
        ];
    }

    /**
     * @param  array<string, mixed>  $extra
     * @return array<string, mixed>
     */
    private static function item(
        string $label, 
        string $icon, 
        string $routeName, 
        ?string $permission = null,
         array $extra = []): array
    {
        return array_merge([
            'label'      => $label,
            'icon'       => $icon,
            'url'        => route($routeName),
            'route'      => $routeName,
            'permission' => $permission,
            'active'     => request()->routeIs($routeName),
        ], $extra);
    }

    /**
     * @param  array<int, array<string, mixed>>  $children
     * @return array<string, mixed>
     */
    private static function dropdown(
        string $label, 
        string $icon, 
        string $activePattern, 
        array $children): array
    {
        return [
            'label'      => $label,
            'icon'       => $icon,
            'url'        => null,
            'route'      => null,
            'permission' => null,
            'active'     => request()->routeIs($activePattern),
            'children'   => $children,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    private static function buildItems(array $items): array
    {
        $user = auth()->user();
        $visible = [];

        foreach ($items as $item) {
            if (! self::can($item['permission'] ?? null, $user)) {
                continue;
            }

            if (($item['badge'] ?? null) instanceof Closure) {
                $item['badge'] = $item['badge']($user);
            }

            if (! empty($item['children'])) {
                $children = self::buildItems($item['children']);

                if ($children === []) {
                    continue;
                }

                $item['children'] = $children;
            }

            $visible[] = $item;
        }

        return $visible;
    }

    private static function can(?string $permission, mixed $user): bool
    {
        if ($permission === null) {
            return true;
        }

        return $user !== null
            && method_exists($user, 'hasPermission')
            && $user->hasPermission($permission);
    }
}
