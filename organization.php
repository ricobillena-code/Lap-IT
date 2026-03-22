<?php
declare(strict_types=1);
require __DIR__ . '/site-bootstrap.php';

function orgChartAvatar(string $initials, string $startColor, string $endColor, string $badgeText): string
{
    $initials = strtoupper(trim($initials));
    $badgeText = strtoupper(trim($badgeText));

    $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 240" role="img" aria-label="{$initials} avatar">
  <defs>
    <linearGradient id="avatarGradient" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$startColor}"/>
      <stop offset="100%" stop-color="{$endColor}"/>
    </linearGradient>
    <linearGradient id="avatarPanel" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#f8fbff"/>
      <stop offset="100%" stop-color="#eaf4fb"/>
    </linearGradient>
  </defs>
  <rect width="240" height="240" rx="44" fill="url(#avatarPanel)"/>
  <rect x="16" y="16" width="208" height="208" rx="32" fill="none" stroke="{$startColor}" stroke-opacity="0.32"/>
  <circle cx="120" cy="88" r="42" fill="url(#avatarGradient)"/>
  <path d="M60 190c10-30 34-48 60-48s50 18 60 48" fill="url(#avatarGradient)"/>
  <circle cx="120" cy="88" r="50" fill="none" stroke="{$endColor}" stroke-opacity="0.28" stroke-width="2"/>
  <path d="M36 48h48" stroke="{$startColor}" stroke-opacity="0.44" stroke-width="4" stroke-linecap="round"/>
  <path d="M156 48h48" stroke="{$endColor}" stroke-opacity="0.44" stroke-width="4" stroke-linecap="round"/>
  <rect x="54" y="166" width="132" height="20" rx="10" fill="#0d1a2b" fill-opacity="0.06"/>
  <rect x="150" y="24" width="58" height="28" rx="14" fill="url(#avatarGradient)"/>
  <text x="120" y="214" text-anchor="middle" font-family="Orbitron, Arial, sans-serif" font-size="38" font-weight="800" fill="#0d1a2b">{$initials}</text>
  <text x="179" y="43" text-anchor="middle" font-family="Space Grotesk, Arial, sans-serif" font-size="12" font-weight="700" fill="#ffffff">{$badgeText}</text>
