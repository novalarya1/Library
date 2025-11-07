<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'author_id',
        'category_id',
        'published_year',
        'availability_status',
        'store_location',
        'price',
        'description',
    ];

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function category()
    {
        return $this->belongsTo(BookCategory::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function recentRatings($days = 7)
    {
        return $this->ratings()
                    ->where('created_at', '>=', now()->subDays($days));
    }

    public function averageRecentRating($days = 7)
    {
        return $this->recentRatings($days)->avg('score') ?? 0;
    }
}
