<?php
// session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Lấy danh sách các danh mục
$sql = "SELECT * FROM category";
$categories = executeResult($sql);

if (!empty($_POST)) {
    $category_id = $_POST['category_id']; // Lấy ID của danh mục từ dropdown
    $title = $_POST['title'];
    $price = $_POST['price'];
    $discount = $_POST['discount'];
    $quantity = $_POST['quantity'];
    $thumbnail = $_POST['thumbnail'];
    $description = $_POST['description'];

    $sql = "INSERT INTO product (category_id, title, price, discount, quantity, thumbnail, description) 
            VALUES ('$category_id', '$title', '$price', '$discount', '$quantity', '$thumbnail', '$description')";
    execute($sql);
    header('Location: product_list.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h2 class="text-center mt-4">Thêm sản phẩm</h2>
    <form method="POST">
        <div class="form-group">
            <label for="category_id">Danh mục</label>
            <select class="form-control" id="category_id" name="category_id" required>
                <option value="">Chọn danh mục</option>
                <?php foreach ($categories as $category) { ?>
                    <option value="<?= $category['id'] ?>"><?= $category['name'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="form-group">
            <label for="title">Tên sản phẩm</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <div class="form-group">
            <label for="price">Giá</label>
            <input type="number" class="form-control" id="price" name="price" required>
        </div>
        <div class="form-group">
            <label for="discount">Giảm giá (%)</label>
            <input type="number" class="form-control" id="discount" name="discount" required>
        </div>
        <div class="form-group">
            <label for="quantity">Số lượng</label>
            <input type="number" class="form-control" id="quantity" name="quantity" required>
        </div>
        <div class="form-group">
            <label for="thumbnail">Ảnh sản phẩm (URL)</label>
            <input type="text" class="form-control" id="thumbnail" name="thumbnail" required>
        </div>
        <div class="form-group">
            <label for="description">Mô tả</label>
            <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">Thêm sản phẩm</button>
        <a href="admin.php?page=product" class="btn btn-secondary">Hủy</a>
    </form>
</div>
</body>
</html>
