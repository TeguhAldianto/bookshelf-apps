<?php

namespace App\Observers;

use App\Models\Book;
use Illuminate\Support\Facades\Cache;

class BookObserver
{
    /**
     * Handle the Book "saved" event.
     */
    public function saved(Book $book): void
    {
        $this->clearCache();
    }

    /**
     * Handle the Book "deleted" event.
     */
    public function deleted(Book $book): void
    {
        $this->clearCache();
    }

    /**
     * Clear all relevant book caches.
     */
    protected function clearCache(): void
    {
        Cache::forget(Book::STATS_CACHE_KEY);
        // Clear recent books cache for common limits
        foreach ([5, 10, 15] as $limit) {
            Cache::forget(Book::RECENT_BOOKS_CACHE_KEY . '_' . $limit);
        }
    }
}
