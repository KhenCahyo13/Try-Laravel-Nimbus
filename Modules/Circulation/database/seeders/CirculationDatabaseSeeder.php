<?php

namespace Modules\Circulation\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Catalog\Models\Book;
use Modules\Circulation\Models\BookLoan;
use Modules\Membership\Models\Member;

class CirculationDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = Member::query()->inRandomOrder()->take(20)->get();
        $books = Book::query()->inRandomOrder()->take(20)->get();

        if ($members->isEmpty()) {
            $members = Member::factory()->count(20)->create();
        }

        if ($books->isEmpty()) {
            $books = Book::factory()->count(20)->create();
        }

        for ($i = 0; $i < 40; $i++) {
            BookLoan::factory()->create([
                'member_id' => $members->random()->id,
                'book_id' => $books->random()->id,
            ]);
        }
    }
}
