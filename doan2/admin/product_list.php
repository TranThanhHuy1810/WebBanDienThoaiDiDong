<?php
require_once('../database/config.php');
require_once('../database/dbhelper.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Lấy giá trị tìm kiếm từ GET
$search = $_GET['search'] ?? ''; // Nhận từ khóa tìm kiếm từ query string

// Xây dựng câu lệnh SQL với điều kiện tìm kiếm
$search_sql = $search ? "WHERE title LIKE '%$search%' OR id LIKE '%$search%'" : '';

$sql = "SELECT * FROM product $search_sql"; // Lấy danh sách sản phẩm dựa trên từ khóa
$products = executeResult($sql);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container">

<?php
// Kiểm tra thông báo từ URL
if (isset($_GET['message'])) {
    $message = $_GET['message'];

    if ($message == 'delete_success') {
        echo "<div class='alert alert-success'>Sản phẩm đã được xóa thành công!</div>";
    } elseif ($message == 'delete_error') {
        echo "<div class='alert alert-danger'>Có lỗi xảy ra trong quá trình xóa sản phẩm. Vui lòng thử lại.</div>";
    } elseif ($message == 'invalid_id') {
        echo "<div class='alert alert-warning'>ID sản phẩm không hợp lệ.</div>";
    }
}
?>

    <h2 class="text-center mt-4">Quản lý sản phẩm</h2>

    <!-- Form tìm kiếm -->
    <form method="GET" action="admin.php" class="form-inline mb-3">
        <input type="hidden" name="page" value="product"> <!-- Giữ tham số page -->
        <input type="text" name="search" class="form-control" placeholder="Tìm kiếm sản phẩm" value="<?php echo $_GET['search'] ?? ''; ?>">
        <button type="submit" class="btn btn-secondary ml-2">Tìm kiếm</button>
    </form>

    <div class="d-flex justify-content-between mb-3">
        <a href="admin.php?page=add_product" class="btn btn-success">Thêm sản phẩm</a> <!-- Nút Thêm sản phẩm -->
        <a href="admin.php?page=manage_gallery" class="btn btn-info">Quản lý hình ảnh</a>
        <a href="../admin/admin.php" class="btn btn-primary">Quay lại</a> <!-- Nút Quay lại -->
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Mã sản phẩm</th>
                <th>Mã danh mục</th>
                <th>Tên sản phẩm</th>
                <th>Đơn giá</th>
                <th>Giảm giá</th>
                <th>Số lượng</th>
                <th>Hình ảnh</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product) { ?>
                <tr>
                    <td><?= $product['id'] ?></td>
                    <td><?= $product['category_id'] ?></td>
                    <td><?= $product['title'] ?></td>
                    <td><?= $product['price'] ?></td>
                    <td><?= $product['discount'] ?></td>
                    <td><?= $product['quantity'] ?></td>
                    <td><img src="<?= $product['thumbnail'] ?>" alt="thumbnail" width="100"></td>
                    <td>
                        <a href="edit_product.php?id=<?= $product['id'] ?>" class="btn btn-warning">Sửa</a>
                        <a href="delete_product.php?id=<?= $product['id'] ?>" class="btn btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</a>             
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>
