<?php

namespace Modules\Catalog\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Catalog\Models\Book;
use Modules\Catalog\Models\BookCategory;

class CatalogDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = BookCategory::factory()->count(5)->create();

        foreach ($categories as $category) {
            Book::factory()->count(10)->create([
                'book_category_id' => $category->id,
            ]);
        }
    }
}
