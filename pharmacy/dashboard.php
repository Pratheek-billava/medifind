<?php
session_start();
require_once "../config/database.php";

// Security check
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "pharmacy") {
    header("Location: ../login.php");
    exit;
}

// Fetch pharmacy details for personalized welcome
$stmt = $conn->prepare("SELECT pharmacy_name FROM pharmacies WHERE user_id = ?");
$stmt->execute([$_SESSION["user_id"]]);
$pharmacy = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy Dashboard | MediFind</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/ui-3d.js" defer></script>
</head>
<body>
    <header class="app-header">
        <div class="nav-flex">
            <a href="dashboard.php" class="brand">
                <span class="brand-mark">+</span>
                <span>MediFind Pharmacy</span>
            </a>
            <div class="nav-links">
                <a href="../profile.php">My Profile</a>
                <a href="../logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>

    <main class="page-main">
        <h1 class="page-hero-title">Welcome, <?= htmlspecialchars($pharmacy['pharmacy_name'] ?? 'Pharmacy Owner') ?></h1>
        <p class="page-hero-subtitle">Manage your store's inventory, location, and reservation requests from here.</p>

        <div class="dashboard-grid">
            <div class="card tilt-3d">
                <div class="icon-3d" aria-hidden="true">&#128230;</div>
                <h3>Current Inventory</h3>
                <p>View and edit your stocked medicines.</p>
                <a href="manage_inventory.php" class="btn-3d">Manage Stock</a>
            </div>
            <div class="card tilt-3d">
                <div class="icon-3d" aria-hidden="true">&#10133;</div>
                <h3>Add Medicine</h3>
                <p>Add new items to your pharmacy stock.</p>
                <a href="add_medicine.php" class="btn-3d">Add New</a>
            </div>
            <div class="card tilt-3d">
                <div class="icon-3d" aria-hidden="true">&#128203;</div>
                <h3>Reservations</h3>
                <p>View customer pickup requests.</p>
                <a href="reservations.php" class="btn-3d">View Requests</a>
            </div>
            <div class="card tilt-3d">
                <div class="icon-3d" aria-hidden="true">&#128205;</div>
                <h3>Set Location</h3>
                <p>Share your pharmacy location with customers.</p>
                <a href="set_location.php" class="btn-3d">Update Location</a>
            </div>
            <div class="card tilt-3d">
                <div class="icon-3d" aria-hidden="true">&#128276;</div>
                <h3>Notifications</h3>
                <p>View customer reservation alerts.</p>
                <a href="../notifications.php" class="btn-3d">View Alerts</a>
            </div>
        </div>
    </main>
</body>
</html>