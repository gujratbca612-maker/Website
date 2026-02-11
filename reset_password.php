<?php
include "config/db.php";

if (!isset($_SESSION['reset_email']) || !isset($_SESSION['otp_verified']) || $_SESSION['otp_verified'] !== true) {
    header("Location: forgot.php");
    exit;
}

$msg = "";
$email = $_SESSION['reset_email'];

if (isset($_POST['reset'])) {
    $password = $_POST['password'] ?? "";
    $confirmPassword = $_POST['confirm_password'] ?? "";

    if (strlen($password) < 8) {
        $msg = "Password must be at least 8 characters.";
    } elseif ($password !== $confirmPassword) {
        $msg = "Passwords do not match.";
    } else {
        $safeEmail = mysqli_real_escape_string($conn, $email);
        $safePassword = password_hash($password, PASSWORD_BCRYPT);

        mysqli_query(
            $conn,
            "UPDATE users
            SET password='$safePassword', otp=NULL, otp_expire=NULL
            WHERE email='$safeEmail'"
        );

        unset($_SESSION['reset_email'], $_SESSION['otp_verified']);
        header("Location: login.php?reset=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | CareAxis Healthcare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
    <div class="page-shell">
        <aside class="visual-panel">
            <div>
                <span class="brand-chip">CareAxis Healthcare</span>
                <h2>Create a new secure password.</h2>
                <p>
                    Finish the recovery process by setting a strong password for your healthcare account.
                </p>

                <ul class="benefit-list">
                    <li>Encrypted password storage using bcrypt hashing</li>
                    <li>OTP data cleared immediately after reset</li>
                    <li>Security-focused flow for healthcare access</li>
                </ul>
            </div>

            <p class="panel-footnote">
                Use a unique password that is not shared across services.
            </p>
        </aside>

        <main class="auth-card">
            <span class="tag">Credential Update</span>
            <h1>Reset password</h1>
            <p class="auth-intro">
                Set a fresh password for
                <strong><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></strong>
                and secure your account.
            </p>

            <form method="post" class="auth-form">
                <div class="field-group">
                    <label for="password">New Password</label>
                    <input
                        id="password"
                        class="input-control"
                        type="password"
                        name="password"
                        required
                        minlength="8"
                        placeholder="Minimum 8 characters"
                    >
                </div>

                <div class="field-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input
                        id="confirm_password"
                        class="input-control"
                        type="password"
                        name="confirm_password"
                        required
                        minlength="8"
                        placeholder="Retype your new password"
                    >
                </div>

                <button name="reset" class="btn-primary">Update Password</button>
            </form>

            <?php if ($msg !== "") { ?>
                <p class="msg error"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></p>
            <?php } ?>

            <div class="stack-links">
                <a href="login.php">Back to login</a>
            </div>
        </main>
    </div>
</body>
</html>
