<?php

namespace App\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NewsFilterService
{
    public function __construct(
        protected NewsService $newsService,
    ) {}

    public function applyAdminFilters(
        ?string $search = null,
        ?string $category = null,
        ?string $status = null,
        ?int $authorId = null,
        ?string $publishedFrom = null,
        ?string $publishedTo = null,
        string $sort = 'desc',
        int $perPage = 12,
    ): LengthAwarePaginator {
        return $this->newsService->getPaginated(
            $search,
            $category,
            $status,
            $authorId,
            $publishedFrom,
            $publishedTo,
            $sort,
            $perPage,
        );
    }

    public function applyPublicFilters(
        ?string $search = null,
        ?string $category = null,
        string $sort = 'desc',
        int $perPage = 12,
    ): LengthAwarePaginator {
        return $this->newsService->getPublicPaginated(
            $search,
            $category,
            $sort,
            $perPage,
        );
    }
}
