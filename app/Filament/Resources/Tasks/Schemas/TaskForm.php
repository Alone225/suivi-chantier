<?php

namespace App\Filament\Resources\Tasks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        
        return $schema
            ->components([
                Select::make('project_id')
                 ->label('Projet')
                    ->relationship('project', 'name')
                    ->required(),
                TextInput::make('name')
                    ->label('Nom de la tâche')
                    ->required(),
                RichEditor::make('description')
                    ->label('Description')
                    ->columnSpanFull(),
                Select::make('status')
                    ->label('Statut')
                    ->options([
                        'todo' => 'À faire',
                        'in_progress' => 'En cours',
                        'done' => 'Terminé',
                    ])
                    ->required()
                    ->default('todo'),
                DatePicker::make('due_date')
                    ->label('Date d\'échéance')
                    ->required(),
            ]);
    }
}
