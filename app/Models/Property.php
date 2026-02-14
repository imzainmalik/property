<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'address',
        'type',
        'description',
        'occupancy',
    ];
    public function documents()
    {
        return $this->hasMany(Document::class);
    }
    public function units()
    {
        return $this->hasMany(PropertyUnit::class);
    }

    public function tenancies()
    {
        return $this->hasMany(Tenancy::class);
    }

    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class);
    }
}
