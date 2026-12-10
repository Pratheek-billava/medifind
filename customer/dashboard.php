<?php
session_start();
require_once "../config/database.php";

// Customer Security Check
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "customer") {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard | MediFind</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/ui-3d.js" defer></script>
    <style>
        .customer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
            margin-top: 28px;
            perspective: 1100px;
        }
        .search-card {
            padding: 30px 26px;
            border-top: 4px solid #0d9488;
            text-align: center;
        }
        .search-card h3 {
            color: #0f766e;
            margin-bottom: 10px;
            font-size: 20px;
        }
        .search-card p {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 18px;
        }
    </style>
</head>
<body>
    <header class="app-header">
        <div class="nav-flex">
            <a href="../index.php" class="brand">
                <span class="brand-mark">+</span>
                <span>MediFind</span>
            </a>
            <div class="nav-links">
                <a href="../index.php">Home</a>
                <a href="../notifications.php">Notifications</a>
                <a href="../profile.php">My Profile</a>
                <a href="../logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>

    <main class="page-main" style="text-align: center;">
        <h1 class="page-hero-title">Welcome, <?= htmlspecialchars($_SESSION["name"]) ?></h1>
        <p class="page-hero-subtitle">Search for medicines, discover nearby pharmacies, or check your reservations.</p>

        <div class="customer-grid">
            <div class="search-card card-3d">
                <div class="icon-3d" aria-hidden="true">&#128138;</div>
                <h3>Search Medicines</h3>
                <p>Find pharmacies that have your medicine in stock right now.</p>
                <form action="search.php" method="GET" class="search-bar-3d" style="max-width: 100%;">
                    <input type="search" name="medicine" placeholder="Enter medicine name..." required style="border: none; box-shadow: none; padding: 10px 12px;">
                    <button type="submit" style="padding: 10px 18px;">Search</button>
                </form>
            </div>

            <div class="search-card card-3d">
                <div class="icon-3d" aria-hidden="true">&#127973;</div>
                <h3>Find Pharmacy Shop</h3>
                <p>Locate approved pharmacies by name, city, or street address.</p>
                <form action="find_pharmacy.php" method="GET" class="search-bar-3d" style="max-width: 100%;">
                    <input type="search" name="pharmacy" placeholder="Pharmacy name or city..." required style="border: none; box-shadow: none; padding: 10px 12px;">
                    <button type="submit" style="padding: 10px 18px;">Find</button>
                </form>
            </div>
        </div>

        <div style="margin: 34px auto 10px; text-align: center;">
            <a href="reservation_history.php" class="btn-3d">View Reservation History</a>
        </div>
    </main>
</body>
</html>