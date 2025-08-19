<?php

namespace App\Filament\Resources\ClientPayments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class ClientPaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('paymentSchedule.project.name')
                    ->label('Projet')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('paymentSchedule.client.name')
                    ->label('Client')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('paid_date')
                    ->label('Date de paiement')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('amount')
                    ->label('Montant')
                    ->money('XOF')
                    ->sortable(),
                BadgeColumn::make('mode')
                    ->label('Mode')
                    ->colors([
                        'primary' => 'Virement',
                        'secondary' => 'Especes',
                        'success' => 'Cheque',
                    ]),
                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('mode')
                    ->label('Mode de paiement')
                    ->options([
                        'Virement' => 'Virement bancaire',
                        'Especes' => 'Espèces',
                        'Cheque' => 'Chèque',
                    ]),
                SelectFilter::make('project')
                    ->label('Projet')
                    ->relationship('paymentSchedule.project', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('client')
                    ->label('Client')
                    ->relationship('paymentSchedule.client', 'name')
                    ->searchable()
                    ->preload()
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
