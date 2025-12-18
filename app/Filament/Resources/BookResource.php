<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookResource\Pages;
use App\Models\Book;
use App\Enums\BookStatus; // <-- Tambahkan import ini
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BookResource extends Resource
{
    protected static ?string $model = Book::class;
    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationGroup = 'Manajemen Buku';
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Group::make()->schema([
                Forms\Components\Section::make('Informasi Utama')
                    ->description('Detail dasar mengenai buku.')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Buku')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn(string $operation, $state, Forms\Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null)
                            ->maxLength(255),
                        Forms\Components\TextInput::make('author')
                            ->label('Penulis')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(5)
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Status & Progres')
                    ->description('Lacak progres membaca dan berikan rating.')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options(BookStatus::class) // <-- Gunakan Enum di sini
                            ->required()
                            ->default(BookStatus::WANT_TO_READ)
                            ->native(false),
                        Forms\Components\Select::make('rating')
                            ->label('Rating')
                            ->options(array_combine(range(1, 5), range(1, 5)))
                            ->helperText('Berikan rating dari 1 sampai 5 bintang.')
                            ->native(false),
                        Forms\Components\DatePicker::make('started_reading_at')
                            ->label('Tanggal Mulai Baca'),
                        Forms\Components\DatePicker::make('finished_reading_at')
                            ->label('Tanggal Selesai Baca'),
                    ])->columns(2),
            ])->columnSpan(['lg' => 2]),

            Forms\Components\Group::make()->schema([
                Forms\Components\Section::make('Detail Publikasi')
                    ->schema([
                        Forms\Components\FileUpload::make('cover_image')
                            ->label('Sampul Buku')
                            ->image()
                            ->imageEditor()
                            ->directory('book-covers')
                            ->maxSize(1024), // 1MB
                        Forms\Components\Select::make('category_id')
                            ->label('Kategori')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm(fn(Form $form) => CategoryResource::form($form))
                            ->native(false),
                        Forms\Components\TextInput::make('published_year')
                            ->label('Tahun Terbit')
                            ->numeric()
                            ->minValue(1000)
                            ->maxValue(now()->year),
                        Forms\Components\TextInput::make('total_pages')
                            ->label('Total Halaman')
                            ->numeric()
                            ->minValue(1),
                        Forms\Components\TextInput::make('isbn')
                            ->label('ISBN')
                            ->unique(Book::class, 'isbn', ignoreRecord: true)
                            ->maxLength(20),
                    ]),
            ])->columnSpan(['lg' => 1]),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')
                    ->label('')
                    ->circular(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->description(fn(Book $record): string => "oleh {$record->author}"),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn ($record) => $record->category?->color ?? 'gray')
                    ->formatStateUsing(fn ($state) => $state ?? 'N/A')
                    ->searchable(),
                Tables\Columns\IconColumn::make('rating')
                    ->label('Rating')
                    ->icon('heroicon-s-star')
                    ->color('warning')
                    ->getStateUsing(fn (Book $record) => range(1, $record->rating)),

                // --- PERBAIKAN DI SINI ---
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    // Ubah type-hint dari string ke BookStatus
                    ->formatStateUsing(fn (BookStatus $state): string => $state->getLabel())
                    // Ubah type-hint dan gunakan method dari Enum
                    ->color(fn (BookStatus $state): string => $state->getColor()),
                // --- AKHIR PERBAIKAN ---

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Ditambahkan')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(collect(BookStatus::cases())->mapWithKeys(fn($status) => [$status->value => $status->getLabel()])) // <-- Gunakan Enum
                    ->native(false),
                Tables\Filters\SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->multiple()
                    ->native(false),
                Tables\Filters\Filter::make('has_rating')
                    ->query(fn (Builder $query) => $query->whereNotNull('rating'))
                    ->toggle()
                    ->label('Memiliki Rating'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('markAsCompleted')
                        ->label('Tandai Selesai')
                        ->icon('heroicon-o-check-badge')
                        ->action(fn (Collection $records) => $records->each->update([
                            'status' => BookStatus::COMPLETED, // <-- Gunakan Enum
                            'finished_reading_at' => now()
                        ]))
                        ->deselectRecordsAfterCompletion(),
                ]),
            ])
            ->emptyStateHeading('Belum Ada Buku')
            ->emptyStateDescription('Mulai tambahkan koleksi buku Anda sekarang.');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBooks::route('/'),
            'create' => Pages\CreateBook::route('/create'),
            'edit' => Pages\EditBook::route('/{record}/edit'),
        ];
    }
}
