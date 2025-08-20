<?php
session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php');

if (isset($_GET['id'])) {
    $contactId = $_GET['id'];
    
    // Xóa liên hệ từ cơ sở dữ liệu
    $sqlDelete = "DELETE FROM contacts WHERE id = ?";
    $stmt = $conn->prepare($sqlDelete);
    $stmt->bind_param('i', $contactId);
    $stmt->execute();
    
    // Đóng kết nối
    $stmt->close();
    
    // Chuyển hướng lại trang quản lý liên hệ
    header('Location: admin.php?page=contact');
    exit;
} else {
    echo "ID liên hệ không hợp lệ.";
    exit;
}
