<?php

declare(strict_types=1);

function lapit_start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isSecure = lapit_request_scheme() === 'https';
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_name('lapit_session');
    session_set_cookie_params(lapit_session_cookie_options($isSecure));
    session_cache_limiter('');
    session_start();
}

function lapit_session_cookie_options(?bool $isSecure = null): array
{
    $secure = $isSecure;

    if ($secure === null) {
        $secure = lapit_request_scheme() === 'https';
    }

    return [
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ];
}

function lapit_config(): array
{
    static $config = null;

    if ($config === null) {
        $config = require dirname(__DIR__) . '/private/site-config.php';
    }

    return $config;
}

function lapit_send_common_response_security_headers(): void
{
    if (headers_sent()) {
        return;
    }

    if (function_exists('header_remove')) {
        header_remove('X-Powered-By');
    }

    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

function lapit_send_api_response_security_headers(): void
{
    lapit_send_common_response_security_headers();

    if (headers_sent()) {
        return;
    }

    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');
}

function lapit_json_response(int $status, array $payload): never
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }

    lapit_send_api_response_security_headers();
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    $encodedPayload = lapit_encode_json($payload);

    if ($encodedPayload === null) {
        http_response_code(500);
        $encodedPayload = '{"ok":false,"message":"The server could not encode a JSON response."}';
    }

    echo $encodedPayload;
    exit;
}

function lapit_read_json_body(): array
{
    $rawBody = file_get_contents('php://input');
    $payload = json_decode($rawBody ?: '', true);
    return is_array($payload) ? $payload : [];
}

function lapit_request_headers(): array
{
    static $headers = null;

    if ($headers !== null) {
        return $headers;
    }

    if (function_exists('getallheaders')) {
        $headers = array_change_key_case((array) getallheaders(), CASE_LOWER);
        return $headers;
    }

    $headers = [];

    foreach ($_SERVER as $key => $value) {
        if (!is_string($key) || !str_starts_with($key, 'HTTP_')) {
            continue;
        }

        $name = strtolower(str_replace('_', '-', substr($key, 5)));
        $headers[$name] = (string) $value;
    }

    return $headers;
}

function lapit_request_header(string $name): string
{
    $headers = lapit_request_headers();
    return trim((string) ($headers[strtolower($name)] ?? ''));
}

function lapit_request_scheme(): string
{
    $forwardedProto = trim((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));

    if ($forwardedProto !== '') {
        $firstValue = strtolower(trim(explode(',', $forwardedProto)[0] ?? ''));

        if ($firstValue === 'http' || $firstValue === 'https') {
            return $firstValue;
        }
    }

    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
}

function lapit_request_host(): string
{
    $host = trim((string) ($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? ''));

    if ($host === '') {
        return '';
    }

    return preg_replace('/:\d+$/', '', $host) ?? '';
}

function lapit_default_port_for_scheme(string $scheme): int
{
    return $scheme === 'https' ? 443 : 80;
}

function lapit_request_port(): int
{
    $host = trim((string) ($_SERVER['HTTP_HOST'] ?? ''));

    if ($host !== '' && preg_match('/:(\d+)$/', $host, $matches) === 1) {
        return (int) $matches[1];
    }

    $serverPort = (int) ($_SERVER['SERVER_PORT'] ?? 0);

    if ($serverPort > 0) {
        return $serverPort;
    }

    return lapit_default_port_for_scheme(lapit_request_scheme());
}

function lapit_same_origin_url(string $url): bool
{
    $parts = parse_url($url);

    if (!is_array($parts)) {
        return false;
    }

    $scheme = strtolower((string) ($parts['scheme'] ?? ''));
    $host = strtolower((string) ($parts['host'] ?? ''));
    $port = (int) ($parts['port'] ?? lapit_default_port_for_scheme($scheme));

    if ($scheme === '' || $host === '') {
        return false;
    }

    return $scheme === lapit_request_scheme()
        && $host === strtolower(lapit_request_host())
        && $port === lapit_request_port();
}

function lapit_request_has_same_origin(): bool
{
    $origin = lapit_request_header('origin');

    if ($origin !== '') {
        return lapit_same_origin_url($origin);
    }

    $referer = lapit_request_header('referer');

    if ($referer !== '') {
        return lapit_same_origin_url($referer);
    }

    return false;
}

