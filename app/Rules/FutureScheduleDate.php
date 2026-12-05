<?php

namespace App\Rules;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Support\UserTimezone;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class FutureScheduleDate implements ValidationRule
{
    public function __construct(
        private ?Post $post = null
    ){}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || trim($value) === '') {
            return;
        }

        $date = app(UserTimezone::class)->toApp($value);

        if ($this->isUnchangedSchedule($date)) {
            return;
        }

        $now = CarbonImmutable::now();
        $maxDays = max(1, (int) config('posts.max_schedule_days', 30));
        $maxDate = $now->addDays($maxDays);

        if ($date->lessThanOrEqualTo($now)) {
            $fail('The scheduled time must be in the future.');
            return;
        }

        if ($date->greaterThan($maxDate)) {
            $fail("The scheduled time may not be more than {$maxDays} days from now.");
        }
    }

    private function isUnchangedSchedule(CarbonImmutable $date): bool
    {
        if (
            ! $this->post
            || $this->post->status !== PostStatus::SCHEDULED
            || ! $this->post->scheduled_at
        ) {
            return false;
        }

        return $this->post->scheduled_at->equalTo($date);
    }
}
