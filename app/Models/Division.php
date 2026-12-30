<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $fillable = ['country_id', 'name', 'slug', 'status'];

    protected $casts = ['status' => 'boolean'];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function districts()
    {
        return $this->hasMany(District::class);
    }

    public function profiles()
    {
        return $this->hasMany(Profile::class);
    }
}
