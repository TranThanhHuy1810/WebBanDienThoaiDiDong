<?php
// Cấu hình kết nối cơ sở dữ liệu
define('HOST', 'localhost');
define('DATABASE', 'webbanhang');
define('USERNAME', 'root');
define('PASSWORD', '');

// Tạo kết nối tới cơ sở dữ liệu MySQL
$conn = mysqli_connect('localhost', 'root','', 'webbanhang');

// Kiểm tra kết nối
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}
?>
