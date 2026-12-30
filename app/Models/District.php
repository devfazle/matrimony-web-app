<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $fillable = ['division_id', 'name', 'slug', 'status'];

    protected $casts = ['status' => 'boolean'];

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function profiles()
    {
        return $this->hasMany(Profile::class);
    }
}
