<?php
session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_GET['id'])) {
    $contactId = $_GET['id'];
    
    // Lấy thông tin liên hệ từ cơ sở dữ liệu
    $sqlContact = "SELECT * FROM contacts WHERE id = ?";
    $stmt = $conn->prepare($sqlContact);
    $stmt->bind_param('i', $contactId);
    $stmt->execute();
    $result = $stmt->get_result();
    $contact = $result->fetch_assoc();
    
    // Nếu không tìm thấy liên hệ
    if (!$contact) {
        echo "Liên hệ không tồn tại.";
        exit;
    }
    
    // Đóng kết nối
    $stmt->close();
} else {
    echo "Không có ID liên hệ.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết liên hệ</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Chi tiết liên hệ</h2>
    <a href="admin.php?page=contact" class="btn btn-primary">Quay lại</a><br>
    <div class="card">
        <div class="card-body">
            <p><strong>Họ tên:</strong> <?php echo htmlspecialchars($contact['name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($contact['email']); ?></p>
            <p><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($contact['phone']); ?></p>
            <p><strong>Tin nhắn:</strong></p>
            <p><?php echo nl2br(htmlspecialchars($contact['message'])); ?></p>
            <p><strong>Ngày gửi:</strong> <?php echo $contact['created_at']; ?></p>
        </div>
    </div>
</div>

</body>
</html>
