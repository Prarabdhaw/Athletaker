
<?php
require_once 'admin_auth.php';
admin_require_login();

require_once 'dbconnect.php';
require_once 'admin_layout.php';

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
    } elseif (!ctype_digit($gameweek)) {
        $error = 'Gameweek must be a whole number.';
    } else {

        $stmt = mysqli_prepare(
            $conn,
            'INSERT INTO fixtures
            (Competition, Gameweek, Hometeam, Awayteam, Venue, Matchdate, Matchtime)
            VALUES (?, ?, ?, ?, ?, ?, ?)'
        );

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                'sssssss',
                $competition,
                $gameweek,
                $home,
                $away,
                $venue,
                $date,
                $time
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);

                admin_redirect('adminviewthisseason.php?status=fixture-added#fixtures');
            }

            $error = 'Unable to add fixture.';

            mysqli_stmt_close($stmt);

        } else {
            $error = 'Database query could not be prepared.';
        }
    }
}

admin_page_start('Add fixture', 'add-fixture');
?>

<div class="page-intro">
    <p>Create an upcoming match fixture.</p>
</div>

<div class="panel">

    <h2>Fixture information</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= admin_e($error) ?></div>
    <?php endif; ?>

    <form class="admin-form" method="POST">

        <?= admin_csrf_field() ?>

        <div class="form-field">
            <label>Competition</label>
            <input name="Competition" required value="<?= admin_e($_POST['Competition'] ?? '') ?>">
        </div>

        <div class="form-field">
            <label>Gameweek</label>
            <input name="Gameweek" type="number" min="1" required value="<?= admin_e($_POST['Gameweek'] ?? '') ?>">
        </div>

        <div class="form-field">
            <label>Home team</label>
            <input name="Hometeam" required value="<?= admin_e($_POST['Hometeam'] ?? '') ?>">
        </div>

        <div class="form-field">
            <label>Away team</label>
            <input name="Awayteam" required value="<?= admin_e($_POST['Awayteam'] ?? '') ?>">
        </div>

        <div class="form-field">
            <label>Venue</label>
            <input name="Venue" required value="<?= admin_e($_POST['Venue'] ?? '') ?>">
        </div>

        <div class="form-field">
            <label>Match date</label>
            <input name="Matchdate" type="date" required value="<?= admin_e($_POST['Matchdate'] ?? '') ?>">
        </div>

        <div class="form-field">
            <label>Match time</label>
            <input name="Matchtime" type="time" required value="<?= admin_e($_POST['Matchtime'] ?? '') ?>">
        </div>

        <div class="form-actions">

            <button class="btn" type="submit">Save fixture</button>

            <a class="btn btn-secondary" href="adminviewthisseason.php#fixtures">
                View fixtures
            </a>

        </div>

    </form>

</div>

<?php admin_page_end(); ?>
