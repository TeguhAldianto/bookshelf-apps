<?php

namespace App\Filament\Widgets;

use App\Models\Book;
use Filament\Widgets\ChartWidget;

class ReadingProgressWidget extends ChartWidget
{
    protected static ?string $heading = 'Reading Progress';
    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $books = Book::where('status', 'reading')->get();

        $data = [
            'datasets' => [
                [
                    'label' => 'Reading Progress (%)',
                    'data' => $books->map(function($book) {
                        // Gunakan accessor progress_percentage
                        return $book->progress_percentage;
                    }),
                    'backgroundColor' => '#4f46e5',
                    'borderColor' => '#4f46e5',
                ],
            ],
            'labels' => $books->map(fn($book) => $book->title),
        ];

        return $data;
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
