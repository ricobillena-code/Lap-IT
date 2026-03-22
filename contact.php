<?php

declare(strict_types=1);

require __DIR__ . '/site-bootstrap.php';
require_once __DIR__ . '/supabase-server.php';

$composerAutoload = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($composerAutoload)) {
    require_once $composerAutoload;
}

lapit_start_session();
lapit_send_common_response_security_headers();

$requestMethod = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
$config = lapit_config();
$authSession = lapit_get_valid_auth_session($requestMethod === 'POST');
$viewerProfile = $authSession ? lapit_basic_profile_payload($authSession) : null;
$isAuthenticated = is_array($authSession) && $authSession !== [];
$serviceOptions = [
    'General Inquiry' => 'General Inquiry',
    'Point-of-Sale' => 'Point-of-Sale',
    'PMS System' => 'PMS System',
    'QTRACK Queuing' => 'QTRACK Queuing',
    'Hardware' => 'Hardware',
    'Web Development' => 'Web Development',
    'Multi-service Project' => 'Multi-service Project',
];
$contactEmail = lapit_contact_public_email($config);
$formValues = lapit_contact_default_form_values($viewerProfile);
$fieldErrors = [];
$formStatus = '';
$formMessage = '';

if ($requestMethod === 'POST') {
    if (!$isAuthenticated) {
        $formStatus = 'warning';
        $formMessage = 'Log in or create an account before sending an inquiry.';
    } else {
        $formValues = array_replace($formValues, lapit_contact_read_form($_POST));

        if (!lapit_contact_verify_csrf_token((string) ($_POST['contact_token'] ?? ''))) {
            $formStatus = 'error';
            $formMessage = 'Your session expired before the message could be sent. Please review the form and try again.';
        } elseif ($formValues['website'] !== '') {
            $formStatus = 'success';
            $formMessage = 'Thanks for reaching out. Your message has been received.';
            $formValues = lapit_contact_default_form_values($viewerProfile);
            lapit_contact_refresh_csrf_token();
        } else {
            $fieldErrors = lapit_contact_validate_form($formValues, $serviceOptions);

            if (!$fieldErrors) {
                $rateLimitMessage = lapit_contact_rate_limit_message();

                if ($rateLimitMessage !== '') {
                    $formStatus = 'error';
                    $formMessage = $rateLimitMessage;
                } else {
                    $delivery = lapit_contact_deliver_message($config, $formValues);

                    if (($delivery['ok'] ?? false) === true) {
                        lapit_contact_record_submission();
                        $formStatus = 'success';
                        $formMessage = 'Thanks for contacting LAP IT. Your inquiry has been sent and the team can now review your request.';
                        $formValues = lapit_contact_default_form_values($viewerProfile);
                        lapit_contact_refresh_csrf_token();
                    } else {
                        $deliveryMessage = (string) ($delivery['message'] ?? 'Unknown contact delivery error.');
                        lapit_contact_log_delivery_failure($deliveryMessage);

                        $archived = lapit_contact_archive_submission($formValues, $deliveryMessage);
                        $feedback = lapit_contact_delivery_feedback($deliveryMessage, $contactEmail, $archived);
                        $formStatus = (string) ($feedback['status'] ?? ($archived ? 'warning' : 'error'));
                        $formMessage = (string) ($feedback['message'] ?? '');

                        if ($archived) {
                            lapit_contact_record_submission();
                            $formValues = lapit_contact_default_form_values($viewerProfile);
                            lapit_contact_refresh_csrf_token();
                        }
                    }
                }
            } else {
                $formStatus = 'error';
                $formMessage = 'Please review the highlighted fields and try again.';
            }
        }
    }
}

