<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\Merchant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LogLeadController extends Controller
{
    /**
     * POST /v1/log-lead
     *
     * Saves a customer lead (email + order value) for a given merchant and campaign.
     */
    public function __invoke(Request $request): JsonResponse
    {
        // Handle text/plain content type (sendBeacon fallback sends JSON as text/plain)
        if (str_contains($request->header('Content-Type', ''), 'text/plain')) {
            $json = json_decode($request->getContent(), true);
            if (is_array($json)) {
                $request->merge($json);
            }
        }

        $validated = $request->validate([
            'shop_url'       => 'required|string|max:255',
            'campaign_id'    => 'required|integer|exists:campaigns,id',
            'customer_email' => 'nullable|email|max:255',
            'order_value'    => 'nullable|numeric|min:0|max:9999999.99',
        ]);

        $merchant = Merchant::where('shop_url', $validated['shop_url'])
            ->where('status', 'active')
            ->first();

        if (! $merchant) {
            return response()->json([
                'success' => false,
                'message' => 'Merchant not found or inactive.',
            ], 404);
        }

        $lead = Lead::create([
            'merchant_id'    => $merchant->id,
            'campaign_id'    => $validated['campaign_id'],
            'customer_email' => $validated['customer_email'] ?? null,
            'order_value'    => $validated['order_value'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'lead_id' => $lead->id,
        ], 201);
    }
}
