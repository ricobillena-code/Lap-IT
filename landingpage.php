<?php require __DIR__ . '/site-bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAP IT | Business Software, Hardware, and Web Solutions</title>
    <meta name="description" content="LAP IT business solutions for POS, PMS, queuing systems, hardware deployment, and modern web development presented in one clear digital platform.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f4f8fc;
            --surface: rgba(255, 255, 255, 0.74);
            --surface-strong: #ffffff;
            --text: #0d1a2b;
            --muted: #5e7085;
            --primary: #07b8ff;
            --primary-deep: #0977c9;
            --secondary: #00c789;
            --accent: #ff8a1f;
            --shadow: 0 30px 70px rgba(16, 33, 52, 0.12);
            --radius-lg: 28px;
            --radius-sm: 14px;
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
            border-radius: 50%;
            top: -120px;
            right: -80px;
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

        .shell-hero {
            width: 100%;
            max-width: none;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(255, 255, 255, 0.98);
            border-bottom: 1px solid rgba(13, 26, 43, 0.08);
            box-shadow: 0 10px 30px rgba(13, 26, 43, 0.06);
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 42px;
            min-height: 80px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
            line-height: 0;
        }

        .brand-lockup {
            display: inline-flex;
            align-items: center;
            line-height: 0;
        }

        .brand-logo-svg {
            display: block;
            width: auto;
            height: 60px;
            overflow: visible;
        }

        .brand-logo-image {
            display: block;
            width: auto;
            height: 60px;
            object-fit: contain;
        }

        .brand-logo-fallback {
            display: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 34px;
        }

        .nav-auth {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: auto;
        }

        .nav-auth-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 18px;
            border-radius: 999px;
            border: 1px solid rgba(13, 26, 43, 0.12);
            background: rgba(255, 255, 255, 0.8);
            color: #0d1a2b;
            font-size: 0.92rem;
            font-weight: 700;
            font-family: inherit;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease, color 0.2s ease;
        }

        .nav-auth-link:hover {
            transform: translateY(-1px);
            color: #0a73d3;
            border-color: rgba(10, 115, 211, 0.22);
        }

        .nav-auth-link.signup {
            color: #ffffff;
            background: linear-gradient(135deg, var(--primary-deep), var(--primary));
            border-color: transparent;
            box-shadow: 0 14px 26px rgba(7, 119, 201, 0.18);
        }

        .nav-auth-link.signup:hover {
            color: #ffffff;
            box-shadow: 0 18px 30px rgba(7, 119, 201, 0.24);
        }

        .nav-links > a,
        .nav-dropdown {
            min-height: 80px;
        }

        .nav-links a,
        .nav-trigger {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #0d1a2b;
            font-size: 1.02rem;
            font-weight: 700;
            font-family: inherit;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            transition: color 0.2s ease;
            background: none;
            border: 0;
            padding: 0;
            cursor: pointer;
        }

        .nav-links a.active,
        .nav-links a:hover,
        .nav-trigger:hover,
        .nav-dropdown:hover .nav-trigger,
        .nav-dropdown:focus-within .nav-trigger {
            color: #0a73d3;
        }

        .nav-caret {
            width: 7px;
            height: 7px;
            border-right: 1.5px solid currentColor;
            border-bottom: 1.5px solid currentColor;
            transform: rotate(45deg) translateY(-1px);
            opacity: 0.65;
        }

        .nav-dropdown {
            position: relative;
            display: inline-flex;
            align-items: center;
            height: 100%;
        }

        .nav-trigger {
            appearance: none;
            line-height: 1;
            min-height: 80px;
            padding: 0 2px;
        }

        .dropdown-menu {
            position: absolute;
            top: calc(100% - 1px);
            left: 0;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            min-width: 356px;
            padding: 10px 14px 12px;
            background: rgba(255, 255, 255, 0.99);
            border: 1px solid rgba(13, 26, 43, 0.12);
            border-radius: 0 0 16px 16px;
            box-shadow: 0 18px 36px rgba(13, 26, 43, 0.14);
            overflow: hidden;
            opacity: 0;
            visibility: hidden;
            transform: translateY(8px);
            transition: opacity 0.18s ease, transform 0.18s ease, visibility 0.18s ease;
            pointer-events: none;
            z-index: 60;
        }

        .nav-dropdown:hover .dropdown-menu,
        .nav-dropdown:focus-within .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            min-height: 58px;
            padding: 0 18px;
            color: #3d4652;
            font-size: 0.92rem;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: 0.01em;
            text-transform: uppercase;
            border-top: 1px solid rgba(13, 26, 43, 0.08);
            border-radius: 12px;
            transition: background 0.18s ease, color 0.18s ease;
            white-space: nowrap;
        }

        .dropdown-item:first-child {
            border-top: 0;
        }

        .dropdown-item:hover,
        .dropdown-item:focus-visible {
            background: rgba(7, 184, 255, 0.06);
            color: #0a73d3;
        }

        .dropdown-arrow {
            width: 7px;
            height: 7px;
            border-right: 1.5px solid currentColor;
            border-top: 1.5px solid currentColor;
            transform: rotate(45deg);
            flex-shrink: 0;
        }

        .dropdown-label {
            min-width: 0;
            flex: 1;
            padding-right: 8px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 48px;
            padding: 0 22px;
            border-radius: 999px;
            border: 1px solid transparent;
            font-weight: 700;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease, background 0.25s ease;
            cursor: pointer;
        }

        .button:hover {
            transform: translateY(-2px);
        }

        .button.primary {
            color: #fff;
            background: linear-gradient(135deg, var(--primary-deep), var(--primary));
            box-shadow: 0 18px 30px rgba(7, 119, 201, 0.22);
        }

        .button.secondary {
            background: rgba(255, 255, 255, 0.8);
            border-color: rgba(13, 26, 43, 0.08);
            color: var(--text);
        }

        .hero {
            padding: 62px 0 32px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.02fr) minmax(0, 0.98fr);
            gap: 42px;
            align-items: center;
        }

        .hero-grid > * {
            min-width: 0;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.66);
            border: 1px solid rgba(7, 184, 255, 0.16);
            color: var(--primary-deep);
            font-family: "Orbitron", sans-serif;
            font-size: 0.78rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
        }

        .eyebrow::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            box-shadow: 0 0 0 6px rgba(0, 199, 137, 0.14);
        }

        .hero-copy h1 {
            margin: 18px 0 18px;
            font-size: clamp(3rem, 7vw, 5.4rem);
            line-height: 0.95;
            letter-spacing: -0.06em;
            max-width: 10ch;
        }

        .hero-copy h1 .hero-highlight {
            display: inline-block;
            background-clip: text;
            background: linear-gradient(135deg, var(--primary-deep), var(--secondary));
            -webkit-background-clip: text;
            color: transparent;
        }

        .hero-copy p {
            margin: 0 0 28px;
            max-width: 58ch;
            color: var(--muted);
            font-size: 1.08rem;
            line-height: 1.7;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 30px;
        }

        .hero-metrics {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
        }

        .metric {
            min-width: 150px;
            padding: 16px 18px;
            border-radius: var(--radius-sm);
            background: rgba(255, 255, 255, 0.68);
            border: 1px solid rgba(13, 26, 43, 0.08);
            box-shadow: 0 12px 30px rgba(18, 38, 59, 0.06);
        }

        .metric strong {
            display: block;
            font-size: 1.35rem;
            margin-bottom: 6px;
        }

        .metric span {
            color: var(--muted);
            font-size: 0.92rem;
        }

        .hero-panel {
            position: relative;
        }

        .dashboard {
            position: relative;
            padding: 22px;
            border-radius: 34px;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.95), rgba(237, 244, 250, 0.86));
            border: 1px solid rgba(13, 26, 43, 0.08);
            box-shadow: var(--shadow);
            overflow: hidden;
            isolation: isolate;
        }

        .dashboard::before {
            content: "";
            position: absolute;
            inset: auto auto 24px -55px;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(7, 184, 255, 0.16), transparent 68%);
            z-index: -1;
        }

        .dashboard-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 22px;
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(13, 26, 43, 0.05);
            color: var(--muted);
            font-size: 0.82rem;
        }

        .chip::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--secondary);
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 16px;
        }

        .card {
            padding: 18px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.82);
            border: 1px solid rgba(13, 26, 43, 0.08);
            backdrop-filter: blur(10px);
        }

        .graph {
            display: flex;
            align-items: end;
            gap: 10px;
            height: 180px;
            margin-top: 22px;
        }

        .bar {
            flex: 1;
            border-radius: 20px 20px 8px 8px;
            background: linear-gradient(180deg, rgba(7, 184, 255, 0.2), rgba(7, 119, 201, 0.88));
            position: relative;
            min-height: 48px;
            animation: rise 1.2s ease both;
        }

        .bar:nth-child(2) {
            animation-delay: 0.08s;
        }

        .bar:nth-child(3) {
            animation-delay: 0.16s;
        }

        .bar:nth-child(4) {
            animation-delay: 0.24s;
        }

        .bar:nth-child(5) {
            animation-delay: 0.32s;
        }

        .bar:nth-child(6) {
            animation-delay: 0.4s;
        }

        .bar::after {
            content: "";
            position: absolute;
            inset: 12px 10px auto 10px;
            height: 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.28);
        }

        .mini-stack {
            display: grid;
            gap: 16px;
        }

        .signal {
            display: grid;
            gap: 12px;
            margin-top: 18px;
        }

        .signal-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            color: var(--muted);
            font-size: 0.9rem;
        }

        .signal-row span:last-child {
            color: var(--text);
            font-weight: 700;
        }

        .badge-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-top: 16px;
        }

        .badge {
            padding: 12px;
            border-radius: 16px;
            background: rgba(7, 184, 255, 0.08);
            color: var(--primary-deep);
            font-size: 0.82rem;
            font-weight: 700;
            text-align: center;
        }

        .hero {
            position: relative;
            padding: 0 0 44px;
            overflow: clip;
        }

        .hero-surface {
            position: relative;
            padding: clamp(30px, 4vw, 58px);
            border-radius: 0;
            background:
                linear-gradient(135deg, rgba(6, 60, 108, 0.96), rgba(10, 132, 214, 0.94) 55%, rgba(0, 199, 137, 0.9) 100%);
            overflow: hidden;
            box-shadow: 0 34px 90px rgba(5, 38, 68, 0.28);
            isolation: isolate;
        }

        .hero-surface::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.07) 1px, transparent 1px);
            background-size: 88px 88px;
            opacity: 0.28;
            mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.95), rgba(0, 0, 0, 0.25));
            z-index: -2;
        }

        .hero-surface::after {
            content: "";
            position: absolute;
            inset: -20%;
            background:
                radial-gradient(circle at 18% 25%, rgba(255, 255, 255, 0.16), transparent 22%),
                radial-gradient(circle at 80% 14%, rgba(255, 158, 27, 0.18), transparent 18%),
                radial-gradient(circle at 72% 72%, rgba(255, 255, 255, 0.12), transparent 24%);
            z-index: -1;
        }

        .hero-copy {
            color: #f5fbff;
            position: relative;
            z-index: 2;
        }

        .hero-copy > * {
            opacity: 0;
            animation: heroFadeUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        .hero-copy .eyebrow {
            animation-delay: 0.1s;
        }

        .hero-copy h1 {
            color: #ffffff;
            max-width: 9ch;
            margin-top: 20px;
            animation-delay: 0.2s;
        }

        .hero-copy p {
            max-width: 58ch;
            color: rgba(241, 249, 255, 0.82);
            animation-delay: 0.35s;
        }

        .hero-copy .hero-tech-list {
            animation-delay: 0.45s;
        }

        .hero-copy .hero-actions {
            animation-delay: 0.55s;
        }

        .hero-copy .hero-metrics {
            animation-delay: 0.7s;
        }

        .hero .eyebrow {
            background: rgba(255, 255, 255, 0.12);
            color: #d7f6ff;
            border-color: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(14px);
        }

        .hero-copy h1 {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.02em;
        }

        .hero-line {
            display: block;
        }

        .hero-line-typed {
            min-height: 1.05em;
        }

        .typed-cluster {
            position: relative;
            display: inline-block;
            white-space: nowrap;
            max-width: 100%;
            color: #ffd18c;
            text-shadow: 0 0 24px rgba(255, 158, 27, 0.2);
        }

        .typed-sizer {
            visibility: hidden;
            display: inline-block;
            pointer-events: none;
        }

        .typed-live {
            position: absolute;
            inset: 0;
            display: inline-flex;
            align-items: center;
            max-width: 100%;
        }

        .typed-word {
            display: inline-block;
            max-width: 100%;
            background: linear-gradient(135deg, #ffffff, #ffd18c);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }

        .typed-caret {
            display: inline-block;
            width: 0.09em;
            height: 0.92em;
            margin-left: 0.08em;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 999px;
            animation: caretBlink 0.9s steps(1, end) infinite;
            vertical-align: middle;
        }

        .hero-tech-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 26px;
        }

        .hero-tech-list span {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(14px);
            color: rgba(255, 255, 255, 0.92);
            font-size: 0.86rem;
        }

        .hero-tech-list span::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.88);
            box-shadow: 0 0 0 5px rgba(255, 255, 255, 0.08);
        }

        .hero .button.secondary {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.18);
            color: #ffffff;
            backdrop-filter: blur(12px);
        }

        .hero .button.primary {
            background: linear-gradient(135deg, #ff9e1b, #ffc764);
            color: #102138;
            box-shadow: 0 18px 36px rgba(255, 158, 27, 0.28);
        }

        .hero .metric {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.14);
            box-shadow: none;
            backdrop-filter: blur(14px);
        }

        .hero .metric strong {
            color: #ffffff;
        }

        .hero .metric span {
            color: rgba(241, 249, 255, 0.76);
        }

        .hero-panel {
            position: relative;
            z-index: 2;
            perspective: 1400px;
        }

        .hero-orb {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(14px);
            z-index: 0;
        }

        .hero-orb-a {
            width: 340px;
            height: 340px;
            top: -80px;
            left: -50px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.18), transparent 70%);
        }

        .hero-orb-b {
            width: 260px;
            height: 260px;
            right: 8%;
            top: 20px;
            background: radial-gradient(circle, rgba(255, 158, 27, 0.22), transparent 68%);
        }

        .hero-orb-c {
            width: 220px;
            height: 220px;
            bottom: -30px;
            left: 40%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.12), transparent 70%);
        }

        .hero-particle {
            position: absolute;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.6);
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            border-radius: 18px;
            min-width: 42px;
            min-height: 42px;
            padding: 0 12px;
            font-family: "Orbitron", sans-serif;
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            z-index: 1;
            animation: floatParticle var(--float-duration, 7s) ease-in-out infinite;
            animation-delay: var(--float-delay, 0s);
        }

        .hero-particle-a {
            top: 10%;
            right: 10%;
        }

        .hero-particle-b {
            top: 28%;
            right: 3%;
        }

        .hero-particle-c {
            top: 68%;
            right: 18%;
        }

        .hero-particle-d {
            bottom: 12%;
            left: 8%;
        }

        .dashboard {
            position: relative;
            padding: 24px;
            border-radius: 30px;
            background:
                linear-gradient(180deg, rgba(7, 20, 36, 0.72), rgba(4, 12, 24, 0.88));
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow: 0 28px 60px rgba(3, 15, 29, 0.35);
            overflow: hidden;
            isolation: isolate;
            transform-style: preserve-3d;
            transition: transform 0.24s ease, box-shadow 0.24s ease;
        }

        .dashboard::before {
            content: "";
            position: absolute;
            inset: auto auto -70px -60px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 158, 27, 0.18), transparent 72%);
            z-index: -1;
        }

        .dashboard::after {
            content: "";
            position: absolute;
            inset: -20% auto auto -35%;
            width: 55%;
            height: 180%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.07), transparent);
            transform: rotate(18deg);
            animation: shimmerSweep 7s linear infinite;
            z-index: -1;
        }

        .dashboard-top {
            color: #f5fbff;
        }

        .dashboard-top > div:first-child strong {
            color: #ffffff;
        }

        .chip {
            background: rgba(255, 255, 255, 0.1);
            color: rgba(241, 249, 255, 0.76);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .card {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: #f5fbff;
            backdrop-filter: blur(14px);
        }

        .graph {
            position: relative;
            padding-top: 10px;
        }

        .graph::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 100% 34px;
            opacity: 0.35;
            pointer-events: none;
        }

        .bar {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.24), rgba(0, 199, 137, 0.92));
            box-shadow: 0 12px 22px rgba(0, 199, 137, 0.16);
        }

        .bar::after {
            background: rgba(255, 255, 255, 0.32);
        }

        .signal-row,
        .signal-row span:last-child {
            color: rgba(245, 251, 255, 0.9);
        }

        .signal-row span:first-child {
            color: rgba(245, 251, 255, 0.62);
        }

        .badge {
            background: rgba(255, 255, 255, 0.1);
            color: #e7f8ff;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .code-window {
            margin: 20px 0 16px;
            border-radius: 22px;
            overflow: hidden;
            background: rgba(3, 11, 22, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.04);
        }

        .code-window-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 14px 18px;
            background: rgba(255, 255, 255, 0.04);
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .code-window-label {
            color: rgba(231, 248, 255, 0.72);
            font-family: Consolas, "Courier New", monospace;
            font-size: 0.82rem;
        }

        .code-dots {
            display: flex;
            gap: 8px;
        }

        .code-dots span {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .code-dots span:nth-child(1) {
            background: #ff6a5a;
        }

        .code-dots span:nth-child(2) {
            background: #ffbe3b;
        }

        .code-dots span:nth-child(3) {
            background: #22d27f;
        }

        .code-window-body {
            padding: 18px;
            font-family: Consolas, "Courier New", monospace;
            font-size: 0.9rem;
            line-height: 1.85;
        }

        .code-line {
            opacity: 0;
            transform: translateX(-16px);
            animation: codeLineIn 0.55s ease forwards;
            animation-delay: var(--line-delay, 0s);
        }

        .code-comment {
            color: #77d8b4;
        }

        .code-key {
            color: #9ad4ff;
        }

        .code-accent {
            color: #ffd18c;
        }

        .floating-panel {
            position: absolute;
            padding: 12px 14px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(14px);
            color: #f5fbff;
            font-size: 0.82rem;
            box-shadow: 0 18px 34px rgba(2, 11, 20, 0.2);
            animation: floatPanel 5.5s ease-in-out infinite;
        }

        .floating-panel strong {
            display: block;
            margin-top: 4px;
            font-size: 0.98rem;
            color: #ffffff;
        }

        .floating-panel.one {
            top: 18px;
            right: 16px;
            animation-delay: 0.6s;
        }

        .floating-panel.two {
            bottom: 22px;
            left: 18px;
            animation-delay: 1.4s;
        }

        section {
            padding: 34px 0;
        }

        .section-title {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 24px;
        }

        .section-title h2 {
            margin: 0;
            font-size: clamp(2rem, 4vw, 3.2rem);
            line-height: 1;
            letter-spacing: -0.05em;
        }

        .section-title p {
            margin: 0;
            max-width: 52ch;
            color: var(--muted);
            line-height: 1.65;
        }

        .section-title-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .section-title.section-title--centered {
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .section-title.section-title--centered p {
            max-width: 42ch;
        }

        .section-title.section-title--centered .section-title-actions {
            justify-content: center;
        }

        .logo-strip {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
        }

        .logo {
            padding: 20px;
            border-radius: 18px;
            text-align: center;
            background: rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(13, 26, 43, 0.08);
            color: var(--muted);
            font-family: "Orbitron", sans-serif;
            letter-spacing: 0.12em;
            font-size: 0.88rem;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: 1.08fr 0.92fr 0.92fr;
            gap: 18px;
        }

        .feature-card {
            padding: 24px;
            border-radius: var(--radius-lg);
            border: 1px solid rgba(13, 26, 43, 0.08);
            background: var(--surface);
            box-shadow: 0 18px 34px rgba(18, 38, 59, 0.05);
            backdrop-filter: blur(18px);
            min-height: 230px;
        }

        .feature-card.highlight {
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.88), rgba(223, 247, 255, 0.92));
        }

        .feature-card.tall {
            min-height: 478px;
        }

        .feature-tag {
            display: inline-flex;
            padding: 7px 12px;
            border-radius: 999px;
            background: rgba(13, 26, 43, 0.06);
            color: var(--muted);
            font-size: 0.82rem;
            margin-bottom: 18px;
        }

        .feature-card h3 {
            margin: 0 0 12px;
            font-size: 1.4rem;
            letter-spacing: -0.03em;
        }

        .feature-card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .terminal {
            margin-top: 24px;
            padding: 18px;
            border-radius: 22px;
            background: #09121d;
            color: #d9f7ff;
            overflow: hidden;
        }

        .terminal-head {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
        }

        .terminal-head span {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.22);
        }

        .terminal pre {
            margin: 0;
            font-size: 0.92rem;
            line-height: 1.8;
            font-family: Consolas, "Courier New", monospace;
            white-space: pre-wrap;
        }

        .feature-carousel {
            --feature-carousel-card-width: clamp(180px, 21vw, 286px);
            --feature-carousel-card-height: clamp(320px, 43vw, 420px);
            --feature-carousel-gap: clamp(14px, 2vw, 22px);
            position: relative;
            display: grid;
            gap: 22px;
            padding: clamp(28px, 4vw, 44px);
            border-radius: 42px;
            border: 1px solid rgba(13, 26, 43, 0.08);
            background:
                radial-gradient(circle at 14% 18%, rgba(7, 184, 255, 0.2), transparent 24%),
                radial-gradient(circle at 84% 16%, rgba(0, 199, 137, 0.16), transparent 22%),
                radial-gradient(circle at 50% 100%, rgba(255, 138, 31, 0.12), transparent 30%),
                linear-gradient(160deg, rgba(255, 255, 255, 0.84), rgba(235, 245, 252, 0.92));
            box-shadow: 0 28px 56px rgba(18, 38, 59, 0.1);
            backdrop-filter: blur(18px);
            overflow: hidden;
            isolation: isolate;
        }

        .feature-carousel::before,
        .feature-carousel::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
        }

        .feature-carousel::before {
            inset: auto auto -28% -8%;
            width: 320px;
            height: 320px;
            background: radial-gradient(circle, rgba(7, 184, 255, 0.16), rgba(255, 255, 255, 0));
        }

        .feature-carousel::after {
            inset: -22% -8% auto auto;
            width: 360px;
            height: 360px;
            background: radial-gradient(circle, rgba(0, 199, 137, 0.14), rgba(255, 255, 255, 0));
        }

        .feature-carousel-window {
            position: relative;
            overflow: hidden;
            padding: 12px 0 18px;
            border-radius: 32px;
            outline: none;
        }

        .feature-carousel-window:focus-visible {
            box-shadow: 0 0 0 3px rgba(7, 184, 255, 0.2);
        }

        .feature-carousel-window::after {
            content: "";
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            padding: 32px;
            color: var(--primary-deep);
            font-family: "Orbitron", sans-serif;
            font-size: 0.88rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            text-align: center;
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.42), rgba(236, 246, 255, 0.16));
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.28s ease;
        }

        .feature-carousel-track {
            display: flex;
            align-items: flex-end;
            gap: var(--feature-carousel-gap);
            will-change: transform;
            transition: opacity 0.28s ease;
        }

        .feature-carousel-controls {
            transition: opacity 0.28s ease;
        }

        .feature-carousel[data-content-state="loading"] .feature-carousel-track,
        .feature-carousel[data-content-state="loading"] .feature-carousel-controls {
            opacity: 0;
            pointer-events: none;
        }

        .feature-carousel[data-content-state="loading"] .feature-carousel-window::after {
            content: "Loading Service Showcase";
            opacity: 1;
        }

        .feature-carousel-slide {
            flex: 0 0 var(--feature-carousel-card-width);
            min-width: var(--feature-carousel-card-width);
            position: relative;
            padding: 0;
            border: 0;
            border-radius: 28px;
            background: transparent;
            box-shadow: none;
            overflow: visible;
            opacity: 0.42;
            filter: saturate(0.72);
            transform: translateY(26px) scale(0.84);
            transform-origin: center bottom;
            transition: transform 0.62s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.35s ease, filter 0.35s ease;
        }

        .feature-carousel-slide.is-near {
            opacity: 0.78;
            filter: saturate(0.94);
            transform: translateY(14px) scale(0.92);
        }

        .feature-carousel-slide.is-active {
            opacity: 1;
            filter: saturate(1);
            transform: translateY(0) scale(1.02);
            z-index: 2;
        }

        .feature-carousel-slide.is-flipping .feature-carousel-media {
            animation: featureCarouselFlipIn 0.76s cubic-bezier(0.22, 1, 0.36, 1);
            transform-origin: center center;
            backface-visibility: hidden;
        }

        .feature-carousel-slide[data-feature-carousel-clone="true"] .feature-carousel-admin-actions,
        .feature-carousel-slide[data-feature-carousel-clone="true"] .feature-carousel-admin-file {
            display: none !important;
        }

        .feature-carousel-media {
            position: relative;
            min-height: var(--feature-carousel-card-height);
            height: var(--feature-carousel-card-height);
            border-radius: 28px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.22);
            background:
                linear-gradient(180deg, rgba(10, 18, 38, 0.06), rgba(10, 18, 38, 0.72)),
                linear-gradient(145deg, rgba(255, 255, 255, 0.78), rgba(215, 232, 255, 0.4));
            box-shadow: 0 18px 36px rgba(15, 19, 55, 0.24);
        }

        .feature-carousel-media::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(9, 16, 31, 0.1) 0%, rgba(9, 16, 31, 0.12) 30%, rgba(9, 16, 31, 0.9) 100%);
            pointer-events: none;
        }

        .feature-carousel-media.has-image {
            background: #09121d;
        }

        .feature-carousel-image {
            position: absolute;
            inset: 0;
            z-index: 0;
            display: block;
            width: 100%;
            height: 100%;
            padding: 0;
            object-fit: cover;
            object-position: center;
            background: transparent;
        }

        .feature-carousel-image[hidden] {
            display: none !important;
        }

        .feature-carousel-placeholder {
            position: absolute;
            inset: 0;
            z-index: 2;
            display: grid;
            align-content: end;
            justify-items: start;
            gap: 10px;
            padding: 24px;
            border: 0;
            border-radius: inherit;
            background:
                linear-gradient(180deg, rgba(18, 29, 58, 0.12), rgba(18, 29, 58, 0.88)),
                radial-gradient(circle at 18% 18%, rgba(255, 255, 255, 0.22), transparent 30%);
            text-align: left;
        }

        .feature-carousel-placeholder strong {
            display: block;
            color: #ffffff;
            font-size: clamp(1.08rem, 1.8vw, 1.46rem);
            font-weight: 700;
            letter-spacing: -0.03em;
            text-shadow: 0 12px 24px rgba(9, 16, 31, 0.34);
        }

        .feature-carousel-placeholder span {
            display: block;
            max-width: 24ch;
            color: rgba(236, 243, 255, 0.84);
            line-height: 1.55;
        }

        .feature-carousel-placeholder[hidden] {
            display: none !important;
        }

        .feature-carousel-admin-actions {
            position: absolute;
            top: 16px;
            right: 16px;
            z-index: 4;
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 8px;
            max-width: calc(100% - 32px);
        }

        .feature-carousel-admin-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding: 0 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 999px;
            background: rgba(7, 15, 28, 0.34);
            color: #ffffff;
            font: inherit;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 12px 24px rgba(9, 16, 31, 0.2);
            backdrop-filter: blur(12px);
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .feature-carousel-admin-action:hover,
        .feature-carousel-admin-action:focus-visible {
            transform: translateY(-1px);
            border-color: rgba(255, 255, 255, 0.34);
            background: rgba(7, 15, 28, 0.46);
            box-shadow: 0 16px 30px rgba(9, 16, 31, 0.26);
        }

        .feature-carousel-admin-action[hidden] {
            display: none !important;
        }

        .feature-carousel-admin-file {
            display: none !important;
        }

        .feature-carousel-copy {
            position: absolute;
            left: 18px;
            right: 18px;
            bottom: 18px;
            z-index: 3;
            display: grid;
            align-content: end;
            gap: 10px;
            max-width: none;
            padding: 0;
            border-radius: 0;
            background: none;
            box-shadow: none;
            backdrop-filter: none;
            color: #ffffff;
        }

        .feature-carousel-copy .feature-tag {
            width: fit-content;
            margin-bottom: 0;
            padding: 4px 8px;
            border-radius: 7px;
            background: rgba(255, 255, 255, 0.18);
            color: #ffffff;
            font-size: 0.56rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .feature-carousel-slide[data-feature-image-key="pos"] .feature-tag {
            background: rgba(23, 186, 109, 0.92);
        }

        .feature-carousel-slide[data-feature-image-key="pms"] .feature-tag {
            background: rgba(113, 123, 149, 0.9);
        }

        .feature-carousel-slide[data-feature-image-key="qtrack"] .feature-tag {
            background: rgba(52, 140, 215, 0.92);
        }

        .feature-carousel-slide[data-feature-image-key="hardware"] .feature-tag {
            background: rgba(255, 152, 76, 0.92);
        }

        .feature-carousel-slide[data-feature-image-key="web-development"] .feature-tag {
            background: rgba(17, 182, 199, 0.92);
        }

        .feature-carousel-copy h3 {
            margin: 0;
            color: #ffffff;
            max-width: 14ch;
            font-size: clamp(1.18rem, 1.8vw, 1.9rem);
            line-height: 1.05;
            letter-spacing: -0.04em;
            text-shadow: 0 12px 24px rgba(9, 16, 31, 0.34);
        }

        .feature-carousel-copy p {
            margin: 0;
            color: rgba(236, 243, 255, 0.88);
            max-width: 24ch;
            font-size: 0.86rem;
            line-height: 1.55;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            overflow: hidden;
            transition: opacity 0.25s ease, max-height 0.25s ease;
        }

        .feature-carousel-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            transition: opacity 0.25s ease, max-height 0.25s ease;
        }

        .feature-carousel-chip {
            display: inline-flex;
            align-items: center;
            min-height: 24px;
            padding: 0 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .feature-carousel-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: auto;
            padding-top: 0;
            border-top: 0;
            transition: opacity 0.25s ease, max-height 0.25s ease;
        }

        .feature-carousel-footer .feature-carousel-status {
            color: rgba(236, 243, 255, 0.72);
            font-family: "Orbitron", sans-serif;
            font-size: 0.68rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .feature-carousel-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: auto;
            padding: 0;
            border-radius: 0;
            background: none;
            color: rgba(255, 255, 255, 0.92);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            box-shadow: none;
            transition: opacity 0.2s ease, color 0.2s ease;
        }

        .feature-carousel-link:hover,
        .feature-carousel-link:focus-visible {
            transform: none;
            box-shadow: none;
            color: #ffffff;
        }

        .feature-carousel-slide:not(.is-active) .feature-carousel-copy p,
        .feature-carousel-slide:not(.is-active) .feature-carousel-meta,
        .feature-carousel-slide:not(.is-active) .feature-carousel-footer {
            opacity: 0;
            max-height: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .feature-carousel-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            position: relative;
            min-height: 40px;
        }

        .feature-carousel-control-end {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
        }

        .feature-carousel-control-end .feature-carousel-status {
            color: var(--muted);
            font-family: "Orbitron", sans-serif;
            font-size: 0.8rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .feature-carousel-add {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 14px;
            border: 1px solid rgba(13, 26, 43, 0.12);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.78);
            color: var(--text);
            font: inherit;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            cursor: pointer;
            box-shadow: 0 14px 24px rgba(13, 26, 43, 0.08);
            backdrop-filter: blur(12px);
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .feature-carousel-add:hover,
        .feature-carousel-add:focus-visible {
            transform: translateY(-1px);
            border-color: rgba(7, 184, 255, 0.24);
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 18px 28px rgba(13, 26, 43, 0.12);
        }

        .feature-carousel-add[hidden] {
            display: none !important;
        }

        .feature-carousel-dots {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .feature-carousel-dot {
            width: 8px;
            height: 8px;
            padding: 0;
            border: 0;
            border-radius: 999px;
            background: rgba(13, 26, 43, 0.18);
            cursor: pointer;
            transition: width 0.2s ease, background 0.2s ease, transform 0.2s ease, opacity 0.2s ease;
        }

        .feature-carousel-dot.is-active {
            width: 28px;
            background: linear-gradient(135deg, var(--primary-deep), var(--primary));
        }

        .feature-carousel-dot:hover,
        .feature-carousel-dot:focus-visible {
            transform: scale(1.08);
            opacity: 1;
        }

        .feature-detail-dialog {
            width: min(720px, calc(100% - 24px));
            max-width: 720px;
            padding: 0;
            border: 0;
            background: transparent;
        }

        .feature-detail-dialog::backdrop {
            background: rgba(8, 16, 29, 0.62);
            backdrop-filter: blur(8px);
        }

        .feature-detail-sheet {
            display: grid;
            gap: 20px;
            padding: 24px;
            border-radius: 30px;
            border: 1px solid rgba(13, 26, 43, 0.1);
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.98), rgba(235, 247, 255, 0.96));
            box-shadow: 0 28px 60px rgba(8, 16, 29, 0.2);
        }

        .feature-detail-header {
            display: flex;
            align-items: start;
            justify-content: space-between;
            gap: 16px;
        }

        .feature-detail-header h3 {
            margin: 0;
            font-size: clamp(1.35rem, 2vw, 1.7rem);
            letter-spacing: -0.04em;
        }

        .feature-detail-header p {
            margin: 8px 0 0;
            color: var(--muted);
            line-height: 1.6;
        }

        .feature-detail-close {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border: 1px solid rgba(13, 26, 43, 0.1);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.84);
            color: var(--text);
            font: inherit;
            font-size: 1.1rem;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .feature-detail-close:hover,
        .feature-detail-close:focus-visible {
            transform: translateY(-1px);
            border-color: rgba(7, 184, 255, 0.24);
            box-shadow: 0 12px 24px rgba(13, 26, 43, 0.08);
        }

        .feature-detail-form {
            display: grid;
            gap: 18px;
        }

        .feature-detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .feature-detail-field {
            display: grid;
            gap: 8px;
        }

        .feature-detail-field--full {
            grid-column: 1 / -1;
        }

        .feature-detail-field label {
            font-size: 0.84rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--text);
        }

        .feature-detail-field input,
        .feature-detail-field textarea {
            width: 100%;
            min-height: 52px;
            padding: 14px 16px;
            border: 1px solid rgba(13, 26, 43, 0.1);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.86);
            color: var(--text);
            font: inherit;
            box-sizing: border-box;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .feature-detail-field textarea {
            min-height: 132px;
            resize: vertical;
        }

        .feature-detail-field input:focus,
        .feature-detail-field textarea:focus {
            outline: none;
            border-color: rgba(7, 184, 255, 0.28);
            box-shadow: 0 0 0 4px rgba(7, 184, 255, 0.12);
            background: #ffffff;
        }

        .feature-detail-toggle {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 52px;
            padding: 14px 16px;
            border: 1px solid rgba(13, 26, 43, 0.1);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.86);
            color: var(--text);
            line-height: 1.5;
        }

        .feature-detail-toggle input {
            width: 18px;
            height: 18px;
            margin: 0;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .feature-detail-hint {
            color: var(--muted);
            font-size: 0.86rem;
            line-height: 1.55;
        }

        .feature-detail-inline-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-top: 12px;
        }

        .feature-detail-file-input {
            display: none;
        }

        .feature-detail-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .feature-detail-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 46px;
            padding: 0 18px;
            border-radius: 999px;
            border: 1px solid rgba(13, 26, 43, 0.12);
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .feature-detail-button:hover,
        .feature-detail-button:focus-visible {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(13, 26, 43, 0.08);
        }

        .feature-detail-button--ghost {
            background: rgba(255, 255, 255, 0.82);
            color: var(--text);
        }

        .feature-detail-button--primary {
            border-color: transparent;
            background: linear-gradient(135deg, var(--primary-deep), var(--primary));
            color: #ffffff;
            box-shadow: 0 16px 30px rgba(7, 119, 201, 0.18);
        }

        .feature-detail-button--small {
            min-height: 40px;
            padding: 0 16px;
            font-size: 0.86rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            padding: 24px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid rgba(13, 26, 43, 0.08);
        }

        .stat-card strong {
            display: block;
            font-size: clamp(2rem, 3vw, 2.8rem);
            letter-spacing: -0.06em;
            margin-bottom: 10px;
        }

        .stat-card span {
            color: var(--muted);
            line-height: 1.6;
        }

        .partner-grid {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            justify-content: center;
            gap: 16px;
            margin-top: 24px;
        }

        .partner-grid[data-content-state="loading"],
        .client-grid[data-content-state="loading"] {
            position: relative;
            min-height: 220px;
        }

        .partner-grid[data-content-state="loading"]::before,
        .client-grid[data-content-state="loading"]::before {
            content: attr(data-loading-label);
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            padding: 28px;
            border-radius: 26px;
            border: 1px dashed rgba(13, 26, 43, 0.14);
            background: rgba(255, 255, 255, 0.68);
            color: var(--primary-deep);
            font-family: "Orbitron", sans-serif;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            text-align: center;
        }

        .partner-card {
            display: grid;
            flex: 1 1 220px;
            align-content: start;
            gap: 16px;
            max-width: 264px;
            min-height: 270px;
            padding: 22px;
            border-radius: 24px;
            border: 1px solid rgba(13, 26, 43, 0.08);
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.88), rgba(236, 246, 255, 0.92));
            box-shadow: 0 18px 34px rgba(18, 38, 59, 0.05);
        }

        .partner-card--featured {
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.92), rgba(224, 246, 255, 0.94));
        }

        .partner-logo-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 120px;
            padding: 18px;
            border-radius: 22px;
            background:
                radial-gradient(circle at top, rgba(7, 184, 255, 0.1), transparent 55%),
                linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(241, 247, 252, 0.94));
            border: 1px solid rgba(13, 26, 43, 0.06);
        }

        .partner-logo-wrap img {
            display: block;
            max-width: 100%;
            max-height: 84px;
            object-fit: contain;
        }

        .partner-logo-placeholder {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 92px;
            min-height: 92px;
            padding: 16px;
            border-radius: 24px;
            background: linear-gradient(135deg, rgba(7, 184, 255, 0.14), rgba(0, 199, 137, 0.14));
            color: var(--primary-deep);
            font-family: "Orbitron", sans-serif;
            font-size: 1.2rem;
            letter-spacing: 0.12em;
        }

        .partner-kicker {
            display: inline-flex;
            width: fit-content;
            padding: 7px 12px;
            border-radius: 999px;
            background: rgba(13, 26, 43, 0.06);
            color: var(--muted);
            font-size: 0.8rem;
            letter-spacing: 0.04em;
        }

        .partner-card h3,
        .partner-note h3 {
            margin: 0;
            font-size: 1.36rem;
            line-height: 1.18;
            letter-spacing: -0.03em;
        }

        .partner-card p,
        .partner-note p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .partner-card-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: auto;
            padding-top: 4px;
        }

        .partner-admin-button,
        .partner-card-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 14px;
            border-radius: 999px;
            border: 1px solid rgba(13, 26, 43, 0.12);
            background: rgba(255, 255, 255, 0.84);
            color: var(--text);
            font: inherit;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            cursor: pointer;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .partner-admin-button:hover,
        .partner-admin-button:focus-visible,
        .partner-card-action:hover,
        .partner-card-action:focus-visible {
            transform: translateY(-1px);
            border-color: rgba(7, 184, 255, 0.24);
            box-shadow: 0 12px 22px rgba(13, 26, 43, 0.08);
        }

        .partner-card-action--danger {
            color: #b42318;
            border-color: rgba(180, 35, 24, 0.18);
            background: rgba(255, 246, 245, 0.92);
        }

        .partner-admin-button[hidden],
        .partner-card-action[hidden] {
            display: none !important;
        }

        .partner-empty-state {
            flex: 1 1 100%;
            display: grid;
            gap: 10px;
            min-height: 220px;
            padding: 28px;
            border-radius: 26px;
            border: 1px dashed rgba(13, 26, 43, 0.14);
            background: rgba(255, 255, 255, 0.68);
            place-items: center;
            text-align: center;
        }

        .partner-empty-state h3 {
            margin: 0;
            font-size: clamp(1.35rem, 2vw, 1.8rem);
            letter-spacing: -0.04em;
        }

        .partner-empty-state p {
            margin: 0;
            max-width: 44ch;
            color: var(--muted);
            line-height: 1.7;
        }

        .partner-note-grid {
            display: grid;
            grid-template-columns: 1.08fr 0.92fr 0.92fr;
            gap: 18px;
            margin-top: 18px;
        }

        .partner-note {
            min-height: 230px;
            padding: 24px;
            border-radius: 26px;
            border: 1px solid rgba(13, 26, 43, 0.08);
            background: rgba(255, 255, 255, 0.76);
            box-shadow: 0 18px 34px rgba(18, 38, 59, 0.05);
            backdrop-filter: blur(18px);
        }

        .partner-note--highlight {
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.9), rgba(223, 247, 255, 0.94));
        }

        .client-grid {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            justify-content: center;
            gap: 18px;
            margin-top: 24px;
        }

        .client-card {
            display: grid;
            flex: 0 1 220px;
            align-content: start;
            justify-items: center;
            gap: 14px;
            width: min(100%, 220px);
            min-height: 236px;
            padding: 22px;
            border-radius: 24px;
            border: 1px solid rgba(13, 26, 43, 0.08);
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.88), rgba(238, 247, 255, 0.94));
            box-shadow: 0 18px 34px rgba(18, 38, 59, 0.05);
        }

        .client-card--featured {
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.92), rgba(224, 246, 255, 0.94));
        }

        .client-logo-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 120px;
            width: 100%;
            padding: 18px;
            border-radius: 22px;
            background:
                radial-gradient(circle at top, rgba(7, 184, 255, 0.1), transparent 55%),
                linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(241, 247, 252, 0.94));
            border: 1px solid rgba(13, 26, 43, 0.06);
        }

        .client-logo-wrap img {
            display: block;
            max-width: 100%;
            max-height: 84px;
            object-fit: contain;
        }

        .client-logo-placeholder {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 92px;
            min-height: 92px;
            padding: 16px;
            border-radius: 24px;
            background: linear-gradient(135deg, rgba(7, 184, 255, 0.14), rgba(0, 199, 137, 0.14));
            color: var(--primary-deep);
            font-family: "Orbitron", sans-serif;
            font-size: 1.2rem;
            letter-spacing: 0.12em;
        }

        .client-card-copy {
            display: grid;
            width: 100%;
            gap: 10px;
            justify-items: center;
            text-align: center;
        }

        .client-kicker {
            display: inline-flex;
            width: fit-content;
            padding: 7px 12px;
            border-radius: 999px;
            background: rgba(13, 26, 43, 0.06);
            color: var(--muted);
            font-size: 0.8rem;
            letter-spacing: 0.04em;
        }

        .client-card h3 {
            margin: 0;
            font-size: 1.24rem;
            line-height: 1.18;
            letter-spacing: -0.03em;
        }

        .client-card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.65;
        }

        .client-card-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            width: 100%;
            margin-top: auto;
            padding-top: 4px;
        }

        .client-admin-button,
        .client-card-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 14px;
            border-radius: 999px;
            border: 1px solid rgba(13, 26, 43, 0.12);
            background: rgba(255, 255, 255, 0.84);
            color: var(--text);
            font: inherit;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            cursor: pointer;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .client-admin-button:hover,
        .client-admin-button:focus-visible,
        .client-card-action:hover,
        .client-card-action:focus-visible {
            transform: translateY(-1px);
            border-color: rgba(7, 184, 255, 0.24);
            box-shadow: 0 12px 22px rgba(13, 26, 43, 0.08);
        }

        .client-card-action--danger {
            color: #b42318;
            border-color: rgba(180, 35, 24, 0.18);
            background: rgba(255, 246, 245, 0.92);
        }

        .client-admin-button[hidden],
        .client-card-action[hidden] {
            display: none !important;
        }

        .client-empty-state {
            flex: 1 1 100%;
            display: grid;
            gap: 10px;
            min-height: 220px;
            padding: 28px;
            border-radius: 26px;
            border: 1px dashed rgba(13, 26, 43, 0.14);
            background: rgba(255, 255, 255, 0.68);
            place-items: center;
            text-align: center;
        }

        .client-empty-state h3 {
            margin: 0;
            font-size: clamp(1.35rem, 2vw, 1.8rem);
            letter-spacing: -0.04em;
        }

        .client-empty-state p {
            margin: 0;
            max-width: 44ch;
            color: var(--muted);
            line-height: 1.7;
        }

        .timeline {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .step {
            padding: 26px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.75);
            border: 1px solid rgba(13, 26, 43, 0.08);
        }

        .step-index {
            display: inline-flex;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            margin-bottom: 18px;
            background: linear-gradient(135deg, rgba(7, 184, 255, 0.16), rgba(0, 199, 137, 0.16));
            color: var(--primary-deep);
            font-family: "Orbitron", sans-serif;
        }

        .step h3 {
            margin: 0 0 10px;
            font-size: 1.28rem;
        }

        .step p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .cta {
            padding: 30px;
            border-radius: 34px;
            background: linear-gradient(135deg, rgba(9, 119, 201, 0.96), rgba(0, 199, 137, 0.92));
            color: #f8fdff;
            box-shadow: 0 28px 64px rgba(7, 119, 201, 0.26);
            overflow: hidden;
            position: relative;
        }

        .cta::before,
        .cta::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }

        .cta::before {
            width: 280px;
            height: 280px;
            top: -130px;
            right: -80px;
        }

        .cta::after {
            width: 180px;
            height: 180px;
            bottom: -90px;
            left: 35%;
        }

        .cta-content {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .cta h2 {
            margin: 0 0 12px;
            font-size: clamp(2rem, 4vw, 3.3rem);
            line-height: 1;
            letter-spacing: -0.06em;
        }

        .cta p {
            margin: 0;
            max-width: 52ch;
            color: rgba(248, 253, 255, 0.85);
            line-height: 1.7;
        }

        .cta .button.primary {
            background: #fff;
            color: var(--primary-deep);
            box-shadow: none;
        }

        .footer {
            position: relative;
            padding: 60px 0 30px;
            color: rgba(228, 240, 250, 0.72);
            background:
                radial-gradient(circle at top right, rgba(7, 184, 255, 0.18), transparent 24%),
                radial-gradient(circle at bottom left, rgba(0, 199, 137, 0.12), transparent 28%),
                linear-gradient(180deg, #07131f 0%, #0a1826 100%);
            overflow: hidden;
        }

        .footer::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
            background-size: 72px 72px;
            opacity: 0.2;
            pointer-events: none;
        }

        .footer-wrap {
            position: relative;
            z-index: 1;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr 0.8fr 0.9fr;
            gap: 28px;
            padding-bottom: 28px;
        }

        .footer-brand {
            max-width: 34ch;
        }

        .footer-logo {
            width: auto;
            height: 54px;
            margin-bottom: 14px;
            object-fit: contain;
        }

        .footer-brand p {
            margin: 0 0 18px;
            line-height: 1.8;
        }

        .footer-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .footer-badges span {
            display: inline-flex;
            align-items: center;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: rgba(245, 251, 255, 0.92);
            font-size: 0.82rem;
        }

        .footer-column h3 {
            margin: 0 0 14px;
            color: #ffffff;
            font-size: 1rem;
            letter-spacing: 0.01em;
        }

        .footer-list {
            display: grid;
            gap: 12px;
        }

        .footer-list a,
        .footer-list span {
            color: rgba(228, 240, 250, 0.72);
            line-height: 1.6;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .footer-list a:hover {
            color: #ffffff;
            transform: translateX(2px);
        }

        .footer-item-static {
            display: inline-flex;
            cursor: default;
        }

        .footer-item-static:hover {
            color: #ffffff;
            transform: translateX(2px);
        }

        .footer-bottom {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .footer-meta {
            color: rgba(228, 240, 250, 0.58);
            width: 100%;
        }

        .footer-links {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: rgba(228, 240, 250, 0.7);
            transition: color 0.2s ease;
        }

        .footer-links a:hover {
            color: #ffffff;
        }

        .button:focus-visible,
        .nav-links a:focus-visible,
        .nav-auth-link:focus-visible,
        .footer-list a:focus-visible,
        .footer-links a:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 3px;
        }

        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .reveal-left {
            transform: translateX(-34px);
        }

        .reveal-right {
            transform: translateX(34px);
        }

        .reveal-scale {
            transform: scale(0.94);
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal.visible.reveal-left,
        .reveal.visible.reveal-right,
        .reveal.visible.reveal-scale {
            transform: none;
        }

        @keyframes heroFadeUp {
            from {
                opacity: 0;
                transform: translateY(26px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes caretBlink {
            0%,
            50% {
                opacity: 1;
            }
            51%,
            100% {
                opacity: 0;
            }
        }

        @keyframes shimmerSweep {
            from {
                transform: translateX(-60%) rotate(18deg);
            }
            to {
                transform: translateX(240%) rotate(18deg);
            }
        }

        @keyframes floatParticle {
            0%,
            100% {
                transform: translate3d(0, 0, 0);
            }
            50% {
                transform: translate3d(0, -14px, 0);
            }
        }

        @keyframes floatPanel {
            0%,
            100% {
                transform: translate3d(0, 0, 0);
            }
            50% {
                transform: translate3d(0, -10px, 0);
            }
        }

        @keyframes featureCarouselFlipIn {
            0% {
                transform: rotateY(-88deg) scale(0.94);
                opacity: 0.72;
            }
            58% {
                transform: rotateY(14deg) scale(1.02);
                opacity: 1;
            }
            100% {
                transform: rotateY(0deg) scale(1);
                opacity: 1;
            }
        }

        @keyframes codeLineIn {
            from {
                opacity: 0;
                transform: translateX(-16px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes rise {
            from {
                transform: scaleY(0.3);
                transform-origin: bottom;
                opacity: 0.3;
            }
            to {
                transform: scaleY(1);
                opacity: 1;
            }
        }

        @media (max-width: 1440px) {
            .hero-grid {
                gap: 28px;
            }

            .hero-copy h1 {
                max-width: 100%;
                font-size: clamp(2.8rem, 6vw, 4.8rem);
            }

            .hero-line-typed {
                width: 100%;
                min-height: 0;
            }

            .typed-cluster {
                display: block;
                white-space: normal;
            }

            .typed-sizer {
                display: none;
            }

            .typed-live {
                position: static;
                display: inline;
            }

            .typed-word {
                display: inline;
                white-space: normal;
                overflow-wrap: break-word;
            }
        }

        @media (max-width: 1024px) {
            .hero-grid,
            .feature-grid,
            .partner-note-grid,
            .timeline,
            .stats-grid,
            .dashboard-grid,
            .cta-content {
                grid-template-columns: 1fr;
            }

            .hero-grid,
            .cta-content {
                display: grid;
            }

            .feature-card.tall {
                min-height: auto;
            }

            .feature-carousel {
                --feature-carousel-card-width: clamp(180px, 24vw, 250px);
                --feature-carousel-card-height: clamp(300px, 46vw, 390px);
            }

            .logo-strip {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .hero-copy h1 {
                max-width: 100%;
            }
        }

        @media (max-width: 900px) {
            .hero-copy.reveal,
            .hero-panel.reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }

        @media (max-width: 760px) {
            .nav {
                flex-wrap: wrap;
                gap: 18px;
                min-height: 72px;
            }

            .nav-links {
                display: none;
            }

            .nav-auth {
                margin-left: auto;
            }

            .nav-auth-link {
                min-height: 40px;
                padding: 0 16px;
                font-size: 0.84rem;
            }

            .brand-lockup {
                transform: scale(0.84);
                transform-origin: left center;
            }

            .hero {
                padding-top: 0;
            }

            .hero-surface {
                padding: 24px;
                border-radius: 0;
            }

            .hero-copy h1 {
                max-width: 100%;
                font-size: clamp(2.4rem, 12vw, 3.8rem);
                line-height: 0.98;
            }

            .hero-particle-b,
            .hero-particle-c,
            .floating-panel {
                display: none;
            }

            .dashboard {
                padding: 18px;
                border-radius: 26px;
            }

            .dashboard-top {
                flex-direction: column;
                align-items: flex-start;
            }

            .graph {
                height: 150px;
            }

            .hero-tech-list {
                gap: 8px;
            }

            .hero-tech-list span {
                width: 100%;
                justify-content: flex-start;
            }

            .section-title {
                align-items: start;
                flex-direction: column;
            }

            .feature-carousel {
                --feature-carousel-card-width: min(76vw, 280px);
                --feature-carousel-card-height: clamp(320px, 76vw, 420px);
                --feature-carousel-gap: 12px;
                padding: 22px 18px 24px;
                border-radius: 30px;
            }

            .feature-carousel-window {
                padding: 4px 0 10px;
            }

            .feature-carousel-slide {
                border-radius: 24px;
                transform: translateY(18px) scale(0.88);
            }

            .feature-carousel-slide.is-near {
                transform: translateY(10px) scale(0.93);
            }

            .feature-carousel-slide.is-active {
                transform: translateY(0) scale(1);
            }

            .feature-carousel-media {
                border-radius: 24px;
            }

            .feature-carousel-copy {
                left: 16px;
                right: 16px;
                bottom: 16px;
            }

            .feature-carousel-copy h3 {
                max-width: 12ch;
                font-size: clamp(1.15rem, 5vw, 1.55rem);
            }

            .feature-carousel-copy p {
                font-size: 0.84rem;
                line-height: 1.5;
            }

            .feature-carousel-footer,
            .feature-carousel-controls {
                flex-direction: column;
                align-items: stretch;
            }

            .feature-carousel-control-end {
                width: 100%;
                position: static;
                top: auto;
                right: auto;
                transform: none;
                justify-content: space-between;
            }

            .feature-detail-sheet {
                padding: 20px;
                border-radius: 24px;
            }

            .feature-detail-grid {
                grid-template-columns: 1fr;
            }

            .feature-detail-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .feature-detail-button {
                width: 100%;
            }

            .logo-strip,
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .hero-actions,
            .hero-metrics {
                flex-direction: column;
                align-items: stretch;
            }

            .button {
                width: 100%;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }

            .footer-bottom {
                flex-direction: column;
                align-items: center;
            }
        }

        @media (max-width: 520px) {
            .logo-strip,
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .partner-grid {
                display: grid;
                grid-template-columns: 1fr;
            }

            .partner-card {
                max-width: none;
            }

            .client-grid {
                display: grid;
                grid-template-columns: 1fr;
            }

            .client-card {
                width: 100%;
                max-width: none;
            }

            .footer-grid {
                grid-template-columns: 1fr;
            }

            .hero-particle {
                display: none;
            }

            .dashboard,
            .feature-card,
            .step,
            .cta {
                padding: 20px;
            }

            .feature-carousel {
                --feature-carousel-card-width: calc(100vw - 88px);
                --feature-carousel-card-height: clamp(300px, 92vw, 380px);
                --feature-carousel-gap: 10px;
                padding: 18px 14px 20px;
                border-radius: 26px;
            }

            .feature-carousel-copy {
                left: 14px;
                right: 14px;
                bottom: 14px;
                gap: 8px;
            }

            .feature-carousel-copy p,
            .feature-carousel-meta,
            .feature-carousel-footer .feature-carousel-status {
                display: none;
            }

            .feature-carousel-footer {
                padding-top: 0;
                border-top: none;
            }

            .feature-carousel-link {
                font-size: 0.68rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            .feature-carousel-track,
            .feature-carousel-slide {
                transition: none !important;
            }

            .feature-carousel-slide.is-flipping .feature-carousel-media {
                animation: none !important;
            }

            .bar,
            .button,
            .dashboard::after,
            .hero-copy > *,
            .hero-particle,
            .floating-panel,
            .nav-links a,
            .reveal,
            .typed-caret,
            .code-line {
                animation: none;
                transition: none;
            }

            .reveal {
                opacity: 1;
                transform: none;
            }

            .hero-copy > *,
            .code-line {
                opacity: 1;
                transform: none;
            }
        }
    </style>
    <link rel="stylesheet" href="site-chrome.css">
    <link rel="stylesheet" href="responsive-nav.css">
</head>
<body>
    <?php include __DIR__ . '/partials/site-header.php'; ?>


    <main id="top">
        <section class="hero">
            <div class="shell shell-hero hero-surface">
                <div class="hero-orb hero-orb-a" data-parallax="0.18" aria-hidden="true"></div>
                <div class="hero-orb hero-orb-b" data-parallax="0.11" aria-hidden="true"></div>
                <div class="hero-orb hero-orb-c" data-parallax="0.22" aria-hidden="true"></div>
                <span class="hero-particle hero-particle-a" style="--float-delay:0s; --float-duration:6.2s;" aria-hidden="true">&lt;/&gt;</span>
                <span class="hero-particle hero-particle-b" style="--float-delay:0.8s; --float-duration:7.4s;" aria-hidden="true">API</span>
                <span class="hero-particle hero-particle-c" style="--float-delay:1.3s; --float-duration:6.8s;" aria-hidden="true">SYS</span>
                <span class="hero-particle hero-particle-d" style="--float-delay:0.5s; --float-duration:7.8s;" aria-hidden="true">DATA</span>

                <div class="hero-grid">
                    <div class="hero-copy reveal reveal-left">
                        <div class="eyebrow">Integrated Business Solutions</div>
                        <h1>
                            <span class="hero-line">Explore Innovative</span>
                            <span class="hero-line hero-line-typed">
                                <span class="typed-cluster">
                                    <span class="typed-sizer" aria-hidden="true">PROPERTY MANAGEMENT SYSTEMS</span>
                                    <span class="typed-live">
                                        <span class="typed-word" data-words="POINT-OF-SALE SYSTEMS|PMS SYSTEM|QUEUING SYSSTEMS|WEB DEVELOPMENT">businesses</span>
                                        <span class="typed-caret" aria-hidden="true"></span>
                                    </span>
                                </span>
                            </span>
                            <span class="hero-line"></span>
                        </h1>
                        <p>
                            LAP IT helps teams launch stronger operations through POS, PMS, queuing systems, hardware
                            planning, and modern web experiences that feel clear, usable, and rollout-ready.
                        </p>
                        <div class="hero-tech-list">
                            <span>Software systems</span>
                            <span>Hardware support</span>
                            <span>Web development</span>
                            <span>Launch guidance</span>
                        </div>
                        <div class="hero-actions">
                            <a class="button primary" href="#features">Explore Solutions</a>
                            <a class="button secondary" href="#contact">Start a Conversation</a>
                        </div>
                        <div class="hero-metrics">
                            <div class="metric">
                                <strong>4 Core Lines</strong>
                                <span>Software, hardware, queuing, and web under one LAP IT brand</span>
                            </div>
                            <div class="metric">
                                <strong>One Partner</strong>
                                <span>Connect operations, customer flow, and digital presence together</span>
                            </div>
                            <div class="metric">
                                <strong>Growth-Ready</strong>
                                <span>Built for teams that need systems they can keep expanding</span>
                            </div>
                        </div>
                    </div>

                    <div class="hero-panel reveal reveal-right">
                        <div class="dashboard" data-tilt>
                            <div class="floating-panel one">
                                Solutions Stack
                                <strong>Connected</strong>
                            </div>
                            <div class="floating-panel two">
                                Launch Pipeline
                                <strong>Active build</strong>
                            </div>

                            <div class="dashboard-top">
                                <div>
                                    <strong style="font-size: 1.2rem;">LAP IT Growth Snapshot</strong>
                                    <div style="color: rgba(231, 248, 255, 0.72); margin-top: 6px;">Software, hardware, and digital experiences aligned in one modern offer</div>
                                </div>
                                <div class="chip">Multi-Solution</div>
                            </div>

                            <div class="code-window" aria-label="Deployment preview">
                                <div class="code-window-head">
                                    <div class="code-dots" aria-hidden="true">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </div>
                                    <div class="code-window-label">lapit-suite.ts</div>
                                </div>
                                <div class="code-window-body">
                                    <div class="code-line" style="--line-delay:0.18s;"><span class="code-comment">// LAP IT integrated service launch</span></div>
                                    <div class="code-line" style="--line-delay:0.30s;"><span class="code-key">const</span> platform = <span class="code-accent">"LAP IT"</span>;</div>
                                    <div class="code-line" style="--line-delay:0.42s;"><span class="code-key">const</span> offer = <span class="code-accent">"software + hardware"</span>;</div>
                                    <div class="code-line" style="--line-delay:0.54s;"><span class="code-key">await</span> alignOperations();</div>
                                    <div class="code-line" style="--line-delay:0.66s;"><span class="code-key">await</span> launchExperience();</div>
                                    <div class="code-line" style="--line-delay:0.78s;">deploy(<span class="code-accent">platform</span>, offer);</div>
                                </div>
                            </div>

                            <div class="dashboard-grid">
                                <div class="card">
                                    <strong style="font-size: 1.05rem;">Service Momentum</strong>
                                    <div class="graph" aria-hidden="true">
                                        <div class="bar" style="height: 46%;"></div>
                                        <div class="bar" style="height: 60%;"></div>
                                        <div class="bar" style="height: 74%;"></div>
                                        <div class="bar" style="height: 82%;"></div>
                                        <div class="bar" style="height: 91%;"></div>
                                        <div class="bar" style="height: 100%;"></div>
                                    </div>
                                </div>
                                <div class="mini-stack">
                                    <div class="card">
                                        <strong style="font-size: 1.05rem;">Capability Mix</strong>
                                        <div class="signal">
                                            <div class="signal-row"><span>Software</span><span>95%</span></div>
                                            <div class="signal-row"><span>Hardware</span><span>92%</span></div>
                                            <div class="signal-row"><span>Web UX</span><span>96%</span></div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <strong style="font-size: 1.05rem;">Solution Stack</strong>
                                        <div class="badge-grid">
                                            <div class="badge">POS</div>
                                            <div class="badge">PMS</div>
                                            <div class="badge">QTRACK</div>
                                            <div class="badge">WEB</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="shell reveal" aria-label="LAP IT solution categories">
            <div class="logo-strip">
                <div class="logo">POS SYSTEMS</div>
                <div class="logo">PMS SOFTWARE</div>
                <div class="logo">QTRACK</div>
                <div class="logo">HARDWARE</div>
                <div class="logo">WEB DEVELOPMENT</div>
            </div>
        </section>

        <section id="features">
            <div class="shell">
                <div class="section-title section-title--centered reveal">
                    <h2>LAP I.T. SOLUTIONS INCORPORATED</h2>
                    <p>
                        “Our company opts for on-premise solutions to ensure tighter control over our data security and infrastructure. Powered by the Microsoft Windows operating system, our solutions also support fast transaction processing for busy environments.”
                    </p>
                </div>

                <div class="feature-carousel reveal" data-feature-carousel data-interval="3600" data-content-state="loading" aria-busy="true">
                    <div class="feature-carousel-window" tabindex="0" aria-label="LAP IT service image carousel">
                        <div class="feature-carousel-track" data-feature-carousel-track>
                            <article class="feature-carousel-slide" aria-label="Point-of-Sale service slide" data-feature-image-key="pos">
                                <div class="feature-carousel-media">
                                    <img class="feature-carousel-image" alt="Point-of-Sale carousel image" hidden>
                                    <div class="feature-carousel-placeholder">
                                        <strong>Point-of-Sale Image</strong>
                                        <span>Replace this placeholder with your new POS carousel image.</span>
                                    </div>
                                    <div class="feature-carousel-admin-actions">
                                        <button class="feature-carousel-admin-action" type="button" data-feature-image-action hidden>Add Image</button>
                                        <button class="feature-carousel-admin-action" type="button" data-feature-detail-action hidden>Edit Details</button>
                                    </div>
                                    <input class="feature-carousel-admin-file" type="file" accept="image/*" data-feature-image-file>
                                </div>
                                <div class="feature-carousel-copy">
                                    <span class="feature-tag">Point-of-Sale</span>
                                    <h3>Sales, inventory, cashier control, and counter flow under one system.</h3>
                                    <p>
                                        LAP IT POS is now surfaced as a first-class offer for retail, restaurant, salon,
                                        and other customer-facing businesses that need a cleaner checkout operation.
                                    </p>
                                    <div class="feature-carousel-meta">
                                        <span class="feature-carousel-chip">Retail</span>
                                        <span class="feature-carousel-chip">Restaurant</span>
                                        <span class="feature-carousel-chip">Salon</span>
                                    </div>
                                    <div class="feature-carousel-footer">
                                        <span class="feature-carousel-status">Slide 1</span>
                                        <a class="feature-carousel-link" href="point-of-sale.php">Open POS Page</a>
                                    </div>
                                </div>
                            </article>

                            <article class="feature-carousel-slide" aria-label="PMS service slide" data-feature-image-key="pms">
                                <div class="feature-carousel-media">
                                    <img class="feature-carousel-image" alt="PMS carousel image" hidden>
                                    <div class="feature-carousel-placeholder">
                                        <strong>PMS Image</strong>
                                        <span>Replace this placeholder with your new property management carousel image.</span>
                                    </div>
                                    <div class="feature-carousel-admin-actions">
                                        <button class="feature-carousel-admin-action" type="button" data-feature-image-action hidden>Add Image</button>
                                        <button class="feature-carousel-admin-action" type="button" data-feature-detail-action hidden>Edit Details</button>
                                    </div>
                                    <input class="feature-carousel-admin-file" type="file" accept="image/*" data-feature-image-file>
                                </div>
                                <div class="feature-carousel-copy">
                                    <span class="feature-tag">PMS</span>
                                    <h3>Property workflows for reservations, rooms, billing, and front desk teams.</h3>
                                    <p>
                                        The hospitality offer now has a clear home for hotels, inns, motels, and lodging
                                        operations that need stronger room visibility and front desk control.
                                    </p>
                                    <div class="feature-carousel-meta">
                                        <span class="feature-carousel-chip">Hotels</span>
                                        <span class="feature-carousel-chip">Reservations</span>
                                        <span class="feature-carousel-chip">Front Desk</span>
                                    </div>
                                    <div class="feature-carousel-footer">
                                        <span class="feature-carousel-status">Slide 2</span>
                                        <a class="feature-carousel-link" href="pms-system.php">Open PMS Page</a>
                                    </div>
                                </div>
                            </article>

                            <article class="feature-carousel-slide" aria-label="QTRACK service slide" data-feature-image-key="qtrack">
                                <div class="feature-carousel-media">
                                    <img class="feature-carousel-image" alt="QTRACK carousel image" hidden>
                                    <div class="feature-carousel-placeholder">
                                        <strong>QTRACK Image</strong>
                                        <span>Replace this placeholder with your new queuing system carousel image.</span>
                                    </div>
                                    <div class="feature-carousel-admin-actions">
                                        <button class="feature-carousel-admin-action" type="button" data-feature-image-action hidden>Add Image</button>
                                        <button class="feature-carousel-admin-action" type="button" data-feature-detail-action hidden>Edit Details</button>
                                    </div>
                                    <input class="feature-carousel-admin-file" type="file" accept="image/*" data-feature-image-file>
                                </div>
                                <div class="feature-carousel-copy">
                                    <span class="feature-tag">QTRACK</span>
                                    <h3>Queuing, ticketing, display calling, and priority handling for service counters.</h3>
                                    <p>
                                        This gives the site a practical route for organizations that need calmer waiting
                                        areas and clearer customer-service flow.
                                    </p>
                                    <div class="feature-carousel-meta">
                                        <span class="feature-carousel-chip">Ticketing</span>
                                        <span class="feature-carousel-chip">Display Calling</span>
                                        <span class="feature-carousel-chip">Priority Lane</span>
                                    </div>
                                    <div class="feature-carousel-footer">
                                        <span class="feature-carousel-status">Slide 3</span>
                                        <a class="feature-carousel-link" href="qtrack-queuing-system.php">Open QTRACK Page</a>
                                    </div>
                                </div>
                            </article>

                            <article class="feature-carousel-slide" aria-label="Hardware service slide" data-feature-image-key="hardware">
                                <div class="feature-carousel-media">
                                    <img class="feature-carousel-image" alt="Hardware carousel image" hidden>
                                    <div class="feature-carousel-placeholder">
                                        <strong>Hardware Image</strong>
                                        <span>Replace this placeholder with your new hardware carousel image.</span>
                                    </div>
                                    <div class="feature-carousel-admin-actions">
                                        <button class="feature-carousel-admin-action" type="button" data-feature-image-action hidden>Add Image</button>
                                        <button class="feature-carousel-admin-action" type="button" data-feature-detail-action hidden>Edit Details</button>
                                    </div>
                                    <input class="feature-carousel-admin-file" type="file" accept="image/*" data-feature-image-file>
                                </div>
                                <div class="feature-carousel-copy">
                                    <span class="feature-tag">Hardware</span>
                                    <h3>Business-ready devices grouped around real deployment needs.</h3>
                                    <p>
                                        Hardware is positioned as part of the same conversation so counters, printers,
                                        scanners, laptops, and network support feel connected to the software story.
                                    </p>
                                    <div class="feature-carousel-meta">
                                        <span class="feature-carousel-chip">Counters</span>
                                        <span class="feature-carousel-chip">Devices</span>
                                        <span class="feature-carousel-chip">Networking</span>
                                    </div>
                                    <div class="feature-carousel-footer">
                                        <span class="feature-carousel-status">Slide 4</span>
                                        <a class="feature-carousel-link" href="hardware.php">Open Hardware Page</a>
                                    </div>
                                </div>
                            </article>

                            <article class="feature-carousel-slide" aria-label="Web development service slide" data-feature-image-key="web-development">
                                <div class="feature-carousel-media">
                                    <img class="feature-carousel-image" alt="Web development carousel image" hidden>
                                    <div class="feature-carousel-placeholder">
                                        <strong>Web Development Image</strong>
                                        <span>Replace this placeholder with your new web development carousel image.</span>
                                    </div>
                                    <div class="feature-carousel-admin-actions">
                                        <button class="feature-carousel-admin-action" type="button" data-feature-image-action hidden>Add Image</button>
                                        <button class="feature-carousel-admin-action" type="button" data-feature-detail-action hidden>Edit Details</button>
                                    </div>
                                    <input class="feature-carousel-admin-file" type="file" accept="image/*" data-feature-image-file>
                                </div>
                                <div class="feature-carousel-copy">
                                    <span class="feature-tag">Web Development</span>
                                    <h3>Modern websites and portals that make the brand feel credible fast.</h3>
                                    <p>
                                        The web service line now feels intentional, giving LAP IT a stronger story for
                                        landing pages, custom portals, and growth-ready digital experiences.
                                    </p>
                                    <div class="feature-carousel-meta">
                                        <span class="feature-carousel-chip">Landing Pages</span>
                                        <span class="feature-carousel-chip">Portals</span>
                                        <span class="feature-carousel-chip">Responsive UX</span>
                                    </div>
                                    <div class="feature-carousel-footer">
                                        <span class="feature-carousel-status">Slide 5</span>
                                        <a class="feature-carousel-link" href="web-development.php">Open Web Page</a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>

                    <div class="feature-carousel-controls" aria-label="Service carousel controls">
                        <div class="feature-carousel-dots" data-feature-carousel-dots></div>
                        <div class="feature-carousel-control-end">
                            <div class="feature-carousel-status" data-feature-carousel-status>1 / 5</div>
                            <button class="feature-carousel-add" type="button" data-feature-carousel-add hidden>Add Carousel</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <dialog class="feature-detail-dialog" data-feature-detail-dialog aria-labelledby="feature-detail-title">
            <div class="feature-detail-sheet">
                <div class="feature-detail-header">
                    <div>
                        <h3 id="feature-detail-title" data-feature-detail-title>Edit Carousel Details</h3>
                        <p>Update the slide caption, chips, and button text without editing the page code.</p>
                    </div>
                    <button class="feature-detail-close" type="button" data-feature-detail-close aria-label="Close edit details form">×</button>
                </div>

                <form class="feature-detail-form" data-feature-detail-form>
                    <div class="feature-detail-grid">
                        <div class="feature-detail-field">
                            <label for="feature-detail-tag">Small Label</label>
                            <input id="feature-detail-tag" name="tag" type="text" maxlength="50" data-feature-detail-tag>
                        </div>

                        <div class="feature-detail-field">
                            <label for="feature-detail-link-label">Button Label</label>
                            <input id="feature-detail-link-label" name="linkLabel" type="text" maxlength="60" data-feature-detail-link-label>
                        </div>

                        <div class="feature-detail-field feature-detail-field--full">
                            <label for="feature-detail-title-input">Title</label>
                            <input id="feature-detail-title-input" name="title" type="text" maxlength="140" data-feature-detail-title-input>
                        </div>

                        <div class="feature-detail-field feature-detail-field--full">
                            <label for="feature-detail-description">Description</label>
                            <textarea id="feature-detail-description" name="description" maxlength="260" data-feature-detail-description></textarea>
                            <span class="feature-detail-hint">Keep it short so the text stays clean on top of the image.</span>
                        </div>

                        <div class="feature-detail-field feature-detail-field--full">
                            <label for="feature-detail-chips">Chips</label>
                            <input id="feature-detail-chips" name="chips" type="text" maxlength="160" data-feature-detail-chips>
                            <span class="feature-detail-hint">Separate each chip with a comma. Example: Hotels, Reservations, Front Desk</span>
                        </div>

                        <div class="feature-detail-field feature-detail-field--full">
                            <label for="feature-detail-link-href">Button Link</label>
                            <input id="feature-detail-link-href" name="linkHref" type="text" maxlength="180" data-feature-detail-link-href>
                            <span class="feature-detail-hint">You can use a relative link like `pms-system.php`.</span>
                        </div>
                    </div>

                    <div class="feature-detail-actions">
                        <button class="feature-detail-button feature-detail-button--ghost" type="button" data-feature-detail-cancel>Cancel</button>
                        <button class="feature-detail-button feature-detail-button--primary" type="submit" data-feature-detail-save>Save Details</button>
                    </div>
                </form>
            </div>
        </dialog>

        <dialog class="feature-detail-dialog" data-partner-dialog aria-labelledby="partner-detail-title">
            <div class="feature-detail-sheet">
                <div class="feature-detail-header">
                    <div>
                        <h3 id="partner-detail-title" data-partner-title>Add Partner</h3>
                        <p>Add or update the partner name, short category, logo path, and supporting description.</p>
                    </div>
                    <button class="feature-detail-close" type="button" data-partner-close aria-label="Close partner editor">&times;</button>
                </div>

                <form class="feature-detail-form" data-partner-form>
                    <div class="feature-detail-grid">
                        <div class="feature-detail-field">
                            <label for="partner-name-input">Partner Name</label>
                            <input id="partner-name-input" type="text" maxlength="90" placeholder="Example: Bureau of Internal Revenue" data-partner-name required>
                        </div>

                        <div class="feature-detail-field">
                            <label for="partner-kicker-input">Partner Type</label>
                            <input id="partner-kicker-input" type="text" maxlength="40" placeholder="Example: Public Sector" data-partner-kicker>
                        </div>

                        <div class="feature-detail-field feature-detail-field--full">
                            <label for="partner-description-input">Description</label>
                            <textarea id="partner-description-input" maxlength="280" placeholder="Describe the environment or kind of deployment this partner represents." data-partner-description></textarea>
                        </div>

                        <div class="feature-detail-field feature-detail-field--full">
                            <label for="partner-image-input">Logo Image Path or URL</label>
                            <input id="partner-image-input" type="text" maxlength="255" placeholder="image_partners/example.webp or https://..." data-partner-image-src>
                            <div class="feature-detail-inline-actions">
                                <input id="partner-image-file-input" class="feature-detail-file-input" type="file" accept="image/*" data-partner-image-file>
                                <button class="feature-detail-button feature-detail-button--ghost feature-detail-button--small" type="button" data-partner-image-upload>Choose File</button>
                                <span class="feature-detail-hint">Paste a local path or URL above, or choose an image file to upload to Supabase.</span>
                            </div>
                        </div>

                        <div class="feature-detail-field feature-detail-field--full">
                            <label>Card Highlight</label>
                            <label class="feature-detail-toggle" for="partner-featured-input">
                                <input id="partner-featured-input" type="checkbox" data-partner-featured>
                                <span>Use the brighter featured card style for this partner.</span>
                            </label>
                        </div>
                    </div>

                    <div class="feature-detail-actions">
                        <button class="feature-detail-button feature-detail-button--ghost" type="button" data-partner-cancel>Cancel</button>
                        <button class="feature-detail-button feature-detail-button--primary" type="submit" data-partner-save>Save Partner</button>
                    </div>
                </form>
            </div>
        </dialog>

        <dialog class="feature-detail-dialog" data-client-dialog aria-labelledby="client-detail-title">
            <div class="feature-detail-sheet">
                <div class="feature-detail-header">
                    <div>
                        <h3 id="client-detail-title" data-client-title>Add Client</h3>
                        <p>Add or update the client name, label, logo path, and an optional short note.</p>
                    </div>
                    <button class="feature-detail-close" type="button" data-client-close aria-label="Close client editor">&times;</button>
                </div>

                <form class="feature-detail-form" data-client-form>
                    <div class="feature-detail-grid">
                        <div class="feature-detail-field">
                            <label for="client-name-input">Client Name</label>
                            <input id="client-name-input" type="text" maxlength="90" placeholder="Example: City Government of Davao" data-client-name required>
                        </div>

                        <div class="feature-detail-field">
                            <label for="client-kicker-input">Client Label</label>
                            <input id="client-kicker-input" type="text" maxlength="40" placeholder="Example: Government" data-client-kicker>
                        </div>

                        <div class="feature-detail-field feature-detail-field--full">
                            <label for="client-description-input">Short Note</label>
                            <textarea id="client-description-input" maxlength="220" placeholder="Optional short caption for this client card." data-client-description></textarea>
                        </div>

                        <div class="feature-detail-field feature-detail-field--full">
                            <label for="client-image-input">Logo Image Path or URL</label>
                            <input id="client-image-input" type="text" maxlength="255" placeholder="image_clients/example.webp or https://..." data-client-image-src>
                            <div class="feature-detail-inline-actions">
                                <input id="client-image-file-input" class="feature-detail-file-input" type="file" accept="image/*" data-client-image-file>
                                <button class="feature-detail-button feature-detail-button--ghost feature-detail-button--small" type="button" data-client-image-upload>Choose File</button>
                                <span class="feature-detail-hint">Paste a local path or URL above, or choose an image file to upload to Supabase.</span>
                            </div>
                        </div>

                        <div class="feature-detail-field feature-detail-field--full">
                            <label>Card Highlight</label>
                            <label class="feature-detail-toggle" for="client-featured-input">
                                <input id="client-featured-input" type="checkbox" data-client-featured>
                                <span>Use the brighter featured card style for this client.</span>
                            </label>
                        </div>
                    </div>

                    <div class="feature-detail-actions">
                        <button class="feature-detail-button feature-detail-button--ghost" type="button" data-client-cancel>Cancel</button>
                        <button class="feature-detail-button feature-detail-button--primary" type="submit" data-client-save>Save Client</button>
                    </div>
                </form>
            </div>
        </dialog>

        <section id="results">
            <div class="shell">
                <div class="section-title section-title--centered reveal">
                    <div>
                        <h2>Accredited Partners</h2>
                        <p>
                            Trusted organizations and commercial environments that reflect the kind of rollout, support, and
                            operational fit LAP IT is prepared to handle.
                        </p>
                    </div>
                    <div class="section-title-actions">
                        <button class="partner-admin-button" type="button" data-partner-add hidden>Add Partner</button>
                    </div>
                </div>

                <div class="partner-grid" data-partner-grid data-content-state="loading" data-loading-label="Loading accredited partners..." aria-busy="true"></div>

                <div class="partner-note-grid">
                    <article class="partner-note reveal">
                        <span class="feature-tag">Deployment Coverage</span>
                        <h3>Support that adapts to government, retail, and service-heavy environments.</h3>
                        <p>
                            LAP IT approaches each site with the same goal: align the software, hardware, and operator
                            workflow to the real day-to-day setting.
                        </p>
                    </article>
                    <article class="partner-note partner-note--highlight reveal">
                        <span class="feature-tag">Implementation Support</span>
                        <h3>Rollouts stay practical from setup to turnover.</h3>
                        <p>
                            Installation, user guidance, and follow-through are framed around keeping the deployment
                            understandable, stable, and ready for actual use.
                        </p>
                    </article>
                    <article class="partner-note reveal">
                        <span class="feature-tag">Long-Term Partnership</span>
                        <h3>The relationship continues after the launch.</h3>
                        <p>
                            The section now communicates that LAP IT is built for ongoing support, future scaling, and
                            operational continuity beyond a one-time project.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <section id="clients">
            <div class="shell">
                <div class="section-title section-title--centered reveal">
                    <div>
                        <h2>Our Clients</h2>
                        <p>
                            A separate client showcase for the organizations and businesses that have trusted LAP IT,
                            distinct from the Accredited Partners section above.
                        </p>
                    </div>
                    <div class="section-title-actions">
                        <button class="client-admin-button" type="button" data-client-add hidden>Add Client</button>
                    </div>
                </div>

                <div class="client-grid" data-client-grid data-content-state="loading" data-loading-label="Loading client logos..." aria-busy="true"></div>
            </div>
        </section>

        <section id="contact">
            <div class="shell reveal">
                <div class="cta">
                    <div class="cta-content">
                        <div>
                            <h2>Need a LAP IT website that sells the real service mix more clearly?</h2>
                            <p>
                                The homepage now reflects the inspected lapsolinc structure in your own visual style. We
                                can keep expanding it with real screenshots, pricing, testimonials, and inquiry forms.
                            </p>
                        </div>
                        <div>
                            <a class="button primary" href="mailto:sanaminatozaki03000@gmail.com">Start a Conversation</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include __DIR__ . '/partials/site-footer.php'; ?>


    <script type="module" src="supabase-auth.js.php"></script>
    <script type="module" src="hardware-cart.js.php"></script>
    <script src="responsive-nav.js.php"></script>
    <script>
        const FEATURE_CAROUSEL_API_ENDPOINT = "landing-carousel-api.php";
        const PARTNER_API_ENDPOINT = "landing-partners-api.php";
        const CLIENT_API_ENDPOINT = "landing-clients-api.php";
        const revealItems = document.querySelectorAll(".reveal");
        const typedWord = document.querySelector(".typed-word");
        const parallaxItems = document.querySelectorAll("[data-parallax]");
        const tiltItems = document.querySelectorAll("[data-tilt]");
        const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        const featureCarousel = document.querySelector("[data-feature-carousel]");
        const featureCarouselTrack = featureCarousel?.querySelector("[data-feature-carousel-track]");
        const featureCarouselDots = featureCarousel?.querySelector("[data-feature-carousel-dots]");
        const featureCarouselStatusText = featureCarousel?.querySelector("[data-feature-carousel-status]");
        const featureCarouselWindow = featureCarousel?.querySelector(".feature-carousel-window");
        const featureCarouselAddButton = featureCarousel?.querySelector("[data-feature-carousel-add]");
        let featureImageSlides = Array.from(document.querySelectorAll("[data-feature-image-key]:not([data-feature-carousel-clone])"));
        const featureDetailDialog = document.querySelector("[data-feature-detail-dialog]");
        const featureDetailForm = document.querySelector("[data-feature-detail-form]");
        const featureDetailTitle = document.querySelector("[data-feature-detail-title]");
        const featureDetailClose = document.querySelector("[data-feature-detail-close]");
        const featureDetailCancel = document.querySelector("[data-feature-detail-cancel]");
        const featureDetailSave = document.querySelector("[data-feature-detail-save]");
        const partnerGrid = document.querySelector("[data-partner-grid]");
        const partnerAddButton = document.querySelector("[data-partner-add]");
        const partnerDialog = document.querySelector("[data-partner-dialog]");
        const partnerForm = document.querySelector("[data-partner-form]");
        const partnerTitle = document.querySelector("[data-partner-title]");
        const partnerClose = document.querySelector("[data-partner-close]");
        const partnerCancel = document.querySelector("[data-partner-cancel]");
        const partnerSave = document.querySelector("[data-partner-save]");
        const partnerImageUploadButton = document.querySelector("[data-partner-image-upload]");
        const partnerImageFileInput = document.querySelector("[data-partner-image-file]");
        const clientGrid = document.querySelector("[data-client-grid]");
        const clientAddButton = document.querySelector("[data-client-add]");
        const clientDialog = document.querySelector("[data-client-dialog]");
        const clientForm = document.querySelector("[data-client-form]");
        const clientTitle = document.querySelector("[data-client-title]");
        const clientClose = document.querySelector("[data-client-close]");
        const clientCancel = document.querySelector("[data-client-cancel]");
        const clientSave = document.querySelector("[data-client-save]");
        const clientImageUploadButton = document.querySelector("[data-client-image-upload]");
        const clientImageFileInput = document.querySelector("[data-client-image-file]");
        const featureDetailFields = {
            tag: document.querySelector("[data-feature-detail-tag]"),
            title: document.querySelector("[data-feature-detail-title-input]"),
            description: document.querySelector("[data-feature-detail-description]"),
            chips: document.querySelector("[data-feature-detail-chips]"),
            linkLabel: document.querySelector("[data-feature-detail-link-label]"),
            linkHref: document.querySelector("[data-feature-detail-link-href]"),
        };
        const partnerFields = {
            name: document.querySelector("[data-partner-name]"),
            kicker: document.querySelector("[data-partner-kicker]"),
            description: document.querySelector("[data-partner-description]"),
            imageSrc: document.querySelector("[data-partner-image-src]"),
            featured: document.querySelector("[data-partner-featured]"),
        };
        const clientFields = {
            name: document.querySelector("[data-client-name]"),
            kicker: document.querySelector("[data-client-kicker]"),
            description: document.querySelector("[data-client-description]"),
            imageSrc: document.querySelector("[data-client-image-src]"),
            featured: document.querySelector("[data-client-featured]"),
        };
        const featureDetailState = {
            slideKey: "",
            triggerButton: null,
        };
        const partnerDialogState = {
            mode: "add",
            partnerId: "",
            triggerButton: null,
            draftKey: "",
        };
        const clientDialogState = {
            mode: "add",
            clientId: "",
            triggerButton: null,
            draftKey: "",
        };
        const featureCarouselState = {
            activeIndex: 0,
            autoplayTimer: 0,
            flipTimer: 0,
            touchStartX: 0,
            resizeFrame: 0,
            lastFrameTime: 0,
            lastAnimatedIndex: -1,
            offset: 0,
            loopStart: 0,
            originalSpan: 0,
            bound: false,
            update: null,
            goTo: null,
            next: null,
            prev: null,
            restartAutoplay: null,
        };
        const featureCarouselDefaults = featureImageSlides.reduce((defaults, slide) => {
            const key = String(slide.dataset.featureImageKey || "").trim();

            if (!key) {
                return defaults;
            }

            const tag = slide.querySelector(".feature-tag");
            const title = slide.querySelector("h3");
            const description = slide.querySelector("p");
            const chips = Array.from(slide.querySelectorAll(".feature-carousel-chip"));
            const link = slide.querySelector(".feature-carousel-link");

            defaults[key] = {
                tag: String(tag?.textContent || "").trim(),
                title: String(title?.textContent || "").trim(),
                description: String(description?.textContent || "").trim(),
                chips: chips.map((chip) => String(chip.textContent || "").trim()).filter(Boolean),
                linkLabel: String(link?.textContent || "").trim(),
                linkHref: sanitizeFeatureCarouselLinkHref(link?.getAttribute("href") || ""),
            };

            return defaults;
        }, {});
        let featureCarouselRecords = {};
        const defaultPartnerItems = [
            {
                id: "bir",
                kicker: "Public Sector",
                name: "Bureau of Internal Revenue",
                description: "Experience aligned with structured operational requirements, accountability, and dependable support environments.",
                imageSrc: "image_partners/Bureau_of_Internal_Revenue_BIR.svg.webp",
                featured: true,
            },
            {
                id: "davao-international-airport",
                kicker: "Transport Hub",
                name: "Davao International Airport",
                description: "Operational exposure to high-traffic service spaces where uptime, clarity, and practical deployment matter.",
                imageSrc: "image_partners/images.webp",
                featured: false,
            },
            {
                id: "abreeza",
                kicker: "Retail",
                name: "Abreeza",
                description: "Retail and customer-facing deployment contexts that benefit from cleaner operations, service flow, and support readiness.",
                imageSrc: "image_partners/images-2.webp",
                featured: false,
            },
            {
                id: "sm",
                kicker: "Commercial Site",
                name: "SM",
                description: "Commercial-site familiarity that supports hardware, software, and service coordination in active business environments.",
                imageSrc: "image_partners/images-removebg-preview-6.webp",
                featured: false,
            },
        ];
        const defaultClientItems = [];
        let partnerItems = [];
        let clientItems = [];
        let partnerItemsLoaded = false;
        let clientItemsLoaded = false;

        const setLoadingState = (element, isLoading) => {
            if (!element) {
                return;
            }

            element.dataset.contentState = isLoading ? "loading" : "ready";
            element.setAttribute("aria-busy", isLoading ? "true" : "false");
        };

        const setFeatureCarouselLoadingState = (isLoading) => {
            setLoadingState(featureCarousel, isLoading);
        };

        const setPartnerGridLoadingState = (isLoading) => {
            setLoadingState(partnerGrid, isLoading);
        };

        const setClientGridLoadingState = (isLoading) => {
            setLoadingState(clientGrid, isLoading);
        };

        const refreshFeatureImageSlides = () => {
            featureImageSlides = Array.from(document.querySelectorAll("[data-feature-image-key]:not([data-feature-carousel-clone])"));
            return featureImageSlides;
        };

        const getFeatureCarouselTrackSlides = () => featureCarouselTrack
            ? Array.from(featureCarouselTrack.querySelectorAll("[data-feature-image-key]"))
            : [];

        const clearFeatureCarouselLoopClones = () => {
            if (!featureCarouselTrack) {
                return;
            }

            featureCarouselTrack
                .querySelectorAll("[data-feature-carousel-clone=\"true\"]")
                .forEach((clone) => {
                    clone.remove();
                });
        };

        const createFeatureCarouselClone = (slide, sourceIndex) => {
            const clone = slide.cloneNode(true);

            clone.dataset.featureCarouselClone = "true";
            clone.dataset.featureCarouselSourceIndex = String(sourceIndex);
            clone.classList.remove("is-active", "is-near");
            clone.removeAttribute("data-feature-carousel-bound");
            clone.setAttribute("aria-hidden", "true");

            clone
                .querySelectorAll("a, button, input, select, textarea")
                .forEach((element) => {
                    if (element instanceof HTMLElement) {
                        element.tabIndex = -1;
                    }

                    if ("disabled" in element) {
                        element.disabled = true;
                    }

                    if ("hidden" in element && element.matches("[data-feature-image-action], [data-feature-detail-action], [data-feature-image-file]")) {
                        element.hidden = true;
                    }
                });

            const adminActions = clone.querySelector(".feature-carousel-admin-actions");

            if (adminActions instanceof HTMLElement) {
                adminActions.hidden = true;
            }

            return clone;
        };

        const buildFeatureCarouselLoop = () => {
            if (!featureCarouselTrack) {
                return {
                    sourceSlides: [],
                    afterClones: [],
                };
            }

            clearFeatureCarouselLoopClones();

            const sourceSlides = refreshFeatureImageSlides();

            sourceSlides.forEach((slide, index) => {
                slide.dataset.featureCarouselSourceIndex = String(index);
                delete slide.dataset.featureCarouselClone;
                slide.removeAttribute("aria-hidden");
            });

            if (sourceSlides.length < 2) {
                return {
                    sourceSlides,
                    afterClones: [],
                };
            }

            const beforeClones = sourceSlides.map((slide, index) => createFeatureCarouselClone(slide, index));
            const afterClones = sourceSlides.map((slide, index) => createFeatureCarouselClone(slide, index));

            featureCarouselTrack.prepend(...beforeClones);
            featureCarouselTrack.append(...afterClones);

            return {
                sourceSlides,
                afterClones,
            };
        };

        const parseFeatureCarouselJson = async (response) => {
            const text = await response.text();

            if (!text) {
                return null;
            }

            try {
                return JSON.parse(text);
            } catch {
                throw new Error(text.trim().startsWith("<")
                    ? "The landing carousel API returned an invalid response."
                    : text);
            }
        };

        const requestFeatureCarousel = async (url, options = {}) => {
            const response = await fetch(url, {
                credentials: "same-origin",
                ...options,
            });
            const payload = await parseFeatureCarouselJson(response);

            if (!response.ok || payload?.ok === false) {
                throw new Error(String(
                    payload?.message
                    || payload?.error
                    || `Request failed with status ${response.status}.`,
                ));
            }

            return payload || {};
        };

        function sanitizeFeatureCarouselLinkHref(value) {
            const normalized = String(value || "").trim();

            if (!normalized || normalized.startsWith("//")) {
                return "";
            }

            if (/^(?:\/|\.\.\/|\.\/|#|\?)/.test(normalized)) {
                return normalized;
            }

            try {
                const parsedUrl = new URL(normalized, window.location.origin);

                if (parsedUrl.protocol === "http:" || parsedUrl.protocol === "https:") {
                    return parsedUrl.href;
                }
            } catch {
                return "";
            }

            return "";
        }

        const normalizeFeatureCarouselDetails = (details) => {
            if (!details || typeof details !== "object" || Array.isArray(details)) {
                return {};
            }

            const normalizedDetails = {};
            const tag = String(details.tag || "").trim();
            const title = String(details.title || "").trim();
            const description = String(details.description || "").trim();
            const linkLabel = String(details.link_label || details.linkLabel || "").trim();
            const linkHref = sanitizeFeatureCarouselLinkHref(details.link_href || details.linkHref || "");

            if (tag) {
                normalizedDetails.tag = tag;
            }

            if (title) {
                normalizedDetails.title = title;
            }

            if (description) {
                normalizedDetails.description = description;
            }

            if (linkLabel) {
                normalizedDetails.linkLabel = linkLabel;
            }

            if (linkHref) {
                normalizedDetails.linkHref = linkHref;
            }

            if (Array.isArray(details.chips)) {
                normalizedDetails.chips = details.chips
                    .map((chip) => String(chip || "").trim())
                    .filter(Boolean)
                    .slice(0, 8);
            }

            return normalizedDetails;
        };

        const toFeatureCarouselSlideName = (slideKey) => {
            const defaultTag = String(featureCarouselDefaults[slideKey]?.tag || "").trim();

            if (defaultTag) {
                return defaultTag;
            }

            return String(slideKey || "")
                .split("-")
                .filter(Boolean)
                .map((part) => part.charAt(0).toUpperCase() + part.slice(1))
                .join(" ");
        };

        const escapeFeatureCarouselHtml = (value) => String(value)
            .replaceAll("&", "&amp;")
            .replaceAll("<", "&lt;")
            .replaceAll(">", "&gt;")
            .replaceAll("\"", "&quot;")
            .replaceAll("'", "&#39;");

        const slugifyPartnerName = (value) => String(value || "")
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, "-")
            .replace(/^-+|-+$/g, "");

        const normalizePartnerItem = (partner, index = 0) => {
            if (!partner || typeof partner !== "object" || Array.isArray(partner)) {
                return null;
            }

            const name = String(partner.name || "").trim();
            const fallbackId = name ? slugifyPartnerName(name) : `partner-${index + 1}`;
            const sortOrderValue = Number(partner.sortOrder ?? partner.sort_order ?? index);

            return {
                id: String(partner.id || fallbackId || `partner-${index + 1}`).trim(),
                kicker: String(partner.kicker || "").trim(),
                name,
                description: String(partner.description || "").trim(),
                imageSrc: String(partner.imageSrc || partner.image_src || "").trim(),
                featured: Boolean(partner.featured),
                sortOrder: Number.isFinite(sortOrderValue) ? Math.max(0, Math.trunc(sortOrderValue)) : index,
            };
        };

        const getDefaultPartnerItems = () => defaultPartnerItems
            .map((item, index) => normalizePartnerItem(item, index))
            .filter((item) => item && item.name);

        const requestPartnerApi = async (url, options = {}) => {
            const response = await fetch(url, {
                credentials: "same-origin",
                ...options,
            });
            const payload = await parseFeatureCarouselJson(response);

            if (!response.ok || payload?.ok === false) {
                throw new Error(String(
                    payload?.message
                    || payload?.error
                    || `Request failed with status ${response.status}.`,
                ));
            }

            return payload || {};
        };

        const normalizePartnerDetails = (details) => {
            if (!details || typeof details !== "object" || Array.isArray(details)) {
                return {};
            }

            const normalizedDetails = {};
            const kicker = String(details.kicker || "").trim();
            const name = String(details.name || "").trim();
            const description = String(details.description || "").trim();

            if (kicker) {
                normalizedDetails.kicker = kicker;
            }

            if (name) {
                normalizedDetails.name = name;
            }

            if (description) {
                normalizedDetails.description = description;
            }

            if (Object.prototype.hasOwnProperty.call(details, "featured")) {
                normalizedDetails.featured = Boolean(details.featured);
            }

            return normalizedDetails;
        };

        const normalizePartnerRecords = (records) => {
            if (!Array.isArray(records)) {
                return [];
            }

            return records
                .map((record, index) => {
                    const details = normalizePartnerDetails(record?.details || {});
                    return normalizePartnerItem({
                        id: record?.partner_key || record?.partnerKey || "",
                        kicker: details.kicker || "",
                        name: details.name || "",
                        description: details.description || "",
                        imageSrc: record?.image_url || record?.imageUrl || "",
                        featured: Boolean(details.featured),
                        sortOrder: record?.sort_order ?? record?.sortOrder ?? index,
                    }, index);
                })
                .filter((item) => item && item.name)
                .sort((first, second) => {
                    if (first.sortOrder !== second.sortOrder) {
                        return first.sortOrder - second.sortOrder;
                    }

                    return first.id.localeCompare(second.id);
                });
        };

        const loadPartnerRecords = async () => {
            try {
                const result = await requestPartnerApi(`${PARTNER_API_ENDPOINT}?action=records`, {
                    method: "GET",
                });
                partnerItems = normalizePartnerRecords(result.records);
            } catch (error) {
                partnerItems = getDefaultPartnerItems();
                console.warn("Could not load accredited partners from Supabase.", error);
            }

            partnerItemsLoaded = true;
            renderPartnerGrid();
            syncPartnerAdminState();
        };

        const savePartnerRecord = async (partner, index = 0) => {
            const normalizedPartner = normalizePartnerItem(partner, index);

            if (!normalizedPartner) {
                throw new Error("A valid partner record is required before saving.");
            }

            const saveResult = await requestPartnerApi(`${PARTNER_API_ENDPOINT}?action=save-record`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                },
                body: JSON.stringify({
                    record: {
                        partner_key: normalizedPartner.id,
                        image_url: normalizedPartner.imageSrc,
                        sort_order: normalizedPartner.sortOrder,
                        details: {
                            kicker: normalizedPartner.kicker,
                            name: normalizedPartner.name,
                            description: normalizedPartner.description,
                            featured: normalizedPartner.featured,
                        },
                    },
                }),
            });

            return normalizePartnerRecords([saveResult.record])[0] || normalizedPartner;
        };

        const deletePartnerRecord = async (partnerId) => {
            await requestPartnerApi(`${PARTNER_API_ENDPOINT}?action=delete-record`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                },
                body: JSON.stringify({
                    partner_key: partnerId,
                }),
            });
        };

        const ensurePartnerDraftKey = () => {
            if (partnerDialogState.mode === "edit" && partnerDialogState.partnerId) {
                return partnerDialogState.partnerId;
            }

            if (!partnerDialogState.draftKey) {
                const baseKey = slugifyPartnerName(partnerFields.name?.value || "") || "partner";
                partnerDialogState.draftKey = `${baseKey}-${Date.now()}`;
            }

            return partnerDialogState.draftKey;
        };

        const setPartnerImageUploadState = (isUploading) => {
            if (partnerImageUploadButton) {
                partnerImageUploadButton.disabled = isUploading;
                partnerImageUploadButton.textContent = isUploading ? "Uploading..." : "Choose File";
            }

            if (partnerImageFileInput) {
                partnerImageFileInput.disabled = isUploading;

                if (!isUploading) {
                    partnerImageFileInput.value = "";
                }
            }
        };

        const uploadPartnerImage = async (partnerKey, file) => {
            const formData = new FormData();
            formData.set("partner_key", partnerKey);
            formData.set("image", file);

            const uploadResult = await requestPartnerApi(`${PARTNER_API_ENDPOINT}?action=upload-image`, {
                method: "POST",
                body: formData,
            });
            const publicUrl = String(uploadResult.publicUrl || "").trim();

            if (!publicUrl) {
                throw new Error("The uploaded partner image did not return a public URL.");
            }

            return publicUrl;
        };

        const getPartnerInitials = (name) => {
            const letters = String(name || "")
                .split(/\s+/)
                .map((part) => part.trim().charAt(0))
                .filter(Boolean)
                .slice(0, 3)
                .join("");

            return letters || "LAP";
        };

        const buildFeatureCarouselDefaultDetails = (slideKey, details = {}) => {
            const normalizedDetails = normalizeFeatureCarouselDetails(details);
            const slideName = toFeatureCarouselSlideName(slideKey) || "Carousel";

            return {
                tag: normalizedDetails.tag || slideName,
                title: normalizedDetails.title || `New ${slideName} Slide`,
                description: normalizedDetails.description || "Add a short caption and upload an image for this new carousel slot.",
                chips: Array.isArray(normalizedDetails.chips) && normalizedDetails.chips.length
                    ? normalizedDetails.chips
                    : ["New Slot"],
                linkLabel: normalizedDetails.linkLabel || "Open Page",
                linkHref: normalizedDetails.linkHref || "#",
            };
        };

        const ensureFeatureCarouselDefaults = (slideKey, details = {}) => {
            if (!featureCarouselDefaults[slideKey]) {
                featureCarouselDefaults[slideKey] = buildFeatureCarouselDefaultDetails(slideKey, details);
            }

            return featureCarouselDefaults[slideKey];
        };

        const updateFeatureCarouselSlideStatuses = () => {
            refreshFeatureImageSlides().forEach((slide, index) => {
                const status = slide.querySelector(".feature-carousel-status");

                if (status) {
                    status.textContent = `Slide ${index + 1}`;
                }
            });
        };

        const createFeatureCarouselSlide = (slideKey, details = {}) => {
            const defaults = ensureFeatureCarouselDefaults(slideKey, details);
            const slideLabel = toFeatureCarouselSlideName(slideKey) || "Carousel";
            const safeLabel = escapeFeatureCarouselHtml(slideLabel);
            const safeTag = escapeFeatureCarouselHtml(defaults.tag || slideLabel);
            const safeTitle = escapeFeatureCarouselHtml(defaults.title || `New ${slideLabel} Slide`);
            const safeDescription = escapeFeatureCarouselHtml(defaults.description || "");
            const safeLinkLabel = escapeFeatureCarouselHtml(defaults.linkLabel || "Open Page");
            const safeLinkHref = escapeFeatureCarouselHtml(defaults.linkHref || "#");
            const safePlaceholderHint = escapeFeatureCarouselHtml(slideLabel.toLowerCase());
            const chipsHtml = (Array.isArray(defaults.chips) ? defaults.chips : [])
                .map((chip) => `<span class="feature-carousel-chip">${escapeFeatureCarouselHtml(chip)}</span>`)
                .join("");

            const slide = document.createElement("article");
            slide.className = "feature-carousel-slide";
            slide.setAttribute("aria-label", `${slideLabel} service slide`);
            slide.dataset.featureImageKey = slideKey;
            slide.innerHTML = `
                                <div class="feature-carousel-media">
                                    <img class="feature-carousel-image" alt="${safeLabel} carousel image" hidden>
                                    <div class="feature-carousel-placeholder">
                                        <strong>${safeLabel} Image</strong>
                                        <span>Replace this placeholder with your new ${safePlaceholderHint} carousel image.</span>
                                    </div>
                                    <div class="feature-carousel-admin-actions">
                                        <button class="feature-carousel-admin-action" type="button" data-feature-image-action hidden>Add Image</button>
                                        <button class="feature-carousel-admin-action" type="button" data-feature-detail-action hidden>Edit Details</button>
                                    </div>
                                    <input class="feature-carousel-admin-file" type="file" accept="image/*" data-feature-image-file>
                                </div>
                                <div class="feature-carousel-copy">
                                    <span class="feature-tag">${safeTag}</span>
                                    <h3>${safeTitle}</h3>
                                    <p>${safeDescription}</p>
                                    <div class="feature-carousel-meta">${chipsHtml}</div>
                                    <div class="feature-carousel-footer">
                                        <span class="feature-carousel-status">Slide</span>
                                        <a class="feature-carousel-link" href="${safeLinkHref}">${safeLinkLabel}</a>
                                    </div>
                                </div>
            `;

            return slide;
        };

        const ensureFeatureCarouselSlide = (slideKey, details = {}) => {
            if (!featureCarouselTrack) {
                return null;
            }

            let slide = featureCarouselTrack.querySelector(`[data-feature-image-key="${slideKey}"]:not([data-feature-carousel-clone])`);

            if (slide) {
                return slide;
            }

            slide = createFeatureCarouselSlide(slideKey, details);
            featureCarouselTrack.appendChild(slide);
            refreshFeatureImageSlides();
            updateFeatureCarouselSlideStatuses();
            return slide;
        };

        const syncFeatureCarouselDynamicSlides = () => {
            Object.entries(featureCarouselRecords).forEach(([slideKey, record]) => {
                ensureFeatureCarouselDefaults(slideKey, record?.details || {});
                ensureFeatureCarouselSlide(slideKey, record?.details || {});
            });

            refreshFeatureImageSlides().forEach((slide) => {
                bindFeatureCarouselSlide(slide);
            });
            updateFeatureCarouselSlideStatuses();
        };

        const normalizeFeatureCarouselRecords = (records) => {
            const nextRecords = {};

            (Array.isArray(records) ? records : []).forEach((record) => {
                const key = String(record?.slide_key || record?.slideKey || "").trim();
                const imageUrl = String(record?.image_url || record?.imageUrl || "").trim();
                const details = normalizeFeatureCarouselDetails(record?.details);

                if (key) {
                    nextRecords[key] = {
                        imageUrl,
                        details,
                    };
                }
            });

            return nextRecords;
        };

        const isCarouselAdmin = () => {
            const role = document.body.dataset.userRole || window.lapitCurrentProfile?.role || "";
            return String(role).toLowerCase() === "admin";
        };

        const syncPartnerAdminState = () => {
            if (partnerAddButton) {
                partnerAddButton.hidden = !isCarouselAdmin();
            }
        };

        const createPartnerLogo = (partner) => {
            const logoWrap = document.createElement("div");
            logoWrap.className = "partner-logo-wrap";

            const placeholder = document.createElement("span");
            placeholder.className = "partner-logo-placeholder";
            placeholder.textContent = getPartnerInitials(partner.name);

            if (!partner.imageSrc) {
                logoWrap.appendChild(placeholder);
                return logoWrap;
            }

            const image = document.createElement("img");
            image.src = partner.imageSrc;
            image.alt = `${partner.name} partner logo`;
            image.loading = "lazy";
            image.addEventListener("error", () => {
                image.remove();

                if (!logoWrap.contains(placeholder)) {
                    logoWrap.appendChild(placeholder);
                }
            }, { once: true });

            logoWrap.appendChild(image);
            return logoWrap;
        };

        const createPartnerCard = (partner) => {
            const card = document.createElement("article");
            card.className = `partner-card${partner.featured ? " partner-card--featured" : ""}`;
            card.dataset.partnerId = partner.id;

            card.appendChild(createPartnerLogo(partner));

            if (partner.kicker) {
                const kicker = document.createElement("span");
                kicker.className = "partner-kicker";
                kicker.textContent = partner.kicker;
                card.appendChild(kicker);
            }

            const heading = document.createElement("h3");
            heading.textContent = partner.name;
            card.appendChild(heading);

            const description = document.createElement("p");
            description.textContent = partner.description || "Add a short note about why this partner matters to the LAP IT story.";
            card.appendChild(description);

            if (isCarouselAdmin()) {
                const actions = document.createElement("div");
                actions.className = "partner-card-actions";

                const editButton = document.createElement("button");
                editButton.className = "partner-card-action";
                editButton.type = "button";
                editButton.dataset.partnerAction = "edit";
                editButton.dataset.partnerId = partner.id;
                editButton.textContent = "Edit Partner";

                const deleteButton = document.createElement("button");
                deleteButton.className = "partner-card-action partner-card-action--danger";
                deleteButton.type = "button";
                deleteButton.dataset.partnerAction = "delete";
                deleteButton.dataset.partnerId = partner.id;
                deleteButton.textContent = "Delete Partner";

                actions.append(editButton, deleteButton);
                card.appendChild(actions);
            }

            return card;
        };

        const renderPartnerGrid = () => {
            if (!partnerGrid) {
                return;
            }

            setPartnerGridLoadingState(!partnerItemsLoaded);
            partnerGrid.replaceChildren();

            if (!partnerItemsLoaded) {
                return;
            }

            if (!partnerItems.length) {
                const emptyState = document.createElement("article");
                emptyState.className = "partner-empty-state";
                emptyState.innerHTML = `
                                    <h3>No partner cards yet</h3>
                                    <p>${isCarouselAdmin()
                        ? "Use Add Partner to create the first accredited partner card for this section."
                        : "Accredited partner cards will appear here once they are added by an admin."}</p>
                                `;
                partnerGrid.appendChild(emptyState);
                return;
            }

            partnerItems.forEach((partner) => {
                partnerGrid.appendChild(createPartnerCard(partner));
            });
        };

        const setPartnerDialogSaving = (isSaving) => {
            if (partnerSave) {
                partnerSave.disabled = isSaving;
                partnerSave.textContent = isSaving ? "Saving..." : "Save Partner";
            }

            if (partnerCancel) {
                partnerCancel.disabled = isSaving;
            }

            if (partnerClose) {
                partnerClose.disabled = isSaving;
            }

            Object.values(partnerFields).forEach((field) => {
                if (field) {
                    field.disabled = isSaving;
                }
            });

            if (partnerImageUploadButton) {
                partnerImageUploadButton.disabled = isSaving;
            }

            if (partnerImageFileInput) {
                partnerImageFileInput.disabled = isSaving;
            }
        };

        const closePartnerDialog = ({ restoreFocus = true } = {}) => {
            if (!partnerDialog) {
                return;
            }

            if (partnerDialog.hasAttribute("open") && typeof partnerDialog.close === "function") {
                partnerDialog.close();
            } else {
                partnerDialog.removeAttribute("open");
            }

            if (restoreFocus && partnerDialogState.triggerButton instanceof HTMLElement) {
                partnerDialogState.triggerButton.focus();
            }
        };

        const openPartnerDialog = ({ mode = "add", partnerId = "", triggerButton = null } = {}) => {
            if (!partnerDialog || !partnerForm || !isCarouselAdmin()) {
                return;
            }

            const currentPartner = mode === "edit"
                ? partnerItems.find((item) => item.id === partnerId) || null
                : null;

            partnerDialogState.mode = mode;
            partnerDialogState.partnerId = currentPartner?.id || "";
            partnerDialogState.triggerButton = triggerButton instanceof HTMLElement ? triggerButton : null;
            partnerDialogState.draftKey = currentPartner?.id || "";

            if (partnerTitle) {
                partnerTitle.textContent = currentPartner
                    ? `Edit ${currentPartner.name}`
                    : "Add Partner";
            }

            if (partnerFields.name) {
                partnerFields.name.value = currentPartner?.name || "";
            }

            if (partnerFields.kicker) {
                partnerFields.kicker.value = currentPartner?.kicker || "";
            }

            if (partnerFields.description) {
                partnerFields.description.value = currentPartner?.description || "";
            }

            if (partnerFields.imageSrc) {
                partnerFields.imageSrc.value = currentPartner?.imageSrc || "";
            }

            if (partnerFields.featured) {
                partnerFields.featured.checked = Boolean(currentPartner?.featured);
            }

            setPartnerDialogSaving(false);
            setPartnerImageUploadState(false);

            if (typeof partnerDialog.showModal === "function") {
                partnerDialog.showModal();
            } else {
                partnerDialog.setAttribute("open", "open");
            }

            window.requestAnimationFrame(() => {
                partnerFields.name?.focus();
                partnerFields.name?.select();
            });
        };

        const deletePartner = async (partnerId, triggerButton = null) => {
            if (!isCarouselAdmin()) {
                return;
            }

            const currentPartner = partnerItems.find((item) => item.id === partnerId);

            if (!currentPartner) {
                return;
            }

            if (!window.confirm(`Delete ${currentPartner.name} from Accredited Partners?`)) {
                return;
            }

            try {
                await deletePartnerRecord(partnerId);
                partnerItems = partnerItems.filter((item) => item.id !== partnerId);
                partnerItemsLoaded = true;
                renderPartnerGrid();
                syncPartnerAdminState();
            } catch (error) {
                window.alert(error instanceof Error
                    ? error.message
                    : "Could not delete this partner right now.");
                return;
            }

            if (triggerButton instanceof HTMLElement && triggerButton.isConnected) {
                triggerButton.focus();
            } else {
                partnerAddButton?.focus();
            }
        };

        const slugifyClientName = (value) => String(value || "")
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, "-")
            .replace(/^-+|-+$/g, "");

        const normalizeClientItem = (client, index = 0) => {
            if (!client || typeof client !== "object" || Array.isArray(client)) {
                return null;
            }

            const name = String(client.name || "").trim();
            const fallbackId = name ? slugifyClientName(name) : `client-${index + 1}`;
            const sortOrderValue = Number(client.sortOrder ?? client.sort_order ?? index);

            return {
                id: String(client.id || fallbackId || `client-${index + 1}`).trim(),
                kicker: String(client.kicker || "").trim(),
                name,
                description: String(client.description || "").trim(),
                imageSrc: String(client.imageSrc || client.image_src || "").trim(),
                featured: Boolean(client.featured),
                sortOrder: Number.isFinite(sortOrderValue) ? Math.max(0, Math.trunc(sortOrderValue)) : index,
            };
        };

        const getDefaultClientItems = () => defaultClientItems
            .map((item, index) => normalizeClientItem(item, index))
            .filter((item) => item && item.name);

        const requestClientApi = async (url, options = {}) => {
            const response = await fetch(url, {
                credentials: "same-origin",
                ...options,
            });
            const payload = await parseFeatureCarouselJson(response);

            if (!response.ok || payload?.ok === false) {
                throw new Error(String(
                    payload?.message
                    || payload?.error
                    || `Request failed with status ${response.status}.`,
                ));
            }

            return payload || {};
        };

        const normalizeClientDetails = (details) => {
            if (!details || typeof details !== "object" || Array.isArray(details)) {
                return {};
            }

            const normalizedDetails = {};
            const kicker = String(details.kicker || "").trim();
            const name = String(details.name || "").trim();
            const description = String(details.description || "").trim();

            if (kicker) {
                normalizedDetails.kicker = kicker;
            }

            if (name) {
                normalizedDetails.name = name;
            }

            if (description) {
                normalizedDetails.description = description;
            }

            if (Object.prototype.hasOwnProperty.call(details, "featured")) {
                normalizedDetails.featured = Boolean(details.featured);
            }

            return normalizedDetails;
        };

        const normalizeClientRecords = (records) => {
            if (!Array.isArray(records)) {
                return [];
            }

            return records
                .map((record, index) => {
                    const details = normalizeClientDetails(record?.details || {});
                    return normalizeClientItem({
                        id: record?.client_key || record?.clientKey || "",
                        kicker: details.kicker || "",
                        name: details.name || "",
                        description: details.description || "",
                        imageSrc: record?.image_url || record?.imageUrl || "",
                        featured: Boolean(details.featured),
                        sortOrder: record?.sort_order ?? record?.sortOrder ?? index,
                    }, index);
                })
                .filter((item) => item && item.name)
                .sort((first, second) => {
                    if (first.sortOrder !== second.sortOrder) {
                        return first.sortOrder - second.sortOrder;
                    }

                    return first.id.localeCompare(second.id);
                });
        };

        const loadClientRecords = async () => {
            try {
                const result = await requestClientApi(`${CLIENT_API_ENDPOINT}?action=records`, {
                    method: "GET",
                });
                clientItems = normalizeClientRecords(result.records);
            } catch (error) {
                clientItems = getDefaultClientItems();
                console.warn("Could not load client logos from Supabase.", error);
            }

            clientItemsLoaded = true;
            renderClientGrid();
            syncClientAdminState();
        };

        const saveClientRecord = async (client, index = 0) => {
            const normalizedClient = normalizeClientItem(client, index);

            if (!normalizedClient) {
                throw new Error("A valid client record is required before saving.");
            }

            const saveResult = await requestClientApi(`${CLIENT_API_ENDPOINT}?action=save-record`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                },
                body: JSON.stringify({
                    record: {
                        client_key: normalizedClient.id,
                        image_url: normalizedClient.imageSrc,
                        sort_order: normalizedClient.sortOrder,
                        details: {
                            kicker: normalizedClient.kicker,
                            name: normalizedClient.name,
                            description: normalizedClient.description,
                            featured: normalizedClient.featured,
                        },
                    },
                }),
            });

            return normalizeClientRecords([saveResult.record])[0] || normalizedClient;
        };

        const deleteClientRecord = async (clientId) => {
            await requestClientApi(`${CLIENT_API_ENDPOINT}?action=delete-record`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                },
                body: JSON.stringify({
                    client_key: clientId,
                }),
            });
        };

        const ensureClientDraftKey = () => {
            if (clientDialogState.mode === "edit" && clientDialogState.clientId) {
                return clientDialogState.clientId;
            }

            if (!clientDialogState.draftKey) {
                const baseKey = slugifyClientName(clientFields.name?.value || "") || "client";
                clientDialogState.draftKey = `${baseKey}-${Date.now()}`;
            }

            return clientDialogState.draftKey;
        };

        const setClientImageUploadState = (isUploading) => {
            if (clientImageUploadButton) {
                clientImageUploadButton.disabled = isUploading;
                clientImageUploadButton.textContent = isUploading ? "Uploading..." : "Choose File";
            }

            if (clientImageFileInput) {
                clientImageFileInput.disabled = isUploading;

                if (!isUploading) {
                    clientImageFileInput.value = "";
                }
            }
        };

        const uploadClientImage = async (clientKey, file) => {
            const formData = new FormData();
            formData.set("client_key", clientKey);
            formData.set("image", file);

            const uploadResult = await requestClientApi(`${CLIENT_API_ENDPOINT}?action=upload-image`, {
                method: "POST",
                body: formData,
            });
            const publicUrl = String(uploadResult.publicUrl || "").trim();

            if (!publicUrl) {
                throw new Error("The uploaded client image did not return a public URL.");
            }

            return publicUrl;
        };

        const getClientInitials = (name) => {
            const letters = String(name || "")
                .split(/\s+/)
                .map((part) => part.trim().charAt(0))
                .filter(Boolean)
                .slice(0, 3)
                .join("");

            return letters || "LAP";
        };

        const syncClientAdminState = () => {
            if (clientAddButton) {
                clientAddButton.hidden = !isCarouselAdmin();
            }
        };

        const createClientLogo = (client) => {
            const logoWrap = document.createElement("div");
            logoWrap.className = "client-logo-wrap";

            const placeholder = document.createElement("span");
            placeholder.className = "client-logo-placeholder";
            placeholder.textContent = getClientInitials(client.name);

            if (!client.imageSrc) {
                logoWrap.appendChild(placeholder);
                return logoWrap;
            }

            const image = document.createElement("img");
            image.src = client.imageSrc;
            image.alt = `${client.name} client logo`;
            image.loading = "lazy";
            image.addEventListener("error", () => {
                image.remove();

                if (!logoWrap.contains(placeholder)) {
                    logoWrap.appendChild(placeholder);
                }
            }, { once: true });

            logoWrap.appendChild(image);
            return logoWrap;
        };

        const createClientCard = (client) => {
            const card = document.createElement("article");
            card.className = `client-card${client.featured ? " client-card--featured" : ""}`;
            card.dataset.clientId = client.id;

            card.appendChild(createClientLogo(client));

            const copy = document.createElement("div");
            copy.className = "client-card-copy";

            if (client.kicker) {
                const kicker = document.createElement("span");
                kicker.className = "client-kicker";
                kicker.textContent = client.kicker;
                copy.appendChild(kicker);
            }

            const heading = document.createElement("h3");
            heading.textContent = client.name;
            copy.appendChild(heading);

            if (client.description) {
                const description = document.createElement("p");
                description.textContent = client.description;
                copy.appendChild(description);
            }

            card.appendChild(copy);

            if (isCarouselAdmin()) {
                const actions = document.createElement("div");
                actions.className = "client-card-actions";

                const editButton = document.createElement("button");
                editButton.className = "client-card-action";
                editButton.type = "button";
                editButton.dataset.clientAction = "edit";
                editButton.dataset.clientId = client.id;
                editButton.textContent = "Edit Client";

                const deleteButton = document.createElement("button");
                deleteButton.className = "client-card-action client-card-action--danger";
                deleteButton.type = "button";
                deleteButton.dataset.clientAction = "delete";
                deleteButton.dataset.clientId = client.id;
                deleteButton.textContent = "Delete Client";

                actions.append(editButton, deleteButton);
                card.appendChild(actions);
            }

            return card;
        };

        const renderClientGrid = () => {
            if (!clientGrid) {
                return;
            }

            setClientGridLoadingState(!clientItemsLoaded);
            clientGrid.replaceChildren();

            if (!clientItemsLoaded) {
                return;
            }

            if (!clientItems.length) {
                const emptyState = document.createElement("article");
                emptyState.className = "client-empty-state";
                emptyState.innerHTML = `
                                    <h3>No client logos yet</h3>
                                    <p>${isCarouselAdmin()
                        ? "Use Add Client to create the first client logo for this section."
                        : "Client logos will appear here once they are added by an admin."}</p>
                                `;
                clientGrid.appendChild(emptyState);
                return;
            }

            clientItems.forEach((client) => {
                clientGrid.appendChild(createClientCard(client));
            });
        };

        const setClientDialogSaving = (isSaving) => {
            if (clientSave) {
                clientSave.disabled = isSaving;
                clientSave.textContent = isSaving ? "Saving..." : "Save Client";
            }

            if (clientCancel) {
                clientCancel.disabled = isSaving;
            }

            if (clientClose) {
                clientClose.disabled = isSaving;
            }

            Object.values(clientFields).forEach((field) => {
                if (field) {
                    field.disabled = isSaving;
                }
            });

            if (clientImageUploadButton) {
                clientImageUploadButton.disabled = isSaving;
            }

            if (clientImageFileInput) {
                clientImageFileInput.disabled = isSaving;
            }
        };

        const closeClientDialog = ({ restoreFocus = true } = {}) => {
            if (!clientDialog) {
                return;
            }

            if (clientDialog.hasAttribute("open") && typeof clientDialog.close === "function") {
                clientDialog.close();
            } else {
                clientDialog.removeAttribute("open");
            }

            if (restoreFocus && clientDialogState.triggerButton instanceof HTMLElement) {
                clientDialogState.triggerButton.focus();
            }
        };

        const openClientDialog = ({ mode = "add", clientId = "", triggerButton = null } = {}) => {
            if (!clientDialog || !clientForm || !isCarouselAdmin()) {
                return;
            }

            const currentClient = mode === "edit"
                ? clientItems.find((item) => item.id === clientId) || null
                : null;

            clientDialogState.mode = mode;
            clientDialogState.clientId = currentClient?.id || "";
            clientDialogState.triggerButton = triggerButton instanceof HTMLElement ? triggerButton : null;
            clientDialogState.draftKey = currentClient?.id || "";

            if (clientTitle) {
                clientTitle.textContent = currentClient
                    ? `Edit ${currentClient.name}`
                    : "Add Client";
            }

            if (clientFields.name) {
                clientFields.name.value = currentClient?.name || "";
            }

            if (clientFields.kicker) {
                clientFields.kicker.value = currentClient?.kicker || "";
            }

            if (clientFields.description) {
                clientFields.description.value = currentClient?.description || "";
            }

            if (clientFields.imageSrc) {
                clientFields.imageSrc.value = currentClient?.imageSrc || "";
            }

            if (clientFields.featured) {
                clientFields.featured.checked = Boolean(currentClient?.featured);
            }

            setClientDialogSaving(false);
            setClientImageUploadState(false);

            if (typeof clientDialog.showModal === "function") {
                clientDialog.showModal();
            } else {
                clientDialog.setAttribute("open", "open");
            }

            window.requestAnimationFrame(() => {
                clientFields.name?.focus();
                clientFields.name?.select();
            });
        };

        const deleteClient = async (clientId, triggerButton = null) => {
            if (!isCarouselAdmin()) {
                return;
            }

            const currentClient = clientItems.find((item) => item.id === clientId);

            if (!currentClient) {
                return;
            }

            if (!window.confirm(`Delete ${currentClient.name} from Our Clients?`)) {
                return;
            }

            try {
                await deleteClientRecord(clientId);
                clientItems = clientItems.filter((item) => item.id !== clientId);
                clientItemsLoaded = true;
                renderClientGrid();
                syncClientAdminState();
            } catch (error) {
                window.alert(error instanceof Error
                    ? error.message
                    : "Could not delete this client right now.");
                return;
            }

            if (triggerButton instanceof HTMLElement && triggerButton.isConnected) {
                triggerButton.focus();
            } else {
                clientAddButton?.focus();
            }
        };

        const getFeatureCarouselDetails = (slideKey) => {
            const defaults = featureCarouselDefaults[slideKey] || {};
            const storedDetails = featureCarouselRecords[slideKey]?.details || {};
            const fallbackLinkHref = sanitizeFeatureCarouselLinkHref(defaults.linkHref || "") || "#";

            return {
                tag: String(storedDetails.tag || defaults.tag || "").trim(),
                title: String(storedDetails.title || defaults.title || "").trim(),
                description: String(storedDetails.description || defaults.description || "").trim(),
                chips: Array.isArray(storedDetails.chips)
                    ? storedDetails.chips
                    : Array.isArray(defaults.chips)
                        ? defaults.chips
                        : [],
                linkLabel: String(storedDetails.linkLabel || defaults.linkLabel || "").trim(),
                linkHref: sanitizeFeatureCarouselLinkHref(storedDetails.linkHref || defaults.linkHref || "") || fallbackLinkHref,
            };
        };

        const renderFeatureCarouselChips = (container, chips) => {
            if (!container) {
                return;
            }

            const chipValues = (Array.isArray(chips) ? chips : []).filter(Boolean);
            container.replaceChildren();

            chipValues.forEach((chip) => {
                const chipElement = document.createElement("span");
                chipElement.className = "feature-carousel-chip";
                chipElement.textContent = chip;
                container.appendChild(chipElement);
            });

            container.hidden = chipValues.length === 0;
        };

        const applyFeatureCarouselState = () => {
            refreshFeatureImageSlides().forEach((slide) => {
                const key = slide.dataset.featureImageKey || "";
                const media = slide.querySelector(".feature-carousel-media");
                const image = slide.querySelector(".feature-carousel-image");
                const placeholder = slide.querySelector(".feature-carousel-placeholder");
                const imageButton = slide.querySelector("[data-feature-image-action]");
                const tag = slide.querySelector(".feature-tag");
                const title = slide.querySelector("h3");
                const description = slide.querySelector("p");
                const chips = slide.querySelector(".feature-carousel-meta");
                const link = slide.querySelector(".feature-carousel-link");
                const nextImage = String(featureCarouselRecords[key]?.imageUrl || "").trim();
                const nextDetails = getFeatureCarouselDetails(key);

                if (!media || !image || !placeholder || !imageButton) {
                    return;
                }

                if (nextImage) {
                    image.src = nextImage;
                    image.hidden = false;
                    placeholder.hidden = true;
                    media.classList.add("has-image");
                    imageButton.textContent = "Change Image";
                } else {
                    image.removeAttribute("src");
                    image.hidden = true;
                    placeholder.hidden = false;
                    media.classList.remove("has-image");
                    imageButton.textContent = "Add Image";
                }

                if (tag) {
                    tag.textContent = nextDetails.tag;
                }

                if (title) {
                    title.textContent = nextDetails.title;
                }

                if (description) {
                    description.textContent = nextDetails.description;
                }

                renderFeatureCarouselChips(chips, nextDetails.chips);

                if (link) {
                    link.textContent = nextDetails.linkLabel;
                    link.setAttribute("href", sanitizeFeatureCarouselLinkHref(nextDetails.linkHref) || "#");
                }
            });

            updateFeatureCarouselSlideStatuses();
        };

        const loadFeatureCarouselRecords = async () => {
            try {
                const result = await requestFeatureCarousel(`${FEATURE_CAROUSEL_API_ENDPOINT}?action=records`, {
                    method: "GET",
                });
                featureCarouselRecords = normalizeFeatureCarouselRecords(result.records);
                syncFeatureCarouselDynamicSlides();
                applyFeatureCarouselState();
                initializeFeatureCarouselRuntime();
            } catch (error) {
                featureCarouselRecords = {};
                applyFeatureCarouselState();
                initializeFeatureCarouselRuntime();
                console.warn("Could not load landing carousel content from Supabase.", error);
            }

            syncFeatureCarouselAdminState();
            setFeatureCarouselLoadingState(false);
        };

        const syncFeatureCarouselAdminState = () => {
            const admin = isCarouselAdmin();

            refreshFeatureImageSlides().forEach((slide) => {
                const imageButton = slide.querySelector("[data-feature-image-action]");
                const detailButton = slide.querySelector("[data-feature-detail-action]");
                const fileInput = slide.querySelector("[data-feature-image-file]");

                if (imageButton) {
                    imageButton.hidden = !admin;
                }

                if (detailButton) {
                    detailButton.hidden = !admin;
                }

                if (fileInput) {
                    fileInput.hidden = !admin;
                }
            });

            if (featureCarouselAddButton) {
                featureCarouselAddButton.hidden = !admin;
            }
        };

        const setFeatureDetailDialogSaving = (isSaving) => {
            if (featureDetailSave) {
                featureDetailSave.disabled = isSaving;
                featureDetailSave.textContent = isSaving ? "Saving..." : "Save Details";
            }

            if (featureDetailCancel) {
                featureDetailCancel.disabled = isSaving;
            }

            if (featureDetailClose) {
                featureDetailClose.disabled = isSaving;
            }

            Object.values(featureDetailFields).forEach((field) => {
                if (field) {
                    field.disabled = isSaving;
                }
            });
        };

        const closeFeatureDetailDialog = ({ restoreFocus = true } = {}) => {
            if (!featureDetailDialog) {
                return;
            }

            if (featureDetailDialog.hasAttribute("open") && typeof featureDetailDialog.close === "function") {
                featureDetailDialog.close();
            } else {
                featureDetailDialog.removeAttribute("open");
            }

            if (restoreFocus && featureDetailState.triggerButton instanceof HTMLElement) {
                featureDetailState.triggerButton.focus();
            }
        };

        const openFeatureDetailDialog = (slideKey, triggerButton) => {
            if (!featureDetailDialog || !featureDetailForm) {
                return;
            }

            const currentDetails = getFeatureCarouselDetails(slideKey);
            featureDetailState.slideKey = slideKey;
            featureDetailState.triggerButton = triggerButton instanceof HTMLElement ? triggerButton : null;

            if (featureDetailTitle) {
                featureDetailTitle.textContent = `Edit ${toFeatureCarouselSlideName(slideKey)} Details`;
            }

            if (featureDetailFields.tag) {
                featureDetailFields.tag.value = currentDetails.tag;
            }

            if (featureDetailFields.title) {
                featureDetailFields.title.value = currentDetails.title;
            }

            if (featureDetailFields.description) {
                featureDetailFields.description.value = currentDetails.description;
            }

            if (featureDetailFields.chips) {
                featureDetailFields.chips.value = currentDetails.chips.join(", ");
            }

            if (featureDetailFields.linkLabel) {
                featureDetailFields.linkLabel.value = currentDetails.linkLabel;
            }

            if (featureDetailFields.linkHref) {
                featureDetailFields.linkHref.value = currentDetails.linkHref;
            }

            setFeatureDetailDialogSaving(false);

            if (typeof featureDetailDialog.showModal === "function") {
                featureDetailDialog.showModal();
            } else {
                featureDetailDialog.setAttribute("open", "open");
            }

            window.requestAnimationFrame(() => {
                featureDetailFields.title?.focus();
                featureDetailFields.title?.select();
            });
        };

        const saveFeatureCarouselRecord = async (slideKey, recordPatch) => {
            const saveResult = await requestFeatureCarousel(`${FEATURE_CAROUSEL_API_ENDPOINT}?action=save-record`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                },
                body: JSON.stringify({
                    record: {
                        slide_key: slideKey,
                        ...recordPatch,
                    },
                }),
            });

            const savedRecord = saveResult?.record && typeof saveResult.record === "object"
                ? saveResult.record
                : null;

            featureCarouselRecords[slideKey] = {
                imageUrl: String(savedRecord?.image_url || savedRecord?.imageUrl || featureCarouselRecords[slideKey]?.imageUrl || "").trim(),
                details: normalizeFeatureCarouselDetails(savedRecord?.details || featureCarouselRecords[slideKey]?.details || {}),
            };
            ensureFeatureCarouselDefaults(slideKey, featureCarouselRecords[slideKey]?.details || {});
            ensureFeatureCarouselSlide(slideKey, featureCarouselRecords[slideKey]?.details || {});
            applyFeatureCarouselState();
            initializeFeatureCarouselRuntime();
        };

        const uploadFeatureCarouselImage = async (slideKey, file) => {
            const formData = new FormData();
            formData.set("slide_key", slideKey);
            formData.set("image", file);

            const uploadResult = await requestFeatureCarousel(`${FEATURE_CAROUSEL_API_ENDPOINT}?action=upload-image`, {
                method: "POST",
                body: formData,
            });

            const publicUrl = String(uploadResult.publicUrl || "").trim();

            if (!publicUrl) {
                throw new Error("The uploaded carousel image did not return a public URL.");
            }

            await saveFeatureCarouselRecord(slideKey, {
                image_url: publicUrl,
                details: featureCarouselRecords[slideKey]?.details || {},
            });
        };

        const getNextFeatureCarouselSlideKey = () => {
            const existingKeys = new Set([
                ...Object.keys(featureCarouselDefaults),
                ...Object.keys(featureCarouselRecords),
                ...refreshFeatureImageSlides().map((slide) => String(slide.dataset.featureImageKey || "").trim()).filter(Boolean),
            ]);

            let counter = 1;

            while (existingKeys.has(`custom-${String(counter).padStart(2, "0")}`)) {
                counter += 1;
            }

            return `custom-${String(counter).padStart(2, "0")}`;
        };

        const bindFeatureCarouselSlide = (slide) => {
            if (!slide || slide.dataset.featureCarouselBound === "true") {
                return;
            }

            const key = slide.dataset.featureImageKey || "";
            const actionButton = slide.querySelector("[data-feature-image-action]");
            const detailButton = slide.querySelector("[data-feature-detail-action]");
            const fileInput = slide.querySelector("[data-feature-image-file]");

            if (!key || !actionButton || !detailButton || !fileInput) {
                return;
            }

            slide.dataset.featureCarouselBound = "true";

            actionButton.addEventListener("click", () => {
                if (!isCarouselAdmin()) {
                    return;
                }

                fileInput.click();
            });

            fileInput.addEventListener("change", async () => {
                const selectedFile = fileInput.files?.[0];

                if (!selectedFile) {
                    return;
                }

                const originalLabel = actionButton.textContent;
                actionButton.disabled = true;
                actionButton.textContent = "Uploading...";
                detailButton.disabled = true;

                try {
                    await uploadFeatureCarouselImage(key, selectedFile);
                } catch (error) {
                    const message = error instanceof Error
                        ? error.message
                        : "Could not upload this carousel image right now.";
                    window.alert(message);
                } finally {
                    actionButton.disabled = false;
                    detailButton.disabled = false;
                    actionButton.textContent = String(featureCarouselRecords[key]?.imageUrl || "").trim()
                        ? "Change Image"
                        : originalLabel;
                    fileInput.value = "";
                }
            });

            detailButton.addEventListener("click", async () => {
                if (!isCarouselAdmin()) {
                    return;
                }

                openFeatureDetailDialog(key, detailButton);
            });
        };

        const addFeatureCarouselSlot = async () => {
            if (!isCarouselAdmin()) {
                return;
            }

            const slideKey = getNextFeatureCarouselSlideKey();
            const defaultDetails = buildFeatureCarouselDefaultDetails(slideKey);
            const originalLabel = featureCarouselAddButton?.textContent || "Add Carousel";

            ensureFeatureCarouselDefaults(slideKey, defaultDetails);

            if (featureCarouselAddButton) {
                featureCarouselAddButton.disabled = true;
                featureCarouselAddButton.textContent = "Adding...";
            }

            try {
                await saveFeatureCarouselRecord(slideKey, {
                    details: defaultDetails,
                });

                const newSlide = ensureFeatureCarouselSlide(slideKey, defaultDetails);
                bindFeatureCarouselSlide(newSlide);
                syncFeatureCarouselAdminState();
                applyFeatureCarouselState();
                initializeFeatureCarouselRuntime();

                const slideIndex = refreshFeatureImageSlides().findIndex((slide) => slide.dataset.featureImageKey === slideKey);

                if (slideIndex >= 0) {
                    featureCarouselState.goTo?.(slideIndex);
                    featureCarouselState.restartAutoplay?.();
                }

                openFeatureDetailDialog(slideKey, featureCarouselAddButton);
            } catch (error) {
                const message = error instanceof Error
                    ? error.message
                    : "Could not add another carousel slot right now.";
                window.alert(message);
            } finally {
                if (featureCarouselAddButton) {
                    featureCarouselAddButton.disabled = false;
                    featureCarouselAddButton.textContent = originalLabel;
                }
            }
        };

        refreshFeatureImageSlides().forEach((slide) => {
            bindFeatureCarouselSlide(slide);
        });

        featureDetailClose?.addEventListener("click", () => {
            closeFeatureDetailDialog();
        });

        featureDetailCancel?.addEventListener("click", () => {
            closeFeatureDetailDialog();
        });

        featureCarouselAddButton?.addEventListener("click", () => {
            void addFeatureCarouselSlot();
        });

        featureDetailDialog?.addEventListener("click", (event) => {
            if (event.target === featureDetailDialog) {
                closeFeatureDetailDialog();
            }
        });

        featureDetailDialog?.addEventListener("cancel", (event) => {
            event.preventDefault();
            closeFeatureDetailDialog();
        });

        featureDetailDialog?.addEventListener("close", () => {
            featureDetailState.slideKey = "";
            featureDetailState.triggerButton = null;
            featureDetailForm?.reset();
            setFeatureDetailDialogSaving(false);
        });

        featureDetailForm?.addEventListener("submit", async (event) => {
            event.preventDefault();

            const slideKey = featureDetailState.slideKey;

            if (!slideKey) {
                closeFeatureDetailDialog({ restoreFocus: false });
                return;
            }

            const nextDetails = normalizeFeatureCarouselDetails({
                tag: featureDetailFields.tag?.value || "",
                title: featureDetailFields.title?.value || "",
                description: featureDetailFields.description?.value || "",
                chips: String(featureDetailFields.chips?.value || "").split(","),
                linkLabel: featureDetailFields.linkLabel?.value || "",
                linkHref: featureDetailFields.linkHref?.value || "",
            });

            setFeatureDetailDialogSaving(true);

            try {
                await saveFeatureCarouselRecord(slideKey, {
                    details: nextDetails,
                    image_url: featureCarouselRecords[slideKey]?.imageUrl || "",
                });
                closeFeatureDetailDialog();
            } catch (error) {
                const message = error instanceof Error
                    ? error.message
                    : "Could not save the carousel details right now.";
                window.alert(message);
            } finally {
                setFeatureDetailDialogSaving(false);
            }
        });

        partnerAddButton?.addEventListener("click", () => {
            openPartnerDialog({
                mode: "add",
                triggerButton: partnerAddButton,
            });
        });

        partnerImageUploadButton?.addEventListener("click", () => {
            if (!isCarouselAdmin() || !partnerImageFileInput || partnerImageUploadButton.disabled) {
                return;
            }

            partnerImageFileInput.click();
        });

        partnerImageFileInput?.addEventListener("change", async () => {
            const selectedFile = partnerImageFileInput.files?.[0];

            if (!selectedFile) {
                return;
            }

            const uploadKey = ensurePartnerDraftKey();
            setPartnerImageUploadState(true);

            try {
                const publicUrl = await uploadPartnerImage(uploadKey, selectedFile);

                if (partnerFields.imageSrc) {
                    partnerFields.imageSrc.value = publicUrl;
                }
            } catch (error) {
                window.alert(error instanceof Error
                    ? error.message
                    : "Could not upload this partner logo right now.");
            } finally {
                setPartnerImageUploadState(false);
            }
        });

        partnerGrid?.addEventListener("click", (event) => {
            const actionButton = event.target instanceof Element
                ? event.target.closest("[data-partner-action]")
                : null;

            if (!(actionButton instanceof HTMLButtonElement) || !isCarouselAdmin()) {
                return;
            }

            const partnerId = String(actionButton.dataset.partnerId || "").trim();
            const action = String(actionButton.dataset.partnerAction || "").trim();

            if (!partnerId) {
                return;
            }

            if (action === "edit") {
                openPartnerDialog({
                    mode: "edit",
                    partnerId,
                    triggerButton: actionButton,
                });
            }

            if (action === "delete") {
                void deletePartner(partnerId, actionButton);
            }
        });

        partnerClose?.addEventListener("click", () => {
            closePartnerDialog();
        });

        partnerCancel?.addEventListener("click", () => {
            closePartnerDialog();
        });

        partnerDialog?.addEventListener("click", (event) => {
            if (event.target === partnerDialog) {
                closePartnerDialog();
            }
        });

        partnerDialog?.addEventListener("cancel", (event) => {
            event.preventDefault();
            closePartnerDialog();
        });

        partnerDialog?.addEventListener("close", () => {
            partnerDialogState.mode = "add";
            partnerDialogState.partnerId = "";
            partnerDialogState.triggerButton = null;
            partnerDialogState.draftKey = "";
            partnerForm?.reset();
            setPartnerDialogSaving(false);
            setPartnerImageUploadState(false);
        });

        partnerForm?.addEventListener("submit", async (event) => {
            event.preventDefault();

            if (!isCarouselAdmin()) {
                closePartnerDialog({ restoreFocus: false });
                return;
            }

            const name = String(partnerFields.name?.value || "").trim();

            if (!name) {
                window.alert("Partner name is required.");
                partnerFields.name?.focus();
                return;
            }

            const nextPartner = normalizePartnerItem({
                id: partnerDialogState.mode === "edit"
                    ? partnerDialogState.partnerId
                    : ensurePartnerDraftKey(),
                name,
                kicker: partnerFields.kicker?.value || "",
                description: partnerFields.description?.value || "",
                imageSrc: partnerFields.imageSrc?.value || "",
                featured: Boolean(partnerFields.featured?.checked),
            });

            if (!nextPartner) {
                return;
            }

            setPartnerDialogSaving(true);

            try {
                const currentIndex = partnerItems.findIndex((item) => item.id === partnerDialogState.partnerId);
                const sortOrder = partnerDialogState.mode === "edit" && currentIndex >= 0
                    ? partnerItems[currentIndex].sortOrder
                    : (partnerItems.reduce((highestOrder, item) => Math.max(highestOrder, item.sortOrder), 0) + 10);
                const savedPartner = await savePartnerRecord({
                    ...nextPartner,
                    sortOrder,
                }, currentIndex >= 0 ? currentIndex : partnerItems.length);

                partnerItems = partnerDialogState.mode === "edit"
                    ? partnerItems.map((item) => item.id === partnerDialogState.partnerId ? savedPartner : item)
                    : [...partnerItems, savedPartner];

                partnerItems = partnerItems
                    .slice()
                    .sort((first, second) => {
                        if (first.sortOrder !== second.sortOrder) {
                            return first.sortOrder - second.sortOrder;
                        }

                        return first.id.localeCompare(second.id);
                    });

                partnerItemsLoaded = true;
                renderPartnerGrid();
                syncPartnerAdminState();
                closePartnerDialog();
            } catch (error) {
                window.alert(error instanceof Error
                    ? error.message
                    : "Could not save this partner right now.");
            } finally {
                setPartnerDialogSaving(false);
            }
        });

        clientAddButton?.addEventListener("click", () => {
            openClientDialog({
                mode: "add",
                triggerButton: clientAddButton,
            });
        });

        clientImageUploadButton?.addEventListener("click", () => {
            if (!isCarouselAdmin() || !clientImageFileInput || clientImageUploadButton.disabled) {
                return;
            }

            clientImageFileInput.click();
        });

        clientImageFileInput?.addEventListener("change", async () => {
            const selectedFile = clientImageFileInput.files?.[0];

            if (!selectedFile) {
                return;
            }

            const uploadKey = ensureClientDraftKey();
            setClientImageUploadState(true);

            try {
                const publicUrl = await uploadClientImage(uploadKey, selectedFile);

                if (clientFields.imageSrc) {
                    clientFields.imageSrc.value = publicUrl;
                }
            } catch (error) {
                window.alert(error instanceof Error
                    ? error.message
                    : "Could not upload this client logo right now.");
            } finally {
                setClientImageUploadState(false);
            }
        });

        clientGrid?.addEventListener("click", (event) => {
            const actionButton = event.target instanceof Element
                ? event.target.closest("[data-client-action]")
                : null;

            if (!(actionButton instanceof HTMLButtonElement) || !isCarouselAdmin()) {
                return;
            }

            const clientId = String(actionButton.dataset.clientId || "").trim();
            const action = String(actionButton.dataset.clientAction || "").trim();

            if (!clientId) {
                return;
            }

            if (action === "edit") {
                openClientDialog({
                    mode: "edit",
                    clientId,
                    triggerButton: actionButton,
                });
            }

            if (action === "delete") {
                void deleteClient(clientId, actionButton);
            }
        });

        clientClose?.addEventListener("click", () => {
            closeClientDialog();
        });

        clientCancel?.addEventListener("click", () => {
            closeClientDialog();
        });

        clientDialog?.addEventListener("click", (event) => {
            if (event.target === clientDialog) {
                closeClientDialog();
            }
        });

        clientDialog?.addEventListener("cancel", (event) => {
            event.preventDefault();
            closeClientDialog();
        });

        clientDialog?.addEventListener("close", () => {
            clientDialogState.mode = "add";
            clientDialogState.clientId = "";
            clientDialogState.triggerButton = null;
            clientDialogState.draftKey = "";
            clientForm?.reset();
            setClientDialogSaving(false);
            setClientImageUploadState(false);
        });

        clientForm?.addEventListener("submit", async (event) => {
            event.preventDefault();

            if (!isCarouselAdmin()) {
                closeClientDialog({ restoreFocus: false });
                return;
            }

            const name = String(clientFields.name?.value || "").trim();

            if (!name) {
                window.alert("Client name is required.");
                clientFields.name?.focus();
                return;
            }

            const nextClient = normalizeClientItem({
                id: clientDialogState.mode === "edit"
                    ? clientDialogState.clientId
                    : ensureClientDraftKey(),
                name,
                kicker: clientFields.kicker?.value || "",
                description: clientFields.description?.value || "",
                imageSrc: clientFields.imageSrc?.value || "",
                featured: Boolean(clientFields.featured?.checked),
            });

            if (!nextClient) {
                return;
            }

            setClientDialogSaving(true);

            try {
                const currentIndex = clientItems.findIndex((item) => item.id === clientDialogState.clientId);
                const sortOrder = clientDialogState.mode === "edit" && currentIndex >= 0
                    ? clientItems[currentIndex].sortOrder
                    : (clientItems.reduce((highestOrder, item) => Math.max(highestOrder, item.sortOrder), 0) + 10);
                const savedClient = await saveClientRecord({
                    ...nextClient,
                    sortOrder,
                }, currentIndex >= 0 ? currentIndex : clientItems.length);

                clientItems = clientDialogState.mode === "edit"
                    ? clientItems.map((item) => item.id === clientDialogState.clientId ? savedClient : item)
                    : [...clientItems, savedClient];

                clientItems = clientItems
                    .slice()
                    .sort((first, second) => {
                        if (first.sortOrder !== second.sortOrder) {
                            return first.sortOrder - second.sortOrder;
                        }

                        return first.id.localeCompare(second.id);
                    });

                clientItemsLoaded = true;
                renderClientGrid();
                syncClientAdminState();
                closeClientDialog();
            } catch (error) {
                window.alert(error instanceof Error
                    ? error.message
                    : "Could not save this client right now.");
            } finally {
                setClientDialogSaving(false);
            }
        });

        window.addEventListener("lapit:auth-state", () => {
            syncFeatureCarouselAdminState();
            renderPartnerGrid();
            syncPartnerAdminState();
            renderClientGrid();
            syncClientAdminState();
        });

        renderPartnerGrid();
        syncPartnerAdminState();
        void loadPartnerRecords();
        renderClientGrid();
        syncClientAdminState();
        void loadClientRecords();
        syncFeatureCarouselAdminState();
        void loadFeatureCarouselRecords();

        const stopFeatureCarouselAutoplay = () => {
            if (featureCarouselState.autoplayTimer) {
                window.cancelAnimationFrame(featureCarouselState.autoplayTimer);
                featureCarouselState.autoplayTimer = 0;
            }

            featureCarouselState.lastFrameTime = 0;
        };

        const initializeFeatureCarouselRuntime = () => {
            if (!featureCarousel || !featureCarouselTrack || !featureCarouselDots || !featureCarouselStatusText || !featureCarouselWindow) {
                return;
            }

            stopFeatureCarouselAutoplay();

            if (featureCarouselState.flipTimer) {
                window.clearTimeout(featureCarouselState.flipTimer);
                featureCarouselState.flipTimer = 0;
            }

            const { sourceSlides: slides, afterClones } = buildFeatureCarouselLoop();

            if (!slides.length) {
                return;
            }

            const speedPxPerSecond = Number(featureCarousel.dataset.speed || 28);
            const calculateSlideOffset = (slide) => slide.offsetLeft + (slide.offsetWidth / 2) - (featureCarouselWindow.clientWidth / 2);
            const normalizeOffset = (value) => {
                if (featureCarouselState.originalSpan <= 0) {
                    return value;
                }

                let nextValue = value;
                const loopEnd = featureCarouselState.loopStart + featureCarouselState.originalSpan;

                while (nextValue < featureCarouselState.loopStart) {
                    nextValue += featureCarouselState.originalSpan;
                }

                while (nextValue >= loopEnd) {
                    nextValue -= featureCarouselState.originalSpan;
                }

                return nextValue;
            };
            const getActiveTrackSlide = (trackSlides) => {
                const visibleCenter = featureCarouselState.offset + (featureCarouselWindow.clientWidth / 2);
                let closestSlide = trackSlides[0] || null;
                let closestDistance = Number.POSITIVE_INFINITY;

                trackSlides.forEach((slide) => {
                    const slideCenter = slide.offsetLeft + (slide.offsetWidth / 2);
                    const distance = Math.abs(slideCenter - visibleCenter);

                    if (distance < closestDistance) {
                        closestDistance = distance;
                        closestSlide = slide;
                    }
                });

                return closestSlide;
            };
            const findSlideOccurrence = (targetIndex, direction = 0) => {
                const wrappedIndex = ((targetIndex % slides.length) + slides.length) % slides.length;
                const visibleCenter = featureCarouselState.offset + (featureCarouselWindow.clientWidth / 2);
                const matchingSlides = getFeatureCarouselTrackSlides().filter((slide) => Number(slide.dataset.featureCarouselSourceIndex || -1) === wrappedIndex);

                if (!matchingSlides.length) {
                    return null;
                }

                if (direction === 0) {
                    return matchingSlides.reduce((closestSlide, slide) => {
                        const currentDistance = Math.abs((closestSlide.offsetLeft + (closestSlide.offsetWidth / 2)) - visibleCenter);
                        const nextDistance = Math.abs((slide.offsetLeft + (slide.offsetWidth / 2)) - visibleCenter);
                        return nextDistance < currentDistance ? slide : closestSlide;
                    });
                }

                const directionalSlides = matchingSlides
                    .map((slide) => ({
                        slide,
                        delta: (slide.offsetLeft + (slide.offsetWidth / 2)) - visibleCenter,
                    }))
                    .filter((entry) => direction > 0 ? entry.delta > 1 : entry.delta < -1)
                    .sort((first, second) => direction > 0 ? first.delta - second.delta : second.delta - first.delta);

                if (directionalSlides.length) {
                    return directionalSlides[0].slide;
                }

                return matchingSlides[0];
            };

            const updateCarousel = () => {
                const currentSlides = refreshFeatureImageSlides();
                const trackSlides = getFeatureCarouselTrackSlides();

                if (!currentSlides.length || !trackSlides.length) {
                    return;
                }

                if (featureCarouselState.activeIndex >= currentSlides.length) {
                    featureCarouselState.activeIndex = Math.max(currentSlides.length - 1, 0);
                }

                featureCarouselState.offset = currentSlides.length > 1
                    ? normalizeOffset(featureCarouselState.offset)
                    : calculateSlideOffset(currentSlides[0]);

                featureCarouselTrack.style.transform = `translate3d(${-Math.round(featureCarouselState.offset)}px, 0, 0)`;

                const activeSlide = getActiveTrackSlide(trackSlides);
                const activeTrackIndex = activeSlide ? trackSlides.indexOf(activeSlide) : -1;
                const activeSourceIndex = activeSlide
                    ? Number(activeSlide.dataset.featureCarouselSourceIndex || 0)
                    : 0;

                featureCarouselState.activeIndex = Math.min(Math.max(activeSourceIndex, 0), currentSlides.length - 1);
                featureCarouselStatusText.textContent = `${featureCarouselState.activeIndex + 1} / ${currentSlides.length}`;

                trackSlides.forEach((slide, slideIndex) => {
                    slide.classList.toggle("is-active", slideIndex === activeTrackIndex);
                    slide.classList.toggle("is-near", slideIndex === activeTrackIndex - 1 || slideIndex === activeTrackIndex + 1);
                });

                if (activeSlide && !prefersReducedMotion && featureCarouselState.lastAnimatedIndex !== -1 && featureCarouselState.activeIndex !== featureCarouselState.lastAnimatedIndex) {
                    if (featureCarouselState.flipTimer) {
                        window.clearTimeout(featureCarouselState.flipTimer);
                        featureCarouselState.flipTimer = 0;
                    }

                    trackSlides.forEach((slide) => {
                        slide.classList.remove("is-flipping");
                    });

                    activeSlide.classList.remove("is-flipping");
                    void activeSlide.offsetWidth;
                    activeSlide.classList.add("is-flipping");

                    featureCarouselState.flipTimer = window.setTimeout(() => {
                        activeSlide.classList.remove("is-flipping");
                        featureCarouselState.flipTimer = 0;
                    }, 760);
                }

                featureCarouselState.lastAnimatedIndex = featureCarouselState.activeIndex;

                Array.from(featureCarouselDots.children).forEach((dot, dotIndex) => {
                    const active = dotIndex === featureCarouselState.activeIndex;
                    dot.classList.toggle("is-active", active);
                    dot.setAttribute("aria-current", active ? "true" : "false");
                });
            };

            const goTo = (nextIndex) => {
                if (!slides.length) {
                    return;
                }

                const occurrence = findSlideOccurrence(nextIndex, 0);

                if (!occurrence) {
                    return;
                }

                featureCarouselState.offset = normalizeOffset(calculateSlideOffset(occurrence));
                updateCarousel();
            };

            const next = () => {
                const occurrence = findSlideOccurrence(featureCarouselState.activeIndex + 1, 1);

                if (!occurrence) {
                    return;
                }

                featureCarouselState.offset = normalizeOffset(calculateSlideOffset(occurrence));
                updateCarousel();
            };
            const prev = () => {
                const occurrence = findSlideOccurrence(featureCarouselState.activeIndex - 1, -1);

                if (!occurrence) {
                    return;
                }

                featureCarouselState.offset = normalizeOffset(calculateSlideOffset(occurrence));
                updateCarousel();
            };
            const animateCarousel = (timestamp) => {
                if (!slides.length || slides.length < 2) {
                    featureCarouselState.autoplayTimer = 0;
                    return;
                }

                if (!featureCarouselState.lastFrameTime) {
                    featureCarouselState.lastFrameTime = timestamp;
                }

                const deltaSeconds = Math.max(timestamp - featureCarouselState.lastFrameTime, 0) / 1000;
                featureCarouselState.lastFrameTime = timestamp;
                featureCarouselState.offset = normalizeOffset(featureCarouselState.offset + (speedPxPerSecond * deltaSeconds));
                updateCarousel();
                featureCarouselState.autoplayTimer = window.requestAnimationFrame(animateCarousel);
            };

            const startAutoplay = () => {
                if (prefersReducedMotion || slides.length < 2 || featureCarouselState.autoplayTimer) {
                    return;
                }

                featureCarouselState.lastFrameTime = 0;
                featureCarouselState.autoplayTimer = window.requestAnimationFrame(animateCarousel);
            };

            const restartAutoplay = () => {
                stopFeatureCarouselAutoplay();
                startAutoplay();
            };

            featureCarouselState.goTo = goTo;
            featureCarouselState.next = next;
            featureCarouselState.prev = prev;
            featureCarouselState.restartAutoplay = restartAutoplay;
            featureCarouselState.update = updateCarousel;

            featureCarouselDots.replaceChildren();

            slides.forEach((slide, slideIndex) => {
                const dot = document.createElement("button");
                dot.type = "button";
                dot.className = "feature-carousel-dot";
                dot.setAttribute("aria-label", `Show slide ${slideIndex + 1}`);
                dot.addEventListener("click", () => {
                    goTo(slideIndex);
                    restartAutoplay();
                });
                featureCarouselDots.appendChild(dot);
            });

            featureCarouselState.originalSpan = afterClones[0]
                ? afterClones[0].offsetLeft - slides[0].offsetLeft
                : 0;
            featureCarouselState.loopStart = calculateSlideOffset(slides[0]);
            featureCarouselState.offset = normalizeOffset(calculateSlideOffset(
                slides[Math.min(featureCarouselState.activeIndex, slides.length - 1)],
            ));
            featureCarouselState.lastAnimatedIndex = Math.min(featureCarouselState.activeIndex, slides.length - 1);

            if (!featureCarouselState.bound) {
                featureCarouselWindow.addEventListener("keydown", (event) => {
                    if (event.key === "ArrowRight") {
                        event.preventDefault();
                        featureCarouselState.next?.();
                        featureCarouselState.restartAutoplay?.();
                    }

                    if (event.key === "ArrowLeft") {
                        event.preventDefault();
                        featureCarouselState.prev?.();
                        featureCarouselState.restartAutoplay?.();
                    }
                });

                featureCarouselWindow.addEventListener("touchstart", (event) => {
                    featureCarouselState.touchStartX = event.changedTouches[0].clientX;
                    stopFeatureCarouselAutoplay();
                }, { passive: true });

                featureCarouselWindow.addEventListener("touchend", (event) => {
                    const touchEndX = event.changedTouches[0].clientX;
                    const deltaX = touchEndX - featureCarouselState.touchStartX;

                    if (Math.abs(deltaX) < 40) {
                        featureCarouselState.restartAutoplay?.();
                        return;
                    }

                    if (deltaX < 0) {
                        featureCarouselState.next?.();
                    } else {
                        featureCarouselState.prev?.();
                    }

                    featureCarouselState.restartAutoplay?.();
                }, { passive: true });

                featureCarousel.addEventListener("mouseenter", () => {
                    stopFeatureCarouselAutoplay();
                });

                featureCarousel.addEventListener("mouseleave", () => {
                    startAutoplay();
                });

                featureCarousel.addEventListener("focusin", () => {
                    stopFeatureCarouselAutoplay();
                });

                featureCarousel.addEventListener("focusout", (event) => {
                    const nextFocusedElement = event.relatedTarget instanceof Node ? event.relatedTarget : null;

                    if (!nextFocusedElement || !featureCarousel.contains(nextFocusedElement)) {
                        startAutoplay();
                    }
                });

                window.addEventListener("resize", () => {
                    if (featureCarouselState.resizeFrame) {
                        window.cancelAnimationFrame(featureCarouselState.resizeFrame);
                    }

                    featureCarouselState.resizeFrame = window.requestAnimationFrame(() => {
                        featureCarouselState.resizeFrame = 0;
                        initializeFeatureCarouselRuntime();
                    });
                });

                featureCarouselState.bound = true;
            }

            updateCarousel();
            stopFeatureCarouselAutoplay();
            startAutoplay();
        };

        if (prefersReducedMotion || !("IntersectionObserver" in window)) {
            revealItems.forEach((item) => item.classList.add("visible"));
        } else {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("visible");
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.2
            });

            revealItems.forEach((item, index) => {
                item.style.transitionDelay = `${Math.min(index * 0.06, 0.32)}s`;
                observer.observe(item);
            });
        }

        if (typedWord) {
            const words = typedWord.dataset.words.split("|").map((word) => word.trim()).filter(Boolean);

            if (prefersReducedMotion || words.length < 2) {
                typedWord.textContent = words[0] || typedWord.textContent;
            } else {
                let wordIndex = 0;
                let charIndex = 0;
                let deleting = false;

                typedWord.textContent = "";

                const runTypeCycle = () => {
                    const currentWord = words[wordIndex];

                    if (!deleting) {
                        charIndex += 1;
                        typedWord.textContent = currentWord.slice(0, charIndex);

                        if (charIndex === currentWord.length) {
                            deleting = true;
                            window.setTimeout(runTypeCycle, 1200);
                            return;
                        }

                        window.setTimeout(runTypeCycle, 95);
                        return;
                    }

                    charIndex -= 1;
                    typedWord.textContent = currentWord.slice(0, charIndex);

                    if (charIndex === 0) {
                        deleting = false;
                        wordIndex = (wordIndex + 1) % words.length;
                        window.setTimeout(runTypeCycle, 180);
                        return;
                    }

                    window.setTimeout(runTypeCycle, 55);
                };

                window.setTimeout(runTypeCycle, 650);
            }
        }

        if (parallaxItems.length && !prefersReducedMotion) {
            let parallaxTicking = false;

            const updateParallax = () => {
                const scrollY = window.scrollY;

                parallaxItems.forEach((item) => {
                    const speed = Number(item.dataset.parallax || 0.12);
                    item.style.transform = `translate3d(0, ${scrollY * speed}px, 0)`;
                });

                parallaxTicking = false;
            };

            updateParallax();

            window.addEventListener("scroll", () => {
                if (!parallaxTicking) {
                    window.requestAnimationFrame(updateParallax);
                    parallaxTicking = true;
                }
            }, { passive: true });
        }

        if (tiltItems.length && !prefersReducedMotion) {
            tiltItems.forEach((item) => {
                const resetTilt = () => {
                    item.style.transform = "perspective(1400px) rotateX(0deg) rotateY(0deg)";
                    item.style.boxShadow = "0 28px 60px rgba(3, 15, 29, 0.35)";
                };

                item.addEventListener("pointermove", (event) => {
                    const rect = item.getBoundingClientRect();
                    const x = (event.clientX - rect.left) / rect.width;
                    const y = (event.clientY - rect.top) / rect.height;
                    const rotateY = (x - 0.5) * 18;
                    const rotateX = (0.5 - y) * 18;

                    item.style.transform = `perspective(1400px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
                    item.style.boxShadow = "0 34px 74px rgba(3, 15, 29, 0.44)";
                });

                item.addEventListener("pointerleave", resetTilt);
                item.addEventListener("pointercancel", resetTilt);
                resetTilt();
            });
        }
    </script>
</body>
</html>
