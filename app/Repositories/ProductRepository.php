<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final readonly class ProductRepository implements ProductRepositoryInterface
{

    /**
     * @inheritDoc
     */
    public function getFilteredPaginated(array $filters, ?string $sort, int $perPage): LengthAwarePaginator
    {
        return Product::query()
            ->filter($filters)
            ->applySort($sort)
            ->paginate($perPage)
            ->withQueryString();
    }
}
