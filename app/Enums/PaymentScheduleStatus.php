<?php

namespace App\Enums;

enum PaymentScheduleStatus: string
{
    case PENDING = 'Pending';
    case PARTIALLY_PAID = 'partially_paid';
    case PAID = 'Paid';
    case OVERDUE = 'Overdue';

    public function getLabel(): string
    {
        return match ($this) {
            self::PENDING => 'À venir',
            self::PARTIALLY_PAID => 'Partiellement Payé',
            self::PAID => 'Payé',
            self::OVERDUE => 'En Retard',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::PENDING => 'primary',
            self::PARTIALLY_PAID => 'warning',
            self::PAID => 'success',
            self::OVERDUE => 'danger',
        };
    }
}
