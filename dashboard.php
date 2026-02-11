<?php
include "config/db.php";
if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit;
}

$safeName = htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8');
$todayDate = date("l, d F Y");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | CareAxis Healthcare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-page">
    <div class="dashboard-shell">
        <header class="dash-topbar">
            <div class="dash-brand">
                <div class="dash-logo">CA</div>
                <div>
                    <h1>CareAxis Healthcare Portal</h1>
                    <p>Secure operations dashboard</p>
                </div>
            </div>

            <a href="logout.php" class="btn-logout">Sign Out</a>
        </header>

        <section class="hero-card">
            <h2>Welcome, <?= $safeName ?></h2>
            <p>
                You are logged in to a protected healthcare workspace. Monitor service health,
                support readiness, and patient-facing activity from one clean control panel.
            </p>
            <span class="hero-meta">Today: <?= htmlspecialchars($todayDate, ENT_QUOTES, 'UTF-8') ?></span>
        </section>

        <section class="stats-grid">
            <article class="stat-card">
                <h3>Appointments Today</h3>
                <p>24</p>
            </article>
            <article class="stat-card">
                <h3>Doctors On Duty</h3>
                <p>11</p>
            </article>
            <article class="stat-card">
                <h3>Support Response</h3>
                <p>08m</p>
            </article>
        </section>

        <section class="grid-two">
            <article class="panel">
                <h3>Service Queue</h3>
                <ul class="panel-list">
                    <li>
                        <div>
                            <strong>Patient Intake Review</strong>
                            <span>Updated 10 minutes ago</span>
                        </div>
                        <span class="status-pill">Running</span>
                    </li>
                    <li>
                        <div>
                            <strong>Lab Report Sync</strong>
                            <span>Last sync at 10:45 AM</span>
                        </div>
                        <span class="status-pill">Stable</span>
                    </li>
                    <li>
                        <div>
                            <strong>Telehealth Access Gateway</strong>
                            <span>All regions available</span>
                        </div>
                        <span class="status-pill">Online</span>
                    </li>
                </ul>
            </article>

            <article class="panel">
                <h3>Care Coordination Notes</h3>
                <ul class="panel-list">
                    <li>
                        <div>
                            <strong>Evening shift handoff</strong>
                            <span>Prepare discharge summaries</span>
                        </div>
                        <span class="status-pill">Planned</span>
                    </li>
                    <li>
                        <div>
                            <strong>Cardiology review window</strong>
                            <span>2:30 PM to 4:00 PM</span>
                        </div>
                        <span class="status-pill">Scheduled</span>
                    </li>
                    <li>
                        <div>
                            <strong>Patient helpdesk callback list</strong>
                            <span>6 requests pending</span>
                        </div>
                        <span class="status-pill">Pending</span>
                    </li>
                </ul>
            </article>
        </section>
    </div>
</body>
</html>
