<?php

namespace App\Models;

use App\Enums\ProductSort;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price', 'category_id', 'in_stock', 'rating'];

    protected $casts = [
        'in_stock' => 'boolean',
        'price' => 'float',
        'rating' => 'float',
    ];

    public function scopeFilter(Builder $query, array $filters): void
    {
        $query->when($filters['q'] ?? null, function ($q, $search) {
            $q->where('name', 'LIKE', "%{$search}%");
        })
            ->when($filters['price_from'] ?? null, function ($q, $price) {
                $q->where('price', '>=', $price);
            })
            ->when($filters['price_to'] ?? null, function ($q, $price) {
                $q->where('price', '<=', $price);
            })
            ->when($filters['category_id'] ?? null, function ($q, $catId) {
                $q->where('category_id', $catId);
            })
            ->when(isset($filters['in_stock']), function ($q) use ($filters) {
                $q->where('in_stock', filter_var($filters['in_stock'], FILTER_VALIDATE_BOOLEAN));
            })
            ->when($filters['rating_from'] ?? null, function ($q, $rating) {
                $q->where('rating', '>=', $rating);
            });
    }

    public function scopeApplySort(Builder $query, $sort): Builder
    {
        $sortEnum = ProductSort::tryFrom($sort);

        return match ($sortEnum) {
            ProductSort::PRICE_ASC => $query->orderBy('price', 'asc'),
            ProductSort::PRICE_DESC => $query->orderBy('price', 'desc'),
            ProductSort::RATING_DESC => $query->orderBy('rating', 'desc'),
            ProductSort::NEWEST => $query->orderBy('created_at', 'desc'),
            default => $query->orderBy('id', 'desc'),
        };
    }
}
