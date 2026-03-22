<?php require __DIR__ . '/site-bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAP IT PMS | Property and Front Desk Management</title>
    <meta name="description" content="LAP IT PMS for hotels, motels, inns, and lodging properties with reservations, room status, front desk billing, housekeeping flow, and operational reporting.">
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
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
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
    <link rel="stylesheet" href="product-display.css?v=20260321b">
</head>
<body>
    <?php include __DIR__ . '/partials/site-header.php'; ?>


    <main id="top">
        <section class="hero">
            <div class="shell shell-hero hero-surface">
                <div class="hero-orb hero-orb-a" data-parallax="0.18" aria-hidden="true"></div>
                <div class="hero-orb hero-orb-b" data-parallax="0.11" aria-hidden="true"></div>
                <div class="hero-orb hero-orb-c" data-parallax="0.22" aria-hidden="true"></div>
                <span class="hero-particle hero-particle-a" style="--float-delay:0s; --float-duration:6.2s;" aria-hidden="true">ROOM</span>
                <span class="hero-particle hero-particle-b" style="--float-delay:0.8s; --float-duration:7.4s;" aria-hidden="true">PMS</span>
                <span class="hero-particle hero-particle-c" style="--float-delay:1.3s; --float-duration:6.8s;" aria-hidden="true">BOOK</span>
                <span class="hero-particle hero-particle-d" style="--float-delay:0.5s; --float-duration:7.8s;" aria-hidden="true">DESK</span>

                <div class="hero-grid">
                    <div class="hero-copy reveal reveal-left">
                        <div class="eyebrow">Property Management Systems</div>
                        <h1>
                            <span class="hero-line">Front desk control for</span>
                            <span class="hero-line hero-line-typed">
                                <span class="typed-cluster">
                                    <span class="typed-sizer" aria-hidden="true">HOTEL FRONT DESK FLOW</span>
                                    <span class="typed-live">
                                        <span class="typed-word" data-words="HOTEL FRONT DESK FLOW|ROOM INVENTORY|GUEST CHECK-IN|HOUSEKEEPING STATUS">properties</span>
                                        <span class="typed-caret" aria-hidden="true"></span>
                                    </span>
                                </span>
                            </span>
                            <span class="hero-line">that need room visibility.</span>
                        </h1>
                        <p>
                            LAP IT PMS gives lodging teams one place to manage reservations, room status, check-in and
                            check-out, billing, and operational oversight without stitching together separate tools.
                        </p>
                        <div class="hero-tech-list">
                            <span>Reservations</span>
                            <span>Room status</span>
                            <span>Front desk billing</span>
                            <span>Occupancy reports</span>
                        </div>
                        <div class="hero-actions">
                            <a class="button primary" href="#contact">Request PMS Walkthrough</a>
                            <a class="button secondary" href="#features">Explore Modules</a>
                        </div>
                        <div class="hero-metrics">
                            <div class="metric">
                                <strong>Faster Check-In</strong>
                                <span>Reduce front desk bottlenecks during busy arrival windows</span>
                            </div>
                            <div class="metric">
                                <strong>Live Room Status</strong>
                                <span>Keep availability and housekeeping updates closer to real time</span>
                            </div>
                            <div class="metric">
                                <strong>Property-Ready</strong>
                                <span>Support motel, hotel, inn, or multi-property workflows with one system</span>
                            </div>
                        </div>
                    </div>

                    <div class="hero-panel reveal reveal-right">
                        <div class="dashboard" data-tilt>
                            <div class="floating-panel one">
                                Front Desk
                                <strong>Checked in</strong>
                            </div>
                            <div class="floating-panel two">
                                Housekeeping
                                <strong>Status updated</strong>
                            </div>

                            <div class="dashboard-top">
                                <div>
                                    <strong style="font-size: 1.2rem;">Property Flow Snapshot</strong>
                                    <div style="color: rgba(231, 248, 255, 0.72); margin-top: 6px;">Reservations, room turnover, and front desk billing aligned in one control layer</div>
                                </div>
                                <div class="chip">Rooms Active</div>
                            </div>

                            <div class="code-window" aria-label="Property management deployment preview">
                                <div class="code-window-head">
                                    <div class="code-dots" aria-hidden="true">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </div>
                                    <div class="code-window-label">lapit-pms.ts</div>
                                </div>
                                <div class="code-window-body">
                                    <div class="code-line" style="--line-delay:0.18s;"><span class="code-comment">// LAP IT PMS deployment outline</span></div>
                                    <div class="code-line" style="--line-delay:0.30s;"><span class="code-key">const</span> property = <span class="code-accent">"Main Lodge"</span>;</div>
                                    <div class="code-line" style="--line-delay:0.42s;"><span class="code-key">const</span> deskStatus = <span class="code-accent">"active"</span>;</div>
                                    <div class="code-line" style="--line-delay:0.54s;"><span class="code-key">await</span> syncReservations();</div>
                                    <div class="code-line" style="--line-delay:0.66s;"><span class="code-key">await</span> updateRoomStatus();</div>
                                    <div class="code-line" style="--line-delay:0.78s;">launch(<span class="code-accent">property</span>, deskStatus);</div>
                                </div>
                            </div>

                            <div class="dashboard-grid">
                                <div class="card">
                                    <strong style="font-size: 1.05rem;">Desk Readiness</strong>
                                    <div class="graph" aria-hidden="true">
                                        <div class="bar" style="height: 44%;"></div>
                                        <div class="bar" style="height: 58%;"></div>
                                        <div class="bar" style="height: 73%;"></div>
                                        <div class="bar" style="height: 79%;"></div>
                                        <div class="bar" style="height: 91%;"></div>
                                        <div class="bar" style="height: 100%;"></div>
                                    </div>
                                </div>
                                <div class="mini-stack">
                                    <div class="card">
                                        <strong style="font-size: 1.05rem;">Property Mix</strong>
                                        <div class="signal">
                                            <div class="signal-row"><span>Reservations</span><span>95%</span></div>
                                            <div class="signal-row"><span>Room Status</span><span>93%</span></div>
                                            <div class="signal-row"><span>Desk Billing</span><span>96%</span></div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <strong style="font-size: 1.05rem;">Modules</strong>
                                        <div class="badge-grid">
                                            <div class="badge">Rooms</div>
                                            <div class="badge">Desk</div>
                                            <div class="badge">Billing</div>
                                            <div class="badge">Reports</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="shell reveal" aria-label="Property management industries">
            <div class="logo-strip">
                <div class="logo">MOTELS</div>
                <div class="logo">HOTELS</div>
                <div class="logo">INNS</div>
                <div class="logo">APARTELLES</div>
                <div class="logo">RESORTS</div>
            </div>
        </section>

        <section id="features">
            <div class="shell">
                <div class="section-title reveal">
                    <h2>Built for reservation flow, front desk speed, and room visibility.</h2>
                    <p>
                        The lapsolinc property pages were focused on hospitality operations. This version translates that
                        into a stronger PMS story for booking flow, room control, and daily guest handling.
                    </p>
                </div>

                <div class="feature-grid">
                    <article class="feature-card tall highlight reveal">
                        <span class="feature-tag">Front Desk Flow</span>
                        <h3>Reservations, check-in, billing, and room turnover stay connected.</h3>
                        <p>
                            The PMS experience is strongest when the front desk sees bookings, occupancy, and guest
                            account status without jumping between separate tools or paper logs.
                        </p>
                        <div class="terminal" aria-label="PMS workflow preview">
                            <div class="terminal-head">
                                <span style="background:#ff6a5a;"></span>
                                <span style="background:#ffbe3b;"></span>
                                <span style="background:#22d27f;"></span>
                            </div>
                            <pre>> open front-desk shift
