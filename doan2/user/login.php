<?php
session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Xử lý form đăng nhập
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = md5($_POST['password']); // Mã hóa mật khẩu

    // Kiểm tra thông tin đăng nhập
    $sql = "SELECT * FROM user WHERE email = '$email' AND password = '$password'";
    $user = executeResult($sql, true);

    if ($user) {
        // Lưu thông tin người dùng vào session
        $_SESSION['user'] = $user;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['fullname'];

        // Lưu thông báo đăng nhập thành công
        $_SESSION['success_message'] = "Đăng nhập thành công. Chào mừng, " . $user['fullname'] . "!";

        // Kiểm tra phân quyền
        if ($user['role_id'] == '1') {
            header('Location: ../admin/admin.php'); // Chuyển hướng đến trang admin
        } else {
            header('Location: ../index.php'); // Chuyển hướng đến trang người dùng
        }
        exit();
    } else {
        // Thông báo lỗi nếu thông tin không chính xác
        $_SESSION['error_message'] = "Email hoặc mật khẩu không chính xác.";
        header('Location: ../user/login.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <style>
        .container {
            margin-top: 50px;
            max-width: 400px; /* Đặt chiều rộng tối đa cho form */
        }
        .form-title {
            font-weight: bold;
            text-transform: uppercase;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="mb-4 text-center form-title">Đăng nhập</h2>

        <!-- Hiển thị thông báo lỗi -->
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger">
                <?= $_SESSION['error_message']; ?>
                <?php unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email</label>
                <input 
                    type="email" 
                    class="form-control" 
                    id="email" 
                    name="email" 
                    placeholder="Nhập email" 
                    required
                >
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input 
                    type="password" 
                    class="form-control" 
                    id="password" 
                    name="password" 
                    placeholder="Nhập mật khẩu" 
                    required
                >
            </div>
            <button type="submit" class="btn btn-primary btn-block">Đăng nhập</button>
            <a href="../index.php" class="btn btn-secondary btn-block">Hủy</a> <!-- Nút hủy -->
        </form>

        <!-- Liên kết thêm -->
        <div class="mt-3 text-center">
            <a href="../user/forgot_password.php">Quên mật khẩu?</a>
        </div>
        <div class="mt-3 text-center">
            <span>Chưa có tài khoản? <a href="../user/register.php">Đăng ký tại đây</a></span>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
