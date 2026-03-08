<?php

namespace Modules\Catalog\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Catalog\Models\Book;
use Modules\Catalog\Models\BookCategory;

class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        $stockTotal = fake()->numberBetween(1, 20);
        $stockAvailable = fake()->numberBetween(0, $stockTotal);

        return [
            'book_category_id' => BookCategory::factory(),
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'isbn' => fake()->unique()->numerify('978##########'),
            'publish_year' => fake()->numberBetween(1990, (int) date('Y')),
            'stock_total' => $stockTotal,
            'stock_available' => $stockAvailable,
            'status' => $stockAvailable > 0 ? 'available' : 'unavailable',
        ];
    }
}
