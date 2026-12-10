<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

$p_id = $_GET['id'] ?? 0;

if ($p_id > 0) {
    $stmt = $conn->prepare("UPDATE pharmacies SET verification_status = 'rejected' WHERE pharmacy_id = ?");
    $stmt->execute([$p_id]);
}

header("Location: verify_pharmacies.php");
exit;
?>