import { json } from "@remix-run/node";
import { useLoaderData } from "@remix-run/react";

export const loader = async () => {
  return json({
    appName: "KATANA",
  });
};

export default function Index() {
  const { appName } = useLoaderData();

  return (
    <div style={{ fontFamily: "Inter, system-ui, sans-serif", padding: "2rem", textAlign: "center" }}>
      <h1>{appName} Shopify App</h1>
      <p style={{ color: "#666", marginTop: "1rem" }}>
        This app provides the KATANA checkout extension for post-purchase marketing.
      </p>
      <p style={{ color: "#888", marginTop: "0.5rem", fontSize: "0.875rem" }}>
        The extension will appear on the Thank You page after checkout.
      </p>
    </div>
  );
}
