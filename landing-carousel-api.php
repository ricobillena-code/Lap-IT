<?php

declare(strict_types=1);

require __DIR__ . '/supabase-server.php';

lapit_start_session();

const LAPIT_LANDING_CAROUSEL_TABLE = 'landing_carousel_images';
const LAPIT_LANDING_CAROUSEL_BUCKET = 'landing-carousel-images';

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
                'message' => 'Only GET requests are allowed for landing carousel records.',
            ]);
        }

        $query = http_build_query([
            'select' => 'slide_key,image_url,details,updated_at',
            'order' => 'slide_key',
        ], '', '&', PHP_QUERY_RFC3986);
        $response = lapit_supabase_request('/rest/v1/' . LAPIT_LANDING_CAROUSEL_TABLE . '?' . $query);

        if ($response['status'] < 200 || $response['status'] >= 300) {
            lapit_json_response(max($response['status'], 400), [
                'ok' => false,
                'message' => lapit_landing_carousel_error_message($response, 'load'),
            ]);
        }

        $records = [];

        foreach (is_array($response['json']) ? $response['json'] : [] as $record) {
            $normalizedRecord = lapit_normalize_landing_carousel_record($record);

            if ($normalizedRecord !== null) {
                $records[] = $normalizedRecord;
            }
        }

        lapit_json_response(200, [
            'ok' => true,
            'records' => $records,
        ]);
        break;

    case 'save-record':
        if ($method !== 'POST') {
            lapit_json_response(405, [
                'ok' => false,
                'message' => 'Only POST requests are allowed for saving landing carousel records.',
            ]);
        }

        $session = lapit_require_landing_carousel_admin_session();
        $payload = lapit_read_json_body();
        $record = is_array($payload['record'] ?? null) ? $payload['record'] : [];
        $slideKey = lapit_validate_landing_carousel_slide_key((string) ($record['slide_key'] ?? $record['slideKey'] ?? ''));
        $hasImageUrl = array_key_exists('image_url', $record) || array_key_exists('imageUrl', $record);
        $imageUrl = $hasImageUrl ? trim((string) ($record['image_url'] ?? $record['imageUrl'] ?? '')) : null;
        $details = lapit_normalize_landing_carousel_details($record['details'] ?? null);

        if ($slideKey === '') {
            lapit_json_response(400, [
                'ok' => false,
                'message' => 'A valid carousel slide key is required.',
            ]);
        }

        if (($imageUrl === null || $imageUrl === '') && $details === null) {
            lapit_json_response(400, [
                'ok' => false,
                'message' => 'Add an image URL or slide details before saving the landing carousel record.',
            ]);
        }

        $savePayload = [
            'slide_key' => $slideKey,
            'updated_at' => gmdate('c'),
        ];

        if ($hasImageUrl) {
            $savePayload['image_url'] = $imageUrl === '' ? null : $imageUrl;
        }

        if ($details !== null) {
            $savePayload['details'] = $details;
        }

        $response = lapit_supabase_request(
            '/rest/v1/' . LAPIT_LANDING_CAROUSEL_TABLE . '?on_conflict=slide_key&select=' . rawurlencode('slide_key,image_url,details,updated_at'),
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
                'message' => lapit_landing_carousel_error_message($response, 'save'),
            ]);
        }

        $savedRecord = lapit_normalize_landing_carousel_record($response['json'][0] ?? null);

        lapit_json_response(200, [
            'ok' => true,
            'record' => $savedRecord,
        ]);
        break;

    case 'upload-image':
        if ($method !== 'POST') {
            lapit_json_response(405, [
                'ok' => false,
                'message' => 'Only POST requests are allowed for landing carousel image uploads.',
            ]);
        }

        $session = lapit_require_landing_carousel_admin_session();
        $slideKey = lapit_validate_landing_carousel_slide_key((string) ($_POST['slide_key'] ?? ''));
        $imageFile = $_FILES['image'] ?? null;

        if ($slideKey === '' || !is_array($imageFile)) {
            lapit_json_response(400, [
                'ok' => false,
                'message' => 'A carousel image file and slide key are required.',
            ]);
        }

        $validatedImage = lapit_validate_uploaded_image($imageFile);

        if (($validatedImage['ok'] ?? false) !== true) {
            lapit_json_response(400, [
                'ok' => false,
                'message' => (string) ($validatedImage['message'] ?? 'The selected carousel image is invalid.'),
            ]);
        }

        $safeName = (string) $validatedImage['safe_name'];
        $path = sprintf('%s/%s-%s', $slideKey, time(), $safeName);
        $uploadResponse = lapit_upload_public_object(
            LAPIT_LANDING_CAROUSEL_BUCKET,
            $path,
            (string) $validatedImage['tmp_name'],
            (string) $validatedImage['mime_type'],
            (string) ($session['access_token'] ?? ''),
        );

        if ($uploadResponse['status'] < 200 || $uploadResponse['status'] >= 300) {
            lapit_json_response(max($uploadResponse['status'], 400), [
                'ok' => false,
                'message' => lapit_landing_carousel_error_message($uploadResponse, 'upload'),
            ]);
        }

        lapit_json_response(200, [
            'ok' => true,
            'publicUrl' => lapit_public_storage_url(LAPIT_LANDING_CAROUSEL_BUCKET, $path),
        ]);
        break;

    default:
        lapit_json_response(404, [
            'ok' => false,
            'message' => 'Unknown landing carousel action.',
        ]);
}

