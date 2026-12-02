
<?php
include 'dbconnect.php';

function displayPlayerValue($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$positions = [
    'Goalkeeper' => [
        'icon' => '🧤',
        'columns' => ['Id', 'Name', 'Age', 'Jersey', 'Matches', 'Cleansheets', 'Contract']
    ],
    'Defender' => [
        'icon' => '🛡️',
        'columns' => ['Id', 'Name', 'Age', 'Jersey', 'Matches', 'Goals', 'Assists', 'Cleansheets', 'Contract']
    ],
    'Midfielder' => [
        'icon' => '⚙️',
        'columns' => ['Id', 'Name', 'Age', 'Jersey', 'Matches', 'Goals', 'Assists', 'Contract']
    ],
    'Attacker' => [
        'icon' => '🎯',
        'columns' => ['Id', 'Name', 'Age', 'Jersey', 'Matches', 'Goals', 'Assists', 'Contract']
    ]
];

$players = [];

foreach ($positions as $position => $details) {
    $sql = "SELECT * FROM playerdetails WHERE Position = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $position);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $players[$position] = mysqli_fetch_all($result, MYSQLI_ASSOC);

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Squad | Athletaker</title>

    <link rel="stylesheet" href="/Athletaker/assets/css/style.css?v=5">
</head>

<body>

<nav class="navbar">
    <a href="Home.html" class="brand">ATHLE<span>TAKER</span></a>

    <ul class="nav-links">
        <li><a href="Home.html">Home</a></li>
        <li><a href="Playerdetails.php" class="active">Players</a></li>
        <li><a href="thisseason.php">Fixtures</a></li>
        <li><a href="playercomparision.php">Compare</a></li>
        <li><a href="Historicalachievement.html">History</a></li>
        <li><a href="About.html">About</a></li>
    </ul>
</nav>

<header class="players-hero">
    <div class="players-hero-content">
        <span class="hero-label">THE RED DEVILS</span>
        <h1>MEET THE <span>SQUAD.</span></h1>
        <p>
            Explore the players representing Manchester United.
            Discover their positions, appearances and performance statistics.
        </p>
    </div>
</header>

<main class="players-main">

    <div class="squad-intro">
        <div>
            <span class="hero-label">MANCHESTER UNITED</span>
            <h2>First Team Squad</h2>
            <p>Player profiles and season statistics.</p>
        </div>
    </div>

    <?php foreach ($positions as $position => $details): ?>

        <section class="player-section">

            <div class="player-section-heading">
                <h2>
                    <span><?php echo $details['icon']; ?></span>
                    <?php echo displayPlayerValue($position); ?>s
                </h2>

                <span class="player-count">
                    <?php echo count($players[$position]); ?> Players
                </span>
            </div>

            <div class="player-table-container">

                <?php if (!empty($players[$position])): ?>

                    <table class="player-table">
                        <thead>
                            <tr>
                                <?php foreach ($details['columns'] as $column): ?>
                                    <th>
                                        <?php
                                        $labels = [
                                            'Cleansheets' => 'Clean Sheets'
                                        ];
                                        echo $labels[$column] ?? $column;
                                        ?>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($players[$position] as $player): ?>
                                <tr>
                                    <?php foreach ($details['columns'] as $column): ?>
                                        <td>
                                            <?php echo displayPlayerValue($player[$column] ?? 'N/A'); ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                <?php else: ?>

                    <div class="no-players">
                        <h3>No players available</h3>
                        <p>Player information for this position has not been added yet.</p>
                    </div>

                <?php endif; ?>

            </div>

        </section>

    <?php endforeach; ?>

</main>

<footer class="footer">
    <p>&copy; 2026 Athletaker. Built for the fans.</p>
</footer>

</body>
</html>
