<?php

namespace App\Filament\Widgets;

use App\Models\Book;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Cache;

class ReadingProgressWidget extends ChartWidget
{
    protected static ?string $heading = 'Progres Buku Aktif';
    protected static ?string $maxHeight = '320px';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $books = Cache::remember('reading_progress_widget', 60, function () {
            return Book::with('readingProgress')
                ->where('status', 'reading')
                ->orderBy('updated_at', 'desc')
                ->limit(5) // Batasi 5 buku terbaru untuk tampilan bersih
                ->get();
        });

        return [
            'datasets' => [
                [
                    'label' => 'Progres Membaca (%)',
                    'data' => $books->map(fn($book) => $book->readingProgress->percentage ?? 0)->toArray(),
                    'backgroundColor' => ['#3b82f6', '#8b5cf6', '#10b981', '#f59e0b', '#ef4444'],
                ],
            ],
            'labels' => $books->pluck('title')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
