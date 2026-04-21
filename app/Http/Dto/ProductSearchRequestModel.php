<?php

declare(strict_types=1);

namespace App\Http\Dto;

use App\Enums\PerPage;
use App\Enums\ProductSort;
use Spatie\LaravelData\Attributes\Validation\Between;
use Spatie\LaravelData\Attributes\Validation\BooleanType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Exists;
use Spatie\LaravelData\Attributes\Validation\GreaterThan;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Numeric;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;
use OpenApi\Attributes as OA;

#[OA\Schema]
final class ProductSearchRequestModel extends Data
{
    public function __construct(
        #[OA\Property]
        #[StringType]
        public string|Optional|null $q,
        #[OA\Property]
        #[Numeric, Min(0)]
        public float|Optional|null $price_from,
        #[OA\Property]
        #[Numeric, Min(0), GreaterThan('price_from')]
        public float|Optional|null $price_to,
        #[OA\Property]
        #[IntegerType, Exists('categories', 'id')]
        public int|Optional|null $category_id,
        #[OA\Property]
        #[Nullable, BooleanType]
        public mixed $in_stock,
        #[OA\Property]
        #[Numeric, Between(0, 5)]
        public float|Optional|null $rating_from,
        #[OA\Property]
        #[Enum(enum: ProductSort::class)]
        public ProductSort|Optional|null $sort,
        #[OA\Property]
        #[Enum(enum: PerPage::class)]
        public int $per_page = PerPage::SMALL->value,
    ) {
    }
}
