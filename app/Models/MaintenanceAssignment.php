<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceAssignment extends Model
{
    protected $fillable = [
        'maintenance_request_id',
        'vendor_id',
        'assigned_at'
    ];

    public function request()
    {
        return $this->belongsTo(MaintenanceRequest::class,'maintenance_request_id');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}

