<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Client extends Model
{
    use HasFactory, LogsActivity;
    
    protected $guard_name = 'web';

    protected $fillable = ['project_id', 'name', 'email', 'phone'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'phone'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected static function booted()
    {
        static::addGlobalScope(new \App\Models\Scopes\ProjectScope);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    public function paymentSchedules()
    {
        return $this->hasMany(PaymentSchedule::class);
    }

    public function clientPayments()
    {
        return $this->hasManyThrough(ClientPayment::class, PaymentSchedule::class);
    }

    public function users()
    {
        return $this->project->users();   // delegate through Project
    }
}
