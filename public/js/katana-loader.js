/**
 * KATANA Loader — Post-Purchase Ad Injector
 *
 * This script is embedded on Shopify's Thank You / Order Status page.
 * It detects the Shopify context, fetches active campaigns from the Katana API,
 * and renders a responsive popup modal inside an iframe (to prevent CSS conflicts).
 *
 * Installation (Modern Shopify — works on ALL plans):
 *   1. In Shopify Admin → Online Store → Themes → Customize
 *   2. From the page selector dropdown, choose "Checkout and accounts" → "Thank you"
 *   3. Click "Add section" → "Custom Liquid"
 *   4. Paste this code:
 *
 *   <script>window.KATANA_HOST="https://YOUR-KATANA-HOST";</script>
 *   <script src="https://YOUR-KATANA-HOST/js/katana-loader.js" defer></script>
 *
 * Alternative (if "Additional scripts" is still available):
 *   Shopify Admin → Settings → Checkout → Order status page → Additional scripts
 */
(function () {
  'use strict';

  // ── Configuration ──────────────────────────────────────────────────────
  // Priority: 1) window.KATANA_HOST  2) script src auto-detect  3) data-host attr
  var KATANA_HOST = '';

  // Check for explicit global override (set via <script>window.KATANA_HOST="..."</script>)
  if (typeof window.KATANA_HOST === 'string' && window.KATANA_HOST) {
    KATANA_HOST = window.KATANA_HOST.replace(/\/+$/, ''); // strip trailing slash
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
      } else if (currentScript && currentScript.src) {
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

  // Method 2: Detect shop from the page hostname (e.g. store.myshopify.com)
  if (!shopUrl) {
    var hostname = window.location.hostname || '';
    if (hostname.indexOf('.myshopify.com') !== -1) {
      shopUrl = hostname;
    }
  }

  // Method 3: Check for Shopify checkout data in the page (new checkout)
  if (!customerEmail || !orderValue) {
    try {
      // New checkout sometimes exposes data via __st global
      if (typeof window.__st !== 'undefined') {
        customerEmail = customerEmail || window.__st.cid || '';
      }
    } catch (e) {}
  }

  if (!shopUrl) {
    // Cannot proceed without a shop identifier
    return;
  }

  // ── Fetch Ad Data ──────────────────────────────────────────────────────
  var xhr = new XMLHttpRequest();
  xhr.open('GET', API_FETCH_AD + '?shop_url=' + encodeURIComponent(shopUrl), true);
  xhr.setRequestHeader('Accept', 'application/json');
  xhr.onreadystatechange = function () {
    if (xhr.readyState !== 4) return;
    if (xhr.status !== 200) return;

    try {
      var data = JSON.parse(xhr.responseText);
      if (data.success && data.campaigns && data.campaigns.length > 0) {
        renderPopup(data.campaigns);
      }
    } catch (e) {
      // Silently fail — don't break the checkout
    }
  };
  xhr.send();

  // ── Render Popup in Iframe ─────────────────────────────────────────────
  function renderPopup(campaigns) {
    var iframe = document.createElement('iframe');
    iframe.id = 'katana-popup-frame';
    iframe.style.cssText =
      'position:fixed;bottom:0;left:0;width:100%;height:auto;' +
      'max-height:100vh;border:none;z-index:2147483647;' +
      'background:transparent;overflow:hidden;';
    iframe.setAttribute('scrolling', 'no');
    iframe.setAttribute('frameborder', '0');
    iframe.setAttribute('allowtransparency', 'true');

    document.body.appendChild(iframe);

    var iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
    iframeDoc.open();
    iframeDoc.write(buildHTML(campaigns));
    iframeDoc.close();

    // Auto-resize iframe to content height
    function resizeIframe() {
      try {
        var body = iframeDoc.body;
        var html = iframeDoc.documentElement;
        var height = Math.max(
          body.scrollHeight,
          body.offsetHeight,
          html.scrollHeight,
          html.offsetHeight
        );
        iframe.style.height = height + 'px';
      } catch (e) {}
    }

    // Observe resize
    iframe.onload = resizeIframe;
    setTimeout(resizeIframe, 100);
    setTimeout(resizeIframe, 500);

    // Listen for messages from iframe
    window.addEventListener('message', function (event) {
      if (!event.data || !event.data.katana) return;

      if (event.data.action === 'resize') {
        iframe.style.height = event.data.height + 'px';
      }

      if (event.data.action === 'accept') {
        logLead(event.data.campaignId, event.data.link);
      }

      if (event.data.action === 'close') {
        iframe.style.display = 'none';
        iframe.remove();
      }
    });
  }

  // ── Log Lead & Redirect ────────────────────────────────────────────────
  function logLead(campaignId, destinationLink) {
    var payload = JSON.stringify({
      shop_url: shopUrl,
      campaign_id: campaignId,
      customer_email: customerEmail,
      order_value: orderValue || null,
    });

    var req = new XMLHttpRequest();
    req.open('POST', API_LOG_LEAD, true);
    req.setRequestHeader('Content-Type', 'application/json');
    req.setRequestHeader('Accept', 'application/json');
    req.onreadystatechange = function () {
      if (req.readyState === 4) {
        // Redirect regardless of log success
        window.open(destinationLink, '_blank');
      }
    };
    req.send(payload);
  }

  // ── Build Iframe HTML ──────────────────────────────────────────────────
  function buildHTML(campaigns) {
    var campaignsJSON = JSON.stringify(campaigns).replace(/</g, '\\u003c');

    return (
      '<!DOCTYPE html>' +
      '<html><head><meta charset="utf-8">' +
      '<meta name="viewport" content="width=device-width,initial-scale=1">' +
      '<style>' +
      getCSS() +
      '</style></head><body>' +
      '<div id="katana-popup"></div>' +
      '<script>' +
      '(function(){' +
      'var campaigns = ' + campaignsJSON + ';' +
      'var index = 0;' +
      'var container = document.getElementById("katana-popup");' +
      '' +
      'function isMobile(){ return window.innerWidth <= 768; }' +
      '' +
      'function notifyParent(action, data){' +
      '  var msg = {katana:true, action:action};' +
      '  if(data) for(var k in data) msg[k]=data[k];' +
      '  window.parent.postMessage(msg,"*");' +
      '}' +
      '' +
      'function resizeNotify(){' +
      '  setTimeout(function(){' +
      '    var h = document.body.scrollHeight || document.documentElement.scrollHeight;' +
      '    notifyParent("resize",{height:h});' +
      '  },50);' +
      '}' +
      '' +
      'function render(){' +
      '  if(index >= campaigns.length){ notifyParent("close"); return; }' +
      '  var c = campaigns[index];' +
      '  var mobile = isMobile();' +
      '  container.innerHTML = buildCard(c, mobile);' +
      '  bindEvents(c);' +
      '  resizeNotify();' +
      '}' +
      '' +
      'function buildCard(c, mobile){' +
      '  var html = "";' +
      '  html += \'<div class="katana-modal">\';' +
      '  html += \'<div class="katana-modal-container">\';' +
      '' +
      '  if(mobile){' +
      '    html += \'<div class="katana-header"><p class="katana-title">\' + escHtml(c.title) + \'</p></div>\';' +
      '    html += \'<div class="katana-mobile-accept-wrap"><button class="katana-btn katana-btn-accept" id="katana-accept">Yes, please!</button></div>\';' +
      '    html += \'<div class="katana-body-mobile">\';' +
      '    html += \'<div class="katana-desc">\' + c.description + \'</div>\';' +
      '    html += \'<div class="katana-img-wrap"><img class="katana-img" src="\' + escAttr(c.image_url) + \'" alt="\' + escAttr(c.title) + \'"></div>\';' +
      '    html += \'<div class="katana-actions"><button class="katana-btn katana-btn-decline" id="katana-decline">No thanks.</button></div>\';' +
      '    html += \'</div>\';' +
      '  } else {' +
      '    html += \'<div class="katana-header"><p class="katana-title">\' + escHtml(c.title) + \'</p></div>\';' +
      '    html += \'<div class="katana-body-desktop">\';' +
      '    html += \'<div class="katana-left">\';' +
      '    html += \'<div class="katana-desc">\' + c.description + \'</div>\';' +
      '    html += \'<div class="katana-actions">\';' +
      '    html += \'<button class="katana-btn katana-btn-accept" id="katana-accept">Yes, please!</button>\';' +
      '    html += \'<button class="katana-btn katana-btn-decline" id="katana-decline">No thanks.</button>\';' +
      '    html += \'</div></div>\';' +
      '    html += \'<div class="katana-right"><div class="katana-img-wrap"><img class="katana-img" src="\' + escAttr(c.image_url) + \'" alt="\' + escAttr(c.title) + \'"></div></div>\';' +
      '    html += \'</div>\';' +
      '  }' +
      '' +
      '  html += \'<div class="katana-footer"><span class="katana-powered">Powered by <a href="https://getkatana.com/" target="_blank" class="katana-link">KATANA</a></span></div>\';' +
      '  html += \'</div></div>\';' +
      '  return html;' +
      '}' +
      '' +
      'function bindEvents(c){' +
      '  var acceptBtn = document.getElementById("katana-accept");' +
      '  var declineBtn = document.getElementById("katana-decline");' +
      '  if(acceptBtn){' +
      '    acceptBtn.addEventListener("click",function(){' +
      '      notifyParent("accept",{campaignId:c.id, link:c.destination_link});' +
      '    });' +
      '    acceptBtn.addEventListener("mouseover",function(){ this.style.backgroundColor="#1a631a"; });' +
      '    acceptBtn.addEventListener("mouseout",function(){ this.style.backgroundColor="#2c902c"; });' +
      '  }' +
      '  if(declineBtn){' +
      '    declineBtn.addEventListener("click",function(){' +
      '      index++;' +
      '      render();' +
      '    });' +
      '  }' +
      '}' +
      '' +
      'function escHtml(s){ var d=document.createElement("div"); d.textContent=s; return d.innerHTML; }' +
      'function escAttr(s){ return String(s).replace(/&/g,"&amp;").replace(/"/g,"&quot;").replace(/</g,"&lt;").replace(/>/g,"&gt;"); }' +
      '' +
      'render();' +
      'window.addEventListener("resize",function(){ render(); });' +
      '})();' +
      '</' + 'script></body></html>'
    );
  }

  // ── CSS for Iframe Content ─────────────────────────────────────────────
  function getCSS() {
    return (
      '*{margin:0;padding:0;box-sizing:border-box;}' +
      'body{font-family:Arial,Helvetica,sans-serif;background:transparent;}' +
      '.katana-modal{max-width:680px;margin:0 auto;}' +
      '.katana-modal-container{background:#fefefe;border:6px solid #000;padding:15px 20px;margin:8px;}' +
      '.katana-header{margin-bottom:10px;}' +
      '.katana-title{font-size:25px;font-weight:bold;color:#000;line-height:1.2;}' +
      '.katana-desc{font-size:13px;font-weight:bold;color:#000;line-height:1.4;}' +
      '.katana-desc br{display:block;content:"";margin-top:4px;}' +
      '.katana-body-desktop{display:grid;grid-template-columns:1fr 1fr;gap:20px;min-height:250px;}' +
      '.katana-left{display:flex;flex-direction:column;justify-content:space-between;}' +
      '.katana-right{display:flex;align-items:center;justify-content:center;}' +
      '.katana-body-mobile{display:flex;flex-direction:column;gap:10px;}' +
      '.katana-img-wrap{display:flex;justify-content:center;align-items:center;overflow:hidden;max-height:300px;}' +
      '.katana-img{width:100%;height:100%;object-fit:contain;}' +
      '.katana-actions{display:flex;flex-direction:column;align-items:center;gap:8px;margin-top:10px;}' +
      '.katana-btn{display:block;width:100%;max-width:267px;height:60px;border:none;font-size:18px;font-weight:bold;cursor:pointer;padding:13px;text-align:center;}' +
      '.katana-btn-accept{color:#fff;background-color:#2c902c;transition:background-color .2s;}' +
      '.katana-btn-accept:hover{background-color:#1a631a;}' +
      '.katana-btn-decline{color:#000;background:transparent;border:3px solid #000;transition:background-color .2s;}' +
      '.katana-btn-decline:hover{background-color:#e0e0e0;}' +
      '.katana-mobile-accept-wrap{display:flex;justify-content:center;margin-bottom:8px;}' +
      '.katana-footer{display:flex;justify-content:flex-start;margin-top:12px;}' +
      '.katana-powered{font-family:Arial,sans-serif;font-weight:bold;font-size:12px;color:#000;}' +
      '.katana-link{color:#000;text-decoration:underline;font-weight:bold;}' +
      '@media(max-width:768px){' +
      '  .katana-title{font-size:18px;}' +
      '  .katana-btn{max-width:100%;}' +
      '  .katana-modal-container{padding:12px 15px;}' +
      '}'
    );
  }
})();
