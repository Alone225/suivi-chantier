<?php

namespace App\Filament\Resources\Clients\RelationManagers;

use App\Enums\PaymentScheduleStatus;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Resources\RelationManagers\RelationManager;

class PaymentSchedulesRelationManager extends RelationManager
{
    protected static string $relationship = 'paymentSchedules';

    protected static ?string $recordTitleAttribute = 'due_date';

    protected static ?string $title = 'Échéanciers de Paiement';


    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('due_date')
                    ->label('Date d\'échéance')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('amount')
                    ->label('Montant Prévu')
                    ->money('XOF')
                    ->sortable(),
                TextColumn::make('paid_amount')
                    ->label('Montant Payé')
                    ->money('XOF')
                    ->color('success'),
                TextColumn::make('balance')
                    ->label('Solde')
                    ->money('XOF')
                    ->color(fn ($record) => $record->balance > 0 ? 'warning' : 'success'),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (PaymentScheduleStatus $state) => $state->label())
                    ->color(fn (PaymentScheduleStatus $state) => $state->getColor())
                    ->sortable(),
            ])
            ->filters([
                //
            ]);
    }
}