$contactToken = lapit_contact_issue_csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact LAP IT | Start a Project Conversation</title>
    <meta name="description" content="Contact LAP IT for POS, PMS, QTRACK, hardware, web development, and multi-service rollout inquiries through one practical contact page.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;800&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f4f8fc;
            --surface: rgba(255, 255, 255, 0.78);
            --surface-strong: #ffffff;
            --text: #0d1a2b;
            --muted: #5e7085;
            --primary: #07b8ff;
            --primary-deep: #0977c9;
            --secondary: #00c789;
            --accent: #ff8a1f;
            --line: rgba(13, 26, 43, 0.1);
            --shadow: 0 30px 70px rgba(16, 33, 52, 0.12);
            --radius-lg: 34px;
            --radius-md: 24px;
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

        h1,
        h2,
        h3 {
            margin: 0;
            font-family: "Orbitron", sans-serif;
        }

        p {
            margin: 0;
        }

        .shell {
            width: min(var(--max-width), calc(100% - 24px));
            margin: 0 auto;
        }

        main {
            padding-bottom: 96px;
        }

        .hero {
            padding: 52px 0 28px;
        }

        .hero-surface {
            position: relative;
            display: grid;
            grid-template-columns: minmax(0, 1.08fr) minmax(320px, 0.92fr);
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

        .hero-copy h1 {
            max-width: 11ch;
            font-size: clamp(2.8rem, 6vw, 5rem);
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
            max-width: 64ch;
            margin-top: 22px;
            color: var(--muted);
            font-size: 1.05rem;
            line-height: 1.8;
        }

        .hero-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 24px;
        }

        .hero-badges span {
            display: inline-flex;
            align-items: center;
            min-height: 40px;
            padding: 0 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.82);
            border: 1px solid rgba(13, 26, 43, 0.08);
            color: var(--text);
            font-size: 0.84rem;
            font-weight: 700;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.72);
        }

        .hero-side {
            display: grid;
            gap: 16px;
            align-content: center;
        }

        .signal-card {
            position: relative;
            padding: 20px 20px 18px;
            border: 1px solid var(--line);
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.82);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7);
            overflow: hidden;
        }

        .signal-card::before {
            content: "";
            position: absolute;
            inset: 0 auto auto 20px;
            width: 78px;
            height: 3px;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }

        .signal-label {
            display: block;
            margin-top: 8px;
            color: var(--muted);
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .signal-value {
            display: block;
            margin-top: 10px;
            color: var(--text);
            font-size: 1.28rem;
            font-weight: 700;
            line-height: 1.3;
            word-break: break-word;
        }

        .signal-copy {
            display: block;
            margin-top: 8px;
            color: var(--muted);
            line-height: 1.65;
        }

        .signal-link {
            color: var(--primary-deep);
        }

        .signal-link:hover {
            color: var(--primary);
        }

        .contact-section {
            padding: 10px 0 28px;
        }

        .contact-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.08fr) minmax(320px, 0.92fr);
            gap: 24px;
            align-items: start;
        }

        .form-card,
        .info-card,
        .trust-card {
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            background: var(--surface);
            box-shadow: 0 20px 40px rgba(18, 38, 59, 0.07);
            backdrop-filter: blur(18px);
        }

        .form-card {
            position: relative;
            padding: 0;
            border-color: rgba(92, 225, 255, 0.18);
            background:
                radial-gradient(circle at top right, rgba(7, 184, 255, 0.18), transparent 32%),
                linear-gradient(180deg, rgba(11, 20, 33, 0.98), rgba(6, 12, 21, 0.98));
            box-shadow:
                0 28px 58px rgba(4, 11, 24, 0.34),
                inset 0 1px 0 rgba(255, 255, 255, 0.04);
            overflow: hidden;
            isolation: isolate;
        }

        .form-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(rgba(143, 229, 255, 0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(143, 229, 255, 0.035) 1px, transparent 1px);
            background-size: 100% 24px, 24px 100%;
            opacity: 0.26;
            pointer-events: none;
            z-index: 0;
        }

        .terminal-bar {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 16px 22px;
            border-bottom: 1px solid rgba(143, 229, 255, 0.14);
            background: linear-gradient(180deg, rgba(19, 31, 48, 0.94), rgba(10, 18, 30, 0.94));
        }

        .terminal-controls {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .terminal-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            box-shadow: 0 0 10px currentColor;
        }

        .terminal-dot--close {
            color: #ff6b6b;
            background: currentColor;
        }

        .terminal-dot--minimize {
            color: #ffd166;
            background: currentColor;
        }

        .terminal-dot--expand {
            color: #39d98a;
            background: currentColor;
        }

        .terminal-path {
            color: #8caec5;
            font-family: Consolas, "Courier New", monospace;
            font-size: 0.78rem;
            letter-spacing: 0.08em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .terminal-body {
            position: relative;
            z-index: 1;
            padding: clamp(24px, 4vw, 34px);
        }

        .section-copy--terminal {
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(143, 229, 255, 0.12);
        }

        .section-copy--terminal .eyebrow {
            margin-bottom: 14px;
            color: #7fd6ff;
        }

        .section-copy--terminal .eyebrow::before {
            background: linear-gradient(90deg, #16c7ff, #71ffbf);
            box-shadow: 0 0 18px rgba(22, 199, 255, 0.4);
        }

        .terminal-command {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            padding: 10px 14px;
            border: 1px solid rgba(127, 214, 255, 0.16);
            border-radius: 14px;
            background: rgba(8, 18, 30, 0.72);
            color: #b8f4ff;
            font-family: Consolas, "Courier New", monospace;
            font-size: 0.8rem;
            letter-spacing: 0.04em;
            line-height: 1.5;
        }

        .terminal-command .prompt {
            color: #39d98a;
            font-weight: 700;
        }

        .section-copy h2 {
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 1;
            letter-spacing: -0.05em;
        }

        .section-copy p {
            margin-top: 16px;
            max-width: 66ch;
            color: var(--muted);
            line-height: 1.75;
        }

        .section-copy--terminal h2 {
            color: #f2fbff;
            text-shadow: 0 0 24px rgba(22, 199, 255, 0.08);
        }

        .section-copy--terminal p {
            color: #93a7bb;
        }

        .status-banner {
            margin-top: 22px;
            padding: 16px 18px;
            border-radius: 18px;
            font-size: 0.95rem;
            line-height: 1.65;
        }

        .form-card .status-banner {
            border-radius: 16px;
        }

        .status-banner.success {
            border: 1px solid rgba(0, 199, 137, 0.22);
            background: rgba(0, 199, 137, 0.08);
            color: #066a4a;
        }

        .status-banner.error {
            border: 1px solid rgba(255, 138, 31, 0.22);
            background: rgba(255, 138, 31, 0.08);
            color: #8a4f10;
        }

        .status-banner.warning {
            border: 1px solid rgba(7, 184, 255, 0.22);
            background: rgba(7, 184, 255, 0.08);
            color: #085d97;
        }

        .form-card .status-banner.success {
            border-color: rgba(57, 217, 138, 0.28);
            background: rgba(15, 49, 37, 0.82);
            color: #88efba;
        }

        .form-card .status-banner.error {
            border-color: rgba(255, 138, 31, 0.28);
            background: rgba(59, 28, 10, 0.82);
            color: #ffc387;
        }

        .form-card .status-banner.warning {
            border-color: rgba(114, 224, 255, 0.24);
            background: rgba(9, 31, 49, 0.86);
            color: #a6ebff;
        }

        .contact-auth-gate[hidden],
        .contact-form[hidden] {
            display: none !important;
        }

        .contact-auth-gate {
            display: grid;
            gap: 18px;
            margin-top: 24px;
            padding: 24px;
            border: 1px solid rgba(127, 214, 255, 0.14);
            border-radius: 22px;
            background: rgba(8, 18, 30, 0.72);
        }

        .contact-auth-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            width: fit-content;
            min-height: 34px;
            padding: 0 14px;
            border-radius: 999px;
            background: rgba(114, 224, 255, 0.08);
            color: #9feaff;
            font-family: Consolas, "Courier New", monospace;
            font-size: 0.8rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .contact-auth-badge::before {
            content: ">";
            color: #39d98a;
            font-weight: 700;
        }

        .contact-auth-gate h3 {
            color: #f2fbff;
            font-size: clamp(1.45rem, 3vw, 2rem);
            line-height: 1.15;
            letter-spacing: -0.03em;
        }

        .contact-auth-copy,
        .contact-auth-note {
            color: #93a7bb;
            line-height: 1.75;
        }

        .contact-auth-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .contact-auth-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 54px;
            padding: 0 20px;
            border: 1px solid rgba(127, 214, 255, 0.18);
            border-radius: 14px;
            background: rgba(13, 27, 43, 0.86);
            color: #def7ff;
            font: inherit;
            font-family: Consolas, "Courier New", monospace;
            font-size: 0.88rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            cursor: pointer;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .contact-auth-secondary:hover,
        .contact-auth-secondary:focus-visible {
            transform: translateY(-1px);
            border-color: rgba(114, 224, 255, 0.38);
            box-shadow: 0 18px 28px rgba(7, 184, 255, 0.12);
        }

        .contact-auth-status {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            width: fit-content;
            min-height: 34px;
            padding: 0 14px;
            border-radius: 999px;
            background: rgba(57, 217, 138, 0.1);
            color: #98f0bf;
            font-family: Consolas, "Courier New", monospace;
            font-size: 0.8rem;
            letter-spacing: 0.04em;
        }

        .contact-auth-status::before {
            content: "";
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #39d98a;
            box-shadow: 0 0 12px rgba(57, 217, 138, 0.42);
        }

        .contact-form {
            margin-top: 24px;
        }

        .contact-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .contact-field {
            display: grid;
            gap: 8px;
        }

        .contact-field.full {
            grid-column: 1 / -1;
        }

        .contact-field label {
            color: var(--text);
            font-size: 0.92rem;
            font-weight: 700;
            letter-spacing: 0.01em;
        }

        .form-card .contact-field label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #def7ff;
            font-family: Consolas, "Courier New", monospace;
            font-size: 0.86rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .form-card .contact-field label::before {
            content: ">";
            color: #39d98a;
            font-weight: 700;
        }

        .contact-field input,
        .contact-field select,
        .contact-field textarea {
            width: 100%;
            min-height: 54px;
            padding: 0 16px;
            border: 1px solid rgba(13, 26, 43, 0.12);
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.9);
            color: var(--text);
            font: inherit;
            font-size: 0.96rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .form-card .contact-field input,
        .form-card .contact-field select,
        .form-card .contact-field textarea {
            border-color: rgba(127, 214, 255, 0.16);
            background: linear-gradient(180deg, rgba(13, 27, 43, 0.96), rgba(7, 16, 28, 0.96));
            color: #eefaff;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.03);
        }

        .form-card .contact-field input::placeholder,
        .form-card .contact-field textarea::placeholder {
            color: #60758a;
        }

        .contact-field textarea {
            min-height: 180px;
            padding: 16px;
            resize: vertical;
        }

        .form-card .contact-field textarea {
            min-height: 200px;
        }

        .select-shell {
            position: relative;
        }

        .form-card .select-shell::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 16px;
            background:
                linear-gradient(135deg, rgba(114, 224, 255, 0.18), rgba(57, 217, 138, 0.08));
            opacity: 0;
            transition: opacity 0.2s ease;
            pointer-events: none;
        }

        .form-card .contact-field select {
            appearance: none;
            position: relative;
            z-index: 1;
            padding-right: 72px;
            background-image: linear-gradient(180deg, rgba(13, 27, 43, 0.96), rgba(7, 16, 28, 0.96));
            background-repeat: no-repeat;
            cursor: pointer;
        }

        .form-card .contact-field select:hover {
            border-color: rgba(114, 224, 255, 0.34);
        }

        .form-card .contact-field select::-ms-expand {
            display: none;
        }

        .select-shell-icon {
            position: absolute;
            top: 50%;
            right: 14px;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border: 1px solid rgba(114, 224, 255, 0.16);
            border-radius: 12px;
            background: linear-gradient(180deg, rgba(16, 38, 58, 0.96), rgba(10, 22, 36, 0.96));
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.04);
            transform: translateY(-50%);
            pointer-events: none;
            transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        .select-shell-icon::before {
            content: "";
            width: 9px;
            height: 9px;
            border-right: 2px solid #72e0ff;
            border-bottom: 2px solid #72e0ff;
            transform: rotate(45deg) translate(-1px, -1px);
            transform-origin: center;
        }

        .form-card .select-shell:focus-within::before,
        .form-card .select-shell:hover::before {
            opacity: 1;
        }

        .form-card .select-shell:focus-within .select-shell-icon {
            border-color: rgba(114, 224, 255, 0.34);
            box-shadow:
                0 0 0 4px rgba(22, 199, 255, 0.08),
                inset 0 1px 0 rgba(255, 255, 255, 0.05);
            transform: translateY(-50%) scale(1.02);
        }

        .contact-field input:focus,
        .contact-field select:focus,
        .contact-field textarea:focus {
            outline: none;
            border-color: rgba(7, 184, 255, 0.38);
            box-shadow: 0 0 0 4px rgba(7, 184, 255, 0.12);
            background: #ffffff;
        }

        .form-card .contact-field input:focus,
        .form-card .contact-field select:focus,
        .form-card .contact-field textarea:focus {
            border-color: rgba(114, 224, 255, 0.74);
            box-shadow:
                0 0 0 4px rgba(22, 199, 255, 0.12),
                0 0 32px rgba(7, 184, 255, 0.12);
            background: linear-gradient(180deg, rgba(15, 31, 48, 0.98), rgba(8, 18, 31, 0.98));
        }

        .form-card .contact-field select:focus {
            background-image: linear-gradient(180deg, rgba(15, 31, 48, 0.98), rgba(8, 18, 31, 0.98));
        }

        .contact-field.has-error input,
        .contact-field.has-error select,
        .contact-field.has-error textarea {
            border-color: rgba(255, 138, 31, 0.4);
            box-shadow: 0 0 0 4px rgba(255, 138, 31, 0.08);
        }

        .form-card .contact-field.has-error input,
        .form-card .contact-field.has-error select,
        .form-card .contact-field.has-error textarea {
            border-color: rgba(255, 166, 94, 0.7);
            box-shadow:
                0 0 0 4px rgba(255, 138, 31, 0.12),
                0 0 26px rgba(255, 138, 31, 0.08);
        }

        .form-card .contact-field.has-error .select-shell-icon {
            border-color: rgba(255, 166, 94, 0.54);
        }

        .form-card .contact-field select option,
        .form-card .contact-field select optgroup {
            background: #0b1727;
            color: #ecf9ff;
        }

        .field-help {
            color: var(--muted);
            font-size: 0.84rem;
            line-height: 1.55;
        }

        .form-card .field-help {
            color: #7c90a5;
        }

        .field-error {
            color: #a45512;
            font-size: 0.84rem;
            font-weight: 700;
            line-height: 1.45;
        }

        .form-card .field-error {
            color: #ffbd86;
        }

        .contact-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-top: 22px;
            flex-wrap: wrap;
        }

        .form-card .contact-actions {
            margin-top: 26px;
            padding-top: 18px;
            border-top: 1px solid rgba(127, 214, 255, 0.12);
        }

        .button-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 52px;
            padding: 0 22px;
            border: 0;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--primary-deep), var(--primary));
            color: #ffffff;
            font: inherit;
            font-size: 0.92rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            cursor: pointer;
            box-shadow: 0 16px 28px rgba(7, 119, 201, 0.18);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .form-card .button-primary {
            min-height: 54px;
            padding: 0 20px;
            border-radius: 14px;
            background: linear-gradient(135deg, #0d7fd1, #1bd8ff);
            color: #06111c;
            font-family: Consolas, "Courier New", monospace;
            font-size: 0.88rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            box-shadow:
                0 0 0 1px rgba(191, 247, 255, 0.12),
                0 16px 30px rgba(7, 184, 255, 0.22);
        }

        .button-primary:hover,
        .button-primary:focus-visible {
            transform: translateY(-1px);
            box-shadow: 0 20px 34px rgba(7, 119, 201, 0.24);
        }

        .form-card .button-primary:hover,
        .form-card .button-primary:focus-visible {
            box-shadow:
                0 0 0 1px rgba(191, 247, 255, 0.18),
                0 22px 38px rgba(7, 184, 255, 0.28);
        }

        .contact-actions p {
            max-width: 40ch;
            color: var(--muted);
            font-size: 0.9rem;
            line-height: 1.65;
        }

        .form-card .contact-actions p {
            color: #93a7bb;
        }

        .inline-link {
            color: var(--primary-deep);
            font-weight: 700;
        }

        .inline-link:hover {
            color: var(--primary);
        }

        .form-card .inline-link {
            color: #70e6ff;
        }

        .form-card .inline-link:hover {
            color: #b5f4ff;
        }

        .contact-honeypot {
            position: absolute;
            left: -9999px;
            width: 1px;
            height: 1px;
            overflow: hidden;
        }

        .info-stack {
            display: grid;
            gap: 20px;
        }

        .info-card {
            padding: 24px;
        }

        .info-card--accent {
            background:
                linear-gradient(180deg, rgba(9, 119, 201, 0.08), rgba(255, 255, 255, 0.86)),
                rgba(255, 255, 255, 0.92);
        }

        .card-kicker {
            display: inline-flex;
            align-items: center;
            min-height: 30px;
            padding: 0 12px;
            border-radius: 999px;
            background: rgba(13, 26, 43, 0.06);
            color: var(--primary-deep);
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .info-card h3 {
            margin-top: 16px;
            font-size: 1.38rem;
            line-height: 1.28;
            letter-spacing: -0.03em;
        }

        .info-card p {
            margin-top: 12px;
            color: var(--muted);
            line-height: 1.72;
        }

        .info-list {
            margin: 16px 0 0;
            padding: 0;
            list-style: none;
            display: grid;
            gap: 12px;
        }

        .info-list li {
            position: relative;
            padding-left: 18px;
            color: var(--muted);
            line-height: 1.65;
        }

        .info-list li::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0.68em;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            box-shadow: 0 0 12px rgba(7, 184, 255, 0.22);
        }
 
        .step-list {
            display: grid;
            gap: 12px;
            margin-top: 18px;
        }

        .step-item {
            display: grid;
            grid-template-columns: 42px minmax(0, 1fr);
            gap: 12px;
            align-items: start;
            padding: 14px;
            border-radius: 18px;
            background: rgba(13, 26, 43, 0.04);
        }

        .step-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--primary-deep), var(--primary));
            color: #ffffff;
            font-family: "Orbitron", sans-serif;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .step-copy strong {
            display: block;
            font-size: 0.98rem;
            line-height: 1.4;
        }

        .step-copy span {
            display: block;
            margin-top: 6px;
            color: var(--muted);
            line-height: 1.6;
        }

        .trust-section {
            padding: 6px 0 0;
        }

        .trust-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .trust-card {
            padding: 24px;
        }

        .trust-card h3 {
            margin-top: 14px;
            font-size: 1.16rem;
            line-height: 1.35;
            letter-spacing: -0.02em;
        }

        .trust-card p {
            margin-top: 10px;
            color: var(--muted);
            line-height: 1.68;
        }

        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.65s ease, transform 0.65s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 1080px) {
            .hero-surface,
            .contact-layout,
            .trust-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 760px) {
            .hero {
                padding-top: 32px;
            }

            .hero-copy h1 {
                max-width: 100%;
                font-size: clamp(2.4rem, 12vw, 3.8rem);
            }

            .terminal-bar {
                flex-direction: column;
                align-items: flex-start;
                padding: 14px 18px;
            }

            .terminal-body {
                padding: 22px;
            }

            .contact-auth-actions {
                align-items: stretch;
            }

            .contact-auth-actions .button-primary,
            .contact-auth-secondary {
                width: 100%;
            }

            .contact-form-grid {
                grid-template-columns: 1fr;
            }

            .contact-actions {
                align-items: stretch;
            }

            .button-primary {
                width: 100%;
            }

            .form-card,
            .info-card,
            .trust-card {
                border-radius: 26px;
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

            .button-primary {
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
                        <div class="eyebrow">Contact LAP IT</div>
                        <h1>
                            <span class="hero-highlight">Let us map</span>
                            the right solution mix.
                        </h1>
                        <p>
                            Use this page for practical conversations about point-of-sale systems, PMS, queuing,
                            hardware rollout, web development, or a combined implementation that needs more than one
                            service line working together.
                        </p>
                        <p>
                            The goal is not a generic inbox. It is a clearer starting point for the kind of operational,
                            technical, and support-focused project LAP IT is built to handle.
                        </p>
                        <div class="hero-badges" aria-label="LAP IT service areas">
                            <span>POS</span>
                            <span>PMS</span>
                            <span>QTRACK</span>
                            <span>Hardware</span>
                            <span>Web Development</span>
                        </div>
                    </div>

                    <div class="hero-side reveal">
                        <article class="signal-card">
                            <span class="signal-label">Primary Email</span>
                            <a class="signal-value signal-link" href="mailto:<?php echo htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                            <span class="signal-copy">If the form is unavailable, you can still contact LAP IT directly through email.</span>
                        </article>

                        <article class="signal-card">
                            <span class="signal-label">Working Hours</span>
                            <span class="signal-value">Mon to Fri, 09:00 AM to 06:00 PM</span>
                            <span class="signal-copy">Use the form for project requests, demonstrations, deployment discussions, and service questions.</span>
                        </article>

                        <article class="signal-card">
                            <span class="signal-label">Best Fit</span>
                            <span class="signal-value">Software, hardware, and rollout planning in one thread</span>
                            <span class="signal-copy">This page is especially useful when your inquiry touches more than one LAP IT service area.</span>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="contact-section">
            <div class="shell">
                <div class="contact-layout">
                    <div class="form-card reveal">
                        <div class="terminal-bar" aria-hidden="true">
                            <div class="terminal-controls">
                                <span class="terminal-dot terminal-dot--close"></span>
                                <span class="terminal-dot terminal-dot--minimize"></span>
                                <span class="terminal-dot terminal-dot--expand"></span>
                            </div>
                            <div class="terminal-path">lapit@workspace:~/contact/inquiry-form.php</div>
                        </div>

                        <div class="terminal-body">
                            <div class="section-copy section-copy--terminal">
                                <div class="eyebrow">Inquiry Form</div>
                                <div class="terminal-command">
                                    <span class="prompt">$</span>
                                    <span>./lapit-contact --intake project-details</span>
                                </div>
                                <h2>Start the conversation with the right project details.</h2>
                                <p>
                                    Share the business need, the service area you are looking at, and the kind of support
                                    you want next. That gives LAP IT a clearer path for demos, scoping, and follow-up.
                                </p>
                            </div>

                            <?php if ($formStatus !== '' && $formMessage !== ''): ?>
                                <div class="status-banner <?php echo htmlspecialchars($formStatus, ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php echo htmlspecialchars($formMessage, ENT_QUOTES, 'UTF-8'); ?>
                                </div>
                            <?php endif; ?>

                            <div class="contact-auth-status" data-contact-auth-status<?php echo !$isAuthenticated ? ' hidden' : ''; ?>>
                                Signed in as
                                <span data-contact-auth-email><?php echo htmlspecialchars((string) (($viewerProfile['email'] ?? '') !== '' ? $viewerProfile['email'] : 'your LAP IT account'), ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>

                            <div class="contact-auth-gate" data-contact-auth-gate<?php echo $isAuthenticated ? ' hidden' : ''; ?>>
                                <span class="contact-auth-badge">Secure Access Required</span>
                                <h3>Log in or create an account before sending an inquiry.</h3>
                                <p class="contact-auth-copy">
                                    LAP IT now ties contact inquiries to a real account first, so project discussions,
                                    replies, and follow-up can stay connected to the right user profile.
                                </p>
                                <div class="contact-auth-actions">
                                    <button class="button-primary" type="button" data-auth-role="login">Log In</button>
                                    <button class="contact-auth-secondary" type="button" data-auth-role="signup">Create Account</button>
                                </div>
                                <p class="contact-auth-note">
                                    Once you sign in, this inquiry panel unlocks and you can send the request from this page.
                                </p>
                            </div>

                            <form class="contact-form" method="post" novalidate data-contact-form<?php echo !$isAuthenticated ? ' hidden' : ''; ?>>
                                <input type="hidden" name="contact_token" value="<?php echo htmlspecialchars($contactToken, ENT_QUOTES, 'UTF-8'); ?>">

                                <div class="contact-honeypot" aria-hidden="true">
                                    <label for="contact-website">Website</label>
                                    <input
                                        id="contact-website"
                                        name="website"
                                        type="text"
                                        tabindex="-1"
                                        autocomplete="off"
                                        value="<?php echo htmlspecialchars($formValues['website'], ENT_QUOTES, 'UTF-8'); ?>"
                                    >
                                </div>

                                <div class="contact-form-grid">
                                    <div class="contact-field <?php echo isset($fieldErrors['name']) ? 'has-error' : ''; ?>">
                                        <label for="contact-name">Full Name</label>
                                        <input
                                            id="contact-name"
                                            name="name"
                                            type="text"
                                            maxlength="90"
                                            value="<?php echo htmlspecialchars($formValues['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                            required
                                        >
                                        <?php if (isset($fieldErrors['name'])): ?>
                                            <span class="field-error"><?php echo htmlspecialchars($fieldErrors['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="contact-field <?php echo isset($fieldErrors['email']) ? 'has-error' : ''; ?>">
                                        <label for="contact-email">Email Address</label>
                                        <input
                                            id="contact-email"
                                            name="email"
                                            type="email"
                                            maxlength="120"
                                            value="<?php echo htmlspecialchars($formValues['email'], ENT_QUOTES, 'UTF-8'); ?>"
                                            required
                                        >
                                        <?php if (isset($fieldErrors['email'])): ?>
                                            <span class="field-error"><?php echo htmlspecialchars($fieldErrors['email'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="contact-field <?php echo isset($fieldErrors['company']) ? 'has-error' : ''; ?>">
                                        <label for="contact-company">Company or Organization</label>
                                        <input
                                            id="contact-company"
                                            name="company"
                                            type="text"
                                            maxlength="120"
                                            value="<?php echo htmlspecialchars($formValues['company'], ENT_QUOTES, 'UTF-8'); ?>"
                                        >
                                        <span class="field-help">Optional, but useful when the inquiry is for a real business rollout.</span>
                                        <?php if (isset($fieldErrors['company'])): ?>
                                            <span class="field-error"><?php echo htmlspecialchars($fieldErrors['company'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="contact-field <?php echo isset($fieldErrors['phone']) ? 'has-error' : ''; ?>">
                                        <label for="contact-phone">Phone Number</label>
                                        <input
                                            id="contact-phone"
                                            name="phone"
                                            type="text"
                                            maxlength="40"
                                            value="<?php echo htmlspecialchars($formValues['phone'], ENT_QUOTES, 'UTF-8'); ?>"
                                        >
                                        <span class="field-help">Optional. Add it if you want a faster callback or demo scheduling follow-up.</span>
                                        <?php if (isset($fieldErrors['phone'])): ?>
                                            <span class="field-error"><?php echo htmlspecialchars($fieldErrors['phone'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="contact-field full <?php echo isset($fieldErrors['service']) ? 'has-error' : ''; ?>">
                                        <label for="contact-service">Service Area</label>
                                        <div class="select-shell">
                                            <select id="contact-service" name="service" required>
                                                <?php foreach ($serviceOptions as $serviceValue => $serviceLabel): ?>
                                                    <option value="<?php echo htmlspecialchars($serviceValue, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $formValues['service'] === $serviceValue ? ' selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($serviceLabel, ENT_QUOTES, 'UTF-8'); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <span class="select-shell-icon" aria-hidden="true"></span>
                                        </div>
                                        <span class="field-help">Choose the service line that is closest to the project you want LAP IT to review first.</span>
                                        <?php if (isset($fieldErrors['service'])): ?>
                                            <span class="field-error"><?php echo htmlspecialchars($fieldErrors['service'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="contact-field full <?php echo isset($fieldErrors['message']) ? 'has-error' : ''; ?>">
                                        <label for="contact-message">Project Details</label>
                                        <textarea
                                            id="contact-message"
                                            name="message"
                                            maxlength="2000"
                                            required
                                        ><?php echo htmlspecialchars($formValues['message'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                                        <span class="field-help">Include the business type, the problem you want to solve, and whether you need a demo, rollout, hardware, or a website build.</span>
                                        <?php if (isset($fieldErrors['message'])): ?>
                                            <span class="field-error"><?php echo htmlspecialchars($fieldErrors['message'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="contact-actions">
                                    <button class="button-primary" type="submit">Send Inquiry</button>
                                    <p>
                                        Prefer direct email? You can also reach LAP IT at
                                        <a class="inline-link" href="mailto:<?php echo htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8'); ?>">
                                            <?php echo htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8'); ?>
                                        </a>.
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="info-stack">
                        <article class="info-card reveal">
                            <span class="card-kicker">What We Can Help With</span>
                            <h3>Use one contact point for the full LAP IT service mix.</h3>
                            <p>
                                This page works best for inquiries that need a practical next step instead of a generic
                                introduction. That includes both single-service requests and more connected projects.
                            </p>
                            <ul class="info-list">
                                <li>POS deployment discussions and product demonstrations</li>
                                <li>PMS and hospitality workflow requirements</li>
                                <li>QTRACK queue handling and service counter planning</li>
                                <li>Hardware bundles, devices, networking, and business setup needs</li>
                                <li>Landing pages, portals, and web development requests</li>
                                <li>Multi-service projects that combine software, hardware, and rollout support</li>
                            </ul>
                        </article>

                        <article class="info-card reveal">
                            <span class="card-kicker">How This Flows</span>
                            <h3>Keep the first message clear, and the next step gets easier.</h3>
                            <div class="step-list" aria-label="Contact process steps">
                                <div class="step-item">
                                    <span class="step-badge">01</span>
                                    <div class="step-copy">
                                        <strong>Tell LAP IT what you need.</strong>
                                        <span>Share the service area, project type, and the business problem you want to solve.</span>
                                    </div>
                                </div>
                                <div class="step-item">
                                    <span class="step-badge">02</span>
                                    <div class="step-copy">
                                        <strong>Match the inquiry to the right solution mix.</strong>
                                        <span>The contact details make it easier to direct the conversation toward demo, scope, or deployment support.</span>
                                    </div>
                                </div>
                                <div class="step-item">
                                    <span class="step-badge">03</span>
                                    <div class="step-copy">
                                        <strong>Move into the practical next step.</strong>
                                        <span>That may be a follow-up email, project discussion, hardware conversation, or a more focused requirements exchange.</span>
                                    </div>
                                </div>
                            </div>
                        </article>

                        <article class="info-card info-card--accent reveal">
                            <span class="card-kicker">Direct Contact</span>
                            <h3>Need the fastest route?</h3>
                            <p>
                                If the inquiry is straightforward or urgent, you can contact LAP IT directly using the
                                email below during business hours.
                            </p>
                            <ul class="info-list">
                                <li><a class="inline-link" href="mailto:<?php echo htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8'); ?></a></li>
                                <li>Monday to Friday</li>
                                <li>09:00 AM to 06:00 PM</li>
                            </ul>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="trust-section">
            <div class="shell">
                <div class="trust-grid reveal">
                    <article class="trust-card">
                        <span class="card-kicker">Clear Scope</span>
                        <h3>Better project details lead to better recommendations.</h3>
                        <p>
                            The more clearly the business context is described, the easier it is to identify whether the
                            right next step is software, hardware, web work, or a combination of all three.
                        </p>
                    </article>

                    <article class="trust-card">
                        <span class="card-kicker">Operational Fit</span>
                        <h3>Requests are framed around actual deployment use, not just feature lists.</h3>
                        <p>
                            LAP IT is strongest when the conversation stays tied to workflows, counters, rooms, queues,
                            devices, and the real business environment the system will support.
                        </p>
                    </article>

                    <article class="trust-card">
                        <span class="card-kicker">One Practical Thread</span>
                        <h3>Software, hardware, and web can be discussed together when needed.</h3>
                        <p>
                            That keeps the contact experience aligned with how LAP IT already positions the wider service
                            mix across the website.
                        </p>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/partials/site-footer.php'; ?>

    <script type="module" src="supabase-auth.js.php"></script>
    <script src="responsive-nav.js.php?v=20260321a"></script>
    <script>
        const contactInquiryForm = document.querySelector("[data-contact-form]");
        const contactAuthGate = document.querySelector("[data-contact-auth-gate]");
        const contactAuthStatus = document.querySelector("[data-contact-auth-status]");
        const contactAuthEmail = document.querySelector("[data-contact-auth-email]");
        const contactNameInput = document.getElementById("contact-name");
        const contactEmailInput = document.getElementById("contact-email");
        const initialContactAuthState = <?php echo $isAuthenticated ? 'true' : 'false'; ?>;
        let resolvedStoredContactAuthState = false;

        function readStoredContactAuthState() {
            try {
                const rawState = window.sessionStorage.getItem("lapit-auth-state");

                if (!rawState) {
                    return null;
                }

                const parsedState = JSON.parse(rawState);
                const user = parsedState && parsedState.session && parsedState.session.user
                    ? parsedState.session.user
                    : null;

                if (!user || (!user.id && !user.email)) {
                    return null;
                }

                return parsedState;
            } catch {
                return null;
            }
        }

        function syncContactInquiryGate() {
            if (!contactInquiryForm || !contactAuthGate) {
                return;
            }

            const authState = readStoredContactAuthState();
            if (authState) {
                resolvedStoredContactAuthState = true;
            }

            const isAuthenticated = authState
                ? true
                : (!resolvedStoredContactAuthState && initialContactAuthState);
            const profile = authState && authState.profile ? authState.profile : null;
            const user = authState && authState.session && authState.session.user ? authState.session.user : null;
            const displayEmail = String((user && user.email) || (profile && profile.email) || "").trim();
            const displayName = String((profile && profile.full_name) || "").trim();

            contactInquiryForm.hidden = !isAuthenticated;
            contactAuthGate.hidden = isAuthenticated;

            if (contactAuthStatus) {
                contactAuthStatus.hidden = !isAuthenticated;
            }

            if (contactAuthEmail && isAuthenticated) {
                contactAuthEmail.textContent = displayEmail !== "" ? displayEmail : "your LAP IT account";
            }

            if (!isAuthenticated) {
                return;
            }

            if (contactNameInput && contactNameInput.value.trim() === "" && displayName !== "") {
                contactNameInput.value = displayName;
            }

            if (contactEmailInput && contactEmailInput.value.trim() === "" && displayEmail !== "") {
                contactEmailInput.value = displayEmail;
            }
        }

        syncContactInquiryGate();
        window.addEventListener("focus", syncContactInquiryGate);
        document.addEventListener("visibilitychange", () => {
            if (!document.hidden) {
                syncContactInquiryGate();
            }
        });
        window.setInterval(syncContactInquiryGate, 1200);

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
<?php

function lapit_contact_default_form_values(?array $viewerProfile = null): array
{
    $defaultName = lapit_contact_clean_line((string) ($viewerProfile['full_name'] ?? ''));
    $defaultEmail = lapit_contact_clean_email((string) ($viewerProfile['email'] ?? ''));

    return [
        'name' => $defaultName,
        'email' => $defaultEmail,
        'phone' => '',
        'company' => '',
        'service' => 'General Inquiry',
        'message' => '',
        'website' => '',
    ];
}

function lapit_contact_read_form(array $source): array
{
    return [
        'name' => lapit_contact_clean_line((string) ($source['name'] ?? '')),
        'email' => lapit_contact_clean_email((string) ($source['email'] ?? '')),
        'phone' => lapit_contact_clean_line((string) ($source['phone'] ?? '')),
        'company' => lapit_contact_clean_line((string) ($source['company'] ?? '')),
        'service' => lapit_contact_clean_line((string) ($source['service'] ?? '')),
        'message' => lapit_contact_clean_multiline((string) ($source['message'] ?? '')),
        'website' => lapit_contact_clean_line((string) ($source['website'] ?? '')),
    ];
}

function lapit_contact_clean_line(string $value): string
{
    $value = str_replace(["\r", "\n"], ' ', $value);
    $value = preg_replace('/\s+/', ' ', $value) ?? $value;
    return trim($value);
}

function lapit_contact_clean_email(string $value): string
{
    return trim(str_replace(["\r", "\n", ' '], '', $value));
}

function lapit_contact_clean_multiline(string $value): string
{
    $value = str_replace(["\r\n", "\r"], "\n", $value);
    $value = preg_replace("/\n{3,}/", "\n\n", $value) ?? $value;
    return trim($value);
}

function lapit_contact_length(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value);
    }

    return strlen($value);
}

function lapit_contact_validate_form(array $formValues, array $serviceOptions): array
{
    $errors = [];

    if ($formValues['name'] === '') {
        $errors['name'] = 'Enter your full name so LAP IT knows who to reply to.';
    } elseif (lapit_contact_length($formValues['name']) > 90) {
        $errors['name'] = 'Keep the name under 90 characters.';
    }

    if ($formValues['email'] === '') {
        $errors['email'] = 'Enter an email address for the reply.';
    } elseif (!filter_var($formValues['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }

    if ($formValues['company'] !== '' && lapit_contact_length($formValues['company']) > 120) {
        $errors['company'] = 'Keep the company or organization name under 120 characters.';
    }

    if ($formValues['phone'] !== '' && lapit_contact_length($formValues['phone']) > 40) {
        $errors['phone'] = 'Keep the phone number under 40 characters.';
    }

    if (!array_key_exists($formValues['service'], $serviceOptions)) {
        $errors['service'] = 'Choose a valid service area.';
    }

    if ($formValues['message'] === '') {
        $errors['message'] = 'Add a short project summary or business need.';
    } elseif (lapit_contact_length($formValues['message']) < 20) {
        $errors['message'] = 'Add a little more detail so the inquiry is actionable.';
    } elseif (lapit_contact_length($formValues['message']) > 2000) {
        $errors['message'] = 'Keep the message under 2000 characters.';
    }

    return $errors;
}

function lapit_contact_issue_csrf_token(): string
{
    if (!isset($_SESSION['lapit_contact_csrf']) || !is_string($_SESSION['lapit_contact_csrf']) || $_SESSION['lapit_contact_csrf'] === '') {
        $_SESSION['lapit_contact_csrf'] = bin2hex(random_bytes(16));
    }

    return $_SESSION['lapit_contact_csrf'];
}

function lapit_contact_refresh_csrf_token(): void
{
    $_SESSION['lapit_contact_csrf'] = bin2hex(random_bytes(16));
}

function lapit_contact_verify_csrf_token(string $token): bool
{
    $storedToken = $_SESSION['lapit_contact_csrf'] ?? '';

    return is_string($storedToken)
        && $storedToken !== ''
        && $token !== ''
        && hash_equals($storedToken, $token);
}

function lapit_contact_submission_key(): string
{
    return 'ip:' . trim((string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
}

function lapit_contact_recent_submissions(int $now, int $windowSeconds): array
{
    $rateState = $_SESSION['lapit_contact_rate'] ?? [];
    $rateKey = lapit_contact_submission_key();
    $timestamps = is_array($rateState[$rateKey] ?? null) ? $rateState[$rateKey] : [];

    return array_values(array_filter(
        array_map('intval', $timestamps),
        static fn (int $timestamp): bool => $timestamp > ($now - $windowSeconds)
    ));
}

function lapit_contact_rate_limit_message(): string
{
    $now = time();
    $cooldownSeconds = 30;
    $windowSeconds = 3600;
    $maxSubmissions = 5;
    $timestamps = lapit_contact_recent_submissions($now, $windowSeconds);
    $lastSubmissionAt = $timestamps ? max($timestamps) : 0;

    if ($lastSubmissionAt > 0 && ($now - $lastSubmissionAt) < $cooldownSeconds) {
        return sprintf(
            'Please wait %d seconds before sending another inquiry.',
            max(1, $cooldownSeconds - ($now - $lastSubmissionAt))
        );
    }

    if (count($timestamps) >= $maxSubmissions) {
        return 'Too many inquiries were sent from this browser in a short period. Please try again in about an hour.';
    }

    return '';
}

function lapit_contact_record_submission(): void
{
    $now = time();
    $windowSeconds = 3600;
    $rateKey = lapit_contact_submission_key();
    $rateState = $_SESSION['lapit_contact_rate'] ?? [];

    if (!is_array($rateState)) {
        $rateState = [];
    }

    $timestamps = lapit_contact_recent_submissions($now, $windowSeconds);
    $timestamps[] = $now;
    $rateState[$rateKey] = $timestamps;
    $_SESSION['lapit_contact_rate'] = $rateState;
}

function lapit_contact_public_email(array $config): string
{
    $email = trim((string) ($config['contact_email'] ?? $config['quote_email'] ?? ''));

    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return $email;
    }

    return 'sanaminatozaki03000@gmail.com';
}

function lapit_contact_deliver_message(array $config, array $formValues): array
{
    $recipient = lapit_contact_public_email($config);
    $fromEmail = trim((string) ($config['contact_from_email'] ?? $config['quote_from_email'] ?? ''));
    $fromName = trim((string) ($config['contact_from_name'] ?? $config['quote_from_name'] ?? 'LAP IT Website'));

    if ($recipient === '' || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
        return [
            'ok' => false,
            'message' => 'The configured contact recipient email is invalid.',
        ];
    }

    $subject = 'LAP IT Contact Inquiry - ' . ($formValues['service'] !== '' ? $formValues['service'] : 'General Inquiry');
    $message = implode(PHP_EOL, [
        'Hello LAP IT,',
        '',
        'A new contact inquiry was submitted from the website.',
        '',
        'Contact Details:',
        'Name: ' . ($formValues['name'] !== '' ? $formValues['name'] : 'Not provided'),
        'Email: ' . ($formValues['email'] !== '' ? $formValues['email'] : 'Not provided'),
        'Phone: ' . ($formValues['phone'] !== '' ? $formValues['phone'] : 'Not provided'),
        'Company or Organization: ' . ($formValues['company'] !== '' ? $formValues['company'] : 'Not provided'),
        'Service Area: ' . ($formValues['service'] !== '' ? $formValues['service'] : 'General Inquiry'),
        '',
        'Project Details:',
        $formValues['message'] !== '' ? $formValues['message'] : 'No message provided.',
        '',
        'Page: contact.php',
        'Submitted At: ' . gmdate('Y-m-d H:i:s') . ' UTC',
    ]);

    return lapit_contact_send_email($config, $recipient, $subject, $message, [
        'from_email' => $fromEmail,
        'from_name' => $fromName,
        'reply_to' => $formValues['email'],
        'reply_to_name' => $formValues['name'],
    ]);
}

function lapit_contact_send_email(array $config, string $recipient, string $subject, string $message, array $options = []): array
{
    if (class_exists(\PHPMailer\PHPMailer\PHPMailer::class)) {
        return lapit_contact_send_email_via_phpmailer($config, $recipient, $subject, $message, $options);
    }

    return lapit_contact_send_email_via_mail($recipient, $subject, $message, $options);
}

function lapit_contact_send_email_via_phpmailer(array $config, string $recipient, string $subject, string $message, array $options = []): array
{
    $transport = strtolower(trim((string) ($config['contact_transport'] ?? $config['quote_transport'] ?? '')));
    $smtpHost = trim((string) ($config['contact_smtp_host'] ?? $config['quote_smtp_host'] ?? ''));
    $username = trim((string) ($config['contact_smtp_username'] ?? $config['quote_smtp_username'] ?? ''));
    $password = (string) ($config['contact_smtp_password'] ?? $config['quote_smtp_password'] ?? '');
    $port = max(1, (int) ($config['contact_smtp_port'] ?? $config['quote_smtp_port'] ?? 587));
    $encryption = strtolower(trim((string) ($config['contact_smtp_encryption'] ?? $config['quote_smtp_encryption'] ?? 'tls')));
    $fromEmail = trim((string) ($options['from_email'] ?? ''));
    $fromName = trim((string) ($options['from_name'] ?? ''));
    $replyTo = trim((string) ($options['reply_to'] ?? ''));
    $replyToName = trim((string) ($options['reply_to_name'] ?? ''));

    if ($fromEmail === '') {
        $fromEmail = filter_var($username, FILTER_VALIDATE_EMAIL) ? $username : '';
    }

    if ($fromEmail === '' || !filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
        return [
            'ok' => false,
            'message' => 'Contact email needs a valid sender address. Set LAPIT_QUOTE_FROM_EMAIL or use an email SMTP username.',
        ];
    }

    try {
        $mailer = new \PHPMailer\PHPMailer\PHPMailer(true);
        $mailer->CharSet = 'UTF-8';
        $mailer->isHTML(false);

        if ($transport === 'smtp' || $smtpHost !== '') {
            if ($smtpHost === '') {
                return [
                    'ok' => false,
                    'message' => 'SMTP is selected for contact emails, but LAPIT_QUOTE_SMTP_HOST is missing.',
                ];
            }

            if (($username === '') !== ($password === '')) {
                return [
                    'ok' => false,
                    'message' => $username === ''
                        ? 'SMTP username is missing. Set LAPIT_QUOTE_SMTP_USERNAME first.'
                        : 'SMTP app password is missing. Set LAPIT_QUOTE_SMTP_PASSWORD first.',
                ];
            }

            $mailer->isSMTP();
            $mailer->Host = $smtpHost;
            $mailer->Port = $port;
            $mailer->Timeout = 20;
            $mailer->SMTPAuth = ($username !== '' || $password !== '');

            if ($mailer->SMTPAuth) {
                $mailer->Username = $username;
                $mailer->Password = $password;
            }

            if ($encryption === 'ssl') {
                $mailer->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            } elseif ($encryption === 'tls' || $encryption === 'starttls') {
                $mailer->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            }
        } else {
            $mailer->isMail();
        }

        $mailer->setFrom($fromEmail, $fromName !== '' ? $fromName : 'LAP IT Website');
        $mailer->addAddress($recipient);

        if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
            $mailer->addReplyTo($replyTo, $replyToName);
        }

        $mailer->Subject = $subject;
        $mailer->Body = $message;
        $mailer->send();

        return [
            'ok' => true,
        ];
    } catch (\Throwable $error) {
        return [
            'ok' => false,
            'message' => 'PHPMailer could not send the contact email: ' . $error->getMessage(),
        ];
    }
}

function lapit_contact_send_email_via_mail(string $recipient, string $subject, string $message, array $options = []): array
{
    $headers = [];
    $fromEmail = trim((string) ($options['from_email'] ?? ''));
    $fromName = trim((string) ($options['from_name'] ?? ''));
    $replyTo = trim((string) ($options['reply_to'] ?? ''));
    $replyToName = trim((string) ($options['reply_to_name'] ?? ''));

    if ($fromEmail !== '' && filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
        $headers[] = 'From: ' . ($fromName !== '' ? sprintf('%s <%s>', $fromName, $fromEmail) : $fromEmail);
    }

    if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $headers[] = 'Reply-To: ' . ($replyToName !== '' ? sprintf('%s <%s>', $replyToName, $replyTo) : $replyTo);
    }

    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-Type: text/plain; charset=UTF-8';

    $sent = @mail($recipient, $subject, $message, implode("\r\n", $headers));

    if ($sent) {
        return [
            'ok' => true,
        ];
    }

    return [
        'ok' => false,
        'message' => 'The server could not send the contact email. Configure SMTP or PHP mail first.',
    ];
}

function lapit_contact_log_delivery_failure(string $message): void
{
    $normalizedMessage = trim(str_replace(["\r", "\n"], ' ', $message));

    if ($normalizedMessage === '') {
        $normalizedMessage = 'Unknown contact delivery error.';
    }

    error_log('[LapIT contact] ' . $normalizedMessage);
}

function lapit_contact_delivery_feedback(string $deliveryMessage, string $contactEmail, bool $archived): array
{
    $status = $archived ? 'warning' : 'error';
    $message = $archived
        ? sprintf(
            'Your inquiry was saved on the server, but the email notification could not be sent right now. You can still email LAP IT directly at %s.',
            $contactEmail
        )
        : sprintf(
            'The server could not save or send your inquiry right now. You can still email LAP IT directly at %s.',
            $contactEmail
        );

    if (!lapit_contact_is_local_environment()) {
        return [
            'status' => $status,
            'message' => $message,
        ];
    }

    $hint = lapit_contact_delivery_setup_hint($deliveryMessage);

    if ($hint !== '') {
        $message = ($archived
            ? 'Your inquiry was saved on this server, but outgoing email is not configured yet. '
            : 'The inquiry could not be saved or emailed from this server. ')
            . $hint
            . ' You can still email LAP IT directly at '
            . $contactEmail
            . '.';
    } elseif ($deliveryMessage !== '') {
        $message = ($archived
            ? 'Your inquiry was saved on this server, but the mailer returned: '
            : 'The inquiry could not be saved or emailed. The mailer returned: ')
            . $deliveryMessage
            . ' You can still email LAP IT directly at '
            . $contactEmail
            . '.';
    }

    return [
        'status' => $status,
        'message' => $message,
    ];
}

function lapit_contact_delivery_setup_hint(string $deliveryMessage): string
{
    $normalized = strtolower(trim($deliveryMessage));

    if ($normalized === '') {
        return '';
    }

    if (strpos($normalized, 'smtp password is missing') !== false || strpos($normalized, 'smtp app password is missing') !== false) {
        return 'Add LAPIT_QUOTE_SMTP_PASSWORD or set quote_smtp_password in private/site-config.php to enable Gmail SMTP.';
    }

    if (strpos($normalized, 'smtp username is missing') !== false) {
        return 'Add LAPIT_QUOTE_SMTP_USERNAME or set quote_smtp_username in private/site-config.php before sending mail.';
    }

    if (strpos($normalized, 'smtp is selected') !== false && strpos($normalized, 'host is missing') !== false) {
        return 'Add LAPIT_QUOTE_SMTP_HOST or set quote_smtp_host in private/site-config.php before sending mail.';
    }

    if (strpos($normalized, 'valid sender address') !== false) {
        return 'Set quote_from_email in private/site-config.php to a real sender address, or use an email SMTP username.';
    }

    if (strpos($normalized, 'configure smtp or php mail first') !== false) {
        return 'Configure either Gmail SMTP in private/site-config.php or local PHP mail in php.ini before sending contact inquiries.';
    }

    return '';
}

function lapit_contact_is_local_environment(): bool
{
    $candidates = [
        trim((string) ($_SERVER['REMOTE_ADDR'] ?? '')),
        trim((string) ($_SERVER['SERVER_NAME'] ?? '')),
        trim((string) ($_SERVER['HTTP_HOST'] ?? '')),
    ];

    foreach ($candidates as $candidate) {
        if ($candidate === '') {
            continue;
        }

        $candidate = strtolower($candidate);

        if ($candidate === '127.0.0.1' || $candidate === '::1' || strpos($candidate, 'localhost') !== false) {
            return true;
        }
    }

    return PHP_SAPI === 'cli';
}

function lapit_contact_archive_submission(array $formValues, string $deliveryMessage): bool
{
    $archivePath = lapit_contact_archive_path();

    if ($archivePath === '') {
        return false;
    }

    $record = [
        'submitted_at_utc' => gmdate('c'),
        'name' => $formValues['name'] ?? '',
        'email' => $formValues['email'] ?? '',
        'phone' => $formValues['phone'] ?? '',
        'company' => $formValues['company'] ?? '',
        'service' => $formValues['service'] ?? '',
        'message' => $formValues['message'] ?? '',
        'remote_addr' => trim((string) ($_SERVER['REMOTE_ADDR'] ?? '')),
        'user_agent' => trim((string) ($_SERVER['HTTP_USER_AGENT'] ?? '')),
        'delivery_error' => trim($deliveryMessage),
    ];

    $encoded = json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    if (!is_string($encoded) || $encoded === '') {
        return false;
    }

    return @file_put_contents($archivePath, $encoded . PHP_EOL, FILE_APPEND | LOCK_EX) !== false;
}

function lapit_contact_archive_path(): string
{
    $runtimeRoot = dirname(dirname(dirname(__DIR__))) . DIRECTORY_SEPARATOR . 'lapit-runtime';

    if (!is_dir($runtimeRoot) && !@mkdir($runtimeRoot, 0775, true) && !is_dir($runtimeRoot)) {
        return '';
    }

    $archivePath = $runtimeRoot . DIRECTORY_SEPARATOR . 'contact-submissions.php';

    if (!is_file($archivePath)) {
        $bootstrap = "<?php exit; __halt_compiler(); ?>\n";

        if (@file_put_contents($archivePath, $bootstrap, LOCK_EX) === false) {
            return '';
        }
    }

    return $archivePath;
}
