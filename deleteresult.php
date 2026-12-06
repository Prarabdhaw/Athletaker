
<?php
require_once 'admin_auth.php';

admin_require_login();
admin_post_only();
admin_verify_csrf();

require_once 'dbconnect.php';

$id = trim($_POST['Rid'] ?? '');

if ($id === '') {
    admin_redirect('adminviewthisseason.php#results');
}

$stmt = mysqli_prepare(
    $conn,
    'DELETE FROM results WHERE Rid = ?'
);

mysqli_stmt_bind_param($stmt, 's', $id);
mysqli_stmt_execute($stmt);

$deleted = mysqli_stmt_affected_rows($stmt) > 0;

mysqli_stmt_close($stmt);

admin_redirect(
    'adminviewthisseason.php?status=' .
    ($deleted ? 'result-deleted' : 'not-found') .
    '#results'
);
