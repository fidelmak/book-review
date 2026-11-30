<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Review extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'review',
        'ratings',

    ];
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    protected static function booted()
    {
        static::created(fn(Review $review) => cache()->forget('book:' . $review->book_id . ':reviews:v4'));
        static::updated(fn(Review $review) => cache()->forget('book:' . $review->book_id . ':reviews:v4'));
        static::deleted(fn(Review $review) => cache()->forget('book:' . $review->book_id . ':reviews:v4'));
    }


}
