<?php
session_start(); // Khởi động session
require_once('../database/config.php');
require_once('../database/dbhelper.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Kiểm tra xem form đã được gửi chưa
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone_number = $_POST['phone_number'] ?? '';
    $address = $_POST['address'] ?? '';
    $password = md5($_POST['password']); // Mã hóa mật khẩu

    // Mặc định phân quyền là 'user'
    $role_id = '2';

    // Kiểm tra xem email đã tồn tại
    $sql_check_email = "SELECT * FROM user WHERE email = '$email'";
    $result_check_email = executeResult($sql_check_email, false);

    if ($result_check_email) {
        // Nếu email đã tồn tại
        $_SESSION['error_message'] = "Email đã tồn tại. Bạn đã đăng ký rồi.";
        header('Location: register.php');
        exit();
    }

    // Lấy ngày giờ hiện tại
    $created_at = date('Y-m-d H:i:s'); // Ngày tạo
    $updated_at = $created_at; // Ngày sửa (bằng ngày tạo)

    // Thực hiện truy vấn thêm người dùng
    $sql = "INSERT INTO user (fullname, email, phone_number, address, password, role_id, created_at, updated_at) 
            VALUES ('$fullname', '$email', '$phone_number', '$address', '$password', '$role_id', '$created_at', '$updated_at')";
    
    execute($sql);

    // Gửi email xác nhận (giữ nguyên phần này nếu cần)
    $subject = "Xác nhận đăng ký tài khoản";
    $message = "Chào $fullname,\n\nCảm ơn bạn đã đăng ký tài khoản.\nVui lòng xác nhận đăng ký của bạn bằng cách nhấp vào liên kết dưới đây:\n\n";
    $message .= "https://yourwebsite.com/confirm_registration.php?email=" . urlencode($email) . "\n\n";
    $message .= "Cảm ơn bạn,\nĐội ngũ hỗ trợ.";

    // Thêm tiêu đề cho email
    $headers = "From: no-reply@yourwebsite.com\r\n";
    $headers .= "Reply-To: no-reply@yourwebsite.com\r\n";

    // Gửi email
    mail($email, $subject, $message, $headers);

    // Lưu thông báo vào session
    $_SESSION['success_message'] = "Đăng ký thành công! Vui lòng kiểm tra email để xác nhận.";

    // Chuyển hướng về trang quản lý user sau khi thêm thành công
    header('Location: ../admin/login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký Người dùng</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <style>
        .container {
            margin-top: 50px;
            max-width: 600px; /* Đặt chiều rộng tối đa cho form */
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="mb-4 text-center">ĐĂNG KÝ NGƯỜI DÙNG</h2>

        <!-- Hiển thị thông báo lỗi nếu có -->
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger">
                <?php 
                    echo $_SESSION['error_message']; 
                    unset($_SESSION['error_message']); // Xóa thông báo sau khi đã hiển thị
                ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="fullname">Họ và tên</label>
                <input type="text" class="form-control" id="fullname" name="fullname" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone_number">Số điện thoại</label>
                <input type="text" class="form-control" id="phone_number" name="phone_number" required>
            </div>
            <div class="form-group">
                <label for="address">Địa chỉ</label>
                <input type="text" class="form-control" id="address" name="address" required>
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Đăng ký</button>
            <a href="login.php" class="btn btn-secondary">Hủy</a> <!-- Nút hủy -->
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
