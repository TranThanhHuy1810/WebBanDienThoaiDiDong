<?php
session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php');

// Kiểm tra người dùng đã đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Truy vấn giỏ hàng từ cơ sở dữ liệu
$sql = "SELECT cart.id, product.title, product.price, product.thumbnail, cart.quantity 
        FROM cart 
        JOIN product ON cart.product_id = product.id 
        WHERE cart.user_id = '$user_id'";

$cartItems = executeResult($sql);

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng</title>
    <link rel="icon" href="https://tse4.mm.bing.net/th?id=OIP.6YStykgv_9Jxsx-OEWsm3wHaFb&pid=Api&P=0&h=180"
        type="image/x-icon">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
    /* Tùy chỉnh giao diện điện thoại */
    @media (max-width: 576px) {
        body {
            padding: 5px;
        }

        /* Container chung */
        .container {
            padding: 0 10px;
        }

        /* Header */
        .header .container {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .logo {
            max-width: 140px;
            height: auto;
            margin-bottom: 10px;
        }

        .search-bar {
            width: 100%;
            margin: 10px 0;
            display: flex;
            justify-content: center;
        }

        .search-bar input {
            width: 80%;
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        .search-bar button {
            padding: 6px 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .search-bar button:hover {
            background-color: #0056b3;
        }

        /* Biểu tượng người dùng và giỏ hàng */
        .user-cart-icons {
            display: flex;
            justify-content: center;
            margin-top: 10px;
        }

        .user-cart-icons .nav-link {
            margin: 0 10px;
            font-size: 14px;
            color: #333;
            transition: color 0.3s ease;
        }

        .user-cart-icons .nav-link:hover {
            color: #007bff;
        }

        .user-cart-icons i {
            font-size: 18px;
            margin-right: 5px;
        }

        /* Sản phẩm */
        .product-item {
            margin-bottom: 15px;
            border: 1px solid #f1f1f1;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .product-img img {
            width: 100%;
            height: auto;
            border-bottom: 1px solid #f1f1f1;
        }

        .product-item .card-title {
            font-size: 16px;
            margin: 10px 0 5px;
        }

        .product-item .price {
            font-size: 14px;
            color: #007bff;
            font-weight: bold;
        }

        .btn {
            padding: 8px 12px;
            font-size: 14px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        /* Carousel */
        .carousel-inner img {
            width: 100%;
            height: auto;
        }

        .carousel-control-prev,
        .carousel-control-next {
            display: none;
        }

        /* Footer */
        footer {
            text-align: center;
            font-size: 12px;
            color: #555;
        }

        footer a {
            font-size: 14px;
            color: #007bff;
            margin: 5px 0;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        footer a:hover {
            color: #0056b3;
        }
    }

    /* Tablet chỉnh cho header và layout */
    @media (max-width: 768px) {
        .header .container {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .logo {
            max-width: 150px;
            margin-bottom: 10px;
        }

        .search-bar {
            width: 100%;
            margin: 10px 0;
        }

        .user-cart-icons {
            justify-content: center;
        }

        .user-cart-icons .nav-link {
            margin: 0 5px;
        }

        .user-cart-icons i {
            font-size: 16px;
        }
    }

    /* Tùy chỉnh giỏ hàng cho màn hình nhỏ */
    @media (max-width: 576px) {

        /* Container */
        .container {
            padding: 10px;
        }

        /* Tiêu đề giỏ hàng */
        h1 {
            font-size: 20px;
            text-align: center;
        }

        /* Thông báo khi giỏ hàng trống */
        .alert {
            text-align: center;
            font-size: 14px;
            padding: 10px;
        }

        .alert-link {
            font-weight: bold;
        }

        /* Bảng giỏ hàng */
        table.table {
            font-size: 14px;
        }

        table.table thead th {
            font-size: 12px;
            padding: 8px;
        }

        table.table tbody td {
            font-size: 12px;
            padding: 8px;
            text-align: center;
        }

        table.table img {
            width: 80px;
            /* Giảm kích thước ảnh sản phẩm */
            height: auto;
        }

        /* Nút xóa */
        .btn-sm {
            font-size: 12px;
            padding: 5px 8px;
        }

        /* Tổng tiền và các nút thao tác */
        .d-flex {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .d-flex h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .btn {
            width: 100%;
            /* Các nút chiếm toàn bộ chiều rộng */
            margin-bottom: 10px;
            font-size: 14px;
        }

        /* Tăng khoảng cách giữa các nút */
        .btn+.btn {
            margin-left: 0;
        }
    }

    /* Căn chỉnh cho màn hình vừa (tablet) */
    @media (max-width: 768px) {
        table.table {
            font-size: 14px;
        }

        table.table img {
            width: 100px;
        }

        .btn {
            font-size: 14px;
        }

        h3.text-primary {
            font-size: 20px;
        }
    }
    </style>
</head>

<body>
    <?php require "../layout/header.php"; ?>

    <div class="container mt-4" style="background-color: rgb(255, 255, 255) !important;">
        <h1 class="mb-4">Giỏ hàng của bạn</h1>

        <?php if (empty($cartItems)): ?>
        <p class="alert alert-warning">Giỏ hàng của bạn đang trống. <a href="../index.php" class="alert-link">Thêm sản
                phẩm khác</a></p>
        <a href="user_orders.php" class="btn btn-warning">Đơn hàng của bạn</a>
        <?php else: ?>
        <table class="table table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Tên sản phẩm</th>
                    <th>Hình ảnh</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Tổng</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $total = 0;
                    foreach ($cartItems as $item):
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['title']); ?></td>
                    <td>
                        <img src="<?php echo htmlspecialchars($item['thumbnail']); ?>"
                            alt="<?php echo htmlspecialchars($item['title']); ?>" width="100">
                    </td>
                    <td><?php echo number_format($item['price'], 0, ',', '.'); ?> VND</td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td><?php echo number_format($subtotal, 0, ',', '.'); ?> VND</td>
                    <td>
                        <a href="remove_from_cart.php?id=<?php echo $item['id']; ?>"
                            class="btn btn-danger btn-sm">Xóa</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <h3 class="text-primary">Tổng: <?php echo number_format($total, 0, ',', '.'); ?> VND</h3>
            <div>
                <a href="../index.php" class="btn btn-primary">Thêm sản phẩm khác</a>
                <form action="checkout.php" method="POST" class="d-inline-block">
                    <button type="submit" class="btn btn-success">Thanh toán</button>
                </form>
                <a href="user_orders.php" class="btn btn-info">Lịch sử đơn hàng</a>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <?php require "../layout/footer.php"; ?>

    <script>
    $(document).ready(function() {
        // Chắc chắn dropdown được khởi tạo đúng cách
        $('.dropdown-toggle').dropdown();
    });
    </script>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>