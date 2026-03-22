<?php

declare(strict_types=1);

require __DIR__ . '/supabase-server.php';

lapit_start_session();
$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

if ($method === 'GET') {
    $session = lapit_get_valid_auth_session();
    $profile = $session ? lapit_fetch_current_profile($session) : null;

    lapit_json_response(200, [
        'ok' => true,
        'session' => $session ? lapit_public_session_payload($session) : null,
        'profile' => $profile,
    ]);
}

if ($method !== 'POST') {
    lapit_json_response(405, [
        'ok' => false,
        'message' => 'Only GET and POST requests are allowed.',
    ]);
}

lapit_require_same_origin_request();

$session = lapit_require_auth_session();
$accessToken = (string) ($session['access_token'] ?? '');
$user = lapit_fetch_auth_user($accessToken);

if (!$user || empty($user['id'])) {
    lapit_clear_auth_session();
    lapit_json_response(401, [
        'ok' => false,
        'message' => 'Please log in again before updating your profile.',
    ]);
}

$fullName = trim((string) ($_POST['full_name'] ?? ''));
$removeAvatar = ($_POST['remove_avatar'] ?? '') === '1';

if ($fullName === '') {
    lapit_json_response(400, [
        'ok' => false,
        'message' => 'Please enter your display name before saving.',
    ]);
}

$avatarUrl = (string) (
    $user['user_metadata']['avatar_url']
    ?? $user['raw_user_meta_data']['avatar_url']
    ?? ''
);

if ($removeAvatar) {
    $avatarUrl = '';
}

if (!empty($_FILES['avatar']) && is_array($_FILES['avatar'])) {
    $avatarFile = $_FILES['avatar'];
    $validatedImage = lapit_validate_uploaded_image($avatarFile);

    if (($validatedImage['ok'] ?? false) !== true) {
        lapit_json_response(400, [
            'ok' => false,
            'message' => (string) ($validatedImage['message'] ?? 'The selected profile photo is invalid.'),
        ]);
    }

    $safeName = (string) $validatedImage['safe_name'];
    $path = sprintf('%s/%s-%s', $user['id'], time(), $safeName);
    $uploadResponse = lapit_upload_public_object(
        'profile-avatars',
        $path,
        (string) $validatedImage['tmp_name'],
        (string) $validatedImage['mime_type'],
        $accessToken,
    );

    if ($uploadResponse['status'] < 200 || $uploadResponse['status'] >= 300) {
        lapit_json_response(max($uploadResponse['status'], 400), [
            'ok' => false,
            'message' => lapit_error_message($uploadResponse),
        ]);
    }

    $avatarUrl = lapit_public_storage_url('profile-avatars', $path);
}

$updateUserResponse = lapit_supabase_request(
    '/auth/v1/user',
    'PUT',
    $accessToken,
    ['Content-Type' => 'application/json'],
    [
        'data' => [
            'full_name' => $fullName,
            'avatar_url' => $avatarUrl !== '' ? $avatarUrl : null,
        ],
    ],
);

if ($updateUserResponse['status'] < 200 || $updateUserResponse['status'] >= 300) {
    lapit_json_response(max($updateUserResponse['status'], 400), [
        'ok' => false,
        'message' => lapit_error_message($updateUserResponse),
    ]);
}

$latestUser = lapit_fetch_auth_user($accessToken) ?: $user;
$profileRow = lapit_upsert_profile_row($latestUser, $accessToken, [
    'full_name' => $fullName,
    'avatar_url' => $avatarUrl,
]);
$roleRow = lapit_fetch_role_row((string) $latestUser['id'], $accessToken);

$session['user'] = $latestUser;
$_SESSION['lapit_auth'] = $session;

lapit_json_response(200, [
    'ok' => true,
    'session' => lapit_public_session_payload($session),
    'profile' => lapit_normalize_profile($latestUser, $profileRow, $roleRow),
]);
