<?php

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    /**
     * Получить список товаров с фильтрацией и сортировкой.
     *
     * @param array $filters
     * @param string|null $sort
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getFilteredPaginated(array $filters, ?string $sort, int $perPage): LengthAwarePaginator;
}
