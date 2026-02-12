import { useState, useEffect } from "react";
import {
  reactExtension,
  BlockStack,
  InlineLayout,
  Image,
  Button,
  Text,
  Heading,
  View,
  Divider,
  Spinner,
  useSettings,
  useShop,
  useEmail,
  useTotalAmount,
} from "@shopify/ui-extensions-react/checkout";

// Register the extension for the Thank You page
export default reactExtension(
  "purchase.thank-you.block.render",
  () => <KatanaOffers />
);

/**
 * Strip HTML tags and decode common HTML entities for plain-text display.
 */
function stripHtml(html) {
  if (!html) return "";
  // Remove all HTML tags
  let text = html.replace(/<[^>]*>/g, "");
  // Decode common HTML entities
  text = text
    .replace(/&amp;/g, "&")
    .replace(/&lt;/g, "<")
    .replace(/&gt;/g, ">")
    .replace(/&quot;/g, '"')
    .replace(/&#39;/g, "'")
    .replace(/&nbsp;/g, " ")
    .replace(/&#(\d+);/g, (_, code) => String.fromCharCode(code))
    .replace(/&[a-zA-Z]+;/g, " "); // Fallback: replace any remaining entities with space
  // Collapse excessive whitespace
  text = text.replace(/\s+/g, " ").trim();
  return text;
}

function KatanaOffers() {
  const shop = useShop();
  const settings = useSettings();
  const email = useEmail();
  const totalAmount = useTotalAmount();

  const [campaigns, setCampaigns] = useState([]);
  const [index, setIndex] = useState(0);
  const [loading, setLoading] = useState(true);
  const [imageError, setImageError] = useState(false);

  // KATANA API host — configurable via extension settings, with default
  const katanaHost =
    settings.katana_host ||
    "https://katana-ads-platform-fd8c16296fac.herokuapp.com";

  // Optional placement_id for remote swap; when set, fetch-ad uses placement_id instead of shop_url
  const placementId = settings.placement_id?.trim() || null;

  // Shop's myshopify domain (e.g. "tuan-nguyen-126.myshopify.com")
  const shopUrl = shop.myshopifyDomain;

  // Reset image error state when campaign changes
  useEffect(() => {
    setImageError(false);
  }, [index]);

  // Fetch active campaigns from KATANA API on mount (with single retry)
  useEffect(() => {
    if (!shopUrl) {
      setLoading(false);
      return;
    }

    const fetchUrl = placementId
      ? `${katanaHost}/api/v1/fetch-ad?placement_id=${encodeURIComponent(placementId)}`
      : `${katanaHost}/api/v1/fetch-ad?shop_url=${encodeURIComponent(shopUrl)}`;

    function doFetch(isRetry) {
      fetch(fetchUrl, {
        method: "GET",
        headers: { Accept: "application/json" },
        credentials: "omit",
      })
        .then((r) => {
          if (!r.ok) throw new Error(r.status);
          return r.json();
        })
        .then((data) => {
          if (data.success && data.campaigns && data.campaigns.length > 0) {
            setCampaigns(data.campaigns);
          }
          setLoading(false);
        })
        .catch(() => {
          if (isRetry) {
            fetch(`${katanaHost}/api/v1/log-event`, {
              method: "POST",
              headers: { "Content-Type": "application/json", Accept: "application/json" },
              body: JSON.stringify({ event_type: "error", shop_url: shopUrl || null }),
              credentials: "omit",
            }).catch(() => {});
          }
          if (!isRetry) {
            setTimeout(() => doFetch(true), 2000);
          } else {
            setLoading(false);
          }
        });
    }

    doFetch(false);
  }, [shopUrl, katanaHost, placementId]);

  // Build redirect URL with click_id + UTMs
  function buildRedirectUrl(destinationLink, campaignId, clickId) {
    if (!clickId) return destinationLink;
    const sep = destinationLink.indexOf("?") >= 0 ? "&" : "?";
    return `${destinationLink}${sep}utm_source=katana&utm_medium=post_purchase&utm_campaign=${encodeURIComponent(String(campaignId))}&click_id=${encodeURIComponent(clickId)}`;
  }

  // Log a lead to the KATANA API; returns promise resolving to click_id or null
  function logLead(campaign) {
    const payload = {
      shop_url: shopUrl,
      campaign_id: campaign.id,
      customer_email: email || null,
      order_value: totalAmount?.amount || null,
    };

    return fetch(`${katanaHost}/api/v1/log-lead`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify(payload),
      credentials: "omit",
      keepalive: true,
    })
      .then((r) => r.json())
      .then((data) => (data && data.click_id) || null)
      .catch(() => null);
  }

  // Handle "Yes, please!" click: log event, log lead, then open destination with click_id + UTMs
  function handleAccept(campaign) {
    logEvent("yes", campaign.id);
    logLead(campaign).then((clickId) => {
      const url = buildRedirectUrl(campaign.destination_link, campaign.id, clickId);
      if (typeof window !== "undefined" && window.open) {
        window.open(url, "_blank");
      }
    });
  }

  // Log widget event (impression, yes, no, dismiss, error)
  function logEvent(eventType, campaignId) {
    const payload = {
      event_type: eventType,
      campaign_id: campaignId ?? null,
      placement_id: placementId || null,
      shop_url: shopUrl || null,
    };
    fetch(`${katanaHost}/api/v1/log-event`, {
      method: "POST",
      headers: { "Content-Type": "application/json", Accept: "application/json" },
      body: JSON.stringify(payload),
      credentials: "omit",
    }).catch(() => {});
  }

  // Handle "No thanks." click — move to next campaign or hide
  function handleDecline() {
    if (campaigns[index]) logEvent("no", campaigns[index].id);
    setIndex((i) => i + 1);
  }

  // Log impression when a campaign is shown
  useEffect(() => {
    if (campaigns.length && index < campaigns.length && campaigns[index]) {
      logEvent("impression", campaigns[index].id);
    }
  }, [index, campaigns]);

  // Show loading spinner while fetching campaigns
  if (loading) {
    return (
      <BlockStack spacing="loose" border="base" cornerRadius="base" padding="base" inlineAlignment="center">
        <Spinner size="large" />
        <Text size="small" appearance="subdued">Loading offers...</Text>
      </BlockStack>
    );
  }

  // Nothing to show
  if (!campaigns.length || index >= campaigns.length) {
    return null;
  }

  const campaign = campaigns[index];

  // Strip HTML tags and decode entities from campaign description
  const description = stripHtml(campaign.description);

  return (
    <BlockStack spacing="loose" border="base" cornerRadius="base" padding="base">
      {/* Title */}
      <Heading level={2}>{campaign.title}</Heading>

      <Divider />

      {/* Content: description + image side by side on desktop */}
      <InlineLayout columns={imageError || !campaign.image_url ? ["fill"] : ["fill", 160]} spacing="base" blockAlignment="center">
        {/* Left: description + actions */}
        <BlockStack spacing="base">
          <Text size="base">{description}</Text>

          <BlockStack spacing="tight">
            <Button
              kind="primary"
              appearance="base"
              onPress={() => handleAccept(campaign)}
            >
              Yes, please!
            </Button>

            <Button
              kind="secondary"
              onPress={handleDecline}
            >
              No thanks.
            </Button>
          </BlockStack>
        </BlockStack>

        {/* Right: campaign image (hidden if load fails) */}
        {campaign.image_url && !imageError && (
          <View>
            <Image
              source={campaign.image_url}
              accessibilityDescription={campaign.title}
              cornerRadius="base"
              aspectRatio={1}
              fit="cover"
              onError={() => setImageError(true)}
            />
          </View>
        )}
      </InlineLayout>

      {/* Powered by */}
      <Text size="small" appearance="subdued">
        Powered by KATANA
      </Text>
    </BlockStack>
  );
}
