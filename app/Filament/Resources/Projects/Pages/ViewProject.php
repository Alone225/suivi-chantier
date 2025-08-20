<?php

namespace App\Filament\Resources\Projects\Pages;

use App\Enums\ExpenseStatus;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Tabs\Tab;
use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Resources\Projects\Widgets\BudgetBurnChart;
use App\Filament\Resources\Projects\Widgets\FinancialOverview;

use App\Filament\Resources\Projects\RelationManagers\DocumentsRelationManager;
use App\Filament\Resources\Projects\RelationManagers\ExpensesRelationManager;
use App\Filament\Resources\Projects\RelationManagers\PaymentSchedulesRelationManager;
use App\Filament\Resources\Projects\RelationManagers\TasksRelationManager;
use App\Filament\Resources\Projects\Widgets\ProjectProfitabilityWidget;

class ViewProject extends ViewRecord
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            FinancialOverview::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadPdf')
                ->label('Télécharger le Rapport')
                ->color('success')
                ->icon('heroicon-o-document-arrow-down')
                ->url(route('project.report.pdf', ['project' => $this->record]))
                ->openUrlInNewTab(),
            EditAction::make(),
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            BudgetBurnChart::class,
            
        ];
    }
}
