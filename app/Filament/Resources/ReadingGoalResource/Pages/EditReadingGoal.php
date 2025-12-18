<?php

namespace App\Filament\Resources\ReadingGoalResource\Pages;

use App\Filament\Resources\ReadingGoalResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditReadingGoal extends EditRecord
{
    protected static string $resource = ReadingGoalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
