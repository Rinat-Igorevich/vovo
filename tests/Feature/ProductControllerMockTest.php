<?php

namespace Tests\Feature;

use App\Enums\PerPage;
use App\Enums\ProductSort;
use App\Http\Controllers\GetProductsController;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class ProductControllerMockTest extends TestCase
{
    #[Test]
    public function it_calls_repository_with_correct_parameters(): void
    {
        $filters = [
            'q' => 'iphone',
            'price_from' => '100',
            'in_stock' => true
        ];
        $sort = ProductSort::PRICE_ASC->value;
        $perPage = PerPage::SMALL->value;

        $this->mock(ProductRepositoryInterface::class, function (MockInterface $mock) {
            $mock->shouldReceive('getFilteredPaginated')
                ->once()
                ->with(
                    \Mockery::type('array'),
                    \Mockery::any(),
                    \Mockery::type('int')
                )
                ->andReturn(new LengthAwarePaginator([], 0, PerPage::SMALL->value));
        });

        $response = $this->getJson(route('products.index', array_merge($filters, [
            'sort' => $sort,
            'per_page' => $perPage
        ])));

        $response->assertStatus(Response::HTTP_OK);
    }

    #[Test]
    public function it_returns_422_when_validation_fails(): void
    {
        $this->mock(ProductRepositoryInterface::class, function (MockInterface $mock) {
            $mock->shouldNotReceive('getFilteredPaginated');
        });

        $response = $this->getJson(GetProductsController::URI . '?rating_from=10');

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['rating_from']);
    }
}
