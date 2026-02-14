<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $fillable = [
        'name','phone','email','specialization'
    ];

    public function maintenanceJobs()
    {
        return $this->hasMany(MaintenanceAssignment::class);
    }
}

