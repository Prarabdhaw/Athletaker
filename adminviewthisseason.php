
<?php
require_once 'admin_auth.php';
admin_require_login();

require_once 'dbconnect.php';
require_once 'admin_layout.php';

$fixtures = mysqli_query(
    $conn,
    'SELECT Fid, Competition, Gameweek, Hometeam, Awayteam,
            Venue, Matchdate, Matchtime
     FROM fixtures
     ORDER BY Matchdate, Matchtime'
);

$results = mysqli_query(
    $conn,
    'SELECT Rid, Competition, Gameweek, Hometeam, Awayteam,
            Venue, Matchdate, Matchtime
     FROM results
     ORDER BY Matchdate DESC, Matchtime DESC'
);

if (!$fixtures || !$results) {
    http_response_code(500);
    exit('Unable to load fixture and result records.');
}

$messages = [
    'fixture-added' => 'Fixture added successfully.',
    'fixture-updated' => 'Fixture updated successfully.',
    'fixture-deleted' => 'Fixture deleted successfully.',
    'result-added' => 'Result added successfully.',
    'result-updated' => 'Result updated successfully.',
    'result-deleted' => 'Result deleted successfully.',
    'not-found' => 'The requested record was not found.'
];

$status = $_GET['status'] ?? '';

admin_page_start('Fixtures & results', 'fixtures');
?>

<div class="page-intro">
    <p>Manage upcoming fixtures and completed match records.</p>
</div>

<?php if (isset($messages[$status])): ?>

    <div class="alert <?= $status === 'not-found' ? 'alert-error' : 'alert-success' ?>">
        <?= admin_e($messages[$status]) ?>
    </div>

<?php endif; ?>

<div id="fixtures" class="section-heading">

    <h2>Upcoming fixtures</h2>

    <a class="btn" href="admininsertfixtures.php">
        ＋ Add fixture
    </a>

</div>

<div class="panel">

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Competition</th>
                    <th>Gameweek</th>
                    <th>Home</th>
                    <th>Away</th>
                    <th>Venue</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (mysqli_num_rows($fixtures) === 0): ?>

                    <tr>
                        <td colspan="9" class="empty-state">
                            No fixtures available.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php while ($row = mysqli_fetch_assoc($fixtures)): ?>

                        <tr>

                            <td><?= admin_e($row['Fid']) ?></td>
                            <td><?= admin_e($row['Competition']) ?></td>
                            <td><?= admin_e($row['Gameweek']) ?></td>
                            <td><?= admin_e($row['Hometeam']) ?></td>
                            <td><?= admin_e($row['Awayteam']) ?></td>
                            <td><?= admin_e($row['Venue']) ?></td>
                            <td><?= admin_e($row['Matchdate']) ?></td>
                            <td><?= admin_e($row['Matchtime']) ?></td>

                            <td>

                                <div class="actions">

                                    <a
                                        class="btn btn-small btn-secondary"
                                        href="adminupdatefixture.php?Fid=<?= rawurlencode($row['Fid']) ?>"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="deletefixture.php"
                                        method="POST"
                                        onsubmit="return confirm('Delete this fixture?');"
                                    >

                                        <?= admin_csrf_field() ?>

                                        <input
                                            type="hidden"
                                            name="Fid"
                                            value="<?= admin_e($row['Fid']) ?>"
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


<div id="results" class="section-heading">

    <h2>Match results</h2>

    <a class="btn" href="admininsertresults.php">
        ＋ Add result
    </a>

</div>

<div class="panel">

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Competition</th>
                    <th>Gameweek</th>
                    <th>Home</th>
                    <th>Away</th>
                    <th>Venue</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (mysqli_num_rows($results) === 0): ?>

                    <tr>
                        <td colspan="9" class="empty-state">
                            No result records available.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php while ($row = mysqli_fetch_assoc($results)): ?>

                        <tr>

                            <td><?= admin_e($row['Rid']) ?></td>
                            <td><?= admin_e($row['Competition']) ?></td>
                            <td><?= admin_e($row['Gameweek']) ?></td>
                            <td><?= admin_e($row['Hometeam']) ?></td>
                            <td><?= admin_e($row['Awayteam']) ?></td>
                            <td><?= admin_e($row['Venue']) ?></td>
                            <td><?= admin_e($row['Matchdate']) ?></td>
                            <td><?= admin_e($row['Matchtime']) ?></td>

                            <td>

                                <div class="actions">

                                    <a
                                        class="btn btn-small btn-secondary"
                                        href="adminupdateresult.php?Rid=<?= rawurlencode($row['Rid']) ?>"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="deleteresult.php"
                                        method="POST"
                                        onsubmit="return confirm('Delete this result?');"
                                    >

                                        <?= admin_csrf_field() ?>

                                        <input
                                            type="hidden"
                                            name="Rid"
                                            value="<?= admin_e($row['Rid']) ?>"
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
