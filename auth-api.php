<?php

declare(strict_types=1);

require __DIR__ . '/supabase-server.php';

lapit_start_session();

$action = strtolower((string) ($_GET['action'] ?? 'session'));
$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

if (lapit_is_state_changing_request($method)) {
    lapit_require_same_origin_request();
}

switch ($action) {
    case 'session':
        $session = lapit_get_valid_auth_session();
        $profile = $session ? lapit_fetch_current_profile($session) : null;

        lapit_json_response(200, [
            'ok' => true,
            'session' => $session ? lapit_public_session_payload($session) : null,
            'profile' => $profile,
        ]);
        break;

    case 'login':
        if ($method !== 'POST') {
            lapit_json_response(405, [
                'ok' => false,
                'message' => 'Only POST requests are allowed.',
            ]);
        }

        $payload = lapit_read_json_body();
        $email = trim((string) ($payload['email'] ?? ''));
        $password = (string) ($payload['password'] ?? '');

        if ($email === '' || $password === '') {
            lapit_json_response(400, [
                'ok' => false,
                'message' => 'Please enter both your email and password.',
            ]);
        }

        $response = lapit_supabase_request(
            '/auth/v1/token?grant_type=password',
            'POST',
            null,
            ['Content-Type' => 'application/json'],
            [
                'email' => $email,
                'password' => $password,
            ],
        );

        if ($response['status'] < 200 || $response['status'] >= 300 || !is_array($response['json'])) {
            lapit_clear_auth_session();
            lapit_json_response(max($response['status'], 400), [
                'ok' => false,
                'message' => lapit_error_message($response),
            ]);
        }

        lapit_promote_session();
        $session = lapit_store_auth_session($response['json']);
        $profile = lapit_basic_profile_payload($session);

        lapit_json_response(200, [
            'ok' => true,
            'session' => lapit_public_session_payload($session),
            'profile' => $profile,
        ]);
        break;

    case 'signup':
        if ($method !== 'POST') {
            lapit_json_response(405, [
                'ok' => false,
                'message' => 'Only POST requests are allowed.',
            ]);
        }

        $payload = lapit_read_json_body();
        $fullName = trim((string) ($payload['fullName'] ?? ''));
        $email = trim((string) ($payload['email'] ?? ''));
        $password = (string) ($payload['password'] ?? '');
        $redirectTo = trim((string) ($payload['redirectTo'] ?? ''));

        if ($fullName === '' || $email === '' || $password === '') {
            lapit_json_response(400, [
                'ok' => false,
                'message' => 'Please enter your full name, email, and password.',
            ]);
        }

        $headers = [
            'Content-Type' => 'application/json',
        ];

        if ($redirectTo !== '') {
            $headers['redirect_to'] = $redirectTo;
        }

        $response = lapit_supabase_request(
            '/auth/v1/signup',
            'POST',
            null,
            $headers,
            [
                'email' => $email,
                'password' => $password,
                'data' => [
                    'full_name' => $fullName,
                ],
            ],
        );

        if ($response['status'] < 200 || $response['status'] >= 300 || !is_array($response['json'])) {
            lapit_json_response(max($response['status'], 400), [
                'ok' => false,
                'message' => lapit_error_message($response),
            ]);
        }

        $responseData = $response['json'];
        $session = null;

        if (!empty($responseData['access_token'])) {
            lapit_promote_session();
            $session = lapit_store_auth_session($responseData);
        }

        $profile = $session ? lapit_basic_profile_payload($session) : null;

        lapit_json_response(200, [
            'ok' => true,
            'session' => $session ? lapit_public_session_payload($session) : null,
            'profile' => $profile,
            'needs_verification' => !$session,
        ]);
        break;

    case 'logout':
        if ($method !== 'POST') {
            lapit_json_response(405, [
                'ok' => false,
                'message' => 'Only POST requests are allowed.',
            ]);
        }

        lapit_logout_auth_session();

        lapit_json_response(200, [
            'ok' => true,
            'session' => null,
            'profile' => null,
        ]);
        break;

    default:
        lapit_json_response(404, [
            'ok' => false,
            'message' => 'Unknown auth action.',
        ]);
}
