<?php

declare(strict_types=1);

require __DIR__ . '/supabase-server.php';

lapit_start_session();

$action = strtolower((string) ($_GET['action'] ?? 'records'));
$method = strtoupper((string) $_SERVER['REQUEST_METHOD']);

if (lapit_is_state_changing_request($method)) {
    lapit_require_same_origin_request();
}

switch ($action) {
    case 'records':
        if ($method !== 'GET') {
            lapit_json_response(405, [
                'ok' => false,
                'message' => 'Only GET requests are allowed for organization chart records.',
            ]);
        }

        $query = http_build_query([
            'select' => 'id,type,tier,sort_order,section_label,name,role,image_url,deleted',
            'order' => 'sort_order.asc,id.asc',
        ], '', '&', PHP_QUERY_RFC3986);
        $response = lapit_supabase_request('/rest/v1/organization_chart_records?' . $query);

        if ($response['status'] < 200 || $response['status'] >= 300) {
            lapit_json_response(max($response['status'], 400), [
                'ok' => false,
                'message' => lapit_error_message($response),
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
                'message' => 'Only POST requests are allowed for saving organization chart records.',
            ]);
        }

        $session = lapit_require_admin_session('Only admins can manage organization chart records.');
        $payload = lapit_read_json_body();
        $record = is_array($payload['record'] ?? null) ? $payload['record'] : [];

        $response = lapit_supabase_request(
            '/rest/v1/organization_chart_records?on_conflict=id&select=' . rawurlencode('id,type,tier,sort_order,section_label,name,role,image_url,deleted'),
            'POST',
            (string) ($session['access_token'] ?? ''),
            [
                'Content-Type' => 'application/json',
                'Prefer' => 'resolution=merge-duplicates,return=representation',
            ],
            [$record],
        );

        if ($response['status'] < 200 || $response['status'] >= 300) {
            lapit_json_response(max($response['status'], 400), [
                'ok' => false,
                'message' => lapit_error_message($response),
            ]);
        }

        lapit_json_response(200, [
            'ok' => true,
            'record' => is_array($response['json'][0] ?? null) ? $response['json'][0] : null,
        ]);
        break;

    case 'upload-image':
        if ($method !== 'POST') {
            lapit_json_response(405, [
                'ok' => false,
                'message' => 'Only POST requests are allowed for organization image uploads.',
            ]);
        }

        $session = lapit_require_admin_session('Only admins can manage organization chart records.');
        $recordId = trim((string) ($_POST['record_id'] ?? ''));
        $imageFile = $_FILES['image'] ?? null;

        if ($recordId === '' || !is_array($imageFile)) {
            lapit_json_response(400, [
                'ok' => false,
                'message' => 'An organization image and record ID are required.',
            ]);
        }

        $validatedImage = lapit_validate_uploaded_image($imageFile);

        if (($validatedImage['ok'] ?? false) !== true) {
            lapit_json_response(400, [
                'ok' => false,
                'message' => (string) ($validatedImage['message'] ?? 'The selected organization image is invalid.'),
            ]);
        }

        $safeName = (string) $validatedImage['safe_name'];
        $path = sprintf('%s/%s-%s', $recordId, time(), $safeName);
        $uploadResponse = lapit_upload_public_object(
            'organization-chart-images',
            $path,
            (string) $validatedImage['tmp_name'],
            (string) $validatedImage['mime_type'],
            (string) ($session['access_token'] ?? ''),
        );

        if ($uploadResponse['status'] < 200 || $uploadResponse['status'] >= 300) {
            lapit_json_response(max($uploadResponse['status'], 400), [
                'ok' => false,
                'message' => lapit_error_message($uploadResponse),
            ]);
        }

        lapit_json_response(200, [
            'ok' => true,
            'publicUrl' => lapit_public_storage_url('organization-chart-images', $path),
        ]);
        break;

    default:
        lapit_json_response(404, [
            'ok' => false,
            'message' => 'Unknown organization chart action.',
        ]);
}
