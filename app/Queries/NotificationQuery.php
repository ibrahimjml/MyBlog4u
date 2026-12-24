<?php

namespace App\Queries;

use App\Enums\NotificationType;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

class NotificationQuery
{
    private const MENU_LIMIT = 10;  // notification menu header
    private const PER_PAGE = 8;     // my notification dashboard

    /**
     * Return the latest notifications and unread count for the global header menu.
     *
     * @return array<string, mixed>
     */
    public static function getLimit(?User $user): array
    {
        if ($user === null) {
            return self::emptyMenuData();
        }

        return Cache::rememberForever(Notification::cacheKeyFor($user->getKey()), function () use ($user) {
            $notifications = $user->notifications()->limit(self::MENU_LIMIT)->get();

            return [
                'notifications' => self::mapNotifications($notifications),
                'unreadNotificationsCount' => $user->notifications()->whereNull('read_at')->count(),
                'filters' => NotificationType::filterOptions(),
            ];
        });
    }

    /**
     * Return all notifications for the given user with optional type filtration.
     */
    public static function getAll(?User $user, ?string $type = null, int $perPage = self::PER_PAGE): LengthAwarePaginator
    {
        $pageName = 'notifications_page';

        if ($user === null) {
            return new \Illuminate\Pagination\LengthAwarePaginator([], 0, $perPage, 1, [
                'path' => request()->url(),
                'pageName' => $pageName,
            ]);
        }

        $type = $type === 'all' ? null : $type;

        $notifications = $user->notifications()
            ->when($type !== null, fn ($query) => $query->where('data->type', $type))
            ->paginate($perPage, ['*'], $pageName);

        $users = self::resolveUsers($notifications->getCollection());

        $notifications->through(
            fn (DatabaseNotification $notification): array => self::mapNotification($notification, $users, $user)
        );

        return $notifications;
    }

    /**
     * Map a single notification into the view model used by the notification component.
     *
     * @return array<string, mixed>
     */
    public static function mapNotification(
        DatabaseNotification $notification,
        ?Collection $users = null,
        ?User $viewer = null
    ): array {
        $data = (array) ($notification->data ?? []);
        $type = (string) ($data['type'] ?? '');
        $username = self::extractUsername($data);

        $user = $users !== null
            ? $users->get($username)
            : ($username !== null ? User::query()->where('username', $username)->first() : null);

        $viewer ??= auth()->user();
        $notificationType = NotificationType::tryFrom($type);
        $followRequest = $type === NotificationType::FOLLOW->value
            && ($data['status'] ?? null) === 'private'
            && ! empty($data['follower_id']);

        return [
            'id'                => $notification->id,
            'type'              => $type,
            'type_label'        => $notificationType?->label() ?? ucfirst($type),
            'type_icon'         => $notificationType?->icon() ?? 'fas fa-bell',
            'message'           => (string) ($data['message'] ?? ''),
            'url'               => Route::has('notifications.read') 
                                        ? route('notifications.read', $notification->id) 
                                        : null,
            'delete_url'        => Route::has('notifications.delete') 
                                         ? route('notifications.delete', $notification->id) 
                                         : null,
            'username'          => $username,
            'has_user'          => $user !== null,
            'profile_url'       => $user !== null 
                                      ? route('profile.home', $username) 
                                      : null,
            'avatar'            => $user?->avatar_url ?? asset('storage/avatars/default.jpg'),
            'avatar_version'    => $user?->updated_at?->timestamp ?? time(),
            'is_unread'         => $notification->read_at === null,
            'created_at_human'  => $notification->created_at?->diffForHumans() ?? '',
            'can_accept_follow' => $followRequest && $viewer !== null && ! $viewer->is_admin,
            'follower_id'       => $data['follower_id'] ?? null,
        ];
    }

    /**
     * Map a collection of notifications using a single user lookup query.
     *
     * @return \Illuminate\Support\Collection<int, array<string, mixed>>
     */
    public static function mapNotifications(Collection $notifications, ?User $viewer = null): Collection
    {
        $users = self::resolveUsers($notifications);

        return $notifications->map(
            fn (DatabaseNotification $notification): array => self::mapNotification($notification, $users, $viewer)
        )->values();
    }

    private static function resolveUsers(Collection $notifications): Collection
    {
        $usernames = $notifications
            ->map(fn (DatabaseNotification $notification) => self::extractUsername((array) ($notification->data ?? [])))
            ->filter()
            ->unique()
            ->values();

        if ($usernames->isEmpty()) {
            return collect();
        }

        return User::query()
            ->whereIn('username', $usernames)
            ->get()
            ->keyBy('username');
    }

    private static function extractUsername(array $data): ?string
    {
        foreach ($data as $key => $value) {
            if (str_contains((string) $key, 'username') && ! empty($value)) {
                return (string) $value;
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private static function emptyMenuData(): array
    {
        return [
            'notifications' => collect(),
            'unreadNotificationsCount' => 0,
            'filters' => NotificationType::filterOptions(),
        ];
    }
}
