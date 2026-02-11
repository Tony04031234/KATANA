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

function KatanaOffers() {
  const shop = useShop();
  const settings = useSettings();
  const email = useEmail();
  const totalAmount = useTotalAmount();

  const [campaigns, setCampaigns] = useState([]);
  const [index, setIndex] = useState(0);
  const [loading, setLoading] = useState(true);

  // KATANA API host — configurable via extension settings, with default
  const katanaHost =
    settings.katana_host ||
    "https://katana-ads-platform-fd8c16296fac.herokuapp.com";

  // Shop's myshopify domain (e.g. "tuan-nguyen-126.myshopify.com")
  const shopUrl = shop.myshopifyDomain;

  // Fetch active campaigns from KATANA API on mount
  useEffect(() => {
    if (!shopUrl) {
      setLoading(false);
      return;
    }

    fetch(
      `${katanaHost}/api/v1/fetch-ad?shop_url=${encodeURIComponent(shopUrl)}`,
      {
        method: "GET",
        headers: { Accept: "application/json" },
        credentials: "omit",
      }
    )
      .then((r) => {
        if (!r.ok) throw new Error(r.status);
        return r.json();
      })
      .then((data) => {
        if (data.success && data.campaigns && data.campaigns.length > 0) {
          setCampaigns(data.campaigns);
        }
      })
      .catch(() => {
        // Silently fail — no campaigns to show
      })
      .finally(() => {
        setLoading(false);
      });
  }, [shopUrl, katanaHost]);

  // Log a lead to the KATANA API
  function logLead(campaign) {
    const payload = {
      shop_url: shopUrl,
      campaign_id: campaign.id,
      customer_email: email || null,
      order_value: totalAmount?.amount || null,
    };

    // Use credentials: "omit" to avoid CORS issues with cookies
    // Use keepalive: true to ensure the request completes even if the page navigates
    fetch(`${katanaHost}/api/v1/log-lead`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify(payload),
      credentials: "omit",
      keepalive: true,
    }).catch(() => {
      // Silently fail — the redirect will still work
    });
  }

  // Handle "Yes, please!" click
  function handleAccept(campaign) {
    logLead(campaign);
    // Note: The extension can't directly open URLs.
    // The Link component will handle navigation.
  }

  // Handle "No thanks." click — move to next campaign or hide
  function handleDecline() {
    setIndex((i) => i + 1);
  }

  // Nothing to show
  if (loading || !campaigns.length || index >= campaigns.length) {
    return null;
  }

  const campaign = campaigns[index];

  // Strip HTML tags from campaign description
  const description = campaign.description
    ? campaign.description.replace(/<[^>]*>/g, "")
    : "";

  return (
    <BlockStack spacing="loose" border="base" cornerRadius="base" padding="base">
      {/* Title */}
      <Heading level={2}>{campaign.title}</Heading>

      <Divider />

      {/* Content: description + image side by side on desktop */}
      <InlineLayout columns={["fill", 160]} spacing="base" blockAlignment="center">
        {/* Left: description + actions */}
        <BlockStack spacing="base">
          <Text size="base">{description}</Text>

          <BlockStack spacing="tight">
            <Button
              kind="primary"
              appearance="base"
              onPress={() => handleAccept(campaign)}
              to={campaign.destination_link}
              external={true}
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

        {/* Right: campaign image */}
        {campaign.image_url && (
          <View>
            <Image
              source={campaign.image_url}
              accessibilityDescription={campaign.title}
              cornerRadius="base"
              aspectRatio={1}
              fit="cover"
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
