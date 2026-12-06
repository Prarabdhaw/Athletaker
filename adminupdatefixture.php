
<?php
require_once 'admin_auth.php';
admin_require_login();

require_once 'dbconnect.php';
require_once 'admin_layout.php';

$id = trim($_GET['Fid'] ?? $_POST['Fid'] ?? '');

if ($id === '') {
    admin_redirect('adminviewthisseason.php#fixtures');
}

$stmt = mysqli_prepare(
    $conn,
    'SELECT * FROM fixtures WHERE Fid = ? LIMIT 1'
);

mysqli_stmt_bind_param($stmt, 's', $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = $result ? mysqli_fetch_assoc($result) : null;

mysqli_stmt_close($stmt);

if (!$row) {
    admin_redirect('adminviewthisseason.php?status=not-found#fixtures');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    admin_verify_csrf();

    $competition = trim($_POST['Competition'] ?? '');
    $gameweek = trim($_POST['Gameweek'] ?? '');
    $home = trim($_POST['Hometeam'] ?? '');
    $away = trim($_POST['Awayteam'] ?? '');
    $venue = trim($_POST['Venue'] ?? '');
    $date = trim($_POST['Matchdate'] ?? '');
    $time = trim($_POST['Matchtime'] ?? '');

    if (
        $competition === '' || $gameweek === '' ||
        $home === '' || $away === '' || $venue === '' ||
        $date === '' || $time === ''
    ) {
        $error = 'Please complete every field.';
    } else {

        $update = mysqli_prepare(
            $conn,
            'UPDATE fixtures
             SET Competition=?, Gameweek=?, Hometeam=?,
                 Awayteam=?, Venue=?, Matchdate=?, Matchtime=?
             WHERE Fid=?'
        );

        mysqli_stmt_bind_param(
            $update,
            'ssssssss',
            $competition,
            $gameweek,
            $home,
            $away,
            $venue,
            $date,
            $time,
            $id
        );

        if (mysqli_stmt_execute($update)) {

            mysqli_stmt_close($update);

            admin_redirect('adminviewthisseason.php?status=fixture-updated#fixtures');
        }

        $error = 'Unable to update this fixture.';

        mysqli_stmt_close($update);

        $row = array_merge($row, $_POST);
    }
}

admin_page_start('Edit fixture', 'fixtures');
?>

<div class="page-intro">
    <p>Update fixture information.</p>
</div>

<div class="panel">

    <h2>Fixture #<?= admin_e($id) ?></h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= admin_e($error) ?></div>
    <?php endif; ?>

    <form class="admin-form" method="POST">

        <?= admin_csrf_field() ?>

        <input type="hidden" name="Fid" value="<?= admin_e($id) ?>">

        <div class="form-field">
            <label>Competition</label>
            <input name="Competition" required value="<?= admin_e($row['Competition']) ?>">
        </div>

        <div class="form-field">
            <label>Gameweek</label>
            <input name="Gameweek" type="number" min="1" required value="<?= admin_e($row['Gameweek']) ?>">
        </div>

        <div class="form-field">
            <label>Home team</label>
            <input name="Hometeam" required value="<?= admin_e($row['Hometeam']) ?>">
        </div>

        <div class="form-field">
            <label>Away team</label>
            <input name="Awayteam" required value="<?= admin_e($row['Awayteam']) ?>">
        </div>

        <div class="form-field">
            <label>Venue</label>
            <input name="Venue" required value="<?= admin_e($row['Venue']) ?>">
        </div>

        <div class="form-field">
            <label>Match date</label>
            <input name="Matchdate" type="date" required value="<?= admin_e($row['Matchdate']) ?>">
        </div>

        <div class="form-field">
            <label>Match time</label>
            <input name="Matchtime" type="time" required value="<?= admin_e($row['Matchtime']) ?>">
        </div>

        <div class="form-actions">

            <button class="btn" type="submit">Update fixture</button>

            <a class="btn btn-secondary" href="adminviewthisseason.php#fixtures">
                Cancel
            </a>

        </div>

    </form>

</div>

<?php admin_page_end(); ?>
