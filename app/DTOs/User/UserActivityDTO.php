<?php

namespace App\DTOs\User;

use App\Enums\UserActivityType;
use App\Http\Requests\App\UserActivityRequest;
use App\Models\User;

final class UserActivityDTO
{
    public const DEFAULT_PER_PAGE = 5;

    public function __construct(
        public readonly ?UserActivityType $type,
        public readonly int $perPage,
        public readonly int $page,
        public readonly ?User $viewer = null,
    ) {}

    public static function fromRequest(UserActivityRequest $request, ?User $viewer = null): self
    {
        $validated = $request->validated();

        return new self(
            type: UserActivityType::tryFrom((string) ($validated['type'] ?? '')),
            perPage: (int) ($validated['perpage'] ?? self::DEFAULT_PER_PAGE),
            page: (int) ($validated['activity_page'] ?? 1),
            viewer: $viewer,
        );
    }

    public function wants(UserActivityType ...$types): bool
    {
        return $this->type === null || in_array($this->type, $types, true);
    }

    /**
     * Canonical query string params, omitting defaults.
     *
     * @return array<string, int|string>
     */
    public function query(): array
    {
        return array_filter([
            'type'    => $this->type?->value,
            'perpage' => $this->perPage === self::DEFAULT_PER_PAGE ? null : $this->perPage,
        ], fn ($value) => $value !== null);
    }

    public function cacheKey(): string
    {
        return sprintf(
            'type:%s:page:%d:perpage:%d:viewer:%s',
            $this->type?->value ?? 'all',
            $this->page,
            $this->perPage,
            $this->viewer?->getKey() ?? 'guest'
        );
    }
}
