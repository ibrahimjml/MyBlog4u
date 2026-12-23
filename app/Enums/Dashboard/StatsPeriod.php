<?php

namespace App\Enums\Dashboard;

use Carbon\CarbonInterface;

enum StatsPeriod: string
{
    case WEEK  = 'week';
    case MONTH = 'month';
    case ALL   = 'all';

    public function label(): string
    {
        return match ($this) {
            self::WEEK  => 'Week',
            self::MONTH => 'Month',
            self::ALL   => 'All time',
        };
    }

    public function rangeLabel(): string
    {
        return match ($this) {
            self::WEEK  => 'this week',
            self::MONTH => 'this month',
            self::ALL   => 'all time',
        };
    }

    public function bucket(): string
    {
        return $this === self::ALL ? 'month' : 'day';
    }

    public function rangeStart(?CarbonInterface $anchor = null): ?CarbonInterface
    {
        return match ($this) {
            self::WEEK  => now()->subDays(6)->startOfDay(),
            self::MONTH => now()->subDays(29)->startOfDay(),
            self::ALL   => $anchor?->copy()->startOfMonth(),
        };
    }
}
