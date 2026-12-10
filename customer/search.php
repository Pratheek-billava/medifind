<?php
session_start();
require_once "../config/database.php";

$search = $_GET['medicine'] ?? '';
$results = [];

if ($search !== '') {
    // Search for the medicine across all pharmacies
    // Fixed: use LOWER() for case-insensitive search
    $sql = "SELECT i.*, m.medicine_name, p.pharmacy_name, p.address, p.city, p.latitude, p.longitude
            FROM inventory i
            JOIN medicines m ON i.medicine_id = m.medicine_id
            JOIN pharmacies p ON i.pharmacy_id = p.pharmacy_id
            WHERE LOWER(m.medicine_name) LIKE LOWER(?) AND i.quantity > 0";

    $stmt = $conn->prepare($sql);
    $stmt->execute(["%$search%"]);
    $results = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results | MediFind</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/ui-3d.js" defer></script>
    <style>
        main {
            max-width: 1060px;
            width: 100%;
            margin: 36px auto;
            padding: 0 7%;
        }
        .search-results {
            padding: 32px;
            border-top: 5px solid #0d9488;
        }
        .search-results h1 {
            color: #0f766e;
            text-align: center;
            margin-bottom: 24px;
            font-size: 28px;
        }
        .reserve-btn {
            padding: 8px 16px;
            font-size: 13px;
            margin-top: 6px;
        }
        .no-results {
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
            <a href="../index.php" class="brand">
                <span class="brand-mark">+</span>
                <span>MediFind Results</span>
            </a>
            <div class="nav-links">
                <a href="../index.php">Home</a>
                <?php if (isset($_SESSION["user_id"])): ?>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="../logout.php" class="logout-btn">Logout</a>
                <?php else: ?>
                    <a href="../login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main>
        <div class="search-results card-3d">
            <h1>Results for: "<?= htmlspecialchars($search) ?>"</h1>

            <?php if (empty($results)): ?>
                <div class="no-results">
                    No pharmacies found with this medicine in stock.
                </div>
            <?php else: ?>
                <div class="table-wrap">
                <table class="medicine-table">
                    <tr>
                        <th>Medicine</th>
                        <th>Pharmacy</th>
                        <th>Price</th>
                        <th>Location</th>
                        <th>Action</th>
                    </tr>
                    <?php foreach ($results as $row): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($row['medicine_name']) ?></strong></td>
                        <td><?= htmlspecialchars($row['pharmacy_name']) ?></td>
                        <td><?= htmlspecialchars($row['price']) ?></td>
                        <td><?= htmlspecialchars($row['address']) ?>, <?= htmlspecialchars($row['city']) ?></td>
                        <td>
                            <?php if ($row['latitude'] && $row['longitude']): ?>
                                <a href="https://www.google.com/maps?q=<?= $row['latitude'] ?>,<?= $row['longitude'] ?>" target="_blank" style="color:#0d9488;text-decoration:none;font-size:13px;font-weight:600;display:inline-block;">&#128205; View on Map</a><br>
                            <?php endif; ?>
                            <a href="reserve.php?med_id=<?= $row['medicine_id'] ?>&pharm_id=<?= $row['pharmacy_id'] ?>&med_name=<?= urlencode($row['medicine_name']) ?>"
                            class="reserve-btn">Reserve</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
                </div>
            <?php endif; ?>

            <a href="../index.php" class="back-link">&larr; Back to Search</a>
        </div>
    </main>
</body>
</html>