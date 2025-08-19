<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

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
}
