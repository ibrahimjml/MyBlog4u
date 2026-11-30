<?php

namespace App\Repositories\Interfaces;

use App\DTOs\PostFilterDTO;
use App\DTOs\User\FollowingListDTO;
use App\DTOs\User\ProfileHomeDTO;
use App\DTOs\User\UserActivityDTO;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use App\Models\User;
use Illuminate\Support\Fluent;

interface UserInterface
{
   /**
    * Search users by name or username.
    *
    * @param  \App\DTOs\PostFilterDTO  $dto
    * @param  int  $limit
    * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\User>
    */
   public function getBySearch(PostFilterDTO $dto, int $limit): Collection;

   /**
    * Get a profile's published articles.
    *
    * @param  \App\Models\User  $user
    * @param  \App\DTOs\User\ProfileHomeDTO  $dto
    * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
    */
   public function getPaginatedArticles(User $user, ProfileHomeDTO $dto): LengthAwarePaginator;

   /**
    * Get a profile's paginated activity feed.
    *
    * @param  \App\Models\User  $user
    * @param  \App\DTOs\User\UserActivityDTO  $dto
    * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
    */
   public function getUserActivities(User $user, UserActivityDTO $dto): LengthAwarePaginator;

   /**
    * Get a user's dashboard posts.
    *
    * @param  \App\Models\User  $user
    * @param  \Illuminate\Support\Fluent  $sort
    * @param  int  $perPage
    * @param  int  $page
    * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
    */
   public function getAllPosts(User $user, Fluent $sort, int $perPage, int $page): LengthAwarePaginator;

   /**
    * Get a user's followers or followings.
    *
    * @param  \App\Models\User  $user
    * @param  \App\DTOs\User\FollowingListDTO  $dto
    * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
    */
   public function getPaginatedConnections(User $user, FollowingListDTO $dto): LengthAwarePaginator;
}
