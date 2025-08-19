<?php

namespace App\Filament\Resources\ClientPayments\Schemas;

use App\Models\PaymentSchedule;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ClientPaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('payment_schedule_id')
                    ->label('Échéance de paiement')
                    ->relationship('paymentSchedule', 'id')
                    ->getOptionLabelFromRecordUsing(fn (PaymentSchedule $record) => "{$record->project->name} - {$record->client->name}")
                    ->searchable()
                    ->preload()
                    ->reactive()
                    ->afterStateUpdated(function ($set, $state) {
                        $schedule = PaymentSchedule::find($state);
                        if ($schedule) {
                            $set('amount', $schedule->amount);
                        }
                    })
                    ->required(),
                TextInput::make('amount')
                    ->label('Montant')
                    ->numeric()
                    ->prefix('FCFA')
                    ->required(),
                DatePicker::make('paid_date')
                    ->label('Date de paiement')
                    ->required(),
                Select::make('mode')
                    ->label('Mode de paiement')
                    ->options([
                        'Virement' => 'Virement bancaire',
                        'Especes' => 'Espèces',
                        'Cheque' => 'Chèque',
                    ])
                    ->required(),
                FileUpload::make('proof_file')
                    ->label('Justificatif de paiement')
                    ->disk('public')
                    ->directory('proofs'),
            ]);
    }
}
