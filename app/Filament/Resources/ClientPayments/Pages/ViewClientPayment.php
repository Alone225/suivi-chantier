<?php

namespace App\Filament\Resources\ClientPayments\Pages;

use App\Filament\Resources\ClientPayments\ClientPaymentResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewClientPayment extends ViewRecord
{
    protected static string $resource = ClientPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
