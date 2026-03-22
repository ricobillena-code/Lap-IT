<?php
declare(strict_types=1);
require __DIR__ . '/site-bootstrap.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About LAP IT | Connected Business Solutions</title>
    <meta name="description" content="Learn more about LAP IT and how the brand connects business software, hardware, queuing systems, and modern web development into one practical service mix.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;800&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f4f8fc;
            --surface: rgba(255, 255, 255, 0.76);
            --surface-strong: #ffffff;
            --surface-soft: rgba(13, 26, 43, 0.04);
            --text: #0d1a2b;
            --muted: #5e7085;
            --primary: #07b8ff;
            --primary-deep: #0977c9;
            --secondary: #00c789;
            --accent: #ff8a1f;
            --line: rgba(13, 26, 43, 0.1);
            --shadow: 0 30px 70px rgba(16, 33, 52, 0.12);
            --radius-lg: 34px;
            --radius-md: 26px;
            --radius-sm: 16px;
            --max-width: 1440px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: "Space Grotesk", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(7, 184, 255, 0.18), transparent 30%),
                radial-gradient(circle at 85% 12%, rgba(0, 199, 137, 0.14), transparent 22%),
                linear-gradient(180deg, #f8fbff 0%, #eef5fb 55%, #f6fbff 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(13, 26, 43, 0.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(13, 26, 43, 0.035) 1px, transparent 1px);
            background-size: 80px 80px;
            mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.16));
            pointer-events: none;
            z-index: -2;
        }

        body::after {
            content: "";
            position: fixed;
            width: 420px;
            height: 420px;
            top: -120px;
            right: -80px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 138, 31, 0.16), transparent 70%);
            filter: blur(18px);
            pointer-events: none;
            z-index: -1;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .shell {
            width: min(var(--max-width), calc(100% - 24px));
            margin: 0 auto;
        }

        main {
            padding-bottom: 96px;
        }

        .hero {
            padding: 52px 0 30px;
        }

        .hero-surface {
            position: relative;
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(320px, 0.85fr);
            gap: 28px;
            padding: clamp(28px, 5vw, 48px);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.94), rgba(244, 248, 252, 0.92)),
                linear-gradient(135deg, rgba(7, 184, 255, 0.04), rgba(255, 138, 31, 0.04));
            box-shadow: var(--shadow);
            overflow: hidden;
            isolation: isolate;
        }

        .hero-surface::before,
        .hero-surface::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
        }

        .hero-surface::before {
            width: 360px;
            height: 360px;
            top: -180px;
            right: -110px;
            background: radial-gradient(circle, rgba(7, 184, 255, 0.16), transparent 70%);
        }

        .hero-surface::after {
            width: 280px;
            height: 280px;
            bottom: -120px;
            left: -90px;
            background: radial-gradient(circle, rgba(255, 138, 31, 0.14), transparent 70%);
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            color: var(--primary-deep);
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.28em;
            text-transform: uppercase;
        }

        .eyebrow::before {
            content: "";
            width: 34px;
            height: 2px;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            box-shadow: 0 0 18px rgba(7, 184, 255, 0.28);
        }

        h1,
        h2,
        h3 {
            margin: 0;
            font-family: "Orbitron", sans-serif;
        }

        .hero h1 {
            max-width: 12ch;
            font-size: clamp(2.8rem, 6vw, 5.1rem);
            line-height: 0.94;
            letter-spacing: -0.04em;
        }

        .hero-highlight {
            display: block;
            color: transparent;
            background: linear-gradient(90deg, var(--primary-deep) 0%, var(--primary) 52%, var(--secondary) 100%);
            -webkit-background-clip: text;
            background-clip: text;
        }

        .hero-copy p {
            max-width: 68ch;
            margin: 22px 0 0;
            color: var(--muted);
            font-size: 1.05rem;
            line-height: 1.8;
        }

        .hero-side {
            display: grid;
            gap: 16px;
            align-content: center;
        }

        .signal-card {
            position: relative;
            padding: 18px 18px 16px;
            border: 1px solid var(--line);
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.82);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7);
            overflow: hidden;
        }

        .signal-card::before {
            content: "";
            position: absolute;
            inset: 0 auto auto 18px;
            width: 72px;
            height: 3px;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }

        .signal-label {
            display: block;
            margin-top: 8px;
            color: var(--muted);
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.24em;
            text-transform: uppercase;
        }

        .signal-value {
            display: block;
            margin-top: 12px;
            font-family: "Orbitron", sans-serif;
            font-size: 1.14rem;
            line-height: 1.3;
        }

        .signal-copy {
            display: block;
            margin-top: 10px;
            color: var(--muted);
            font-size: 0.95rem;
            line-height: 1.7;
        }

        .content-section {
            padding: 10px 0 0;
        }

        .content-shell {
            position: relative;
            padding: clamp(26px, 4vw, 40px);
            border: 1px solid var(--line);
            border-radius: 38px;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.95), rgba(244, 248, 252, 0.92)),
                linear-gradient(135deg, rgba(7, 184, 255, 0.04), rgba(255, 138, 31, 0.04));
            box-shadow: var(--shadow);
            overflow: hidden;
            isolation: isolate;
        }

        .content-shell::before {
            content: "";
            position: absolute;
            inset: auto -120px -140px auto;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 199, 137, 0.12), transparent 72%);
            pointer-events: none;
            z-index: -1;
        }

        .section-copy {
            display: grid;
            gap: 18px;
            margin-bottom: 32px;
        }

        .section-copy h2 {
            font-size: clamp(2rem, 3.8vw, 3.2rem);
            line-height: 1.05;
        }

        .section-copy p {
            margin: 0;
            max-width: 72ch;
            color: var(--muted);
            line-height: 1.8;
        }

        .story-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.08fr) minmax(280px, 0.92fr);
            gap: 22px;
            align-items: start;
        }

        .story-card,
        .value-card,
        .service-card,
        .cta-card {
            position: relative;
            padding: 22px 20px;
            border: 1px solid var(--line);
            border-radius: var(--radius-md);
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(244, 248, 252, 0.96)),
                linear-gradient(135deg, rgba(7, 184, 255, 0.04), rgba(255, 255, 255, 0));
            box-shadow:
                0 24px 48px rgba(16, 33, 52, 0.12),
                inset 0 1px 0 rgba(255, 255, 255, 0.82);
            overflow: hidden;
        }

        .story-card::before,
        .value-card::before,
        .service-card::before,
        .cta-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 20px;
            width: 82px;
            height: 3px;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            box-shadow: 0 0 18px rgba(7, 184, 255, 0.16);
        }

        .story-card p,
        .value-card p,
        .service-card p,
        .cta-card p {
            margin: 14px 0 0;
            color: var(--muted);
            line-height: 1.8;
        }

        .story-metrics {
            display: grid;
            gap: 16px;
        }

        .metric {
            padding: 18px;
            border: 1px solid var(--line);
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.84);
        }

        .metric strong {
            display: block;
            font-family: "Orbitron", sans-serif;
            font-size: 1rem;
            line-height: 1.4;
        }

        .metric span {
            display: block;
            margin-top: 8px;
            color: var(--muted);
            font-size: 0.94rem;
            line-height: 1.7;
        }

        .value-grid,
        .service-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-top: 18px;
        }

        .service-grid {
            margin-top: 0;
        }

        .card-kicker {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--muted);
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.24em;
            text-transform: uppercase;
        }

        .card-kicker::before {
            content: "";
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            box-shadow: 0 0 14px rgba(7, 184, 255, 0.2);
        }

        .service-card h3,
        .value-card h3,
        .story-card h3,
        .cta-card h3 {
            margin-top: 16px;
            font-size: 1.08rem;
            line-height: 1.35;
        }

        .badge-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            min-height: 38px;
            padding: 0 14px;
            border-radius: 999px;
            border: 1px solid rgba(13, 26, 43, 0.1);
            background: var(--surface-soft);
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--text);
        }

        .cta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 20px;
        }

        .cta-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 46px;
            padding: 0 18px;
            border-radius: 999px;
            font-size: 0.92rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .cta-link.primary {
            color: #ffffff;
            background: linear-gradient(135deg, var(--primary-deep), var(--primary));
            box-shadow: 0 18px 32px rgba(7, 119, 201, 0.18);
        }

        .cta-link.secondary {
            border: 1px solid rgba(13, 26, 43, 0.12);
            background: rgba(255, 255, 255, 0.88);
        }

        .cta-link:hover {
            transform: translateY(-1px);
        }

        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition:
                opacity 0.8s ease,
                transform 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 1080px) {
            .hero-surface,
            .story-grid {
                grid-template-columns: 1fr;
            }

            .value-grid,
            .service-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .hero {
                padding-top: 26px;
            }

            .value-grid,
            .service-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            .reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }
    </style>
    <link rel="stylesheet" href="site-chrome.css?v=20260321a">
    <link rel="stylesheet" href="responsive-nav.css?v=20260321a">
