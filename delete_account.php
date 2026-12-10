<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$role = $_SESSION["role"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $conn->beginTransaction();

        if ($role === "pharmacy") {
            // Get pharmacy_id
            $stmt = $conn->prepare("SELECT pharmacy_id FROM pharmacies WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $pharmacy = $stmt->fetch();

            if ($pharmacy) {
                $pharm_id = $pharmacy['pharmacy_id'];

                // Delete inventory items
                $stmt = $conn->prepare("DELETE FROM inventory WHERE pharmacy_id = ?");
                $stmt->execute([$pharm_id]);

                // Delete reservation items for this pharmacy's reservations
                $stmt = $conn->prepare("DELETE ri FROM reservation_items ri JOIN reservations r ON ri.reservation_id = r.reservation_id WHERE r.pharmacy_id = ?");
                $stmt->execute([$pharm_id]);

                // Delete reservations
                $stmt = $conn->prepare("DELETE FROM reservations WHERE pharmacy_id = ?");
                $stmt->execute([$pharm_id]);

                // Delete pharmacy profile
                $stmt = $conn->prepare("DELETE FROM pharmacies WHERE pharmacy_id = ?");
                $stmt->execute([$pharm_id]);
            }
        } elseif ($role === "customer") {
            // Delete customer's reservation items and reservations
            $stmt = $conn->prepare("DELETE ri FROM reservation_items ri JOIN reservations r ON ri.reservation_id = r.reservation_id WHERE r.customer_id = ?");
            $stmt->execute([$user_id]);

            $stmt = $conn->prepare("DELETE FROM reservations WHERE customer_id = ?");
            $stmt->execute([$user_id]);
        }

        // Delete notifications
        $stmt = $conn->prepare("DELETE FROM notifications WHERE user_id = ?");
        $stmt->execute([$user_id]);

        // Delete user account
        $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->execute([$user_id]);

        $conn->commit();

        // Destroy session
        session_unset();
        session_destroy();

        header("Location: index.php?deleted=1");
        exit;
    } catch (PDOException $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        error_log($e->getMessage());
        $error = "Something went wrong while deleting your account. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Account | MediFind</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/ui-3d.js" defer></script>
    <style>
        main {
            max-width: 520px;
            width: 100%;
            margin: 64px auto;
            padding: 0 20px;
            text-align: center;
        }
        .danger-card {
            padding: 40px;
            border-top: 5px solid #e11d48;
        }
        h1 { color: #e11d48; margin-top: 0; margin-bottom: 14px; }
        p { color: #64748b; line-height: 1.6; margin-bottom: 12px; }
        .danger-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 24px;
            align-items: center;
        }
    </style>
</head>
<body>
    <header class="app-header">
        <div class="nav-flex">
            <a href="profile.php" class="brand">
                <span class="brand-mark">+</span>
                <span>MediFind</span>
            </a>
            <div class="nav-links">
                <a href="profile.php">My Profile</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>

    <main>
        <div class="danger-card card-3d">
            <h1>Delete Account</h1>
            <p>Are you sure you want to delete your account? This action is <strong>permanent</strong> and cannot be undone.</p>
            <p>All your data, including reservations, inventory, and profile information, will be permanently removed.</p>

            <?php if (isset($error)): ?>
                <div class="error-message"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="danger-actions">
                <form method="POST" style="width: 100%;">
                    <button type="submit" class="btn-confirm" style="width: 100%;">Yes, Delete My Account</button>
                </form>
                <a href="javascript:history.back()" class="btn-cancel" style="width: 100%;">Cancel</a>
            </div>
        </div>
    </main>
</body>
</html>