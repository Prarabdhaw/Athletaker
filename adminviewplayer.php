
<?php
require_once 'admin_auth.php';
admin_require_login();

require_once 'dbconnect.php';
require_once 'admin_layout.php';

$result = mysqli_query(
    $conn,
    'SELECT Id, Name, Age, Jersey, Position, Matches, Goals,
            Assists, Cleansheets, Contract
     FROM playerdetails
     ORDER BY FIELD(Position, "Goalkeeper", "Defender", "Midfielder", "Attacker"), Jersey'
);

if (!$result) {
    http_response_code(500);
    exit('Unable to load player records.');
}

$messages = [
    'player-added' => 'Player added successfully.',
    'player-updated' => 'Player updated successfully.',
    'player-deleted' => 'Player deleted successfully.',
    'not-found' => 'The requested record was not found.'
];

$status = $_GET['status'] ?? '';

admin_page_start('Player records', 'players');
?>

<div class="page-intro">
    <p>View and manage every player record stored in the database.</p>
</div>

<?php if (isset($messages[$status])): ?>

    <div class="alert <?= $status === 'not-found' ? 'alert-error' : 'alert-success' ?>">
        <?= admin_e($messages[$status]) ?>
    </div>

<?php endif; ?>

<div class="section-heading">
    <h2>All players</h2>
    <a class="btn" href="admininsertplayerdata.php">＋ Add player</a>
</div>

<div class="panel">

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Player</th>
                    <th>Age</th>
                    <th>Jersey</th>
                    <th>Position</th>
                    <th>Matches</th>
                    <th>Goals</th>
                    <th>Assists</th>
                    <th>Clean sheets</th>
                    <th>Contract</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (mysqli_num_rows($result) === 0): ?>

                    <tr>
                        <td colspan="11" class="empty-state">
                            No player records found.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php while ($player = mysqli_fetch_assoc($result)): ?>

                        <tr>

                            <td><?= admin_e($player['Id']) ?></td>

                            <td>
                                <strong><?= admin_e($player['Name']) ?></strong>
                            </td>

                            <td><?= admin_e($player['Age']) ?></td>
                            <td><?= admin_e($player['Jersey']) ?></td>

                            <td>
                                <span class="badge">
                                    <?= admin_e($player['Position']) ?>
                                </span>
                            </td>

                            <td><?= admin_e($player['Matches']) ?></td>
                            <td><?= admin_e($player['Goals']) ?></td>
                            <td><?= admin_e($player['Assists']) ?></td>
                            <td><?= admin_e($player['Cleansheets']) ?></td>
                            <td><?= admin_e($player['Contract']) ?></td>

                            <td>

                                <div class="actions">

                                    <a
                                        class="btn btn-small btn-secondary"
                                        href="adminupdateplayer.php?Id=<?= rawurlencode($player['Id']) ?>"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="deleteplayer.php"
                                        method="POST"
                                        onsubmit="return confirm('Delete this player record?');"
                                    >

                                        <?= admin_csrf_field() ?>

                                        <input
                                            type="hidden"
                                            name="Id"
                                            value="<?= admin_e($player['Id']) ?>"
                                        >

                                        <button class="btn btn-small btn-danger" type="submit">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php admin_page_end(); ?>
