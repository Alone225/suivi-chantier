<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPayment extends Model
{
    protected $fillable = [
        'payment_schedule_id',
        'paid_date',
        'amount',
        'mode',
        'proof_file',
    ];
    public function paymentSchedule()
    {
        return $this->belongsTo(PaymentSchedule::class);
    }
}
