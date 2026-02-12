# Katana Platform — Technical Overview

*A high-level guide to how the platform is built and how data flows. Plain language.*

---

Katana shows post-purchase offers (a popup) on Shopify store Thank You pages. Merchants manage campaigns and view captured leads in an admin panel. This document is the technical map: what runs where, how the pieces connect, and where to look in the codebase.

---

## Quick Summary

The app is **Laravel** (PHP) with **Filament** for the admin, hosted on **Heroku**. A small **public API** (fetch ads, log leads, get snippet) is used by the storefront. You manage merchants, campaigns, and placements at **/admin**. The popup runs in two ways: an **inline script** merchants paste into Shopify (Thank You / Order Status) or a **Shopify Checkout UI Extension** that renders on the Thank You page. Both call the same API; the inline snippet exists so checkout pages (which block external scripts) still work.

---

## How It Works End-to-End

1. A merchant is added in admin with their `shop_url`. Campaigns are created and linked to that merchant via **Placements** (which campaign runs on which store).
2. The merchant installs either the **inline snippet** (from the API or copied in admin) or the **Checkout Extension** in their Shopify theme/app.
3. A customer completes an order. The Thank You page loads.
4. The script (or extension) calls the Katana API: **fetch-ad** with `shop_url`. The API returns active campaigns for that store.
5. The popup shows. When the customer accepts an offer, the script calls **log-lead** with shop, campaign, email, and order value.
6. The lead is stored and appears under **Leads** in admin (with filters and CSV export).

```mermaid
flowchart LR
    subgraph admin [Admin]
        Setup[Merchant and Campaign setup]
    end
    subgraph store [Store]
        ThankYou[Thank You page loads]
    end
    FetchAd[Fetch ads API]
    Popup[Show popup]
    LogLead[Log lead API]
    Leads[Leads in admin]

    Setup --> ThankYou
    ThankYou --> FetchAd
    FetchAd --> Popup
    Popup --> LogLead
    LogLead --> Leads
```

---

## Main Pieces of the System

### Backend (Laravel)

The PHP app lives under [app/](app/). The public API is under the `v1` prefix in [routes/api.php](routes/api.php):

| Endpoint | Purpose |
|----------|---------|
| `GET /api/v1/fetch-ad?shop_url=...` | Returns active campaigns for that merchant. Throttled 120/min. |
| `POST /api/v1/log-lead` | Saves a lead (shop_url, campaign_id, email, order_value). Throttled 10/min per IP. |
| `GET /api/v1/snippet?shop_url=...` | Returns a self-contained inline script for the merchant to paste. Throttled 30/min. |

Controllers: [FetchAdController](app/Http/Controllers/Api/FetchAdController.php), [LogLeadController](app/Http/Controllers/Api/LogLeadController.php), [SnippetController](app/Http/Controllers/Api/SnippetController.php).

### Data Model

- **Merchant** — Identified by `shop_url`; has a `status` (e.g. active). One store per merchant.
- **Campaign** — Title, description, image URL, destination link, promo code, and an active flag. Reusable across merchants.
- **Placement** — Links a merchant to a campaign. Many-to-many: a merchant can have many campaigns, a campaign can run on many merchants.
- **Lead** — One row per conversion: merchant, campaign, customer email, order value, IP, and timestamp.

### Admin (Filament)

- Path: **/admin** (see [AdminPanelProvider](app/Providers/Filament/AdminPanelProvider.php)).
- **Resources:** Merchants (CRUD), Campaigns (CRUD), Placements (link merchant ↔ campaign), Leads (read-only list with filters and Export CSV).
- The **Getting Started** page and snippet copy come from [Filament/Pages](app/Filament/Pages/) and [resources/views/filament/pages/getting-started.blade.php](resources/views/filament/pages/getting-started.blade.php).
- CSV export uses [LeadExporter](app/Filament/Exports/LeadExporter.php) and the `exports` table (migration in [database/migrations/](database/migrations/)).

### Popup on the Store (Two Paths)

- **Inline snippet (Thank You / Order Status)** — The merchant gets the script from `GET /api/v1/snippet?shop_url=...`. The response is a self-contained `<script>...</script>` they paste into Shopify Custom Liquid. That script inlines the Katana host and shop URL, fetches ads from fetch-ad, renders the modal, and logs leads via log-lead. This avoids Shopify’s Content Security Policy blocking external scripts on checkout.
- **Shopify Checkout UI Extension** — [shopify-app/extensions/katana-checkout/](shopify-app/extensions/katana-checkout/) is a React extension for `purchase.thank-you.block.render`. It uses the same API (fetch-ad, then log-lead on accept). The Katana API host is configurable via extension settings (`katana_host`).
- **Reference script** — [public/js/katana-loader.js](public/js/katana-loader.js) implements the same logic for non-checkout pages or local testing; it is not used on Shopify checkout because of CSP.

---

## Deployment and Runtime

- **Hosting:** Heroku. See [OPERATING_COSTS.md](OPERATING_COSTS.md) for dyno and database tiers.
- **Procfile:** [Procfile](Procfile) — `web` runs nginx + PHP; `release` runs [scripts/release.sh](scripts/release.sh).
- **Release phase:** Migrations (`php artisan migrate --force`), config and view cache, then `filament:assets`.
- **Database:** Heroku Postgres. All schema changes are in [database/migrations/](database/migrations/).
- **Queue:** Default connection is `database`. Lead export is forced to run synchronously in [LeadExporter](app/Filament/Exports/LeadExporter.php) so CSV download works without a queue worker.

---

## What's Not in Scope

- **Email** — The platform does not send transactional or notification emails.
- **Shopify OAuth / app install** — Merchants and placements are created manually in admin; there is no in-repo OAuth or app install flow.
- **Real-time notifications** — The leads list can poll (e.g. every 15 seconds); there is no push or websocket for new leads.

---

## Summary Table

| Component | Technology | Purpose |
|-----------|------------|---------|
| API | Laravel (PHP) | fetch-ad, log-lead, snippet; used by snippet and Checkout Extension |
| Admin | Filament | Manage merchants, campaigns, placements; view and export leads |
| Snippet | Inline JavaScript | Self-contained script for Thank You / Order Status; avoids CSP |
| Checkout Extension | React, Shopify UI Extensions | Thank You block; same API, configurable host |
| Database | PostgreSQL (Heroku) | Merchants, campaigns, placements, leads, exports |

---

*For run costs and tiers, see [OPERATING_COSTS.md](OPERATING_COSTS.md).*
