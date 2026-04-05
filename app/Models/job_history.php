<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Job_History extends Model
{
    protected $table = 'job_history';
    // Karena primary key-nya composite (employee_id + start_date), incrementing harus false
    public $incrementing = false;

    protected $fillable = [
        'employee_id', 'start_date', 'end_date', 
        'job_id', 'departement_id'
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'employee_id');
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class, 'job_id', 'job_id');
    }

    public function departement(): BelongsTo
    {
        return $this->belongsTo(Departement::class, 'departement_id', 'departement_id');
    }
}