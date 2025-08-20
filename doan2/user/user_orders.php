<?php
session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Kiểm tra nếu user đã đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy danh sách đơn hàng của user (bao gồm cả đơn hàng đã thanh toán)
$sql = "SELECT o.id, o.order_date, o.total_money, o.status, 
               od.num, od.price, p.title
        FROM orders o
        JOIN order_details od ON o.id = od.order_id
        JOIN product p ON od.product_id = p.id
        WHERE o.user_id = '$user_id'
        ORDER BY o.order_date DESC";
$orders = executeResult($sql);




?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đơn Hàng Của Tôi</title>
    <link href="../style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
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

    /* Cải tiến giao diện điện thoại */
    @media (max-width: 576px) {
        .container {
            padding: 20px;
        }

        /* Tiêu đề chính */
        h1 {
            font-size: 24px;
            font-weight: 700;
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        /* Bảng đơn hàng: Hiển thị đơn hàng như một khối */
        table.table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Tối giản tiêu đề bảng */
        table.table thead {
            display: none;
            /* Ẩn tiêu đề bảng */
        }

        table.table tbody tr {
            display: block;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 15px;
            padding: 15px;
            background-color: #f9f9f9;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        table.table tbody tr:hover {
            transform: scale(1.02);
            /* Hiệu ứng hover */
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }

        table.table tbody td {
            display: block;
            width: 100%;
            padding: 8px 0;
            border: none;
            text-align: left;
        }

        /* Hiển thị thông tin cột như label */
        table.table tbody td::before {
            content: attr(data-label);
            font-weight: bold;
            color: #555;
            margin-right: 10px;
            text-transform: capitalize;
        }

        /* Trạng thái đơn hàng */
        .badge {
            font-size: 14px;
            padding: 6px 10px;
            border-radius: 12px;
            display: inline-block;
            text-transform: capitalize;
            font-weight: bold;
        }

        .badge-warning {
            background-color: #f39c12;
            color: white;
        }

        .badge-info {
            background-color: #17a2b8;
            color: white;
        }

        .badge-success {
            background-color: #28a745;
            color: white;
        }

        .badge-danger {
            background-color: #dc3545;
            color: white;
        }

        /* Cải thiện thông tin sản phẩm */
        .product-info {
            font-size: 14px;
            color: #333;
            margin-bottom: 10px;
        }

        .product-title {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 5px;
            color: #007bff;
        }

        .product-details {
            font-size: 13px;
            color: #555;
        }

        .product-price {
            font-size: 14px;
            font-weight: bold;
            color: #333;
        }

        /* Nút Hủy đơn hàng */
        .cancel-order-btn {
            background-color: #dc3545;
            color: #fff;
            padding: 8px 12px;
            font-size: 14px;
            border-radius: 5px;
            border: none;
            text-transform: uppercase;
            cursor: pointer;
            letter-spacing: 1px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .cancel-order-btn:hover {
            background-color: #c82333;
            transform: scale(1.05);
        }

        /* Cải thiện thông báo */
        .alert {
            padding: 12px;
            font-size: 14px;
            text-align: center;
            margin-top: 10px;
            border-radius: 8px;
            background-color: #e9ecef;
            color: #555;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-warning {
            background-color: #fff3cd;
            color: #856404;
        }

        /* Khoảng cách giữa các mục */
        .mt-5 {
            margin-top: 20px !important;
        }
    }
    </style>
    <style>
    .product-info {
        padding: 10px;
        margin: 5px 0;
        border: 1px solid #ddd;
        border-radius: 5px;
        background-color: #f9f9f9;
    }

    .product-info .product-title {
        font-weight: bold;
        color: #007bff;
    }

    .product-info .product-details {
        margin-top: 5px;
        font-size: 14px;
        color: #555;
    }

    .product-info .product-price {
        margin-top: 5px;
        font-weight: bold;
        color: #28a745;
    }
    </style>
</head>

<body>

    <?php
    require "../layout/header.php";
?>

    <div class="container mt-5" style="background-color: rgb(255, 255, 255) !important;">
        <h1 class="text-center mb-4">Đơn Hàng Của Tôi</h1>
        <table class="table table-bordered table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>Mã Đơn Hàng</th>
                    <th>Ngày Đặt</th>
                    <th>Tổng Tiền</th>
                    <th>Trạng Thái</th>
                    <th>Thông Tin Sản Phẩm</th>
                    <th>Hành Động</th> <!-- Thêm cột hành động -->
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($orders)): ?>
                <?php 
        // Khai báo mảng để nhóm sản phẩm theo đơn hàng
        $current_order_id = null;
        $orders_grouped = [];

        // Nhóm các sản phẩm theo đơn hàng
        foreach ($orders as $order) {
            $orders_grouped[$order['id']][] = $order;
        }
        ?>

                <?php foreach ($orders_grouped as $order_id => $products): ?>
                <?php
            // Lấy thông tin của đơn hàng đầu tiên trong nhóm
            $first_product = $products[0];
            $total_products = count($products);
            ?>

                <tr>
                    <td rowspan="<?php echo $total_products; ?>"><?php echo htmlspecialchars($first_product['id']); ?>
                    </td>
                    <td rowspan="<?php echo $total_products; ?>">
                        <?php echo date('d/m/Y', strtotime($first_product['order_date'])); ?></td>
                    <td rowspan="<?php echo $total_products; ?>">
                        <?php echo number_format($first_product['total_money'], 0, ',', '.'); ?> VND</td>
                    <td rowspan="<?php echo $total_products; ?>">
                        <?php
                    switch ($first_product['status'] ?? 'Pending') {
                        case 'Pending':
                            echo '<span class="badge badge-warning">Chờ xử lý</span>';
                            break;
                        case 'Shipping':
                            echo '<span class="badge badge-info">Đang giao</span>';
                            break;
                        case 'Completed':
                            echo '<span class="badge badge-success">Hoàn thành</span>';
                            break;
                        case 'Cancelled':
                            echo '<span class="badge badge-danger">Đã hủy</span>';
                            break;
                        default:
                            echo '<span class="badge badge-warning">Chờ xử lý</span>';
                    }
                    ?>
                    </td>

                    <!-- Hiển thị sản phẩm đầu tiên -->
                    <td>
                        <div class="product-info">
                            <span class="product-title"><?php echo $first_product['title']; ?></span>
                            <div class="product-details">Số lượng: <?php echo $first_product['num']; ?></div>
                            <div class="product-price">Giá:
                                <?php echo number_format($first_product['price'], 0, ',', '.'); ?> VND</div>
                        </div>
                    </td>
                    <td>
                        <?php if ($first_product['status'] === 'Pending'): ?>
                        <form method="POST" action="cancel_order.php" class="cancel-order-form">
                            <input type="hidden" name="order_id" value="<?php echo $first_product['id']; ?>">
                            <button type="submit" class="btn btn-danger cancel-order-btn"
                                data-order-id="<?php echo $first_product['id']; ?>">Hủy</button>
                        </form>
                        <?php endif; ?>

                        <?php if (isset($_GET['cancel_success']) && $_GET['cancel_success'] == 1): ?>
                        <div class="alert alert-success">Đơn hàng đã được hủy thành công.</div>
                        <?php endif; ?>
                    </td>
                </tr>

                <!-- Hiển thị các sản phẩm còn lại trong cùng đơn hàng -->
                <?php for ($i = 1; $i < $total_products; $i++): ?>
                <?php $product = $products[$i]; ?>
                <tr>
                    <td>
                        <div class="product-info">
                            <span class="product-title"><?php echo $product['title']; ?></span>
                            <div class="product-details">Số lượng: <?php echo $product['num']; ?></div>
                            <div class="product-price">Giá: <?php echo number_format($product['price'], 0, ',', '.'); ?>
                                VND</div>
                        </div>
                    </td>
                </tr>
                <?php endfor; ?>

                <?php endforeach; ?>
                <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">Không có đơn hàng nào.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php
    require "../layout/footer.php";
?>

    <script>
    $.ajax({
        url: 'cancel_order.php',
        type: 'POST',
        data: {
            order_id: orderId
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                alert(response.message);

                // Cập nhật trạng thái đơn hàng trên giao diện
                var orderRow = $('button[data-order-id="' + orderId + '"]').closest('tr');
                orderRow.find('.badge').removeClass('badge-warning').addClass('badge-danger').text(
                    'Đã hủy');

                // Loại bỏ nút hủy
                $('button[data-order-id="' + orderId + '"]').remove();
            } else {
                alert(response.message);
            }
        },
        error: function(xhr, status, error) {
            alert('Có lỗi xảy ra. Vui lòng thử lại.');
        }
    });
    </script>

    <script>
    $(document).ready(function() {
        // Bắt sự kiện khi nhấn nút Xóa đơn hàng
        $('.delete-order-btn').on('click', function(e) {
            e.preventDefault();

            var orderId = $(this).data('order-id');

            // Hiển thị xác nhận trước khi xóa
            if (!confirm("Bạn có chắc chắn muốn xóa đơn hàng này?")) {
                return;
            }

            // Gửi yêu cầu AJAX đến server
            $.ajax({
                url: 'delete_order.php',
                type: 'POST',
                data: {
                    order_id: orderId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert(response.message);

                        // Cập nhật giao diện: xóa đơn hàng khỏi bảng
                        $('button[data-order-id="' + orderId + '"]').closest('tr').remove();
                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    alert('Có lỗi xảy ra. Vui lòng thử lại.');
                }
            });
        });
    });
    </script>


</body>

</html>