<?php
declare(strict_types=1);

require __DIR__ . '/site-bootstrap.php';
require __DIR__ . '/supabase-server.php';

lapit_start_session();

$hardwareAdminSession = lapit_get_valid_auth_session();
$hardwareAdminProfile = $hardwareAdminSession ? lapit_fetch_current_profile($hardwareAdminSession) : null;
$hardwareAdminRole = strtolower(trim((string) ($hardwareAdminProfile['role'] ?? '')));

if ($hardwareAdminRole !== 'admin') {
    header('Location: landingpage.php', true, 302);
    exit;
}

$hardwareDashboardScriptVersion = @filemtime(__DIR__ . '/hardware-dashboard.js.php') ?: time();
$organizationDashboardScriptVersion = @filemtime(__DIR__ . '/organization-dashboard.js.php') ?: time();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAP IT Admin Dashboard</title>
    <meta name="description" content="Admin dashboard for updating LAP IT hardware products and organization chart images, names, and role details.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&family=Space+Grotesk:wght@400;500;700&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
    </noscript>
    <style>
        :root {
            --bg: #f4f8fc;
            --bg-strong: #ffffff;
            --surface: rgba(255, 255, 255, 0.74);
            --surface-strong: #ffffff;
            --text: #0d1a2b;
            --muted: #5e7085;
            --line: rgba(13, 26, 43, 0.1);
            --primary: #07b8ff;
            --primary-deep: #0977c9;
            --primary-soft: rgba(7, 184, 255, 0.08);
            --success: #0c8c63;
            --warning: #ac6508;
            --danger: #c63636;
            --accent: #ff8a1f;
            --shadow: 0 30px 70px rgba(16, 33, 52, 0.12);
            --radius-lg: 30px;
            --radius-md: 22px;
            --radius-sm: 16px;
            --shell: 1440px;
            --site-nav-breakpoint: 760px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Space Grotesk", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(7, 184, 255, 0.18), transparent 30%),
                radial-gradient(circle at 85% 12%, rgba(0, 199, 137, 0.14), transparent 22%),
                linear-gradient(180deg, #f8fbff 0%, #eef5fb 55%, #f6fbff 100%);
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(16, 34, 54, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(16, 34, 54, 0.04) 1px, transparent 1px);
            background-size: 72px 72px;
            mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.15));
            pointer-events: none;
            z-index: -2;
        }

        body::after {
            content: "";
            position: fixed;
            inset: auto auto -180px -120px;
            width: 380px;
            height: 380px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 199, 137, 0.16), transparent 70%);
            filter: blur(10px);
            pointer-events: none;
            z-index: -1;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        .shell {
            width: min(var(--shell), calc(100% - 24px));
            margin: 0 auto;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 40;
            backdrop-filter: blur(14px);
            background: rgba(255, 255, 255, 0.9);
            border-bottom: 1px solid rgba(16, 34, 54, 0.08);
            box-shadow: 0 12px 26px rgba(9, 24, 39, 0.08);
        }

        .topbar {
            display: flex;
            align-items: center;
            gap: 24px;
            min-height: 82px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            line-height: 0;
        }

        .brand-logo-image {
            display: block;
            width: auto;
            height: 60px;
            object-fit: contain;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .nav-link {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding: 0 16px;
            border-radius: 999px;
            color: var(--muted);
            font-size: 0.92rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }

        .nav-link:hover,
        .nav-link:focus-visible,
        .nav-link.is-active {
            color: var(--primary);
            background: var(--primary-soft);
            transform: translateY(-1px);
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
            border: 1px solid rgba(16, 34, 54, 0.12);
            background: rgba(255, 255, 255, 0.82);
            color: var(--text);
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .nav-auth-link:hover {
            transform: translateY(-1px);
            border-color: rgba(7, 184, 255, 0.24);
            box-shadow: 0 16px 28px rgba(9, 24, 39, 0.08);
        }

        .nav-auth-link.signup {
            border-color: transparent;
            background: linear-gradient(135deg, var(--primary-deep), var(--primary));
            color: #ffffff;
            box-shadow: 0 16px 26px rgba(7, 119, 201, 0.2);
        }

        .site-header .nav-toggle {
            display: none;
        }

        main {
            padding: 38px 0 46px;
        }

        .hero {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(320px, 430px);
            gap: 24px;
            align-items: stretch;
            margin-bottom: 24px;
        }

        .hero-copy,
        .hero-metrics,
        .panel,
        .editor-panel {
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            background: var(--surface);
            box-shadow: var(--shadow);
            backdrop-filter: blur(12px);
        }

        .hero-copy {
            position: relative;
            overflow: hidden;
            padding: 34px;
        }

        .hero-copy::after {
            content: "";
            position: absolute;
            inset: auto -40px -40px auto;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 138, 31, 0.18), transparent 70%);
            pointer-events: none;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
            padding: 10px 14px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary);
            font-family: "Orbitron", sans-serif;
            font-size: 0.75rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .eyebrow::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--secondary, #00c789), var(--primary));
            box-shadow: 0 0 0 6px rgba(0, 199, 137, 0.12);
        }

        .hero-copy h1 {
            margin: 0 0 14px;
            max-width: 11ch;
            font-size: clamp(2.6rem, 4vw, 4.4rem);
            line-height: 0.95;
            letter-spacing: -0.06em;
        }

        .hero-copy p {
            margin: 0;
            max-width: 64ch;
            color: var(--muted);
            line-height: 1.75;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 28px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            padding: 0 20px;
            border-radius: 16px;
            border: 0;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .button.primary {
            background: linear-gradient(135deg, var(--primary-deep), var(--primary));
            color: #ffffff;
            box-shadow: 0 16px 26px rgba(7, 119, 201, 0.18);
        }

        .button.secondary {
            border: 1px solid rgba(16, 34, 54, 0.1);
            background: rgba(255, 255, 255, 0.82);
            color: var(--text);
        }

        .button:hover {
            transform: translateY(-1px);
        }

        .hero-metrics {
            display: grid;
            gap: 14px;
            padding: 22px;
        }

        .metric-card {
            padding: 18px 18px 20px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.84);
            border: 1px solid rgba(16, 34, 54, 0.08);
        }

        .metric-card span {
            display: block;
            margin-bottom: 8px;
            color: var(--muted);
            font-size: 0.84rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .metric-card strong {
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            letter-spacing: -0.05em;
        }

        .metric-card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .access-banner {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 16px;
            align-items: center;
            margin-bottom: 24px;
            padding: 20px 24px;
            border-radius: 24px;
            background: linear-gradient(135deg, rgba(7, 184, 255, 0.12), rgba(0, 199, 137, 0.12));
            border: 1px solid rgba(7, 184, 255, 0.14);
        }

        .access-banner strong {
            display: block;
            margin-bottom: 6px;
            font-size: 1rem;
        }

        .access-banner p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .access-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.9);
            color: var(--primary);
            font-size: 0.86rem;
            font-weight: 700;
            text-align: center;
        }

        .workspace {
            display: grid;
            grid-template-columns: minmax(320px, 420px) minmax(0, 1fr);
            gap: 24px;
            align-items: start;
        }

        .dashboard-section {
            margin-top: 24px;
        }

        .panel {
            padding: 22px;
        }

        .panel h2,
        .editor-header h2 {
            margin: 0 0 6px;
            font-size: 1.55rem;
            letter-spacing: -0.04em;
        }

        .panel-copy,
        .editor-header p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .filters {
            display: grid;
            gap: 14px;
            margin: 20px 0 18px;
        }

        .field,
        .editor-field {
            display: grid;
            gap: 8px;
        }

        .field span,
        .editor-field span {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--text);
        }

        .input,
        .select,
        .editor-input,
        .editor-textarea,
        .editor-file {
            width: 100%;
            min-height: 50px;
            padding: 0 16px;
            border-radius: 16px;
            border: 1px solid rgba(16, 34, 54, 0.12);
            background: rgba(255, 255, 255, 0.92);
            color: var(--text);
        }

        .editor-textarea {
            min-height: 150px;
            padding: 14px 16px;
            resize: vertical;
        }

        .editor-file {
            padding: 12px 16px;
        }

        .editor-inline-action {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 10px;
            align-items: center;
        }

        .editor-inline-action .button {
            min-height: 50px;
            white-space: nowrap;
        }

        .editor-toggle-field {
            display: grid;
            gap: 10px;
        }

        .editor-toggle {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            min-height: 96px;
            padding: 16px 18px;
            border: 1px solid rgba(16, 34, 54, 0.1);
            border-radius: 22px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(244, 249, 255, 0.92));
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.86);
            cursor: pointer;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .editor-toggle:hover {
            transform: translateY(-1px);
            border-color: rgba(7, 184, 255, 0.22);
            box-shadow: 0 18px 30px rgba(9, 24, 39, 0.08);
        }

        .editor-toggle:focus-within {
            border-color: rgba(7, 184, 255, 0.42);
            box-shadow: 0 0 0 4px rgba(7, 184, 255, 0.12), 0 18px 30px rgba(9, 24, 39, 0.08);
        }

        .editor-toggle input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .editor-toggle-body {
            display: grid;
            gap: 12px;
            min-width: 0;
            flex: 1;
        }

        .editor-toggle-track {
            position: relative;
            flex: 0 0 auto;
            width: 62px;
            height: 34px;
            border-radius: 999px;
            background: linear-gradient(180deg, rgba(16, 34, 54, 0.14), rgba(16, 34, 54, 0.08));
            box-shadow: inset 0 1px 2px rgba(255, 255, 255, 0.4);
            transition: background 0.2s ease, box-shadow 0.2s ease;
        }

        .editor-toggle-track::after {
            content: "";
            position: absolute;
            top: 4px;
            left: 4px;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow: 0 10px 18px rgba(16, 34, 54, 0.18);
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .editor-toggle input:checked ~ .editor-toggle-track {
            background: linear-gradient(135deg, var(--primary-deep), var(--primary));
            box-shadow: 0 14px 24px rgba(7, 119, 201, 0.22);
        }

        .editor-toggle input:checked ~ .editor-toggle-track::after {
            transform: translateX(28px);
        }

        .editor-toggle-copy {
            color: var(--text);
            min-width: 0;
        }

        .editor-toggle-copy strong {
            display: block;
            font-size: 0.98rem;
            font-weight: 700;
            line-height: 1.35;
            letter-spacing: -0.01em;
        }

        .editor-toggle-copy small {
            display: block;
            margin-top: 6px;
            color: var(--muted);
            font-size: 0.82rem;
            font-weight: 500;
            line-height: 1.55;
        }

        .editor-toggle-status {
            display: inline-flex;
            align-items: center;
            width: fit-content;
            min-height: 30px;
            padding: 0 12px;
            border: 1px solid rgba(16, 34, 54, 0.08);
            border-radius: 999px;
            background: rgba(16, 34, 54, 0.05);
            color: var(--muted);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .editor-toggle-status::before {
            content: "Prices visible";
        }

        .editor-toggle input:checked ~ .editor-toggle-body .editor-toggle-status {
            border-color: rgba(7, 119, 201, 0.16);
            background: rgba(7, 119, 201, 0.1);
            color: var(--primary-deep);
        }

        .editor-toggle input:checked ~ .editor-toggle-body .editor-toggle-status::before {
            content: "Prices hidden";
        }

        .list-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .list-summary strong {
            font-size: 1rem;
        }

        .list-summary span {
            color: var(--muted);
            font-size: 0.92rem;
        }

        .product-list {
            display: grid;
            gap: 14px;
            max-height: 960px;
            overflow: auto;
            padding-right: 4px;
        }

        .product-list:empty::before {
            content: "No products yet.";
            color: var(--muted);
        }

        .product-card {
            display: grid;
            grid-template-columns: 108px minmax(0, 1fr);
            gap: 14px;
            align-items: center;
            padding: 12px;
            border: 1px solid rgba(16, 34, 54, 0.08);
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.8);
            text-align: left;
            cursor: pointer;
            transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .product-card:hover,
        .product-card:focus-visible,
        .product-card.is-active {
            transform: translateY(-1px);
            border-color: rgba(7, 184, 255, 0.24);
            box-shadow: 0 18px 30px rgba(9, 24, 39, 0.1);
        }

        .product-card.is-active {
            background: linear-gradient(135deg, rgba(7, 184, 255, 0.08), rgba(255, 255, 255, 0.95));
        }

        .product-thumb {
            width: 100%;
            aspect-ratio: 1;
            border-radius: 18px;
            overflow: hidden;
            background: var(--primary-soft);
            border: 1px solid rgba(16, 34, 54, 0.08);
        }

        .product-thumb img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-meta {
            min-width: 0;
        }

        .product-category,
        .editor-chip {
            display: inline-flex;
            align-items: center;
            min-height: 30px;
            padding: 0 10px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .product-card h3 {
            margin: 10px 0 6px;
            font-size: 1rem;
            line-height: 1.35;
        }

        .product-card p {
            margin: 0 0 10px;
            color: var(--muted);
            font-size: 0.9rem;
            line-height: 1.55;
        }

        .product-price {
            display: inline-flex;
            align-items: center;
            min-height: 34px;
            padding: 0 12px;
            border-radius: 999px;
            background: rgba(16, 34, 54, 0.06);
            color: var(--text);
            font-size: 0.84rem;
            font-weight: 700;
        }

        #hardware-dashboard .product-price {
            display: none;
        }

        .empty-state {
            padding: 18px;
            border-radius: 18px;
            background: rgba(16, 34, 54, 0.04);
            color: var(--muted);
            line-height: 1.7;
        }

        .editor-panel {
            position: relative;
            overflow: hidden;
            padding: 28px;
        }

        .editor-panel::after {
            content: "";
            position: absolute;
            inset: auto auto -80px calc(100% - 180px);
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 199, 137, 0.12), transparent 70%);
            pointer-events: none;
        }

        .editor-header {
            display: flex;
            align-items: start;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 22px;
        }

        .editor-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(280px, 360px);
            gap: 22px;
            align-items: start;
        }

        .editor-form {
            display: grid;
            gap: 16px;
        }

        .editor-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .editor-help {
            margin: 0;
            color: var(--muted);
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .editor-status {
            min-height: 24px;
            margin: 0;
            color: var(--muted);
            line-height: 1.6;
        }

        .editor-status.is-error {
            color: var(--danger);
        }

        .editor-status.is-success {
            color: var(--success);
        }

        .editor-status.is-warning {
            color: var(--warning);
        }

        .editor-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
        }

        .preview-card {
            position: sticky;
            top: 108px;
            display: grid;
            gap: 14px;
            padding: 18px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(16, 34, 54, 0.08);
        }

        .preview-card img {
            display: block;
            width: 100%;
            aspect-ratio: 16 / 10;
            border-radius: 18px;
            object-fit: cover;
            border: 1px solid rgba(16, 34, 54, 0.08);
            background: var(--primary-soft);
        }

        .preview-card h3 {
            margin: 0;
            font-size: 1.18rem;
        }

        .preview-card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .preview-price {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 14px;
            border-radius: 999px;
            background: rgba(16, 34, 54, 0.06);
            font-weight: 700;
        }

        .editor-lock {
            margin-bottom: 18px;
            padding: 16px 18px;
            border-radius: 20px;
            background: rgba(172, 101, 8, 0.08);
            border: 1px solid rgba(172, 101, 8, 0.16);
        }

        .editor-lock strong {
            display: block;
            margin-bottom: 6px;
        }

        .editor-lock p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .editor-fieldset {
            border: 0;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 16px;
            min-width: 0;
        }

        .footer-note {
            margin-top: 20px;
            color: var(--muted);
            text-align: center;
            line-height: 1.7;
        }

        [hidden] {
            display: none !important;
        }

        .button:focus-visible,
        .input:focus-visible,
        .select:focus-visible,
        .editor-input:focus-visible,
        .editor-textarea:focus-visible,
        .editor-file:focus-visible,
        .product-card:focus-visible,
        .nav-link:focus-visible,
        .nav-auth-link:focus-visible {
            outline: 2px solid rgba(7, 184, 255, 0.32);
            outline-offset: 3px;
        }

        @media (max-width: 1140px) {
            .hero,
            .workspace,
            .editor-layout {
                grid-template-columns: 1fr;
            }

            .preview-card {
                position: static;
            }
        }

        @media (max-width: 760px) {
            .topbar {
                flex-wrap: wrap;
                gap: 16px;
                padding: 12px 0;
            }

            .site-header .nav-toggle {
                display: inline-flex;
            }

            .nav-links {
                display: none;
                width: 100%;
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
                order: 3;
                padding-top: 10px;
            }

            .nav-auth {
                display: none;
                width: 100%;
                margin-left: 0;
                justify-content: stretch;
                flex-direction: column;
                gap: 10px;
                order: 4;
            }

            .site-header.is-nav-open .nav-links,
            .site-header.is-nav-open .nav-auth {
                display: flex;
            }

            .nav-link,
            .nav-auth-link {
                width: 100%;
                justify-content: center;
            }

            .hero-copy,
            .hero-metrics,
            .panel,
            .editor-panel {
                padding: 20px;
                border-radius: 24px;
            }

            .access-banner,
            .editor-grid {
                grid-template-columns: 1fr;
            }

            .editor-actions {
                flex-direction: column-reverse;
            }

            .product-card {
                grid-template-columns: 88px minmax(0, 1fr);
            }
        }
    </style>
    <link rel="stylesheet" href="responsive-nav.css">
