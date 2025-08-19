<?php

namespace App\Filament\Resources\ClientPayments;

use App\Filament\Resources\ClientPayments\Pages\CreateClientPayment;
use App\Filament\Resources\ClientPayments\Pages\EditClientPayment;
use App\Filament\Resources\ClientPayments\Pages\ListClientPayments;
use App\Filament\Resources\ClientPayments\Pages\ViewClientPayment;
use App\Filament\Resources\ClientPayments\Schemas\ClientPaymentForm;
use App\Filament\Resources\ClientPayments\Schemas\ClientPaymentInfolist;
use App\Filament\Resources\ClientPayments\Tables\ClientPaymentsTable;
use App\Models\ClientPayment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ClientPaymentResource extends Resource
{
    protected static ?string $model = ClientPayment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $recordTitleAttribute = 'amount';

    protected static ?string $navigationLabel = 'Paiements Clients';
    protected static ?string $modelLabel = 'Paiement Client';


    public static function form(Schema $schema): Schema
    {
        return ClientPaymentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ClientPaymentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClientPaymentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClientPayments::route('/'),
            'create' => CreateClientPayment::route('/create'),
            'view' => ViewClientPayment::route('/{record}'),
            'edit' => EditClientPayment::route('/{record}/edit'),
        ];
    }
}
