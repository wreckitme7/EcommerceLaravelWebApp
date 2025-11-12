<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'description',
        'price',
        'stock',
        'isbn',
        'category_id',
        'image',
    ];

    /**
     * Get the category that owns the Book
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the orders that contain this book.
     */
    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'order_book')
                    ->withPivot('quantity', 'price')
                    ->withTimestamps();
    }
}