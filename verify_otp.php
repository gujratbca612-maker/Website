<?php
include "config/db.php";

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot.php");
    exit;
}

$email = $_SESSION['reset_email'];
$msg = "";

if (isset($_POST['verify'])) {
    $otp = trim($_POST['otp'] ?? "");
    $safeOtp = mysqli_real_escape_string($conn, $otp);
    $safeEmail = mysqli_real_escape_string($conn, $email);

    $q = mysqli_query(
        $conn,
        "SELECT id FROM users
         WHERE email='$safeEmail'
         AND otp='$safeOtp'
         AND otp_expire > NOW()"
    );

    if (mysqli_num_rows($q) == 1) {
        $_SESSION['otp_verified'] = true;
        header("Location: reset_password.php");
        exit;
    } else {
        $msg = "Invalid or expired OTP.";
    }
}

$masked_email = $email;
$atPos = strpos($email, "@");
if ($atPos !== false) {
    $masked_email = substr($email, 0, 1) . "****" . substr($email, $atPos);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP | CareAxis Healthcare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
    <div class="page-shell">
        <aside class="visual-panel">
            <div>
                <span class="brand-chip">CareAxis Healthcare</span>
                <h2>Verification in progress.</h2>
                <p>
                    Enter the six-digit code sent to your registered mailbox to securely continue
                    the password reset process.
                </p>

                <ul class="benefit-list">
                    <li>One-time code with expiry validation</li>
                    <li>Secure handoff to password update page</li>
                    <li>Protection against unauthorized reset attempts</li>
                </ul>
            </div>

            <p class="panel-footnote">
                Only verified sessions can proceed to credential reset.
            </p>
        </aside>

        <main class="auth-card">
            <span class="tag">OTP Verification</span>
            <h1>Confirm your code</h1>
            <p class="masked-mail">
                OTP sent to <strong><?= htmlspecialchars($masked_email, ENT_QUOTES, 'UTF-8') ?></strong>
            </p>

            <form method="post" class="auth-form">
                <div class="field-group">
                    <label for="otp">6-digit OTP</label>
                    <input
                        id="otp"
                        class="input-control"
                        type="text"
                        name="otp"
                        required
                        placeholder="Enter 6-digit OTP"
                        maxlength="6"
                        pattern="[0-9]{6}"
                        inputmode="numeric"
                    >
                </div>

                <button type="submit" name="verify" class="btn-primary">Verify OTP</button>
            </form>

            <?php if ($msg !== "") { ?>
                <p class="msg error"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></p>
            <?php } ?>

            <div class="stack-links">
                <a href="forgot.php">Resend with another email</a>
                <a href="login.php">Back to login</a>
            </div>
        </main>
    </div>
</body>
</html>
