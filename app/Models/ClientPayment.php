<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class ClientPayment extends Model
{
    use HasFactory, LogsActivity;

    protected $guard_name = 'web';

    protected $fillable = [
        'payment_schedule_id',
        'paid_date',
        'amount',
        'mode',
        'proof_file',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new \App\Models\Scopes\ProjectPaymentScope);
    }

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

    public function users()
    {
        return $this->paymentSchedule->project->users();   // delegate through Project
    }
}
