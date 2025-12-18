<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class BookController extends Controller
{
    const CACHE_DURATION = 1800; // 30 minutes
    const BOOKS_INDEX_CACHE_KEY = 'books_index';
    const BOOKS_STATS_CACHE_KEY = 'books_stats_frontend';

    public function index(Request $request)
    {
        $page = $request->get('page', 1);
        $cacheKey = self::BOOKS_INDEX_CACHE_KEY . '_page_' . $page;

        $data = Cache::remember($cacheKey, self::CACHE_DURATION, function () {
            $books = Book::with(['category'])
                ->where('status', 'completed')
                ->orderBy('finished_reading_at', 'desc')
                ->paginate(12);

            $categories = Category::all();
            $stats = $this->getFrontendStats();

            return compact('books', 'categories', 'stats');
        });

        return view('books.index', $data);
    }

public function show(Book $book)
{
    // Eager load relationships
    $book->load(['category', 'readingProgress']);

    // Get related books
    $relatedBooks = Book::with('category')
        ->where('category_id', $book->category_id)
        ->where('id', '!=', $book->id)
        ->where('status', 'completed')
        ->limit(4)
        ->get();

    return view('books.show', compact('book', 'relatedBooks'));
}
    private function getFrontendStats(): array
    {
        return Cache::remember(self::BOOKS_STATS_CACHE_KEY, self::CACHE_DURATION, function () {
            return [
                'total_books' => Book::where('status', 'completed')->count(),
                'total_pages' => Book::where('status', 'completed')->sum('total_pages'),
                'total_categories' => Category::count(),
                'recent_books' => Book::where('status', 'completed')
                    ->orderBy('finished_reading_at', 'desc')
                    ->limit(5)
                    ->get(),
            ];
        });
    }
}
