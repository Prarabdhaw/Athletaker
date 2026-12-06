
<?php
require_once 'admin_auth.php';
admin_require_login();

require_once 'dbconnect.php';
require_once 'admin_layout.php';

$id = trim($_GET['Id'] ?? $_POST['Id'] ?? '');

if ($id === '') {
    admin_redirect('adminviewplayer.php');
}

$stmt = mysqli_prepare(
    $conn,
    'SELECT * FROM playerdetails WHERE Id = ? LIMIT 1'
);

mysqli_stmt_bind_param($stmt, 's', $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$player = $result ? mysqli_fetch_assoc($result) : null;

mysqli_stmt_close($stmt);

if (!$player) {
    admin_redirect('adminviewplayer.php?status=not-found');
}

$error = '';

$positions = [
    'Goalkeeper',
    'Defender',
    'Midfielder',
    'Attacker'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    admin_verify_csrf();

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
        $name === '' || $age === '' || $jersey === '' ||
        !in_array($position, $positions, true) ||
        $matches === '' || $goals === '' || $assists === '' ||
        $cleansheets === '' || $contract === ''
    ) {

        $error = 'Please complete every field.';

    } else {

        $update = mysqli_prepare(
            $conn,
            'UPDATE playerdetails
             SET Name=?, Age=?, Jersey=?, Position=?, Matches=?,
                 Goals=?, Assists=?, Cleansheets=?, Contract=?
             WHERE Id=?'
        );

        mysqli_stmt_bind_param(
            $update,
            'ssssssssss',
            $name,
            $age,
            $jersey,
            $position,
            $matches,
            $goals,
            $assists,
            $cleansheets,
            $contract,
            $id
        );

        if (mysqli_stmt_execute($update)) {

            mysqli_stmt_close($update);

            admin_redirect('adminviewplayer.php?status=player-updated');

        }

        $error = 'Unable to update this player.';

        mysqli_stmt_close($update);
    }

    $player = array_merge($player, $_POST);
}

admin_page_start('Edit player', 'players');
?>

<div class="page-intro">
    <p>Update the selected player record. The player ID remains unchanged.</p>
</div>

<div class="panel">

    <h2><?= admin_e($player['Name']) ?></h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= admin_e($error) ?></div>
    <?php endif; ?>

    <form class="admin-form" method="POST">

        <?= admin_csrf_field() ?>

        <input type="hidden" name="Id" value="<?= admin_e($id) ?>">

        <div class="form-field">
            <label>Player ID</label>
            <input value="<?= admin_e($id) ?>" disabled>
        </div>

        <div class="form-field">
            <label>Player name</label>
            <input name="Name" required value="<?= admin_e($player['Name']) ?>">
        </div>

        <div class="form-field">
            <label>Age</label>
            <input name="Age" type="number" min="15" max="60" required value="<?= admin_e($player['Age']) ?>">
        </div>

        <div class="form-field">
            <label>Jersey number</label>
            <input name="Jersey" type="number" min="1" max="99" required value="<?= admin_e($player['Jersey']) ?>">
        </div>

        <div class="form-field full">
            <label>Position</label>

            <div class="radio-row">

                <?php foreach ($positions as $p): ?>

                    <label>
                        <input
                            type="radio"
                            name="Position"
                            value="<?= admin_e($p) ?>"
                            <?= (($player['Position'] ?? '') === $p) ? 'checked' : '' ?>
                            required
                        >

                        <?= admin_e($p) ?>
                    </label>

                <?php endforeach; ?>

            </div>
        </div>

        <div class="form-field">
            <label>Matches</label>
            <input name="Matches" type="number" min="0" required value="<?= admin_e($player['Matches']) ?>">
        </div>

        <div class="form-field">
            <label>Goals</label>
            <input name="Goals" type="number" min="0" required value="<?= admin_e($player['Goals']) ?>">
        </div>

        <div class="form-field">
            <label>Assists</label>
            <input name="Assists" type="number" min="0" required value="<?= admin_e($player['Assists']) ?>">
        </div>

        <div class="form-field">
            <label>Clean sheets</label>
            <input name="Cleansheets" type="number" min="0" required value="<?= admin_e($player['Cleansheets']) ?>">
        </div>

        <div class="form-field">
            <label>Contract end date</label>
            <input name="Contract" type="date" required value="<?= admin_e($player['Contract']) ?>">
        </div>

        <div class="form-actions">

            <button class="btn" type="submit">
                Update player
            </button>

            <a class="btn btn-secondary" href="adminviewplayer.php">
                Cancel
            </a>

        </div>

    </form>

</div>

<?php admin_page_end(); ?>
