<?php

namespace App\Http\Controllers;

use App\Enums\PerPage;
use App\Enums\ProductSort;
use App\Http\Dto\ProductSearchRequestModel;
use App\Http\Resources\ProductResource;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Spatie\RouteAttributes\Attributes\Get;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response;

#[OA\Info(
    version: "1.0.0",
    description: "API для поиска и фильтрации товаров",
    title: "Product API"
)]
class GetProductsController extends Controller
{
    public const string URI = '/api/products';
    private const string ROUTE_NAME = 'products.index';
    public function __construct(
        protected ProductRepositoryInterface $productRepository
    ) {
    }

    #[Get(uri: self::URI, name: self::ROUTE_NAME)]
    #[OA\Get(
        path: self::URI,
        operationId: self::ROUTE_NAME,
        description: 'Получить список товаров с фильтрами',
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'q', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'price_from', in: 'query', schema: new OA\Schema(type: 'number')),
            new OA\Parameter(name: 'price_to', in: 'query', schema: new OA\Schema(type: 'number')),
            new OA\Parameter(name: 'category_id', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'in_stock', in: 'query', schema: new OA\Schema(type: 'bool')),
            new OA\Parameter(name: 'rating_from', in: 'query', schema: new OA\Schema(type: 'number')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string', enum: ProductSort::class)),
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer', enum: PerPage::class)),
        ]
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Успешный список товаров',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(
                    property: 'data',
                    type: 'array',
                    items: new OA\Items(ref: '#/components/schemas/ProductResponse')
                ),
                new OA\Property(property: 'links', type: 'object'),
                new OA\Property(property: 'meta', type: 'object'),
            ]
        )
    )]
    #[OA\Response(response: 422, description: 'Ошибка валидации')]
    public function index(ProductSearchRequestModel $requestData): AnonymousResourceCollection
    {
        $products = $this->productRepository->getFilteredPaginated(
            $requestData->toArray(),
            $requestData->sort?->value,
            $requestData->per_page
        );

        return ProductResource::collection($products);
    }
}
