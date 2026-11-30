<?php

namespace App\Repositories\Interfaces;

use App\DTOs\PostFilterDTO;
use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface CategoryInterface
{
    /**
     * Search categories by name.
     *
     * @param  \App\DTOs\PostFilterDTO  $dto
     * @param  int  $limit
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Category>
     */
    public function getBySearch(PostFilterDTO $dto, int $limit): Collection;

    /**
     * Get the paginated posts for a category.
     *
     * @param  \App\Models\Category  $category
     * @param  string  $sorts
     * @param  int  $perpage
     * @param  int  $page
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getPostsByCategory(Category $category, string $sorts, int $perpage, int $page): LengthAwarePaginator;

    /**
     * Get the latest post images for a category slider.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Post>
     */
    public function getSliderImages(Category $category);
}