function lapit_is_state_changing_request(?string $method = null): bool
{
    $method = strtoupper((string) ($method ?? $_SERVER['REQUEST_METHOD'] ?? 'GET'));

    return in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true);
}

function lapit_require_same_origin_request(): void
{
    if (!lapit_is_state_changing_request()) {
        return;
    }

    if (lapit_request_has_same_origin()) {
        return;
    }

    lapit_json_response(403, [
        'ok' => false,
        'message' => 'This request was blocked because it did not originate from the same website.',
    ]);
}

function lapit_validate_uploaded_image(array $file, int $maxBytes = 5242880): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return [
            'ok' => false,
            'message' => 'Could not read the selected image upload.',
        ];
    }

    $tmpName = (string) ($file['tmp_name'] ?? '');
    $size = (int) ($file['size'] ?? 0);

    if ($tmpName === '' || !is_uploaded_file($tmpName)) {
        return [
            'ok' => false,
            'message' => 'The uploaded image could not be verified by the server.',
        ];
    }

    if ($size < 1) {
        return [
            'ok' => false,
            'message' => 'The uploaded image is empty.',
        ];
    }

    if ($size > $maxBytes) {
        return [
            'ok' => false,
            'message' => 'Images must be 5 MB or smaller.',
        ];
    }

    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    $mimeType = '';

    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);

        if ($finfo !== false) {
            $detected = finfo_file($finfo, $tmpName);
            finfo_close($finfo);

            if (is_string($detected)) {
                $mimeType = trim($detected);
            }
        }
    }

    if ($mimeType === '' && function_exists('mime_content_type')) {
        $detected = mime_content_type($tmpName);

        if (is_string($detected)) {
            $mimeType = trim($detected);
        }
    }

    if (!isset($allowedMimes[$mimeType])) {
        return [
            'ok' => false,
            'message' => 'Only JPG, PNG, WEBP, and GIF images are allowed.',
        ];
    }

    if (@getimagesize($tmpName) === false) {
        return [
            'ok' => false,
            'message' => 'The uploaded file is not a valid image.',
        ];
    }

    $baseName = pathinfo((string) ($file['name'] ?? 'image'), PATHINFO_FILENAME);
    $baseName = strtolower((string) preg_replace('/[^a-z0-9_-]+/i', '-', $baseName));
    $baseName = trim($baseName, '-_');
    $baseName = $baseName !== '' ? $baseName : 'image';

    return [
        'ok' => true,
        'tmp_name' => $tmpName,
        'mime_type' => $mimeType,
        'safe_name' => $baseName . '.' . $allowedMimes[$mimeType],
    ];
}

function lapit_client_auth_request(): array
{
    return [
        'access_token' => lapit_request_header('x-lapit-access-token'),
        'refresh_token' => lapit_request_header('x-lapit-refresh-token'),
    ];
}

function lapit_has_client_auth_request(): bool
{
    $request = lapit_client_auth_request();
    return $request['access_token'] !== '' || $request['refresh_token'] !== '';
}

function lapit_supabase_url(string $path = ''): string
{
    $baseUrl = rtrim((string) (lapit_config()['supabase_url'] ?? ''), '/');
    return $baseUrl . '/' . ltrim($path, '/');
}

function lapit_publishable_key(): string
{
    return (string) (lapit_config()['supabase_publishable_key'] ?? '');
}

