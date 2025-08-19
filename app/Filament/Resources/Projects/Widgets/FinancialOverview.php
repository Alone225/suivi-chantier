<?php

namespace App\Filament\Resources\Projects\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Model;

class FinancialOverview extends BaseWidget
{
    public ?Model $record = null;

    protected function getStats(): array
    {
        if (!$this->record) {
            return [];
        }

        $totalPaid = $this->record->paymentSchedules->sum('paid_amount');
        $balance = $this->record->budget - $totalPaid;

        return [
            Stat::make('Budget Total', number_format($this->record->budget, 0,".", " ") . ' FCFA')
                ->description('Montant total du projet')
                ->color('primary'),
            Stat::make('Total Encaissé', number_format($totalPaid, 0,".", " ") . ' FCFA')
                ->description('Montant payé par le client')
                ->color('success'),
            Stat::make('Solde Restant', number_format($balance, 0,".", " ") . ' FCFA')
                ->description('Montant restant à payer')
                ->color($balance > 0 ? 'warning' : 'success'),
        ];
    }
}
