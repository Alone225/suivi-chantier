<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Enums\ExpenseStatus;
use App\Models\Project;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class ProjectInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nom du projet')
                            ->columnSpanFull(),

                        TextEntry::make('address')
                            ->label('Adresse'),

                        TextEntry::make('status')
                            ->label('Statut')
                            ->badge(),

                        TextEntry::make('budget')
                            ->label('Budget initial')
                            ->money('XOF')
                            ->columnSpanFull(),

                        TextEntry::make('approved_expenses')
                            ->label('Dépenses Approuvées')
                            ->money('XOF')
                            ->state(function (Project $record) {
                                return $record->expenses()->where('status', ExpenseStatus::Approuve)->sum('amount');
                            }),

                        TextEntry::make('pending_expenses')
                            ->label('Dépenses En Attente')
                            ->money('XOF')
                            ->color('warning')
                            ->state(function (Project $record) {
                                return $record->expenses()->where('status', ExpenseStatus::EnAttente)->sum('amount');
                            }),

                        TextEntry::make('remaining_budget')
                            ->label('Budget Restant')
                            ->money('XOF')
                            ->color('success')
                            ->state(function (Project $record) {
                                $approvedExpenses = $record->expenses()->where('status', ExpenseStatus::Approuve)->sum('amount');
                                return $record->budget - $approvedExpenses;
                            }),

                        SpatieMediaLibraryImageEntry::make('site_photos')
                            ->collection('site_photos')
                            ->conversion('thumb')
                            ->columnSpanFull(),
                    ])
            ]);
    }
}
