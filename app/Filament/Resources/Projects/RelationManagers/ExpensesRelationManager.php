<?php 
namespace App\Filament\Resources\Projects\RelationManagers;

use App\Models\Expense;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Enums\ExpenseStatus;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Tables\Filters\SelectFilter;
use App\Filament\Resources\Expenses\Schemas\ExpenseForm;
use Filament\Resources\RelationManagers\RelationManager;

class ExpensesRelationManager extends RelationManager
{
    protected static string $relationship = 'expenses';

    protected static ?string $recordTitleAttribute = 'description';

    protected static ?string $title = 'Dépenses';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
          
                TextInput::make('beneficiary')
                    ->label('Bénéficiaire')
                    ->required(),
                TextInput::make('amount')
                    ->label('Montant')
                    ->numeric()
                    ->prefix('FCFA')
                    ->required(),
                DatePicker::make('date')
                    ->label('Date')
                    ->required(),
                FileUpload::make('invoice_file')
                    ->label('Facture (Fichier)')
                    ->disk('public')
                    ->directory('invoices')
                    ->required(),
                Textarea::make('description')
                    ->label('Description'),
        ]);
    }
    
    public function table(Table $table): Table
    {
        return $table
            ->columns([
                BadgeColumn::make('type')
                    ->label('Type')
                    ->colors([
                        'primary' => 'MainOeuvre',
                        'secondary' => 'Materiel',
                        'warning' => 'Transport',
                        'info' => 'Autre',
                    ]),
                TextColumn::make('beneficiary')
                    ->label('Bénéficiaire')
                    ->searchable(),
                TextColumn::make('amount')
                    ->label('Montant')
                    ->money('XOF')
                    ->sortable(),
                BadgeColumn::make('status')
                    ->label('Statut')
                    ->formatStateUsing(fn (ExpenseStatus $state) => $state->label())
                    ->color(fn (ExpenseStatus $state) => match ($state) {
                        ExpenseStatus::Brouillon => 'gray',
                        ExpenseStatus::EnAttente => 'warning',
                        ExpenseStatus::Approuve => 'success',
                        ExpenseStatus::Rejete => 'danger',
                    }),
                TextColumn::make('date')
                    ->label('Date')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options(collect(ExpenseStatus::cases())->mapWithKeys(fn ($status) => [$status->value => $status->label()]))
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->actions([
                Action::make('approve')
                    ->label('Approuver')
                    ->action(function (Expense $record) {
                        $record->update([
                            'status' => ExpenseStatus::Approuve,
                           
                        ]);
                        Notification::make()->title('Dépense approuvée')->success()->send();
                    })
                    ->color('success')
                    ->icon('heroicon-o-check')
                    ->visible(fn(Expense $record) => $record->status === ExpenseStatus::EnAttente),
                Action::make('reject')
                    ->label('Rejeter')
                    ->action(fn(Expense $record) => $record->update(['status' => ExpenseStatus::Rejete]))
                    ->color('danger')
                    ->icon('heroicon-o-x-mark')
                    ->visible(fn(Expense $record) => $record->status === ExpenseStatus::EnAttente),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
