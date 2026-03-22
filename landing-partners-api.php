<?php

declare(strict_types=1);

require __DIR__ . '/supabase-server.php';

lapit_start_session();

const LAPIT_LANDING_PARTNERS_TABLE = 'landing_partner_items';
const LAPIT_LANDING_PARTNERS_BUCKET = 'landing-partner-images';

$action = strtolower((string) ($_GET['action'] ?? 'records'));
$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

if (lapit_is_state_changing_request($method)) {
    lapit_require_same_origin_request();
}

switch ($action) {
    case 'records':
        if ($method !== 'GET') {
            lapit_json_response(405, [
                'ok' => false,
                'message' => 'Only GET requests are allowed for landing partner records.',
            ]);
        }

        $query = http_build_query([
            'select' => 'partner_key,image_url,details,sort_order,updated_at',
            'order' => 'sort_order.asc,partner_key.asc',
        ], '', '&', PHP_QUERY_RFC3986);
        $response = lapit_supabase_request('/rest/v1/' . LAPIT_LANDING_PARTNERS_TABLE . '?' . $query);

        if ($response['status'] < 200 || $response['status'] >= 300) {
            lapit_json_response(max($response['status'], 400), [
                'ok' => false,
                'message' => lapit_landing_partners_error_message($response, 'load'),
            ]);
        }

        lapit_json_response(200, [
            'ok' => true,
            'records' => is_array($response['json']) ? $response['json'] : [],
        ]);
        break;

    case 'save-record':
        if ($method !== 'POST') {
            lapit_json_response(405, [
                'ok' => false,
                'message' => 'Only POST requests are allowed for saving landing partner records.',
            ]);
        }

        $session = lapit_require_landing_partners_admin_session();
        $payload = lapit_read_json_body();
        $record = is_array($payload['record'] ?? null) ? $payload['record'] : [];
        $partnerKey = lapit_validate_landing_partner_key((string) ($record['partner_key'] ?? $record['partnerKey'] ?? ''));
        $hasImageUrl = array_key_exists('image_url', $record) || array_key_exists('imageUrl', $record);
        $imageUrl = $hasImageUrl ? trim((string) ($record['image_url'] ?? $record['imageUrl'] ?? '')) : null;
        $details = lapit_normalize_landing_partner_details($record['details'] ?? null);
        $sortOrder = lapit_normalize_sort_order($record['sort_order'] ?? $record['sortOrder'] ?? 0);

        if ($partnerKey === '') {
            lapit_json_response(400, [
                'ok' => false,
                'message' => 'A valid partner key is required.',
            ]);
        }

        if ($details === null || trim((string) ($details['name'] ?? '')) === '') {
            lapit_json_response(400, [
                'ok' => false,
                'message' => 'A partner name is required before saving.',
            ]);
        }

        $savePayload = [
            'partner_key' => $partnerKey,
            'details' => $details,
            'sort_order' => $sortOrder,
            'updated_at' => gmdate('c'),
        ];

        if ($hasImageUrl) {
            $savePayload['image_url'] = $imageUrl === '' ? null : $imageUrl;
        }

        $response = lapit_supabase_request(
            '/rest/v1/' . LAPIT_LANDING_PARTNERS_TABLE . '?on_conflict=partner_key&select=' . rawurlencode('partner_key,image_url,details,sort_order,updated_at'),
            'POST',
            (string) ($session['access_token'] ?? ''),
            [
                'Content-Type' => 'application/json',
                'Prefer' => 'resolution=merge-duplicates,return=representation',
            ],
            [$savePayload],
        );

        if ($response['status'] < 200 || $response['status'] >= 300) {
            lapit_json_response(max($response['status'], 400), [
                'ok' => false,
                'message' => lapit_landing_partners_error_message($response, 'save'),
            ]);
        }

        lapit_json_response(200, [
            'ok' => true,
            'record' => is_array($response['json'][0] ?? null) ? $response['json'][0] : null,
        ]);
        break;

    case 'delete-record':
        if ($method !== 'POST') {
            lapit_json_response(405, [
                'ok' => false,
                'message' => 'Only POST requests are allowed for deleting landing partner records.',
            ]);
        }

        $session = lapit_require_landing_partners_admin_session();
        $payload = lapit_read_json_body();
        $partnerKey = lapit_validate_landing_partner_key((string) ($payload['partner_key'] ?? $payload['partnerKey'] ?? ''));

        if ($partnerKey === '') {
            lapit_json_response(400, [
                'ok' => false,
                'message' => 'A valid partner key is required before deleting.',
            ]);
        }

        $response = lapit_supabase_request(
            '/rest/v1/' . LAPIT_LANDING_PARTNERS_TABLE . '?partner_key=eq.' . rawurlencode($partnerKey) . '&select=' . rawurlencode('partner_key'),
            'DELETE',
            (string) ($session['access_token'] ?? ''),
            [
                'Prefer' => 'return=representation',
            ],
        );

        if ($response['status'] < 200 || $response['status'] >= 300) {
            lapit_json_response(max($response['status'], 400), [
                'ok' => false,
                'message' => lapit_landing_partners_error_message($response, 'delete'),
            ]);
        }

        lapit_json_response(200, [
            'ok' => true,
            'partner_key' => $partnerKey,
        ]);
        break;

    case 'upload-image':
        if ($method !== 'POST') {
            lapit_json_response(405, [
                'ok' => false,
                'message' => 'Only POST requests are allowed for landing partner image uploads.',
            ]);
        }

        $session = lapit_require_landing_partners_admin_session();
        $partnerKey = lapit_validate_landing_partner_key((string) ($_POST['partner_key'] ?? ''));
        $imageFile = $_FILES['image'] ?? null;

        if ($partnerKey === '' || !is_array($imageFile)) {
            lapit_json_response(400, [
                'ok' => false,
                'message' => 'A partner image file and partner key are required.',
            ]);
        }

        $validatedImage = lapit_validate_uploaded_image($imageFile);

        if (($validatedImage['ok'] ?? false) !== true) {
            lapit_json_response(400, [
                'ok' => false,
                'message' => (string) ($validatedImage['message'] ?? 'The selected partner image is invalid.'),
            ]);
        }

        $safeName = (string) $validatedImage['safe_name'];
        $path = sprintf('%s/%s-%s', $partnerKey, time(), $safeName);
        $uploadResponse = lapit_upload_public_object(
            LAPIT_LANDING_PARTNERS_BUCKET,
            $path,
            (string) $validatedImage['tmp_name'],
            (string) $validatedImage['mime_type'],
            (string) ($session['access_token'] ?? ''),
        );

        if ($uploadResponse['status'] < 200 || $uploadResponse['status'] >= 300) {
            lapit_json_response(max($uploadResponse['status'], 400), [
                'ok' => false,
                'message' => lapit_landing_partners_error_message($uploadResponse, 'upload'),
            ]);
        }

        lapit_json_response(200, [
            'ok' => true,
            'publicUrl' => lapit_public_storage_url(LAPIT_LANDING_PARTNERS_BUCKET, $path),
        ]);
        break;

    default:
        lapit_json_response(404, [
            'ok' => false,
            'message' => 'Unknown landing partners action.',
        ]);
}

