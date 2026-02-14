<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'category', 'expiry_date', 'name', 'file_path','category','tenant_id',
        'property_id','tenancy_id', 'uploaded_by'
    ];

    public function documentable()
    {
        return $this->morphTo();
    }

    public function tenant(){
        return $this->belongsTo(User::class);
    }

    public function property(){
        return $this->belongsTo(Property::class);
    }


}
