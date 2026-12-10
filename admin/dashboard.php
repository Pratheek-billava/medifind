<?php
session_start();
require_once "../config/database.php";

// Admin Security Check
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | MediFind</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/ui-3d.js" defer></script>
</head>
<body>
    <header class="app-header">
        <div class="nav-flex">
            <a href="dashboard.php" class="brand">
                <span class="brand-mark">+</span>
                <span>MediFind Admin</span>
            </a>
            <div class="nav-links">
                <a href="../profile.php">My Profile</a>
                <a href="../logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>

    <main class="page-main">
        <h1 class="page-hero-title">Admin Control Panel</h1>
        <p class="page-hero-subtitle">Hello, <?= htmlspecialchars($_SESSION["name"]) ?>. Manage pharmacy verifications and global medicines.</p>

        <div class="dashboard-grid">
            <div class="card tilt-3d">
                <div class="icon-3d" aria-hidden="true">&#9989;</div>
                <h3>Verify New Pharmacies</h3>
                <p>Review and approve pending pharmacy registrations.</p>
                <a href="verify_pharmacies.php" class="btn-3d">Review Requests</a>
            </div>
            <div class="card tilt-3d">
                <div class="icon-3d" aria-hidden="true">&#128138;</div>
                <h3>Global Medicine List</h3>
                <p>Add and manage medicines in the central catalog.</p>
                <a href="manage_medicines.php" class="btn-3d">Manage Catalog</a>
            </div>
        </div>
    </main>
</body>
</html>