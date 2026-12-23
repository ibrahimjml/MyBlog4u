<?php

namespace App\DTOs\Dashboard;

use App\Enums\Dashboard\StatsPeriod;
use App\Http\Requests\App\StatsRequest;

final class StatsFilterDTO
{
    public function __construct(
        public readonly StatsPeriod $period,
    ) {}

    public static function fromRequest(StatsRequest $request): self
    {
        return new self($request->resolvedPeriod());
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, string>
     */
    public function query(array $overrides = []): array
    {
        $params = array_merge([
            'period' => $this->period === StatsPeriod::WEEK ? null : $this->period->value,
        ], $overrides);

        return array_filter($params, fn ($value) => $value !== null && $value !== '');
    }
}
