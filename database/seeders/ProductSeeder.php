<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = collect(['Электроника', 'Одежда', 'Дом и сад', 'Книги', 'Спорт'])
            ->map(fn($name) => Category::factory()->create(['name' => $name]));

        $categories->each(function ($category) {
            Product::factory()
                ->count(rand(20, 50))
                ->create([
                    'category_id' => $category->id
                ]);
        });

        Product::factory()->create([
            'name' => 'iPhone 15 Pro Max',
            'price' => 120000,
            'in_stock' => true,
            'category_id' => $categories->first()->id,
            'rating' => 5.0
        ]);
    }
}
