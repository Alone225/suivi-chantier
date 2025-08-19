<?php

namespace App\Filament\Resources\Projects\RelationManagers;

use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use App\Enums\DocumentCategory;
use Filament\Actions\EditAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn as SpatieMediaLibraryTableColumn;

class DocumentsRelationManager extends RelationManager
{
    protected static string $relationship = 'documents';

    protected static ?string $recordTitleAttribute = 'name';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nom du document')
                    ->required(),
                Select::make('category')
                    ->label('Catégorie')
                    ->options(collect(DocumentCategory::cases())->mapWithKeys(fn ($category) => [$category->value => $category->getLabel()]))
                    ->required(),
                SpatieMediaLibraryFileUpload::make('document')
                    ->collection('documents')
                    ->label('Fichier')
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Document'),
                BadgeColumn::make('category')
                    ->label('Catégorie')
                    ->formatStateUsing(fn (DocumentCategory $state) => $state->getLabel())
                    ->color(fn (DocumentCategory $state) => $state->getColor()),
                TextColumn::make('user.name')
                    ->label('Ajouté par'),
                TextColumn::make('created_at')
                    ->label('Date d\'ajout')
                    ->date('d/m/Y'),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Catégorie')
                    ->options(collect(DocumentCategory::cases())->mapWithKeys(fn ($category) => [$category->value => $category->getLabel()]))
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['user_id'] = auth()->user->id();
                        return $data;
                    }),
            ])
            ->actions([
                Action::make('download')
                    ->label('Télécharger')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn ($record) => $record->getFirstMediaUrl('documents'))
                    ->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }
}