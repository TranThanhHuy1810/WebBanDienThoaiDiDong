<?php
require_once('../database/config.php');
require_once('../database/dbhelper.php'); 
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Lấy id người dùng từ URL
$id = isset($_GET['id']) ? $_GET['id'] : '';
if ($id) {
    // Truy vấn dữ liệu người dùng theo id
    $sql = "SELECT * FROM user WHERE id = '$id'";
    $user = executeResult($sql, true); // Lấy 1 kết quả (isSingle = true)
}

// Nếu form được submit (dùng phương thức POST để cập nhật)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];
    $role_id = $_POST['role_id']; // Nhận giá trị phân quyền từ input

    // Cập nhật dữ liệu trong cơ sở dữ liệu
    $sql_update = "UPDATE user 
                   SET fullname='$fullname', 
                       email='$email', 
                       phone_number='$phone_number', 
                       address='$address',
                       role_id='$role_id',  -- Cập nhật phân quyền
                       updated_at=NOW()  
                   WHERE id='$id'";
    execute($sql_update);
    
    // Điều hướng về trang quản lý user sau khi cập nhật thành công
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
    <title>Sửa người dùng</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h1 class="mt-4 mb-4">Sửa thông tin người dùng</h1>
        <?php if ($user): ?>
            <form method="POST">
                <div class="form-group">
                    <label for="fullname">Họ và tên</label>
                    <input type="text" class="form-control" id="fullname" name="fullname" value="<?= htmlspecialchars($user['fullname']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="phone_number">Số điện thoại</label>
                    <input type="text" class="form-control" id="phone_number" name="phone_number" value="<?= htmlspecialchars($user['phone_number']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="address">Địa chỉ</label>
                    <input type="text" class="form-control" id="address" name="address" value="<?= htmlspecialchars($user['address']) ?>" required>
                </div>

                <!-- Thêm label và input cho phân quyền -->
                <div class="form-group">
                    <label for="role_id">Phân quyền</label>
                    <select class="form-control" id="role_id" name="role_id" required>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?= htmlspecialchars($role['id']) ?>" <?= $user['role_id'] == $role['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($role['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Cập nhật</button>
                <a href="admin.php?page=user" class="btn btn-secondary">Hủy</a>
            </form>
        <?php else: ?>
            <div class="alert alert-warning">Người dùng không tồn tại.</div>
        <?php endif; ?>
    </div>
</body>
</html>
