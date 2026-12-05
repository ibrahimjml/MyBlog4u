<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use DateTimeZone;
use Illuminate\Http\Request;
use Throwable;

class UserTimezone
{
    public const COOKIE = 'user_timezone';

    public const INPUT = 'timezone';

    public function __construct(private readonly Request $request)
    {
    }

    public function name(): string
    {
        foreach ([
            $this->request->input(self::INPUT),
            $this->request->cookie(self::COOKIE),
            $this->request->hasSession() ? $this->request->session()->get(self::COOKIE) : null,
        ] as $candidate) {
            if (is_string($candidate) && $this->isValid($candidate)) {
                return $candidate;
            }
        }

        return (string) config('app.timezone');
    }

    public function isValid(?string $timezone): bool
    {
        if ($timezone === null || trim($timezone) === '') {
            return false;
        }

        try {
            new DateTimeZone($timezone);
        } catch (Throwable) {
            return false;
        }

        return true;
    }

    /**
     * Convert a datetime value entered in the user's timezone to the app timezone.
     */
    public function toApp(string $value): CarbonImmutable
    {
        return CarbonImmutable::parse($value, $this->name())
            ->setTimezone((string) config('app.timezone'));
    }

    /**
     * Convert an app timezone datetime to the user's timezone for display.
     */
    public function fromApp(?CarbonInterface $date): ?CarbonImmutable
    {
        return $date
            ? CarbonImmutable::instance($date)->setTimezone($this->name())
            : null;
    }
}
