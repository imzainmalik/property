<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agreement extends Model
{
    protected $fillable = [
        'lease_id',
        'title',
        'file_path',
        'status',
        'signed_at',
        'version',
        'created_by',
    ];

    protected $casts = [
        'signed_at' => 'date',
    ];

    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }

    public function tenancy()
    {
        return $this->lease->tenancy();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
