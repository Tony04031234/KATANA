# Katana Platform — Operating Costs

*A simple guide to how much it costs to run this platform each month. Written in plain language.*

---

## Quick Summary

**Expect to pay roughly $15–$40 per month** to run Katana when you're getting started.

This covers hosting (where the app runs) and the database (where campaigns and lead data are stored). There are no hidden fees — what you see below is what you pay.

---

## What You're Paying For

Katana runs on **Heroku**. Heroku is like renting a small office for your app — you pay a flat monthly fee and they handle the servers, security updates, and keeping everything online.

You need two things:

1. **The app** — the website that powers the popup, admin panel, and API  
2. **The database** — where we store merchants, campaigns, and captured leads  

Heroku charges separately for each. Both are billed monthly.

---

## Cost Breakdown

### Option A — Budget (for testing or low traffic)

| Item | What it is | Cost per month |
|------|------------|----------------|
| App (Eco dyno) | Runs your app. Sleeps after 30 minutes of no activity, so the first visitor after a quiet period may wait a few seconds. | $5 |
| Database (Essential-0) | 1 GB storage. Enough for thousands of leads and many campaigns. | $5 |
| **Total** | | **$10/month** |

**Best for:** Internal testing, demos, or very light use (a few merchants, low order volume).

---

### Option B — Recommended (for real use)

| Item | What it is | Cost per month |
|------|------------|----------------|
| App (Basic dyno) | Runs your app. **Always on** — no sleep, so the popup loads instantly every time. | $7 |
| Database (Essential-1) | 10 GB storage. Plenty of room for leads and campaigns as you grow. | $9 |
| **Total** | | **$16/month** |

**Best for:** Live merchants, real customers, and day-to-day use. This is the sweet spot for most setups.

---

### Option C — If you grow

| Item | What it is | Cost per month |
|------|------------|----------------|
| App (Standard-1X) | More power, zero-downtime deploys, better monitoring. | $25 |
| Database (Essential-2) | 32 GB storage. For higher lead volume. | $20 |
| **Total** | | **$45/month** |

**Best for:** Many merchants, high traffic, or when you need smoother updates and more reliability.

---

## What's Included (at no extra cost)

- **SSL certificate** — Your site runs over HTTPS (secure). No extra charge.  
- **Custom domain** — You can use your own domain (e.g. app.getkatana.com) for free.  
- **Automatic backups** — Heroku keeps your database safe.  
- **Updates** — Heroku handles server and security updates.

---

## What's NOT included

- **Domain name** — If you want a custom domain like `app.getkatana.com`, you pay your registrar (often $10–15 per year).  
- **Email** — The platform doesn’t send transactional emails today. If you add that later, services like SendGrid or Mailgun cost extra (often free tiers available).  

---

## How to Think About It

- **$16/month** ≈ **53 cents per day** — less than a coffee.  
- **$16/month** ≈ **$192 per year** — similar to a streaming subscription.  

You can start with Option A ($10) for testing and move to Option B ($16) when you go live. Switching is a simple config change and takes minutes.

---

## Summary Table

| Use case | App | Database | Total/month |
|----------|-----|----------|-------------|
| Testing / demos | Eco ($5) | Essential-0 ($5) | $10 |
| **Live use (recommended)** | **Basic ($7)** | **Essential-1 ($9)** | **$16** |
| Growth / higher traffic | Standard-1X ($25) | Essential-2 ($20) | $45 |

---

*Pricing reflects Heroku's published rates as of early 2025. Prices are in USD. Check [heroku.com/pricing](https://www.heroku.com/pricing) for the latest.*
