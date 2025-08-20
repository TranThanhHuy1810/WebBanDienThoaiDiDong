<?php
session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Kiểm tra người dùng đã đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy thông tin người dùng từ cơ sở dữ liệu
$sql = "SELECT fullname, email, phone_number, address FROM user WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Xử lý cập nhật thông tin
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];

    // Cập nhật thông tin trong cơ sở dữ liệu
    $updateSql = "UPDATE user SET fullname = ?, email = ?, phone_number = ?, address = ?, updated_at = NOW() WHERE id = ?";
    $stmt = $conn->prepare($updateSql);
    $stmt->bind_param("ssssi", $fullname, $email, $phone_number, $address, $user_id);
    if ($stmt->execute()) {
        $message = "Thông tin cá nhân đã được cập nhật thành công.";
        // Cập nhật lại thông tin trong form
        $user['fullname'] = $fullname;
        $user['email'] = $email;
        $user['phone_number'] = $phone_number;
        $user['address'] = $address;
    } else {
        $message = "Có lỗi xảy ra khi cập nhật thông tin. Vui lòng thử lại.";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin cá nhân</title>
    <link href="../style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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
    </style>
</head>

<body>
    <?php require "../layout/header.php"; ?>

    <div class="container mt-4" style="background-color: rgb(255, 255, 255) !important;">
        <h1 class="mb-4">Chỉnh sửa thông tin cá nhân</h1>

        <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="fullname">Họ và tên</label>
                <input type="text" class="form-control" id="fullname" name="fullname"
                    value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email"
                    value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="phone_number">Số điện thoại</label>
                <input type="text" class="form-control" id="phone_number" name="phone_number"
                    value="<?php echo htmlspecialchars($user['phone_number']); ?>" required>
            </div>
            <div class="form-group">
                <label for="address">Địa chỉ</label>
                <textarea class="form-control" id="address" name="address" rows="3"
                    required><?php echo htmlspecialchars($user['address']); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
            <a href="../index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>

    <?php require "../layout/footer.php"; ?>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>