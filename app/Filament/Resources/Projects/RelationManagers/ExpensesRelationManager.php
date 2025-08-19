<?php

namespace App\Filament\Resources\Projects\RelationManagers;

use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ExpensesRelationManager extends RelationManager
{
    protected static string $relationship = 'expenses';

    protected static ?string $recordTitleAttribute = 'description';

    protected static ?string $title = 'Dépenses';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\BadgeColumn::make('type')
                    ->label('Type')
                    ->colors([
                        'primary' => 'MainOeuvre',
                        'secondary' => 'Materiel',
                        'warning' => 'Transport',
                        'info' => 'Autre',
                    ]),
                Tables\Columns\TextColumn::make('beneficiary')
                    ->label('Bénéficiaire')
                    ->searchable(),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Montant')
                    ->money('eur')
                    ->sortable(),
                Tables\Columns\TextColumn::make('date')
                    ->label('Date')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->searchable()
                    ->limit(50),
            ])
            ->filters([
                //
            ]);
    }
    
    public function canView(Model $ownerRecord): bool
    {
        return false;
    }
    
}