</head>
<body>
    <?php include __DIR__ . '/partials/site-header.php'; ?>

    <main id="top">
        <section class="hero">
            <div class="shell">
                <div class="hero-surface">
                    <div class="hero-copy reveal">
                        <div class="eyebrow">About LAP IT</div>
                        <h1>
                            <span class="hero-highlight">connected</span>
                            business solutions
                        </h1>
                        <p>
                            LAP IT brings together business software, hardware deployment, queuing systems, and modern web
                            development so companies can work with one practical partner instead of managing disconnected
                            tools and suppliers.
                        </p>
                        <p>
                            The goal is simple: help businesses run smoother with solutions that feel aligned from the
                            front desk to the back office, from the devices on the counter to the digital experience
                            customers see online.
                        </p>
                    </div>

                    <div class="hero-side reveal">
                        <article class="signal-card">
                            <span class="signal-label">Core Mix</span>
                            <span class="signal-value">Software + hardware in one service flow</span>
                            <span class="signal-copy">LAP IT covers operational systems, physical devices, implementation support, and digital presentation under one brand.</span>
                        </article>

                        <article class="signal-card">
                            <span class="signal-label">Business Focus</span>
                            <span class="signal-value">Built around real daily operations</span>
                            <span class="signal-copy">The service mix is shaped for businesses that need reliable tools for transactions, guest management, queues, support, and online presence.</span>
                        </article>

                        <article class="signal-card">
                            <span class="signal-label">Working Style</span>
                            <span class="signal-value">Practical, clear, and support-oriented</span>
                            <span class="signal-copy">The approach focuses on deployment-ready solutions that are easier to understand, easier to use, and easier to maintain over time.</span>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="content-section" aria-labelledby="about-story-title">
            <div class="shell">
                <div class="content-shell">
                    <div class="section-copy reveal">
                        <div class="eyebrow">Who We Are</div>
                        <h2 id="about-story-title">LAP IT helps businesses connect their systems, devices, and digital presence.</h2>
                        <p>
                            Instead of treating software, hardware, and web presence as separate projects, LAP IT presents
                            them as one connected operational story. That means point-of-sale systems, PMS tools, queuing
                            solutions, hardware deployment, and web development can support the same business goals.
                        </p>
                    </div>

                    <div class="story-grid reveal">
                        <article class="story-card">
                            <span class="card-kicker">Our Direction</span>
                            <h3>One brand built around practical business operations.</h3>
                            <p>
                                LAP IT is positioned to support businesses that need more than one tool to operate well.
                                Many teams need software to manage daily work, hardware to run that software smoothly, and
                                a web presence that makes the business easier to discover and trust. LAP IT brings those
                                needs into one clearer service mix.
                            </p>
                            <p>
                                The result is a more unified offer: systems for transactions and operations, devices that
                                support those workflows, and web experiences that help present the business more clearly to
                                customers.
                            </p>
                            <div class="badge-row" aria-label="LAP IT solution areas">
                                <span class="badge">POS</span>
                                <span class="badge">PMS</span>
                                <span class="badge">QTRACK</span>
                                <span class="badge">Hardware</span>
                                <span class="badge">Web Development</span>
                            </div>
                        </article>

                        <div class="story-metrics" aria-label="LAP IT strengths">
                            <article class="metric">
                                <strong>Integrated service approach</strong>
                                <span>Software, hardware, and web work together instead of being treated like separate ideas.</span>
                            </article>
                            <article class="metric">
                                <strong>Business-ready deployments</strong>
                                <span>The focus stays on solutions that are useful in real business environments, not just on features in isolation.</span>
                            </article>
                            <article class="metric">
                                <strong>Support-minded execution</strong>
                                <span>Implementation, technical support, demonstration, and logistics all matter in the full customer experience.</span>
                            </article>
                        </div>
                    </div>

                    <div class="section-copy reveal" style="margin-top: 34px;">
                        <div class="eyebrow">What We Do</div>
                        <h2>Service areas designed to support the full LAP IT offer.</h2>
                        <p>
                            The brand is strongest when each service line supports the others. That creates a clearer path
                            for businesses looking for complete operational support instead of isolated products.
                        </p>
                    </div>

                    <div class="service-grid reveal">
                        <article class="service-card">
                            <span class="card-kicker">POS Systems</span>
                            <h3>Sales and transaction tools for day-to-day operations.</h3>
                            <p>LAP IT surfaces point-of-sale solutions for businesses that need reliable transaction handling, operational speed, and smoother front-counter workflows.</p>
                        </article>

                        <article class="service-card">
                            <span class="card-kicker">PMS Systems</span>
                            <h3>Management tools for hospitality and property operations.</h3>
                            <p>The PMS offering supports businesses that need stronger control over reservations, rooms, reporting, and service coordination.</p>
                        </article>

                        <article class="service-card">
                            <span class="card-kicker">QTRACK</span>
                            <h3>Queuing solutions that improve customer flow and visibility.</h3>
                            <p>Queue management becomes part of the larger service story, helping businesses handle waiting lines more clearly and professionally.</p>
                        </article>

                        <article class="service-card">
                            <span class="card-kicker">Hardware</span>
                            <h3>Business-ready devices that support the software layer.</h3>
                            <p>Printers, laptops, POS devices, networking, CCTV, and related hardware are presented as practical tools that complete the operational setup.</p>
                        </article>

                        <article class="service-card">
                            <span class="card-kicker">Web Development</span>
                            <h3>Digital experiences that present the business more clearly.</h3>
                            <p>Landing pages and business websites help translate the real LAP IT service mix into a stronger online presence for customers and leads.</p>
                        </article>

                        <article class="service-card">
                            <span class="card-kicker">Support</span>
                            <h3>Implementation, guidance, and service after deployment.</h3>
                            <p>The overall experience is supported by technical work, demonstrations, logistics, and ongoing help that make the solutions easier to trust and use.</p>
                        </article>
                    </div>

                    <div class="section-copy reveal" style="margin-top: 34px;">
                        <div class="eyebrow">Why LAP IT</div>
                        <h2>A clearer operational story for businesses that need more than one tool.</h2>
                        <p>
                            LAP IT stands out most when the service mix feels unified. Businesses often need connected
                            systems, dependable devices, and a professional online presence at the same time. This page
                            makes that relationship easier to understand.
                        </p>
                    </div>

                    <div class="value-grid reveal">
                        <article class="value-card">
                            <span class="card-kicker">Clarity</span>
                            <h3>One offer that explains the full business setup more clearly.</h3>
                            <p>Visitors can quickly understand that LAP IT is not only about one product category, but about the larger operational environment around it.</p>
                        </article>

                        <article class="value-card">
                            <span class="card-kicker">Alignment</span>
                            <h3>Software and hardware are presented as connected, not separate.</h3>
                            <p>That alignment helps the brand feel more complete and makes the service mix easier to trust for real business use.</p>
                        </article>

                        <article class="value-card">
                            <span class="card-kicker">Support</span>
                            <h3>Execution matters as much as the products themselves.</h3>
                            <p>The team structure, demonstrations, technical support, and deployment support all strengthen the promise behind the solutions.</p>
                        </article>
                    </div>

                    <article class="cta-card reveal" style="margin-top: 28px;">
                        <span class="card-kicker">Explore More</span>
                        <h3>See how the team and service mix fit together.</h3>
                        <p>
                            If you want a better view of the people behind the work or the hardware side of the business,
                            you can continue into the organization page and the hardware page next.
                        </p>
                        <div class="cta-row">
                            <a class="cta-link primary" href="organization.php">View Organization</a>
                            <a class="cta-link secondary" href="hardware.php">Browse Hardware</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/partials/site-footer.php'; ?>

    <script type="module" src="supabase-auth.js.php"></script>
    <script src="responsive-nav.js.php?v=20260321a"></script>
    <script>
        const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

        if (!prefersReducedMotion) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("visible");
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.18,
                rootMargin: "0px 0px -40px 0px"
            });

            document.querySelectorAll(".reveal").forEach((element) => {
                observer.observe(element);
            });
        } else {
            document.querySelectorAll(".reveal").forEach((element) => {
                element.classList.add("visible");
            });
        }
    </script>
</body>
</html>
