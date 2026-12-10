
<?php
session_start();

require_once __DIR__ . "/config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {

        $error = "Please enter a valid email and password.";

    } else {

        try {

            // Find user
            $sql = "SELECT * FROM users WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$email]);

            $user = $stmt->fetch();

            // Verify password
            if ($user && password_verify($password, $user["password"])) {

                // Check pharmacy verification
                if ($user["role"] === "pharmacy") {

                    $sql = "SELECT verification_status
                            FROM pharmacies
                            WHERE user_id = ?";

                    $stmt = $conn->prepare($sql);
                    $stmt->execute([$user["user_id"]]);

                    $pharmacy = $stmt->fetch();

                    if (!$pharmacy ||
                        $pharmacy["verification_status"] !== "approved") {

                        if ($pharmacy && $pharmacy["verification_status"] === "pending") {
                            $error = "Your pharmacy account is awaiting admin verification.";
                        } else {
                            $error = "Your pharmacy account is not approved.";
                        }

                    }
                }

                if ($error === "") {

                    // Start authenticated session
                    session_regenerate_id(true);

                    $_SESSION["user_id"] = $user["user_id"];
                    $_SESSION["name"] = $user["name"];
                    $_SESSION["email"] = $user["email"];
                    $_SESSION["role"] = $user["role"];

                    // Role-based redirection
                    if ($user["role"] === "customer") {

                        header("Location: customer/dashboard.php");
                        exit;

                    } elseif ($user["role"] === "pharmacy") {

                        header("Location: pharmacy/dashboard.php");
                        exit;

                    } elseif ($user["role"] === "admin") {

                        header("Location: admin/dashboard.php");
                        exit;

                    } else {

                        session_unset();
                        session_destroy();
                        $error = "Invalid account role.";

                    }
                }

            } else {

                $error = "Incorrect email or password.";

            }

        } catch (PDOException $e) {

            error_log($e->getMessage());
            $error = "Something went wrong. Please try again.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MediFind | Login</title>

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
            <a href="register.php">Register</a>
        </div>
    </nav>
</header>

<div class="register-container card-3d">

    <h1>Welcome Back!</h1>

    <p>Login to your MediFind account.</p>

    <?php if ($error): ?>
        <div class="error-message">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php">

        <label>Email Address</label>

        <input
            type="email"
            name="email"
            placeholder="Enter your email"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            placeholder="Enter your password"
            required
        >

        <button type="submit">Login</button>

    </form>

    <div class="auth-footer-links">
        <p>
            Don't have an account?
            <a href="register.php">Register here</a>
        </p>

        <p>
            <a href="index.php">Back to Home</a>
        </p>
    </div>

</div>

</body>
</html>
