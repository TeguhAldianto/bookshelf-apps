<?php

namespace App\Filament\Widgets;

use App\Models\Book;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

class BooksOverview extends BaseWidget
{
    protected static ?string $pollingInterval = '30s';
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $stats = Cache::remember('books_overview_stats', 60, fn () => Book::getStats());

        return [
            Stat::make('Total Buku', $stats['total'])
                ->description('Jumlah buku dalam koleksi')
                ->icon('heroicon-o-book-open')
                ->color('primary'),

            Stat::make('Sedang Dibaca', $stats['reading'])
                ->description('Buku dengan progres aktif')
                ->icon('heroicon-o-bookmark')
                ->color('warning'),

            Stat::make('Telah Selesai', $stats['completed'])
                ->description('Buku yang sudah tamat')
                ->icon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make('Total Halaman', number_format($stats['total_pages']))
                ->description('Akumulasi dari semua buku')
                ->icon('heroicon-o-document-text')
                ->color('info'),
        ];
    }
}
