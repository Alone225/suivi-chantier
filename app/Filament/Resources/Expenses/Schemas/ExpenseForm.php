<?php

namespace App\Filament\Resources\Expenses\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExpenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('project_id')
                    ->label('Projet')
                    ->relationship('project', 'name')
                    ->required(),
                Select::make('type')
                    ->label('Type de dépense')
                    ->options([
                        'MainOeuvre' => "Main d'oeuvre",
                        'Materiel' => 'Matériel',
                        'Transport' => 'Transport',
                        'Autre' => 'Autre',
                    ])
                    ->required(),
                TextInput::make('beneficiary')
                    ->label('Bénéficiaire')
                    ->required(),
                TextInput::make('amount')
                    ->label('Montant')
                    ->numeric()
                    ->prefix('FCFA')
                    ->required(),
                DatePicker::make('date')
                    ->label('Date')
                    ->required(),
                FileUpload::make('invoice_file')
                    ->label('Facture (Fichier)')
                    ->disk('public')
                    ->directory('invoices')
                    ->required(),
                Textarea::make('description')
                    ->label('Description'),
            ]);
    }
}
