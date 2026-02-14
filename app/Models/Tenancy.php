<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenancy extends Model
{
    protected $fillable = [
        'tenant_id',
        'property_id',
        'unit_id',
        'move_in_date',
        'move_out_date',
        'status',
        
    ];
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function unit()
    {
        return $this->belongsTo(PropertyUnit::class);
    }

    public function agreements()
    {
        return $this->hasMany(Agreement::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    // 🔎 Helpers
    public function activeAgreement()
    {
        return $this->hasOne(Agreement::class)->latestOfMany();
    }

    public function unpaidInvoices()
    {
        return $this->hasMany(Invoice::class)->where('status', '!=', 'paid');
    }


    public function leases()
    {
        return $this->hasMany(Lease::class);
    }

    public function activeLease()
    {
        return $this->hasOne(Lease::class)
            ->where('status', 'active');
    }
}
