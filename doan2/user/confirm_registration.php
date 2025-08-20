<?php
require_once('../database/config.php');
require_once('../database/dbhelper.php');

// Lấy email từ tham số trong URL
$email = $_GET['email'] ?? '';

// Kiểm tra xem email có hợp lệ không
if ($email) {
    // Cập nhật trạng thái tài khoản là đã xác nhận (có thể thêm cột vào bảng user để theo dõi)
    $sql = "UPDATE user SET is_confirmed = 1 WHERE email = '$email'";
    execute($sql);

    echo "Cảm ơn bạn! Tài khoản của bạn đã được xác nhận.";
} else {
    echo "Email không hợp lệ.";
}
?>
