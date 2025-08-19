<?php

namespace App\Filament\Resources\ClientPayments\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Infolists\Components\BadgeEntry;
use Illuminate\Support\Facades\Storage;

class ClientPaymentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('paymentSchedule.project.name')
                    ->label('Projet'),
                TextEntry::make('paymentSchedule.client.name')
                    ->label('Client'),
                TextEntry::make('paid_date')
                    ->label('Date de paiement')
                    ->date('d/m/Y'),
                TextEntry::make('amount')
                    ->label('Montant')
                    ->money('eur'),
                TextEntry::make('mode')
                    ->label('Mode')
                     ->badge()
                    ->colors([
                        'primary' => 'Virement',
                        'secondary' => 'Especes',
                        'success' => 'Cheque',
                    ]),
                TextEntry::make('proof_file')
                    ->label('Preuve')
                    ->url(fn ($record) => $record->proof_file ? Storage::url($record->proof_file) : null)
                    ->openUrlInNewTab()
                    ->visible(fn ($record) => $record->proof_file),
                TextEntry::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i'),
                TextEntry::make('updated_at')
                    ->label('Mis à jour le')
                    ->dateTime('d/m/Y H:i'),
            ]);
    }
}
