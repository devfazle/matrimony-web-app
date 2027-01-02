<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Profile extends Model
{
    protected $fillable = [
        'user_id',
        'gender_id',
        'religion_id',
        'sect_id',
        'mother_tongue_id',
        'marital_status_id',
        'country_id',
        'division_id',
        'district_id',
        'full_name',
        'date_of_birth',
        'height',
        'occupation',
        'company_name',
        'annual_income',
        'guardian_number',
        'emergency_contact_number',
        'upazila_or_thana',
        'postal_code',
        'present_address',
        'permanent_address',
        'about_me',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'height' => 'decimal:2',
            'annual_income' => 'decimal:2',
        ];
    }

    // Profile belongs to a user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function gender(): BelongsTo
    {
        return $this->belongsTo(Gender::class);
    }

    public function maritalStatus(): BelongsTo
    {
        return $this->belongsTo(MaritalStatus::class);
    }

    public function religion(): BelongsTo
    {
        return $this->belongsTo(Religion::class);
    }

    public function sect(): BelongsTo
    {
        return $this->belongsTo(Sect::class);
    }

    public function motherTongue(): BelongsTo
    {
        return $this->belongsTo(MotherTongue::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }

    public function educations(): HasMany
    {
        return $this->hasMany(Education::class);
    }

    // Requests sent by this profile
    public function sentConnectRequests(): HasMany
    {
        return $this->hasMany(ConnectRequest::class, 'sender_profile_id');
    }

    // Requests received by this profile
    public function receivedConnectRequests(): HasMany
    {
        return $this->hasMany(ConnectRequest::class, 'receiver_profile_id');
    }

    // Profile has one family details record
    public function familyDetail(): HasOne
    {
        return $this->hasOne(FamilyDetail::class);
    }

    public function partnerPreference(): HasOne
    {
        return $this->hasOne(PartnerPreference::class);
    }

    // Profile belongs to one country
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }
}
