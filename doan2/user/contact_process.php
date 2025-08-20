<?php
session_start();
require_once('../database/config.php');  // Cấu hình kết nối cơ sở dữ liệu
require_once('../database/dbhelper.php'); // Bao gồm tệp trợ giúp cơ sở dữ liệu để thực hiện truy vấn
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Kiểm tra xem biểu mẫu đã được gửi hay chưa
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy và làm sạch dữ liệu từ biểu mẫu
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';  // Số điện thoại là trường tùy chọn
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    // Kiểm tra tính hợp lệ của các trường bắt buộc
    if (empty($name) || empty($email) || empty($message)) {
        echo "Vui lòng điền đầy đủ thông tin. Các trường bắt buộc là tên, email và tin nhắn.";
        exit;
    }

    // Kiểm tra tính hợp lệ của địa chỉ email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Email không hợp lệ. Vui lòng kiểm tra lại.";
        exit;
    }

    // Làm sạch dữ liệu nhập vào
    $name = htmlspecialchars($name);
    $email = htmlspecialchars($email);
    $phone = htmlspecialchars($phone);
    $message = htmlspecialchars($message);

    // Chuẩn bị câu lệnh SQL để chèn dữ liệu vào cơ sở dữ liệu
    $sql = "INSERT INTO contacts (name, email, phone, message) VALUES (?, ?, ?, ?)";
    if ($stmt = $conn->prepare($sql)) {
        // Liên kết tham số
        $stmt->bind_param('ssss', $name, $email, $phone, $message);

        // Thực thi câu lệnh
        if ($stmt->execute()) {
            echo "Cảm ơn bạn đã liên hệ với chúng tôi. Chúng tôi sẽ trả lời sớm.";
        } else {
            echo "Đã có lỗi xảy ra, vui lòng thử lại.";
        }

        // Đóng câu lệnh chuẩn bị
        $stmt->close();
    } else {
        echo "Lỗi trong quá trình chuẩn bị câu lệnh SQL.";
    }
}
?>
