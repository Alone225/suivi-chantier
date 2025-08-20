<?php

namespace App\Filament\Widgets;

use App\Enums\ExpenseStatus;
use App\Models\ClientPayment;
use App\Models\Expense;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BalanceOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalRevenu = ClientPayment::sum('amount');
        $totalDepense = Expense::where('status', ExpenseStatus::Approuve)->sum('amount');

        return [
            Stat::make('Total reçu', number_format($totalRevenu, 0, ',', ' ') . ' FCFA'),
            Stat::make('Total dépensé (Approuvé)', number_format($totalDepense, 0, ',', ' ') . ' FCFA'),
            Stat::make('Solde global', number_format($totalRevenu - $totalDepense, 0, ',', ' ') . ' FCFA'),
            Stat::make('Dépenses en attente', number_format(Expense::where('status', ExpenseStatus::EnAttente)->sum('amount'), 0, ',', ' ') . ' FCFA')
                ->description('Dépenses non incluses dans le solde')
                ->descriptionIcon('heroicon-m-information-circle')
                ->color('warning'),
        ];
    }
}
