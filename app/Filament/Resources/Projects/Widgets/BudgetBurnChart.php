<?php

namespace App\Filament\Resources\Projects\Widgets;

use App\Models\Project;
use Filament\Widgets\ChartWidget;
use Illuminate\Database\Eloquent\Model;

class BudgetBurnChart extends ChartWidget
{
    protected  ?string $heading = 'Budget vs Dépenses';

    public ?Model $record = null;   // bound by Filament when used on ViewPage

    protected function getData(): array
    {
        $project = $this->record;   // current project
        $budget  = (float) $project->budget;
        $spent   = (float) $project->expenses()->sum('amount');
        $rest    = max($budget - $spent, 0);

        return [
            'datasets' => [
                [
                    'label'           => 'Montant (FCFA)',
                    'data'            => [$budget, $spent, $rest],
                    'backgroundColor' => ['#3b82f6', '#ef4444', '#22c55e'], // blue, red, green
                    'borderWidth'     => 0,
                ],
            ],
            'labels' => ['Budget prévu', 'Dépensé', 'Restant'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}