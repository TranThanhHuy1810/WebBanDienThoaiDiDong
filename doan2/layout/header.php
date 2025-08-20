<?php

require_once('../database/config.php');
require_once('../database/dbhelper.php'); 
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect('localhost', 'root', '', 'webbanhang'); // Mở kết nối cơ sở dữ liệu

// Lấy tất cả danh mục sản phẩm
$sql_categories = "SELECT * FROM category";
$categories = executeResult($sql_categories);

// Lấy category_id từ URL nếu có
$category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
$items_per_page = 8;

// Lấy trang hiện tại từ URL, mặc định là trang 1
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// Tính toán OFFSET (vị trí bắt đầu của dữ liệu)
$offset = ($page - 1) * $items_per_page;

// Lấy từ khóa tìm kiếm (nếu có)
$query = isset($_GET['query']) ? trim($_GET['query']) : '';

// Tạo truy vấn SQL với tìm kiếm và phân trang
$sql = "SELECT p.id, p.title, p.price, p.thumbnail, c.name as category_name 
        FROM product p
        LEFT JOIN category c ON p.category_id = c.id";

// Thêm điều kiện tìm kiếm nếu có
$params = [];
if (!empty($query)) {
    $sql .= " WHERE p.title LIKE ?";
    $params[] = '%' . $query . '%';
}

// Thêm điều kiện lọc theo category_id nếu có
if ($category_id > 0) {
    if (empty($params)) {
        $sql .= " WHERE p.category_id = ?";
    } else {
        $sql .= " AND p.category_id = ?";
    }
    $params[] = $category_id;
}

// Thêm phân trang
$sql .= " LIMIT ? OFFSET ?";
$params[] = $items_per_page;
$params[] = $offset;

// Chuẩn bị câu lệnh SQL
$stmt = $conn->prepare($sql);

// Xây dựng chuỗi kiểu tham số phù hợp cho câu lệnh SQL
$param_types = str_repeat('s', count($params) - 2);  // Tính toán số lượng tham số kiểu 's'
$param_types .= str_repeat('i', 2);  // Hai tham số kiểu 'i' cho LIMIT và OFFSET

$stmt->bind_param($param_types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$products = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Lấy tổng số sản phẩm (để tính số trang)
$sql_count = "SELECT COUNT(*) as total FROM product";
if (!empty($query)) {
    $sql_count .= " WHERE title LIKE ?";
    $stmt_count = $conn->prepare($sql_count);
    $stmt_count->bind_param('s', $params[0]);  // Sử dụng tham số tìm kiếm
    $stmt_count->execute();
    $result_count = $stmt_count->get_result();
    $total_products = $result_count->fetch_assoc()['total'];
    $stmt_count->close();
} else {
    // Nếu không có tìm kiếm, lấy tổng số sản phẩm trong toàn bộ bảng
    $result_count = $conn->query($sql_count);
    $total_products = $result_count->fetch_assoc()['total'];
}

// Tính toán số trang
$total_pages = ceil($total_products / $items_per_page);

// Truy vấn danh mục sản phẩm
$sql_categories = "SELECT * FROM category";
$categories = $conn->query($sql_categories)->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FPTShop</title>
    <link rel="icon" href="https://tse4.mm.bing.net/th?id=OIP.6YStykgv_9Jxsx-OEWsm3wHaFb&pid=Api&P=0&h=180"
        type="image/x-icon">
    <link href="../doan2/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</head>

<body>
    <div class="top-bar">
        <div class="container" style="background-color: rgb(255, 255, 255) !important; color: #000;">

            <div>
                <span>08:00 - 17:00</span>
                <span>|</span>
                <span>0123456789</span>
            </div>


            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-tiktok"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>

    <div class="header">
        <div class="container d-flex justify-content-between align-items-center"
            style="background-color: rgb(255, 255, 255) !important;">
            <!-- Logo -->
            <div>
                <a href="../index.php">
                    <img src="https://tse4.mm.bing.net/th?id=OIP.PJIxTZIq3o3T1LYNObJZNwHaDR&pid=Api&P=0&h=180"
                        alt="Flatstore Logo" class="logo">
                </a>
            </div>

            <!-- Thanh tìm kiếm -->
            <div class="search-bar">
                <form action="../index.php?query=?" method="GET">
                    <input type="text" name="query" placeholder="Tìm kiếm điện thoại...">
                    <button type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>

            <!-- Biểu tượng người dùng và giỏ hàng -->
            <div class="user-cart-icons d-flex align-items-center">
                <?php if (isset($_SESSION['full_name'])): ?>
                <a href="../user/user_profile.php" class="nav-link">
                    <i class="fas fa-user"></i> <?php echo $_SESSION['full_name']; ?>
                </a>
                <a href="../user/logout.php" class="nav-link ml-3"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
                <?php else: ?>
                <a href="../user/login.php" class="nav-link"><i class="fas fa-user"></i> Đăng nhập</a>
                <?php endif; ?>
                <a href="../user/cart.php" class="nav-link ml-3"><i class="fas fa-shopping-cart"></i></a>
            </div>
        </div>

        <!-- Menu điều hướng (Di chuyển vào đây) -->
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container" style="background-color: rgb(255, 255, 255) !important;">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item active">
                            <a class="nav-link" href="../index.php">TRANG CHỦ</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                DANH MỤC
                            </a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <?php foreach ($categories as $category): ?>
                                <a class="dropdown-item" href="../index.php?category_id=<?php echo $category['id']; ?>">
                                    <?php echo $category['name']; ?>
                                </a>
                                <?php endforeach; ?>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="../index.php">Xem tất cả sản phẩm</a>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../user/post.php">BÀI VIẾT</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../user/about.php">GIỚI THIỆU</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../user/contact.php">LIÊN HỆ</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>

</body>

</html>