<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

// Handle unsubscribe (delete all notifications)
if (isset($_GET['unsubscribe'])) {
    $del = $conn->prepare("DELETE FROM notifications WHERE user_id = ?");
    $del->execute([$user_id]);
    header("Location: notifications.php");
    exit;
}

// Mark all as read
if (isset($_GET['mark_read'])) {
    $upd = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
    $upd->execute([$user_id]);
    header("Location: notifications.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications | MediFind</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/ui-3d.js" defer></script>
    <style>
        main { max-width: 820px; width: 100%; margin: 36px auto; padding: 0 7%; }
        h1 { color: #0f766e; text-align: center; margin-bottom: 22px; font-size: 30px; }
        .notif-card { padding: 20px 22px; margin-bottom: 14px; border-left: 5px solid #0d9488; }
        .notif-card.unread { background: linear-gradient(180deg, #f0fdfa 0%, #ffffff 100%); border-left-color: #e11d48; }
        .notif-title { font-weight: 700; color: #1e293b; margin-bottom: 5px; font-size: 16px; }
        .notif-msg { color: #475569; font-size: 14px; margin-bottom: 8px; }
        .notif-time { color: #94a3b8; font-size: 12px; }
        .empty { text-align: center; padding: 48px 24px; color: #64748b; }
    </style>
</head>
<body>
    <header class="app-header">
        <div class="nav-flex">
            <a href="<?= $_SESSION['role'] === 'customer' ? 'customer/dashboard.php' : ($_SESSION['role'] === 'pharmacy' ? 'pharmacy/dashboard.php' : 'admin/dashboard.php') ?>" class="brand">
                <span class="brand-mark">+</span>
                <span>MediFind</span>
            </a>
            <div class="nav-links">
                <a href="<?= $_SESSION['role'] === 'customer' ? 'customer/dashboard.php' : ($_SESSION['role'] === 'pharmacy' ? 'pharmacy/dashboard.php' : 'admin/dashboard.php') ?>">Dashboard</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>
    <main>
        <h1>Notifications</h1>
        <div style="display: flex; gap: 12px; justify-content: center; margin-bottom: 24px; flex-wrap: wrap;">
            <a href="notifications.php?mark_read=1" class="mark-read">Mark All Read</a>
            <a href="notifications.php?unsubscribe=1" class="btn-danger-3d btn-3d" style="padding: 10px 18px; font-size: 14px;" onclick="return confirm('Stop receiving notifications and delete history?')">Unsubscribe</a>
        </div>
        <?php if (empty($notifications)): ?>
            <div class="content-card empty">No notifications yet.</div>
        <?php else: ?>
            <?php foreach ($notifications as $n): ?>
                <div class="notif-card <?= $n['is_read'] ? '' : 'unread' ?>">
                    <div class="notif-title"><?= htmlspecialchars($n['title']) ?></div>
                    <div class="notif-msg"><?= htmlspecialchars($n['message']) ?></div>
                    <div class="notif-time"><?= date('d M Y, h:i A', strtotime($n['created_at'])) ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        <a href="<?= $_SESSION['role'] === 'customer' ? 'customer/dashboard.php' : ($_SESSION['role'] === 'pharmacy' ? 'pharmacy/dashboard.php' : 'admin/dashboard.php') ?>" class="back-link">← Back to Dashboard</a>
    </main>
</body>
</html>