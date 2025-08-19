<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = ['project_id', 'type', 'beneficiary', 'amount', 'date', 'description', 'invoice_file'];

    public function project() { return $this->belongsTo(Project::class); }
}
