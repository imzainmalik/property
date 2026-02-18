<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $table = "property_units";

    public function tenancies()
    {
        return $this->hasMany(Tenancy::class, 'unit_id');
    }
}
