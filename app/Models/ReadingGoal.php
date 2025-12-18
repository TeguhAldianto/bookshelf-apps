<?php

namespace App\Models;

use App\Enums\BookStatus; // <-- Perbaikan: Tambahkan import ini
use App\Models\Book; // <-- Perbaikan: Tambahkan import ini
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingGoal extends Model
{
    protected $fillable = [
        'user_id', 'year', 'target_books',
        'current_books', 'progress_percentage', 'is_completed'
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'year' => 'integer',
        'target_books' => 'integer',
        'current_books' => 'integer',
        'progress_percentage' => 'float',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Updates the progress based on completed books.
     */
    public function updateProgress(): void
    {
        $completedBooks = Book::where('user_id', $this->user_id)
            ->where('status', BookStatus::COMPLETED) // <-- Baris ini sekarang akan valid
            ->whereYear('finished_reading_at', $this->year)
            ->count();

        $this->current_books = $completedBooks;
        $this->progress_percentage = $this->target_books > 0
            ? round(($completedBooks / $this->target_books) * 100, 2)
            : 0;
        $this->is_completed = $completedBooks >= $this->target_books;
        $this->save();
    }

    /**
     * Accessor for remaining books.
     */
    public function getRemainingBooksAttribute(): int
    {
        return max(0, $this->target_books - $this->current_books);
    }
}
