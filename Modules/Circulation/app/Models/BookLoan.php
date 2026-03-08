<?php

namespace Modules\Circulation\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Catalog\Models\Book;
use Modules\Circulation\Database\Factories\BookLoanFactory;
use Modules\Membership\Models\Member;

class BookLoan extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_code',
        'member_id',
        'book_id',
        'loan_date',
        'due_date',
        'returned_date',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'loan_date' => 'date',
            'due_date' => 'date',
            'returned_date' => 'date',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    protected static function newFactory(): BookLoanFactory
    {
        return BookLoanFactory::new();
    }
}
