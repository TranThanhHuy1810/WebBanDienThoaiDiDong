<?php
session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php');
header('Content-Type: application/json');

// Kiểm tra user đã đăng nhập
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Bạn chưa đăng nhập']);
    exit();
}

$order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;

if ($order_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
    exit();
}

try {
    // Kiểm tra trạng thái đơn hàng trước khi hủy
    $sql = "SELECT status FROM orders WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();

    if (!$order) {
        throw new Exception('Đơn hàng không tồn tại');
    }

    if ($order['status'] !== 'Pending') {
        throw new Exception('Chỉ có thể hủy đơn hàng ở trạng thái "Chờ xử lý"');
    }

    // Cập nhật trạng thái đơn hàng thành "Đã hủy"
    $update_sql = "UPDATE orders SET status = 'Cancelled' WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("i", $order_id);
    if ($update_stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Đơn hàng đã được hủy thành công, ông!']);
    } else {
        throw new Exception('Không thể cập nhật trạng thái đơn hàng');
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
