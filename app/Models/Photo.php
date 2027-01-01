<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Photo extends Model
{
    protected $fillable = [
        'profile_id',
        'photo_url',
        'photo_visibility'
    ];

    protected function casts(): array
    {
        return [
            'upload_date' => 'date',
            'is_verified' => 'boolean',
        ];
    }

    // Photo belongs to a profile
    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}
