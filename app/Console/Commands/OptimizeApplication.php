<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class OptimizeApplication extends Command
{
    protected $signature = 'app:optimize {--force : Force caching even in local environment}';
    protected $description = 'Run a sequence of commands to optimize the application.';

    public function handle(): int
    {
        $this->components->info('Starting application optimization.');

        $this->runTasks('Clearing all application caches', [
            'Cache' => fn() => Artisan::call('cache:clear'),
            'Configuration' => fn() => Artisan::call('config:clear'),
            'Routes' => fn() => Artisan::call('route:clear'),
            'Views' => fn() => Artisan::call('view:clear'),
        ]);

        if (app()->isProduction() || $this->option('force')) {
            $this->runTasks('Caching application for production', [
                'Configuration' => fn() => Artisan::call('config:cache'),
                'Routes' => fn() => Artisan::call('route:cache'),
                'Views' => fn() => Artisan::call('view:cache'),
            ]);
        } else {
            $this->components->warn('Skipping production caching (app is not in production). Use --force to override.');
        }

        $this->runTasks('Running post-optimization tasks', [
            'Custom model caches' => fn() => $this->clearModelCaches(),
            'Reading goal progress' => fn() => Artisan::call('reading:update-goals'),
        ]);

        $this->newLine();
        $this->line('  <bg=green;fg=white> SUCCESS </> Application has been successfully optimized. ✨');

        return self::SUCCESS; // <-- Perbaikan di sini
    }

    protected function runTasks(string $title, array $tasks): void
    {
        $this->newLine();
        $this->line("  <fg=yellow;options=bold>●</> {$title}");

        foreach ($tasks as $description => $task) {
            $this->components->task($description, $task);
        }
    }

    protected function clearModelCaches(): void
    {
        Cache::forget(\App\Models\Book::STATS_CACHE_KEY);
        Cache::forget(\App\Models\Book::RECENT_BOOKS_CACHE_KEY . '_5');
    }
}
