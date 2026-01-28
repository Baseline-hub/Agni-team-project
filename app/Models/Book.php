<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category_id',
        'author_id',
        'publisher_id',
        'quantity',
        'available',
        'price',
        'discount',
        'description',
        'cover_image',
        'publication_date',
        'isbn',
        'language',
        'pages',
        'sample_file',
        'complete_file',
        'average_rating',
        'review_count',
        'reviews_json',
    ];

    /**
     * Casts for better data handling
     */
    protected $casts = [
    'average_rating'    => 'float',
    'review_count'      => 'integer',
    'reviews_json'      => 'array',
    'price'             => 'float',
    'discount'          => 'float',
    'quantity'          => 'integer',
    'available'         => 'integer',  
    'publication_date'  => 'date',    
    'pages'             => 'integer', 
];

    /**
     * Relationships 
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    /**
     * 
     *
     * @param int $rating (1 se 5)
     * @param string|null $comment
     * @param int|null $userId 
     * @return $this
     */
    public function addReview(int $rating, ?string $comment = null, ?int $userId = null): self
    {
        $rating = max(1, min(5, $rating));

        $reviews = $this->reviews_json ?? [];

        $reviews[] = [
            'user_id'    => $userId,
            'rating'     => $rating,
            'comment'    => $comment ?? '',
            'created_at' => now()->toDateTimeString(),
        ];

        $totalRating = array_sum(array_column($reviews, 'rating'));
        $count       = count($reviews);
        $average     = $count > 0 ? round($totalRating / $count, 1) : 0.0;

        $this->update([
            'reviews_json'    => $reviews,
            'average_rating'  => $average,
            'review_count'    => $count,
        ]);

        return $this;
    }

    public function getReviewsAttribute()
    {
        return collect($this->reviews_json ?? []);
    }
}
