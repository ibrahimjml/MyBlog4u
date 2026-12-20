<?php

namespace App\Queries;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class NotificationQuery
{

    /**
     * Return the notification menu view data for the given user.
     *
     * @param  \App\Models\User|null  $user
     * @return array<string, mixed>
     */
    public static function getMenuData(?User $user): array
    {
        if ($user === null) {
            return [
                'users' => collect(),
                'notifications' => collect(),
                'unreadNotificationsCount' => 0,
            ];
        }

        return Cache::rememberForever(Notification::cacheKeyFor($user->getKey()), function () use ($user) {
            $notifications = $user->notifications()->get();

            $usernames = $notifications
                ->pluck('data')
                ->flatMap(fn ($data) => collect($data)->filter(
                    fn ($value, $key): bool => str_contains((string) $key, 'username')
                ))
                ->unique()
                ->values();

            return [
                'users' => User::query()->whereIn('username', $usernames)->get()->keyBy('username'),
                'notifications' => $notifications,
                'unreadNotificationsCount' => $notifications->whereNull('read_at')->count(),
            ];
        });
    }

}
