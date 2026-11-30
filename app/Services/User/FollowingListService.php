<?php

namespace App\Services\User;

use App\DTOs\User\FollowingListDTO;
use App\Enums\FollowingTab;
use App\Models\User;
use App\Repositories\Interfaces\UserInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class FollowingListService
{
    public const HIDDEN_FOLLOWING_LIST = 'following_list';
    public const HIDDEN_PRIVATE_PROFILE = 'private_profile';

    public function __construct(private UserInterface $repo) {}

    /**
     * @return array{hidden: bool, paginator: LengthAwarePaginator, html: string}
     */
    public function page(User $author, ?User $viewer, FollowingListDTO $dto): array
    {
        $hiddenReason = $this->hiddenReason($author, $viewer, $dto->tab);

        if ($hiddenReason !== null) {
            return [
                'hidden'    => true,
                'paginator' => $this->emptyPaginator($dto),
                'html'      => view('profile.partials.connections-hidden', [
                    'user'   => $author,
                    'reason' => $hiddenReason,
                ])->render(),
            ];
        }

        $connections = $this->repo->getPaginatedConnections($author, $dto);

        return [
            'hidden'    => false,
            'paginator' => $connections,
            'html'      => view('profile.partials.connections-ajax', [
                'connections' => $connections,
                'tab'         => $dto->tab,
            ])->render(),
        ];
    }

    private function hiddenReason(User $author, ?User $viewer, FollowingTab $tab): ?string
    {
        if ($viewer !== null && $viewer->is($author)) {
            return null;
        }

        if ($this->isPrivateFor($author, $viewer)) {
            return self::HIDDEN_PRIVATE_PROFILE;
        }

        if ($tab === FollowingTab::FOLLOWING && ($author->profile?->hidesFollowingList() ?? false)) {
            return self::HIDDEN_FOLLOWING_LIST;
        }

        return null;
    }

    private function isPrivateFor(User $author, ?User $viewer): bool
    {
        if ($author->profile?->is_public !== false) {
            return false;
        }

        if ($viewer === null) {
            return true;
        }

        return ! $viewer->isFollowing($author);
    }

    private function emptyPaginator(FollowingListDTO $dto): LengthAwarePaginator
    {
        return new LengthAwarePaginator([], 0, $dto->perPage, 1, [
            'path'  => request()->url(),
            'query' => request()->query(),
        ]);
    }
}
