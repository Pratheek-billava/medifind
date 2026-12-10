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

        // 1. Get reservation item details + customer_id + pharmacy_name
        $stmt = $conn->prepare("SELECT ri.inventory_id, ri.quantity, i.quantity as stock, r.customer_id, m.medicine_name FROM reservation_items ri JOIN inventory i ON ri.inventory_id = i.inventory_id JOIN reservations r ON ri.reservation_id = r.reservation_id JOIN medicines m ON i.medicine_id = m.medicine_id WHERE ri.reservation_id = ?");
        $stmt->execute([$res_id]);
        $item = $stmt->fetch();

        if ($item) {
            // 2. Update reservation status to confirmed
            $upd = $conn->prepare("UPDATE reservations SET status = 'confirmed' WHERE reservation_id = ?");
            $upd->execute([$res_id]);

            // 3. Subtract requested quantity from inventory stock
            $new_stock = max(0, $item['stock'] - $item['quantity']);
            $inv_upd = $conn->prepare("UPDATE inventory SET quantity = ? WHERE inventory_id = ?");
            $inv_upd->execute([$new_stock, $item['inventory_id']]);

            // 4. Notify customer
            $notif = $conn->prepare("INSERT INTO notifications (user_id, title, message) VALUES (?, ?, ?)");
            $notif->execute([$item['customer_id'], 'Reservation Confirmed', 'Your reservation for ' . $item['medicine_name'] . ' has been confirmed by the pharmacy.']);
        }

        $conn->commit();
    } catch (Exception $e) {
        $conn->rollBack();
    }
}

header("Location: reservations.php");
exit;