function lapit_require_landing_partners_admin_session(): array
{
    $session = lapit_require_auth_session();
    $profile = lapit_fetch_current_profile($session);
    $role = strtolower(trim((string) ($profile['role'] ?? '')));

    if ($role !== 'admin') {
        lapit_json_response(403, [
            'ok' => false,
            'message' => 'Only admins can manage accredited partners.',
        ]);
    }

    return $session;
}

function lapit_validate_landing_partner_key(string $value): string
{
    $normalized = strtolower(trim($value));

    if ($normalized === '' || preg_match('/^[a-z0-9][a-z0-9\-]{0,79}$/', $normalized) !== 1) {
        return '';
    }

    return $normalized;
}

function lapit_normalize_landing_partner_details(mixed $value): ?array
{
    if (!is_array($value)) {
        return null;
    }

    $details = [];
    $stringFields = [
        'kicker' => ['kicker'],
        'name' => ['name'],
        'description' => ['description'],
    ];

    foreach ($stringFields as $targetField => $sourceFields) {
        foreach ($sourceFields as $sourceField) {
            if (!array_key_exists($sourceField, $value)) {
                continue;
            }

            $normalized = trim((string) $value[$sourceField]);

            if ($normalized !== '') {
                $details[$targetField] = $normalized;
            }

            break;
        }
    }

    $details['featured'] = !empty($value['featured']);

    return $details;
}

function lapit_normalize_sort_order(mixed $value): int
{
    if (is_numeric($value)) {
        return max(0, (int) $value);
    }

    return 0;
}

function lapit_landing_partners_error_message(array $response, string $verb): string
{
    $message = lapit_error_message($response);

    if (preg_match('/landing_partner_items/i', $message)) {
        return 'Supabase could not find public.landing_partner_items. Run supabase_landing_partners.sql in your Supabase SQL editor first.';
    }

    if (preg_match('/new row violates row-level security|permission denied|row-level security/i', $message)) {
        return sprintf(
            'Supabase blocked this %s because your account is not an admin in public.user_roles. Run supabase_make_admin.sql for your login email, then log out and log back in.',
            $verb
        );
    }

    if ($verb === 'upload' && preg_match('/bucket|storage/i', $message)) {
        return 'Image upload needs the landing-partner-images bucket set up in Supabase. Run supabase_landing_partners.sql first.';
    }

    return sprintf('Supabase could not %s the accredited partner record: %s', $verb, $message);
}
