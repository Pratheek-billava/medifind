<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

$message = "";
$medicines = $conn->query("SELECT * FROM medicines ORDER BY medicine_name ASC")->fetchAll();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $med_name = trim($_POST['medicine_name'] ?? '');
    $brand = trim($_POST['brand_name'] ?? '');
    $strength = trim($_POST['strength'] ?? '');
    $dosage_form = trim($_POST['dosage_form'] ?? '');
    $prescription_required = isset($_POST['prescription_required']) ? 1 : 0;

    if ($med_name !== '') {
        try {
            $check = $conn->prepare("SELECT medicine_id FROM medicines WHERE LOWER(medicine_name) = LOWER(?)");
            $check->execute([$med_name]);
            $existing = $check->fetch();

            if ($existing) {
                $message = "Medicine already exists!";
            } else {
                // Handle image upload
                $image_path = null;
                if (isset($_FILES['medicine_image']) && $_FILES['medicine_image']['error'] === UPLOAD_ERR_OK) {
                    $upload_dir = __DIR__ . "/../uploads/medicines/";
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    $file_tmp = $_FILES['medicine_image']['tmp_name'];
                    $file_name = $_FILES['medicine_image']['name'];
                    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                    $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

                    if (in_array($file_ext, $allowed_exts)) {
                        $new_filename = uniqid('med_', true) . '.' . $file_ext;
                        $destination = $upload_dir . $new_filename;
                        if (move_uploaded_file($file_tmp, $destination)) {
                            $image_path = "uploads/medicines/" . $new_filename;
                        } else {
                            $message = "Error: Failed to move uploaded file.";
                        }
                    } else {
                        $message = "Error: Invalid image type. Allowed: JPG, PNG, GIF, WebP.";
                    }
                }

                if ($message === "" || strpos($message, "SUCCESS") !== false) {
                    $sql = "INSERT INTO medicines (medicine_name, brand_name, strength, dosage_form, prescription_required, image_path) VALUES (?, ?, ?, ?, ?, ?)";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([$med_name, $brand, $strength, $dosage_form, $prescription_required, $image_path]);
                    $message = "New medicine added to global list!";
                    $medicines = $conn->query("SELECT * FROM medicines ORDER BY medicine_name ASC")->fetchAll();
                }
            }
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    } else {
        $message = "Medicine name is required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Medicines | MediFind Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/ui-3d.js" defer></script>
    <style>
        main {
            max-width: 1160px;
            width: 100%;
            margin: 36px auto;
            padding: 0 7%;
        }
        h1 {
            text-align: center;
            margin-bottom: 24px;
            font-size: 30px;
            color: #0f766e;
        }
        .form-card {
            padding: 32px;
            border-top: 5px solid #0d9488;
            margin-bottom: 28px;
        }
        .form-card h3 {
            margin-top: 0;
            color: #0f766e;
            padding-bottom: 14px;
            margin-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
        }
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 12px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
        }
        .checkbox-group {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 10px;
            padding-top: 24px;
        }
        .checkbox-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #0d9488;
        }
        .checkbox-group label {
            margin: 0;
            font-weight: 500;
        }
        .badge-yes {
            background: #dcfce7;
            color: #166534;
        }
        .badge-no {
            background: #fee2e2;
            color: #991b1b;
        }
        .med-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 8px rgba(15, 23, 42, 0.1);
        }
        .no-image {
            width: 50px;
            height: 50px;
            background: #f1f5f9;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            font-size: 10px;
            text-align: center;
        }
    </style>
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

    <main>
        <h1>Manage Medicines (Global List)</h1>

        <?php if ($message): ?>
            <div class="msg-box">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <div class="form-card">
            <h3>Add New Medicine to Global List</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label>Medicine Name *</label>
                        <input type="text" name="medicine_name" placeholder="e.g. Paracetamol" required>
                    </div>
                    <div class="form-group">
                        <label>Brand Name</label>
                        <input type="text" name="brand_name" placeholder="e.g. Panadol">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Strength</label>
                        <input type="text" name="strength" placeholder="e.g. 500mg">
                    </div>
                    <div class="form-group">
                        <label>Dosage Form</label>
                        <input type="text" name="dosage_form" placeholder="e.g. Tablet, Syrup, Injection">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Medicine Image</label>
                        <input type="file" name="medicine_image" accept="image/*">
                    </div>
                    <div class="form-group checkbox-group">
                        <input type="checkbox" name="prescription_required" id="prescription_required">
                        <label for="prescription_required">Prescription Required</label>
                    </div>
                </div>
                <button type="submit">Add Medicine</button>
            </form>
        </div>

        <div class="table-card table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>ID</th>
                        <th>Medicine Name</th>
                        <th>Brand Name</th>
                        <th>Strength</th>
                        <th>Dosage Form</th>
                        <th>Prescription Required</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($medicines)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 30px; color: #64748b;">No medicines found. Add your first medicine above.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($medicines as $m): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($m['image_path'])): ?>
                                        <img src="../<?= htmlspecialchars($m['image_path']) ?>" alt="<?= htmlspecialchars($m['medicine_name']) ?>" class="med-image">
                                    <?php else: ?>
                                        <div class="no-image">No Image</div>
                                    <?php endif; ?>
                                </td>
                                <td><?= $m['medicine_id'] ?></td>
                                <td><?= htmlspecialchars($m['medicine_name']) ?></td>
                                <td><?= htmlspecialchars($m['brand_name'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($m['strength'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($m['dosage_form'] ?? '-') ?></td>
                                <td>
                                    <span class="badge <?= $m['prescription_required'] ? 'badge-yes' : 'badge-no' ?>">
                                        <?= $m['prescription_required'] ? 'Yes' : 'No' ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <a href="dashboard.php" class="back-link">← Back to Admin Dashboard</a>
    </main>
</body>
</html>