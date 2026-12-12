<?php
declare(strict_types=1);

if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) {
    header('Allow: GET, POST');
    http_response_code(405);
    exit;
}

// Allow GET for the assignment, but reject cross-site browser requests.
$site = $_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'none';

if (!in_array($site, ['same-origin', 'none'], true)) {
    http_response_code(403);
    exit('Forbidden.');
}

require_once __DIR__ . '/../src/csrf.php';

$_SESSION = [];

$p = session_get_cookie_params();

setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);

session_destroy();

header('Location: login.php');
exit;