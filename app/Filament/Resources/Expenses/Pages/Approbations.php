<?php

namespace App\Filament\Pages;

use App\Enums\ExpenseStatus;
use App\Models\Expense;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Illuminate\Database\Eloquent\Builder;

class Approbations extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationLabel = 'Approbations';
    protected static string|\UnitEnum|null $navigationGroup = 'Finance';
    protected static ?int $navigationSort = 3;

    public static function shouldRegisterNavigation(): bool
    {
        //return auth()->user()->hasAnyRole(['Admin', 'Promoteur']);
        return true;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Expense::query()
                    ->where('status', ExpenseStatus::EnAttente)
                    ->with(['project', 'beneficiary'])
            )
            ->columns([
                TextColumn::make('project.name')->label('Projet'),
                TextColumn::make('beneficiary')->label('Bénéficiaire'),
                TextColumn::make('amount')->money('EUR')->label('Montant'),
                TextColumn::make('date')->date('d/m/Y')->label('Date'),
            ])
            ->actions([
                Action::make('approve')
                    ->label('Approuver')
                    ->action(fn (Expense $record) => $record->update(['status' => ExpenseStatus::Approuve]))
                    ->color('success')
                    ->icon('heroicon-o-check'),
                Action::make('reject')
                    ->label('Rejeter')
                    ->action(fn (Expense $record) => $record->update(['status' => ExpenseStatus::Rejete]))
                    ->color('danger')
                    ->icon('heroicon-o-x-mark'),
            ])
            ->defaultSort('date', 'desc');
    }
}