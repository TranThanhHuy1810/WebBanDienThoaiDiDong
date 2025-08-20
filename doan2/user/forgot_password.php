<?php
session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/PHPMailer/src/Exception.php';
require '../vendor/PHPMailer/src/PHPMailer.php';
require '../vendor/PHPMailer/src/SMTP.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';

    // Kiểm tra xem email có hợp lệ không
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_message'] = "Địa chỉ email không hợp lệ.";
        header('Location: forgot_password.php');
        exit();
    }

    // Kiểm tra xem email có tồn tại trong cơ sở dữ liệu không
    $sql = "SELECT * FROM user WHERE email = '$email'";
    $user = executeResult($sql, [$email], true); // Giả sử executeResult thực hiện chuẩn bị truy vấn

    // Kiểm tra xem người dùng có tồn tại hay không
    if (!$user) {
        $_SESSION['error_message'] = "Email không tồn tại.";
        header('Location: forgot_password.php');
        exit();
    }

    // Lưu id người dùng
    $user_id = $user['id']; // Lấy id người dùng, đảm bảo an toàn

    // Tạo token ngẫu nhiên
    $reset_token = bin2hex(random_bytes(32)); // Tạo token 32 ký tự ngẫu nhiên

    // Lấy thời gian hiện tại và thời gian hết hạn (1 giờ sau)
    $created_at = date('Y-m-d H:i:s');
    $expiration_time = date('Y-m-d H:i:s'); // Hết hạn trong 1 giờ

    // Câu lệnh SQL để chèn token vào bảng tokens
    $sql = "INSERT INTO tokens (user_id, token, created_at, expired_at) VALUES ('$user_id', '$reset_token', '$created_at', '$expiration_time')";

    // Thực hiện truy vấn
    $result = execute($sql);

    // Kiểm tra kết quả
    if ($result === false) {
        $_SESSION['error_message'] = "Không thể lưu token vào cơ sở dữ liệu: " . htmlspecialchars($conn->error);
        header('Location: forgot_password.php');
        exit();
    }

    // Gửi email cho người dùng với liên kết đặt lại mật khẩu
    $reset_link = "http://{$_SERVER['HTTP_HOST']}/doan2/user/reset_password.php?token=$reset_token"; // Sử dụng tên miền hiện tại

    // Sử dụng PHPMailer để gửi email
    $mail = new PHPMailer(true);

    try {
        // Cấu hình PHPMailer
        $mail->isSMTP();                                            // Send using SMTP
        $mail->Host = 'smtp.gmail.com';                               // Địa chỉ máy chủ SMTP của Gmail
        $mail->SMTPAuth = true;                                       // Kích hoạt xác thực SMTP
        $mail->Username = 'lekhanghy122003@gmail.com';                // Tên tài khoản Gmail của bạn
        $mail->Password = 'mvxyquzxvnqjrfve';                   // Mật khẩu ứng dụng của Gmail (sử dụng nếu bạn bật xác thực 2 yếu tố)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;           // Kết nối qua STARTTLS (mã hóa)
        $mail->Port = 587;                                            // Cổng SMTP sử dụng STARTTLS

        // Bật chế độ debug để kiểm tra chi tiết
        $mail->SMTPDebug = 2;  // Mở debug để kiểm tra chi tiết
        $mail->Debugoutput = 'html';  // Đưa thông báo lỗi ra dưới định dạng HTML

        // Người gửi và người nhận
        $mail->setFrom('lekhanghy122003@gmail.com', 'Test mail');      // Địa chỉ email người gửi
        $mail->addAddress($email);                                     // Gửi đến email của người dùng
        
        // Nội dung email
        $mail->isHTML(true);                                          // Đặt email ở định dạng HTML
        $mail->Subject = 'Reset your password';                        // Tiêu đề email
        $mail->Body    = "Click <a href='$reset_link'>here</a> to reset your password."; // Nội dung email với liên kết reset
        $mail->AltBody = 'Click the link to reset your password.';      // Nội dung email nếu không hỗ trợ HTML

        // Gửi email
        if ($mail->send()) {
            $_SESSION['message'] = "Một liên kết đặt lại mật khẩu đã được gửi tới email của bạn.";
        } else {
            $_SESSION['error_message'] = "Không thể gửi email: " . $mail->ErrorInfo;
        }
        
        // Chuyển hướng về trang forgot_password.php
        header('Location: forgot_password.php');
        exit();
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Lỗi khi gửi email: {$mail->ErrorInfo}";
        header('Location: forgot_password.php');
        exit();
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <style>
        .container {
            margin-top: 50px;
            max-width: 400px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="mb-4 text-center">QUÊN MẬT KHẨU</h2>

        <!-- Hiển thị thông báo lỗi nếu có -->
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger">
                <?php 
                    echo $_SESSION['error_message']; 
                    unset($_SESSION['error_message']);
                ?>
            </div>
        <?php endif; ?>

        <!-- Hiển thị thông báo thành công nếu có -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success">
                <?php 
                    echo $_SESSION['message']; 
                    unset($_SESSION['message']);
                ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <button type="submit" class="btn btn-primary">Gửi yêu cầu</button>
            <a href="../user/login.php" class="btn btn-secondary">Hủy</a>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
