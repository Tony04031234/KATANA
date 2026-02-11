<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FetchAdController extends Controller
{
    /**
     * GET /v1/fetch-ad?shop_url=store.myshopify.com[&callback=fnName]
     *
     * Returns active campaigns linked to the given merchant shop URL.
     * If a `callback` query parameter is present, returns JSONP response
     * (used as a fallback when CSP connect-src blocks fetch/XHR).
     */
    public function __invoke(Request $request): JsonResponse|Response
    {
        $request->validate([
            'shop_url' => 'required|string|max:255',
            'callback' => 'nullable|string|max:128|regex:/^[a-zA-Z_$][a-zA-Z0-9_$]*$/',
        ]);

        $shopUrl = $request->query('shop_url');
        $callback = $request->query('callback');

        $merchant = Merchant::where('shop_url', $shopUrl)
            ->where('status', 'active')
            ->first();

        if (! $merchant) {
            $data = [
                'success' => false,
                'message' => 'Merchant not found or inactive.',
            ];

            return $this->respond($data, 404, $callback);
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
            $data = [
                'success' => false,
                'message' => 'No active campaigns for this merchant.',
            ];

            return $this->respond($data, 404, $callback);
        }

        $data = [
            'success'   => true,
            'campaigns' => $campaigns->values(),
        ];

        return $this->respond($data, 200, $callback);
    }

    /**
     * Return either JSON or JSONP depending on callback presence.
     */
    private function respond(array $data, int $status, ?string $callback): JsonResponse|Response
    {
        if ($callback) {
            $json = json_encode($data);
            $body = $callback . '(' . $json . ');';

            return response($body, 200) // JSONP always returns 200 (errors in payload)
                ->header('Content-Type', 'application/javascript; charset=UTF-8')
                ->header('Cache-Control', 'no-cache');
        }

        return response()->json($data, $status);
    }
}
