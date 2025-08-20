<?php
// session_start(); // Khởi động session
require_once('../database/config.php');
require_once('../database/dbhelper.php'); 
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Chuẩn bị câu lệnh SQL
$sql = "SELECT * FROM user"; 

// Gọi hàm
$result = executeResult($sql, false);  // Lấy tất cả người dùng


// Nhận từ khóa tìm kiếm từ query string
$search = $_GET['search'] ?? '';

// Nếu có từ khóa tìm kiếm, thêm điều kiện lọc vào câu lệnh SQL
$search_sql = '';
if ($search) {
    $search = htmlspecialchars($search); // Ngăn chặn XSS
    $search_sql = "WHERE fullname LIKE '%$search%' OR email LIKE '%$search%' OR phone_number LIKE '%$search%'";
}

// Câu lệnh SQL với tìm kiếm (nếu có)
$sql = "SELECT * FROM user $search_sql"; 

// Thực thi truy vấn
$result = executeResult($sql, false);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý người dùng</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        
        table {
            width: 100%;
            margin: 0 auto; /* Căn giữa bảng */
            table-layout: auto;
            
        }
        th, td {
             /* Ngắt dòng khi quá dài */
            min-width: 100px; /* Đảm bảo độ rộng tối thiểu cho các cột */
        }
        th {
            background-color: #343a40;
            color: #fff;
        }
        td {
            background-color: #ffffff;
        }
    </style>
</head>
<body>
    <div class>
        <h1 class="mt-4 mb-4 text-center">Quản lý người dùng</h1> <!-- Căn giữa tiêu đề -->

        <!-- Form tìm kiếm -->
        <form method="GET" action="admin.php" class="form-inline mb-3">
            <input type="hidden" name="page" value="user"> <!-- Giữ tham số page=user -->
            <input type="text" name="search" class="form-control" placeholder="Tìm kiếm người dùng" value="<?php echo $_GET['search'] ?? ''; ?>">
            <button type="submit" class="btn btn-secondary ml-2">Tìm kiếm</button>
        </form>


        <div class="d-flex justify-content-between mb-3">
            <a href="admin.php?page=add_user" class="btn btn-success">Thêm người dùng</a> <!-- Nút Thêm người dùng -->
            <a href="admin.php" class="btn btn-primary">Quay lại</a> <!-- Nút Quay lại -->
        </div>

        

        <?php
        // Kiểm tra và hiển thị kết quả
        if ($result && count($result) > 0) {
            echo '<table class="table table-bordered">';
            echo '<thead>';
            echo '<tr>';
            echo '<th>STT</th>';
            echo '<th>Tên</th>';
            echo '<th>Email</th>'; 
            echo '<th>SDT</th>';
            echo '<th>Địa chỉ</th>';
            echo '<th>Mật khẩu</th>';
            echo '<th>Phân quyền</th>'; 
            echo '<th>Ngày tạo</th>';
            echo '<th>Ngày sửa</th>';
            echo '<th>Thao tác</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';

            $index = 1; // Bắt đầu từ 1 cho chỉ số
            foreach ($result as $row) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($index++) . '</td>'; // Tăng chỉ số
                echo '<td>' . htmlspecialchars($row['fullname']) . '</td>';
                echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                echo '<td>' . htmlspecialchars($row['phone_number']) . '</td>';
                echo '<td>' . htmlspecialchars($row['address']) . '</td>';
                echo '<td>' . htmlspecialchars($row['password']) . '</td>';
                echo '<td>' . htmlspecialchars($row['role_id']) . '</td>';
                echo '<td>' . htmlspecialchars($row['created_at']) . '</td>';
                echo '<td>' . htmlspecialchars($row['updated_at']) . '</td>';
                echo '<td>';
                echo '<a href="edit_user.php?id=' . htmlspecialchars($row['id']) . '" class="btn btn-warning btn-sm">Sửa</a>';
                echo ' <a href="delete_user.php?id=' . htmlspecialchars($row['id']) . '" class="btn btn-danger" onclick="return confirm(\'Bạn có chắc chắn muốn xóa?\')">Xóa</a>';
                echo '</td>';
                echo '</tr>';
            }

            echo '</tbody>';
            echo '</table>';
        } else {
            echo '<div class="alert alert-warning">Không có người dùng nào.</div>';
        }
        ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
