<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
class ClientInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)
                    ->schema([
                        TextEntry::make('project.name')
                            ->label('Projet'),
                        TextEntry::make('name')
                            ->label('Nom'),
                        TextEntry::make('email')
                            ->label('Adresse e-mail')
                            ->icon('heroicon-o-envelope'),
                        TextEntry::make('phone')
                            ->label('Téléphone')
                            ->icon('heroicon-o-phone'),
                    ])
            ]);
    }
}
