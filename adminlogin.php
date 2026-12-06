
<?php
require_once 'admin_auth.php';
require_once 'dbconnect.php';

if (!empty($_SESSION['admin_id']) && !empty($_SESSION['Login'])) {
    admin_redirect('admin.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    admin_verify_csrf();

    $name = trim($_POST['Name'] ?? '');
    $password = $_POST['Password'] ?? '';

    if ($name === '' || $password === '') {
        $error = 'Enter both your admin name and password.';
    } else {

        $stmt = mysqli_prepare(
            $conn,
            'SELECT admin_id, Name, Password FROM admin WHERE Name = ? LIMIT 1'
        );

        if (!$stmt) {
            $error = 'Unable to process login right now.';
        } else {

            mysqli_stmt_bind_param($stmt, 's', $name);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $admin = $result ? mysqli_fetch_assoc($result) : null;

            mysqli_stmt_close($stmt);

            if ($admin && password_verify($password, $admin['Password'])) {

                session_regenerate_id(true);

                $_SESSION['admin_id'] = $admin['admin_id'];
                $_SESSION['Login'] = $admin['Name'];

                unset($_SESSION['admin_csrf']);
                admin_csrf_token();

                admin_redirect('admin.php');

            } else {
                $error = 'Invalid admin name or password.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Sign In | Athletaker</title>

    <link rel="stylesheet" href="assets/css/admin.css?v=1">

    <style>
        body.login-body {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background:
                radial-gradient(circle at 15% 15%, #36579b44, transparent 34%),
                radial-gradient(circle at 85% 85%, #1a8d8540, transparent 30%),
                #0e141d;
        }

        .login-wrap {
            width: 100%;
            max-width: 430px;
        }

        .login-brand {
            text-align: center;
            margin-bottom: 25px;
        }

        .login-brand .brand-mark {
            margin: 0 auto 13px;
            width: 55px;
            height: 55px;
            font-size: 29px;
        }

        .login-brand h1 {
            font: 800 23px Manrope, sans-serif;
            letter-spacing: 1.4px;
        }

        .login-brand h1 span {
            color: #8ca9ff;
        }

        .login-brand p {
            margin-top: 7px;
            color: #8d9caf;
            font-size: 10px;
            letter-spacing: 2px;
        }

        .login-card {
            padding: 34px;
            background: #171f2b;
            border: 1px solid #2b3748;
            border-radius: 17px;
            box-shadow: 0 25px 70px #0007;
        }

        .login-card h2 {
            font: 800 23px Manrope, sans-serif;
            margin-bottom: 8px;
        }

        .login-card .sub {
            font-size: 12px;
            line-height: 1.6;
            color: #91a0b3;
            margin-bottom: 25px;
        }

        .login-card .form-field {
            margin-bottom: 17px;
        }

        .login-card .btn {
            width: 100%;
            margin-top: 5px;
            min-height: 45px;
        }

        .login-back {
            text-align: center;
            margin-top: 20px;
            color: #9aa8ba;
            font-size: 12px;
        }

        .login-back a:hover {
            color: #fff;
        }

        @media(max-width:480px) {
            .login-card {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body class="login-body">

<div class="login-wrap">

    <div class="login-brand">
        <div class="brand-mark">A</div>

        <h1>ATHLETA<span>KER</span></h1>

        <p>ADMINISTRATION PORTAL</p>
    </div>

    <div class="login-card">

        <h2>Welcome back</h2>

        <p class="sub">
            Sign in with your administrator credentials to manage Athletaker.
        </p>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error">
                <?= admin_e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="adminlogin.php">

            <?= admin_csrf_field() ?>

            <div class="form-field">

                <label for="Name">Admin name</label>

                <input
                    type="text"
                    id="Name"
                    name="Name"
                    autocomplete="username"
                    placeholder="Enter admin name"
                    value="<?= admin_e($_POST['Name'] ?? '') ?>"
                    required
                >

            </div>

            <div class="form-field">

                <label for="Password">Password</label>

                <div style="display:flex;gap:8px">

                    <input
                        style="flex:1;min-width:0"
                        type="password"
                        id="Password"
                        name="Password"
                        autocomplete="current-password"
                        placeholder="Enter password"
                        required
                    >

                    <button
                        class="btn btn-secondary"
                        type="button"
                        id="togglePassword"
                    >
                        Show
                    </button>

                </div>

            </div>

            <button class="btn" type="submit">
                Sign in to dashboard
            </button>

        </form>

        <div class="login-back">
            <a href="Home.html">← Back to Athletaker website</a>
        </div>

    </div>

</div>

<script>
document.getElementById('togglePassword').addEventListener('click', function () {

    const field = document.getElementById('Password');
    const visible = field.type === 'password';

    field.type = visible ? 'text' : 'password';
    this.textContent = visible ? 'Hide' : 'Show';

});
</script>

</body>
</html>