function lapit_raw_request(string $url, string $method = 'GET', array $headers = [], string|array|null $body = null): array
{
    if (!function_exists('curl_init')) {
        return [
            'status' => 0,
            'headers' => [],
            'body' => '',
            'json' => null,
            'error' => 'The cURL extension is not available on this server.',
        ];
    }

    $curl = curl_init($url);

    if ($curl === false) {
        return [
            'status' => 0,
            'headers' => [],
            'body' => '',
            'json' => null,
            'error' => 'The HTTP client could not be initialized.',
        ];
    }

    $formattedHeaders = [];

    foreach ($headers as $name => $value) {
        if ($value === null || $value === '') {
            continue;
        }

        $formattedHeaders[] = sprintf('%s: %s', $name, $value);
    }

    $requestBody = $body;

    if (is_array($body)) {
        $requestBody = lapit_encode_json($body);

        if ($requestBody === null) {
            curl_close($curl);

            return [
                'status' => 0,
                'headers' => [],
                'body' => '',
                'json' => null,
                'error' => 'The request payload could not be encoded as JSON.',
            ];
        }

        if (!isset($headers['Content-Type'])) {
            $formattedHeaders[] = 'Content-Type: application/json';
        }
    }

    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => strtoupper($method),
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_HEADER => true,
        CURLOPT_TIMEOUT => 45,
        CURLOPT_HTTPHEADER => $formattedHeaders,
    ]);

    if ($requestBody !== null && !in_array(strtoupper($method), ['GET', 'HEAD'], true)) {
        curl_setopt($curl, CURLOPT_POSTFIELDS, $requestBody);
    }

    $response = curl_exec($curl);

    if ($response === false) {
        $error = curl_error($curl);
        curl_close($curl);

        return [
            'status' => 0,
            'headers' => [],
            'body' => '',
            'json' => null,
            'error' => $error,
        ];
    }

    $headerSize = (int) curl_getinfo($curl, CURLINFO_HEADER_SIZE);
    $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    $rawHeaders = substr($response, 0, $headerSize);
    $bodyText = substr($response, $headerSize);
    curl_close($curl);

    return [
        'status' => $status,
        'headers' => lapit_parse_headers($rawHeaders),
        'body' => $bodyText,
        'json' => lapit_decode_json($bodyText),
        'error' => '',
    ];
}

function lapit_supabase_request(string $path, string $method = 'GET', ?string $accessToken = null, array $headers = [], string|array|null $body = null): array
{
    $token = trim((string) ($accessToken ?: lapit_publishable_key()));
    $baseHeaders = [
        'apikey' => lapit_publishable_key(),
        'Authorization' => $token !== '' ? 'Bearer ' . $token : '',
    ];

    return lapit_raw_request(
        lapit_supabase_url($path),
        $method,
        array_merge($baseHeaders, $headers),
        $body,
    );
}

function lapit_parse_headers(string $rawHeaders): array
{
    $headers = [];
    $blocks = preg_split("/\r\n\r\n|\n\n|\r\r/", trim($rawHeaders)) ?: [];
    $lastBlock = $blocks ? end($blocks) : '';

    foreach (preg_split("/\r\n|\n|\r/", (string) $lastBlock) as $line) {
        $parts = explode(':', $line, 2);

        if (count($parts) !== 2) {
            continue;
        }

        $headers[strtolower(trim($parts[0]))] = trim($parts[1]);
    }

    return $headers;
}

function lapit_decode_json(string $body): ?array
{
    if ($body === '') {
        return null;
    }

    $decoded = json_decode($body, true);
    return is_array($decoded) ? $decoded : null;
}

function lapit_encode_json(array $payload): ?string
{
    $encoded = json_encode(
        $payload,
        JSON_INVALID_UTF8_SUBSTITUTE
        | JSON_UNESCAPED_SLASHES
        | JSON_UNESCAPED_UNICODE
    );

    return is_string($encoded) ? $encoded : null;
}

function lapit_error_message(array $response): string
{
    $json = $response['json'] ?? null;

    if (is_array($json)) {
        foreach (['message', 'msg', 'error_description', 'error', 'details'] as $key) {
            $value = $json[$key] ?? null;

            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }
        }
    }

    if (!empty($response['error'])) {
        return (string) $response['error'];
    }

    $body = trim((string) ($response['body'] ?? ''));
    return $body !== '' ? $body : 'Unknown server error.';
}

function lapit_store_auth_session(array $payload): array
{
    lapit_start_session();

    $session = lapit_build_auth_session($payload);

    $_SESSION['lapit_auth'] = $session;
    return $session;
}

function lapit_build_auth_session(array $payload): array
{
    return [
        'access_token' => (string) ($payload['access_token'] ?? ''),
        'refresh_token' => (string) ($payload['refresh_token'] ?? ''),
        'expires_at' => lapit_auth_token_expires_at($payload),
        'user' => is_array($payload['user'] ?? null) ? $payload['user'] : [],
    ];
}