</head>
<body>
    <header class="site-header">
        <div class="shell topbar">
            <a class="brand" href="landingpage.php" aria-label="LAP IT home">
                <img class="brand-logo-image" src="lap2.png" alt="LAP IT logo">
            </a>

            <button class="nav-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false" data-nav-toggle>
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
            </button>

            <nav class="nav-links" aria-label="Dashboard navigation">
                <a class="nav-link" href="landingpage.php">Home</a>
                <a class="nav-link" href="hardware.php">Hardware Catalog</a>
                <a class="nav-link" href="organization.php">Organization</a>
                <a class="nav-link is-active" href="hardware-admin.php" aria-current="page">Admin Dashboard</a>
            </nav>

            <div class="nav-auth" aria-label="Account actions">
                <button class="nav-auth-link" type="button" data-auth-role="login" aria-haspopup="dialog">Login</button>
                <button class="nav-auth-link signup" type="button" data-auth-role="signup" aria-haspopup="dialog">Sign Up</button>
            </div>
        </div>
    </header>

    <main>
        <div class="shell">
            <section class="hero">
                <div class="hero-copy">
                    <div class="eyebrow">Content Control</div>
                    <h1>Hardware and Organization Admin Dashboard</h1>
                    <p>Manage hardware product content and organization chart images and details from one place. Changes save to Supabase when your logged-in account has the proper admin role.</p>
                    <div class="hero-actions">
                        <a class="button primary" href="hardware.php">View Live Catalog</a>
                        <a class="button secondary" href="organization.php">View Organization Page</a>
                        <a class="button secondary" href="landingpage.php">Back to Home</a>
                    </div>
                </div>

                <div class="hero-metrics" aria-label="Catalog metrics">
                    <div class="metric-card">
                        <span>Total products</span>
                        <strong id="dashboard-total-count">0</strong>
                    </div>
                    <div class="metric-card">
                        <span>Visible results</span>
                        <strong id="dashboard-visible-count">0</strong>
                    </div>
                    <div class="metric-card">
                        <span>Storage status</span>
                        <p id="dashboard-persistence">Checking catalog storage...</p>
                    </div>
                </div>
            </section>

            <section class="access-banner" aria-live="polite">
                <div>
                    <strong id="dashboard-access-title">Checking your account access...</strong>
                    <p id="dashboard-access-copy">Sign in with an admin account to edit product content and upload images.</p>
                </div>
                <div class="access-pill" id="dashboard-access-pill">Access status</div>
            </section>

            <section class="workspace">
                <aside class="panel" aria-labelledby="dashboard-products-title">
                    <h2 id="dashboard-products-title">Product Library</h2>
                    <p class="panel-copy">Search the hardware lineup and pick a product to edit.</p>

                    <div class="filters">
                        <label class="field" for="dashboard-search">
                            <span>Search products</span>
                            <input class="input" id="dashboard-search" type="search" placeholder="Search by name, details, or category">
                        </label>
                        <label class="field" for="dashboard-category">
                            <span>Category</span>
                            <select class="select" id="dashboard-category">
                                <option value="all">All categories</option>
                            </select>
                        </label>
                    </div>

                    <div class="list-summary">
                        <strong id="dashboard-list-title">12 products</strong>
                        <span id="dashboard-list-copy">Loading catalog records...</span>
                    </div>

                    <p class="empty-state" id="dashboard-empty-state" hidden>No products match your current filters.</p>
                    <div class="product-list" id="dashboard-product-list" role="listbox" aria-label="Hardware products"></div>
                </aside>

                <section class="editor-panel" aria-labelledby="dashboard-editor-title">
                    <div class="editor-header">
                        <div>
                            <div class="editor-chip" id="dashboard-selected-category">Hardware</div>
                            <h2 id="dashboard-editor-title">Edit Product</h2>
                            <p id="dashboard-editor-copy">Select a product from the left to update its image and details.</p>
                        </div>
                        <button class="button secondary" id="dashboard-add" type="button">Add Product</button>
                    </div>

                    <div class="editor-lock" id="dashboard-editor-lock" hidden>
                        <strong>Admin access required</strong>
                        <p id="dashboard-editor-lock-copy">Log in with an admin account to enable editing on this page.</p>
                    </div>

                    <div class="editor-layout">
                        <form class="editor-form" id="dashboard-form">
                            <fieldset class="editor-fieldset" id="dashboard-fieldset">
                                <div class="editor-grid">
                                    <label class="editor-field">
                                        <span>Category</span>
                                        <select class="editor-input" id="dashboard-product-category">
                                            <option value="">Select category</option>
                                        </select>
                                    </label>

                                    <div class="editor-field">
                                        <span>Enroll category</span>
                                        <div class="editor-inline-action">
                                            <input class="editor-input" id="dashboard-product-category-custom" type="text" maxlength="80" placeholder="Type a new category">
                                            <button class="button secondary" id="dashboard-category-enroll" type="button">Enroll Category</button>
                                        </div>
                                    </div>
                                </div>

                                <label class="editor-field">
                                    <span>Product name</span>
                                    <input class="editor-input" id="dashboard-product-title" type="text" maxlength="180" required>
                                </label>

                                <label class="editor-field">
                                    <span>Product details</span>
                                    <textarea class="editor-textarea" id="dashboard-product-description" rows="6" maxlength="1200" required></textarea>
                                </label>

                                <div class="editor-grid">
                                    <label class="editor-field" hidden>
                                        <span>Price</span>
                                        <input class="editor-input" id="dashboard-product-price" type="text" maxlength="120" placeholder="PHP 0.00">
                                    </label>

                                    <div class="editor-field editor-toggle-field">
                                        <span>Global price hider</span>
                                        <label class="editor-toggle" for="dashboard-product-price-visible">
                                            <input id="dashboard-product-price-visible" type="checkbox">
                                            <span class="editor-toggle-body">
                                                <span class="editor-toggle-copy">
                                                    <strong>Hide prices on all hardware products</strong>
                                                    <small>Turn this on to hide every product price on the hardware storefront. Turn it off to show all prices again.</small>
                                                </span>
                                                <span class="editor-toggle-status" aria-hidden="true"></span>
                                            </span>
                                            <span class="editor-toggle-track" aria-hidden="true"></span>
                                        </label>
                                    </div>

                                    <label class="editor-field">
                                        <span>Image URL</span>
                                        <input class="editor-input" id="dashboard-product-image-url" type="url" placeholder="https://example.com/product-image.jpg">
                                    </label>
                                </div>

                                <label class="editor-field">
                                    <span>Upload image</span>
                                    <input class="editor-file" id="dashboard-product-image-file" type="file" accept="image/*">
                                    <p class="editor-help">Choose a file to upload it to your Supabase storage bucket, or leave this empty and paste a hosted image URL.</p>
                                </label>

                                <p class="editor-status" id="dashboard-editor-status" role="status" aria-live="polite"></p>

                                <div class="editor-actions">
                                    <button class="button secondary" id="dashboard-reset" type="button">Reset Changes</button>
                                    <button class="button danger" id="dashboard-delete" type="button">Delete Product</button>
                                    <button class="button primary" id="dashboard-save" type="submit">Save Product</button>
                                </div>
                            </fieldset>
                        </form>

                        <aside class="preview-card" aria-label="Product preview">
                            <img id="dashboard-preview-image" alt="Selected product preview">
                            <div class="editor-chip" id="dashboard-preview-category">Hardware</div>
                            <h3 id="dashboard-preview-title">Select a product</h3>
                            <p id="dashboard-preview-description">The product preview will update as you edit the content.</p>
                            <div class="preview-price" id="dashboard-preview-price" hidden>No price yet</div>
                        </aside>
                    </div>
                </section>
            </section>

            <section class="dashboard-section" id="organization-dashboard">
                <section class="access-banner" aria-live="polite">
                    <div>
                        <strong id="org-dashboard-access-title">Checking your organization chart access...</strong>
                        <p id="org-dashboard-access-copy">Sign in with an admin account to edit organization chart names, role details, and images.</p>
                    </div>
                    <div class="access-pill" id="org-dashboard-access-pill">Access status</div>
                </section>

                <section class="workspace">
                    <aside class="panel" aria-labelledby="org-dashboard-members-title">
                        <h2 id="org-dashboard-members-title">Organization Chart Library</h2>
                        <p class="panel-copy">Search the current organization cards and select one to update its image or content.</p>

                        <div class="filters">
                            <label class="field" for="org-dashboard-search">
                                <span>Search cards</span>
                                <input class="input" id="org-dashboard-search" type="search" placeholder="Search by name, role, or section">
                            </label>
                            <label class="field" for="org-dashboard-tier-filter">
                                <span>Tier</span>
                                <select class="select" id="org-dashboard-tier-filter">
                                    <option value="all">All tiers</option>
                                </select>
                            </label>
                        </div>

                        <div class="list-summary">
                            <strong id="org-dashboard-list-title">0 cards</strong>
                            <span id="org-dashboard-list-copy">Loading organization chart records...</span>
                        </div>

                        <p class="empty-state" id="org-dashboard-empty-state" hidden>No organization cards match your current filters.</p>
                        <div class="product-list" id="org-dashboard-list" role="listbox" aria-label="Organization chart cards"></div>
                    </aside>

                    <section class="editor-panel" aria-labelledby="org-dashboard-editor-title">
                        <div class="editor-header">
                            <div>
                                <div class="editor-chip" id="org-dashboard-selected-tier">Organization</div>
                                <h2 id="org-dashboard-editor-title">Edit Organization Card</h2>
                                <p id="org-dashboard-editor-copy">Select a card from the left to update its image, title, section label, and role details.</p>
                            </div>
                        </div>

                        <div class="editor-lock" id="org-dashboard-editor-lock" hidden>
                            <strong>Admin access required</strong>
                            <p id="org-dashboard-editor-lock-copy">Log in with an admin account to enable organization chart editing on this page.</p>
                        </div>

                        <div class="editor-layout">
                            <form class="editor-form" id="org-dashboard-form">
                                <fieldset class="editor-fieldset" id="org-dashboard-fieldset">
                                    <div class="editor-grid">
                                        <label class="editor-field">
                                            <span>Card ID</span>
                                            <input class="editor-input" id="org-dashboard-card-id" type="text" readonly>
                                        </label>

                                        <label class="editor-field">
                                            <span>Tier</span>
                                            <input class="editor-input" id="org-dashboard-card-tier" type="text" readonly>
                                        </label>
                                    </div>

                                    <label class="editor-field">
                                        <span>Section label</span>
                                        <input class="editor-input" id="org-dashboard-section" type="text" maxlength="120" required>
                                    </label>

                                    <label class="editor-field">
                                        <span>Card title or name</span>
                                        <input class="editor-input" id="org-dashboard-name" type="text" maxlength="180" required>
                                    </label>

                                    <label class="editor-field">
                                        <span>Role or details</span>
                                        <textarea class="editor-textarea" id="org-dashboard-role" rows="6" maxlength="1200" required></textarea>
                                    </label>

                                    <label class="editor-field">
                                        <span>Image URL</span>
                                        <input class="editor-input" id="org-dashboard-image-url" type="url" placeholder="https://example.com/team-photo.jpg">
                                    </label>

                                    <label class="editor-field">
                                        <span>Upload image</span>
                                        <input class="editor-file" id="org-dashboard-image-file" type="file" accept="image/*">
                                        <p class="editor-help">Choose a file to upload it to your Supabase organization image bucket, or leave this empty and paste a hosted image URL.</p>
                                    </label>

                                    <p class="editor-status" id="org-dashboard-editor-status" role="status" aria-live="polite"></p>

                                    <div class="editor-actions">
                                        <button class="button secondary" id="org-dashboard-reset" type="button">Reset Changes</button>
                                        <button class="button danger" id="org-dashboard-delete" type="button">Delete Card</button>
                                        <button class="button primary" id="org-dashboard-save" type="submit">Save Card</button>
                                    </div>
                                </fieldset>
                            </form>

                            <aside class="preview-card" aria-label="Organization card preview">
                                <img id="org-dashboard-preview-image" alt="Selected organization card preview">
                                <div class="editor-chip" id="org-dashboard-preview-section">Organization</div>
                                <h3 id="org-dashboard-preview-title">Select an organization card</h3>
                                <p id="org-dashboard-preview-description">The organization card preview will update as you edit the content.</p>
                                <div class="preview-price" id="org-dashboard-persistence">Checking organization storage...</div>
                            </aside>
                        </div>
                    </section>
                </section>
            </section>

            <p class="footer-note">Run both Supabase setup SQL files in this project, make sure your login email has the admin role, and keep the image buckets configured if you want direct file uploads for hardware and organization content.</p>
        </div>
    </main>

    <script src="responsive-nav.js.php"></script>
    <script type="module" src="hardware-dashboard.js.php?v=<?= urlencode((string) $hardwareDashboardScriptVersion) ?>"></script>
    <script type="module" src="organization-dashboard.js.php?v=<?= urlencode((string) $organizationDashboardScriptVersion) ?>"></script>
</body>
</html>
