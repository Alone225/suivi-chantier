<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
 
class ProjectInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nom du projet')
                            ->columnSpanFull(),
                        TextEntry::make('address')
                            ->label('Adresse'),
                        TextEntry::make('budget')
                            ->label('Budget')
                            ->money('eur'),
                        TextEntry::make('start_date')
                            ->label('Date de début')
                            ->date('d/m/Y'),
                        TextEntry::make('end_date')
                            ->label('Date de fin')
                            ->date('d/m/Y'),
                        TextEntry::make('status')
                            ->label('Statut')
                            ->badge()
                            ->colors([
                                'primary' => 'EnCours',
                                'success' => 'Termine',
                                'danger' => 'Annule',
                            ]),
                        SpatieMediaLibraryImageEntry::make('site_photos')
                            ->collection('site_photos')
                            ->conversion('thumb'),
                    ])
            ]);
    }
}