function lapit_store_existing_auth_session(array $session): array
{
    lapit_start_session();
    $_SESSION['lapit_auth'] = $session;
    return $session;
}

function lapit_auth_token_expires_at(array $payload): int
{
    $jwtExpiresAt = lapit_jwt_expires_at((string) ($payload['access_token'] ?? ''));

    if ($jwtExpiresAt > 0) {
        return max($jwtExpiresAt - 60, time());
    }

    return time() + max(((int) ($payload['expires_in'] ?? 3600)) - 60, 0);
}

function lapit_jwt_expires_at(string $token): int
{
    $parts = explode('.', $token);

    if (count($parts) < 2 || trim($parts[1]) === '') {
        return 0;
    }

    $payload = $parts[1];
    $payload .= str_repeat('=', (4 - strlen($payload) % 4) % 4);
    $decoded = base64_decode(strtr($payload, '-_', '+/'), true);

    if ($decoded === false) {
        return 0;
    }

    $json = json_decode($decoded, true);
    $expiresAt = (int) ($json['exp'] ?? 0);

    return $expiresAt > 0 ? $expiresAt : 0;
}

function lapit_promote_session(): void
{
    lapit_start_session();

    if (headers_sent()) {
        return;
    }

    session_regenerate_id(true);
}

function lapit_get_stored_auth_session(): ?array
{
    lapit_start_session();
    $session = $_SESSION['lapit_auth'] ?? null;
    return is_array($session) ? $session : null;
}

function lapit_clear_auth_session(): void
{
    lapit_start_session();
    unset($_SESSION['lapit_auth']);

    if (!headers_sent()) {
        session_regenerate_id(true);
    }
}

function lapit_expire_session_cookie(): void
{
    if (headers_sent()) {
        return;
    }

    $cookieOptions = lapit_session_cookie_options();
    unset($cookieOptions['lifetime']);
    $cookieOptions['expires'] = time() - 3600;
    setcookie(session_name(), '', $cookieOptions);
}

function lapit_logout_auth_session(): void
{
    lapit_start_session();
    $_SESSION = [];
    session_unset();

    if (!headers_sent()) {
        lapit_expire_session_cookie();
    }

    session_destroy();
}

function lapit_refresh_auth_session(string $refreshToken): ?array
{
    $response = lapit_supabase_request(
        '/auth/v1/token?grant_type=refresh_token',
        'POST',
        null,
        ['Content-Type' => 'application/json'],
        [
            'refresh_token' => $refreshToken,
        ],
    );

    if ($response['status'] < 200 || $response['status'] >= 300 || !is_array($response['json'])) {
        return null;
    }

    return lapit_store_auth_session($response['json']);
}

function lapit_bootstrap_auth_session_from_request(bool $allowRefresh = true): ?array
{
    $request = lapit_client_auth_request();
    $accessToken = trim((string) ($request['access_token'] ?? ''));
    $refreshToken = trim((string) ($request['refresh_token'] ?? ''));

    if ($accessToken !== '') {
        $user = lapit_fetch_auth_user($accessToken);

        if ($user && !empty($user['id'])) {
            return lapit_store_existing_auth_session(lapit_build_auth_session([
                'access_token' => $accessToken,
                'refresh_token' => $refreshToken,
                'user' => $user,
            ]));
        }
    }

    if ($allowRefresh && $refreshToken !== '') {
        return lapit_refresh_auth_session($refreshToken);
    }

    return null;
}

function lapit_get_valid_auth_session(bool $allowRefresh = true): ?array
{
    $session = lapit_get_stored_auth_session();
    $request = lapit_client_auth_request();

    if (!$session || empty($session['access_token'])) {
        return lapit_bootstrap_auth_session_from_request($allowRefresh);
    }

    if (empty($session['refresh_token']) && !empty($request['refresh_token'])) {
        $session['refresh_token'] = (string) $request['refresh_token'];
        lapit_store_existing_auth_session($session);
    }

    $expiresAt = (int) ($session['expires_at'] ?? 0);
    if ($expiresAt > (time() + 30)) {
        return $session;
    }

    $refreshToken = trim((string) ($session['refresh_token'] ?? $request['refresh_token'] ?? ''));

    if (!$allowRefresh || $refreshToken === '') {
        return $session;
    }

    $refreshed = lapit_refresh_auth_session($refreshToken);

    if ($refreshed) {
        return $refreshed;
    }

    lapit_clear_auth_session();
    return null;
}

