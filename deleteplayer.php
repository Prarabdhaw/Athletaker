
<?php
require_once 'admin_auth.php';

admin_require_login();
admin_post_only();
admin_verify_csrf();

require_once 'dbconnect.php';

$id = trim($_POST['Id'] ?? '');

if ($id === '') {
    admin_redirect('adminviewplayer.php');
}

$stmt = mysqli_prepare(
    $conn,
    'DELETE FROM playerdetails WHERE Id = ?'
);

mysqli_stmt_bind_param($stmt, 's', $id);
mysqli_stmt_execute($stmt);

$deleted = mysqli_stmt_affected_rows($stmt) > 0;

mysqli_stmt_close($stmt);

admin_redirect(
    'adminviewplayer.php?status=' .
    ($deleted ? 'player-deleted' : 'not-found')
);
