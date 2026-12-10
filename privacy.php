<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy | MediFind</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        main { max-width: 820px; width: 100%; margin: 36px auto; padding: 0 7%; }
        .content-card { padding: 36px; border-top: 5px solid #0d9488; line-height: 1.75; color: #334155; }
        h1 { color: #0f766e; margin-bottom: 6px; }
        h2 { color: #0f766e; margin-top: 24px; margin-bottom: 8px; font-size: 20px; }
    </style>
</head>
<body>
<header class="app-header">
    <div class="nav-flex">
        <a href="index.php" class="brand"><span class="brand-mark">+</span><span>MediFind</span></a>
        <div class="nav-links"><a href="index.php">Home</a></div>
    </div>
</header>
<main>
    <div class="content-card">
    <h1>Privacy Policy</h1>
    <p>Last updated: <?= date('d M Y') ?></p>

    <h2>1. Data We Collect</h2>
    <p>We collect only the data needed to operate MediFind: name, email, phone, role (customer/pharmacy), and pharmacy details (name, address, city, phone, location). We do not collect payment details, government IDs, or health records.</p>

    <h2>2. How We Use Your Data</h2>
    <p>Your data is used to create your account, process medicine reservations, and communicate with pharmacies. We do not sell or share your data with third parties for marketing.</p>

    <h2>3. Data Storage & Security</h2>
    <p>Passwords are stored using PHP password_hash(). Data is stored in a local MySQL database. We use prepared statements to prevent SQL injection.</p>

    <h2>4. Cookies</h2>
    <p>We use only essential cookies (PHP session cookie) to keep you logged in. No tracking or advertising cookies are used. See our <a href="cookie_policy.php">Cookie Policy</a>.</p>

    <h2>5. Your Rights</h2>
    <p>You can view, edit, or delete your account at any time from your profile page. Deleting your account permanently removes all your data including reservations and notifications.</p>

    <h2>6. Children</h2>
    <p>MediFind is intended for users aged 13 and above. Users under 18 should use the service with parental consent.</p>

    <h2>7. Contact</h2>
    <p>For privacy questions, contact: support@medifind.local</p>
    </div>
</main>
<footer>
    <p>&copy; <?= date('Y') ?> MediFind. All rights reserved.</p>
    <p><a href="privacy.php">Privacy Policy</a> | <a href="terms.php">Terms of Service</a> | <a href="cookie_policy.php">Cookie Policy</a></p>
</footer>
</body>
</html>