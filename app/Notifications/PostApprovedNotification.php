<?php

namespace App\Notifications;

use App\Enums\NotificationType;
use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PostApprovedNotification extends Notification
{
    use Queueable;

    public function __construct(private Post $post) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if (config('broadcasting.enabled') === true) {
            $channels[] = 'broadcast';
        }

        return $channels;
    }

    public function toDatabase(object $notifiable): array
    {
        return $this->payload();
    }

    public function toBroadcast(object $notifiable): array
    {
        return $this->payload();
    }

    private function payload(): array
    {
        return [
            'post_id' => $this->post->id,
            'post_link' => $this->post->slug,
            'message' => "Your post '{$this->post->title}' has been approved and is now published.",
            'type' => NotificationType::POSTAPPROVED->value,
        ];
    }
}
