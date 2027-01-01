<?php

return [
    'modules' => [
        'User' => [
            'permissions' => [
                'Access'            => 'Access the user management dashboard',
                'user.view'         => 'View user profiles and lists',
                'user.create'       => 'Create new users',
                'user.edit'         => 'Open user edit forms',
                'user.update'       => 'Save user profile changes',
                'user.delete'       => 'Delete users',
                'user.activate'     => 'Activate or deactivate user accounts',
                'user.block'        => 'Block or unblock users',
                'user.role'         => 'Assign roles to users',
                'user.updateImage'  => 'Update user profile avatars',
                'user.deleteSocial' => 'Unlink user social accounts',
            ],
        ],
        'Posts' => [
            'permissions' => [
                'post.view'    => 'View posts',
                'post.update'  => 'Edit existing posts',
                'post.feature' => 'Mark posts as featured',
                'post.delete'  => 'Delete posts',
            ],
        ],
        'Post Moderation' => [
            'permissions' => [
                'postmoderation.view'   => 'View post moderation page',
                'postmoderation.update' => 'Update post moderation rules',
            ],
        ],
        'Tags' => [
            'permissions' => [
                'tag.create'  => 'Create tags',
                'tag.view'    => 'View tags',
                'tag.update'  => 'Edit tags',
                'tag.delete'  => 'Delete tags',
                'tag.feature' => 'Toggle featured tags',
            ],
        ],
        'Categories' => [
            'permissions' => [
                'category.create'  => 'Create categories',
                'category.view'    => 'View categories',
                'category.update'  => 'Edit categories',
                'category.delete'  => 'Delete categories',
                'category.feature' => 'Toggle featured categories',
            ],
        ],
        'Comments' => [
            'permissions' => [
                'comment.view'   => 'View comments',
                'comment.edit'   => 'Edit comments',
                'comment.delete' => 'Delete comments',
            ],
        ],
        'Reports' => [
            'permissions' => [
                'report.view'   => 'View reports',
                'report.delete' => 'Delete reports',
                'report.status' => 'Update report status',
            ],
        ],
        'Roles' => [
            'permissions' => [
                'role.create' => 'Create roles',
                'role.view'   => 'View roles',
                'role.update' => 'Edit roles',
                'role.delete' => 'Delete roles',
            ],
        ],
        'Permissions' => [
            'permissions' => [
                'permission.create' => 'Create permissions',
                'permission.view'   => 'View permissions',
                'permission.update' => 'Edit permissions',
                'permission.delete' => 'Delete permissions',
            ],
        ],
        'Slides' => [
            'permissions' => [
                'slide.create' => 'Create slides',
                'slide.view'   => 'View slides',
                'slide.update' => 'Edit slides',
                'slide.delete' => 'Delete slides',
            ],
        ],
        'Notifications' => [
            'permissions' => [
                'notifications.view'   => 'View notifications',
                'notifications.update' => 'Mark notifications as read',
            ],
        ],
        'Ads' => [
            'permissions' => [
                'ad.create' => 'Create ads',
                'ad.view'   => 'View ads',
                'ad.update' => 'Edit ads',
                'ad.delete' => 'Delete ads',
            ],
        ],
        'Api Rate Limit' => [
            'permissions' => [
                'limit.view'   => 'View API rate limits',
                'limit.create' => 'Create API rate limits',
                'limit.update' => 'Edit API rate limits',
                'limit.delete' => 'Delete API rate limits',
            ],
        ],
        'Seo Tools' => [
            'permissions' => [
                'seo.view'   => 'View SEO settings',
                'seo.update' => 'Update SEO settings',
            ],
        ],
        'SMTP' => [
            'permissions' => [
                'smtp.view'   => 'View SMTP settings',
                'smtp.update' => 'Update SMTP settings',
            ],
        ],
        'Auth and Security' => [
            'permissions' => [
                'authsecurity.view'   => 'View authentication and security settings',
                'authsecurity.update' => 'Update authentication and security settings',
            ],
        ],
        'Maintenance' => [
            'permissions' => [
                'maintenance.view'   => 'View maintenance tools',
                'maintenance.update' => 'Run maintenance actions',
            ],
        ],
        'Custom Pages' => [
            'permissions' => [
                'custompage.view'   => 'View custom pages',
                'custompage.create' => 'Create custom pages',
                'custompage.update' => 'Edit custom pages',
                'custompage.delete' => 'Delete custom pages',
            ],
        ],
        'Backups' => [
            'permissions' => [
                'backup.view'     => 'View backups',
                'backup.download' => 'Download backups',
                'backup.delete'   => 'Delete backups',
            ],
        ],
        'Media Settings' => [
            'permissions' => [
                'media.view'   => 'View media settings',
                'media.update' => 'Update media settings',
            ],
        ],
        'Image Optimization' => [
            'permissions' => [
                'imageoptimization.view'   => 'View image optimization',
                'imageoptimization.update' => 'Update image optimization settings',
            ],
        ],
        'Web Scrpaing' => [
            'permissions' => [
                'scrap.view'             => 'View web scraping dashboard',
                'scrap.source.create'    => 'Create scraping sources',
                'scrap.source.update'    => 'Edit scraping sources',
                'scrap.source.delete'    => 'Delete scraping sources',
                'scrap.source.crawl'     => 'Run scraping source crawls',
                'scrap.post.delete'      => 'Delete scraped posts',
                'scrap.log.delete'       => 'Delete scraping logs',
            ],
        ],
        'Cron Scrap' => [
            'permissions' => [
                'cron.view'        => 'View scraping cron settings',
                'cron.update'      => 'Update scraping cron settings',
                'cron.token.update' => 'Regenerate scraping cron token',
                'cron.crawl.all'   => 'Force run all scraping crawls',
            ],
        ],
        'Google Analytics' => [
            'permissions' => [
                'analytics.view'   => 'View Google Analytics',
                'analytics.update' => 'Update Google Analytics settings',
            ],
        ],
        'Socials' => [
            'permissions' => [
                'social.view'   => 'Access to all Social providers',
                'social.update' => 'Permission to update social settings',
            ],
        ],
    ],
];
