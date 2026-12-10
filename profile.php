<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$role = $_SESSION["role"];

// Fetch user details
$stmt = $conn->prepare("SELECT name, email, phone, role FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch pharmacy details if pharmacy role
$pharmacy = null;
if ($role === "pharmacy") {
    $stmt = $conn->prepare("SELECT pharmacy_name, address, city, phone, verification_status FROM pharmacies WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $pharmacy = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | MediFind</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/ui-3d.js" defer></script>
    <style>
        main {
            max-width: 700px;
            width: 100%;
            margin: 40px auto;
            padding: 0 20px;
        }
        .profile-card {
            padding: 36px;
            border-top: 5px solid #0d9488;
        }
        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .profile-header h1 {
            color: #0d9488;
            margin: 0;
            font-size: 26px;
        }
        .profile-header .role-badge {
            margin-top: 10px;
            text-transform: uppercase;
        }
        .role-customer { background: #ccfbf1; color: #0d9488; }
        .role-pharmacy { background: #fef3c7; color: #92400e; }
        .role-admin { background: #fee2e2; color: #991b1b; }
        .profile-section {
            margin-top: 25px;
        }
        .profile-section h3 {
            color: #0d9488;
            padding-bottom: 10px;
            border-bottom: 2px solid #f1f5f9;
            margin-bottom: 15px;
        }
        .profile-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .profile-row:last-child {
            border-bottom: none;
        }
        .profile-row .label {
            font-weight: 600;
            color: #64748b;
        }
        .profile-row .value {
            color: #1e293b;
            font-weight: 500;
            text-align: right;
        }
        .status-approved { color: #166534; font-weight: 600; }
        .status-pending { color: #92400e; font-weight: 600; }
        .status-rejected { color: #991b1b; font-weight: 600; }
        .profile-actions {
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
            margin-top: 26px;
        }
    </style>
</head>
<body>
    <header class="app-header">
        <div class="nav-flex">
            <a href="<?= $role === 'customer' ? 'customer/dashboard.php' : ($role === 'pharmacy' ? 'pharmacy/dashboard.php' : 'admin/dashboard.php') ?>" class="brand">
                <span class="brand-mark">+</span>
                <span>MediFind</span>
            </a>
            <div class="nav-links">
                <a href="<?= $role === 'customer' ? 'customer/dashboard.php' : ($role === 'pharmacy' ? 'pharmacy/dashboard.php' : 'admin/dashboard.php') ?>">Dashboard</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>

    <main>
        <div class="profile-card">
            <div class="profile-header">
                <div class="avatar">
                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                </div>
                <h1><?= htmlspecialchars($user['name']) ?></h1>
                <span class="role-badge role-<?= $role ?>">
                    <?= htmlspecialchars(ucfirst($role)) ?>
                </span>
            </div>

            <div class="profile-section">
                <h3>Account Details</h3>
                <div class="profile-row">
                    <span class="label">Name</span>
                    <span class="value"><?= htmlspecialchars($user['name']) ?></span>
                </div>
                <div class="profile-row">
                    <span class="label">Email</span>
                    <span class="value"><?= htmlspecialchars($user['email']) ?></span>
                </div>
                <div class="profile-row">
                    <span class="label">Phone</span>
                    <span class="value"><?= htmlspecialchars($user['phone']) ?></span>
                </div>
                <div class="profile-row">
                    <span class="label">Role</span>
                    <span class="value"><?= htmlspecialchars(ucfirst($user['role'])) ?></span>
                </div>
            </div>

            <?php if ($pharmacy): ?>
                <div class="profile-section">
                    <h3>Pharmacy Details</h3>
                    <div class="profile-row">
                        <span class="label">Pharmacy Name</span>
                        <span class="value"><?= htmlspecialchars($pharmacy['pharmacy_name']) ?></span>
                    </div>
                    <div class="profile-row">
                        <span class="label">Address</span>
                        <span class="value"><?= htmlspecialchars($pharmacy['address']) ?></span>
                    </div>
                    <div class="profile-row">
                        <span class="label">City</span>
                        <span class="value"><?= htmlspecialchars($pharmacy['city']) ?></span>
                    </div>
                    <div class="profile-row">
                        <span class="label">Phone</span>
                        <span class="value"><?= htmlspecialchars($pharmacy['phone']) ?></span>
                    </div>
                    <div class="profile-row">
                        <span class="label">Verification Status</span>
                        <span class="value status-<?= $pharmacy['verification_status'] ?>">
                            <?= htmlspecialchars(ucfirst($pharmacy['verification_status'])) ?>
                        </span>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="profile-actions">
            <a href="edit_profile.php" class="btn-3d">Edit Profile</a>
            <a href="delete_account.php" class="delete-btn">Delete Account</a>
        </div>
    </main>
</body>
</html>