<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FetchAdController extends Controller
{
    /**
     * GET /v1/fetch-ad?shop_url=store.myshopify.com
     *
     * Returns active campaigns linked to the given merchant shop URL.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'shop_url' => 'required|string|max:255',
        ]);

        $shopUrl = $request->query('shop_url');

        $merchant = Merchant::where('shop_url', $shopUrl)
            ->where('status', 'active')
            ->first();

        if (! $merchant) {
            return response()->json([
                'success' => false,
                'message' => 'Merchant not found or inactive.',
            ], 404);
        }

        $campaigns = $merchant->placements()
            ->with('campaign')
            ->whereHas('campaign', fn ($q) => $q->where('is_active', true))
            ->get()
            ->pluck('campaign')
            ->map(fn ($campaign) => [
                'id'               => $campaign->id,
                'title'            => $campaign->title,
                'description'      => $campaign->description,
                'image_url'        => $campaign->image_url,
                'destination_link' => $campaign->destination_link,
                'promo_code'       => $campaign->promo_code,
            ]);

        if ($campaigns->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No active campaigns for this merchant.',
            ], 404);
        }

        return response()->json([
            'success'   => true,
            'campaigns' => $campaigns->values(),
        ]);
    }
}
