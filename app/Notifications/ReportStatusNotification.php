<?php

namespace App\Notifications;

use App\Enums\NotificationType;
use App\Enums\ReportStatus;
use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReportStatusNotification extends Notification
{
    use Queueable;

    public function __construct(protected Report $report) {}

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
            ->line('Your report status has been updated.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    public function toArray(object $notifiable): array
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
        $title = e($this->report->reportable_title);

        return [
            'report_id' => $this->report->id,
            'report_type' => $this->report->reportable_type,
            'report_type_label' => $this->report->type_label,
            'reportable_id' => $this->report->reportable_id,
            'reportable_title' => $this->report->reportable_title,
            'report_link' => $this->report->reportable_url,
            'status' => $this->report->status->value,
            'type' => NotificationType::REPORT->value,
            'message' => match ($this->report->status) {
                ReportStatus::Pending => "Your report on {$title} will be reviewed shortly status ".ReportStatus::Pending->value.'.',
                ReportStatus::Reviewed => "Action has been taken on your report for '{$title}'.",
                ReportStatus::Rejected => "Your report didn't meet the criteria for '{$title}'.",
            },
        ];
    }
}
