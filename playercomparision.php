
<?php
include 'dbconnect.php';

function safeOutput($value) {
    return htmlspecialchars((string)($value ?? 'N/A'), ENT_QUOTES, 'UTF-8');
}

// Fetch all player names for the dropdowns
$nameSql = "SELECT DISTINCT Name FROM playerdetails ORDER BY Name ASC";
$nameResult = mysqli_query($conn, $nameSql);

$playerNames = [];

if ($nameResult) {
    while ($row = mysqli_fetch_assoc($nameResult)) {
        $playerNames[] = $row['Name'];
    }
}

$player1Name = '';
$player2Name = '';
$player1 = null;
$player2 = null;
$errorMessage = '';

$comparisonRows = [
    'Age' => ['field' => 'Age', 'higher' => false],
    'Jersey Number' => ['field' => 'Jersey', 'higher' => null],
    'Position' => ['field' => 'Position', 'higher' => null],
    'Matches Played' => ['field' => 'Matches', 'higher' => true],
    'Goals' => ['field' => 'Goals', 'higher' => true],
    'Assists' => ['field' => 'Assists', 'higher' => true],
    'Clean Sheets' => ['field' => 'Cleansheets', 'higher' => true],
    'Contract' => ['field' => 'Contract', 'higher' => null]
];

// Process comparison form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $player1Name = trim($_POST['player1'] ?? '');
    $player2Name = trim($_POST['player2'] ?? '');

    if ($player1Name === '' || $player2Name === '') {
        $errorMessage = 'Please select both players.';
    } elseif ($player1Name === $player2Name) {
        $errorMessage = 'Please select two different players.';
    } else {

        $sql = "SELECT * FROM playerdetails WHERE Name IN (?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ss", $player1Name, $player2Name);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $selectedPlayers = [];

            while ($row = mysqli_fetch_assoc($result)) {
                $selectedPlayers[$row['Name']] = $row;
            }

            $player1 = $selectedPlayers[$player1Name] ?? null;
            $player2 = $selectedPlayers[$player2Name] ?? null;

            if (!$player1 || !$player2) {
                $errorMessage = 'One or both selected players could not be found.';
            }

            mysqli_stmt_close($stmt);
        } else {
            $errorMessage = 'Unable to prepare the comparison query.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Player Comparison | Athletaker</title>

    <link rel="stylesheet" href="/Athletaker/assets/css/style.css?v=6">
</head>

<body>

<nav class="navbar">
    <a href="Home.html" class="brand">ATHLE<span>TAKER</span></a>

    <ul class="nav-links">
        <li><a href="Home.html">Home</a></li>
        <li><a href="Playerdetails.php">Players</a></li>
        <li><a href="thisseason.php">Fixtures</a></li>
        <li><a href="playercomparision.php" class="active">Compare</a></li>
        <li><a href="Historicalachievement.html">History</a></li>
        <li><a href="About.html">About</a></li>
    </ul>
</nav>

<header class="comparison-hero">
    <div class="comparison-hero-content">
        <span class="hero-label">PLAYER ANALYSIS</span>

        <h1>THE ULTIMATE <span>SHOWDOWN.</span></h1>

        <p>
            Two players. One comparison.
            Explore their statistics and see how your favourite
            Manchester United stars measure up.
        </p>
    </div>
</header>

<main class="comparison-main">

    <section class="comparison-form-section">

        <div class="section-heading">
            <span class="hero-label">HEAD TO HEAD</span>
            <h2>Choose Your Players</h2>
            <p>Select two different players to compare their performance.</p>
        </div>

        <form method="POST" action="playercomparision.php" class="comparison-form">

            <div class="player-select-group">

                <div class="select-box">
                    <label for="player1">PLAYER 01</label>

                    <select name="player1" id="player1" required>
                        <option value="">Choose Player</option>

                        <?php foreach ($playerNames as $name): ?>
                            <option
                                value="<?php echo safeOutput($name); ?>"
                                <?php echo ($player1Name === $name) ? 'selected' : ''; ?>
                            >
                                <?php echo safeOutput($name); ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="versus-divider">
                    <span>VS</span>
                </div>

                <div class="select-box">
                    <label for="player2">PLAYER 02</label>

                    <select name="player2" id="player2" required>
                        <option value="">Choose Player</option>

                        <?php foreach ($playerNames as $name): ?>
                            <option
                                value="<?php echo safeOutput($name); ?>"
                                <?php echo ($player2Name === $name) ? 'selected' : ''; ?>
                            >
                                <?php echo safeOutput($name); ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

            </div>

            <button type="submit" class="compare-button">
                Compare Players
            </button>

        </form>

        <?php if ($errorMessage !== ''): ?>
            <div class="comparison-error">
                <?php echo safeOutput($errorMessage); ?>
            </div>
        <?php endif; ?>

    </section>

    <?php if ($player1 && $player2): ?>

        <section class="comparison-results">

            <div class="section-heading">
                <span class="hero-label">STATISTICAL BREAKDOWN</span>
                <h2>Head-to-Head Results</h2>
                <p>Compare the available player statistics below.</p>
            </div>

            <div class="comparison-table-container">

                <table class="comparison-table">

                    <thead>
                        <tr>
                            <th class="player-heading">
                                <?php echo safeOutput($player1['Name']); ?>
                            </th>

                            <th class="attribute-heading">ATTRIBUTE</th>

                            <th class="player-heading">
                                <?php echo safeOutput($player2['Name']); ?>
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($comparisonRows as $label => $details): ?>

                            <?php
                                $field = $details['field'];
                                $value1 = $player1[$field] ?? 'N/A';
                                $value2 = $player2[$field] ?? 'N/A';

                                $class1 = '';
                                $class2 = '';

                                if ($details['higher'] === true &&
                                    is_numeric($value1) && is_numeric($value2)) {

                                    if ($value1 > $value2) {
                                        $class1 = 'better-stat';
                                    } elseif ($value2 > $value1) {
                                        $class2 = 'better-stat';
                                    }
                                }
                            ?>

                            <tr>
                                <td class="<?php echo $class1; ?>">
                                    <?php echo safeOutput($value1); ?>
                                    <?php if ($class1): ?>
                                        <span class="winner-indicator">▲</span>
                                    <?php endif; ?>
                                </td>

                                <td class="comparison-attribute">
                                    <?php echo safeOutput($label); ?>
                                </td>

                                <td class="<?php echo $class2; ?>">
                                    <?php echo safeOutput($value2); ?>
                                    <?php if ($class2): ?>
                                        <span class="winner-indicator">▲</span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <p class="comparison-note">
                <span>▲</span> Indicates the higher statistical value.
                Age, jersey number, position and contract are not ranked.
            </p>

        </section>

    <?php endif; ?>

</main>

<footer class="footer">
    <p>&copy; 2026 Athletaker. Built for the fans.</p>
</footer>

</body>
</html>
