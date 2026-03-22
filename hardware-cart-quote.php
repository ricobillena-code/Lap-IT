<?php

declare(strict_types=1);

require __DIR__ . '/supabase-server.php';
$composerAutoload = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($composerAutoload)) {
    require_once $composerAutoload;
}

lapit_start_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    lapit_json_response(405, [
        'ok' => false,
        'message' => 'Only POST requests are allowed.',
    ]);
}

lapit_require_same_origin_request();

$session = lapit_require_auth_session();
$profile = lapit_fetch_current_profile($session);
$userId = trim((string) ($profile['id'] ?? ''));

if ($userId === '') {
    lapit_json_response(401, [
        'ok' => false,
        'message' => 'Please log in again before sending a quote request.',
    ]);
}

lapit_assert_quote_request_allowed($profile);

$config = lapit_config();
$recipient = trim((string)($config['quote_email'] ?? ''));
$fromEmail = trim((string)($config['quote_from_email'] ?? ''));
$fromName = trim((string)($config['quote_from_name'] ?? 'LAP IT Website'));
$recipient = str_replace(["\r", "\n"], '', $recipient);
$fromEmail = str_replace(["\r", "\n"], '', $fromEmail);
$fromName = trim(str_replace(["\r", "\n"], ' ', $fromName));

if ($recipient === '' || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
    error_log('[LapIT quote] The quote recipient email is missing or invalid.');
    lapit_json_response(500, [
        'ok' => false,
        'message' => 'Quote requests are temporarily unavailable. Please try again later.',
    ]);
}

$rawBody = file_get_contents('php://input');

if ($rawBody !== false && strlen($rawBody) > 200000) {
    lapit_json_response(413, [
        'ok' => false,
        'message' => 'The quote request is too large for the server to process.',
    ]);
}

$payload = json_decode($rawBody ?: '', true);

if (!is_array($payload)) {
    lapit_json_response(400, [
        'ok' => false,
        'message' => 'The quote request payload is invalid.',
    ]);
}

$cart = $payload['cart'] ?? null;
$page = trim((string)($payload['page'] ?? ''));
$userName = trim(str_replace(["\r", "\n"], ' ', (string)($profile['full_name'] ?? '')));
$userEmail = trim(str_replace(["\r", "\n"], '', (string)($profile['email'] ?? '')));
$page = trim(str_replace(["\r", "\n"], ' ', $page));

if (!is_array($cart) || !$cart) {
    lapit_json_response(400, [
        'ok' => false,
        'message' => 'Add at least one product before sending a quote request.',
    ]);
}

$lines = [];

foreach ($cart as $item) {
    if (!is_array($item)) {
        continue;
    }

    $title = trim((string)($item['title'] ?? ''));
    $category = trim((string)($item['category'] ?? 'Hardware'));
    $price = trim((string)($item['price'] ?? 'Request Quote'));
    $quantity = (int)($item['quantity'] ?? 0);

    if ($title === '' || $quantity < 1) {
        continue;
    }

    $lines[] = sprintf(
        '- %s | %s | Qty: %d | %s',
        $title,
        $category !== '' ? $category : 'Hardware',
        $quantity,
        $price !== '' ? $price : 'Request Quote'
    );
}

if (!$lines) {
    lapit_json_response(400, [
        'ok' => false,
        'message' => 'Your cart items could not be read by the server.',
    ]);
}

$subject = 'Hardware Cart Quote Request';
$messageParts = array_merge([
    'Hello LAP IT,',
    '',
    'A quote request was submitted from the website.',
    '',
    'Customer Details:',
    'Name: ' . ($userName !== '' ? $userName : 'Not provided'),
    'Email: ' . ($userEmail !== '' ? $userEmail : 'Not provided'),
    'User ID: ' . ($userId !== '' ? $userId : 'Not provided'),
    '',
    'Requested Items:',
], $lines);

if ($page !== '') {
    $messageParts[] = '';
    $messageParts[] = 'Page: ' . $page;
}

$message = implode(PHP_EOL, $messageParts);

$delivery = lapit_send_quote_email($config, $recipient, $subject, $message, [
    'from_email' => $fromEmail,
    'from_name' => $fromName,
    'reply_to' => $userEmail,
    'reply_to_name' => $userName,
]);

if (($delivery['ok'] ?? false) !== true) {
    lapit_log_quote_delivery_failure((string) ($delivery['message'] ?? 'Quote delivery failed for an unknown reason.'));
    lapit_json_response(500, [
        'ok' => false,
        'message' => 'The server could not send the quote email right now. Please try again later.',
    ]);
}

lapit_record_quote_request($profile);

lapit_json_response(200, [
    'ok' => true,
    'message' => 'Quote request sent successfully.',
]);

