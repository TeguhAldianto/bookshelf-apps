<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingProgress extends Model
{
    protected $fillable = [
        'book_id', 'user_id', 'current_page', 'total_pages',
        'percentage', 'notes', 'last_read_at'
    ];

    protected $casts = [
        'last_read_at' => 'datetime',
        'percentage' => 'float',
        'current_page' => 'integer',
        'total_pages' => 'integer',
    ];

    /**
     * The "booted" method of the model.
     * Automatically calculates percentage on save.
     */
    protected static function booted(): void
    {
        static::saving(function (ReadingProgress $progress) {
            if ($progress->total_pages > 0 && $progress->isDirty('current_page', 'total_pages')) {
                $percentage = ($progress->current_page / $progress->total_pages) * 100;
                $progress->percentage = round($percentage, 2);
            }
        });
    }

    // Relationships
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
