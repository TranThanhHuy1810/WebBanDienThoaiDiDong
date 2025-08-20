<?php

require_once('../database/config.php');
require_once('../database/dbhelper.php'); 
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Truy vấn các liên hệ
$sqlContacts = "SELECT * FROM contacts ORDER BY created_at DESC";
$resultContacts = executeResult($sqlContacts);

// Nếu không có dữ liệu, đặt `$resultContacts` thành mảng rỗng
if (!is_array($resultContacts)) {
    $resultContacts = [];
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý phản hồi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: Arial, sans-serif;
        }
        .container {
            margin-top: 50px;
        }
        .table {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .btn-info {
            background-color: #17a2b8;
            border: none;
        }
        .btn-danger {
            background-color: #dc3545;
            border: none;
        }
        .btn-info:hover {
            background-color: #138496;
        }
        .btn-danger:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Danh sách phản hồi</h2>
    <table class="table table-bordered table-hover">
        <thead class="thead-dark">
            <tr>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Số điện thoại</th>
                <th>Tin nhắn</th>
                <th>Ngày gửi</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
        <?php if (count($resultContacts) > 0): ?>
            <?php foreach ($resultContacts as $contact): ?>
                <tr>
                    <td><?php echo htmlspecialchars($contact['name'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($contact['email'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($contact['phone'] ?? ''); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($contact['message'] ?? '')); ?></td>
                    <td><?php echo htmlspecialchars($contact['created_at'] ?? ''); ?></td>
                    <td>
                        <a href="contact_detail.php?id=<?php echo htmlspecialchars($contact['id'] ?? ''); ?>" class="btn btn-info btn-sm">Xem</a>
                        <a href="delete_contact.php?id=<?php echo htmlspecialchars($contact['id'] ?? ''); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn chắc chắn muốn xóa liên hệ này?')">Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center">Không có dữ liệu liên hệ.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
