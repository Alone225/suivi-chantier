<?php

namespace App\Observers;

use App\Models\ClientPayment;

class ClientPaymentObserver
{
    /**
     * Handle the ClientPayment "created" event.
     */
    public function saved(ClientPayment $clientPayment): void
    {
        $clientPayment->paymentSchedule->updateStatus();
    }

    /**
     * Handle the ClientPayment "deleted" event.
     */
    public function deleted(ClientPayment $clientPayment): void
    {
        // When a payment is deleted, we check if the schedule still exists
        // and if so, we update its status.
        if ($clientPayment->paymentSchedule) {
            $clientPayment->paymentSchedule->updateStatus();
        }
    }

    public function created(ClientPayment $payment)
    {
        $payment->paymentSchedule->project->users
            ->each(fn($user) => $user->notify(
                new \App\Notifications\InAppNotification(
                    'Paiement enregistré',
                    "{$payment->amount} € reçu le " . \Illuminate\Support\Carbon::parse($payment->paid_date)->format('d/m'),
                    route('filament.admin.resources.payment-schedules.view', $payment->paymentSchedule)
                )
            ));
    }
}
