<?php
include "config/db.php";

$msg = "";
$name = "";
$email = "";

if (isset($_POST['register'])) {
    $name = trim($_POST['name'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";

    $safeName = mysqli_real_escape_string($conn, $name);
    $safeEmail = mysqli_real_escape_string($conn, $email);

    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$safeEmail'");

    if (mysqli_num_rows($check) > 0) {
        $msg = "Email already registered.";
    } elseif (strlen($password) < 8) {
        $msg = "Password must be at least 8 characters.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        mysqli_query($conn, "INSERT INTO users(name,email,password) VALUES('$safeName','$safeEmail','$hashedPassword')");
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | CareAxis Healthcare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
    <div class="page-shell">
        <aside class="visual-panel">
            <div>
                <span class="brand-chip">CareAxis Healthcare</span>
                <h2>Launch your secure healthcare account.</h2>
                <p>
                    Create your portal profile to access appointments, care updates,
                    and protected support channels in one place.
                </p>

                <ul class="benefit-list">
                    <li>Single account for staff and patient workflows</li>
                    <li>Reliable authentication with strong encryption</li>
                    <li>Fast onboarding for modern healthcare operations</li>
                </ul>
            </div>

            <p class="panel-footnote">
                Start a professional experience designed for healthcare trust.
            </p>
        </aside>

        <main class="auth-card">
            <span class="tag">Create Account</span>
            <h1>Get started</h1>
            <p class="auth-intro">
                Register your account and set up secure access to healthcare tools and services.
            </p>

            <form method="post" class="auth-form">
                <div class="field-group">
                    <label for="name">Full Name</label>
                    <input
                        id="name"
                        class="input-control"
                        name="name"
                        required
                        placeholder="Dr. / Patient Name"
                        value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                    >
                </div>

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
                        minlength="8"
                        placeholder="Minimum 8 characters"
                    >
                </div>

                <button name="register" class="btn-primary">Create Account</button>
            </form>

            <?php if ($msg !== "") { ?>
                <p class="msg error"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></p>
            <?php } ?>

            <div class="stack-links">
                <a href="login.php">Already have an account? Log in</a>
            </div>
        </main>
    </div>
</body>
</html>
