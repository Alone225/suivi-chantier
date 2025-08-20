<?php

namespace App\Filament\Resources\Projects\Tables;

use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nom')
                    ->searchable(),
                TextColumn::make('address')
                    ->label('Adresse')
                    ->searchable(),
                TextColumn::make('start_date')
                    ->label('Date de début')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('end_date')
                    ->label('Date de fin')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('budget')
                    ->label('Budget')
                    ->money('XOF')
                    ->sortable(),
                BadgeColumn::make('status')
                    ->label('Statut')
                    ->colors([
                        'primary' => 'EnCours',
                        'success' => 'Termine',
                        'danger' => 'Annule',
                    ]),
                SpatieMediaLibraryImageColumn::make('site_photos')
                    ->collection('site_photos')
                    ->conversion('thumb')
                    ->stacked()
                    ->limit(3),
                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Modifié le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'EnCours' => 'En cours',
                        'Termine' => 'Terminé',
                        'Annule'  => 'Annulé',
                    ])
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('export')
                        ->label('Export to CSV')
                        ->icon('heroicon-o-document-arrow-down')
                        ->action(function ($records) {
                            return new StreamedResponse(function () use ($records) {
                                $handle = fopen('php://output', 'w');

                                fputcsv($handle, ['ID', 'Name', 'Address', 'Start Date', 'End Date', 'Budget', 'Status']);

                                $records->each(function ($project) use ($handle) {
                                    fputcsv($handle, [
                                        $project->id,
                                        $project->name,
                                        $project->address,
                                        $project->start_date,
                                        $project->end_date,
                                        $project->budget,
                                        $project->status,
                                    ]);
                                });

                                fclose($handle);
                            }, 200, [
                                'Content-Type' => 'text/csv',
                                'Content-Disposition' => 'attachment; filename="projects.csv"',
                            ]);
                        }),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
