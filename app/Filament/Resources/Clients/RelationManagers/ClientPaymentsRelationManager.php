<?php

namespace App\Filament\Resources\Clients\RelationManagers;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Resources\RelationManagers\RelationManager;

class ClientPaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'clientPayments';

    protected static ?string $recordTitleAttribute = 'amount';

    protected static ?string $title = 'Paiements';


    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('paymentSchedule.due_date')
                    ->label('Échéance')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('amount')
                    ->label('Montant Payé')
                    ->money('XOF')
                    ->sortable(),
                TextColumn::make('paid_date')
                    ->label('Date de paiement')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('mode')
                    ->label('Mode'),
            ])
            ->filters([
                //
            ]);
    }
}
