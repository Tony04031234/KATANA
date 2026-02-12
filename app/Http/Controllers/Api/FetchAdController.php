<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\Placement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FetchAdController extends Controller
{
    /** Max creatives per placement (fallback chain: #1 → #2 → #3 → dismiss). */
    private const MAX_CREATIVES_PER_PLACEMENT = 3;

    /**
     * GET /v1/fetch-ad?shop_url=... | ?placement_id=...
     *
     * Returns active campaigns (creatives) for the given merchant or placement.
     * - placement_id: returns that placement's campaign (1 creative; future: up to 3).
     * - shop_url: returns up to 3 active campaigns for that merchant (backward compat).
     * Optional callback=fnName for JSONP (CSP fallback).
     */
    public function __invoke(Request $request): JsonResponse|Response
    {
        $request->validate([
            'shop_url'     => 'required_without:placement_id|nullable|string|max:255',
            'placement_id' => 'required_without:shop_url|nullable|integer|exists:placements,id',
            'callback'     => 'nullable|string|max:128|regex:/^[a-zA-Z_$][a-zA-Z0-9_$]*$/',
        ]);

        $callback = $request->query('callback');
        $placementId = $request->query('placement_id');

        if ($placementId !== null) {
            $campaigns = $this->getCampaignsByPlacementId((int) $placementId);
        } else {
            $shopUrl = $request->query('shop_url');
            $campaigns = $this->getCampaignsByShopUrl($shopUrl);
        }

        if ($campaigns === null) {
            return $this->respond([
                'success' => false,
                'message' => $placementId !== null
                    ? 'Placement not found or inactive.'
                    : 'Merchant not found or inactive.',
            ], 404, $callback);
        }

        if ($campaigns->isEmpty()) {
            return $this->respond([
                'success' => false,
                'message' => 'No active campaigns for this placement.',
            ], 404, $callback);
        }

        return $this->respond([
            'success'   => true,
            'campaigns' => $campaigns->values(),
        ], 200, $callback);
    }

    /**
     * Get up to 3 campaigns for the placement (fallback chain: show #1 → No → #2 → No → #3 → dismiss).
     * Returns the requested placement's campaign first, then the next 2 from the same merchant by placement id.
     */
    private function getCampaignsByPlacementId(int $placementId): \Illuminate\Support\Collection|null
    {
        $placement = Placement::with('campaign')
            ->whereHas('campaign', fn ($q) => $q->where('is_active', true))
            ->whereHas('merchant', fn ($q) => $q->where('status', 'active'))
            ->find($placementId);

        if (! $placement) {
            return null;
        }

        $merchant = $placement->merchant;

        // All active placements for this merchant (ordered by id), so "No thanks" can slide to next creative
        $placements = $merchant->placements()
            ->with('campaign')
            ->whereHas('campaign', fn ($q) => $q->where('is_active', true))
            ->orderBy('id')
            ->get();

        $startIndex = $placements->search(fn ($p) => (int) $p->id === $placementId);
        if ($startIndex === false) {
            $startIndex = 0;
        }

        $campaigns = $placements
            ->slice($startIndex)
            ->take(self::MAX_CREATIVES_PER_PLACEMENT)
            ->pluck('campaign')
            ->filter(fn ($c) => ! $this->isDomainBlocked($c->destination_link ?? '', $merchant))
            ->map(fn ($c) => $this->formatCampaign($c))
            ->values();

        return $campaigns;
    }

    /**
     * Get campaigns for a merchant by shop_url (up to 3, backward compatible).
     */
    private function getCampaignsByShopUrl(string $shopUrl): \Illuminate\Support\Collection|null
    {
        $merchant = Merchant::where('shop_url', $shopUrl)
            ->where('status', 'active')
            ->first();

        if (! $merchant) {
            return null;
        }

        $campaigns = $merchant->placements()
            ->with('campaign')
            ->whereHas('campaign', fn ($q) => $q->where('is_active', true))
            ->orderBy('id')
            ->get()
            ->pluck('campaign')
            ->filter(fn ($c) => ! $this->isDomainBlocked($c->destination_link ?? '', $merchant))
            ->take(self::MAX_CREATIVES_PER_PLACEMENT)
            ->map(fn ($c) => $this->formatCampaign($c));

        return $campaigns;
    }

    /**
     * Check if the destination URL's host is blocked (merchant list + default sensitive list).
     */
    private function isDomainBlocked(string $destinationLink, Merchant $merchant): bool
    {
        $host = $this->getHostFromUrl($destinationLink);
        if ($host === null || $host === '') {
            return false;
        }
        $host = strtolower($host);
        if (str_starts_with($host, 'www.')) {
            $host = substr($host, 4);
        }

        $blocked = array_merge(
            config('katana.default_blocked_domains', []),
            $merchant->blocked_domains ?? []
        );
        $blocked = array_map(function ($d) {
            $d = strtolower(trim((string) $d));
            return str_starts_with($d, 'www.') ? substr($d, 4) : $d;
        }, $blocked);

        return in_array($host, $blocked, true);
    }

    private function getHostFromUrl(string $url): ?string
    {
        $parsed = parse_url($url);
        return $parsed['host'] ?? null;
    }

    private function formatCampaign($campaign): array
    {
        return [
            'id'               => $campaign->id,
            'title'            => $campaign->title,
            'description'      => self::sanitizeHtml($campaign->description),
            'image_url'        => $campaign->image_url,
            'destination_link' => $campaign->destination_link,
            'promo_code'       => $campaign->promo_code,
        ];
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

        return response()->json($data, $status)
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }
}
