<?php

namespace App\Filament\Resources\Expenses\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use App\Enums\ExpenseStatus;
use App\Models\Expense;
use Illuminate\Database\Eloquent\Collection;

class ExpensesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('project.name')
                    ->label('Projet')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->colors([
                        'primary' => 'MainOeuvre',
                        'secondary' => 'Materiel',
                        'warning' => 'Transport',
                        'info' => 'Autre',
                    ]),
                TextColumn::make('beneficiary')
                    ->label('Bénéficiaire')
                    ->searchable(),
                TextColumn::make('amount')
                    ->label('Montant')
                    ->money('XOF')
                    ->sortable(),
                TextColumn::make('date')
                    ->label('Date')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn(ExpenseStatus $state) => match ($state) {
                        ExpenseStatus::Brouillon  => 'gray',
                        ExpenseStatus::EnAttente  => 'warning',
                        ExpenseStatus::Approuve   => 'success',
                        ExpenseStatus::Rejete     => 'danger',
                    })
                    ->formatStateUsing(fn(ExpenseStatus $state) => $state->label()),
                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('project_id')
                    ->label('Projet')
                    ->relationship('project', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('type')
                    ->label('Type de dépense')
                    ->options([
                        'MainOeuvre' => 'Main d\'oeuvre',
                        'Materiel' => 'Matériel',
                        'Transport' => 'Transport',
                        'Autre' => 'Autre',
                    ])
            ])
            ->recordActions([

                Action::make('approve')
                    ->label('Approuver')
                    ->action(function (Expense $record) {
                        $record->update([
                            'status' => ExpenseStatus::Approuve,
                            // 'approved_by' => auth()->id(),
                            // 'approved_at' => now(),
                        ]);
                        Notification::make()->title('Dépense approuvée')->success()->send();
                    })
                    ->color('success')
                    ->icon('heroicon-o-check')
                    ->visible(fn(Expense $record) => $record->status === ExpenseStatus::EnAttente),

                Action::make('reject')
                    ->label('Rejeter')
                    ->action(fn(Expense $record) => $record->update(['status' => ExpenseStatus::Rejete]))
                    ->color('danger')
                    ->icon('heroicon-o-x-mark')
                    ->visible(fn(Expense $record) => $record->status === ExpenseStatus::EnAttente),

                ViewAction::make(),
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    BulkAction::make('approve')
                        ->label('Approuver la sélection')
                        ->action(function (Collection $records) {
                            $records->each->update([
                                'status' => ExpenseStatus::Approuve,
                                // 'approved_by' => auth()->id(),
                                // 'approved_at' => now(),
                            ]);
                        })
                        ->color('success')
                        ->icon('heroicon-o-check'),
                    BulkAction::make('reject')
                        ->label('Rejeter la sélection')
                        ->action(fn (Collection $records) => $records->each->update(['status' => ExpenseStatus::Rejete]))
                        ->color('danger')
                        ->icon('heroicon-o-x-mark'),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
