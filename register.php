
<?php
session_start();

require_once __DIR__ . "/config/database.php";

$errors = [];
$success = "";

$name = "";
$email = "";
$phone = "";
$role = "customer";
$pharmacy_name = "";
$address = "";
$city = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Collect form data
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $role = $_POST["role"] ?? "customer";

    $pharmacy_name = trim($_POST["pharmacy_name"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $city = trim($_POST["city"] ?? "");

    // Validation
    if ($name === "") {
        $errors[] = "Name is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    if (!in_array($role, ["customer", "pharmacy"], true)) {
        $errors[] = "Invalid account type.";
    }

    if (strlen($password) < 8) {
        $errors[] = "Password must contain at least 8 characters.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    if ($role === "pharmacy") {

        if ($pharmacy_name === "" || $address === "" || $city === "") {
            $errors[] = "Please complete all pharmacy details.";
        }
    }

    // Insert into database
    if (empty($errors)) {

        try {

            $conn->beginTransaction();

            // Hash password
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Create user
            $sql = "INSERT INTO users
                    (name, email, phone, password, role)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                $name,
                $email,
                $phone,
                $hashed_password,
                $role
            ]);

            $user_id = $conn->lastInsertId();

            // Create pharmacy profile if applicable
            if ($role === "pharmacy") {

                $sql = "INSERT INTO pharmacies
                        (user_id, pharmacy_name, address, city, phone)
                        VALUES (?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    $user_id,
                    $pharmacy_name,
                    $address,
                    $city,
                    $phone
                ]);
            }

            $conn->commit();

            if ($role === "pharmacy") {
                $success = "Registration successful! Your pharmacy account is pending admin verification.";
            } else {
                $success = "Registration successful! You can now log in.";
            }

            // Clear form values
            $name = $email = $phone = "";
            $role = "customer";
            $pharmacy_name = $address = $city = "";

        } catch (PDOException $e) {

            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            if ($e->getCode() === "23000") {
                $errors[] = "This email address is already registered.";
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

    <title>MediFind | Register</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/ui-3d.js" defer></script>
</head>

<body>

<header>
    <nav>
        <a href="index.php" class="brand">
            <span class="brand-mark">+</span>
            <span>MediFind</span>
        </a>
        <div>
            <a href="index.php" class="btn-outline">Home</a>
            <a href="login.php">Login</a>
        </div>
    </nav>
</header>

<div class="register-container card-3d">

    <h1>Create Your MediFind Account</h1>
    <p>Join MediFind and connect with local pharmacies.</p>

    <?php if ($success): ?>
        <div class="success-message">
            <?= htmlspecialchars($success) ?>
            <br><br>
            <a href="login.php">Go to Login</a>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="error-message">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="register.php">

        <label>Full Name</label>
        <input type="text" name="name"
            value="<?= htmlspecialchars($name) ?>" required>

        <label>Email Address</label>
        <input type="email" name="email"
            value="<?= htmlspecialchars($email) ?>" required>

        <label>Phone Number</label>
        <input type="tel" name="phone"
            value="<?= htmlspecialchars($phone) ?>">

        <label>Account Type</label>
        <select name="role" id="role" required>
            <option value="customer"
                <?= $role === "customer" ? "selected" : "" ?>>
                Customer
            </option>

            <option value="pharmacy"
                <?= $role === "pharmacy" ? "selected" : "" ?>>
                Pharmacy Owner
            </option>
        </select>

        <div id="pharmacy-fields"
            <?= $role !== "pharmacy" ? "hidden" : "" ?>>

            <h3>Pharmacy Details</h3>

            <label>Pharmacy Name</label>
            <input type="text" name="pharmacy_name"
                value="<?= htmlspecialchars($pharmacy_name) ?>">

            <label>Address</label>
            <textarea name="address"><?= htmlspecialchars($address) ?></textarea>

            <label>City</label>
            <input type="text" name="city"
                value="<?= htmlspecialchars($city) ?>">

        </div>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>

        <div style="margin-top: 20px; font-size: 14px; color: #475569;">
            <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer; font-weight: normal; margin-top: 10px;">
                <input type="checkbox" name="terms_consent" required style="width: auto; margin-top: 4px;">
                <span>I agree to the <a href="terms.php" target="_blank">Terms of Service</a> and <a href="privacy.php" target="_blank">Privacy Policy</a>.</span>
            </label>
            <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer; font-weight: normal; margin-top: 10px;">
                <input type="checkbox" name="age_consent" required style="width: auto; margin-top: 4px;">
                <span>I am at least 13 years of age.</span>
            </label>
        </div>

        <button type="submit">Create Account</button>

    </form>

    <div class="auth-footer-links">
        <p>Already have an account?
            <a href="login.php">Login here</a>
        </p>
        <p><a href="index.php">Back to Home</a></p>
    </div>

</div>

<script>
const roleSelect = document.getElementById("role");
const pharmacyFields = document.getElementById("pharmacy-fields");

function togglePharmacyFields() {

    const isPharmacy = roleSelect.value === "pharmacy";

    pharmacyFields.hidden = !isPharmacy;

    pharmacyFields.querySelectorAll("input, textarea").forEach(field => {
        field.required = isPharmacy;
    });
}

roleSelect.addEventListener("change", togglePharmacyFields);
togglePharmacyFields();
</script>

</body>
</html>
