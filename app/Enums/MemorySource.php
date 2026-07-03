<?php

namespace App\Enums;

enum MemorySource: string
{
    case Ai = 'ai';
    case Human = 'human';

    public function label(): string
    {
        return match ($this) {
            self::Ai => 'IA',
            self::Human => 'Humain',
        };
    }
}
