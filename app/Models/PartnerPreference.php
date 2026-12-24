<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnerPreference extends Model
{
    protected $fillable = [
        'profile_id',
        'religion_id',
        'caste_id',
        'age_min',
        'age_max',
        'height_min',
        'height_max',
        'education_preference',
        'location_preference',
        'other_preference',
    ];

    // Partner preference belongs to a profile
    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    // Partner preference belongs to a religion
    public function religion(): BelongsTo
    {
        return $this->belongsTo(Religion::class);
    }

    // Partner preference belongs to a caste
    public function caste(): BelongsTo
    {
        return $this->belongsTo(Caste::class);
    }
}
