<x-filament-panels::page>
    <style>
        .katana-guide { font-family: inherit; color: #1a1a2e; line-height: 1.7; }
        .katana-guide h2 { font-size: 22px; font-weight: 700; margin: 32px 0 12px 0; padding-bottom: 8px; border-bottom: 2px solid #f59e0b; display: inline-block; }
        .katana-guide h2:first-child { margin-top: 0; }
        .katana-guide h3 { font-size: 17px; font-weight: 600; margin: 20px 0 8px 0; color: #374151; }
        .katana-guide p { margin: 8px 0; font-size: 14px; color: #4b5563; }
        .katana-guide ol, .katana-guide ul { margin: 8px 0 16px 24px; font-size: 14px; color: #4b5563; }
        .katana-guide li { margin-bottom: 8px; }
        .katana-guide code { background: #f3f4f6; padding: 2px 6px; border-radius: 4px; font-size: 13px; font-family: 'SF Mono', Monaco, Consolas, monospace; color: #dc2626; }
        .katana-guide pre { background: #1e293b; color: #e2e8f0; padding: 16px 20px; border-radius: 8px; overflow-x: auto; font-size: 13px; line-height: 1.5; margin: 12px 0; }
        .katana-guide pre code { background: none; color: inherit; padding: 0; }
        .katana-guide .step-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 20px 24px; margin: 12px 0; }
        .katana-guide .step-num { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; background: #f59e0b; color: #fff; font-weight: 700; font-size: 14px; border-radius: 50%; margin-right: 10px; flex-shrink: 0; }
        .katana-guide .step-title { font-weight: 600; font-size: 16px; color: #1f2937; display: flex; align-items: center; margin-bottom: 8px; }
        .katana-guide .section-admin { border-left: 4px solid #f59e0b; padding-left: 16px; margin: 16px 0; }
        .katana-guide .section-client { border-left: 4px solid #3b82f6; padding-left: 16px; margin: 16px 0; }
        .katana-guide .badge { display: inline-block; padding: 2px 10px; border-radius: 9999px; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .katana-guide .badge-admin { background: #fef3c7; color: #92400e; }
        .katana-guide .badge-client { background: #dbeafe; color: #1e40af; }
        .katana-guide .badge-api { background: #d1fae5; color: #065f46; }
        .katana-guide .flow-diagram { display: flex; align-items: center; justify-content: center; gap: 8px; flex-wrap: wrap; margin: 20px 0; font-size: 13px; font-weight: 600; }
        .katana-guide .flow-box { background: #fef3c7; border: 2px solid #f59e0b; padding: 10px 16px; border-radius: 8px; text-align: center; }
        .katana-guide .flow-box-blue { background: #dbeafe; border-color: #3b82f6; }
        .katana-guide .flow-box-green { background: #d1fae5; border-color: #10b981; }
        .katana-guide .flow-arrow { font-size: 20px; color: #9ca3af; }
        .dark .katana-guide { color: #e5e7eb; }
        .dark .katana-guide h3 { color: #d1d5db; }
        .dark .katana-guide p, .dark .katana-guide ol, .dark .katana-guide ul { color: #9ca3af; }
        .dark .katana-guide code { background: #374151; color: #fbbf24; }
        .dark .katana-guide .step-card { background: #1f2937; border-color: #374151; }
        .dark .katana-guide .step-title { color: #f3f4f6; }
    </style>

    <div class="katana-guide">

        {{-- ═══ OVERVIEW ═══ --}}
        <h2>How KATANA Works</h2>
        <p>KATANA is a post-purchase marketing platform. After a customer completes a purchase on a Shopify store, a popup appears showing a promotional campaign. If the customer clicks <strong>"Yes, please!"</strong>, their info is captured as a <strong>lead</strong> and they're redirected to the offer.</p>

        <div class="flow-diagram">
            <div class="flow-box">Admin creates<br>Merchant + Campaign</div>
            <span class="flow-arrow">→</span>
            <div class="flow-box">Admin links them<br>via Placement</div>
            <span class="flow-arrow">→</span>
            <div class="flow-box-blue flow-box">Install KATANA App<br>or paste Snippet</div>
            <span class="flow-arrow">→</span>
            <div class="flow-box-green flow-box">Customer sees offer<br>→ Lead captured</div>
        </div>

        {{-- ═══ ADMIN GUIDE ═══ --}}
        <h2><span class="badge badge-admin">Admin</span> Setup Guide</h2>
        <p>As the admin, you configure everything from this panel. Follow these 3 steps:</p>

        <div class="step-card">
            <div class="step-title"><span class="step-num">1</span> Add a Merchant</div>
            <p>Go to <strong><a href="{{ url('/admin/merchants/create') }}">Merchants → New Merchant</a></strong></p>
            <ul>
                <li><strong>Shop URL</strong> — enter the Shopify store domain exactly as it appears, e.g. <code>bubka-on-ruga.myshopify.com</code></li>
                <li><strong>Status</strong> — set to <code>Active</code> to enable ads for this store</li>
            </ul>
            <p>A merchant represents one Shopify store. You can add as many as needed.</p>
        </div>

        <div class="step-card">
            <div class="step-title"><span class="step-num">2</span> Create a Campaign</div>
            <p>Go to <strong><a href="{{ url('/admin/campaigns/create') }}">Campaigns → New Campaign</a></strong></p>
            <ul>
                <li><strong>Title</strong> — the headline shown in the popup (e.g. <code>BUBKA x ON RUGA Summer Sale</code>)</li>
                <li><strong>Description</strong> — the body text explaining the offer</li>
                <li><strong>Image URL</strong> — direct link to the campaign image (use an image host like Imgur, Cloudinary, or your own CDN)</li>
                <li><strong>Destination Link</strong> — where the customer goes when they click "Yes, please!" (e.g. your landing page or product page)</li>
                <li><strong>Promo Code</strong> — optional discount code to show</li>
                <li><strong>Active</strong> — toggle on/off to control visibility</li>
            </ul>
            <p>Campaigns are reusable — one campaign can appear on multiple stores.</p>
        </div>

        <div class="step-card">
            <div class="step-title"><span class="step-num">3</span> Create a Placement</div>
            <p>Go to <strong><a href="{{ url('/admin/placements/create') }}">Placements → New Placement</a></strong></p>
            <ul>
                <li><strong>Merchant</strong> — select the Shopify store</li>
                <li><strong>Campaign</strong> — select which campaign to show on that store</li>
            </ul>
            <p>This is the link between a store and a campaign. You can assign <strong>multiple campaigns</strong> to one merchant — they'll appear as a slider (customer clicks "No thanks" to see the next one).</p>
        </div>

        {{-- ═══ CLIENT / MERCHANT GUIDE ═══ --}}
        <h2><span class="badge badge-client">Client</span> Shopify Installation</h2>
        <p>There are <strong>two methods</strong> to display KATANA campaigns on a Shopify store. Choose the one that fits your page:</p>

        {{-- ── Method A: Shopify App (Checkout Thank You Page) ── --}}
        <h3>Method A — KATANA Shopify App <span class="badge badge-client">Recommended for Thank You Page</span></h3>
        <p>Shopify's checkout pages block external scripts and Custom Liquid sections. The <strong>KATANA Shopify App</strong> provides a native Checkout UI Extension that renders directly on the Thank You page — no CSP issues.</p>

        <div class="step-card">
            <div class="step-title"><span class="step-num">1</span> Install the KATANA App</div>
            <p>The KATANA Shopify App must be installed on the merchant's store. The app admin will provide the install link or install it directly from the Shopify Partner Dashboard.</p>
        </div>

        <div class="step-card">
            <div class="step-title"><span class="step-num">2</span> Add the Block in Theme Editor</div>
            <p>In Shopify Admin, go to <strong>Online Store → Themes → Customize</strong></p>
            <p>At the top, select <strong>Checkout and accounts → Thank you</strong></p>
            <p>In the left sidebar, click <strong>"Add block"</strong> under any section.</p>
            <p>Select <strong>"KATANA Post-Purchase Offers"</strong> from the app blocks list.</p>
        </div>

        <div class="step-card">
            <div class="step-title"><span class="step-num">3</span> Configure the Block</div>
            <p>In the block settings panel, enter the <strong>KATANA API Host</strong>:</p>
            <pre><code>{{ url('/') }}</code></pre>
            <p>Click <strong>Save</strong>. The extension will now fetch and display campaigns on the Thank You page automatically.</p>
        </div>

        <div class="step-card">
            <p><strong>How it works:</strong> The extension runs inside Shopify's checkout sandbox. It calls the KATANA API to fetch active campaigns, renders the offer card using native Shopify UI components, and logs leads when customers click "Yes, please!". It automatically captures the buyer's email and order value.</p>
        </div>

        {{-- ── Method B: Inline Snippet (Home Page / Other Pages) ── --}}
        <h3>Method B — Inline Snippet <span class="badge badge-admin">For Home Page & Other Pages</span></h3>
        <p>For pages <strong>outside</strong> the checkout flow (Home page, landing pages, etc.), use the inline script snippet. This is the same approach used before the Shopify App was available.</p>

        <div class="step-card">
            <div class="step-title"><span class="step-num">1</span> Copy the Snippet</div>
            <p>Go to <strong><a href="{{ url('/admin/merchants') }}">Merchants</a></strong>, find the merchant's row, and click the <strong>"Copy Snippet"</strong> button.</p>
            <p>This generates a <strong>self-contained inline script</strong> customized for that specific store.</p>
        </div>

        <div class="step-card">
            <div class="step-title"><span class="step-num">2</span> Paste into Shopify</div>
            <p>In Shopify Admin, go to <strong>Online Store → Themes → Customize</strong></p>
            <p>Navigate to the desired page (e.g. <strong>Home page</strong>).</p>
            <p>Click <strong>"Add section"</strong> → <strong>"Custom Liquid"</strong>.</p>
            <p>Paste the snippet into the Custom Liquid text box and click <strong>Save</strong>.</p>
        </div>

        <h3>Important Notes</h3>
        <div class="step-card">
            <ul>
                <li><strong>For the Thank You page:</strong> Use <strong>Method A</strong> (the KATANA Shopify App). Custom Liquid and inline scripts are <strong>not supported</strong> on the checkout Thank You page.</li>
                <li><strong>For other pages:</strong> Use <strong>Method B</strong> (inline snippet via Custom Liquid).</li>
                <li>The merchant's <code>.myshopify.com</code> domain must match exactly what you entered in the <a href="{{ url('/admin/merchants') }}">Merchants</a> table</li>
                <li>Do <strong>NOT</strong> use <code>&lt;script src="..."&gt;</code> tags on checkout pages — Shopify blocks external scripts there</li>
                <li>"Additional scripts" was deprecated by Shopify in August 2025</li>
            </ul>
        </div>

        <h3>Troubleshooting</h3>
        <div class="step-card">
            <ul>
                <li><strong>Popup not appearing?</strong> — Open the browser console (F12) and look for errors. Common causes:
                    <ul>
                        <li>The merchant's <code>shop_url</code> in KATANA doesn't match the actual Shopify domain</li>
                        <li>The merchant or campaign is set to "Inactive"</li>
                        <li>No Placement exists linking the merchant to a campaign</li>
                        <li>Using inline snippet on the Thank You page (must use the Shopify App instead)</li>
                    </ul>
                </li>
                <li><strong>KATANA block not showing in "Add block"?</strong> — Make sure the KATANA Shopify App is installed on the store. The block only appears for installed apps.</li>
                <li><strong>Test the API directly:</strong></li>
            </ul>
            <pre><code>curl "{{ url('/api/v1/fetch-ad') }}?shop_url=YOUR-STORE.myshopify.com"</code></pre>
            <p>If this returns campaigns, the server side is working and the issue is on the Shopify side.</p>
        </div>

        <h3>Caching, preview limits &amp; test orders</h3>
        <div class="step-card">
            <ul>
                <li><strong>Caching:</strong> The fetch-ad API sends <code>Cache-Control: no-cache</code> so config changes (e.g. swapping creatives in admin) appear on the next page load. If the theme or a CDN caches the Thank You page HTML, clear that cache after changing placements so the widget gets fresh data.</li>
                <li><strong>Theme conflicts:</strong> If the overlay doesn’t appear or looks wrong, try disabling other checkout customizations or apps one by one to find conflicts. The widget is designed to work across themes.</li>
                <li><strong>Preview limits:</strong> Shopify does not allow apps to load the real checkout/Thank You page in the theme editor preview. The placement will not look exactly like production there. <strong>Use a test order</strong> (complete a test purchase on the store) to verify the offer appears and leads are captured correctly.</li>
            </ul>
        </div>

        {{-- ═══ MONITORING LEADS ═══ --}}
        <h2><span class="badge badge-api">Data</span> Monitoring & Exports</h2>

        <div class="step-card">
            <div class="step-title"><span class="step-num">📊</span> Dashboard</div>
            <p>The <strong><a href="{{ url('/admin') }}">Dashboard</a></strong> shows at-a-glance stats: total leads, leads today, and active merchants.</p>
        </div>

        <div class="step-card">
            <div class="step-title"><span class="step-num">📋</span> Leads Table</div>
            <p>Go to <strong><a href="{{ url('/admin/leads') }}">Leads</a></strong> to see every captured lead with:</p>
            <ul>
                <li>Customer email</li>
                <li>Order value</li>
                <li>Which merchant and campaign generated it</li>
                <li>Timestamp</li>
            </ul>
            <p>Use the <strong>filters</strong> to narrow by merchant or campaign. Click <strong>"Export CSV"</strong> to download the data.</p>
        </div>

        {{-- ═══ API REFERENCE ═══ --}}
        <h2><span class="badge badge-api">API</span> Reference</h2>
        <p>The system exposes two API endpoints (used automatically by the embedded script):</p>

        <div class="step-card">
            <h3>GET /api/v1/fetch-ad</h3>
            <p>Returns active campaigns for a given store.</p>
            <pre><code>curl "{{ url('/api/v1/fetch-ad') }}?shop_url=YOUR-STORE.myshopify.com"</code></pre>
            <p>Response:</p>
            <pre><code>{
  "success": true,
  "campaigns": [
    {
      "id": 1,
      "title": "Summer Sale",
      "description": "20% off everything!",
      "image_url": "https://...",
      "destination_link": "https://...",
      "promo_code": "SUMMER20"
    }
  ]
}</code></pre>
        </div>

        <div class="step-card">
            <h3>POST /api/v1/log-lead</h3>
            <p>Logs a customer lead when they accept an offer.</p>
            <pre><code>curl -X POST "{{ url('/api/v1/log-lead') }}" \
  -H "Content-Type: application/json" \
  -d '{
    "shop_url": "YOUR-STORE.myshopify.com",
    "campaign_id": 1,
    "customer_email": "customer@example.com",
    "order_value": 49.99
  }'</code></pre>
        </div>

        {{-- ═══ QUICK CHECKLIST ═══ --}}
        <h2>Quick Checklist</h2>
        <div class="step-card">
            <ol>
                <li>✅ <strong>Add Merchant</strong> — enter the exact <code>.myshopify.com</code> domain</li>
                <li>✅ <strong>Create Campaign</strong> — fill in title, description, image, destination link</li>
                <li>✅ <strong>Create Placement</strong> — link the merchant to the campaign</li>
                <li>✅ <strong>Install KATANA App</strong> — for the Thank You page, install the Shopify App and add the block</li>
                <li>✅ <strong>OR Copy inline snippet</strong> — for other pages (Home, etc.), paste the snippet via Custom Liquid</li>
                <li>✅ <strong>Monitor leads</strong> — check the Leads page and export CSV as needed</li>
            </ol>
        </div>

    </div>
</x-filament-panels::page>
