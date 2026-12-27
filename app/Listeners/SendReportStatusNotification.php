<?php

namespace App\Listeners;

use App\Events\ReportStatusUpdateEvent;
use App\Notifications\ReportStatusNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendReportStatusNotification implements ShouldQueue
{
    public function handle(ReportStatusUpdateEvent $event): void
    {
        $reporter = $event->report->reporter;

        if ($reporter) {
            $reporter->notify(new ReportStatusNotification($event->report));
        }
    }
}
