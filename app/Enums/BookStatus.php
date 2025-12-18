<?php

namespace App\Enums;

enum BookStatus: string
{
    case WANT_TO_READ = 'want_to_read';
    case READING = 'reading';
    case COMPLETED = 'completed';

    public function getLabel(): string
    {
        return match ($this) {
            self::WANT_TO_READ => 'Ingin Dibaca',
            self::READING => 'Sedang Dibaca',
            self::COMPLETED => 'Selesai Dibaca',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::WANT_TO_READ => 'gray',
            self::READING => 'info',
            self::COMPLETED => 'success',
        };
    }
}
