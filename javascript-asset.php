<?php

declare(strict_types=1);

function lapit_send_javascript_headers(?int $lastModified = null): void
{
    if (headers_sent()) {
        return;
    }

    if (function_exists('header_remove')) {
        header_remove('X-Powered-By');
    }

    header('Content-Type: text/javascript; charset=utf-8');
    header('X-Content-Type-Options: nosniff');

    if (is_int($lastModified) && $lastModified > 0) {
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $lastModified) . ' GMT');
    }
}

function lapit_output_embedded_javascript_asset(string $encodedPayload, ?int $lastModified = null): never
{
    lapit_send_javascript_headers($lastModified);

    $payload = base64_decode($encodedPayload, true);

    if ($payload === false) {
        http_response_code(500);
        echo '/* JavaScript asset payload is invalid. */';
        exit;
    }

    echo $payload;
    exit;
}
