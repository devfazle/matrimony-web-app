<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConnectRequest extends Model
{
    protected $fillable = [
        'sender_profile_id',
        'receiver_profile_id',
        'status',
        'sent_date',
    ];

    protected function casts(): array
    {
        return [
            'sent_date' => 'date',
        ];
    }

    // Profile that sent the request
    public function sender(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'sender_profile_id');
    }

    // Profile that received the request
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'receiver_profile_id');
    }
}
