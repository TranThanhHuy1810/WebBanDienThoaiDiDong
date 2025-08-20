<?php
session_start(); // Khởi động session
require_once('../database/config.php');
require_once('../database/dbhelper.php'); 
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán Thành Công</title>
</head>
<body>
    <div class="container">
        <h1>Thanh toán thành công</h1>
        <p>Cảm ơn bạn đã mua hàng. Đơn hàng của bạn đã được xử lý.</p>
        <a href="../index.php">Quay lại trang chủ</a>
    </div>
</body>
</html>