<?php

namespace App\Filament\Resources\PaymentSchedules\Pages;

use App\Filament\Resources\PaymentSchedules\PaymentScheduleResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPaymentSchedule extends ViewRecord
{
    protected static string $resource = PaymentScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
