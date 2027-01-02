<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Education extends Model
{
    // protected $table = 'educations';
    protected $fillable = [
        'profile_id',
        'institute_name',
        'exam_title',
        'subject',
        'result',
    ];

    // Education belongs to a profile
    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}
