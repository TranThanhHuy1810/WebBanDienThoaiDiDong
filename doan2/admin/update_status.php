<?php
require_once('../database/config.php'); // Kết nối CSDL
require_once('../database/dbhelper.php');
header('Content-Type: application/json');

// Hiển thị lỗi khi gặp vấn đề
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Kiểm tra dữ liệu từ AJAX
$order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
$status = isset($_POST['status']) ? $_POST['status'] : '';

if ($order_id == 0 || empty($status)) {
    echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
    exit;
}

try {
    // Cập nhật trạng thái đơn hàng
    $sql = "UPDATE orders SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $order_id);
    if (!$stmt->execute()) {
        throw new Exception('Không thể cập nhật trạng thái đơn hàng');
    }

    // Nếu trạng thái là "Đang giao" hoặc "Hoàn thành", giảm số lượng trong kho
    if ($status == 'Completed') {
        $getOrderDetailsQuery = "SELECT product_id, num FROM order_details WHERE order_id = ?";
        $stmt = $conn->prepare($getOrderDetailsQuery);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $productId = $row['product_id'];
            $quantityOrdered = $row['num'];

            // Kiểm tra tồn kho
            $checkStockQuery = "SELECT quantity FROM product WHERE id = ?";
            $stmt = $conn->prepare($checkStockQuery);
            $stmt->bind_param("i", $productId);
            $stmt->execute();
            $stockResult = $stmt->get_result();
            $product = $stockResult->fetch_assoc();

            if (!$product || $product['quantity'] < $quantityOrdered) {
                throw new Exception('Không đủ số lượng hàng trong kho');
            }

            // Giảm số lượng sản phẩm trong kho
            $updateProductQuery = "UPDATE product SET quantity = quantity - ? WHERE id = ?";
            $stmt = $conn->prepare($updateProductQuery);
            $stmt->bind_param("ii", $quantityOrdered, $productId);
            if (!$stmt->execute()) {
                throw new Exception('Không thể cập nhật số lượng sản phẩm');
            }
        }
    }

    echo json_encode(['success' => true, 'message' => 'Cập nhật trạng thái thành công.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
exit;
?>
