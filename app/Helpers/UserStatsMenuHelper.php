<?php

namespace App\Helpers;

use App\Enums\Dashboard\PostOverviewTab;
use App\Enums\Dashboard\StatsPeriod;
use App\Enums\PostStatus;

class UserStatsMenuHelper
{
    /**
     * Build the grouped overview summary cards for the creator dashboard.
     *
     * @param  array<string, int>  $values
     * @return array<int, array{title: string, items: array<int, array<string, mixed>>}>
     */
    public static function getGroups(array $values = []): array
    {
        return [
            [
                'title' => 'statuses',
                'items' => self::statusItems($values),
            ],
            [
                'title' => 'stats',
                'items' => self::statItems($values),
            ],
        ];
    }

    /**
     * @param  array<string, int>  $values
     * @return array<int, array<string, mixed>>
     */
    private static function statusItems(array $values): array
    {
        return [
            self::item(
                label: 'Published',
                value: $values['total_published_posts'] ?? 0,
                icon: 'fas fa-check-circle',
                tone: 'bg-emerald-500/10 text-emerald-400',
                tab: PostOverviewTab::PUBLISHED,
                urlLabel: 'view my published',
            ),
            self::item(
                label: 'Pending review',
                value: $values['total_pending_posts'] ?? 0,
                icon: 'fas fa-clock',
                tone: 'bg-amber-500/10 text-amber-400',
                tab: PostOverviewTab::PENDING,
                urlLabel: 'view my pendings',
            ),
            self::item(
                label: 'Drafts',
                value: $values['total_draft_posts'] ?? 0,
                icon: 'fas fa-file',
                tone: 'bg-sky-500/10 text-sky-400',
                tab: PostOverviewTab::DRAFTS,
                urlLabel: 'view my drafts',
            ),
            self::item(
                label: 'Scheduled',
                value: $values['total_scheduled_posts'] ?? 0,
                icon: 'fas fa-clock',
                tone: 'bg-violet-500/10 text-violet-400',
                tab: PostOverviewTab::SCHEDULED,
                urlLabel: 'view my scheduled',
            ),
        ];
    }

    /**
     * @param  array<string, int>  $values
     * @return array<int, array<string, mixed>>
     */
    private static function statItems(array $values): array
    {
        return [
            self::item(
                label: 'Total post reactions',
                value: $values['total_likes'] ?? 0,
                icon: 'far fa-heart',
                tone: 'bg-rose-500/10 text-rose-400',
                action: StatsPeriod::ALL,
            ),
            self::item(
                label: 'Total post comments',
                value: $values['total_post_comments'] ?? 0,
                icon: 'far fa-comment',
                tone: 'bg-teal-500/10 text-teal-400',
                action: StatsPeriod::ALL,
            ),
            self::item(
                label: 'Total post views',
                value: $values['total_post_views'] ?? 0,
                icon: 'far fa-eye',
                tone: 'bg-indigo-500/10 text-indigo-400',
                action: StatsPeriod::ALL,
            ),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function item(
        string $label,
        int $value,
        string $icon,
        string $tone,
        ?PostOverviewTab $tab = null,
        ?StatsPeriod $action = null,
        ?string $urlLabel = null,
    ): array {
        return [
            'label' => $label,
            'value' => $value,
            'icon' => $icon,
            'tone' => $tone,
            'url' => $tab ? route('dashboard.index', ['tab' => $tab->value]) : null,
            'action' => $action ? route('dashboard.stats', ['period' => StatsPeriod::ALL->value]) : null,
            'url_label' => $tab && $value > 0 ? $urlLabel : null,
        ];
    }
}
