<?php

namespace App\DTOs;

use App\Enums\ReportReason;
use App\Http\Requests\App\ReportRequest;

class ReportsDTO
{
    public function __construct(
        public readonly int $userId,
        public readonly ReportReason $reason,
        public readonly ?string $other = null
    ) {}

    public static function fromRequest(ReportRequest $request): self
    {
        $reason = ReportReason::from($request->validated('report_reason'));

        return new self(
            userId: (int) auth()->id(),
            reason: $reason,
            other: $reason === ReportReason::Other ? $request->validated('other') : null
        );
    }

    public function toArray(): array
    {
        return [
            'reporter_id' => $this->userId,
            'reason' => $this->reason,
            'other' => $this->other,
        ];
    }
}
