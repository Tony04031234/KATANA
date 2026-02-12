<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Placement extends Model
{
    protected $fillable = [
        'merchant_id',
        'campaign_id',
    ];

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    /**
     * Optional creatives 2 & 3 for "No thanks" fallback (creative 1 = placement.campaign_id).
     */
    public function placementCreatives(): HasMany
    {
        return $this->hasMany(PlacementCreative::class)->orderBy('sort_order');
    }
}
