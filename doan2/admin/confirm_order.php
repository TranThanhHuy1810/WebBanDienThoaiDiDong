<?php
session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php');

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

$order_id = $_GET['id'];

// Xác nhận đơn hàng
$stmt = $conn->prepare("UPDATE orders SET status = 'confirmed' WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();

header('Location: manage_orders.php');
exit();
?>
