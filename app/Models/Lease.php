<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lease extends Model
{
    protected $table = 'leases';
    protected $fillable = [
        'tenancy_id',
        'start_date',
        'end_date',
        'rent_amount',
        'status',
    ];

    public function tenancy()
    {
        return $this->belongsTo(Tenancy::class);
    }

    public function agreement()
    {
        return $this->hasOne(Agreement::class);
    }

    public function agreements()
    {
        return $this->hasMany(Agreement::class);
    }

    public function latestAgreement()
    {
        return $this->hasOne(Agreement::class)->latestOfMany();
    }
}
