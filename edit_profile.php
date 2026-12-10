<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$role = $_SESSION["role"];
$message = "";
$errors = [];

// Fetch current user data
$stmt = $conn->prepare("SELECT name, email, phone FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$name = $user['name'];
$email = $user['email'];
$phone = $user['phone'];

// Pharmacy-specific data
$pharmacy = null;
if ($role === "pharmacy") {
    $stmt = $conn->prepare("SELECT pharmacy_name, address, city, phone FROM pharmacies WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $pharmacy = $stmt->fetch();
    $pharmacy_name = $pharmacy['pharmacy_name'];
    $address = $pharmacy['address'];
    $city = $pharmacy['city'];
    $pharmacy_phone = $pharmacy['phone'];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $new_password = $_POST["new_password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if ($name === "") $errors[] = "Name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email address.";

    if ($role === "pharmacy") {
        $pharmacy_name = trim($_POST["pharmacy_name"] ?? "");
        $address = trim($_POST["address"] ?? "");
        $city = trim($_POST["city"] ?? "");
        $pharmacy_phone = trim($_POST["pharmacy_phone"] ?? "");

        if ($pharmacy_name === "" || $address === "" || $city === "") {
            $errors[] = "Please complete all pharmacy details.";
        }
    }

    if ($new_password !== "") {
        if (strlen($new_password) < 8) {
            $errors[] = "New password must be at least 8 characters.";
        }
        if ($new_password !== $confirm_password) {
            $errors[] = "Passwords do not match.";
        }
    }

    if (empty($errors)) {
        try {
            $conn->beginTransaction();

            // Update user
            if ($new_password !== "") {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, phone = ?, password = ? WHERE user_id = ?");
                $stmt->execute([$name, $email, $phone, $hashed, $user_id]);
            } else {
                $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, phone = ? WHERE user_id = ?");
                $stmt->execute([$name, $email, $phone, $user_id]);
            }

            // Update pharmacy details
            if ($role === "pharmacy") {
                $stmt = $conn->prepare("UPDATE pharmacies SET pharmacy_name = ?, address = ?, city = ?, phone = ? WHERE user_id = ?");
                $stmt->execute([$pharmacy_name, $address, $city, $pharmacy_phone, $user_id]);
            }

            $conn->commit();

            // Update session name
            $_SESSION["name"] = $name;

            $message = "Profile updated successfully!";
        } catch (PDOException $e) {
            if ($conn->inTransaction()) $conn->rollBack();
            if ($e->getCode() === "23000") {
                $errors[] = "This email is already in use by another account.";
            } else {
                error_log($e->getMessage());
                $errors[] = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | MediFind</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/ui-3d.js" defer></script>
    <style>
        main {
            max-width: 700px;
            width: 100%;
            margin: 40px auto;
            padding: 0 20px;
        }
        .form-card {
            padding: 36px;
            border-top: 5px solid #0d9488;
        }
        h1 { color: #0d9488; margin-top: 0; font-size: 28px; }
        textarea { min-height: 80px; resize: vertical; }
        .section-title {
            color: #0d9488;
            margin-top: 28px;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 2px solid #f1f5f9;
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
        <div class="form-card">
            <h1>Edit Profile</h1>

            <?php if ($message): ?>
                <div class="msg-box msg-success"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="error-message">
                    <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <h3 class="section-title">Account Details</h3>

                <label>Full Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>

                <label>Email Address</label>
                <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

                <label>Phone Number</label>
                <input type="tel" name="phone" value="<?= htmlspecialchars($phone) ?>">

                <?php if ($role === "pharmacy"): ?>
                    <h3 class="section-title">Pharmacy Details</h3>

                    <label>Pharmacy Name</label>
                    <input type="text" name="pharmacy_name" value="<?= htmlspecialchars($pharmacy_name) ?>" required>

                    <label>Address</label>
                    <textarea name="address" required><?= htmlspecialchars($address) ?></textarea>

                    <label>City</label>
                    <input type="text" name="city" value="<?= htmlspecialchars($city) ?>" required>

                    <label>Pharmacy Phone</label>
                    <input type="tel" name="pharmacy_phone" value="<?= htmlspecialchars($pharmacy_phone) ?>">
                <?php endif; ?>

                <h3 class="section-title">Change Password (optional)</h3>

                <label>New Password</label>
                <input type="password" name="new_password" placeholder="Leave blank to keep current">

                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" placeholder="Confirm new password">

                <button type="submit">Save Changes</button>
            </form>

            <div style="text-align: center; margin-top: 30px;">
                <a href="delete_account.php" class="delete-btn" onclick="return confirm('Are you sure you want to delete your account? This cannot be undone!');">Delete My Account</a>
            </div>

            <a href="javascript:history.back()" class="back-link">← Back</a>
        </div>
    </main>
</body>
</html>