<?php

namespace App\Enums;

enum ExpenseStatus: string
{
    case Brouillon  = 'draft';
    case EnAttente  = 'pending';
    case Approuve   = 'approved';
    case Rejete     = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Brouillon  => 'Brouillon',
            self::EnAttente  => 'En attente',
            self::Approuve   => 'Approuvé',
            self::Rejete     => 'Rejeté',
        };
    }
}