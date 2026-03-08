<?php

namespace Modules\Circulation\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Catalog\Models\Book;
use Modules\Circulation\Models\BookLoan;
use Modules\Membership\Models\Member;

class BookLoanFactory extends Factory
{
    protected $model = BookLoan::class;

    public function definition(): array
    {
        $loanDate = fake()->dateTimeBetween('-2 months', 'now');
        $dueDate = (clone $loanDate)->modify('+'.fake()->numberBetween(3, 14).' days');
        $status = fake()->randomElement(['borrowed', 'returned', 'late']);

        $returnedDate = match ($status) {
            'borrowed' => null,
            'returned' => (clone $dueDate)->modify('-'.fake()->numberBetween(0, 2).' days')->format('Y-m-d'),
            'late' => (clone $dueDate)->modify('+'.fake()->numberBetween(1, 10).' days')->format('Y-m-d'),
        };

        return [
            'loan_code' => 'LOAN-'.fake()->unique()->numerify('######'),
            'member_id' => Member::factory(),
            'book_id' => Book::factory(),
            'loan_date' => $loanDate->format('Y-m-d'),
            'due_date' => $dueDate->format('Y-m-d'),
            'returned_date' => $returnedDate,
            'status' => $status,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
