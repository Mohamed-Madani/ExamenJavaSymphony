<?php

namespace App\Enum;

enum TypeMateriel: string
{
    case CHAISE = 'chaise';
    case BACHE  = 'bache';
    case SONO   = 'sono';

    public function libelle(): string
    {
        return match ($this) {
            self::CHAISE => 'Chaise',
            self::BACHE  => 'Bâche',
            self::SONO   => 'Sono',
        };
    }
}