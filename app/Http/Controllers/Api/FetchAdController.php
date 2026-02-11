<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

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
                'description'      => self::sanitizeHtml($campaign->description),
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
     * Sanitize campaign description HTML — only allow safe formatting tags.
     * Prevents XSS from admin-entered descriptions reaching customer browsers.
     */
    private static function sanitizeHtml(?string $html): string
    {
        if (empty($html)) {
            return '';
        }

        // Strip all tags except safe formatting ones
        $clean = strip_tags($html, '<p><br><strong><b><em><i><ul><ol><li><a>');

        // Remove all attributes from remaining tags except href on <a>
        // This prevents things like <a onclick="..."> or <p style="...">
        $clean = preg_replace_callback('/<(a)\b([^>]*)>/i', function ($m) {
            // Extract href if present, only allow http/https URLs
            if (preg_match('/href\s*=\s*"(https?:\/\/[^"]+)"/i', $m[2], $href)) {
                return '<a href="' . htmlspecialchars($href[1], ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer">';
            }
            return '<a>';
        }, $clean);

        // Strip all attributes from non-anchor tags
        $clean = preg_replace('/<(p|br|strong|b|em|i|ul|ol|li)\b[^>]*>/i', '<$1>', $clean);

        return $clean;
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
