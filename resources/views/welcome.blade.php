<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KATANA — Post-Purchase Marketing Platform</title>
    <meta name="description" content="KATANA is a scalable SaaS platform for post-purchase marketing. Manage campaigns, track leads, and integrate seamlessly with Shopify.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* ── Reset & Base ─────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #0a0a0a;
            color: #e0e0e0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* ── Ambient Background ───────────────────────────────── */
        .bg-glow {
            position: fixed;
            top: -40%;
            left: 50%;
            transform: translateX(-50%);
            width: 900px;
            height: 900px;
            background: radial-gradient(circle, rgba(44, 144, 44, 0.06) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        /* ── Nav ──────────────────────────────────────────────── */
        .nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            padding: 1.25rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        }
        .nav-brand {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: 0.2em;
            color: #fff;
            text-decoration: none;
        }
        .nav-brand span {
            color: #2c902c;
        }
        .nav-login {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.5rem;
            font-size: 0.85rem;
            font-weight: 600;
            color: #fff;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.25s ease;
        }
        .nav-login:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.2);
        }

        /* ── Hero ─────────────────────────────────────────────── */
        .hero {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 10rem 2rem 5rem;
            min-height: 80vh;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 1rem;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #2c902c;
            background: rgba(44, 144, 44, 0.08);
            border: 1px solid rgba(44, 144, 44, 0.15);
            border-radius: 100px;
            margin-bottom: 2rem;
            animation: fadeInUp 0.6s ease both;
        }
        .hero-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            background: #2c902c;
            border-radius: 50%;
            animation: pulse-dot 2s ease-in-out infinite;
        }
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
        .hero h1 {
            font-size: clamp(3rem, 8vw, 6rem);
            font-weight: 900;
            letter-spacing: -0.03em;
            line-height: 1;
            color: #fff;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.6s ease 0.1s both;
        }
        .hero h1 .accent {
            background: linear-gradient(135deg, #2c902c 0%, #4ade80 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-sub {
            font-size: clamp(1.05rem, 2vw, 1.3rem);
            font-weight: 400;
            color: #888;
            max-width: 560px;
            line-height: 1.7;
            margin-bottom: 3rem;
            animation: fadeInUp 0.6s ease 0.2s both;
        }
        .hero-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
            animation: fadeInUp 0.6s ease 0.3s both;
        }
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.9rem 2.2rem;
            font-size: 0.95rem;
            font-weight: 600;
            color: #fff;
            background: #2c902c;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 0 30px rgba(44, 144, 44, 0.2);
        }
        .btn-primary:hover {
            background: #248f24;
            transform: translateY(-2px);
            box-shadow: 0 0 50px rgba(44, 144, 44, 0.3);
        }
        .btn-primary svg {
            width: 16px;
            height: 16px;
            transition: transform 0.2s ease;
        }
        .btn-primary:hover svg {
            transform: translateX(3px);
        }
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.9rem 2.2rem;
            font-size: 0.95rem;
            font-weight: 600;
            color: #ccc;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.15);
            color: #fff;
        }

        /* ── Stats Row ────────────────────────────────────────── */
        .stats {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: center;
            gap: 4rem;
            padding: 0 2rem 5rem;
            animation: fadeInUp 0.6s ease 0.4s both;
        }
        .stat {
            text-align: center;
        }
        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.02em;
        }
        .stat-label {
            font-size: 0.8rem;
            font-weight: 500;
            color: #666;
            margin-top: 0.3rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        /* ── Divider ──────────────────────────────────────────── */
        .divider {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.06), transparent);
        }

        /* ── Features ─────────────────────────────────────────── */
        .features {
            position: relative;
            z-index: 1;
            max-width: 1100px;
            margin: 0 auto;
            padding: 5rem 2rem;
        }
        .features-header {
            text-align: center;
            margin-bottom: 3.5rem;
        }
        .features-header h2 {
            font-size: 2rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.02em;
            margin-bottom: 0.8rem;
        }
        .features-header p {
            font-size: 1.05rem;
            color: #666;
            max-width: 500px;
            margin: 0 auto;
            line-height: 1.6;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }
        .feature-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 2rem;
            transition: all 0.35s ease;
            position: relative;
            overflow: hidden;
        }
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(44, 144, 44, 0.3), transparent);
            opacity: 0;
            transition: opacity 0.35s ease;
        }
        .feature-card:hover {
            background: rgba(255, 255, 255, 0.03);
            border-color: rgba(255, 255, 255, 0.08);
            transform: translateY(-4px);
        }
        .feature-card:hover::before {
            opacity: 1;
        }
        .feature-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(44, 144, 44, 0.08);
            border: 1px solid rgba(44, 144, 44, 0.12);
            border-radius: 12px;
            margin-bottom: 1.5rem;
            color: #2c902c;
        }
        .feature-icon svg {
            width: 22px;
            height: 22px;
        }
        .feature-card h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 0.6rem;
        }
        .feature-card p {
            font-size: 0.9rem;
            color: #777;
            line-height: 1.65;
        }

        /* ── CTA Section ──────────────────────────────────────── */
        .cta {
            position: relative;
            z-index: 1;
            text-align: center;
            padding: 5rem 2rem 6rem;
        }
        .cta-box {
            max-width: 700px;
            margin: 0 auto;
            padding: 4rem 3rem;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 24px;
            position: relative;
            overflow: hidden;
        }
        .cta-box::before {
            content: '';
            position: absolute;
            top: -1px;
            left: 20%;
            right: 20%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(44, 144, 44, 0.4), transparent);
        }
        .cta-box h2 {
            font-size: 1.8rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 0.8rem;
        }
        .cta-box p {
            font-size: 1rem;
            color: #777;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        /* ── Footer ───────────────────────────────────────────── */
        .footer {
            position: relative;
            z-index: 1;
            margin-top: auto;
            text-align: center;
            padding: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.04);
        }
        .footer p {
            font-size: 0.8rem;
            color: #444;
        }
        .footer a {
            color: #555;
            text-decoration: none;
            transition: color 0.2s;
        }
        .footer a:hover {
            color: #2c902c;
        }

        /* ── Animations ───────────────────────────────────────── */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ── Responsive ───────────────────────────────────────── */
        @media (max-width: 768px) {
            .nav { padding: 1rem 1.25rem; }
            .hero { padding: 8rem 1.5rem 3rem; min-height: auto; }
            .hero-sub { font-size: 1rem; }
            .stats { gap: 2rem; flex-wrap: wrap; padding-bottom: 3rem; }
            .stat-value { font-size: 1.5rem; }
            .features { padding: 3rem 1.5rem; }
            .features-grid { grid-template-columns: 1fr; gap: 1rem; }
            .cta { padding: 3rem 1.5rem 4rem; }
            .cta-box { padding: 2.5rem 1.5rem; }
        }
        @media (min-width: 769px) and (max-width: 1024px) {
            .features-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

    <!-- Ambient glow -->
    <div class="bg-glow"></div>

    <!-- Navigation -->
    <nav class="nav">
        <a href="/" class="nav-brand">KATA<span>N</span>A</a>
        <a href="/admin" class="nav-login">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
            Admin Login
        </a>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-badge">Platform Live</div>
        <h1>
            <span class="accent">KATANA</span>
        </h1>
        <p class="hero-sub">
            The post-purchase marketing platform that turns every order confirmation into a new revenue opportunity. Manage campaigns, capture leads, and grow your brand — all from one dashboard.
        </p>
        <div class="hero-actions">
            <a href="/admin" class="btn-primary">
                Open Dashboard
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
            <a href="/admin" class="btn-secondary">
                View Documentation
            </a>
        </div>
    </section>

    <!-- Stats -->
    <div class="stats">
        <div class="stat">
            <div class="stat-value">99.9%</div>
            <div class="stat-label">Uptime</div>
        </div>
        <div class="stat">
            <div class="stat-value">&lt;50ms</div>
            <div class="stat-label">API Response</div>
        </div>
        <div class="stat">
            <div class="stat-value">Shopify</div>
            <div class="stat-label">Native Integration</div>
        </div>
    </div>

    <div class="divider"></div>

    <!-- Features -->
    <section class="features">
        <div class="features-header">
            <h2>Everything you need</h2>
            <p>A complete toolkit for post-purchase monetisation, built for scale.</p>
        </div>
        <div class="features-grid">
            <!-- Campaign Management -->
            <div class="feature-card">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                </div>
                <h3>Campaign Management</h3>
                <p>Create, schedule, and manage post-purchase ad campaigns with a powerful admin panel. Target the right audiences at the perfect moment.</p>
            </div>
            <!-- Lead Tracking -->
            <div class="feature-card">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </div>
                <h3>Real-Time Lead Tracking</h3>
                <p>Every click, every conversion — tracked in real time. Monitor campaign performance with detailed analytics and exportable lead data.</p>
            </div>
            <!-- Shopify Integration -->
            <div class="feature-card">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                </div>
                <h3>Shopify Integration</h3>
                <p>Drop a single snippet into your Shopify store and you're live. Works seamlessly on storefronts with automatic shop detection.</p>
            </div>
        </div>
    </section>

    <div class="divider"></div>

    <!-- CTA -->
    <section class="cta">
        <div class="cta-box">
            <h2>Ready to get started?</h2>
            <p>Log in to the admin dashboard to manage your merchants, campaigns, and track leads in real time.</p>
            <a href="/admin" class="btn-primary">
                Go to Admin Panel
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; {{ date('Y') }} KATANA. All rights reserved.</p>
    </footer>

</body>
</html>
