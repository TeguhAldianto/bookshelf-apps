<?php

namespace App\Filament\Widgets;

use App\Models\ReadingGoal;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth; // <-- Tambahkan ini

class ReadingGoalsWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $currentYear = now()->year;
        $user = Auth::user(); // <-- Perbaikan di sini

        $goal = ReadingGoal::firstOrCreate(
            ['user_id' => $user->id, 'year' => $currentYear],
            ['target_books' => 12] // Default target jika goal baru dibuat
        );

        // Selalu update progres saat widget di-load
        $goal->updateProgress();

        $chartColor = $goal->is_completed ? '#16a34a' : '#3b82f6'; // Hijau jika selesai, Biru jika belum

        return [
            Stat::make("Target Tahunan ({$currentYear})", "{$goal->current_books} / {$goal->target_books} Buku")
                ->description(number_format($goal->progress_percentage, 1) . '% Selesai')
                ->descriptionIcon($goal->is_completed ? 'heroicon-m-sparkles' : 'heroicon-m-flag')
                ->color($goal->is_completed ? 'success' : 'primary')
                ->chart([7, 2, 10, 3, 15, 4, 17]), // Contoh chart

            Stat::make('Sisa Buku', $goal->remaining_books)
                ->description('Untuk mencapai target tahunan')
                ->color($goal->remaining_books > 0 ? 'warning' : 'success'),

            Stat::make('Rata-rata Per Bulan', $goal->remaining_books > 0 ? ceil($goal->remaining_books / max(1, 12 - now()->month)) . ' buku' : '✓')
                ->description('Target bulanan untuk sisa tahun')
                ->color('gray'),
        ];
    }
}
