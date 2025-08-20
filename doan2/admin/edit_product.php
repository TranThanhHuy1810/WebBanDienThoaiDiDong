<?php
require_once('../database/dbhelper.php');

$id = $_GET['id'] ?? '';
$sql = "SELECT * FROM product WHERE id = $id";
$product = executeResult($sql, true);

if (!empty($_POST)) {
    $category_id = $_POST['category_id'];
    $title = $_POST['title'];
    $price = $_POST['price'];
    $discount = $_POST['discount'];
    $quantity = $_POST['quantity'];
    $thumbnail = $_POST['thumbnail'];
    $description = $_POST['description'];

    $sql = "UPDATE product SET 
            category_id = '$category_id', title = '$title', price = '$price', discount = '$discount', 
            quantity = '$quantity', thumbnail = '$thumbnail', description = '$description' WHERE id = $id";
    execute($sql);
    header('Location: product_list.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sửa sản phẩm</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h2 class="text-center mt-4">Sửa sản phẩm</h2>
    <form method="POST">
        <div class="form-group">
            <label for="category_id">Category ID</label>
            <input type="number" class="form-control" id="category_id" name="category_id" value="<?= $product['category_id'] ?>" required>
        </div>
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="<?= $product['title'] ?>" required>
        </div>
        <div class="form-group">
            <label for="price">Price</label>
            <input type="number" class="form-control" id="price" name="price" value="<?= $product['price'] ?>" required>
        </div>
        <div class="form-group">
            <label for="discount">Discount</label>
            <input type="number" class="form-control" id="discount" name="discount" value="<?= $product['discount'] ?>" required>
        </div>
        <div class="form-group">
            <label for="quantity">Quantity</label>
            <input type="number" class="form-control" id="quantity" name="quantity" value="<?= $product['quantity'] ?>" required>
        </div>
        <div class="form-group">
            <label for="thumbnail">Thumbnail</label>
            <input type="text" class="form-control" id="thumbnail" name="thumbnail" value="<?= $product['thumbnail'] ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea class="form-control" id="description" name="description" rows="5" required><?= $product['description'] ?></textarea>
        </div>
        <button type="submit" class="btn btn-success">Cập nhật</button>
        <a href="product_list.php" class="btn btn-secondary">Hủy</a>
    </form>
</div>
</body>
</html>
