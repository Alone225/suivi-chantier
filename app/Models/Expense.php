<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Expense extends Model
{
    use HasFactory, LogsActivity;

    protected $guard_name = 'web';

    protected $fillable = [
        'project_id',
        'type',
        'beneficiary',
        'amount',
        'date',
        'description',
        'invoice_file',
        'status',
        'approved_by',
        'approved_at',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new \App\Models\Scopes\ProjectScope);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['type', 'beneficiary', 'amount', 'date', 'description', 'status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
    protected $casts = [
        'status' => \App\Enums\ExpenseStatus::class,
    ];

    public function users()
    {
        return $this->project->users();   // delegate through Project
    }
}
