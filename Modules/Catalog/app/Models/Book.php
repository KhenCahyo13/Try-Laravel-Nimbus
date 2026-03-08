<?php

namespace Modules\Catalog\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Catalog\Database\Factories\BookFactory;
use Modules\Circulation\Models\BookLoan;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_category_id',
        'title',
        'author',
        'isbn',
        'publish_year',
        'stock_total',
        'stock_available',
        'status',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(BookCategory::class, 'book_category_id');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(BookLoan::class);
    }

    protected static function newFactory(): BookFactory
    {
        return BookFactory::new();
    }
}
