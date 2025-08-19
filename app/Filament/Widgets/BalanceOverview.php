<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\ClientPayment;
use App\Models\Expense;

class BalanceOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total reçu', ClientPayment::sum('amount')),
            Stat::make('Total dépensé', Expense::sum('amount')),
            Stat::make('Solde global', ClientPayment::sum('amount') - Expense::sum('amount')),
        ];
    }
}
