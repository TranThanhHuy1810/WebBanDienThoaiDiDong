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
$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];

// Kiểm tra xem sản phẩm đã có trong giỏ hàng của người dùng chưa
$sql = "SELECT * FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
$existingCart = executeSingleResult($sql);

if ($existingCart) {
    // Nếu sản phẩm đã có, cập nhật số lượng
    $newQuantity = $existingCart['quantity'] + $quantity;
    $updateCartSql = "UPDATE cart SET quantity = '$newQuantity' WHERE id = {$existingCart['id']}";
    execute($updateCartSql);
} else {
    // Nếu chưa có, thêm sản phẩm mới vào giỏ hàng
    $insertCartSql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', '$quantity')";
    execute($insertCartSql);
}

// Chuyển hướng về trang giỏ hàng
header('Location: cart.php');
exit();
?>