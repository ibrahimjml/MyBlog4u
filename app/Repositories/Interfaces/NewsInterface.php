<?php

namespace App\Repositories\Interfaces;

use App\DTOs\PostFilterDTO;
use App\Models\Hashtag;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface NewsInterface
{
    /**
     * Search scraped news.
     *
     * @param  \App\DTOs\PostFilterDTO  $dto
     * @param  int  $limit
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Scraping\ScrapedPost>
     */
    public function getBySearch(PostFilterDTO $dto, int $limit): Collection;

    /**
     * Get paginated news, optionally filtered by source.
     *
     * @param  string|null  $sourceName
     * @param  int  $perpage
     * @param  int  $page
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getPaginatedNews(?string $sourceName, int $perpage, int $page): LengthAwarePaginator;

    /**
     * Get the latest news grouped by active sources.
     *
     * @return array{moreNews: \Illuminate\Support\Collection<int, \App\Models\Scraping\ScrapedPost>}
     */
    public function getAllNewsWithSources();

    /**
     * Get the latest active scraping sources.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Scraping\ScrapingSource>
     */
    public function getLatestSources();
}
