<?php
require_once('../database/config.php');
require_once('../database/dbhelper.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Xử lý thêm hoặc sửa danh mục
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? '';
    $name = $_POST['name'] ?? '';

    if (!empty($name)) {
        if (empty($id)) {
            // Thêm danh mục mới
            $sql = "INSERT INTO category (name) VALUES ('$name')";
        } else {
            // Sửa danh mục
            $sql = "UPDATE category SET name = '$name' WHERE id = $id";
        }
        execute($sql);
        if (headers_sent($file, $line)) {
            die("Headers already sent in $file on line $line");
        }
        header('Location: ../admin/admin.php?page=category');
        exit();
    }
}

// Xóa danh mục
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM category WHERE id = $delete_id";
    execute($sql);
    header('Location: ../admin/admin.php?page=category');
    exit();
}

// Tìm kiếm danh mục
$search = $_GET['search'] ?? '';
$search_sql = $search ? "WHERE name LIKE '%$search%'" : '';
$categories = executeResult("SELECT * FROM category $search_sql");



// Tìm kiếm danh mục
$search = $_GET['search'] ?? '';  // Lấy giá trị tìm kiếm từ form
$search_sql = $search ? "WHERE name LIKE '%$search%'" : '';  // Điều chỉnh SQL nếu có tìm kiếm
$categories = executeResult("SELECT * FROM category $search_sql");
?>


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý danh mục</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h2 class="mt-4">Quản lý danh mục</h2><br>
        <form method="GET" action="category.php" class="form-inline mb-3">
            <input type="text" name="search" class="form-control" placeholder="Tìm kiếm danh mục" value="<?php echo $search; ?>">
            <button type="submit" class="btn btn-secondary ml-2">Tìm kiếm</button>
        </form>
        <!-- Form thêm/sửa danh mục -->
        <?php
        $id = '';
        $name = '';
        if (isset($_GET['edit_id'])) {
            $edit_id = $_GET['edit_id'];
            $sql = "SELECT * FROM category WHERE id = $edit_id";
            $category = executeResult($sql, true);
            if ($category) {
                $id = $category['id'];
                $name = $category['name'];
            }
        }
        ?>
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <div class="form-group">
                <label for="name">Tên danh mục</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Nhập tên danh mục" value="<?php echo $name; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary"><?php echo empty($id) ? 'Thêm mới' : 'Cập nhật'; ?></button>
            <a href="../admin/admin.php" class="btn btn-primary">Quay lại</a> <!-- Nút Quay lại -->

        </form>

        <h3 class="mt-5">Danh sách danh mục</h3>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên danh mục</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($categories)): ?>
            <tr>
                <td colspan="3" class="text-center">Không tìm thấy danh mục nào.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?php echo $category['id']; ?></td>
                    <td><?php echo $category['name']; ?></td>
                    <td>
                        <a href="category.php?edit_id=<?php echo $category['id']; ?>" class="btn btn-warning">Sửa</a>
                        <a href="category.php?delete_id=<?php echo $category['id']; ?>" class="btn btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
