
<?php
require_once 'admin_auth.php';
admin_require_login();

require_once 'dbconnect.php';
require_once 'admin_layout.php';

$error = '';

$positions = [
    'Goalkeeper',
    'Defender',
    'Midfielder',
    'Attacker'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    admin_verify_csrf();

    $id = trim($_POST['Id'] ?? '');
    $name = trim($_POST['Name'] ?? '');
    $age = trim($_POST['Age'] ?? '');
    $jersey = trim($_POST['Jersey'] ?? '');
    $position = $_POST['Position'] ?? '';
    $matches = trim($_POST['Matches'] ?? '');
    $goals = trim($_POST['Goals'] ?? '');
    $assists = trim($_POST['Assists'] ?? '');
    $cleansheets = trim($_POST['Cleansheets'] ?? '');
    $contract = trim($_POST['Contract'] ?? '');

    if (
        $id === '' || $name === '' || $age === '' ||
        $jersey === '' || !in_array($position, $positions, true) ||
        $matches === '' || $goals === '' || $assists === '' ||
        $cleansheets === '' || $contract === ''
    ) {
        $error = 'Please complete every field.';
    } elseif (
        !ctype_digit($jersey) ||
        !ctype_digit($matches) ||
        !ctype_digit($goals) ||
        !ctype_digit($assists) ||
        !ctype_digit($cleansheets)
    ) {
        $error = 'Statistical values must be whole numbers.';
    } else {

        $stmt = mysqli_prepare(
            $conn,
            'INSERT INTO playerdetails
            (Id, Name, Age, Jersey, Position, Matches, Goals, Assists, Cleansheets, Contract)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                'ssssssssss',
                $id,
                $name,
                $age,
                $jersey,
                $position,
                $matches,
                $goals,
                $assists,
                $cleansheets,
                $contract
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);

                admin_redirect('adminviewplayer.php?status=player-added');

            }

            $error = 'Could not add player. Check whether the player ID already exists.';

            mysqli_stmt_close($stmt);

        } else {
            $error = 'Database query could not be prepared.';
        }
    }
}

admin_page_start('Add player', 'add-player');
?>

<div class="page-intro">
    <p>Add a player record. Complete all fields before saving.</p>
</div>

<div class="panel">

    <h2>Player information</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= admin_e($error) ?></div>
    <?php endif; ?>

    <form class="admin-form" method="POST">

        <?= admin_csrf_field() ?>

        <div class="form-field">
            <label>Player ID</label>
            <input name="Id" required value="<?= admin_e($_POST['Id'] ?? '') ?>">
        </div>

        <div class="form-field">
            <label>Player name</label>
            <input name="Name" required value="<?= admin_e($_POST['Name'] ?? '') ?>">
        </div>

        <div class="form-field">
            <label>Age</label>
            <input name="Age" type="number" min="15" max="60" required value="<?= admin_e($_POST['Age'] ?? '') ?>">
        </div>

        <div class="form-field">
            <label>Jersey number</label>
            <input name="Jersey" type="number" min="1" max="99" required value="<?= admin_e($_POST['Jersey'] ?? '') ?>">
        </div>

        <div class="form-field full">
            <label>Position</label>

            <div class="radio-row">
                <?php foreach ($positions as $positionOption): ?>

                    <label>
                        <input
                            type="radio"
                            name="Position"
                            value="<?= admin_e($positionOption) ?>"
                            <?= (($_POST['Position'] ?? '') === $positionOption) ? 'checked' : '' ?>
                            required
                        >

                        <?= admin_e($positionOption) ?>
                    </label>

                <?php endforeach; ?>
            </div>
        </div>

        <div class="form-field">
            <label>Matches</label>
            <input name="Matches" type="number" min="0" required value="<?= admin_e($_POST['Matches'] ?? '0') ?>">
        </div>

        <div class="form-field">
            <label>Goals</label>
            <input name="Goals" type="number" min="0" required value="<?= admin_e($_POST['Goals'] ?? '0') ?>">
        </div>

        <div class="form-field">
            <label>Assists</label>
            <input name="Assists" type="number" min="0" required value="<?= admin_e($_POST['Assists'] ?? '0') ?>">
        </div>

        <div class="form-field">
            <label>Clean sheets</label>
            <input name="Cleansheets" type="number" min="0" required value="<?= admin_e($_POST['Cleansheets'] ?? '0') ?>">
        </div>

        <div class="form-field">
            <label>Contract end date</label>
            <input name="Contract" type="date" required value="<?= admin_e($_POST['Contract'] ?? '') ?>">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Save player</button>
            <a class="btn btn-secondary" href="adminviewplayer.php">View players</a>
        </div>

    </form>

</div>

<?php admin_page_end(); ?>
