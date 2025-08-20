<?php

require_once('../database/config.php');
require_once('../database/dbhelper.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);



// Lấy danh sách đơn hàng
$sql = "SELECT o.id, o.order_date, o.total_money, o.status, u.fullname
        FROM orders o
        JOIN user u ON o.user_id = u.id
        ORDER BY o.order_date DESC";
$orders = executeResult($sql);

// Lấy từ khóa tìm kiếm từ URL
$search = $_GET['search'] ?? '';

// Xây dựng câu truy vấn SQL với điều kiện tìm kiếm
$sql = "SELECT o.id, o.order_date, o.total_money, o.status, u.fullname
        FROM orders o
        JOIN user u ON o.user_id = u.id";

// Nếu có từ khóa tìm kiếm, thêm điều kiện WHERE
if (!empty($search)) {
    $search = htmlspecialchars($search); // Ngăn chặn XSS
    $sql .= " WHERE o.id LIKE '%$search%' 
              OR u.fullname LIKE '%$search%' 
              OR o.status LIKE '%$search%'";
}

$sql .= " ORDER BY o.order_date DESC"; // Thêm sắp xếp
$orders = executeResult($sql);


?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Đơn Hàng</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center mb-4">Quản Lý Đơn Hàng</h1>


    <form method="GET" action="manage_orders.php" class="form-inline mb-3">
    <input type="text" name="search" class="form-control mr-2" placeholder="Tìm kiếm đơn hàng" 
           value="<?php echo htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES); ?>">
    <button type="submit" class="btn btn-secondary">Tìm kiếm</button>
</form>


    <a href="../admin/admin.php" class="btn btn-primary">Quay lại</a> <hr>
    <table class="table table-bordered table-hover">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Khách Hàng</th>
                <th>Ngày Đặt</th>
                <th>Tổng Tiền</th>
                <th>Trạng Thái</th>
                <th>Hành Động</th>
                <th>Xem chi tiết</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $order): ?>
            <tr data-order-id="<?php echo $order['id']; ?>">
                <td><?php echo $order['id']; ?></td>
                <td><?php echo htmlspecialchars($order['fullname']); ?></td>
                <td><?php echo date('d/m/Y', strtotime($order['order_date'])); ?></td>
                <td><?php echo number_format($order['total_money'], 0, ',', '.'); ?> VND</td>
                <td class="status-column">
                    <?php
                    switch ($order['status']) {
                        case 'Pending': echo '<span class="badge badge-warning">Chờ xử lý</span>'; break;
                        case 'Shipping': echo '<span class="badge badge-info">Đang giao</span>'; break;
                        case 'Completed': echo '<span class="badge badge-success">Hoàn thành</span>'; break;
                        case 'Cancelled': echo '<span class="badge badge-danger">Đã hủy</span>'; break;
                        default: echo '<span class="badge badge-warning">Chờ xử lý</span>'; break;
                    }
                    ?>
                </td>
                <td>
                    <select class="form-control order-status-select">
                        <option value="Pending" <?php echo ($order['status'] == 'Pending') ? 'selected' : ''; ?>>Chờ xử lý</option>
                        <option value="Shipping" <?php echo ($order['status'] == 'Shipping') ? 'selected' : ''; ?>>Đang giao</option>
                        <option value="Completed" <?php echo ($order['status'] == 'Completed') ? 'selected' : ''; ?>>Hoàn thành</option>
                        <option value="Cancelled" <?php echo ($order['status'] == 'Cancelled') ? 'selected' : ''; ?>>Đã hủy</option>
                    </select>
                    <button class="btn btn-primary btn-sm update-status-btn">Cập nhật</button>
                    <button class="btn btn-danger btn-sm delete-order-btn">Xóa</button>
                </td>
                <td>
                    <a href="view_order.php?id=<?php echo $order['id']; ?>" class="btn btn-primary btn-sm">Chi Tiết</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
 $(document).ready(function () {
    $('.update-status-btn').on('click', function () {
        var row = $(this).closest('tr'); // Lấy hàng chứa đơn hàng
        var orderId = row.data('order-id'); // ID đơn hàng
        var newStatus = row.find('.order-status-select').val(); // Trạng thái mới

        // Gửi yêu cầu AJAX
        $.ajax({
            url: 'update_status.php', // File xử lý PHP
            type: 'POST',
            data: {
                order_id: orderId,
                status: newStatus
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    alert(response.message);

                    // Cập nhật trạng thái hiển thị
                    var statusBadge = '';
                    switch (newStatus) {
                        case 'Pending': statusBadge = '<span class="badge badge-warning">Chờ xử lý</span>'; break;
                        case 'Shipping': statusBadge = '<span class="badge badge-info">Đang giao</span>'; break;
                        case 'Completed': statusBadge = '<span class="badge badge-success">Hoàn thành</span>'; break;
                        case 'Cancelled': statusBadge = '<span class="badge badge-danger">Đã hủy</span>'; break;
                    }
                    row.find('.status-column').html(statusBadge);
                } else {
                    alert('Lỗi: ' + response.message);
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX Error:', xhr.responseText);
                alert('Có lỗi xảy ra. Vui lòng thử lại.');
            }
        });
    });
});

</script>

<script>$(document).ready(function () {
    $('.delete-order-btn').on('click', function () {
        if (!confirm('Bạn có chắc chắn muốn xóa đơn hàng này không?')) {
            return;
        }

        var row = $(this).closest('tr'); // Lấy hàng chứa đơn hàng
        var orderId = row.data('order-id'); // ID đơn hàng

        // Gửi yêu cầu AJAX
        $.ajax({
            url: 'delete_order.php', // File xử lý PHP
            type: 'POST',
            data: { order_id: orderId },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    alert(response.message);
                    row.remove(); // Xóa hàng khỏi bảng
                } else {
                    alert('' + response.message);
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX Error:', xhr.responseText);
                alert('Có lỗi xảy ra. Vui lòng thử lại.');
            }
        });
    });
});
</script>
</body>
</html>
