<?php

namespace App\Repositories\Interfaces;

use App\DTOs\PostFilterDTO;
use App\DTOs\User\FollowingListDTO;
use App\DTOs\User\ProfileHomeDTO;
use App\Enums\UserActivityType;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use App\Models\User;
use Illuminate\Support\Fluent;

interface UserInterface
{
   public function getBySearch(PostFilterDTO $dto, int $limit): Collection;

   public function getPaginatedArticles(User $user, ProfileHomeDTO $dto): LengthAwarePaginator;

   public function getUserActivities(User $user, ?UserActivityType $type, int $perPage, int $page): LengthAwarePaginator;

   public function getAllPosts(User $user, Fluent $sort, int $perPage, int $page): LengthAwarePaginator;

   public function getPaginatedConnections(User $user, FollowingListDTO $dto): LengthAwarePaginator;
}