<?php
include "config/db.php";

$msg = "";
$success = "";
$email = "";

if (isset($_GET['reset']) && $_GET['reset'] === "1") {
    $success = "Password changed successfully. Please log in.";
}

if (isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? "");
    $pass = $_POST['password'] ?? "";

    $safeEmail = mysqli_real_escape_string($conn, $email);
    $q = mysqli_query($conn, "SELECT * FROM users WHERE email='$safeEmail'");

    if (mysqli_num_rows($q) === 1) {
        $u = mysqli_fetch_assoc($q);

        if (password_verify($pass, $u['password'])) {
            $_SESSION['uid'] = $u['id'];
            $_SESSION['name'] = $u['name'];
            header("Location: dashboard.php");
            exit;
        }
    }

    $msg = "Invalid email or password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CareAxis Healthcare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
    <div class="page-shell">
        <aside class="visual-panel">
            <div>
                <span class="brand-chip">CareAxis Healthcare</span>
                <h2>Smart patient access for modern care teams.</h2>
                <p>
                    Secure sign-in, recovery workflows, and account protection designed for
                    hospitals, clinics, and digital care services.
                </p>

                <ul class="benefit-list">
                    <li>Trusted account security for patient records</li>
                    <li>Fast password recovery with OTP verification</li>
                    <li>Clean workflow for staff and patient support</li>
                </ul>
            </div>

            <p class="panel-footnote">
                Healthcare access center. Secure, reliable, and professional.
            </p>
        </aside>

        <main class="auth-card">
            <span class="tag">Member Login</span>
            <h1>Welcome back</h1>
            <p class="auth-intro">
                Log in to continue managing your healthcare account and protected service access.
            </p>

            <form method="post" class="auth-form">
                <div class="field-group">
                    <label for="email">Email Address</label>
                    <input
                        id="email"
                        class="input-control"
                        type="email"
                        name="email"
                        required
                        placeholder="name@hospitalmail.com"
                        value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                    >
                </div>

                <div class="field-group">
                    <label for="password">Password</label>
                    <input
                        id="password"
                        class="input-control"
                        type="password"
                        name="password"
                        required
                        placeholder="Enter password"
                    >
                </div>

                <button type="submit" name="login" class="btn-primary">Log In</button>
            </form>

            <?php if ($success !== "") { ?>
                <p class="msg success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></p>
            <?php } ?>

            <?php if ($msg !== "") { ?>
                <p class="msg error"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></p>
            <?php } ?>

            <div class="stack-links">
                <a href="forgot.php">Forgot your password?</a>
                <a href="register.php">New user? Create an account</a>
            </div>
        </main>
    </div>
</body>
</html>
