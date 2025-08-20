<?php
session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Kiểm tra nếu admin đã đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Lấy ID đơn hàng
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($order_id <= 0) {
    echo "<div class='alert alert-danger'>ID đơn hàng không hợp lệ.</div>";
    exit();
}

// Lấy thông tin đơn hàng
$sql = "SELECT total_money, order_date, status, fullname, address, phone_number 
        FROM orders 
        WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order_info = $stmt->get_result()->fetch_assoc();

// Lấy chi tiết sản phẩm trong đơn hàng
$sql_details = "SELECT p.title AS product_name, od.num, od.price, (od.num * od.price) AS total_price 
                FROM order_details od 
                JOIN product p ON od.product_id = p.id 
                WHERE od.order_id = ?";
$stmt_details = $conn->prepare($sql_details);
$stmt_details->bind_param("i", $order_id);
$stmt_details->execute();
$order_details = $stmt_details->get_result();
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Chi Tiết Đơn Hàng</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-5">
        <h1 class="text-center">Chi Tiết Đơn Hàng #<?php echo $order_id; ?></h1>
        <a href="manage_orders.php" class="btn btn-primary">Quay lại</a><br>
        <p><strong>Khách Hàng:</strong> <?php echo htmlspecialchars($order_info['fullname']); ?></p>
        <p><strong>Ngày Đặt:</strong> <?php echo date('d/m/Y', strtotime($order_info['order_date'])); ?></p>


        <!-- Thêm địa chỉ và số điện thoại -->
        <p><strong>Địa Chỉ:</strong> <?php echo htmlspecialchars($order_info['address']); ?></p>
        <p><strong>Số Điện Thoại:</strong> <?php echo htmlspecialchars($order_info['phone_number']); ?></p>
        <p><strong>Tổng Tiền:</strong> <?php echo number_format($order_info['total_money'], 0, ',', '.'); ?> VND</p>

        <!-- Chi tiết sản phẩm -->
        <table class="table table-bordered mt-5">
            <thead>
                <tr>
                    <th>Tên Sản Phẩm</th>
                    <th>Số Lượng</th>
                    <th>Đơn Giá</th>
                    <th>Tổng</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($detail = $order_details->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($detail['product_name']); ?></td>
                    <td><?php echo $detail['num']; ?></td>
                    <td><?php echo number_format($detail['price'], 0, ',', '.'); ?> VND</td>
                    <td><?php echo number_format($detail['total_price'], 0, ',', '.'); ?> VND</td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
    $('#update-status-form').submit(function(e) {
        e.preventDefault();
        var order_id = $('input[name="order_id"]').val();
        var status = $('select[name="status"]').val();

        $.post('update_order_status.php', {
            order_id: order_id,
            status: status
        }, function(response) {
            alert(response.message);
            location.reload();
        }, 'json').fail(function() {
            alert('Lỗi khi cập nhật trạng thái.');
        });
    });
    </script>
</body>

</html>