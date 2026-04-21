<?php

declare(strict_types=1);

namespace App\Http\Responses;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'ProductResponse', description: 'Схема данных товара')]
final class ProductResponseModel
{
    #[OA\Property(description: 'ID товара', example: 1)]
    public int $id;
    #[OA\Property(description: 'Название товара', example: 'iPhone 15 Pro')]
    public string $name;
    #[OA\Property(description: 'Цена', example: 999.99)]
    public float $price;
    #[OA\Property(description: 'ID категории', example: 5)]
    public int $category_id;
    #[OA\Property(description: 'Наличие на складе', example: true)]
    public bool $in_stock;
    #[OA\Property(description: 'Рейтинг (0-5)', example: 4.8)]
    public float $rating;
    #[OA\Property(description: 'Дата создания', example: '2026-04-21 17:00:00')]
    public string $created_at;
}
