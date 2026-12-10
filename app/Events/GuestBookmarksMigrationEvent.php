<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class GuestBookmarksMigrationEvent
{
    use Dispatchable, SerializesModels;

    /**
     * @param  array<int, int>  $postIds
     */
    public function __construct(
        public readonly User $user,
        public readonly array $postIds,
    ) {}
}
