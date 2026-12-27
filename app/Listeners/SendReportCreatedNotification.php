<?php

namespace App\Listeners;

use App\Enums\NotificationType;
use App\Events\ReportCreatedEvent;
use App\Models\User;
use App\Notifications\ReportCreatedNotification;
use App\Notifications\ReportStatusNotification;
use App\Traits\AdminNotificationGate;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendReportCreatedNotification implements ShouldQueue
{
    use AdminNotificationGate;

    public function handle(ReportCreatedEvent $event): void
    {
        $report = $event->report->loadMissing(['reporter', 'reportable']);
        $reporter = $report->reporter;

        if (! $reporter) {
            return;
        }

        User::where('is_admin', true)->get()->each(function (User $admin) use ($report): void {
            if ($this->allow($admin, NotificationType::REPORT)) {
                $admin->notify(new ReportCreatedNotification($report, $report->reporter));
            }
        });

        $reporter->notify(new ReportStatusNotification($report));
    }
}
