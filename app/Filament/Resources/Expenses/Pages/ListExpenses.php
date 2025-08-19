<?php

namespace App\Filament\Resources\Expenses\Pages;

use App\Enums\ExpenseStatus;
use App\Filament\Resources\Expenses\ExpenseResource;
use App\Models\Expense;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListExpenses extends ListRecords
{
    protected static string $resource = ExpenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Toutes les dépenses'),
            'draft' => Tab::make('Brouillons')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', ExpenseStatus::Brouillon)),
            'pending' => Tab::make('En attente')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', ExpenseStatus::EnAttente))
                ->badge(Expense::query()->where('status', ExpenseStatus::EnAttente)->count()),
            'approved' => Tab::make('Approuvées')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', ExpenseStatus::Approuve)),
            'rejected' => Tab::make('Rejetées')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', ExpenseStatus::Rejete)),
        ];
    }
}
