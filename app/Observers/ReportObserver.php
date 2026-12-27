<?php

namespace App\Observers;

use App\Events\ReportCreatedEvent;
use App\Models\Notification;
use App\Models\Post;
use App\Models\Report;
use App\Notifications\ReportCreatedNotification;

class ReportObserver
{
    public function created(Report $report): void
    {
        $reportable = $report->reportable;

        if ($reportable instanceof Post) {
            $reportable->report_count = (int) $reportable->report_count + 1;
            $reportable->is_reported = true;
            $reportable->save();
        }

        event(new ReportCreatedEvent($report));
    }

    public function deleted(Report $report): void
    {
        $reportable = $report->reportable;

        if ($reportable instanceof Post) {
            $reportable->report_count = max(0, (int) $reportable->report_count - 1);
            $reportable->is_reported = $reportable->report_count > 0;
            $reportable->save();
        }

        Notification::deleteAndClearCache(
            Notification::where('type', ReportCreatedNotification::class)
                ->whereJsonContains('data->report_id', $report->id)
        );
    }
}
