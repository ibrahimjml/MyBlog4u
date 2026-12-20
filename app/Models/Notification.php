<?php

namespace App\Models;

use App\Enums\NotificationType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Cache;

class Notification extends DatabaseNotification
{
    use HasFactory;
    protected $casts = [
        'data' => 'array', 
    ];

    protected static function booted(): void
    {
        static::saved(fn (self $notification) => self::clearMenuCache($notification->notifiable_id));
        static::deleted(fn (self $notification) => self::clearMenuCache($notification->notifiable_id));
    }

    public static function cacheKeyFor(int|string $notifiableId): string
    {
        return 'notifications_menu_data:'.$notifiableId;
    }

    public static function clearMenuCache(int|string|null $notifiableId): void
    {
        if ($notifiableId === null) {
            return;
        }

        Cache::forget(self::cacheKeyFor($notifiableId));
    }

    public static function deleteAndClearCache(Builder $query): int
    {
        $notifiableIds = (clone $query)->pluck('notifiable_id')->unique();

        $deleted = $query->delete();

        $notifiableIds->each(fn ($notifiableId) => self::clearMenuCache($notifiableId));

        return $deleted;
    }

    public function getNotificationTypeAttribute(): ?NotificationType
    {
        $type = $this->data['type'] ?? null;
        return  NotificationType::from($type) ?? null;
    }
}
