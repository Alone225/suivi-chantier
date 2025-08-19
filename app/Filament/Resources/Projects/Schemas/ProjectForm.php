<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nom du projet')
                    ->required(),

                TextInput::make('address')
                    ->label('Adresse')
                    ->required(),

                TextInput::make('budget')
                    ->label('Budget')
                    ->numeric()
                    ->prefix('FCFA')
                    ->required(),

                DatePicker::make('start_date')
                    ->label('Date de début')
                    ->required(),

                DatePicker::make('end_date')
                    ->label('Date de fin')
                    ->required(),

                Select::make('status')
                    ->label('Statut')
                    ->options([
                        'EnCours' => 'En cours',
                        'Termine' => 'Terminé',
                        'Annule'  => 'Annulé',
                    ])
                    ->default('EnCours')
                    ->required(),

                SpatieMediaLibraryFileUpload::make('site_photos')
                    ->collection('site_photos')
                    ->image()
                    ->multiple()
                    ->reorderable(),
            ]);
    }
}
