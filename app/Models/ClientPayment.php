<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class ClientPayment extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'payment_schedule_id',
        'paid_date',
        'amount',
        'mode',
        'proof_file',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['paid_date', 'amount', 'mode'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function paymentSchedule()
    {
        return $this->belongsTo(PaymentSchedule::class);
    }
}
