<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WidgetEvent extends Model
{
    protected $table = 'widget_events';

    protected $fillable = [
        'placement_id',
        'campaign_id',
        'event_type',
        'shop_url',
        'ip_address',
    ];

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }
}
