<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Merchant;
use App\Models\Placement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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

        // Verify the campaign is actually assigned to this merchant via a Placement
        $placementExists = Placement::where('merchant_id', $merchant->id)
            ->where('campaign_id', $validated['campaign_id'])
            ->exists();

        if (! $placementExists) {
            return response()->json([
                'success' => false,
                'message' => 'Campaign not available for this merchant.',
            ], 403);
        }

        // Duplicate lead prevention: same merchant + campaign + IP within 5 minutes
        $ip = $request->ip();
        $recentDuplicate = Lead::where('merchant_id', $merchant->id)
            ->where('campaign_id', $validated['campaign_id'])
            ->where('ip_address', $ip)
            ->where('created_at', '>=', now()->subMinutes(5))
            ->exists();

        if ($recentDuplicate) {
            return response()->json([
                'success'  => true,
                'message'  => 'Lead already recorded.',
                'lead_id'  => null,
                'click_id' => null,
            ], 200); // Return 200 so client doesn't treat it as error
        }

        $clickId = (string) Str::uuid();

        $lead = Lead::create([
            'merchant_id'    => $merchant->id,
            'campaign_id'    => $validated['campaign_id'],
            'customer_email' => $validated['customer_email'] ?? null,
            'order_value'    => $validated['order_value'] ?? null,
            'ip_address'     => $ip,
            'click_id'       => $clickId,
        ]);

        return response()->json([
            'success'  => true,
            'lead_id'  => $lead->id,
            'click_id' => $clickId,
        ], 201);
    }
}
