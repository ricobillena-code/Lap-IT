<?php
require __DIR__ . '/site-bootstrap.php';

$productDisplayStylesVersion = @filemtime(__DIR__ . '/product-display.css') ?: time();
$hardwareAdminScriptVersion = @filemtime(__DIR__ . '/hardware-admin.js.php') ?: time();
$hardwareCartScriptVersion = @filemtime(__DIR__ . '/hardware-cart.js.php') ?: time();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAP IT Hardware | Business-Ready Tech Products</title>
    <meta name="description" content="LAP IT hardware solutions for POS bundles, laptops, printers, thermal paper, networking, CCTV, and backup power grouped around real business deployment needs.">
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
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 18px;
        }

        .catalog-loading-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 18px;
        }

        .catalog-loading-grid[hidden] {
            display: none !important;
        }

        .catalog-loading-card {
            min-height: 340px;
            padding: 22px;
            border-radius: 26px;
            border: 1px solid rgba(13, 26, 43, 0.08);
            background: rgba(255, 255, 255, 0.76);
            box-shadow: 0 18px 34px rgba(18, 38, 59, 0.05);
        }

        .catalog-loading-card::before {
            content: "";
            display: block;
            width: 92px;
            height: 26px;
            margin-bottom: 18px;
            border-radius: 999px;
            background: linear-gradient(90deg, rgba(214, 226, 240, 0.9), rgba(241, 247, 252, 1), rgba(214, 226, 240, 0.9));
            background-size: 220% 100%;
            animation: catalogShimmer 1.2s linear infinite;
        }

        .catalog-loading-line,
        .catalog-loading-meta span,
        .catalog-loading-price strong,
        .catalog-loading-price span {
            display: block;
            border-radius: 999px;
            background: linear-gradient(90deg, rgba(214, 226, 240, 0.9), rgba(241, 247, 252, 1), rgba(214, 226, 240, 0.9));
            background-size: 220% 100%;
            animation: catalogShimmer 1.2s linear infinite;
        }

        .catalog-loading-line {
            height: 14px;
            margin-bottom: 12px;
        }

        .catalog-loading-line.title {
            height: 22px;
            width: 82%;
            margin-bottom: 18px;
        }

        .catalog-loading-line.short {
            width: 60%;
        }

        .catalog-loading-line.medium {
            width: 74%;
        }

        .catalog-loading-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
        }

        .catalog-loading-meta span {
            width: 78px;
            height: 30px;
        }

        .catalog-loading-price {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 16px;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid rgba(13, 26, 43, 0.08);
        }

        .catalog-loading-price strong {
            width: 110px;
            height: 18px;
        }

        .catalog-loading-price span {
            width: 82px;
            height: 12px;
        }

        .feature-grid[data-content-state="loading"] {
            display: none;
        }

        .catalog-toolbar {
            display: grid;
            grid-template-columns: minmax(0, 0.82fr) minmax(0, 1.18fr);
            gap: 18px;
            align-items: end;
            margin: 0 0 24px;
            padding: 22px;
            border-radius: 26px;
            border: 1px solid rgba(13, 26, 43, 0.08);
            background: rgba(255, 255, 255, 0.78);
            box-shadow: 0 18px 34px rgba(18, 38, 59, 0.05);
            backdrop-filter: blur(16px);
        }

        .catalog-toolbar[data-content-state="loading"] {
            position: relative;
            min-height: 138px;
        }

        .catalog-toolbar[data-content-state="loading"] > * {
            opacity: 0;
            pointer-events: none;
        }

        .catalog-toolbar[data-content-state="loading"]::before {
            content: attr(data-loading-label);
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            padding: 28px;
            border-radius: inherit;
            color: var(--primary-deep);
            font-family: "Orbitron", sans-serif;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            text-align: center;
            background: rgba(255, 255, 255, 0.72);
        }

        .catalog-summary {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .catalog-summary strong {
            font-size: clamp(1.4rem, 2.4vw, 2rem);
            letter-spacing: -0.05em;
        }

        .catalog-summary p {
            margin: 0;
            color: var(--muted);
            line-height: 1.6;
        }

        .catalog-controls {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(220px, 0.8fr) auto;
            gap: 14px;
            align-items: end;
        }

        .catalog-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .catalog-field span {
            color: var(--muted);
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .catalog-input,
        .catalog-select {
            width: 100%;
            min-height: 54px;
            padding: 0 18px;
            border: 1px solid rgba(13, 26, 43, 0.12);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.92);
            color: var(--text);
            font: inherit;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .catalog-input::placeholder {
            color: rgba(94, 112, 133, 0.8);
        }

        .catalog-input:focus,
        .catalog-select:focus {
            outline: none;
            border-color: rgba(7, 119, 201, 0.4);
            box-shadow: 0 0 0 4px rgba(7, 184, 255, 0.14);
        }

        .catalog-reset {
            min-height: 54px;
            padding: 0 20px;
            border: 0;
            border-radius: 18px;
            background: linear-gradient(135deg, var(--primary-deep), var(--primary));
            color: #ffffff;
            font: inherit;
            font-size: 0.92rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            cursor: pointer;
            box-shadow: 0 16px 26px rgba(7, 119, 201, 0.2);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .catalog-reset:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 30px rgba(7, 119, 201, 0.24);
        }

        .catalog-pagination {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin: 20px 0 0;
            padding: 18px 22px;
            border-radius: 24px;
            border: 1px solid rgba(13, 26, 43, 0.08);
            background: rgba(255, 255, 255, 0.78);
            box-shadow: 0 18px 34px rgba(18, 38, 59, 0.05);
            backdrop-filter: blur(16px);
        }

        .catalog-page-status {
            color: var(--muted);
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        .catalog-pagination-controls {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 10px;
        }

        .catalog-page-button {
            min-width: 48px;
            min-height: 44px;
            padding: 0 16px;
            border: 1px solid rgba(13, 26, 43, 0.12);
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.92);
            color: var(--text);
            font: inherit;
            font-size: 0.92rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, color 0.2s ease;
        }

        .catalog-page-button:hover:not(:disabled) {
            transform: translateY(-1px);
            border-color: rgba(7, 119, 201, 0.22);
            box-shadow: 0 16px 24px rgba(7, 119, 201, 0.12);
        }

        .catalog-page-button:disabled {
            cursor: not-allowed;
            opacity: 0.55;
            box-shadow: none;
        }

        .catalog-page-button.is-active {
            border-color: transparent;
            background: linear-gradient(135deg, var(--primary-deep), var(--primary));
            color: #ffffff;
            box-shadow: 0 18px 28px rgba(7, 119, 201, 0.2);
        }

        .catalog-empty {
            margin-top: 24px;
            padding: 28px;
            border-radius: 28px;
            border: 1px dashed rgba(13, 26, 43, 0.14);
            background: rgba(255, 255, 255, 0.7);
            text-align: center;
            box-shadow: 0 18px 34px rgba(18, 38, 59, 0.04);
        }

        .catalog-empty strong {
            display: block;
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        .catalog-empty p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        [data-catalog-item][hidden] {
            display: none !important;
        }

        .catalog-product-media {
            margin-bottom: 14px;
            border-radius: 18px;
            overflow: hidden;
            aspect-ratio: 16 / 9;
            border: 1px solid rgba(13, 26, 43, 0.08);
            background: linear-gradient(135deg, rgba(7, 184, 255, 0.12), rgba(255, 138, 31, 0.18));
        }

        .catalog-product-media img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .feature-card {
            padding: 20px;
            border-radius: var(--radius-lg);
            border: 1px solid rgba(13, 26, 43, 0.08);
            background: var(--surface);
            box-shadow: 0 18px 34px rgba(18, 38, 59, 0.05);
            backdrop-filter: blur(18px);
            min-height: 196px;
        }

        .feature-card.highlight {
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.88), rgba(223, 247, 255, 0.92));
        }

        .feature-card.tall {
            min-height: auto;
        }

        .feature-tag {
            display: inline-flex;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(13, 26, 43, 0.06);
            color: var(--muted);
            font-size: 0.76rem;
            margin-bottom: 14px;
        }

        .feature-card h3 {
            margin: 0 0 10px;
            font-size: 1.22rem;
            letter-spacing: -0.03em;
        }

        .feature-card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.6;
        }

        .product-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 14px;
        }

        .product-meta span {
            padding: 7px 10px;
            border-radius: 999px;
            background: rgba(7, 184, 255, 0.12);
            border: 1px solid rgba(7, 184, 255, 0.18);
            color: var(--primary-deep);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .product-price {
            margin-top: 16px;
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 14px;
            padding-top: 14px;
            border-top: 1px solid rgba(13, 26, 43, 0.08);
            font-family: "Orbitron", sans-serif;
            color: var(--primary-deep);
        }

        .product-price strong {
            font-size: 0.92rem;
            letter-spacing: 0.06em;
        }

        .product-price span {
            color: var(--muted);
            font-family: "Space Grotesk", sans-serif;
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .feature-card[data-catalog-item] .product-price {
            display: flex;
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
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 16px;
        }

        @media (max-width: 1440px) {
            .catalog-loading-grid,
            .feature-grid,
            .stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        .stat-card {
            padding: 24px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid rgba(13, 26, 43, 0.08);
        }

        .stat-card[data-catalog-item] {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .stat-card strong {
            display: block;
            font-size: clamp(2rem, 3vw, 2.8rem);
            letter-spacing: -0.06em;
            margin-bottom: 10px;
        }

        .stat-card[data-catalog-item] strong {
            display: none;
            margin-bottom: 14px;
            color: var(--primary-deep);
            font-size: 1rem;
            letter-spacing: 0.04em;
        }

        .stat-card span {
            color: var(--muted);
            line-height: 1.6;
        }

        .stat-card[data-catalog-item] span {
            display: block;
            color: var(--text);
            font-size: clamp(1.2rem, 2.1vw, 1.55rem);
            font-weight: 700;
            line-height: 1.35;
            margin-top: 0;
        }

        .stat-card small {
            display: block;
            margin-top: 14px;
            color: var(--primary-deep);
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .stat-card[data-catalog-item] small {
            color: var(--muted);
            font-size: 0.9rem;
            font-weight: 500;
            letter-spacing: normal;
            line-height: 1.6;
            text-transform: none;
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

        @keyframes catalogShimmer {
            from {
                background-position: 100% 0;
            }
            to {
                background-position: -100% 0;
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
            .catalog-toolbar,
            .catalog-loading-grid,
            .feature-grid,
            .catalog-controls,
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

            .logo-strip {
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

            .catalog-reset {
                width: 100%;
            }

            .catalog-pagination {
                align-items: flex-start;
            }

            .catalog-pagination-controls {
                width: 100%;
                justify-content: flex-start;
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
            .catalog-toolbar,
            .catalog-pagination,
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
    <link rel="stylesheet" href="product-display.css?v=<?= urlencode((string) $productDisplayStylesVersion) ?>">
</head>
<body>
    <?php include __DIR__ . '/partials/site-header.php'; ?>


    <main id="top">

        <section id="features">
            <div class="shell">
                <div class="section-title reveal">
                    <h2>BUTANGANAN PAG DETAILS</h2>
                    <p>
                        BUTANGANAN PAG DETAILS
                    </p>
                </div>

                <div class="catalog-toolbar reveal" data-hardware-catalog-toolbar data-content-state="loading" data-loading-label="Loading hardware details..." aria-busy="true">
                    <div class="catalog-summary">
                        <span class="feature-tag">Hardware Catalog</span>
                        <strong><span id="catalog-results-count">12</span> products available</strong>
                        <p id="catalog-results-copy" aria-live="polite">Showing the full LAP IT hardware lineup.</p>
                    </div>
                    <div class="catalog-controls" role="search" aria-label="Hardware catalog filters">
                        <label class="catalog-field" for="hardware-search">
                            <span>Search Products</span>
                            <input class="catalog-input" id="hardware-search" type="search" placeholder="Search by product, brand, or use case">
                        </label>
                        <label class="catalog-field" for="hardware-category">
                            <span>Category</span>
                            <select class="catalog-select" id="hardware-category">
                                <option value="all">All categories</option>
                            </select>
                        </label>
                        <button class="catalog-reset" id="hardware-reset" type="button">Clear Filters</button>
                    </div>
                </div>

                <div class="catalog-loading-grid" data-hardware-catalog-loading aria-hidden="true">
                    <article class="catalog-loading-card">
                        <span class="catalog-loading-line title"></span>
                        <span class="catalog-loading-line medium"></span>
                        <span class="catalog-loading-line"></span>
                        <span class="catalog-loading-line short"></span>
                        <div class="catalog-loading-meta">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <div class="catalog-loading-price">
                            <strong></strong>
                            <span></span>
                        </div>
                    </article>
                    <article class="catalog-loading-card">
                        <span class="catalog-loading-line title"></span>
                        <span class="catalog-loading-line"></span>
                        <span class="catalog-loading-line medium"></span>
                        <span class="catalog-loading-line short"></span>
                        <div class="catalog-loading-meta">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <div class="catalog-loading-price">
                            <strong></strong>
                            <span></span>
                        </div>
                    </article>
                    <article class="catalog-loading-card">
                        <span class="catalog-loading-line title"></span>
                        <span class="catalog-loading-line medium"></span>
                        <span class="catalog-loading-line"></span>
                        <span class="catalog-loading-line short"></span>
                        <div class="catalog-loading-meta">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <div class="catalog-loading-price">
                            <strong></strong>
                            <span></span>
                        </div>
                    </article>
                    <article class="catalog-loading-card">
                        <span class="catalog-loading-line title"></span>
                        <span class="catalog-loading-line"></span>
                        <span class="catalog-loading-line medium"></span>
                        <span class="catalog-loading-line short"></span>
                        <div class="catalog-loading-meta">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <div class="catalog-loading-price">
                            <strong></strong>
                            <span></span>
                        </div>
                    </article>
                    <article class="catalog-loading-card">
                        <span class="catalog-loading-line title"></span>
                        <span class="catalog-loading-line medium"></span>
                        <span class="catalog-loading-line"></span>
                        <span class="catalog-loading-line short"></span>
                        <div class="catalog-loading-meta">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <div class="catalog-loading-price">
                            <strong></strong>
                            <span></span>
                        </div>
                    </article>
                </div>

                <div class="feature-grid" data-hardware-catalog-grid data-content-state="loading" data-loading-label="Loading hardware catalog..." aria-busy="true">
                    <article class="feature-card tall highlight reveal" data-catalog-item data-product-id="hprt-tp80nb-m" data-category="printers" data-category-label="Printers">
                        <span class="feature-tag">POS Hardware</span>
                        <h3>HPRT TP80NB-M POS Thermal Printer USB, Ethernet</h3>
                        <p>
                            BUTANGANAN PAG DETAILS
                        </p>
                        <div class="product-meta">
                            <span>80mm paper</span>
                            <span>USB + Ethernet</span>
                            <span>Counter-ready</span>
                        </div>
                        <div class="product-price">
                            <strong>PHP 5,600.00</strong>
                            <span>Request quote</span>
                        </div>
                    </article>

                    <article class="feature-card reveal" data-catalog-item data-product-id="hprt-n8-scanner" data-category="scanners" data-category-label="Scanners">
                        <span class="feature-tag">Barcode Scanner</span>
                        <h3>HPRT N8 Handheld Barcode Scanner</h3>
                        <p>
                            BUTANGANAN PAG DETAILS
                        </p>
                        <div class="product-meta">
                            <span>Handheld</span>
                            <span>POS support</span>
                            <span>Stock use</span>
                        </div>
                        <div class="product-price">
                            <strong>PHP 1,850.00</strong>
                            <span>Ready to quote</span>
                        </div>
                    </article>

                    <article class="feature-card reveal" data-catalog-item data-product-id="orion-gt-1513" data-category="displays" data-category-label="Displays">
                        <span class="feature-tag">Touch Monitor</span>
                        <h3>ORION GT-1513 15.1 Inch Touchscreen Monitor</h3>
                        <p>
                            BUTANGANAN PAG DETAILS
                        </p>
                        <div class="product-meta">
                            <span>15.1 inch</span>
                            <span>Touch input</span>
                            <span>POS / kiosk</span>
                        </div>
                        <div class="product-price">
                            <strong>PHP 13,480.00</strong>
                            <span>Request quote</span>
                        </div>
                    </article>

                    <article class="feature-card reveal" data-catalog-item data-product-id="thermal-paper-80x70" data-category="consumables" data-category-label="Consumables">
                        <span class="feature-tag">Consumables</span>
                        <h3>Thermal Paper Roll 80x70</h3>
                        <p>
                            BUTANGANAN PAG DETAILS
                        </p>
                        <div class="product-meta">
                            <span>80 x 70</span>
                            <span>Receipt roll</span>
                            <span>POS use</span>
                        </div>
                        <div class="product-price">
                            <strong>PHP 55.00</strong>
                            <span>Per roll</span>
                        </div>
                    </article>

                    <article class="feature-card reveal" data-catalog-item data-product-id="acer-k202q" data-category="displays" data-category-label="Displays">
                        <span class="feature-tag">Monitor</span>
                        <h3>ACER K202Q 20 Inches LED Monitor</h3>
                        <p>
                            BUTANGANAN PAG DETAILS
                        </p>
                        <div class="product-meta">
                            <span>20 inch</span>
                            <span>Office use</span>
                            <span>Admin-ready</span>
                        </div>
                        <div class="product-price">
                            <strong>PHP 3,550.00</strong>
                            <span>Display unit</span>
                        </div>
                    </article>
                    <article class="feature-card reveal" data-catalog-item data-product-id="ruijie-rg-eg210g-p" data-category="network" data-category-label="Network">
                        <span class="feature-tag">Cloud Router</span>
                        <h3>RUIJIE Reyee RG-EG210G-P 10-Port Gigabit Cloud Managed PoE Router</h3>
                        <p>
                            Cloud-managed routing for branch networks, wireless deployments, and devices that need PoE support.
                        </p>
                        <div class="product-meta">
                            <span>10 ports</span>
                            <span>8 PoE ports</span>
                            <span>Cloud managed</span>
                        </div>
                        <div class="product-price">
                            <strong>PHP 7,350.00</strong>
                            <span>Network core</span>
                        </div>
                    </article>
                    <article class="feature-card reveal" data-catalog-item data-product-id="mercusys-range-extender" data-category="network" data-category-label="Network">
                        <span class="feature-tag">Range Extender</span>
                        <h3>MERCUSYS 300Mbps Wi-Fi Range Extender</h3>
                        <p>
                            Extend wireless signal into back offices, receiving areas, and service zones with lighter coverage needs.
                        </p>
                        <div class="product-meta">
                            <span>300Mbps</span>
                            <span>Wi-Fi boost</span>
                            <span>Coverage extender</span>
                        </div>
                        <div class="product-price">
                            <strong>PHP 550.00</strong>
                            <span>Entry level</span>
                        </div>
                    </article>
                    <article class="feature-card reveal" data-catalog-item data-product-id="tenda-f3-router" data-category="network" data-category-label="Network">
                        <span class="feature-tag">Wireless Router</span>
                        <h3>TENDA Wireless N300 Router F3</h3>
                        <p>
                            A practical router for small offices, cashier stations, and admin areas that need dependable daily connectivity.
                        </p>
                        <div class="product-meta">
                            <span>N300</span>
                            <span>Office ready</span>
                            <span>Router</span>
                        </div>
                        <div class="product-price">
                            <strong>PHP 650.00</strong>
                            <span>Network basic</span>
                        </div>
                    </article>
                    <article class="feature-card reveal" data-catalog-item data-product-id="inplay-ups-650va" data-category="power" data-category-label="Power">
                        <span class="feature-tag">UPS</span>
                        <h3>INPLAY UPS-650VA (IP-UPS-650VA)</h3>
                        <p>
                            Backup power helps protect counters, routers, and office setups during short outages and unstable supply.
                        </p>
                        <div class="product-meta">
                            <span>650VA</span>
                            <span>Backup power</span>
                            <span>Protection</span>
                        </div>
                        <div class="product-price">
                            <strong>PHP 1,400.00</strong>
                            <span>Power backup</span>
                        </div>
                    </article>
                <article class="feature-card reveal" data-catalog-item data-product-id="inplay-c1080pro" data-category="cameras" data-category-label="Cameras">
                    <span class="feature-tag">Camera</span>
                    <h3>INPLAY C1080PRO FHD Digital Camera</h3>
                    <p>
                        BUTANGANAN PAG DETAILS
                    </p>
                    <div class="product-meta">
                        <span>1080p</span>
                        <span>USB camera</span>
                        <span>Workstation</span>
                    </div>
                    <div class="product-price">
                        <strong>PHP 475.00</strong>
                        <span>Per unit</span>
                    </div>
                </article>
                <article class="feature-card highlight reveal" data-catalog-item data-product-id="inplay-robin-101" data-category="pc-builds" data-category-label="PC Builds">
                        <span class="feature-tag">CPU Case</span>
                        <h3>INPLAY ROBIN 101 CASING Pink</h3>
                        <p>
                            BUTANGANAN PAG DETAILS
                        </p>
                        <div class="product-meta">
                            <span>Mid tower</span>
                            <span>PC build</span>
                            <span>Case only</span>
                        </div>
                        <div class="product-price">
                            <strong>PHP 2,950.00</strong>
                            <span>Build-ready</span>
                        </div>
                </article>
                <article class="feature-card reveal" data-catalog-item data-product-id="star-tsp143iiibi2" data-category="printers" data-category-label="Printers">
                    <span class="feature-tag">POS Printer</span>
                    <h3>Thermal Printer</h3>
                    <p>
                        BUTANGANAN PAG DETAILS
                    </p>
                    <div class="product-meta">
                        <span>Thermal print</span>
                        <span>Auto-cutter</span>
                        <span>POS counter</span>
                    </div>
                    <div class="product-price">
                        <strong>Request Price</strong>
                        <span>Quotation needed</span>
                    </div>
                </article>
                </div>
            </div>
        </section>

        <section class="shell">
            <div class="catalog-pagination" data-catalog-pagination hidden>
                <span class="catalog-page-status" data-catalog-page-status aria-live="polite"></span>
                <div class="catalog-pagination-controls" data-catalog-pagination-controls></div>
            </div>
        </section>

        <section id="catalog-empty-state" class="shell" hidden>
            <div class="catalog-empty">
                <strong>No products matched your filters.</strong>
                <p>Try a different keyword or switch back to all categories to see more hardware options.</p>
            </div>
        </section>

        <section id="contact">
            <div class="shell reveal">
                <div class="cta">
                    <div class="cta-content">
                        <div>
                            <h2>BUTANGANAN PAG DETAILS</h2>
                            <p>
                                BUTANGANAN PAG DETAILS
                            </p>
                        </div>
                        <div>
                            <a class="button primary" href="mailto:sanaminatozaki03000@gmail.com">Request Hardware Quote</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include __DIR__ . '/partials/site-footer.php'; ?>

    <script>
        (() => {
            const catalogGrid = document.querySelector("[data-hardware-catalog-grid]");
            const catalogLoading = document.querySelector("[data-hardware-catalog-loading]");

            if (!catalogGrid) {
                return;
            }

            window.lapitHardwareCatalogHydrated = false;

            const markCatalogReady = () => {
                if (window.lapitHardwareCatalogHydrated) {
                    return;
                }

                window.lapitHardwareCatalogHydrated = true;
                catalogGrid.dataset.contentState = "ready";
                catalogGrid.setAttribute("aria-busy", "false");

                if (catalogLoading) {
                    catalogLoading.hidden = true;
                }

                document.dispatchEvent(new CustomEvent("lapit:hardware-catalog-hydrated"));
            };

            document.addEventListener("lapit:hardware-catalog-refresh", markCatalogReady);

            window.addEventListener("load", () => {
                window.setTimeout(() => {
                    if (!window.lapitHardwareCatalogHydrated) {
                        markCatalogReady();
                    }
                }, 8000);
            }, { once: true });
        })();
    </script>

    <script src="responsive-nav.js.php"></script>
    <script type="module" src="supabase-auth.js.php"></script>
    <script type="module" src="hardware-admin.js.php?v=<?= urlencode((string) $hardwareAdminScriptVersion) ?>"></script>
    <script type="module" src="hardware-cart.js.php?v=<?= urlencode((string) $hardwareCartScriptVersion) ?>"></script>
    <script type="module">
        import { loadCatalogCategories } from "./hardware-catalog-data.js.php";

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

        const catalogSearch = document.querySelector("#hardware-search");
        const catalogCategory = document.querySelector("#hardware-category");
        const catalogReset = document.querySelector("#hardware-reset");
        const catalogToolbar = document.querySelector("[data-hardware-catalog-toolbar]");
        const catalogResultsCount = document.querySelector("#catalog-results-count");
        const catalogResultsCopy = document.querySelector("#catalog-results-copy");
        const catalogEmptyState = document.querySelector("#catalog-empty-state");
        const catalogPaginationBlocks = Array.from(document.querySelectorAll("[data-catalog-pagination]"));
        let enrolledCatalogCategories = [];
        let catalogCurrentPage = 1;
        let catalogHydrationReady = Boolean(window.lapitHardwareCatalogHydrated);
        const catalogItemsPerPage = 15;

        if (catalogSearch && catalogCategory && catalogReset) {
            const setCatalogToolbarLoadingState = (isLoading) => {
                if (!catalogToolbar) {
                    return;
                }

                catalogToolbar.dataset.contentState = isLoading ? "loading" : "ready";
                catalogToolbar.setAttribute("aria-busy", isLoading ? "true" : "false");
            };

            const updateCatalogSummary = (count, query, categoryLabel) => {
                const productLabel = count === 1 ? "product" : "products";
                catalogResultsCount.textContent = String(count);

                if (!count) {
                    catalogResultsCopy.textContent = "No hardware products match the current search and category.";
                    return;
                }

                if (query && categoryLabel) {
                    catalogResultsCopy.textContent = `Showing ${count} ${productLabel} for "${query}" in ${categoryLabel}.`;
                    return;
                }

                if (query) {
                    catalogResultsCopy.textContent = `Showing ${count} ${productLabel} for "${query}".`;
                    return;
                }

                if (categoryLabel) {
                    catalogResultsCopy.textContent = `Showing ${count} ${productLabel} in ${categoryLabel}.`;
                    return;
                }

                catalogResultsCopy.textContent = "Showing the full LAP IT hardware lineup.";
            };

            const getCatalogItems = () => Array.from(document.querySelectorAll("[data-catalog-item]"));
            const getCatalogSections = () => Array.from(document.querySelectorAll("[data-catalog-section]"));

            const renderCatalogPagination = (totalCount) => {
                const totalPages = totalCount ? Math.ceil(totalCount / catalogItemsPerPage) : 0;
                const shouldHidePagination = totalPages <= 1;

                catalogPaginationBlocks.forEach((block) => {
                    const status = block.querySelector("[data-catalog-page-status]");
                    const controls = block.querySelector("[data-catalog-pagination-controls]");

                    if (!status || !controls) {
                        block.hidden = true;
                        return;
                    }

                    block.hidden = shouldHidePagination;
                    controls.replaceChildren();

                    if (shouldHidePagination) {
                        status.textContent = "";
                        return;
                    }

                    const startIndex = ((catalogCurrentPage - 1) * catalogItemsPerPage) + 1;
                    const endIndex = Math.min(totalCount, catalogCurrentPage * catalogItemsPerPage);
                    status.textContent = `Page ${catalogCurrentPage} of ${totalPages} | Showing ${startIndex}-${endIndex} of ${totalCount} products`;

                    const createButton = (label, page, options = {}) => {
                        const button = document.createElement("button");
                        button.type = "button";
                        button.className = "catalog-page-button";
                        button.textContent = label;
                        button.disabled = Boolean(options.disabled);

                        if (options.active) {
                            button.classList.add("is-active");
                            button.setAttribute("aria-current", "page");
                        }

                        button.addEventListener("click", () => {
                            catalogCurrentPage = page;
                            applyCatalogFilters();
                        });

                        return button;
                    };

                    controls.appendChild(createButton("Prev", Math.max(1, catalogCurrentPage - 1), {
                        disabled: catalogCurrentPage === 1,
                    }));

                    for (let page = 1; page <= totalPages; page += 1) {
                        controls.appendChild(createButton(String(page), page, {
                            active: page === catalogCurrentPage,
                        }));
                    }

                    controls.appendChild(createButton("Next", Math.min(totalPages, catalogCurrentPage + 1), {
                        disabled: catalogCurrentPage === totalPages,
                    }));
                });
            };

            const syncCatalogCategoryOptions = () => {
                const currentValue = catalogCategory.value || "all";
                const categoryMap = new Map(
                    enrolledCatalogCategories.map((entry) => [entry.category, entry.categoryLabel]),
                );

                catalogCategory.replaceChildren();

                const allOption = document.createElement("option");
                allOption.value = "all";
                allOption.textContent = "All categories";
                catalogCategory.appendChild(allOption);

                Array.from(categoryMap.entries())
                    .sort((left, right) => left[1].localeCompare(right[1]))
                    .forEach(([value, label]) => {
                        const option = document.createElement("option");
                        option.value = value;
                        option.textContent = label;
                        catalogCategory.append(option);
                    });

                catalogCategory.value = Array.from(catalogCategory.options).some((option) => option.value === currentValue)
                    ? currentValue
                    : "all";
            };

            const refreshEnrolledCatalogCategories = async () => {
                enrolledCatalogCategories = await loadCatalogCategories();
                syncCatalogCategoryOptions();

                if (catalogHydrationReady) {
                    applyCatalogFilters({ resetPage: true });
                }
            };

            const applyCatalogFilters = ({ resetPage = false } = {}) => {
                const searchableItems = getCatalogItems().map((item) => ({
                    item,
                    categoryValue: item.dataset.category || "all",
                }));
                const catalogSections = getCatalogSections();
                const rawQuery = catalogSearch.value.trim();
                const query = rawQuery.toLowerCase();
                const selectedCategory = catalogCategory.value;
                const selectedLabel = selectedCategory === "all"
                    ? ""
                    : catalogCategory.options[catalogCategory.selectedIndex]?.textContent || "";

                const matchedItems = [];

                searchableItems.forEach(({ item, categoryValue }) => {
                    if (item.dataset.deleted === "true") {
                        item.hidden = true;
                        item.classList.remove("visible");
                        return;
                    }

                    const searchText = (item.dataset.searchIndex || item.textContent).replace(/\s+/g, " ").trim().toLowerCase();
                    const matchesQuery = !query || searchText.includes(query);
                    const matchesCategory = selectedCategory === "all" || categoryValue === selectedCategory;

                    if (matchesQuery && matchesCategory) {
                        matchedItems.push(item);
                    } else {
                        item.hidden = true;
                        item.classList.remove("visible");
                    }
                });

                if (resetPage) {
                    catalogCurrentPage = 1;
                }

                const matchedCount = matchedItems.length;
                const totalPages = matchedCount ? Math.ceil(matchedCount / catalogItemsPerPage) : 0;
                const safePageCount = totalPages || 1;
                catalogCurrentPage = Math.max(1, Math.min(catalogCurrentPage, safePageCount));

                const startIndex = (catalogCurrentPage - 1) * catalogItemsPerPage;
                const visibleItems = matchedItems.slice(startIndex, startIndex + catalogItemsPerPage);
                const visibleSet = new Set(visibleItems);

                searchableItems.forEach(({ item }) => {
                    const isVisible = visibleSet.has(item);
                    item.hidden = !isVisible;
                    item.classList.toggle("visible", isVisible);
                });

                catalogSections.forEach((section) => {
                    const hasVisibleItems = Array.from(section.querySelectorAll("[data-catalog-item]")).some((item) => !item.hidden);
                    section.hidden = !hasVisibleItems;
                });

                if (catalogEmptyState) {
                    catalogEmptyState.hidden = matchedCount !== 0;
                }

                updateCatalogSummary(matchedCount, rawQuery, selectedLabel);
                renderCatalogPagination(matchedCount);
            };

            catalogSearch.addEventListener("input", () => applyCatalogFilters({ resetPage: true }));
            catalogCategory.addEventListener("change", () => applyCatalogFilters({ resetPage: true }));
            catalogReset.addEventListener("click", () => {
                catalogSearch.value = "";
                catalogCategory.value = "all";
                applyCatalogFilters({ resetPage: true });
                catalogSearch.focus();
            });

            const handleCatalogHydrated = () => {
                catalogHydrationReady = true;
                setCatalogToolbarLoadingState(false);
                applyCatalogFilters({ resetPage: true });
            };

            document.addEventListener("lapit:hardware-catalog-refresh", () => {
                void refreshEnrolledCatalogCategories();
            });

            if (catalogHydrationReady) {
                handleCatalogHydrated();
            } else {
                document.addEventListener("lapit:hardware-catalog-hydrated", handleCatalogHydrated, { once: true });
            }

            window.addEventListener("storage", (event) => {
                if (event.key === "lapit.hardware.sync.v1") {
                    void refreshEnrolledCatalogCategories();
                }
            });

            void refreshEnrolledCatalogCategories();
        }
    </script>
</body>
</html>
