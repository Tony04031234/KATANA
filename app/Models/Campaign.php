<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Campaign extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image_url',
        'destination_link',
        'promo_code',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function placements(): HasMany
    {
        return $this->hasMany(Placement::class);
    }

    public function merchants(): HasManyThrough
    {
        return $this->hasManyThrough(
            Merchant::class,
            Placement::class,
            'campaign_id',  // FK on placements
            'id',           // FK on merchants
            'id',           // Local key on campaigns
            'merchant_id'   // Local key on placements
        );
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }
}
