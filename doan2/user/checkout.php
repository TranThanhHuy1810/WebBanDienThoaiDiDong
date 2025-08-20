<?php
session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php');

// Kiểm tra người dùng đã đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Lấy giỏ hàng từ cơ sở dữ liệu
$user_id = $_SESSION['user_id'];
$sql = "SELECT cart.product_id, cart.quantity, product.title, product.price, product.thumbnail 
        FROM cart 
        JOIN product ON cart.product_id = product.id 
        WHERE cart.user_id = '$user_id'";
$cartItems = executeResult($sql);

// Kiểm tra giỏ hàng
if (empty($cartItems)) {
    header('Location: cart.php');
    exit();
}

$total = 0;
foreach ($cartItems as $item) {
    if (isset($item['price']) && isset($item['quantity'])) {
        $total += $item['price'] * $item['quantity'];
    }
}

$error = "";
$successMessage = "";

// Xử lý thông tin khi người dùng nhấn "Hoàn tất thanh toán"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $phone_number = isset($_POST['phone_number']) ? trim($_POST['phone_number']) : '';

    if (!empty($fullname) && !empty($email) && !empty($address) && !empty($phone_number)) {
        $sql_order = "INSERT INTO orders (user_id, fullname, email, phone_number, address, order_date, status, total_money) 
                      VALUES ('$user_id', '$fullname', '$email', '$phone_number', '$address', NOW(), 1, '$total')";
        
        if (mysqli_query($conn, $sql_order)) {
            $order_id = mysqli_insert_id($conn); 

            if ($order_id > 0) {
                foreach ($cartItems as $item) {
                    $product_id = $item['product_id'];
                    $num = $item['quantity'];
                    $price = $item['price'];
                    $total_money = $num * $price;

                    $sql_order_details = "INSERT INTO order_details (order_id, product_id, num, price, total_money) 
                                          VALUES ('$order_id', '$product_id', '$num', '$price', '$total_money')";
                    execute($sql_order_details);
                }

                execute("DELETE FROM cart WHERE user_id = '$user_id'");

                // Hiển thị thông báo thành công
                header('Location: ../user/checkout.php?success=1');
                exit();
            } else {
                $error = "Lỗi khi tạo đơn hàng. Vui lòng thử lại!";
            }
        } else {
            $error = "Lỗi khi tạo đơn hàng: " . mysqli_error($conn);
        }
    } else {
        // $error = "Vui lòng nhập đầy đủ thông tin!";
    }
}

// Hiển thị thông báo thành công nếu có
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $successMessage = "Thanh toán thành công! Đơn hàng của bạn đã được ghi nhận.";
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán</title>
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
    <div class="container mt-5" style="background-color: rgb(255, 255, 255) !important;">
        <h1 class="mb-4">Thanh toán</h1>

        <!-- Hiển thị thông báo thành công -->
        <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $successMessage; ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <script>
        setTimeout(function() {
            window.location.href = 'cart.php'; // Chuyển hướng về trang giỏ hàng
        }, 3000); // Sau 3 giây
        </script>
        <?php endif; ?>

        <!-- Hiển thị lỗi nếu có -->
        <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="fullname">Họ và tên</label>
                <input type="text" class="form-control" id="fullname" name="fullname" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="address">Địa chỉ</label>
                <input type="text" class="form-control" id="address" name="address" required>
            </div>
            <div class="form-group">
                <label for="phone_number">Số điện thoại</label>
                <input type="text" class="form-control" id="phone_number" name="phone_number" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Hoàn tất thanh toán</button>
        </form>
    </div>
    <?php require "../layout/footer.php"; ?>
</body>

</html>