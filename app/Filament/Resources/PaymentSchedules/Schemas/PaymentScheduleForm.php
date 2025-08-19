<?php

namespace App\Filament\Resources\PaymentSchedules\Schemas;

use App\Models\Client;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PaymentScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('project_id')
                    ->label('Projet')
                    ->relationship('project', 'name')
                    ->searchable()
                    ->preload()
                    ->reactive()
                    ->afterStateUpdated(fn ($set) => $set('client_id', null))
                    ->required(),
                Select::make('client_id')
                    ->label('Client')
                    ->options(function ($get) {
                        $project_id = $get('project_id');
                        if (!$project_id) {
                            return [];
                        }
                        return Client::where('project_id', $project_id)->pluck('name', 'id');
                    })
                    ->searchable()
                    ->preload()
                    ->required(),
                DatePicker::make('due_date')
                    ->label('Date d\'échéance')
                    ->required(),
                TextInput::make('amount')
                    ->label('Montant')
                    ->numeric()
                    ->prefix('FCFA')
                    ->required(),
                Select::make('status')
                    ->label('Statut')
                    ->options([
                        'Pending' => 'En attente',
                        'Paid' => 'Payé',
                        'Overdue' => 'En retard',
                    ])
                    ->default('Pending')
                    ->required(),
            ]);
    }
}