function lapit_require_auth_session(): array
{
    $session = lapit_get_valid_auth_session();

    if (!$session) {
        lapit_json_response(401, [
            'ok' => false,
            'message' => 'Please log in first.',
            'client_session' => null,
        ]);
    }

    return $session;
}

function lapit_require_admin_session(string $message = 'Only admins can do that.'): array
{
    $session = lapit_require_auth_session();
    $profile = lapit_fetch_current_profile($session);
    $role = strtolower(trim((string) ($profile['role'] ?? '')));

    if ($role !== 'admin') {
        lapit_json_response(403, [
            'ok' => false,
            'message' => $message,
        ]);
    }

    return $session;
}

function lapit_fetch_auth_user(string $accessToken): ?array
{
    $response = lapit_supabase_request('/auth/v1/user', 'GET', $accessToken);

    if ($response['status'] < 200 || $response['status'] >= 300 || !is_array($response['json'])) {
        return null;
    }

    return $response['json'];
}

function lapit_public_session_payload(?array $session = null): ?array
{
    $session ??= lapit_get_valid_auth_session(false);

    if (!$session || empty($session['user']) || !is_array($session['user'])) {
        return null;
    }

    $user = $session['user'];

    return [
        'user' => [
            'id' => (string) ($user['id'] ?? ''),
            'email' => (string) ($user['email'] ?? ''),
            'last_sign_in_at' => $user['last_sign_in_at'] ?? null,
        ],
    ];
}

function lapit_basic_profile_payload(?array $session = null): ?array
{
    $session ??= lapit_get_valid_auth_session(false);

    if (!$session || empty($session['user']) || !is_array($session['user'])) {
        return null;
    }

    return lapit_normalize_profile($session['user']);
}

function lapit_client_session_payload(?array $session = null): ?array
{
    $session ??= lapit_get_valid_auth_session(false);

    if (!$session || empty($session['access_token'])) {
        return null;
    }

    return [
        'access_token' => (string) ($session['access_token'] ?? ''),
        'refresh_token' => (string) ($session['refresh_token'] ?? ''),
        'expires_at' => (int) ($session['expires_at'] ?? 0),
    ];
}

function lapit_profile_select_fields(): string
{
    return 'id,email,full_name,avatar_url,last_sign_in_at';
}

function lapit_role_select_fields(): string
{
    return 'role';
}

function lapit_profile_upsert_payload(array $user, array $overrides = []): array
{
    $email = (string) ($overrides['email'] ?? $user['email'] ?? '');
    $fullName = (string) (
        $overrides['full_name']
        ?? $user['user_metadata']['full_name']
        ?? $user['raw_user_meta_data']['full_name']
        ?? $user['full_name']
        ?? ''
    );
    $avatarUrl = $overrides['avatar_url']
        ?? $user['user_metadata']['avatar_url']
        ?? $user['raw_user_meta_data']['avatar_url']
        ?? '';

    return [
        'id' => (string) ($user['id'] ?? ''),
        'email' => $email !== '' ? $email : null,
        'full_name' => $fullName !== '' ? $fullName : null,
        'avatar_url' => $avatarUrl !== '' ? $avatarUrl : null,
        'last_sign_in_at' => $overrides['last_sign_in_at'] ?? ($user['last_sign_in_at'] ?? null),
    ];
}

function lapit_upsert_profile_row(array $user, string $accessToken, array $overrides = []): ?array
{
    $payload = lapit_profile_upsert_payload($user, $overrides);

    if ($payload['id'] === '') {
        return null;
    }

    $response = lapit_supabase_request(
        '/rest/v1/profiles?on_conflict=id&select=' . rawurlencode(lapit_profile_select_fields()),
        'POST',
        $accessToken,
        [
            'Content-Type' => 'application/json',
            'Prefer' => 'resolution=merge-duplicates,return=representation',
        ],
        [$payload],
    );

    if ($response['status'] < 200 || $response['status'] >= 300 || !is_array($response['json'])) {
        return null;
    }

    return is_array($response['json'][0] ?? null) ? $response['json'][0] : null;
}

