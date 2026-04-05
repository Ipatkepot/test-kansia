<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $table = 'employees';
    protected $primaryKey = 'employee_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'employee_id', 'first_name', 'last_name', 
        'job_id', 'hire_date', 'salary', 
        'manager_id', 'departement_id'
    ];

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class, 'job_id', 'job_id');
    }

    public function departement(): BelongsTo
    {
        return $this->belongsTo(Departement::class, 'departement_id', 'departement_id');
    }

    // Self-reference: Karyawan punya satu atasan (Manager)

    // Riwayat pekerjaan karyawan
    public function jobHistories(): HasMany
    {
        return $this->hasMany(JobHistory::class, 'employee_id', 'employee_id');
    }
}
