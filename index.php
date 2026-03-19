<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

$review_count = $conn->query("SELECT * FROM review_schedule")->num_rows;
$class_count  = $conn->query("SELECT * FROM class_schedule")->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div id="logoutModal" class="logout-modal-overlay">
    <div class="logout-modal">
        <button type="button" class="logout-modal-close" id="closeLogoutModal">&times;</button>

        <div class="logout-modal-icon">🔒</div>
        <h3>Confirm Logout</h3>
        <p>Are you sure you want to logout from your account?</p>

        <div class="logout-modal-actions">
            <button type="button" class="logout-cancel-btn" id="cancelLogoutBtn">Cancel</button>
            <button type="button" class="logout-confirm-btn" id="confirmLogoutBtn">Yes, Logout</button>
        </div>
    </div>
</div>

<header class="main-header">

    <div class="header-left">
        <a href="index.php" class="logo-link">
        <h1 class="logo">🎓 EduPro</h1>
    </div>

    <div class="header-center">
        <a href="review.php" class="nav-link nav-pill nav-review">Review</a>
        <a href="class.php" class="nav-link nav-pill nav-classes active">Classes</a>
    </div>

    <div class="header-right">
        <span class="welcome">Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

</header>

<div class="container dashboard-container">

    <section class="dashboard-hero fade-in">
        <div class="dashboard-hero-left">
            <p class="dashboard-badge">STUDENT PORTAL</p>
            <h2 class="dashboard-main-title">Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h2>
            <p class="dashboard-subtitle">
                Stay on track with your review sessions and class schedules in one organized dashboard.
            </p>

            <div class="dashboard-hero-actions">
                <a href="review.php" class="hero-btn primary-hero-btn">Open Review</a>
                <a href="class.php" class="hero-btn secondary-hero-btn">Open Classes</a>
            </div>
        </div>

        <div class="dashboard-hero-right">
            <div class="clock-card">
                <div class="clock-label">Current Time</div>
                <h3 id="clock" class="clock">--:--:--</h3>
                <p class="clock-note">Manage your school schedule better every day</p>
            </div>
        </div>
    </section>

    <section class="dashboard-overview card fade-in">
        <div class="section-top">
            <div>
                <p class="section-kicker">OVERVIEW</p>
                <h2 class="dashboard-title">📊 Dashboard Overview</h2>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card review-card">
                <div class="stat-glow"></div>
                <div class="stat-icon">📝</div>
                <div class="stat-info">
                    <h3>Review Schedules</h3>
                    <p><?php echo $review_count; ?></p>
                    <span class="stat-desc">Total review plans saved</span>
                </div>
            </div>

            <div class="stat-card class-card">
                <div class="stat-glow"></div>
                <div class="stat-icon">📚</div>
                <div class="stat-info">
                    <h3>Class Schedules</h3>
                    <p><?php echo $class_count; ?></p>
                    <span class="stat-desc">Total class entries available</span>
                </div>
            </div>
        </div>

        <div class="quick-panel">
            <div class="quick-box">
                <span class="quick-label">Total Records</span>
                <strong><?php echo $review_count + $class_count; ?></strong>
            </div>

            <div class="quick-box">
                <span class="quick-label">Reviews</span>
                <strong><?php echo $review_count; ?></strong>
            </div>

            <div class="quick-box">
                <span class="quick-label">Classes</span>
                <strong><?php echo $class_count; ?></strong>
            </div>
        </div>
    </section>

</div>

<div class="bg-layer">
    <div class="mountain m1"></div>
    <div class="mountain m2"></div>
    <div class="mountain m3"></div>
</div>

<script src="script.js"></script>
</body>
</html>