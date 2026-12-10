<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "customer") {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT r.*, p.pharmacy_name, p.address, p.city,
               ri.quantity, ri.unit_price, m.medicine_name
        FROM reservations r
        JOIN pharmacies p ON r.pharmacy_id = p.pharmacy_id
        JOIN reservation_items ri ON r.reservation_id = ri.reservation_id
        JOIN medicines m ON ri.inventory_id = m.medicine_id
        WHERE r.customer_id = ?
        ORDER BY r.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([$user_id]);
$reservations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation History | MediFind</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/ui-3d.js" defer></script>
    <style>
        main { max-width: 1040px; width: 100%; margin: 36px auto; padding: 0 7%; }
        h1 { color: #0f766e; text-align: center; margin-bottom: 24px; font-size: 28px; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-confirmed { background: #dbeafe; color: #1e40af; }
        .status-ready { background: #dcfce7; color: #166534; }
        .status-completed { background: #e2e8f0; color: #475569; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }
        .empty-state { text-align: center; padding: 40px; color: #64748b; }
    </style>
</head>
<body>
    <header class="app-header">
        <div class="nav-flex">
            <a href="dashboard.php" class="brand">
                <span class="brand-mark">+</span>
                <span>MediFind</span>
            </a>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="../logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>
    <main>
        <h1>My Reservation History</h1>
        <div class="table-card table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Medicine</th>
                        <th>Pharmacy</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reservations)): ?>
                        <tr><td colspan="7" class="empty-state">No reservations yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($reservations as $r): ?>
                            <tr>
                                <td>#<?= $r['reservation_id'] ?></td>
                                <td><?= htmlspecialchars($r['medicine_name']) ?></td>
                                <td><?= htmlspecialchars($r['pharmacy_name']) ?></td>
                                <td><?= $r['quantity'] ?></td>
                                <td>₹<?= number_format($r['unit_price'], 2) ?></td>
                                <td><span class="status-badge status-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                                <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
    </main>
</body>
</html>