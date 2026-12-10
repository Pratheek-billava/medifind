<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms of Service | MediFind</title>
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
    <h1>Terms of Service</h1>
    <p>Last updated: <?= date('d M Y') ?></p>

    <h2>1. Acceptance</h2>
    <p>By using MediFind you agree to these terms. If you do not agree, please do not use the service.</p>

    <h2>2. Service Description</h2>
    <p>MediFind is a medicine finder and reservation platform connecting customers with nearby pharmacies. We do not sell medicines directly, provide medical advice, or guarantee stock availability.</p>

    <h2>3. User Accounts</h2>
    <p>You are responsible for keeping your account credentials secure. You must provide accurate information during registration. One account per person.</p>

    <h2>4. Pharmacy Responsibilities</h2>
    <p>Pharmacies are responsible for maintaining accurate inventory, pricing, and stock levels. MediFind is not liable for discrepancies between listed and actual stock.</p>

    <h2>5. Reservations</h2>
    <p>Reservations are requests, not confirmed orders, until approved by the pharmacy. Reservations may be cancelled by either party.</p>

    <h2>6. No Hidden Fees</h2>
    <p>MediFind is free to use. There are no subscription fees, hidden charges, or commissions on reservations.</p>

    <h2>7. Prohibited Conduct</h2>
    <p>You may not misuse the service, submit false information, scrape data, or attempt to access other users' accounts.</p>

    <h2>8. Limitation of Liability</h2>
    <p>MediFind is provided "as is" without warranties. We are not liable for any damages arising from use of the service.</p>

    <h2>9. Changes to Terms</h2>
    <p>We may update these terms. Continued use constitutes acceptance of updated terms.</p>

    <h2>10. Contact</h2>
    <p>support@medifind.local</p>
    </div>
</main>
<footer>
    <p>&copy; <?= date('Y') ?> MediFind. All rights reserved.</p>
    <p><a href="privacy.php">Privacy Policy</a> | <a href="terms.php">Terms of Service</a> | <a href="cookie_policy.php">Cookie Policy</a></p>
</footer>
</body>
</html>