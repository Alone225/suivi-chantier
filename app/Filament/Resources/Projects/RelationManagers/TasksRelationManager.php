<?php

namespace App\Filament\Resources\Projects\RelationManagers;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\CreateAction;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class TasksRelationManager extends RelationManager
{
    protected static string $relationship = 'tasks';
    protected static bool $canView = true;
    protected static ?string $recordTitleAttribute = 'name';

    public  function form(Schema $schema): Schema
    {
        return  $schema->components([
            TextInput::make('name')
                ->required(),
            RichEditor::make('description')
                ->columnSpanFull(),
            Select::make('status')
                ->options([
                    'todo' => 'To Do',
                    'in_progress' => 'In Progress',
                    'done' => 'Done',
                ])
                ->required()
                ->default('todo'),
            DatePicker::make('due_date'),
        ]);
    }

    public  function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                BadgeColumn::make('status')
                    ->colors([
                        'primary' => 'todo',
                        'warning' => 'in_progress',
                        'success' => 'done',
                    ])
                    ->searchable(),
                TextColumn::make('due_date')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'todo' => 'To Do',
                        'in_progress' => 'In Progress',
                        'done' => 'Done',
                    ])
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }

    public function isReadOnly(): bool
    {
        return true;
    }

    public function canView(Model $ownerRecord): bool
    {
        return false;
    }
}