function lapit_assert_quote_request_allowed(array $profile): void
{
    $now = time();
    $cooldownSeconds = 30;
    $windowSeconds = 3600;
    $maxRequestsPerWindow = 5;
    $timestamps = lapit_quote_recent_timestamps($profile, $now, $windowSeconds);
    $lastRequestAt = $timestamps ? max($timestamps) : 0;

    if ($lastRequestAt > 0 && ($now - $lastRequestAt) < $cooldownSeconds) {
        $waitSeconds = $cooldownSeconds - ($now - $lastRequestAt);
        lapit_json_response(429, [
            'ok' => false,
            'message' => sprintf('Please wait %d seconds before sending another quote request.', max(1, $waitSeconds)),
        ]);
    }

    if (count($timestamps) >= $maxRequestsPerWindow) {
        lapit_json_response(429, [
            'ok' => false,
            'message' => 'Too many quote requests were sent from this account. Please try again in about an hour.',
        ]);
    }
}

function lapit_record_quote_request(array $profile): void
{
    $now = time();
    $windowSeconds = 3600;
    $rateKey = lapit_quote_rate_limit_key($profile);
    $rateState = $_SESSION['lapit_quote_rate'] ?? [];

    if (!is_array($rateState)) {
        $rateState = [];
    }

    $timestamps = lapit_quote_recent_timestamps($profile, $now, $windowSeconds);
    $timestamps[] = $now;
    $rateState[$rateKey] = $timestamps;
    $_SESSION['lapit_quote_rate'] = $rateState;
}

function lapit_quote_recent_timestamps(array $profile, int $now, int $windowSeconds): array
{
    $rateKey = lapit_quote_rate_limit_key($profile);
    $rateState = $_SESSION['lapit_quote_rate'] ?? [];
    $timestamps = is_array($rateState[$rateKey] ?? null) ? $rateState[$rateKey] : [];

    return array_values(array_filter(
        array_map('intval', $timestamps),
        static fn (int $timestamp): bool => $timestamp > ($now - $windowSeconds)
    ));
}

function lapit_quote_rate_limit_key(array $profile): string
{
    $userId = trim((string) ($profile['id'] ?? ''));

    if ($userId !== '') {
        return 'user:' . $userId;
    }

    return 'ip:' . trim((string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
}

function lapit_send_quote_email(array $config, string $recipient, string $subject, string $message, array $options = []): array
{
    if (class_exists(\PHPMailer\PHPMailer\PHPMailer::class)) {
        return lapit_send_quote_email_via_phpmailer($config, $recipient, $subject, $message, $options);
    }

    $transport = strtolower(trim((string) ($config['quote_transport'] ?? '')));
    $smtpHost = trim((string) ($config['quote_smtp_host'] ?? ''));

    if ($transport === 'smtp' || $smtpHost !== '') {
        return lapit_send_quote_email_via_smtp($config, $recipient, $subject, $message, $options);
    }

    return lapit_send_quote_email_via_mail($recipient, $subject, $message, $options);
}

function lapit_send_quote_email_via_phpmailer(array $config, string $recipient, string $subject, string $message, array $options = []): array
{
    $transport = strtolower(trim((string) ($config['quote_transport'] ?? '')));
    $smtpHost = trim((string) ($config['quote_smtp_host'] ?? ''));
    $username = trim((string) ($config['quote_smtp_username'] ?? ''));
    $password = (string) ($config['quote_smtp_password'] ?? '');
    $port = max(1, (int) ($config['quote_smtp_port'] ?? 587));
    $encryption = strtolower(trim((string) ($config['quote_smtp_encryption'] ?? 'tls')));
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
            'message' => 'Quote email needs a valid sender address. Set LAPIT_QUOTE_FROM_EMAIL or use an email SMTP username.',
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
                    'message' => 'SMTP is selected for quote emails, but LAPIT_QUOTE_SMTP_HOST is missing.',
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

        $mailer->setFrom($fromEmail, $fromName !== '' ? $fromName : 'LapIT Website');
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
            'message' => 'PHPMailer could not send the quote email: ' . $error->getMessage(),
        ];
    }
}

function lapit_log_quote_delivery_failure(string $message): void
{
    $normalizedMessage = trim(str_replace(["\r", "\n"], ' ', $message));

    if ($normalizedMessage === '') {
        $normalizedMessage = 'Unknown quote delivery error.';
    }

    error_log('[LapIT quote] ' . $normalizedMessage);
}

function lapit_send_quote_email_via_mail(string $recipient, string $subject, string $message, array $options = []): array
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
        'message' => 'The server could not send the quote email. Configure PHP mail or add SMTP settings first.',
    ];
}

