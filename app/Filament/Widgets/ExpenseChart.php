<?php

namespace App\Filament\Widgets;

use App\Enums\ExpenseStatus;
use App\Models\Expense;
use Filament\Widgets\ChartWidget;

class ExpenseChart extends ChartWidget
{
    protected ?string $heading = 'Répartition des dépenses approuvées';

    protected function getData(): array
    {
        $types = Expense::where('status', ExpenseStatus::Approuve)
            ->selectRaw('type, SUM(amount) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return [
            'datasets' => [[
                'data' => $types->values(),
                'backgroundColor' => ['#F87171', '#60A5FA', '#34D399', '#A78BFA'],
            ]],
            'labels' => $types->keys(),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
