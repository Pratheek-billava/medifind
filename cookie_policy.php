<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookie Policy | MediFind</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        main { max-width: 820px; width: 100%; margin: 36px auto; padding: 0 7%; }
        .content-card { padding: 36px; border-top: 5px solid #0d9488; line-height: 1.75; color: #334155; }
        h1 { color: #0f766e; margin-bottom: 6px; }
        h2 { color: #0f766e; margin-top: 24px; margin-bottom: 8px; font-size: 20px; }
        ul { margin-left: 20px; margin-top: 8px; }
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
    <h1>Cookie Policy</h1>
    <p>Last updated: <?= date('d M Y') ?></p>

    <h2>1. What are Cookies?</h2>
    <p>Cookies are small text files stored on your device when you visit a website. They help the website remember your actions and preferences.</p>

    <h2>2. Cookies We Use</h2>
    <p>MediFind uses only <strong>Essential (First-Party) Cookies</strong>:</p>
    <ul>
        <li><strong>PHPSESSID</strong>: This cookie is essential for keeping you logged in as you navigate between pages. It expires when you close your browser.</li>
    </ul>

    <h2>3. Third-Party Cookies</h2>
    <p>MediFind does <strong>not</strong> use third-party tracking, advertising, or analytics cookies (no Google Analytics, Facebook Pixels, etc.).</p>

    <h2>4. Managing Cookies</h2>
    <p>You can clear or disable cookies in your browser settings, but doing so will prevent you from logging in and using MediFind features.</p>

    <h2>5. Acceptance</h2>
    <p>By using MediFind, you consent to the use of these essential cookies.</p>
    </div>
</main>
<footer>
    <p>&copy; <?= date('Y') ?> MediFind. All rights reserved.</p>
    <p><a href="privacy.php">Privacy Policy</a> | <a href="terms.php">Terms of Service</a> | <a href="cookie_policy.php">Cookie Policy</a></p>
</footer>
</body>
</html>