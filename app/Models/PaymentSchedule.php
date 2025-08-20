<?php

namespace App\Models;

use App\Enums\PaymentScheduleStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class PaymentSchedule extends Model
{
    use HasFactory, LogsActivity;

    protected $guard_name = 'web';

    protected static function booted()
    {
        static::addGlobalScope(new \App\Models\Scopes\ProjectScope);
    }

    protected $fillable = ['project_id', 'client_id', 'due_date', 'amount', 'status'];

    protected $casts = [
        'due_date' => 'date',
        'status' => PaymentScheduleStatus::class,
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['due_date', 'amount', 'status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
    public function payments()
    {
        return $this->hasMany(ClientPayment::class);
    }

    public function getPaidAmountAttribute()
    {
        return $this->payments()->sum('amount');
    }

    public function getBalanceAttribute()
    {
        return $this->amount - $this->paid_amount;
    }

    public function updateStatus()
    {
        $paidAmount = $this->paid_amount;
        $newStatus = $this->status;

        if ($paidAmount <= 0) {
            $newStatus = PaymentScheduleStatus::PENDING;
        } elseif ($paidAmount < $this->amount) {
            $newStatus = PaymentScheduleStatus::PARTIALLY_PAID;
        } elseif ($paidAmount >= $this->amount) {
            $newStatus = PaymentScheduleStatus::PAID;
        }

        if ($this->due_date->isPast() && $newStatus !== PaymentScheduleStatus::PAID) {
            $newStatus = PaymentScheduleStatus::OVERDUE;
        }

        if ($newStatus !== $this->status) {
            $this->update(['status' => $newStatus]);
        }
    }

    public function users()
    {
        return $this->project->users();   // delegate through Project
    }
}
