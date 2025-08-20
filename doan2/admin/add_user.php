<?php
require_once('../database/config.php');
require_once('../database/dbhelper.php'); 
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Nếu form được submit (dùng phương thức POST để thêm người dùng)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];
    $password = md5($_POST['password']); // Mã hóa mật khẩu bằng MD5
    $role_id = $_POST['role_id']; // Nhận giá trị phân quyền từ input

    // Chèn dữ liệu mới vào cơ sở dữ liệu
    $sql_insert = "INSERT INTO user (fullname, email, phone_number, address, password, role_id, created_at, updated_at) 
                   VALUES ('$fullname', '$email', '$phone_number', '$address', '$password', '$role_id', NOW(), NOW())";
    execute($sql_insert);
    
    // Điều hướng về trang quản lý user sau khi thêm thành công
    header('Location: user.php');

    exit();
}

// Truy vấn danh sách role
$sql_roles = "SELECT * FROM Role";
$roles = executeResult($sql_roles); // Lấy danh sách phân quyền
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h1 class="mt-4 mb-4 text-center">Nhập thông tin đăng ký</h1>
        <form method="POST">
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

            <!-- Dropdown cho phân quyền -->
            <div class="form-group">
                <label for="role_id">Phân quyền</label>
                <select class="form-control" id="role_id" name="role_id" required>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?= htmlspecialchars($role['id']) ?>">
                            <?= htmlspecialchars($role['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Thêm người dùng</button>
            <a href="admin.php?page=user" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</body>
</html>
