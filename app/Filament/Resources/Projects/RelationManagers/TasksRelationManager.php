<?php

namespace App\Filament\Resources\Projects\RelationManagers;

use App\Models\User;
use Filament\Forms\Form;
use App\Enums\TaskStatus;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Tables\Filters\SelectFilter;
use Filament\Resources\RelationManagers\RelationManager;

class TasksRelationManager extends RelationManager
{
    protected static string $relationship = 'tasks';
    protected static ?string $recordTitleAttribute = 'name';
    protected static bool $isLazy = false;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nom de la tâche')
                ->required(),
            Select::make('user_id')
                ->label('Responsable')
                ->options(User::all()->pluck('name', 'id'))
                ->searchable(),
            Select::make('status')
                ->label('Statut')
                ->options(collect(TaskStatus::cases())->mapWithKeys(fn ($status) => [$status->value => $status->getLabel()]))
                ->required()
                ->default(TaskStatus::Todo->value),
            DatePicker::make('due_date')
                ->label('Date d\'échéance'),
            RichEditor::make('description')
                ->label('Description')
                ->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Tâche')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Responsable'),
                BadgeColumn::make('status')
                    ->label('Statut')
                    ->formatStateUsing(fn (TaskStatus $state) => $state->getLabel())
                    ->color(fn (TaskStatus $state) => $state->getColor()),
                TextColumn::make('due_date')
                    ->label('Échéance')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options(collect(TaskStatus::cases())->mapWithKeys(fn ($status) => [$status->value => $status->getLabel()])),
                SelectFilter::make('user_id')
                    ->label('Responsable')
                    ->relationship('user', 'name')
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
}
