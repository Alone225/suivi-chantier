<?php

namespace App\Filament\Resources\Projects\Widgets;

use App\Enums\ExpenseStatus;
use Filament\Widgets\Widget;
use Illuminate\Database\Eloquent\Model;

class ProjectProfitabilityWidget extends Widget
{
    protected string $view = 'filament.resources.projects.tabs.profitability';

    public ?Model $record = null;

    protected function getViewData(): array
    {
        $income = $this->record->paymentSchedules->sum('paid_amount');
        $expenses = $this->record->expenses()->where('status', ExpenseStatus::Approuve)->sum('amount');
        $profit = $income - $expenses;
        $margin = $income > 0 ? round(($profit / $income) * 100, 2) : 0;

        return [
            'income' => $income,
            'expenses' => $expenses,
            'profit' => $profit,
            'margin' => $margin,
        ];
    }
    
    public static function getSort(): int
    {
        return -1;
    }
}
