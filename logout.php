
<?php
require_once 'admin_auth.php';

admin_post_only();
admin_verify_csrf();

$_SESSION = [];

if (ini_get('session.use_cookies')) {

    $params = session_get_cookie_params();

    setcookie(session_name(), '', [
        'expires' => time() - 42000,
        'path' => $params['path'] ?: '/',
        'domain' => $params['domain'] ?? '',
        'secure' => (bool)($params['secure'] ?? false),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

session_destroy();

header('Location: adminlogin.php?logged_out=1');
exit;
