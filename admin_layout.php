
<?php
require_once __DIR__ . '/admin_auth.php';

function admin_page_start(string $title, string $active = ''): void
{
    $adminName = admin_e($_SESSION['Login'] ?? 'Administrator');
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?= admin_e($title) ?> | Athletaker Admin</title>

        <link rel="stylesheet" href="assets/css/admin.css?v=1">
    </head>

    <body class="admin-body">

    <div class="admin-shell">

        <aside class="admin-sidebar">

            <a class="admin-brand" href="admin.php">
                <span class="brand-mark">A</span>

                <span>
                    <strong>ATHLETAKER</strong>
                    <small>ADMIN CONTROL</small>
                </span>
            </a>

            <div class="sidebar-label">WORKSPACE</div>

            <nav class="admin-nav">

                <a class="<?= $active === 'dashboard' ? 'active' : '' ?>"
                   href="admin.php">
                    <span>▦</span> Dashboard
                </a>

                <a class="<?= $active === 'players' ? 'active' : '' ?>"
                   href="adminviewplayer.php">
                    <span>♟</span> Players
                </a>

                <a class="<?= $active === 'add-player' ? 'active' : '' ?>"
                   href="admininsertplayerdata.php">
                    <span>＋</span> Add Player
                </a>

                <a class="<?= $active === 'fixtures' ? 'active' : '' ?>"
                   href="adminviewthisseason.php#fixtures">
                    <span>◷</span> Fixtures & Results
                </a>

                <a class="<?= $active === 'add-fixture' ? 'active' : '' ?>"
                   href="admininsertfixtures.php">
                    <span>＋</span> Add Fixture
                </a>

                <a class="<?= $active === 'add-result' ? 'active' : '' ?>"
                   href="admininsertresults.php">
                    <span>＋</span> Add Result
                </a>

            </nav>

            <div class="sidebar-bottom">

                <a class="website-link" href="index.php">
                    ↗ View website
                </a>

                <form action="logout.php" method="POST">
                    <?= admin_csrf_field() ?>

                    <button class="logout-button" type="submit">
                        ⇥ Sign out
                    </button>
                </form>

            </div>

        </aside>

        <main class="admin-main">

            <header class="admin-topbar">

                <div>
                    <div class="eyebrow">
                        ATHLETAKER / ADMINISTRATION
                    </div>

                    <h1><?= admin_e($title) ?></h1>
                </div>

                <div class="admin-user">

                    <span class="user-avatar">
                        <?= admin_e(strtoupper(substr($adminName, 0, 1))) ?>
                    </span>

                    <span>
                        <strong><?= $adminName ?></strong>
                        <small>Administrator</small>
                    </span>

                </div>

            </header>

            <section class="admin-content">

    <?php
}

function admin_page_end(): void
{
    ?>

            </section>

            <footer class="admin-footer">
                Athletaker Administration
                <span>•</span>
                <?= date('Y') ?>
            </footer>

        </main>

    </div>

    </body>
    </html>

    <?php
}
