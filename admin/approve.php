<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    exit("Unauthorized");
}

$p_id = $_GET['id'] ?? 0;

if ($p_id > 0) {
    $sql = "UPDATE pharmacies SET verification_status = 'approved' WHERE pharmacy_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$p_id]);
}

header("Location: verify_pharmacies.php");
exit;