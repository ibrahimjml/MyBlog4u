<?php

namespace App\Notifications;

use App\Enums\NotificationType;
use App\Models\Report;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReportCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Report $report,
        protected User $reporter
    ) {}

    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if (config('broadcasting.enabled') === true) {
            $channels[] = 'broadcast';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('A new report has been submitted.')
            ->action('Review reports', url('/admin/reports'))
            ->line('Thank you for using our application!');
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
        $this->report->loadMissing('reportable');
        $typeLabel = strtolower($this->report->type_label);
        $title = e($this->report->reportable_title);
        $username = e($this->reporter->username);

        return [
            'user_id' => $this->reporter->id,
            'user_username' => $this->reporter->username,
            'report_id' => $this->report->id,
            'report_type' => $this->report->reportable_type,
            'report_type_label' => $this->report->type_label,
            'reportable_id' => $this->report->reportable_id,
            'reportable_title' => $this->report->reportable_title,
            'report_link' => $this->report->reportable_url,
            'type' => NotificationType::REPORT->value,
            'message' => "{$username} reported this {$typeLabel} <b>{$title}</b>",
        ];
    }
}
