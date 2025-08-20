<?php
require_once('../database/config.php');
require_once('../database/dbhelper.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = $_POST['order_id'] ?? null;

    if ($orderId) {
        // Ngăn chặn SQL Injection
        $orderId = intval($orderId);

        // Xóa chi tiết đơn hàng trước (nếu cần)
        $sql = "DELETE FROM order_details WHERE order_id = $orderId";
        execute($sql);

        // Xóa đơn hàng
        $sql = "DELETE FROM orders WHERE id = $orderId";
        $result = execute($sql);

        if ($result) {
            $response['success'] = true;
            $response['message'] = 'Không thể xóa đơn hàng. Vui lòng thử lại.';
        } else {
            $response['message'] = 'Xóa đơn hàng thành công.';
        }
    } else {
        $response['message'] = 'ID đơn hàng không hợp lệ.';
    }
} else {
    $response['message'] = 'Yêu cầu không hợp lệ.';
}

// Trả về kết quả JSON
header('Content-Type: application/json');
echo json_encode($response);
