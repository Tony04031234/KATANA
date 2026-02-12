# Deploying the Shopify app (Checkout extension)

The Katana Checkout extension must be deployed to Shopify separately from the Heroku backend.

## Option 1: Use local Shopify CLI (recommended)

From this directory, install dependencies and deploy:

```bash
cd /Users/tuannguyen/Applications/katana/shopify-app
npm install
npm run deploy
```

`npm run deploy` runs `npx shopify app deploy`, which uses the `@shopify/cli` package in this project. No global install needed.

## Option 2: Install Shopify CLI globally

If you prefer a global CLI:

```bash
npm install -g @shopify/cli
```

Then from this directory:

```bash
cd /Users/tuannguyen/Applications/katana/shopify-app
shopify app deploy
```

## Notes

- You must be logged in to Shopify (Partner account) and have the app linked. If needed, run `shopify app config link` first.
- If you see "no space left on device", free disk space before running `npm install`.
- After deploy, merchants with the app installed will receive the updated extension (e.g. placement_id, event tracking, click_id+UTMs).
