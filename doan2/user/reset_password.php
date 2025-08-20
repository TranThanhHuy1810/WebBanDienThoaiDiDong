<?php
session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php');

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Kiểm tra xem token có hợp lệ và chưa hết hạn không
    $sql = "SELECT * FROM tokens WHERE token = '$token' AND expired_at > NOW() LIMIT 1";
    $result = executeResult($sql);

    if (empty($result)) {
        $_SESSION['error_message'] = "Token không hợp lệ hoặc đã hết hạn!";
        header('Location: forgot_password.php');
        exit();
    }

    // Nếu token hợp lệ, cho phép người dùng đặt lại mật khẩu
    $user_id = $result[0]['user_id'];
    
    // Tiến hành thay đổi mật khẩu tại đây
    // ...
} else {
    $_SESSION['error_message'] = "Không tìm thấy token!";
    header('Location: forgot_password.php');
    exit();
}



// Nếu có token hợp lệ, tiếp tục xử lý đổi mật khẩu
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Kiểm tra mật khẩu và xác nhận mật khẩu có khớp không
    if ($new_password !== $confirm_password) {
        $_SESSION['error_message'] = "Mật khẩu và xác nhận mật khẩu không khớp.";
    } else {
        // Mã hóa mật khẩu
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Cập nhật mật khẩu người dùng trong cơ sở dữ liệu
        $user_id = $result[0]['user_id']; // Lấy user_id từ token
        $sql = "UPDATE user SET password = '$hashed_password' WHERE id = '$user_id'";

        if (execute($sql)) {
            // Xóa token sau khi đổi mật khẩu
            $sql = "DELETE FROM tokens WHERE token = '$token'";
            execute($sql);

            $_SESSION['message'] = "Mật khẩu đã được thay đổi thành công!";
            header('Location: login.php');
            exit();
        } else {
            $_SESSION['error_message'] = "Đã có lỗi xảy ra khi cập nhật mật khẩu.";
        }
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h2 class="mt-5 text-center">Đặt lại mật khẩu</h2>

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
                <label for="new_password">Mật khẩu mới</label>
                <input type="password" class="form-control" id="new_password" name="new_password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Xác nhận mật khẩu</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit" class="btn btn-primary">Đặt lại mật khẩu</button>
            <a href="login.php" class="btn btn-secondary">Hủy</a>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
