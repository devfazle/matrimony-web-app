<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSubscription extends Model
{
    protected $table = 'user_subscriptions';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'plan_id',
        'connect_balance',
        'start_date',
        'end_date',
        'payment_status',
    ];

    protected function casts(): array
    {
        return [
            'connect_balance' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // Relationship with SubscriptionPlan
    public function plan()
    {
        return $this->belongsTo(
            SubscriptionPlan::class,
            'plan_id',
            'id'
        );
    }
}
