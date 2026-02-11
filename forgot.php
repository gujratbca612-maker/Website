<?php
include "config/db.php";

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

require __DIR__ . "/PHPMailer/PHPMailer.php";
require __DIR__ . "/PHPMailer/SMTP.php";
require __DIR__ . "/PHPMailer/Exception.php";

$msg = "";
$email = "";

if (isset($_POST['send'])) {
    $email = trim($_POST['email'] ?? "");
    $safeEmail = mysqli_real_escape_string($conn, $email);
    $otp = rand(100000, 999999);
    $expire = date("Y-m-d H:i:s", strtotime("+10 minutes"));

    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$safeEmail'");

    if (mysqli_num_rows($check) == 1) {
        mysqli_query(
            $conn,
            "UPDATE users SET otp='$otp', otp_expire='$expire' WHERE email='$safeEmail'"
        );

        $_SESSION['reset_email'] = $safeEmail;

        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = "smtp.gmail.com";
            $mail->SMTPAuth = true;
            $mail->Username = "replyotp252@gmail.com";
            $mail->Password = "dmzhwxtbbhcqzutk";
            $mail->SMTPSecure = "tls";
            $mail->Port = 587;

            $mail->setFrom("no-reply@authsystem.com", "CareAxis Auth Center");
            $mail->addAddress($safeEmail);
            $mail->addReplyTo("no-reply@authsystem.com", "No Reply");

            $mail->isHTML(true);
            $mail->Subject = "Password Reset OTP";
            $mail->Body = "
                <h3>Password Reset Request</h3>
                <p>Your one-time verification code:</p>
                <h2 style='letter-spacing:3px;'>$otp</h2>
                <p>This OTP is valid for 10 minutes.</p>
                <p>Do not share this code with anyone.</p>
            ";

            $mail->send();

            header("Location: verify_otp.php");
            exit;
        } catch (Exception $e) {
            $msg = "Unable to send OTP right now. Please try again.";
        }
    } else {
        $msg = "Email not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | CareAxis Healthcare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
    <div class="page-shell">
        <aside class="visual-panel">
            <div>
                <span class="brand-chip">CareAxis Healthcare</span>
                <h2>Recover account access safely.</h2>
                <p>
                    Use your registered email to receive a one-time code and restore your account
                    without exposing sensitive healthcare access.
                </p>

                <ul class="benefit-list">
                    <li>OTP-based verification for secure recovery</li>
                    <li>Fast reset flow with expiry protection</li>
                    <li>Built for patient and staff privacy</li>
                </ul>
            </div>

            <p class="panel-footnote">
                Recovery requests are protected and time limited for security.
            </p>
        </aside>

        <main class="auth-card">
            <span class="tag">Password Recovery</span>
            <h1>Forgot your password?</h1>
            <p class="auth-intro">
                Enter your registered email and we will send a secure OTP to continue reset.
            </p>

            <form method="post" class="auth-form">
                <div class="field-group">
                    <label for="email">Registered Email</label>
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

                <button name="send" class="btn-primary">Send OTP</button>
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
