<?php

namespace App\Console\Commands;

use App\Models\ReadingGoal;
use Illuminate\Console\Command;

class UpdateReadingGoals extends Command
{
    protected $signature = 'reading:update-goals';
    protected $description = 'Update reading goals progress';

    public function handle(): int
    {
        $this->components->info('Calculating and updating reading goal progress.');

        $goals = ReadingGoal::lazy();
        $goalCount = $goals->count();

        if ($goalCount === 0) {
            $this->components->warn('No reading goals found to update.');
            return self::SUCCESS; // <-- Perbaikan di sini
        }

        $progressBar = $this->output->createProgressBar($goalCount);
        $progressBar->setFormat(' %current%/%max% [%bar%] %percent:3s%% -- Processing goal for User ID: %userId%');

        $progressBar->start();

        foreach ($goals as $goal) {
            $progressBar->setMessage($goal->user_id, 'userId');
            $goal->updateProgress();
            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine(2);
        $this->components->info("Successfully updated {$goalCount} reading goals.");

        return self::SUCCESS; // <-- Perbaikan di sini
    }
}