</svg>
SVG;

    return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAP IT Organization | Futuristic Team Structure</title>
    <meta name="description" content="Explore the LAP IT organizational chart through a futuristic visual layout that maps leadership, delivery, technology, operations, and client support teams.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;800&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f4f8fc;
            --surface: rgba(255, 255, 255, 0.74);
            --surface-strong: #ffffff;
            --surface-soft: rgba(13, 26, 43, 0.04);
            --text: #0d1a2b;
            --muted: #5e7085;
            --primary: #07b8ff;
            --primary-deep: #0977c9;
            --secondary: #00c789;
            --accent: #ff8a1f;
            --line: rgba(13, 26, 43, 0.1);
            --glow: 0 30px 70px rgba(16, 33, 52, 0.12);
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
            grid-template-columns: minmax(0, 1.2fr) minmax(300px, 0.8fr);
            gap: 28px;
            padding: clamp(28px, 5vw, 48px);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.94), rgba(244, 248, 252, 0.92)),
                linear-gradient(135deg, rgba(7, 184, 255, 0.04), rgba(255, 138, 31, 0.04));
            box-shadow: var(--glow);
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

        .hero h1 {
            margin: 0;
            max-width: 12ch;
            font-family: "Orbitron", sans-serif;
            font-size: clamp(2.8rem, 6vw, 5.4rem);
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
            max-width: 66ch;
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
            font-size: 1.2rem;
            line-height: 1.3;
        }

        .signal-copy {
            display: block;
            margin-top: 10px;
            color: var(--muted);
            font-size: 0.95rem;
            line-height: 1.7;
        }

        .chart-section {
            padding: 6px 0 36px;
        }

        .chart-shell {
            position: relative;
            padding: clamp(28px, 4vw, 42px);
            border: 1px solid var(--line);
            border-radius: 38px;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.95), rgba(244, 248, 252, 0.92)),
                linear-gradient(135deg, rgba(7, 184, 255, 0.04), rgba(255, 138, 31, 0.04));
            box-shadow: var(--glow);
            overflow: hidden;
            isolation: isolate;
        }

        .chart-shell::before,
        .chart-shell::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
        }

        .chart-shell::before {
            width: 420px;
            height: 420px;
            top: -190px;
            left: -140px;
            background: radial-gradient(circle, rgba(7, 184, 255, 0.16), transparent 70%);
        }

        .chart-shell::after {
            width: 340px;
            height: 340px;
            right: -140px;
            bottom: -140px;
            background: radial-gradient(circle, rgba(0, 199, 137, 0.14), transparent 70%);
        }

        .org-chart-stage {
            position: relative;
        }

        .chart-brand-mark {
            position: absolute;
            inset: 24px 0 44px;
            display: grid;
            place-items: center;
            pointer-events: none;
            z-index: 0;
        }

        .chart-brand-mark::before {
            content: "";
            position: absolute;
            width: min(1280px, 116vw);
            aspect-ratio: 1;
            border-radius: 50%;
            background:
                radial-gradient(circle, rgba(7, 184, 255, 0.14), transparent 58%),
                radial-gradient(circle at 70% 35%, rgba(255, 138, 31, 0.1), transparent 26%),
                radial-gradient(circle at 35% 70%, rgba(0, 199, 137, 0.1), transparent 24%);
            filter: blur(6px);
        }

        .chart-brand-mark::after {
            content: "";
            position: absolute;
            width: min(1060px, 102vw);
            aspect-ratio: 1;
            border-radius: 50%;
            border: 1px solid rgba(7, 184, 255, 0.18);
            box-shadow:
                0 0 48px rgba(7, 184, 255, 0.12),
                inset 0 0 42px rgba(255, 255, 255, 0.24);
        }

        .chart-brand-image {
            position: relative;
            width: min(1090px, 124vw);
            max-width: 100%;
            opacity: 0.085;
            filter:
                drop-shadow(0 0 28px rgba(7, 184, 255, 0.14))
                drop-shadow(0 0 16px rgba(255, 138, 31, 0.08));
            mix-blend-mode: multiply;
            transform-origin: center center;
            animation: lap-logo-spin 52s linear infinite;
            will-change: transform;
        }

        .section-copy {
            display: grid;
            gap: 18px;
            margin-bottom: 32px;
        }

        .section-copy h2 {
            margin: 0;
            font-family: "Orbitron", sans-serif;
            font-size: clamp(2rem, 3.8vw, 3.4rem);
            line-height: 1.05;
        }

        .section-copy p {
            margin: 0;
            max-width: 72ch;
            color: var(--muted);
            line-height: 1.8;
        }

        .status-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: var(--surface-soft);
            color: var(--text);
            font-size: 0.88rem;
        }

        .status-pill::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            box-shadow: 0 0 14px rgba(7, 184, 255, 0.24);
        }

        .org-chart {
            position: relative;
            z-index: 1;
            display: grid;
            gap: 20px;
        }

        .flow-grid,
        .section-copy {
            position: relative;
            z-index: 1;
        }

        .org-tier {
            position: relative;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 24px;
        }

        @keyframes lap-logo-spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes led-strip-scan-vertical {
            0% {
                background-position: 0 0, 50% -28px;
            }

            100% {
                background-position: 0 0, 50% calc(100% + 28px);
            }
        }

        @keyframes led-strip-scan-horizontal {
            0% {
                background-position: 0 0, -160px 50%;
            }

            100% {
                background-position: 0 0, calc(100% + 160px) 50%;
            }
        }

        .connector-single {
            position: relative;
            width: 4px;
            height: 46px;
            margin: 0 auto;
            border-radius: 999px;
            background-image:
                linear-gradient(180deg, rgba(7, 184, 255, 0.08), rgba(7, 184, 255, 0.74), rgba(0, 199, 137, 0.68)),
                linear-gradient(180deg, transparent 0%, rgba(255, 255, 255, 0.12) 34%, rgba(255, 255, 255, 0.96) 50%, rgba(255, 255, 255, 0.12) 66%, transparent 100%);
            background-repeat: no-repeat;
            background-size: 100% 100%, 100% 18px;
            box-shadow:
                0 0 20px rgba(7, 184, 255, 0.18),
                0 0 34px rgba(7, 184, 255, 0.12);
            animation: led-strip-scan-vertical 2.3s linear infinite;
        }

        .connector-split {
            position: relative;
            width: min(1180px, calc(100% - 52px));
            height: 44px;
            margin: 0 auto;
        }

        .connector-split::before {
            content: "";
            position: absolute;
            top: 0;
            left: 50%;
            width: 4px;
            height: 22px;
            transform: translateX(-50%);
            border-radius: 999px;
            background-image:
                linear-gradient(180deg, rgba(7, 184, 255, 0.74), rgba(0, 199, 137, 0.7)),
                linear-gradient(180deg, transparent 0%, rgba(255, 255, 255, 0.14) 34%, rgba(255, 255, 255, 0.96) 50%, rgba(255, 255, 255, 0.14) 66%, transparent 100%);
            background-repeat: no-repeat;
            background-size: 100% 100%, 100% 18px;
            box-shadow:
                0 0 18px rgba(7, 184, 255, 0.16),
                0 0 28px rgba(7, 184, 255, 0.1);
            animation: led-strip-scan-vertical 2.3s linear infinite;
        }

        .connector-split::after {
            content: "";
            position: absolute;
            top: 22px;
            left: clamp(24px, 5vw, 56px);
            right: clamp(24px, 5vw, 56px);
            height: 4px;
            border-radius: 999px;
            background-image:
                linear-gradient(90deg, rgba(7, 184, 255, 0.44), rgba(255, 138, 31, 0.54), rgba(0, 199, 137, 0.44)),
                linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.1) 32%, rgba(255, 255, 255, 0.94) 50%, rgba(255, 255, 255, 0.1) 68%, transparent 100%);
            background-repeat: no-repeat;
            background-size: 100% 100%, 160px 100%;
            box-shadow:
                0 0 20px rgba(7, 184, 255, 0.12),
                0 0 36px rgba(7, 184, 255, 0.08);
            animation: led-strip-scan-horizontal 3.1s linear infinite;
        }

        .node {
            position: relative;
            width: min(100%, 330px);
            padding: 22px 20px 20px;
            border: 1px solid var(--line);
            border-radius: var(--radius-md);
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(244, 248, 252, 0.96)),
                linear-gradient(135deg, rgba(7, 184, 255, 0.04), rgba(255, 255, 255, 0));
            box-shadow:
                0 24px 48px rgba(16, 33, 52, 0.12),
                inset 0 1px 0 rgba(255, 255, 255, 0.82);
            overflow: hidden;
            backdrop-filter: blur(18px);
        }

        .node::before {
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

        .node::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            right: -90px;
            bottom: -90px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(7, 184, 255, 0.1), transparent 72%);
            pointer-events: none;
        }

        .node-stem {
            position: absolute;
            top: -30px;
            left: 50%;
            width: 3px;
            height: 30px;
            transform: translateX(-50%);
            border-radius: 999px;
            background-image:
                linear-gradient(180deg, rgba(7, 184, 255, 0.7), rgba(0, 199, 137, 0.58)),
                linear-gradient(180deg, transparent 0%, rgba(255, 255, 255, 0.14) 34%, rgba(255, 255, 255, 0.96) 50%, rgba(255, 255, 255, 0.14) 66%, transparent 100%);
            background-repeat: no-repeat;
            background-size: 100% 100%, 100% 16px;
            box-shadow:
                0 0 14px rgba(7, 184, 255, 0.12),
                0 0 22px rgba(7, 184, 255, 0.08);
            animation: led-strip-scan-vertical 2.1s linear infinite;
        }

        .node-kicker {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--muted);
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.24em;
            text-transform: uppercase;
        }

        .node-kicker::before {
            content: "";
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            box-shadow: 0 0 14px rgba(7, 184, 255, 0.2);
        }

        .node-avatar {
            display: flex;
            justify-content: center;
            margin-top: 18px;
        }

        .node-avatar-image {
            display: block;
            width: 92px;
            height: 92px;
            object-fit: cover;
            border-radius: 26px;
            border: 1px solid rgba(13, 26, 43, 0.08);
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.92), rgba(238, 245, 251, 0.96));
            box-shadow:
                0 18px 32px rgba(16, 33, 52, 0.12),
                0 0 24px rgba(7, 184, 255, 0.12);
        }

        .node-primary .node-avatar-image {
            width: 104px;
            height: 104px;
        }

        .node-team-hub .node-avatar-image {
            width: 110px;
            height: 110px;
        }

        .node h3 {
            margin: 14px 0 8px;
            font-family: "Orbitron", sans-serif;
            font-size: 1.2rem;
            line-height: 1.35;
        }

        [data-org-type="person"] [data-org-field="name"] {
            text-align: center;
        }

        [data-org-type="person"] [data-org-field="role"] {
            text-align: center;
        }

        .node p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .node-list {
            margin: 18px 0 0;
            padding: 0;
            list-style: none;
            display: grid;
            gap: 10px;
        }

        .node-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border: 1px solid rgba(13, 26, 43, 0.08);
            border-radius: 14px;
            background: var(--surface-soft);
            color: var(--text);
            font-size: 0.94rem;
        }

        .node-list li::before {
            content: "";
            flex-shrink: 0;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--primary));
            box-shadow: 0 0 12px rgba(255, 138, 31, 0.16);
        }

        .node-primary {
            width: min(100%, 360px);
            text-align: center;
            background:
                radial-gradient(circle at top, rgba(7, 184, 255, 0.12), transparent 58%),
                linear-gradient(180deg, rgba(255, 255, 255, 0.98), rgba(240, 247, 252, 0.96));
        }

        .node-primary::before {
            left: 50%;
            transform: translateX(-50%);
            width: 110px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }

        .node-primary h3 {
            font-size: 1.35rem;
        }

        .node-primary p {
            max-width: 30ch;
            margin-inline: auto;
        }

        .tier-division .node {
            flex: 1 1 240px;
            max-width: 280px;
            min-width: 220px;
        }

        .tier-leadership .node {
            flex: 1 1 220px;
            max-width: 260px;
            min-width: 210px;
        }

        .tier-team {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 14px;
            align-items: start;
        }

        .tier-team .node {
            width: 100%;
            max-width: none;
            min-width: 0;
            padding: 20px 16px 18px;
        }

        .tier-team .node-avatar-image {
            width: 82px;
            height: 82px;
            border-radius: 22px;
        }

        .tier-team .node h3 {
            font-size: 1rem;
        }

        .tier-team .node p {
            font-size: 0.9rem;
        }

        .node-team-hub {
            width: min(100%, 430px);
            text-align: center;
            background:
                radial-gradient(circle at top, rgba(0, 199, 137, 0.12), transparent 58%),
                linear-gradient(180deg, rgba(255, 255, 255, 0.94), rgba(240, 247, 252, 0.92));
        }

        .node-team-hub::before {
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            background: linear-gradient(90deg, var(--secondary), var(--primary));
        }

        .flow-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-top: 30px;
        }

        .flow-card {
            padding: 18px 16px;
            border: 1px solid var(--line);
            border-radius: 22px;
            background: var(--surface-soft);
        }

        .flow-card strong {
            display: block;
            font-family: "Orbitron", sans-serif;
            font-size: 0.98rem;
            line-height: 1.4;
        }

        .flow-card span {
            display: block;
            margin-top: 10px;
            color: var(--muted);
            font-size: 0.92rem;
            line-height: 1.7;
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
            .hero-surface {
                grid-template-columns: 1fr;
            }

            .chart-brand-mark {
                inset: 52px 0 64px;
            }

            .chart-brand-image {
                width: min(870px, 112vw);
            }

            .tier-team {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 16px;
            }

            .flow-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 860px) {
            .tier-division .node {
                max-width: none;
            }

            .connector-split {
                width: calc(100% - 24px);
            }
        }

        @media (max-width: 760px) {
            .hero {
                padding-top: 26px;
            }

            .tier-team {
                grid-template-columns: 1fr;
            }

            .chart-brand-mark {
                inset: 72px 0 76px;
            }

            .chart-brand-image {
                width: min(590px, 132vw);
                opacity: 0.075;
            }

            .connector-split {
                width: 4px;
                height: 52px;
            }

            .connector-split::before {
                height: 52px;
            }

            .connector-split::after,
            .node-stem {
                display: none;
            }

            .flow-grid {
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

            .connector-single,
            .chart-brand-image,
            .connector-split::before,
            .connector-split::after,
            .node-stem {
                animation: none;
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
                        <div class="eyebrow">Our Team</div>
                        <h1>
                            <span class="hero-highlight">team structure</span>
                        </h1>
                        <p>
                            This version of the page follows your real team lineup, starting from the founder and
                            leadership group and moving down into the software developer and tech support team. The
                            layout keeps the hierarchy clear while preserving the futuristic control-room look.
                        </p>
                    </div>

                    <div class="hero-side reveal">
                        <article class="signal-card">
                            <span class="signal-label">Leadership Layer</span>
                            <span class="signal-value">5 core leadership roles</span>
                            <span class="signal-copy">The chart starts with Jude L and branches into operations, marketing, IBS, and corporate governance.</span>
                        </article>

                        <article class="signal-card">
                            <span class="signal-label">Engineering Grid</span>
                            <span class="signal-value">8 technical team members</span>
                            <span class="signal-copy">Our developer and support team now has its own dedicated branch under the leadership structure.</span>
                        </article>

                        <article class="signal-card">
                            <span class="signal-label">Support Flow</span>
                            <span class="signal-value">Build, demo, service, logistics</span>
                            <span class="signal-copy">The lower tier shows how development, product, technical support, and logistics connect as one working unit.</span>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="chart-section" aria-labelledby="organization-chart-title">
            <div class="shell">
                <div class="chart-shell">
                    <div class="section-copy reveal">
                        <div class="eyebrow">Structure Map</div>
                        <h2 id="organization-chart-title">Chart shaped around our actual team.</h2>
                        <p>
                            The structure begins with the founder and leadership group, then moves into the software
                            developer and tech support team where the build, demo, service, product, and logistics roles
                            sit together in one visible branch.
                        </p>
                        <div class="status-row" aria-label="Chart highlights">
                            <span class="status-pill">Comming soon</span>
                            <span class="status-pill">Comming soon</span>
                            <span class="status-pill">Comming soon</span>
                            <span class="status-pill">Comming soon</span>
                        </div>
                    </div>

                    <div class="org-chart-stage">
                        <div class="chart-brand-mark reveal" aria-hidden="true">
                            <img class="chart-brand-image" src="lap2.png" alt="" loading="eager" decoding="async">
                        </div>

                        <div class="org-chart" aria-label="LAP IT organizational chart">
                        <div class="org-tier reveal">
                            <article class="node node-primary" data-org-record data-org-id="founder-ceo" data-org-type="person" data-org-tier="founder" data-org-order="1" data-org-image-url="">
                                <span class="node-kicker" data-org-field="section">Founder Layer</span>
                                <div class="node-avatar">
                                    <img class="node-avatar-image" src="<?= htmlspecialchars(orgChartAvatar('JL', '#07b8ff', '#00c789', 'CEO'), ENT_QUOTES, 'UTF-8') ?>" alt="Portrait placeholder for Jude L" loading="lazy" data-org-field="image">
                                </div>
                                <h3 data-org-field="name">Jude L</h3>
                                <p data-org-field="role">Founder - CEO</p>
                            </article>
                        </div>

                        <div class="connector-split reveal" aria-hidden="true"></div>

                        <div class="org-tier tier-leadership">
                            <article class="node reveal" data-org-record data-org-id="leadership-joseph" data-org-type="person" data-org-tier="leadership" data-org-order="2" data-org-image-url="">
                                <span class="node-stem" aria-hidden="true"></span>
                                <span class="node-kicker" data-org-field="section">Leadership</span>
                                <div class="node-avatar">
                                    <img class="node-avatar-image" src="<?= htmlspecialchars(orgChartAvatar('JO', '#07b8ff', '#0977c9', 'COO'), ENT_QUOTES, 'UTF-8') ?>" alt="Portrait placeholder for Joseph D." loading="lazy" data-org-field="image">
                                </div>
                                <h3 data-org-field="name">Joseph D.</h3>
                                <p data-org-field="role">COO</p>
                            </article>

                            <article class="node reveal" data-org-record data-org-id="leadership-charisse" data-org-type="person" data-org-tier="leadership" data-org-order="3" data-org-image-url="">
                                <span class="node-stem" aria-hidden="true"></span>
                                <span class="node-kicker" data-org-field="section">Leadership</span>
                                <div class="node-avatar">
                                    <img class="node-avatar-image" src="<?= htmlspecialchars(orgChartAvatar('CL', '#ff8a1f', '#07b8ff', 'MKT'), ENT_QUOTES, 'UTF-8') ?>" alt="Portrait placeholder for Charisse L." loading="lazy" data-org-field="image">
                                </div>
                                <h3 data-org-field="name">Charisse L.</h3>
                                <p data-org-field="role">Marketing Head</p>
                            </article>

                            <article class="node reveal" data-org-record data-org-id="leadership-roy" data-org-type="person" data-org-tier="leadership" data-org-order="4" data-org-image-url="">
                                <span class="node-stem" aria-hidden="true"></span>
                                <span class="node-kicker" data-org-field="section">Leadership</span>
                                <div class="node-avatar">
                                    <img class="node-avatar-image" src="<?= htmlspecialchars(orgChartAvatar('RB', '#ff8a1f', '#00c789', 'IBS'), ENT_QUOTES, 'UTF-8') ?>" alt="Portrait placeholder for Roy B" loading="lazy" data-org-field="image">
                                </div>
                                <h3 data-org-field="name">Roy B</h3>
                                <p data-org-field="role">IBS Founder</p>
                            </article>

                            <article class="node reveal" data-org-record data-org-id="leadership-richard" data-org-type="person" data-org-tier="leadership" data-org-order="5" data-org-image-url="">
                                <span class="node-stem" aria-hidden="true"></span>
                                <span class="node-kicker" data-org-field="section">Leadership</span>
                                <div class="node-avatar">
                                    <img class="node-avatar-image" src="<?= htmlspecialchars(orgChartAvatar('RS', '#07b8ff', '#ff8a1f', 'SEC'), ENT_QUOTES, 'UTF-8') ?>" alt="Portrait placeholder for Richard S." loading="lazy" data-org-field="image">
                                </div>
                                <h3 data-org-field="name">Richard S.</h3>
                                <p data-org-field="role">Corporate Secretary</p>
                            </article>
                        </div>

                        <div class="connector-single reveal" aria-hidden="true"></div>

                        <div class="org-tier reveal">
                            <article class="node node-team-hub" data-org-record data-org-id="team-hub" data-org-type="group" data-org-tier="team-unit" data-org-order="6" data-org-image-url="">
                                <span class="node-kicker" data-org-field="section">Technical Unit</span>
                                <div class="node-avatar">
                                    <img class="node-avatar-image" src="<?= htmlspecialchars(orgChartAvatar('TT', '#00c789', '#07b8ff', 'TEAM'), ENT_QUOTES, 'UTF-8') ?>" alt="Team placeholder for software developer and tech support group" loading="lazy" data-org-field="image">
                                </div>
                                <h3 data-org-field="name">SOFTWARE DEVELOPER &amp; TECH SUPPORT TEAM</h3>
                                <p data-org-field="role">The product, engineering, technical service, demo, and logistics roles grouped into one focused execution branch.</p>
                            </article>
                        </div>

                        <div class="connector-single reveal" aria-hidden="true"></div>

                        <div class="org-tier reveal">
                            <article class="node node-primary" data-org-record data-org-id="team-lead-jonas" data-org-type="person" data-org-tier="team-lead" data-org-order="7" data-org-image-url="">
                                <span class="node-kicker" data-org-field="section">Team Lead</span>
                                <div class="node-avatar">
                                    <img class="node-avatar-image" src="<?= htmlspecialchars(orgChartAvatar('JD', '#07b8ff', '#00c789', 'LEAD'), ENT_QUOTES, 'UTF-8') ?>" alt="Portrait placeholder for Jonas D." loading="lazy" data-org-field="image">
                                </div>
                                <h3 data-org-field="name">Jonas D.</h3>
                                <p data-org-field="role">Lead Developer</p>
                            </article>
                        </div>

                        <div class="connector-split reveal" aria-hidden="true"></div>

                        <div class="org-tier tier-team">
                            <article class="node reveal" data-org-record data-org-id="team-kurby" data-org-type="person" data-org-tier="team" data-org-order="8" data-org-image-url="">
                                <span class="node-stem" aria-hidden="true"></span>
                                <span class="node-kicker" data-org-field="section">Developer</span>
                                <div class="node-avatar">
                                    <img class="node-avatar-image" src="<?= htmlspecialchars(orgChartAvatar('KU', '#00c789', '#0977c9', 'DEV'), ENT_QUOTES, 'UTF-8') ?>" alt="Portrait placeholder for Kurby" loading="lazy" data-org-field="image">
                                </div>
                                <h3 data-org-field="name">Kurby</h3>
                                <p data-org-field="role">Software Developer</p>
                            </article>

                            <article class="node reveal" data-org-record data-org-id="team-nan" data-org-type="person" data-org-tier="team" data-org-order="9" data-org-image-url="">
                                <span class="node-stem" aria-hidden="true"></span>
                                <span class="node-kicker" data-org-field="section">Developer</span>
                                <div class="node-avatar">
                                    <img class="node-avatar-image" src="<?= htmlspecialchars(orgChartAvatar('NA', '#07b8ff', '#00c789', 'DEV'), ENT_QUOTES, 'UTF-8') ?>" alt="Portrait placeholder for Nan" loading="lazy" data-org-field="image">
                                </div>
                                <h3 data-org-field="name">Nan</h3>
                                <p data-org-field="role">Software Developer</p>
                            </article>

                            <article class="node reveal" data-org-record data-org-id="team-ronnie" data-org-type="person" data-org-tier="team" data-org-order="10" data-org-image-url="">
                                <span class="node-stem" aria-hidden="true"></span>
                                <span class="node-kicker" data-org-field="section">Technical Service</span>
                                <div class="node-avatar">
                                    <img class="node-avatar-image" src="<?= htmlspecialchars(orgChartAvatar('RM', '#ff8a1f', '#07b8ff', 'TECH'), ENT_QUOTES, 'UTF-8') ?>" alt="Portrait placeholder for Ronnie M." loading="lazy" data-org-field="image">
                                </div>
                                <h3 data-org-field="name">Ronnie M.</h3>
                                <p data-org-field="role">Software Technician</p>
                            </article>

                            <article class="node reveal" data-org-record data-org-id="team-gabriel" data-org-type="person" data-org-tier="team" data-org-order="11" data-org-image-url="">
                                <span class="node-stem" aria-hidden="true"></span>
                                <span class="node-kicker" data-org-field="section">Demonstration</span>
                                <div class="node-avatar">
                                    <img class="node-avatar-image" src="<?= htmlspecialchars(orgChartAvatar('GG', '#07b8ff', '#ff8a1f', 'DEMO'), ENT_QUOTES, 'UTF-8') ?>" alt="Portrait placeholder for Gabriel G." loading="lazy" data-org-field="image">
                                </div>
                                <h3 data-org-field="name">Gabriel G.</h3>
                                <p data-org-field="role">System Demonstrator</p>
                            </article>

                            <article class="node reveal" data-org-record data-org-id="team-julius" data-org-type="person" data-org-tier="team" data-org-order="12" data-org-image-url="">
                                <span class="node-stem" aria-hidden="true"></span>
                                <span class="node-kicker" data-org-field="section">Technical Service</span>
                                <div class="node-avatar">
                                    <img class="node-avatar-image" src="<?= htmlspecialchars(orgChartAvatar('JN', '#00c789', '#ff8a1f', 'SR'), ENT_QUOTES, 'UTF-8') ?>" alt="Portrait placeholder for Julius N." loading="lazy" data-org-field="image">
                                </div>
                                <h3 data-org-field="name">Julius N.</h3>
                                <p data-org-field="role">Senior Technician</p>
                            </article>

                            <article class="node reveal" data-org-record data-org-id="team-james" data-org-type="person" data-org-tier="team" data-org-order="13" data-org-image-url="">
                                <span class="node-stem" aria-hidden="true"></span>
                                <span class="node-kicker" data-org-field="section">Product</span>
                                <div class="node-avatar">
                                    <img class="node-avatar-image" src="<?= htmlspecialchars(orgChartAvatar('JG', '#07b8ff', '#00c789', 'PM'), ENT_QUOTES, 'UTF-8') ?>" alt="Portrait placeholder for James G." loading="lazy" data-org-field="image">
                                </div>
                                <h3 data-org-field="name">James G.</h3>
                                <p data-org-field="role">Product Manager</p>
                            </article>

                            <article class="node reveal" data-org-record data-org-id="team-espiero" data-org-type="person" data-org-tier="team" data-org-order="14" data-org-image-url="">
                                <span class="node-stem" aria-hidden="true"></span>
                                <span class="node-kicker" data-org-field="section">Operations</span>
                                <div class="node-avatar">
                                    <img class="node-avatar-image" src="<?= htmlspecialchars(orgChartAvatar('ES', '#ff8a1f', '#00c789', 'OPS'), ENT_QUOTES, 'UTF-8') ?>" alt="Portrait placeholder for Espiero S." loading="lazy" data-org-field="image">
                                </div>
                                <h3 data-org-field="name">Espiero S.</h3>
                                <p data-org-field="role">Logistics</p>
                            </article>
                        </div>
                        </div>
                    </div>

                    <div class="flow-grid reveal" aria-label="How the organization operates">
                        <article class="flow-card">
                            <strong>01. Founder Signal</strong>
                            <span>Jude L leads the overall direction of the company and keeps the organization aligned at the top.</span>
                        </article>
                        <article class="flow-card">
                            <strong>02. Leadership Signal</strong>
                            <span>Operations, marketing, IBS, and corporate governance sit directly below the CEO as the core leadership layer.</span>
                        </article>
                        <article class="flow-card">
                            <strong>03. Build Signal</strong>
                            <span>Jonas D leads the technical branch where development, support, demonstrations, product work, and logistics connect.</span>
                        </article>
                        <article class="flow-card">
                            <strong>04. Support Signal</strong>
                            <span>The lower tier makes it easy to see who handles software build work, technical service, demos, product ownership, and logistics.</span>
                        </article>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/partials/site-footer.php'; ?>

    <script type="module" src="supabase-auth.js.php"></script>
    <script type="module" src="organization-page.js.php"></script>
    <script src="responsive-nav.js.php?v=20260321a"></script>
    <script>
        const revealItems = document.querySelectorAll(".reveal");
        const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

        if (prefersReducedMotion || !("IntersectionObserver" in window)) {
            revealItems.forEach((item) => item.classList.add("visible"));
        } else {
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("visible");
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.18,
                rootMargin: "0px 0px -40px 0px",
            });

            revealItems.forEach((item) => revealObserver.observe(item));
        }
    </script>
</body>
</html>
