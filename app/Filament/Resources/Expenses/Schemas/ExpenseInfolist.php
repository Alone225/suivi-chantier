<?php

namespace App\Filament\Resources\Expenses\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ColorEntry;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Illuminate\Support\Facades\Storage;
use App\Enums\ExpenseStatus;

class ExpenseInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)
                    ->schema([
                        TextEntry::make('project.name')
                            ->label('Projet'),

                        TextEntry::make('type')
                            ->label('Type')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'MainOeuvre' => 'primary',
                                'Materiel'   => 'secondary',
                                'Transport'  => 'warning',
                                'Autre'      => 'info',
                            }),

                        TextEntry::make('beneficiary')
                            ->label('Bénéficiaire'),

                        TextEntry::make('amount')
                            ->label('Montant')
                            ->money('eur'),

                        TextEntry::make('date')
                            ->label('Date')
                            ->date('d/m/Y'),
                        TextEntry::make('status')
                            ->badge()
                            ->formatStateUsing(fn(ExpenseStatus $state) => $state->label()),
                        TextEntry::make('invoice_file')
                            ->label('Facture')
                            ->url(fn($record) => $record->invoice_file ? Storage::url($record->invoice_file) : null)
                            ->openUrlInNewTab(),

                        TextEntry::make('description')
                            ->label('Description')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
