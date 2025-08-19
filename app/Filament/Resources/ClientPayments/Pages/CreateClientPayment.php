<?php

namespace App\Filament\Resources\ClientPayments\Pages;

use App\Filament\Resources\ClientPayments\ClientPaymentResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\PaymentSchedule;

class CreateClientPayment extends CreateRecord
{
    protected static string $resource = ClientPaymentResource::class;

    public function mount(): void
    {
        parent::mount();

        if (request()->has('schedule_id')) {
            $scheduleId = request('schedule_id');
            $schedule = PaymentSchedule::find($scheduleId);

            if ($schedule) {
                $this->form->fill([
                    'payment_schedule_id' => $scheduleId,
                    'amount' => $schedule->balance,
                ]);
            }
        }
    }
}
