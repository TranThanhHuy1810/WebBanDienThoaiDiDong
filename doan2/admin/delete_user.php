<?php
require_once('../database/config.php');
require_once('../database/dbhelper.php'); 
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Lấy id người dùng từ URL
$id = isset($_GET['id']) ? $_GET['id'] : '';

if ($id) {
    // Thực hiện xóa người dùng
    $sql = "DELETE FROM user WHERE id = '$id'";
    execute($sql);
    // Điều hướng về trang quản lý user sau khi xóa thành công
    header('Location: user.php');
    exit();
} else {
    // Nếu không có ID hoặc ID không tồn tại, hiển thị thông báo lỗi
    echo "<div class='alert alert-danger'>Người dùng không tồn tại.</div>";
}
?>
