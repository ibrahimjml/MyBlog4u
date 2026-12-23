<?php

namespace App\Services\Dashboard;

use App\Enums\Dashboard\StatsPeriod;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class StatsSeriesService
{
    /**
     * @return array{start: Carbon, end: Carbon, keys: array<int, string>, labels: array<int, string>}
     */
    public function range(StatsPeriod $period, CarbonInterface $anchor): array
    {
        $end = now();

        if ($period === StatsPeriod::ALL) {
            $start = Carbon::parse($anchor)->startOfMonth();

            if ($start->greaterThan($end)) {
                $start = $end->copy()->startOfMonth();
            }

            $keys = [];
            $labels = [];
            $cursor = $start->copy();

            while ($cursor->lessThanOrEqualTo($end)) {
                $keys[] = $cursor->format('Y-m');
                $labels[] = $cursor->format('M Y');
                $cursor->addMonth();
            }

            return compact('start', 'end', 'keys', 'labels');
        }

        $days = $period === StatsPeriod::WEEK ? 7 : 30;
        $start = now()->subDays($days - 1)->startOfDay();

        $keys = [];
        $labels = [];

        for ($i = 0; $i < $days; $i++) {
            $day = $start->copy()->addDays($i);
            $keys[] = $day->format('Y-m-d');
            $labels[] = $day->format('M j');
        }

        return compact('start', 'end', 'keys', 'labels');
    }

    /**
     * @return array{labels: array<int, string>, values: array<int, int>}
     */
    public function series(mixed $query, string $dateColumn, StatsPeriod $period, CarbonInterface $anchor): array
    {
        $range = $this->range($period, $anchor);
        $driver = $query->getConnection()->getDriverName();
        $bucketExpression = $this->bucketExpression($dateColumn, $period->bucket(), $driver);

        $counts = $query
            ->whereBetween($dateColumn, [$range['start'], $range['end']])
            ->selectRaw("{$bucketExpression} as bucket, COUNT(*) as aggregate")
            ->groupByRaw($bucketExpression)
            ->pluck('aggregate', 'bucket');

        return [
            'labels' => $range['labels'],
            'values' => array_map(
                fn (string $key) => (int) ($counts[$key] ?? 0),
                $range['keys'],
            ),
        ];
    }

    public function count(mixed $query, string $dateColumn, StatsPeriod $period, CarbonInterface $anchor): int
    {
        $range = $this->range($period, $anchor);

        return (int) $query
            ->whereBetween($dateColumn, [$range['start'], $range['end']])
            ->count();
    }

    private function bucketExpression(string $column, string $bucket, string $driver): string
    {
        if ($bucket === 'month') {
            return match ($driver) {
                'sqlite' => "strftime('%Y-%m', {$column})",
                'pgsql' => "to_char({$column}, 'YYYY-MM')",
                default => "DATE_FORMAT({$column}, '%Y-%m')",
            };
        }

        return "DATE({$column})";
    }
}
