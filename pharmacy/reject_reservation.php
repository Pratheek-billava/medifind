<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "pharmacy") {
    header("Location: ../login.php");
    exit;
}

$res_id = $_GET['id'] ?? 0;

if ($res_id > 0) {
    try {
        $conn->beginTransaction();

        // Get customer_id and medicine_name before cancelling
        $stmt = $conn->prepare("SELECT r.customer_id, m.medicine_name FROM reservations r JOIN reservation_items ri ON r.reservation_id = ri.reservation_id JOIN inventory i ON ri.inventory_id = i.inventory_id JOIN medicines m ON i.medicine_id = m.medicine_id WHERE r.reservation_id = ?");
        $stmt->execute([$res_id]);
        $item = $stmt->fetch();

        // Update reservation status to cancelled
        $upd = $conn->prepare("UPDATE reservations SET status = 'cancelled' WHERE reservation_id = ?");
        $upd->execute([$res_id]);

        // Notify customer if reservation existed
        if ($item) {
            $notif = $conn->prepare("INSERT INTO notifications (user_id, title, message) VALUES (?, ?, ?)");
            $notif->execute([$item['customer_id'], 'Reservation Cancelled', 'Your reservation for ' . $item['medicine_name'] . ' has been cancelled by the pharmacy.']);
        }

        $conn->commit();
    } catch (Exception $e) {
        $conn->rollBack();
    }
}

header("Location: reservations.php");
exit;
