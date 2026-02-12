<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WidgetEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LogEventController extends Controller
{
    private const ALLOWED_TYPES = ['impression', 'yes', 'no', 'dismiss', 'error'];

    /**
     * POST /v1/log-event
     *
     * Logs a widget event (impression, yes, no, dismiss, error) for analytics.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'event_type'  => 'required|string|in:' . implode(',', self::ALLOWED_TYPES),
            'campaign_id' => 'nullable|integer|exists:campaigns,id',
            'placement_id' => 'nullable|integer|exists:placements,id',
            'shop_url'    => 'nullable|string|max:255',
        ]);

        WidgetEvent::create([
            'placement_id' => $validated['placement_id'] ?? null,
            'campaign_id'  => $validated['campaign_id'] ?? null,
            'event_type'   => $validated['event_type'],
            'shop_url'     => $validated['shop_url'] ?? null,
            'ip_address'   => $request->ip(),
        ]);

        return response()->json(['success' => true], 201);
    }
}
