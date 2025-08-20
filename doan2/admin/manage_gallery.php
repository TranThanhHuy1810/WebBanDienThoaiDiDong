<?php
// session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php'); 
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Thêm hình ảnh
if (isset($_POST['add'])) {
    $product_id = $_POST['product_id'];
    $thumbnail = $_POST['thumbnail'];

    $sql = "INSERT INTO Galery (product_id, thumbnail) VALUES ($product_id, '$thumbnail')";
    execute($sql);
    $_SESSION['success_message'] = "Thêm hình ảnh thành công!";
}

// Xóa hình ảnh
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM Galery WHERE id = $id";
    execute($sql);
    $_SESSION['success_message'] = "Xóa hình ảnh thành công!";
}

// Lấy danh sách hình ảnh
$sql = "SELECT * FROM Galery";
$galery_images = executeResult($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Hình Ảnh</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h1 class="mt-4">Quản Lý Hình Ảnh</h1>

        

        <!-- Form thêm hình ảnh -->
        <form action="manage_gallery.php" method="POST" class="mb-4">
            <!-- <h3>Thêm Hình Ảnh</h3> -->
            <div class="form-group">
                <label for="product_id">ID Sản Phẩm</label>
                <input type="number" name="product_id" id="product_id" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="thumbnail">Link Hình Ảnh</label>
                <input type="text" name="thumbnail" id="thumbnail" class="form-control" required>
            </div>
            <button type="submit" name="add" class="btn btn-success">Thêm</button>
        </form>

        <!-- Danh sách hình ảnh -->
        <h3>Danh Sách Hình Ảnh</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ID Sản Phẩm</th>
                    <th>Thumbnail</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($galery_images as $image): ?>
                    <tr>
                        <td><?php echo $image['id']; ?></td>
                        <td><?php echo $image['product_id']; ?></td>
                        <td><img src="<?php echo $image['thumbnail']; ?>" alt="Thumbnail" style="width: 100px;"></td>
                        <td>
                            <a href="?delete=<?php echo $image['id']; ?>" class="btn btn-danger">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <a href="admin.php?page=product" class="btn btn-secondary mt-4">Quay lại</a>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
