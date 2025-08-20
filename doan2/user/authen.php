<?php
session_start();
require_once('config.php'); // Kết nối đến cơ sở dữ liệu

// Hàm đăng nhập
function login($username, $password) {
    global $conn;

    // Mã hóa mật khẩu (nếu bạn sử dụng mật khẩu mã hóa)
    // $password = md5($password); // Không nên sử dụng md5, hãy sử dụng password_hash() cho mật khẩu.

    // Kiểm tra người dùng trong cơ sở dữ liệu
    $sql = "SELECT * FROM users WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Lưu thông tin người dùng vào session
        $user = $result->fetch_assoc();
        $_SESSION['user'] = $user;

        return true; // Đăng nhập thành công
    } else {
        return false; // Đăng nhập thất bại
    }
}

// Hàm đăng xuất
function logout() {
    session_start();
    session_unset(); // Xóa tất cả biến phiên
    session_destroy(); // Hủy phiên
}

// Kiểm tra nếu người dùng đã đăng nhập
function isLoggedIn() {
    return isset($_SESSION['user']);
}
?>
