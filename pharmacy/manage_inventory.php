<?php
session_start();
require_once "../config/database.php";

// Security Check
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "pharmacy") {
    header("Location: ../login.php");
    exit;
}

// Get the pharmacy_id
$stmt = $conn->prepare("SELECT pharmacy_id FROM pharmacies WHERE user_id = ?");
$stmt->execute([$_SESSION["user_id"]]);
$pharmacy = $stmt->fetch();
$p_id = $pharmacy['pharmacy_id'];

// Get all inventory items
$sql = "SELECT i.*, m.medicine_name
        FROM inventory i
        JOIN medicines m ON i.medicine_id = m.medicine_id
        WHERE i.pharmacy_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$p_id]);
$inventory = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Inventory | MediFind</title>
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
            <a href="dashboard.php">Dashboard</a>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
</header>

<main class="page-main" style="max-width: 920px;">
<div class="content-card" style="padding: 32px; border-top: 5px solid #0d9488;">

    <!-- HEADER ROW: Back Button + Message Box -->
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; margin-bottom: 20px;">
        <h1 style="color: #0f766e; font-size: 26px; margin: 0;">Current Inventory</h1>

        <div class="msg-success" style="margin: 0; padding: 8px 14px; font-size: 13px;">
            Inventory Loaded Successfully
        </div>
    </div>

    <!-- Add New Medicine Link -->
    <a href="add_medicine.php" class="btn-3d" style="margin-bottom: 20px;">
        + Add New Medicine
    </a>

    <!-- Inventory Table -->
    <div class="table-wrap">
    <table class="table-card">
        <thead>
            <tr>
                <th>Medicine Name</th>
                <th>Quantity</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($inventory)): ?>
                <tr>
                    <td colspan="3" style="text-align: center; padding: 32px; color: #64748b;">No inventory items yet. Add your first medicine above.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($inventory as $item): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($item['medicine_name']) ?></strong></td>
                    <td><?= htmlspecialchars($item['quantity']) ?></td>
                    <td>INR <?= htmlspecialchars($item['price']) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    </div>

    <a href="dashboard.php" class="back-link">&larr; Back to Dashboard</a>

</div>
</main>

</body>
</html>