<?php
session_start();
require_once "../config/database.php";

$message = "";
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "pharmacy") {
    header("Location: ../login.php");
    exit;
}

$stmt = $conn->prepare("SELECT pharmacy_id FROM pharmacies WHERE user_id = ?");
$stmt->execute([$_SESSION["user_id"]]);
$pharmacy = $stmt->fetch();
$p_id = $pharmacy['pharmacy_id'];

$medicines = $conn->query("SELECT * FROM medicines ORDER BY medicine_name ASC")->fetchAll();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $is_new = $_POST['is_new'] ?? 0;
    $qty = (int)($_POST['quantity'] ?? 0);
    $price = (float)($_POST['price'] ?? 0.00);

    try {
        $med_id = 0;

        if ($is_new == 1) {
            // --- NEW MEDICINE FLOW ---
            $med_name = trim($_POST['medicine_name_input'] ?? '');
            $brand = trim($_POST['brand_input'] ?? '');

            if ($med_name !== '') {
                // Check if already exists by name
                $check = $conn->prepare("SELECT medicine_id FROM medicines WHERE LOWER(medicine_name) = LOWER(?)");
                $check->execute([$med_name]);
                $existing = $check->fetch();

                if ($existing) {
                    $med_id = $existing['medicine_id'];
                    $message = "Medicine already existed. Using existing ID.";
                } else {
                    $sql = "INSERT INTO medicines (medicine_name, brand_name) VALUES (?, ?)";
                    $stmt_med = $conn->prepare($sql);
                    $stmt_med->execute([$med_name, $brand]);
                    $med_id = $conn->lastInsertId();
                    $message = "New medicine added successfully!";
                }
            }
        } else {
            // --- EXISTING MEDICINE FLOW ---
            $med_id = (int)($_POST['existing_medicine_id'] ?? 0);
            if ($med_id > 0) {
                $message = "Existing medicine selected.";
            } else {
                $message = "Error: Please select a valid medicine from the list.";
            }
        }

        // --- INSERT OR UPDATE INVENTORY ---
        if ($med_id > 0 && $qty > 0) {
            $sql_inv = "INSERT INTO inventory (pharmacy_id, medicine_id, quantity, price)
                        VALUES (?, ?, ?, ?)
                        ON DUPLICATE KEY UPDATE
                        quantity = quantity + VALUES(quantity),
                        price = VALUES(price)";

            $stmt_inv = $conn->prepare($sql_inv);
            if ($stmt_inv->execute([$p_id, $med_id, $qty, $price])) {
                $message = "SUCCESS: Inventory updated successfully!";
            } else {
                $message = "DB Error updating inventory.";
            }
        } elseif ($med_id > 0 && $qty <= 0) {
            $message = "Error: Quantity must be at least 1.";
        }

    } catch (PDOException $e) {
        $message = "CRITICAL ERROR: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Medicine | MediFind</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/ui-3d.js" defer></script>
    <style>
        main {
            max-width: 620px;
            width: 100%;
            margin: 40px auto;
            padding: 0 20px;
        }
        .form-card {
            padding: 34px;
            border-top: 5px solid #0d9488;
        }
        h1 {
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
        <div class="form-card card-3d">
            <h1>Add / Update Inventory</h1>

            <?php if ($message): ?>
                <div class="msg-box">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <label>Medicine Type:</label>
                <div style="margin-bottom: 15px;">
                    <label style="font-weight: normal; display: inline-block; margin-right: 20px;">
                        <input type="radio" name="is_new" value="0" checked onclick="document.getElementById('existing-fields').style.display='block'; document.getElementById('new-fields').style.display='none'">
                        Select Existing
                    </label>
                    <label style="font-weight: normal; display: inline-block;">
                        <input type="radio" name="is_new" value="1" onclick="document.getElementById('existing-fields').style.display='none'; document.getElementById('new-fields').style.display='block'">
                        Add New Medicine
                    </label>
                </div>

                <div id="existing-fields">
                    <label>Select Medicine</label>
                    <select name="existing_medicine_id">
                        <option value="">-- Choose Medicine --</option>
                        <?php foreach ($medicines as $m): ?>
                            <option value="<?= $m['medicine_id'] ?>"><?= htmlspecialchars($m['medicine_name']) ?> (<?= htmlspecialchars($m['brand_name'] ?? 'Generic') ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="new-fields" style="display: none;">
                    <label>Medicine Name</label>
                    <input type="text" name="medicine_name_input" placeholder="e.g. Paracetamol">

                    <label>Brand Name</label>
                    <input type="text" name="brand_input" placeholder="e.g. Panadol">
                </div>

                <label>Quantity</label>
                <input type="number" name="quantity" min="1" value="10" required>

                <label>Price ($)</label>
                <input type="number" name="price" step="0.01" min="0.01" value="5.00" required>

                <button type="submit">Save to Inventory</button>
            </form>

            <a href="manage_inventory.php" class="back-link">← Back to Inventory</a>
        </div>
    </main>
</body>
</html>