function lapit_require_landing_carousel_admin_session(): array
{
    $session = lapit_require_auth_session();
    $profile = lapit_fetch_current_profile($session);
    $role = strtolower(trim((string) ($profile['role'] ?? '')));

    if ($role !== 'admin') {
        lapit_json_response(403, [
            'ok' => false,
            'message' => 'Only admins can manage landing carousel images.',
        ]);
    }

    return $session;
}

function lapit_validate_landing_carousel_slide_key(string $value): string
{
    $normalized = strtolower(trim($value));

    if ($normalized === '' || preg_match('/^[a-z0-9][a-z0-9\-]{0,63}$/', $normalized) !== 1) {
        return '';
    }

    return $normalized;
}

function lapit_normalize_landing_carousel_details(mixed $value): ?array
{
    if (!is_array($value)) {
        return null;
    }

    $details = [];
    $stringFields = [
        'tag' => ['tag'],
        'title' => ['title'],
        'description' => ['description'],
        'link_label' => ['link_label', 'linkLabel'],
        'link_href' => ['link_href', 'linkHref'],
    ];

    foreach ($stringFields as $targetField => $sourceFields) {
        foreach ($sourceFields as $sourceField) {
            if (!array_key_exists($sourceField, $value)) {
                continue;
            }

            $normalized = trim((string) $value[$sourceField]);

            if ($targetField === 'link_href') {
                $normalized = lapit_normalize_landing_carousel_link_href($normalized);
            }

            if ($normalized !== '') {
                $details[$targetField] = $normalized;
            }

            break;
        }
    }

    if (array_key_exists('chips', $value)) {
        $chips = [];
        $sourceChips = is_array($value['chips']) ? $value['chips'] : [];

        foreach ($sourceChips as $chip) {
            $normalizedChip = trim((string) $chip);

            if ($normalizedChip !== '') {
                $chips[] = $normalizedChip;
            }
        }

        $details['chips'] = array_values(array_slice($chips, 0, 8));
    }

    return $details;
}

function lapit_normalize_landing_carousel_record(mixed $value): ?array
{
    if (!is_array($value)) {
        return null;
    }

    $slideKey = lapit_validate_landing_carousel_slide_key((string) ($value['slide_key'] ?? $value['slideKey'] ?? ''));

    if ($slideKey === '') {
        return null;
    }

    $record = [
        'slide_key' => $slideKey,
    ];
    $imageUrl = trim((string) ($value['image_url'] ?? $value['imageUrl'] ?? ''));
    $updatedAt = trim((string) ($value['updated_at'] ?? $value['updatedAt'] ?? ''));
    $details = lapit_normalize_landing_carousel_details($value['details'] ?? null);

    if ($imageUrl !== '') {
        $record['image_url'] = $imageUrl;
    }

    if ($details !== null) {
        $record['details'] = $details;
    }

    if ($updatedAt !== '') {
        $record['updated_at'] = $updatedAt;
    }

    return $record;
}

function lapit_normalize_landing_carousel_link_href(string $value): string
{
    $normalized = trim($value);

    if ($normalized === '' || str_starts_with($normalized, '//')) {
        return '';
    }

    if (preg_match('/^(?:\/|\.\.?\/|#|\?)/', $normalized) === 1) {
        return $normalized;
    }

    if (filter_var($normalized, FILTER_VALIDATE_URL) === false) {
        return '';
    }

    $scheme = strtolower((string) parse_url($normalized, PHP_URL_SCHEME));
    return in_array($scheme, ['http', 'https'], true) ? $normalized : '';
}

function lapit_landing_carousel_error_message(array $response, string $verb): string
{
    $message = lapit_error_message($response);

    if (preg_match('/landing_carousel_images/i', $message)) {
        return 'Supabase could not find public.landing_carousel_images. Run supabase_landing_carousel.sql in your Supabase SQL editor first.';
    }

    if (preg_match('/new row violates row-level security|permission denied|row-level security/i', $message)) {
        return sprintf(
            'Supabase blocked this %s because your account is not an admin in public.user_roles. Run supabase_make_admin.sql for your login email, then log out and log back in.',
            $verb
        );
    }

    if ($verb === 'upload' && preg_match('/bucket|storage/i', $message)) {
        return 'Image upload needs the landing-carousel-images bucket set up in Supabase. Run supabase_landing_carousel.sql first.';
    }

    return sprintf('Supabase could not %s the landing carousel image: %s', $verb, $message);
}
