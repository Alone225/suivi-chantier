<?php 
namespace App\Filament\Resources\Projects\RelationManagers;

use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use App\Models\PaymentSchedule;
use Filament\Actions\EditAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use App\Enums\PaymentScheduleStatus;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\RelationManagers\RelationManager;
use App\Filament\Resources\ClientPayments\ClientPaymentResource;
use Illuminate\Database\Eloquent\Builder;

class PaymentSchedulesRelationManager extends RelationManager
{
    protected static string $relationship = 'paymentSchedules';

    protected static ?string $recordTitleAttribute = 'due_date';

    protected static ?string $title = 'Échéancier de Paiements';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('client_id')
                ->label('Client')
                ->relationship('client', 'name', fn (Builder $query) => $query->where('project_id', $this->ownerRecord->id))
                ->required()
                ->searchable()
                ->preload(),
            DatePicker::make('due_date')
                ->label('Date d\'échéance')
                ->required(),
            TextInput::make('amount')
                ->label('Montant')
                ->numeric()
                ->prefix('FCFA')
                ->required(),
            Select::make('status')
                ->label('Statut')
                ->options(collect(PaymentScheduleStatus::cases())->mapWithKeys(fn ($status) => [$status->value => $status->getLabel()]))
                ->disabled()
                ->dehydrated(false),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('due_date')
                    ->label('Date d\'échéance')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('amount')
                    ->label('Montant Prévu')
                    ->money('XOF')
                    ->sortable(),
                TextColumn::make('paid_amount')
                    ->label('Montant Payé')
                    ->money('XOF')
                    ->color('success'),
                TextColumn::make('balance')
                    ->label('Solde')
                    ->money('XOF')
                    ->color(fn ($record) => $record->balance > 0 ? 'warning' : 'success'),
                BadgeColumn::make('status')
                    ->label('Statut')
                    ->formatStateUsing(fn (PaymentScheduleStatus $state) => $state->getLabel())
                    ->color(fn (PaymentScheduleStatus $state) => $state->getColor())
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['project_id'] = $this->ownerRecord->id;
                        return $data;
                    }),
            ])
            ->actions([
                Action::make('record_payment')
                    ->label('Encaisser')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->url(fn (PaymentSchedule $record): string => ClientPaymentResource::getUrl('create', ['schedule_id' => $record->id, 'amount' => $record->balance]))
                    ->visible(fn (PaymentSchedule $record): bool => $record->balance > 0),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}

