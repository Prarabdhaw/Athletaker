
<?php
require_once 'admin_auth.php';

admin_require_login();
admin_post_only();
admin_verify_csrf();

require_once 'dbconnect.php';

$id = trim($_POST['Fid'] ?? '');

if ($id === '') {
    admin_redirect('adminviewthisseason.php#fixtures');
}

$stmt = mysqli_prepare(
    $conn,
    'DELETE FROM fixtures WHERE Fid = ?'
);

mysqli_stmt_bind_param($stmt, 's', $id);
mysqli_stmt_execute($stmt);

$deleted = mysqli_stmt_affected_rows($stmt) > 0;

mysqli_stmt_close($stmt);

admin_redirect(
    'adminviewthisseason.php?status=' .
    ($deleted ? 'fixture-deleted' : 'not-found') .
    '#fixtures'
);
