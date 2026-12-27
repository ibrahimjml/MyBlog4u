<?php

namespace App\Actions\Reports;

use App\DTOs\ReportsDTO;
use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Model;

class CreateReportAction
{
    public function execute(ReportsDTO $dto, Model $reportable): bool
    {
        $alreadyReported = $reportable->reports()
            ->where('reporter_id', $dto->userId)
            ->exists();

        if ($alreadyReported) {
            return false;
        }

        $reportable->reports()->create([
            'reporter_id' => $dto->userId,
            'reason' => $dto->reason,
            'other' => $dto->other,
            'status' => ReportStatus::Pending,
        ]);

        return true;
    }
}
