<?php

namespace App\Filament\Resources\PaymentSchedules;

use App\Filament\Resources\PaymentSchedules\Pages\CreatePaymentSchedule;
use App\Filament\Resources\PaymentSchedules\Pages\EditPaymentSchedule;
use App\Filament\Resources\PaymentSchedules\Pages\ListPaymentSchedules;
use App\Filament\Resources\PaymentSchedules\Pages\ViewPaymentSchedule;
use App\Filament\Resources\PaymentSchedules\Schemas\PaymentScheduleForm;
use App\Filament\Resources\PaymentSchedules\Schemas\PaymentScheduleInfolist;
use App\Filament\Resources\PaymentSchedules\Tables\PaymentSchedulesTable;
use App\Models\PaymentSchedule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PaymentScheduleResource extends Resource
{
    protected static ?string $model = PaymentSchedule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $recordTitleAttribute = 'due_date';

    protected static ?string $navigationLabel = 'Échéancier';
    protected static ?string $modelLabel = 'Échéance';


    public static function form(Schema $schema): Schema
    {
        return PaymentScheduleForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PaymentScheduleInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaymentSchedulesTable::configure($table);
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
            'index' => ListPaymentSchedules::route('/'),
            'create' => CreatePaymentSchedule::route('/create'),
            'view' => ViewPaymentSchedule::route('/{record}'),
            'edit' => EditPaymentSchedule::route('/{record}/edit'),
        ];
    }
}
