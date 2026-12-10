<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "customer") {
    header("Location: ../login.php");
    exit;
}

// Get medicine and pharmacy ID from URL or POST data
$med_id = $_REQUEST['med_id'] ?? 0;
$pharm_id = $_REQUEST['pharm_id'] ?? 0;
$med_name = $_REQUEST['med_name'] ?? 'Medicine';

$message = "";
$is_success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $quantity_requested = (int)($_POST['quantity'] ?? 1);

    if (empty($med_id) || empty($pharm_id)) {
        $message = "Invalid medicine or pharmacy selection.";
    } else {
        try {
            // Find inventory item first to verify stock and price
            $sql2 = "SELECT inventory_id, quantity, price FROM inventory WHERE pharmacy_id = ? AND medicine_id = ?";
            $stmt2 = $conn->prepare($sql2);
            $stmt2->execute([$pharm_id, $med_id]);
            $inv = $stmt2->fetch();

            if (!$inv) {
                $message = "Selected medicine is not available in this pharmacy inventory.";
            } elseif ($inv['quantity'] < $quantity_requested) {
                $message = "Requested quantity exceeds available stock (" . $inv['quantity'] . " in stock).";
            } else {
                // Insert reservation request
                $sql = "INSERT INTO reservations (customer_id, pharmacy_id, status, created_at) VALUES (?, ?, 'pending', NOW())";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$_SESSION["user_id"], $pharm_id]);

                // Immediately capture the new reservation ID
                $last_res_id = $conn->lastInsertId();

                // Insert into reservation_items
                $sql3 = "INSERT INTO reservation_items (reservation_id, inventory_id, quantity, unit_price) VALUES (?, ?, ?, ?)";
                $stmt3 = $conn->prepare($sql3);
                $stmt3->execute([$last_res_id, $inv['inventory_id'], $quantity_requested, $inv['price']]);

                // Notify pharmacy owner
                $notif = $conn->prepare("SELECT user_id FROM pharmacies WHERE pharmacy_id = ?");
                $notif->execute([$pharm_id]);
                $pharm_user = $notif->fetch();
                if ($pharm_user) {
                    $n = $conn->prepare("INSERT INTO notifications (user_id, title, message) VALUES (?, ?, ?)");
                    $n->execute([$pharm_user['user_id'], 'New Reservation Request', 'A customer has requested ' . $quantity_requested . 'x ' . $med_name . '.']);
                }

                $message = "Reservation request submitted successfully! Pharmacy will verify and contact you.";
                $is_success = true;
            }
        } catch (PDOException $e) {
            $message = "Error creating reservation: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserve Medicine | MediFind</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/ui-3d.js" defer></script>
    <style>
        main {
            max-width: 600px;
            width: 100%;
            margin: 40px auto;
            padding: 0 20px;
        }
        .reserve-card {
            padding: 34px;
            border-top: 5px solid #0d9488;
        }
        .reserve-card h1 {
            color: #0f766e;
            margin-top: 0;
            margin-bottom: 16px;
            font-size: 26px;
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
                <a href="dashboard.php">Dashboard</a>
                <a href="../index.php">Home</a>
                <a href="../logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>

    <main>
        <div class="reserve-card card-3d">
            <h1>Reserve <?= htmlspecialchars($med_name) ?></h1>

            <?php if ($message): ?>
                <div class="msg-box <?= $is_success ? 'msg-success' : 'msg-error' ?>">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="reserve.php?med_id=<?= htmlspecialchars($med_id) ?>&pharm_id=<?= htmlspecialchars($pharm_id) ?>&med_name=<?= urlencode($med_name) ?>">
                <label>Your Full Name</label>
                <input type="text" name="customer_name" required value="<?= htmlspecialchars($_SESSION['name'] ?? '') ?>">

                <label>Your Phone Number</label>
                <input type="tel" name="phone" required placeholder="e.g. +1234567890">

                <label>Quantity Requested</label>
                <input type="number" name="quantity" min="1" value="1" required>

                <button type="submit">Submit Reservation Request</button>
            </form>

            <a href="search.php?medicine=<?= urlencode($med_name) ?>" class="back-link">← Back to Search Results</a>
        </div>
    </main>
</body>
</html>