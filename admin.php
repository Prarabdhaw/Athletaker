
<?php
require_once 'admin_auth.php';
admin_require_login();

require_once 'dbconnect.php';
require_once 'admin_layout.php';

function admin_count(mysqli $conn, string $table): int
{
    $allowed = ['playerdetails', 'fixtures', 'results'];

    if (!in_array($table, $allowed, true)) {
        return 0;
    }

    $result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM `$table`"
    );

    $row = $result ? mysqli_fetch_assoc($result) : ['total' => 0];

    return (int)$row['total'];
}

$players = admin_count($conn, 'playerdetails');
$fixtures = admin_count($conn, 'fixtures');
$results = admin_count($conn, 'results');

admin_page_start('Dashboard', 'dashboard');
?>

<div class="page-intro">
    <p>
        Welcome back, <?= admin_e($_SESSION['Login']) ?>.
        Manage your club data from one secure workspace.
    </p>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <small>Registered players</small>
        <strong><?= $players ?></strong>
        <div class="stat-note">Player records in database</div>
    </div>

    <div class="stat-card">
        <small>Upcoming fixtures</small>
        <strong><?= $fixtures ?></strong>
        <div class="stat-note">Fixture records in database</div>
    </div>

    <div class="stat-card">
        <small>Match results</small>
        <strong><?= $results ?></strong>
        <div class="stat-note">Result records in database</div>
    </div>

</div>

<div class="panel">

    <h2>Quick actions</h2>

    <div class="quick-grid">

        <a class="quick-link" href="admininsertplayerdata.php">
            <strong>＋ Add a player</strong>
            <small>Create a new player record</small>
        </a>

        <a class="quick-link" href="adminviewplayer.php">
            <strong>♟ Manage players</strong>
            <small>View, edit or delete player details</small>
        </a>

        <a class="quick-link" href="admininsertfixtures.php">
            <strong>＋ Add a fixture</strong>
            <small>Schedule a match fixture</small>
        </a>

        <a class="quick-link" href="admininsertresults.php">
            <strong>＋ Add a result</strong>
            <small>Publish a match result record</small>
        </a>

        <a class="quick-link" href="adminviewthisseason.php">
            <strong>◷ Fixtures & results</strong>
            <small>Manage match information</small>
        </a>

        <a class="quick-link" href="index.php">
            <strong>↗ View website</strong>
            <small>Open the public Athletaker website</small>
        </a>

    </div>

</div>

<?php admin_page_end(); ?>
