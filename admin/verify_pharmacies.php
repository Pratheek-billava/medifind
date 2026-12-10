<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

// Fetch all pending pharmacies
$sql = "SELECT p.*, u.email FROM pharmacies p
        JOIN users u ON p.user_id = u.user_id
        WHERE p.verification_status = 'pending'";
$stmt = $conn->query($sql);
$pending_pharmacies = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Pharmacy Approvals | MediFind</title>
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
                <a href="dashboard.php">Dashboard</a>
                <a href="../logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>

    <main class="page-main" style="max-width: 960px;">
        <div class="admin-card card-3d" style="padding: 32px; border-top: 5px solid #0d9488;">
            <h1 style="color: #0f766e; font-size: 28px; margin-bottom: 20px;">Pending Pharmacy Approvals</h1>

            <div class="table-wrap">
            <table class="pending-table">
                <thead>
                    <tr>
                        <th>Pharmacy Name</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pending_pharmacies)): ?>
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 36px; color: #64748b;">No pending pharmacy approvals right now.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pending_pharmacies as $p): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($p['pharmacy_name']) ?></strong></td>
                            <td><?= htmlspecialchars($p['email']) ?></td>
                            <td>
                                <a href="approve.php?id=<?= $p['pharmacy_id'] ?>" class="btn-approve">Approve</a>
                            </td>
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