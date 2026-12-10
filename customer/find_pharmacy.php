<?php
session_start();
require_once "../config/database.php";

$search = $_GET['pharmacy'] ?? '';
$results = [];

if ($search !== '') {
    $sql = "SELECT p.*, u.name AS owner_name
            FROM pharmacies p
            JOIN users u ON p.user_id = u.user_id
            WHERE p.verification_status = 'approved'
              AND (LOWER(p.pharmacy_name) LIKE LOWER(?) OR LOWER(p.city) LIKE LOWER(?) OR LOWER(p.address) LIKE LOWER(?))";

    $stmt = $conn->prepare($sql);
    $stmt->execute(["%$search%", "%$search%", "%$search%"]);
    $results = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Pharmacy | MediFind</title>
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
        .pharmacy-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 22px;
            margin-top: 20px;
            perspective: 1100px;
        }
        .pharmacy-card {
            padding: 24px;
            border-top: 4px solid #0d9488;
        }
        .pharmacy-card h3 {
            color: #0f766e;
            margin: 0 0 10px 0;
            font-size: 20px;
        }
        .pharmacy-card p {
            color: #64748b;
            margin: 6px 0;
            font-size: 14px;
        }
        .pharmacy-card .map-link {
            margin-top: 14px;
            padding: 9px 16px;
            font-size: 13px;
        }
        .no-results {
            text-align: center;
            padding: 40px;
            color: #64748b;
            font-size: 16px;
        }
        .status-badge {
            background: #dcfce7;
            color: #166534;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <header class="app-header">
        <div class="nav-flex">
            <a href="dashboard.php" class="brand">
                <span class="brand-mark">+</span>
                <span>MediFind Pharmacy Finder</span>
            </a>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="../logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>

    <main>
        <div class="search-results card-3d">
            <h1>Results for: "<?= htmlspecialchars($search) ?>"</h1>

            <?php if (empty($results)): ?>
                <div class="no-results">
                    No pharmacies found matching your search.
                </div>
            <?php else: ?>
                <div class="pharmacy-grid">
                    <?php foreach ($results as $p): ?>
                        <div class="pharmacy-card tilt-3d">
                            <span class="status-badge">Approved</span>
                            <h3><?= htmlspecialchars($p['pharmacy_name']) ?></h3>
                            <p>&#128205; <?= htmlspecialchars($p['address']) ?>, <?= htmlspecialchars($p['city']) ?></p>
                            <p>&#128222; <?= htmlspecialchars($p['phone']) ?></p>
                            <?php if ($p['latitude'] && $p['longitude']): ?>
                                <a href="https://www.google.com/maps?q=<?= $p['latitude'] ?>,<?= $p['longitude'] ?>" target="_blank" class="map-link">
                                    &#128205; View on Google Maps
                                </a>
                            <?php else: ?>
                                <p style="color: #94a3b8; font-size: 12px; margin-top: 8px;">Location not available</p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div style="text-align: center; margin-top: 26px;">
                <a href="../customer/dashboard.php" class="back-link">&larr; Back to Dashboard</a>
            </div>
        </div>
    </main>
</body>
</html>