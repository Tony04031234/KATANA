/**
 * KATANA Loader — Post-Purchase Ad Injector
 *
 * This script is embedded on Shopify's Thank You / Order Status page.
 * It detects the Shopify context, fetches active campaigns from the Katana API,
 * and renders a responsive popup modal directly in the DOM.
 *
 * IMPORTANT: For Shopify checkout pages, use the INLINE snippet from the admin
 * panel instead of loading this file externally. Shopify's Content Security Policy
 * blocks external scripts on checkout pages.
 *
 * This file is kept as a reference and for use on non-checkout pages (e.g. local
 * testing, non-Shopify sites).
 */
(function () {
  'use strict';

  // ── Configuration ──────────────────────────────────────────────────────
  var KATANA_HOST = '';

  // Check for explicit global override
  if (typeof window.KATANA_HOST === 'string' && window.KATANA_HOST) {
    KATANA_HOST = window.KATANA_HOST.replace(/\/+$/, '');
  }

  // Optional placement_id for remote swap (from data attribute or inline)
  var PLACEMENT_ID = '';
  if (typeof window.KATANA_PLACEMENT_ID !== 'undefined' && window.KATANA_PLACEMENT_ID) {
    PLACEMENT_ID = String(window.KATANA_PLACEMENT_ID);
  }

  // Auto-detect from the script's own src attribute
  if (!KATANA_HOST) {
    try {
      var currentScript = document.currentScript || (function () {
        var scripts = document.getElementsByTagName('script');
        return scripts[scripts.length - 1];
      })();
      if (currentScript && currentScript.getAttribute('data-host')) {
        KATANA_HOST = currentScript.getAttribute('data-host').replace(/\/+$/, '');
      }
      if (currentScript && currentScript.getAttribute('data-placement-id')) {
        PLACEMENT_ID = currentScript.getAttribute('data-placement-id');
      }
      if (!KATANA_HOST && currentScript && currentScript.src) {
        var url = new URL(currentScript.src);
        KATANA_HOST = url.origin;
      }
    } catch (e) {}
  }

  // Final fallback
  if (!KATANA_HOST) {
    KATANA_HOST = 'https://katana-ads-platform-fd8c16296fac.herokuapp.com';
  }

  var API_FETCH_AD = KATANA_HOST + '/api/v1/fetch-ad';
  var API_LOG_LEAD = KATANA_HOST + '/api/v1/log-lead';
  var API_LOG_EVENT = KATANA_HOST + '/api/v1/log-event';

  // ── Shopify Context Detection ──────────────────────────────────────────
  var shopUrl = '';
  var customerEmail = '';
  var orderValue = '';

  // Method 1: Standard Shopify global object
  if (typeof window.Shopify !== 'undefined') {
    shopUrl = window.Shopify.shop || '';
    if (window.Shopify.checkout) {
      customerEmail = window.Shopify.checkout.email || '';
      orderValue = window.Shopify.checkout.total_price || window.Shopify.checkout.payment_due || '';
    }
  }

  // Method 2: Detect shop from the page hostname
  if (!shopUrl) {
    var hostname = window.location.hostname || '';
    if (hostname.indexOf('.myshopify.com') !== -1) {
      shopUrl = hostname;
    }
  }

  // Method 3: Check for Shopify checkout data in the page (new checkout)
  if (!customerEmail || !orderValue) {
    try {
      if (typeof window.__st !== 'undefined') {
        customerEmail = customerEmail || window.__st.cid || '';
      }
    } catch (e) {}
  }

  if (!shopUrl) {
    return;
  }

  // ── Inject scoped CSS ──────────────────────────────────────────────────
  var styleEl = document.createElement('style');
  styleEl.textContent = getCSS();
  document.head.appendChild(styleEl);

  // ── Fetch Ad Data (by placement_id or shop_url) ──────────────────────────
  var fetchUrl = PLACEMENT_ID
    ? API_FETCH_AD + '?placement_id=' + PLACEMENT_ID
    : API_FETCH_AD + '?shop_url=' + encodeURIComponent(shopUrl);

  function logEvent(eventType, campaignId) {
    var payload = JSON.stringify({
      event_type: eventType,
      campaign_id: campaignId || null,
      placement_id: PLACEMENT_ID || null,
      shop_url: shopUrl || null
    });
    try {
      fetch(API_LOG_EVENT, { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: payload, credentials: 'omit' }).catch(function () {});
    } catch (err) {}
  }

  try {
    fetch(fetchUrl, { method: 'GET', headers: { 'Accept': 'application/json' }, credentials: 'omit' })
      .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
      .then(function (data) {
        if (data.success && data.campaigns && data.campaigns.length > 0) {
          renderPopup(data.campaigns);
        }
      })
      .catch(function () {
        logEvent('error', null);
        loadViaJSONP(fetchUrl);
      });
  } catch (e) {
    logEvent('error', null);
    loadViaJSONP(fetchUrl);
  }

  // ── JSONP fallback ─────────────────────────────────────────────────────
  function loadViaJSONP(url) {
    var cbName = '__katanaCallback_' + Date.now();
    window[cbName] = function (data) {
      delete window[cbName];
      if (data && data.success && data.campaigns && data.campaigns.length > 0) {
        renderPopup(data.campaigns);
      } else {
        logEvent('error', null);
      }
    };
    var s = document.createElement('script');
    s.src = url + '&callback=' + cbName;
    s.onerror = function () { delete window[cbName]; };
    document.head.appendChild(s);
  }

  // ── Render Popup directly in DOM ───────────────────────────────────────
  function renderPopup(campaigns) {
    var index = 0;
    var overlay = document.createElement('div');
    overlay.id = 'katana-overlay';
    document.body.appendChild(overlay);

    function isMobile() { return window.innerWidth <= 768; }

    function render() {
      if (index >= campaigns.length) {
        overlay.remove();
        styleEl.remove();
        return;
      }
      var c = campaigns[index];
      logEvent('impression', c.id);
      overlay.innerHTML = buildCard(c, isMobile());
      bindEvents(c);
    }

    function buildCard(c, mobile) {
      var h = '';
      h += '<div class="katana-modal"><div class="katana-modal-container">';
      h += '<button class="katana-close" id="katana-close" aria-label="Close">&times;</button>';
      if (mobile) {
        h += '<div class="katana-header"><p class="katana-title">' + escHtml(c.title) + '</p></div>';
        h += '<div class="katana-mobile-accept-wrap"><button class="katana-btn katana-btn-accept" id="katana-accept">Yes, please!</button></div>';
        h += '<div class="katana-body-mobile">';
        h += '<div class="katana-desc">' + sanitizeHtml(c.description) + '</div>';
        h += '<div class="katana-img-wrap"><img class="katana-img" src="' + escAttr(c.image_url) + '" alt="' + escAttr(c.title) + '" onerror="this.parentNode.style.display=\'none\'"></div>';
        h += '<div class="katana-actions"><button class="katana-btn katana-btn-decline" id="katana-decline">No thanks.</button></div>';
        h += '</div>';
      } else {
        h += '<div class="katana-header"><p class="katana-title">' + escHtml(c.title) + '</p></div>';
        h += '<div class="katana-body-desktop"><div class="katana-left">';
        h += '<div class="katana-desc">' + sanitizeHtml(c.description) + '</div>';
        h += '<div class="katana-actions">';
        h += '<button class="katana-btn katana-btn-accept" id="katana-accept">Yes, please!</button>';
        h += '<button class="katana-btn katana-btn-decline" id="katana-decline">No thanks.</button>';
        h += '</div></div>';
        h += '<div class="katana-right"><div class="katana-img-wrap"><img class="katana-img" src="' + escAttr(c.image_url) + '" alt="' + escAttr(c.title) + '" onerror="this.parentNode.style.display=\'none\'"></div></div>';
        h += '</div>';
      }
      h += '<div class="katana-footer"><span class="katana-powered">Powered by <a href="https://getkatana.com/" target="_blank" class="katana-link">KATANA</a></span></div>';
      h += '</div></div>';
      return h;
    }

    function closePopup() {
      overlay.remove();
      styleEl.remove();
    }

    function bindEvents(c) {
      var acceptBtn = document.getElementById('katana-accept');
      var declineBtn = document.getElementById('katana-decline');
      var closeBtn = document.getElementById('katana-close');
      if (acceptBtn) {
        acceptBtn.addEventListener('click', function () {
          logEvent('yes', c.id);
          logLead(c.id, c.destination_link);
        });
      }
      if (declineBtn) {
        declineBtn.addEventListener('click', function () {
          logEvent('no', c.id);
          index++;
          render();
        });
      }
      if (closeBtn) {
        closeBtn.addEventListener('click', function () {
          logEvent('dismiss', c.id);
          closePopup();
        });
      }
    }

    render();
    window.addEventListener('resize', function () {
      if (document.getElementById('katana-overlay')) { render(); }
    });
  }

  // ── Log Lead & Redirect with click_id + UTMs ─────────────────────────
  function buildRedirectUrl(destinationLink, campaignId, clickId) {
    if (!clickId) { return destinationLink; }
    var sep = destinationLink.indexOf('?') >= 0 ? '&' : '?';
    return destinationLink + sep + 'utm_source=katana&utm_medium=post_purchase&utm_campaign=' + encodeURIComponent(String(campaignId)) + '&click_id=' + encodeURIComponent(clickId);
  }

  function logLead(campaignId, destinationLink) {
    var payload = JSON.stringify({
      shop_url: shopUrl,
      campaign_id: campaignId,
      customer_email: customerEmail || null,
      order_value: orderValue || null,
    });

    try {
      fetch(API_LOG_LEAD, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: payload,
        credentials: 'omit'
      })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          var cid = (data && data.click_id) || null;
          window.open(buildRedirectUrl(destinationLink, campaignId, cid), '_blank');
        })
        .catch(function () {
          window.open(destinationLink, '_blank');
        });
    } catch (e) {
      if (navigator.sendBeacon) {
        try {
          navigator.sendBeacon(API_LOG_LEAD, new Blob([payload], { type: 'text/plain' }));
        } catch (e2) {}
      }
      window.open(destinationLink, '_blank');
    }
  }

  // ── Utilities ──────────────────────────────────────────────────────────
  function escHtml(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
  function escAttr(s) { return String(s).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }

  // Sanitize HTML — only allow safe formatting tags (defense-in-depth, server also sanitizes)
  function sanitizeHtml(html) {
    if (!html) return '';
    var allowed = { P:1, BR:1, STRONG:1, B:1, EM:1, I:1, UL:1, OL:1, LI:1, A:1 };
    var tmp = document.createElement('div');
    tmp.innerHTML = html;
    sanitizeNode(tmp);
    return tmp.innerHTML;
  }
  function sanitizeNode(node) {
    var children = Array.prototype.slice.call(node.childNodes);
    for (var i = 0; i < children.length; i++) {
      var child = children[i];
      if (child.nodeType === 1) { // Element
        if (!({P:1,BR:1,STRONG:1,B:1,EM:1,I:1,UL:1,OL:1,LI:1,A:1})[child.tagName]) {
          // Replace disallowed tag with its text content
          var text = document.createTextNode(child.textContent || '');
          node.replaceChild(text, child);
        } else {
          // Strip all attributes except href on <a> (and only allow http/https)
          var attrs = Array.prototype.slice.call(child.attributes);
          for (var j = 0; j < attrs.length; j++) {
            if (child.tagName === 'A' && attrs[j].name === 'href') {
              if (!/^https?:\/\//i.test(attrs[j].value)) {
                child.removeAttribute('href');
              }
            } else {
              child.removeAttribute(attrs[j].name);
            }
          }
          if (child.tagName === 'A') {
            child.setAttribute('target', '_blank');
            child.setAttribute('rel', 'noopener noreferrer');
          }
          sanitizeNode(child);
        }
      }
    }
  }

  // ── Scoped CSS ─────────────────────────────────────────────────────────
  function getCSS() {
    return '#katana-overlay{position:fixed;bottom:0;left:0;width:100%;z-index:2147483647;pointer-events:none;}'
      + '#katana-overlay .katana-modal{pointer-events:auto;max-width:680px;margin:0 auto;}'
      + '#katana-overlay .katana-modal-container{background:#fefefe;border:6px solid #000;padding:15px 20px;margin:8px;position:relative;}'
      + '#katana-overlay .katana-close{position:absolute;top:8px;right:12px;background:none;border:none;font-size:28px;font-weight:bold;color:#000;cursor:pointer;line-height:1;padding:0 4px;z-index:1;font-family:Arial,Helvetica,sans-serif;}'
      + '#katana-overlay .katana-close:hover{color:#666;}'
      + '#katana-overlay .katana-header{margin-bottom:10px;}'
      + '#katana-overlay .katana-title{font-family:Arial,Helvetica,sans-serif;font-size:25px;font-weight:bold;color:#000;line-height:1.2;margin:0;padding:0;}'
      + '#katana-overlay .katana-desc{font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:bold;color:#000;line-height:1.4;}'
      + '#katana-overlay .katana-desc br{display:block;content:"";margin-top:4px;}'
      + '#katana-overlay .katana-body-desktop{display:grid;grid-template-columns:1fr 1fr;gap:20px;min-height:250px;}'
      + '#katana-overlay .katana-left{display:flex;flex-direction:column;justify-content:space-between;}'
      + '#katana-overlay .katana-right{display:flex;align-items:center;justify-content:center;}'
      + '#katana-overlay .katana-body-mobile{display:flex;flex-direction:column;gap:10px;}'
      + '#katana-overlay .katana-img-wrap{display:flex;justify-content:center;align-items:center;overflow:hidden;max-height:300px;}'
      + '#katana-overlay .katana-img{width:100%;height:100%;object-fit:contain;}'
      + '#katana-overlay .katana-actions{display:flex;flex-direction:column;align-items:center;gap:8px;margin-top:10px;}'
      + '#katana-overlay .katana-btn{display:block;width:100%;max-width:267px;height:60px;border:none;font-family:Arial,Helvetica,sans-serif;font-size:18px;font-weight:bold;cursor:pointer;padding:13px;text-align:center;box-sizing:border-box;}'
      + '#katana-overlay .katana-btn-accept{color:#fff;background-color:#2c902c;transition:background-color .2s;}'
      + '#katana-overlay .katana-btn-accept:hover{background-color:#1a631a;}'
      + '#katana-overlay .katana-btn-decline{color:#000;background:transparent;border:3px solid #000;transition:background-color .2s;}'
      + '#katana-overlay .katana-btn-decline:hover{background-color:#e0e0e0;}'
      + '#katana-overlay .katana-mobile-accept-wrap{display:flex;justify-content:center;margin-bottom:8px;}'
      + '#katana-overlay .katana-footer{display:flex;justify-content:flex-start;margin-top:12px;}'
      + '#katana-overlay .katana-powered{font-family:Arial,sans-serif;font-weight:bold;font-size:12px;color:#000;}'
      + '#katana-overlay .katana-link{color:#000;text-decoration:underline;font-weight:bold;}'
      + '@media(max-width:768px){'
      + '#katana-overlay .katana-title{font-size:18px;}'
      + '#katana-overlay .katana-btn{max-width:100%;}'
      + '#katana-overlay .katana-modal-container{padding:12px 15px;}'
      + '}';
  }
})();
