<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReadingGoalResource\Pages;
use App\Models\ReadingGoal;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ReadingGoalResource extends Resource
{
    protected static ?string $model = ReadingGoal::class;
    protected static ?string $navigationIcon = 'heroicon-o-flag';
    protected static ?string $navigationGroup = 'Analitik';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\Select::make('user_id')
                        ->relationship('user', 'name')
                        ->default(Auth::id())
                        ->required(),
                    Forms\Components\TextInput::make('year')
                        ->numeric()
                        ->minValue(2000)
                        ->maxValue(2100)
                        ->default(now()->year)
                        ->required(),
                    Forms\Components\TextInput::make('target_books')
                        ->label('Target Buku')
                        ->numeric()
                        ->minValue(1)
                        ->default(12)
                        ->required(),
                ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pengguna')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('year')
                    ->label('Tahun')
                    ->badge()
                    ->sortable(),

                Tables\Columns\TextColumn::make('target_books')
                    ->label('Target')
                    ->numeric()
                    ->alignCenter()
                    ->sortable(),

                Tables\Columns\TextColumn::make('current_books')
                    ->label('Tercapai')
                    ->numeric()
                    ->alignCenter()
                    ->sortable(),

                // ✅ Perbaikan: Ganti ProgressColumn dengan ViewColumn
                Tables\Columns\ViewColumn::make('progress_percentage')
                    ->label('Progres')
                    ->view('components.table-progress-bar'),

                Tables\Columns\IconColumn::make('is_completed')
                    ->label('Selesai')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-badge')
                    ->trueColor('success')
                    ->falseIcon('heroicon-o-x-circle')
                    ->falseColor('gray'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('year')
                    ->options(fn () => ReadingGoal::pluck('year', 'year')->unique()->sortDesc()->toArray())
                    ->native(false),
            ])
            ->actions([
                Tables\Actions\Action::make('updateProgress')
                    ->label('Sinkronisasi Progres')
                    ->icon('heroicon-o-arrow-path')
                    ->action(fn (ReadingGoal $record) => $record->updateProgress())
                    ->requiresConfirmation(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReadingGoals::route('/'),
            'create' => Pages\CreateReadingGoal::route('/create'),
            'edit' => Pages\EditReadingGoal::route('/{record}/edit'),
        ];
    }
}
