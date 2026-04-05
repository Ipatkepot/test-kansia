<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departement extends Model
{
    protected $table = 'departements';
    protected $primaryKey = 'departement_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['departement_id', 'departement_name', 'manager_id', 'location_id'];

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'departement_id', 'departement_id');
    }

    public function jobHistories(): HasMany
    {
        return $this->hasMany(JobHistory::class, 'departement_id', 'departement_id');
    }
}