function lapit_send_quote_email_via_smtp(array $config, string $recipient, string $subject, string $message, array $options = []): array
{
    $host = trim((string) ($config['quote_smtp_host'] ?? ''));
    $port = max(1, (int) ($config['quote_smtp_port'] ?? 587));
    $username = trim((string) ($config['quote_smtp_username'] ?? ''));
    $password = (string) ($config['quote_smtp_password'] ?? '');
    $encryption = strtolower(trim((string) ($config['quote_smtp_encryption'] ?? 'tls')));
    $fromEmail = trim((string) ($options['from_email'] ?? ''));
    $fromName = trim((string) ($options['from_name'] ?? ''));
    $replyTo = trim((string) ($options['reply_to'] ?? ''));
    $replyToName = trim((string) ($options['reply_to_name'] ?? ''));
    $serverName = trim((string) ($_SERVER['SERVER_NAME'] ?? 'localhost'));

    if ($host === '') {
        return [
            'ok' => false,
            'message' => 'SMTP is selected for quote emails, but LAPIT_QUOTE_SMTP_HOST is missing.',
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

    if ($fromEmail === '') {
        $fromEmail = filter_var($username, FILTER_VALIDATE_EMAIL) ? $username : '';
    }

    if ($fromEmail === '' || !filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
        return [
            'ok' => false,
            'message' => 'Quote email needs a valid sender address. Set LAPIT_QUOTE_FROM_EMAIL or use an email SMTP username.',
        ];
    }

    $remoteHost = $host;
    if ($encryption === 'ssl') {
        $remoteHost = 'ssl://' . $host;
    }

    $socket = @stream_socket_client(
        $remoteHost . ':' . $port,
        $errorNumber,
        $errorMessage,
        20,
        STREAM_CLIENT_CONNECT
    );

    if (!is_resource($socket)) {
        return [
            'ok' => false,
            'message' => sprintf('SMTP connection failed: %s', trim((string) $errorMessage) !== '' ? trim((string) $errorMessage) : 'Unable to reach the mail server.'),
        ];
    }

    stream_set_timeout($socket, 20);

    try {
        lapit_smtp_expect($socket, [220]);
        lapit_smtp_command($socket, 'EHLO ' . $serverName, [250]);

        if ($encryption === 'tls' || $encryption === 'starttls') {
            lapit_smtp_command($socket, 'STARTTLS', [220]);

            $cryptoEnabled = @stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            if ($cryptoEnabled !== true) {
                throw new RuntimeException('Could not enable TLS encryption for SMTP.');
            }

            lapit_smtp_command($socket, 'EHLO ' . $serverName, [250]);
        }

        if ($username !== '' || $password !== '') {
            lapit_smtp_command($socket, 'AUTH LOGIN', [334]);
            lapit_smtp_command($socket, base64_encode($username), [334]);
            lapit_smtp_command($socket, base64_encode($password), [235]);
        }

        lapit_smtp_command($socket, 'MAIL FROM:<' . $fromEmail . '>', [250]);
        lapit_smtp_command($socket, 'RCPT TO:<' . $recipient . '>', [250, 251]);
        lapit_smtp_command($socket, 'DATA', [354]);

        $headers = [
            'Date: ' . gmdate('D, d M Y H:i:s O'),
            'From: ' . lapit_smtp_format_address($fromEmail, $fromName),
            'To: ' . $recipient,
            'Subject: ' . lapit_smtp_encode_header($subject),
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
        ];

        if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
            $headers[] = 'Reply-To: ' . lapit_smtp_format_address($replyTo, $replyToName);
        }

        $data = implode("\r\n", $headers) . "\r\n\r\n" . lapit_smtp_escape_body($message) . "\r\n.";
        lapit_smtp_command($socket, $data, [250]);
        lapit_smtp_command($socket, 'QUIT', [221]);
    } catch (Throwable $error) {
        @fwrite($socket, "QUIT\r\n");
        fclose($socket);

        return [
            'ok' => false,
            'message' => 'SMTP could not send the quote email: ' . $error->getMessage(),
        ];
    }

    fclose($socket);

    return [
        'ok' => true,
    ];
}

function lapit_smtp_command($socket, string $command, array $expectedCodes): array
{
    fwrite($socket, $command . "\r\n");
    return lapit_smtp_expect($socket, $expectedCodes);
}

function lapit_smtp_expect($socket, array $expectedCodes): array
{
    $lines = [];

    while (($line = fgets($socket, 515)) !== false) {
        $lines[] = rtrim($line, "\r\n");

        if (preg_match('/^\d{3}\s/', $line) === 1) {
            break;
        }
    }

    if (!$lines) {
        throw new RuntimeException('The SMTP server did not return a response.');
    }

    $code = (int) substr((string) $lines[0], 0, 3);

    if (!in_array($code, $expectedCodes, true)) {
        throw new RuntimeException(implode(' ', $lines));
    }

    return [
        'code' => $code,
        'lines' => $lines,
    ];
}

function lapit_smtp_format_address(string $email, string $name = ''): string
{
    $email = trim($email);
    $name = trim(preg_replace('/[\r\n]+/', ' ', $name) ?? '');

    if ($name === '') {
        return $email;
    }

    return lapit_smtp_encode_header($name) . ' <' . $email . '>';
}

function lapit_smtp_encode_header(string $value): string
{
    $value = trim(preg_replace('/[\r\n]+/', ' ', $value) ?? '');

    if ($value === '') {
        return '';
    }

    return '=?UTF-8?B?' . base64_encode($value) . '?=';
}

function lapit_smtp_escape_body(string $body): string
{
    $normalized = str_replace(["\r\n", "\r"], "\n", $body);
    $normalized = preg_replace('/^\./m', '..', $normalized) ?? $normalized;
    return str_replace("\n", "\r\n", $normalized);
}
