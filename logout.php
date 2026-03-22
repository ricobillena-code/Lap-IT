<?php

declare(strict_types=1);

require __DIR__ . '/supabase-server.php';

lapit_logout_auth_session();
lapit_send_common_response_security_headers();

$target = 'landingpage.php?auth=login&signed_out=1';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Location: ' . $target, true, 302);
exit;
