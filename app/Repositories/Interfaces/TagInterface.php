<?php

namespace App\Repositories\Interfaces;

use App\DTOs\PostFilterDTO;
use App\Models\Hashtag;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface TagInterface
{
    /**
     * Search tags by name.
     *
     * @param  \App\DTOs\PostFilterDTO  $dto
     * @param  int  $limit
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Hashtag>
     */
    public function getBySearch(PostFilterDTO $dto, int $limit): Collection;

    /**
     * Get the paginated posts for a tag.
     *
     * @param  \App\Models\Hashtag  $hashtag
     * @param  string  $sorts
     * @param  int  $perpage
     * @param  int  $page
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getPostsByTag(Hashtag $hashtag, string $sorts, int $perpage, int $page): LengthAwarePaginator;

    /**
     * Get the latest post images for a tag slider.
     *
     * @param  \App\Models\Hashtag  $hashtag
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Post>
     */
    public function getSliderImages(Hashtag $hashtag);
}
