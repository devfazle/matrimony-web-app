<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FamilyDetail extends Model
{
    protected $fillable = [
        'profile_id',
        'father_name',
        'father_occupation',
        'mother_name',
        'mother_occupation',
        'sibling_count',
        'sibling_details',
        'family_type',
        'family_values',
    ];

    protected function casts(): array
    {
        return [
            'sibling_count' => 'integer',
        ];
    }

    // Family details belong to a profile
    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}
