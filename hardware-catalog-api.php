<?php

declare(strict_types=1);

require __DIR__ . '/supabase-server.php';

lapit_start_session();

$action = strtolower((string) ($_GET['action'] ?? 'products'));
$method = strtoupper((string) $_SERVER['REQUEST_METHOD']);

if (lapit_is_state_changing_request($method)) {
    lapit_require_same_origin_request();
}

switch ($action) {
    case 'products':
        if ($method !== 'GET') {
            lapit_json_response(405, [
                'ok' => false,
                'message' => 'Only GET requests are allowed for products.',
            ]);
        }

        $query = http_build_query([
            'select' => 'id,category,category_label,title,description,price,image_url,deleted',
            'order' => 'id',
        ], '', '&', PHP_QUERY_RFC3986);
        $response = lapit_supabase_request('/rest/v1/hardware_products?' . $query);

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

    case 'categories':
        if ($method !== 'GET') {
            lapit_json_response(405, [
                'ok' => false,
                'message' => 'Only GET requests are allowed for categories.',
            ]);
        }

        $query = http_build_query([
            'select' => 'category,category_label',
            'order' => 'category_label',
        ], '', '&', PHP_QUERY_RFC3986);
        $response = lapit_supabase_request('/rest/v1/hardware_categories?' . $query);

        if ($response['status'] < 200 || $response['status'] >= 300) {
            lapit_json_response(max($response['status'], 400), [
                'ok' => false,
                'message' => lapit_error_message($response),
            ]);
        }

        lapit_json_response(200, [
            'ok' => true,
            'categories' => is_array($response['json']) ? $response['json'] : [],
        ]);
        break;

    case 'save-product':
        if ($method !== 'POST') {
            lapit_json_response(405, [
                'ok' => false,
                'message' => 'Only POST requests are allowed for saving products.',
            ]);
        }

        $session = lapit_require_admin_session('Only admins can manage hardware products.');
        $payload = lapit_read_json_body();
        $record = is_array($payload['record'] ?? null) ? $payload['record'] : [];

        $response = lapit_supabase_request(
            '/rest/v1/hardware_products?on_conflict=id&select=' . rawurlencode('id,category,category_label,title,description,price,image_url,deleted'),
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

    case 'delete-product':
        if ($method !== 'POST') {
            lapit_json_response(405, [
                'ok' => false,
                'message' => 'Only POST requests are allowed for deleting products.',
            ]);
        }

        $session = lapit_require_admin_session('Only admins can manage hardware products.');
        $payload = lapit_read_json_body();
        $id = trim((string) ($payload['id'] ?? ''));

        if ($id === '') {
            lapit_json_response(400, [
                'ok' => false,
                'message' => 'A product ID is required before deleting.',
            ]);
        }

        $deletePayload = [
            'id' => $id,
            'category' => null,
            'category_label' => null,
            'title' => '',
            'description' => '',
            'price' => '',
            'image_url' => null,
            'deleted' => true,
            'updated_at' => gmdate('c'),
        ];

        $response = lapit_supabase_request(
            '/rest/v1/hardware_products?on_conflict=id&select=' . rawurlencode('id'),
            'POST',
            (string) ($session['access_token'] ?? ''),
            [
                'Content-Type' => 'application/json',
                'Prefer' => 'resolution=merge-duplicates,return=representation',
            ],
            [$deletePayload],
        );

        if ($response['status'] < 200 || $response['status'] >= 300) {
            lapit_json_response(max($response['status'], 400), [
                'ok' => false,
                'message' => lapit_error_message($response),
            ]);
        }

        lapit_json_response(200, [
            'ok' => true,
        ]);
        break;

    case 'enroll-category':
        if ($method !== 'POST') {
            lapit_json_response(405, [
                'ok' => false,
                'message' => 'Only POST requests are allowed for enrolling categories.',
            ]);
        }

        $session = lapit_require_admin_session('Only admins can enroll hardware categories.');
        $payload = lapit_read_json_body();
        $record = is_array($payload['record'] ?? null) ? $payload['record'] : [];

        $response = lapit_supabase_request(
            '/rest/v1/hardware_categories?on_conflict=category&select=' . rawurlencode('category,category_label'),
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
            'category' => is_array($response['json'][0] ?? null) ? $response['json'][0] : null,
        ]);
        break;

    case 'upload-image':
        if ($method !== 'POST') {
            lapit_json_response(405, [
                'ok' => false,
                'message' => 'Only POST requests are allowed for image uploads.',
            ]);
        }

        $session = lapit_require_admin_session('Only admins can manage hardware products.');
        $productId = trim((string) ($_POST['product_id'] ?? ''));
        $imageFile = $_FILES['image'] ?? null;

        if ($productId === '' || !is_array($imageFile)) {
            lapit_json_response(400, [
                'ok' => false,
                'message' => 'A product image and product ID are required.',
            ]);
        }

        $validatedImage = lapit_validate_uploaded_image($imageFile);

        if (($validatedImage['ok'] ?? false) !== true) {
            lapit_json_response(400, [
                'ok' => false,
                'message' => (string) ($validatedImage['message'] ?? 'The selected product image is invalid.'),
            ]);
        }

        $safeName = (string) $validatedImage['safe_name'];
        $path = sprintf('%s/%s-%s', $productId, time(), $safeName);
        $uploadResponse = lapit_upload_public_object(
            'hardware-product-images',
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
            'publicUrl' => lapit_public_storage_url('hardware-product-images', $path),
        ]);
        break;

    default:
        lapit_json_response(404, [
            'ok' => false,
            'message' => 'Unknown hardware catalog action.',
        ]);
}