function lapit_fetch_profile_row(string $userId, string $accessToken): ?array
{
    $query = http_build_query([
        'select' => lapit_profile_select_fields(),
        'id' => 'eq.' . $userId,
    ], '', '&', PHP_QUERY_RFC3986);

    $response = lapit_supabase_request('/rest/v1/profiles?' . $query, 'GET', $accessToken);

    if ($response['status'] < 200 || $response['status'] >= 300 || !is_array($response['json'])) {
        return null;
    }

    return is_array($response['json'][0] ?? null) ? $response['json'][0] : null;
}

function lapit_fetch_role_row(string $userId, string $accessToken): ?array
{
    $query = http_build_query([
        'select' => lapit_role_select_fields(),
        'user_id' => 'eq.' . $userId,
    ], '', '&', PHP_QUERY_RFC3986);

    $response = lapit_supabase_request('/rest/v1/user_roles?' . $query, 'GET', $accessToken);

    if ($response['status'] < 200 || $response['status'] >= 300 || !is_array($response['json'])) {
        return null;
    }

    return is_array($response['json'][0] ?? null) ? $response['json'][0] : null;
}

function lapit_normalize_profile(array $user, ?array $profileRow = null, ?array $roleRow = null): array
{
    $fallbackFullName = (string) (
        $user['user_metadata']['full_name']
        ?? $user['raw_user_meta_data']['full_name']
        ?? $user['full_name']
        ?? ''
    );
    $fallbackAvatar = (string) (
        $user['user_metadata']['avatar_url']
        ?? $user['raw_user_meta_data']['avatar_url']
        ?? ''
    );

    return [
        'id' => (string) ($profileRow['id'] ?? $user['id'] ?? ''),
        'email' => (string) ($profileRow['email'] ?? $user['email'] ?? ''),
        'full_name' => (string) ($profileRow['full_name'] ?? $fallbackFullName),
        'avatar_url' => (string) ($profileRow['avatar_url'] ?? $fallbackAvatar),
        'last_sign_in_at' => $profileRow['last_sign_in_at'] ?? ($user['last_sign_in_at'] ?? null),
        'role' => (string) ($roleRow['role'] ?? 'user'),
    ];
}

function lapit_fetch_current_profile(?array $session = null): ?array
{
    $session ??= lapit_get_valid_auth_session();

    if (!$session || empty($session['access_token'])) {
        return null;
    }

    $accessToken = (string) $session['access_token'];
    $user = lapit_fetch_auth_user($accessToken);

    if (!$user && !empty($session['user']) && is_array($session['user'])) {
        $user = $session['user'];
    }

    if (!$user || empty($user['id'])) {
        return null;
    }

    $session['user'] = $user;
    $_SESSION['lapit_auth'] = $session;

    $profileRow = lapit_upsert_profile_row($user, $accessToken) ?: lapit_fetch_profile_row((string) $user['id'], $accessToken);
    $roleRow = lapit_fetch_role_row((string) $user['id'], $accessToken);

    return lapit_normalize_profile($user, $profileRow, $roleRow);
}

function lapit_upload_public_object(string $bucket, string $path, string $filePath, string $mimeType, string $accessToken): array
{
    $fileContents = file_get_contents($filePath);

    if ($fileContents === false) {
        return [
            'status' => 0,
            'headers' => [],
            'body' => '',
            'json' => null,
            'error' => 'Could not read the uploaded file.',
        ];
    }

    $encodedPath = implode('/', array_map('rawurlencode', explode('/', trim($path, '/'))));

    return lapit_supabase_request(
        '/storage/v1/object/' . rawurlencode($bucket) . '/' . $encodedPath,
        'POST',
        $accessToken,
        [
            'Content-Type' => $mimeType !== '' ? $mimeType : 'application/octet-stream',
            'x-upsert' => 'true',
        ],
        $fileContents,
    );
}

function lapit_public_storage_url(string $bucket, string $path): string
{
    $encodedPath = implode('/', array_map('rawurlencode', explode('/', trim($path, '/'))));
    return lapit_supabase_url('/storage/v1/object/public/' . rawurlencode($bucket) . '/' . $encodedPath);
}
