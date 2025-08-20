<?php
session_start(); // Khởi động session
require_once('../database/config.php');
require_once('../database/dbhelper.php'); 
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$cart_id = $_GET['id'];

// Xóa sản phẩm khỏi giỏ hàng
$sql = "DELETE FROM cart WHERE id = '$cart_id' AND user_id = '$user_id'";
execute($sql);

header('Location: cart.php');
exit();
?>
