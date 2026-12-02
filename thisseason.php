
<?php
include 'dbconnect.php';

// Fetch upcoming fixtures
$fixtureSql = "SELECT * FROM fixtures ORDER BY Matchdate ASC";
$fixtureResult = mysqli_query($conn, $fixtureSql);

// Fetch previous results
$resultSql = "SELECT * FROM results ORDER BY Matchdate DESC";
$resultsResult = mysqli_query($conn, $resultSql);

// Safely display database values
function displayValue($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Fixtures & Results | Athletaker</title>

    <link rel="stylesheet" href="/Athletaker/assets/css/style.css?v=4">
</head>

<body>

    <!-- NAVIGATION -->
    <nav class="navbar">

        <a href="Home.html" class="brand">
            ATHLE<span>TAKER</span>
        </a>

        <ul class="nav-links">
            <li><a href="Home.html">Home</a></li>
            <li><a href="Playerdetails.php">Players</a></li>
            <li><a href="thisseason.php">Fixtures</a></li>
            <li><a href="playercomparision.php">Compare</a></li>
            <li><a href="Historicalachievement.html">History</a></li>
            <li><a href="About.html">About</a></li>
        </ul>

    </nav>


    <!-- PAGE HEADER -->
    <section class="fixtures-hero">

        <div class="fixtures-hero-content">

            <span class="hero-label">MANCHESTER UNITED</span>

            <h1>
                FIXTURES <span>& RESULTS</span>
            </h1>

            <p>
                Follow every match, explore upcoming fixtures
                and revisit Manchester United's results.
            </p>

        </div>

    </section>


    <!-- UPCOMING FIXTURES -->
    <main class="fixtures-main">

        <section class="match-section">

            <div class="section-heading">
                <span class="eyebrow">What's next?</span>
                <h2>Upcoming Fixtures</h2>
                <p>Check out the upcoming Manchester United matches.</p>
            </div>

            <div class="match-grid">

                <?php if ($fixtureResult && mysqli_num_rows($fixtureResult) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($fixtureResult)): ?>

                        <article class="match-card">

                            <div class="match-competition">
                                <?php echo displayValue($row['Competition']); ?>
                            </div>

                            <div class="match-gameweek">
                                Gameweek <?php echo displayValue($row['Gameweek']); ?>
                            </div>

                            <div class="match-teams">

                                <div class="match-team">
                                    <span class="team-name">
                                        <?php echo displayValue($row['Hometeam']); ?>
                                    </span>
                                    <span class="team-label">HOME</span>
                                </div>

                                <span class="match-vs">VS</span>

                                <div class="match-team">
                                    <span class="team-name">
                                        <?php echo displayValue($row['Awayteam']); ?>
                                    </span>
                                    <span class="team-label">AWAY</span>
                                </div>

                            </div>

                            <div class="match-divider"></div>

                            <div class="match-information">
                                <p>
                                    <span>Venue</span>
                                    <?php echo displayValue($row['Venue']); ?>
                                </p>

                                <p>
                                    <span>Date</span>
                                    <?php echo displayValue($row['Matchdate']); ?>
                                </p>

                                <p>
                                    <span>Time</span>
                                    <?php echo displayValue($row['Matchtime']); ?>
                                </p>
                            </div>

                            <div class="match-status upcoming-status">
                                UPCOMING
                            </div>

                        </article>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="empty-matches">
                        <h3>No Upcoming Fixtures</h3>
                        <p>There are currently no upcoming matches available.</p>
                    </div>

                <?php endif; ?>

            </div>

        </section>


        <!-- PREVIOUS RESULTS -->
        <section class="match-section">

            <div class="section-heading">
                <span class="eyebrow">The journey so far</span>
                <h2>Previous Results</h2>
                <p>Look back at Manchester United's previous matches.</p>
            </div>

            <div class="match-grid">

                <?php if ($resultsResult && mysqli_num_rows($resultsResult) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($resultsResult)): ?>

                        <article class="match-card result-card">

                            <div class="match-competition">
                                <?php echo displayValue($row['Competition']); ?>
                            </div>

                            <div class="match-gameweek">
                                Gameweek <?php echo displayValue($row['Gameweek']); ?>
                            </div>

                            <div class="match-teams">

                                <div class="match-team">
                                    <span class="team-name">
                                        <?php echo displayValue($row['Hometeam']); ?>
                                    </span>
                                    <span class="team-label">HOME</span>
                                </div>

                                <span class="match-vs">VS</span>

                                <div class="match-team">
                                    <span class="team-name">
                                        <?php echo displayValue($row['Awayteam']); ?>
                                    </span>
                                    <span class="team-label">AWAY</span>
                                </div>

                            </div>

                            <div class="match-divider"></div>

                            <div class="match-information">

                                <p>
                                    <span>Venue</span>
                                    <?php echo displayValue($row['Venue']); ?>
                                </p>

                                <p>
                                    <span>Date</span>
                                    <?php echo displayValue($row['Matchdate']); ?>
                                </p>

                            </div>

                            <div class="match-status completed-status">
                                COMPLETED
                            </div>

                        </article>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="empty-matches">
                        <h3>No Previous Results</h3>
                        <p>There are currently no previous results available.</p>
                    </div>

                <?php endif; ?>

            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="footer">

        <p>
            &copy; 2026 <span>Athletaker</span>.
            An independent fan-made Manchester United project.
        </p>

    </footer>

</body>
</html>
