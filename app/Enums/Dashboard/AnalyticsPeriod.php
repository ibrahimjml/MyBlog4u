<?php

namespace App\Enums\Dashboard;

use Carbon\Carbon;
use Carbon\CarbonInterface;

enum AnalyticsPeriod: string
{
    case TODAY = 'today';
    case YESTERDAY = 'yesterday';
    case THIS_WEEK = 'this_week';
    case LAST_WEEK = 'last_week';
    case THIS_MONTH = 'this_month';
    case LAST_MONTH = 'last_month';
    case THIS_YEAR = 'this_year';

    public static function fromRequest(?string $value): self
    {
        return self::tryFrom((string) $value) ?? self::THIS_MONTH;
    }

    public function label(): string
    {
        return match ($this) {
            self::TODAY => 'Today',
            self::YESTERDAY => 'Yesterday',
            self::THIS_WEEK => 'This week',
            self::LAST_WEEK => 'Last week',
            self::THIS_MONTH => 'This month',
            self::LAST_MONTH => 'Last month',
            self::THIS_YEAR => 'This year',
        };
    }

    /**
     * @return array{0: CarbonInterface, 1: CarbonInterface}
     */
    public function range(): array
    {
        $now = now();

        return match ($this) {
            self::TODAY => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
            self::YESTERDAY => [
                $now->copy()->subDay()->startOfDay(),
                $now->copy()->subDay()->endOfDay(),
            ],
            self::THIS_WEEK => [
                $now->copy()->startOfWeek(Carbon::MONDAY),
                $now->copy()->endOfDay(),
            ],
            self::LAST_WEEK => [
                $now->copy()->subWeek()->startOfWeek(Carbon::MONDAY),
                $now->copy()->subWeek()->endOfWeek(Carbon::SUNDAY),
            ],
            self::THIS_MONTH => [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfDay(),
            ],
            self::LAST_MONTH => [
                $now->copy()->startOfMonth()->subMonth(),
                $now->copy()->startOfMonth()->subMonth()->endOfMonth(),
            ],
            self::THIS_YEAR => [
                $now->copy()->startOfYear(),
                $now->copy()->endOfDay(),
            ],
        };
    }

    public function rangeLabel(): string
    {
        [$start, $end] = $this->range();

        return $start->format('M j, Y').' - '.$end->format('M j, Y');
    }
}
