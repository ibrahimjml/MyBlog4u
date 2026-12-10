<?php

namespace App\Actions\BookmarkList;

use App\DTOs\Auth\LoginContext;
use App\Enums\Auth\LoginResults;
use App\Events\GuestBookmarksMigrationEvent;
use App\Models\User;
use Closure;

class MigrateGuestBookmarksAction
{
    public function handle(LoginContext $context, Closure $next): LoginContext
    {
        if ($context->result === LoginResults::SUCCESS) {
            $this->execute($context->user);
        }

        return $next($context);
    }

    public function execute(User $user): void
    {
        $postIds = collect(session('saved-to', []))
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique()
            ->values()
            ->all();

        if ($postIds === []) {
            return;
        }

        event(new GuestBookmarksMigrationEvent($user, $postIds));

        session()->forget('saved-to');
    }
}
