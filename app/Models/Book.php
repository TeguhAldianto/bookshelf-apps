<?php

namespace App\Models;

use App\Enums\BookStatus;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Cache;

class Book extends Model
{
    use HasFactory, Sluggable;

    protected $fillable = [
        'title', 'author', 'slug', 'published_year', 'isbn', 'description',
        'cover_image', 'total_pages', 'status', 'rating',
        'started_reading_at', 'finished_reading_at', 'user_id', 'category_id'
    ];

    protected $casts = [
        'status' => BookStatus::class, // Modern Enum casting
        'rating' => 'integer',
        'started_reading_at' => 'date',
        'finished_reading_at' => 'date',
    ];

    public const STATS_CACHE_KEY = 'books_stats';
    public const RECENT_BOOKS_CACHE_KEY = 'recent_books';

    /**
     * Return the sluggable configuration array for this model.
     */
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function readingProgress(): HasOne
    {
        return $this->hasOne(ReadingProgress::class);
    }

    // Query Scopes for elegant querying
    public function scopeCompleted(Builder $query): void
    {
        $query->where('status', BookStatus::COMPLETED);
    }

    public function scopeCurrentlyReading(Builder $query): void
    {
        $query->where('status', BookStatus::READING);
    }

    // Static methods with caching
    public static function getStats(): array
    {
        return Cache::remember(self::STATS_CACHE_KEY, now()->addHour(), function () {
            return [
                'total' => self::count(),
                'reading' => self::currentlyReading()->count(),
                'completed' => self::completed()->count(),
                'total_pages' => self::sum('total_pages'),
                'average_rating' => self::whereNotNull('rating')->avg('rating'),
            ];
        });
    }

    public static function getRecentBooks(int $limit = 5)
    {
        $cacheKey = self::RECENT_BOOKS_CACHE_KEY . '_' . $limit;
        return Cache::remember($cacheKey, now()->addHour(), function () use ($limit) {
            return self::with('category')->latest()->limit($limit)->get();
        });
    }
}
