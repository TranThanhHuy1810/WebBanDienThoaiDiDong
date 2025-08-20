<?php
require_once('../database/dbhelper.php');

$id = $_GET['id'] ?? '';

if ($id) {
    // Kiểm tra xem sản phẩm có đang được tham chiếu trong bảng cart hay không
    $sql_check_cart = "SELECT * FROM cart WHERE product_id = $id";
    $cart_items = executeResult($sql_check_cart);

    if (count($cart_items) > 0) {
        // Nếu có sản phẩm trong giỏ hàng, xóa các mục trong giỏ hàng trước
        $sql_delete_cart = "DELETE FROM cart WHERE product_id = $id";
        $result_cart = execute($sql_delete_cart);

        if (!$result_cart) {
            header('Location: product_list.php?message=delete_error');
            exit();
        }
    }

    // Tiến hành xóa sản phẩm
    $sql = "DELETE FROM product WHERE id = $id";
    $result = execute($sql);

    if ($result) {
        header('Location: product_list.php?message=delete_success');
    } else {
        header('Location: product_list.php?message=delete_error');
    }
    exit();
} else {
    // Trường hợp ID không hợp lệ
    header('Location: product_list.php?message=invalid_id');
    exit();
}
?>