> confirm booking + assign room
> post charges + print folio
status: checked-in
room: updated
report: queued</pre>
                        </div>
                    </article>

                    <article class="feature-card reveal">
                        <span class="feature-tag">Reservations</span>
                        <h3>Booking details stay organized before the guest arrives.</h3>
                        <p>
                            A cleaner reservations layer helps properties manage availability, expected arrivals, and rate
                            handling without the spreadsheet chaos that slows down desk teams.
                        </p>
                    </article>

                    <article class="feature-card reveal">
                        <span class="feature-tag">Housekeeping</span>
                        <h3>Room readiness becomes easier to track across turnover.</h3>
                        <p>
                            Status changes between occupied, vacant, dirty, and ready can be surfaced more clearly so
                            operations do not lose time on avoidable miscommunication.
                        </p>
                    </article>

                    <article class="feature-card reveal">
                        <span class="feature-tag">Billing</span>
                        <h3>Guest charges and checkout summary stay inside the same workflow.</h3>
                        <p>
                            That makes front desk operations feel more reliable because billing is part of the property
                            system instead of an awkward extra step at departure.
                        </p>
                    </article>

                    <article class="feature-card reveal">
                        <span class="feature-tag">Reporting</span>
                        <h3>Occupancy and revenue signals stay easier for owners to review.</h3>
                        <p>
                            Summary dashboards can be framed around room movement, property performance, and daily desk
                            activity so managers can make decisions faster.
                        </p>
                    </article>
                </div>
            </div>
        </section>
        <section id="results">
            <div class="shell">
                <div class="section-title reveal">
                    <h2>Signals that help lodging teams understand the PMS offer quickly.</h2>
                    <p>
                        Hospitality buyers usually care about occupancy control, desk speed, room turnover, and reporting.
                        This page now surfaces those points earlier in the conversation.
                    </p>
                </div>

                <div class="stats-grid">
                    <article class="stat-card reveal">
                        <strong>Faster Check-In</strong>
                        <span>Better desk flow helps properties move guests in without unnecessary delays.</span>
                    </article>
                    <article class="stat-card reveal">
                        <strong>Room Visibility</strong>
                        <span>Availability and status become easier to trust during busy occupancy windows.</span>
                    </article>
                    <article class="stat-card reveal">
                        <strong>Desk Billing</strong>
                        <span>Charges, folios, and guest account movement stay tied to the stay record.</span>
                    </article>
                    <article class="stat-card reveal">
                        <strong>One Property Flow</strong>
                        <span>Reservations, rooms, housekeeping, and reporting stay inside one operational system.</span>
                    </article>
                </div>
            </div>
        </section>

        <section class="shell">
            <div class="feature-grid">
                <article class="feature-card reveal">
                    <span class="feature-tag">Hospitality Fit</span>
                    <h3>Works best when the software matches the real property rhythm.</h3>
                    <p>
                        Motels, hotels, inns, and small resorts often share the same core desk and room challenges, even
                        when their guest flow looks a little different.
                    </p>
                </article>
                <article class="feature-card highlight reveal">
                    <span class="feature-tag">Operational Clarity</span>
                    <h3>Desk teams work better when the property status is easy to trust.</h3>
                    <p>
                        That is why the page emphasizes room movement, reservation tracking, and turnover signals instead
                        of trying to make the PMS feel like a generic hotel app.
                    </p>
                </article>
                <article class="feature-card reveal">
                    <span class="feature-tag">Launch Path</span>
                    <h3>Implementation now feels like a real handoff, not just a feature list.</h3>
                    <p>
                        This keeps the PMS page grounded in rollout, staff onboarding, and support, which is often what
                        hospitality owners want clarified before they commit.
                    </p>
                </article>
            </div>
        </section>

        <section id="process">
            <div class="shell">
                <div class="section-title reveal">
                    <h2>Simple PMS rollout for front desk and property teams.</h2>
                    <p>
                        The page now moves from reservation fit, to operational modules, to a concrete rollout conversation.
                    </p>
                </div>

                <div class="timeline">
                    <article class="step reveal">
                        <div class="step-index">01</div>
                        <h3>Map the property flow</h3>
                        <p>
                            Start with room count, booking channels, desk process, and housekeeping handoff so the system
                            matches the actual property setup.
                        </p>
                    </article>
                    <article class="step reveal">
                        <div class="step-index">02</div>
                        <h3>Configure rooms and billing</h3>
                        <p>
                            Align room types, guest charges, desk permissions, and reporting around the workflows the team
                            will use every day.
                        </p>
                    </article>
                    <article class="step reveal">
                        <div class="step-index">03</div>
                        <h3>Train the desk team</h3>
                        <p>
                            Go from test reservations into live check-in, housekeeping coordination, and reporting with
                            better confidence at launch.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <section id="contact">
            <div class="shell reveal">
                <div class="cta">
                    <div class="cta-content">
                        <div>
                            <h2>Need a PMS page that leads into a serious property walkthrough?</h2>
                            <p>
                                This route is now framed around real hospitality operations. We can keep expanding it with
                                screenshots, room modules, property types, and your exact rollout process.
                            </p>
                        </div>
                        <div>
                            <a class="button primary" href="mailto:sanaminatozaki03000@gmail.com">Request PMS Walkthrough</a>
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
        const revealItems = document.querySelectorAll(".reveal");
        const typedWord = document.querySelector(".typed-word");
        const parallaxItems = document.querySelectorAll("[data-parallax]");
        const tiltItems = document.querySelectorAll("[data-tilt]");
        const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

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
