<?php

namespace App\Filament\Pages;

use App\Enums\BookStatus; // <-- Tambahkan import ini
use App\Models\Book;
use App\Models\Category;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ReadingStats extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-pie';
    protected static string $view = 'filament.pages.reading-stats';
    protected static ?string $navigationGroup = 'Analitik';
    protected static ?string $title = 'Statistik Bacaan';
    protected static ?int $navigationSort = 2;

    public array $stats = [];

    public function mount(): void
    {
        $this->stats = Cache::remember('reading_stats_page', 300, function () {
            $totalBooks = Book::count();
            return [
                'total_books' => $totalBooks,
                'total_pages' => Book::sum('total_pages'),
                'average_rating' => Book::whereNotNull('rating')->avg('rating'),
                'average_pages' => $totalBooks > 0 ? Book::sum('total_pages') / $totalBooks : 0,

                // --- PERBAIKAN DI SINI ---
                // Panggil pluck() langsung pada query builder, sebelum ->get()
                // Ini akan mengambil 'status' sebagai string mentah, bukan objek Enum.
                'books_by_status' => Book::groupBy('status')
                    ->select('status', DB::raw('count(*) as count'))
                    ->pluck('count', 'status'), // <-- Hapus ->get()
                // --- AKHIR PERBAIKAN ---

                'books_by_category' => Category::withCount('books')->orderBy('books_count', 'desc')->get(),
                'monthly_completions' => $this->getMonthlyCompletions(),
            ];
        });
    }

    private function getMonthlyCompletions(): array
    {
        $completions = Book::where('status', BookStatus::COMPLETED) // <-- PERBAIKAN: Gunakan Enum
            ->whereYear('finished_reading_at', now()->year)
            ->selectRaw('MONTH(finished_reading_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();

        $labels = [];
        $data = [];
        for ($i = 1; $i <= 12; $i++) {
            $labels[] = \DateTime::createFromFormat('!m', $i)->format('F');
            $data[] = $completions[$i] ?? 0;
        }

        return ['labels' => $labels, 'data' => $data];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Widgets\BooksOverview::class,
        ];
    }
}
