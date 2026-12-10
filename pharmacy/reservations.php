<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "pharmacy") {
    header("Location: ../login.php");
    exit;
}

// Fetch pharmacy_id from DB using user_id
$pharm_stmt = $conn->prepare("SELECT pharmacy_id FROM pharmacies WHERE user_id = ?");
$pharm_stmt->execute([$_SESSION["user_id"]]);
$pharmacy = $pharm_stmt->fetch();
$pharmacy_id = $pharmacy ? $pharmacy['pharmacy_id'] : 0;

// Fetch pending reservations for this pharmacy
$stmt = $conn->prepare("SELECT r.*, u.name, u.email, m.medicine_name, ri.quantity, ri.unit_price
                        FROM reservations r
                        JOIN users u ON r.customer_id = u.user_id
                        JOIN reservation_items ri ON r.reservation_id = ri.reservation_id
                        JOIN medicines m ON ri.inventory_id = m.medicine_id
                        WHERE r.pharmacy_id = ? AND r.status = 'pending'
                        ORDER BY r.created_at DESC");
$stmt->execute([$pharmacy_id]);
$reservations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Reservations | MediFind</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/ui-3d.js" defer></script>
    <style>
        main {
            max-width: 1120px;
            width: 100%;
            margin: 36px auto;
            padding: 0 7%;
        }
        .reservations-container {
            padding: 32px;
            border-top: 5px solid #0d9488;
        }
        h1 {
            color: #0f766e;
            margin-top: 0;
            margin-bottom: 22px;
            font-size: 28px;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #64748b;
            font-size: 16px;
        }
    </style>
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

    <main>
        <div class="reservations-container card-3d">
            <h1>Pending Reservation Requests</h1>

            <?php if (empty($reservations)): ?>
                <div class="no-data">
                    No pending reservation requests at the moment.
                </div>
            <?php else: ?>
                <div class="table-wrap">
                <table class="res-table">
                    <tr>
                        <th>Customer Name</th>
                        <th>Email</th>
                        <th>Medicine</th>
                        <th>Requested Qty</th>
                        <th>Price/Unit</th>
                        <th>Action</th>
                    </tr>
                    <?php foreach ($reservations as $res): ?>
                    <tr>
                        <td><?= htmlspecialchars($res['name']) ?></td>
                        <td><?= htmlspecialchars($res['email']) ?></td>
                        <td><?= htmlspecialchars($res['medicine_name']) ?></td>
                        <td><strong><?= htmlspecialchars($res['quantity']) ?></strong></td>
                        <td>INR <?= htmlspecialchars($res['unit_price']) ?></td>
                        <td>
                            <a href="approve_reservation.php?id=<?= $res['reservation_id'] ?>" class="btn-approve">Approve</a>
                            <a href="reject_reservation.php?id=<?= $res['reservation_id'] ?>" class="btn-reject" style="margin-left: 6px;">Reject</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
                </div>
            <?php endif; ?>

            <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
        </div>
    </main>
</body>
</html>
