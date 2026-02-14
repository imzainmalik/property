<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{

    protected $fillable = [
        'lease_id',
        'invoice_number',
        'amount',
        'issue_date',
        'due_date',
        'status',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date'   => 'date',
    ];
    public function tenancy()
    {
        return $this->belongsTo(Tenancy::class);
    }
    public function lease()
    {
        return $this->belongsTo(Lease::class, 'lease_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'invoice_id');
    }

    // 🔎 Helpers
    public function getIsOverdueAttribute()
    {
        return $this->status !== 'paid' && now()->gt($this->due_date);
    }

    public function getBalanceAttribute()
    {
        return $this->amount - $this->amount;
    }
}
