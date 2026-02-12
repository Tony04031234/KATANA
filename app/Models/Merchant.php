<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Merchant extends Model
{
    protected $fillable = [
        'shop_url',
        'status',
        'blocked_domains',
    ];

    protected $casts = [
        'status'          => 'string',
        'blocked_domains' => 'array',
    ];

    public function placements(): HasMany
    {
        return $this->hasMany(Placement::class);
    }

    public function campaigns(): HasManyThrough
    {
        return $this->hasManyThrough(
            Campaign::class,
            Placement::class,
            'merchant_id',  // FK on placements
            'id',           // FK on campaigns
            'id',           // Local key on merchants
            'campaign_id'   // Local key on placements
        );
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
