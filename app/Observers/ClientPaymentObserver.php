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
}