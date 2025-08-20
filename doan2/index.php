<?php
session_start(); // Khởi động session
require_once('../doan2/database/config.php');
require_once('../doan2/database/dbhelper.php'); 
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

// Lấy phương thức sắp xếp (tăng dần hoặc giảm dần)
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';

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

// Thêm phần sắp xếp giá nếu có
if ($sort === 'asc') {
    $sql .= " ORDER BY p.price ASC";  // Sắp xếp giá tăng dần
} elseif ($sort === 'desc') {
    $sql .= " ORDER BY p.price DESC"; // Sắp xếp giá giảm dần
}

// Thêm phân trang
$sql .= " LIMIT ? OFFSET ?";
$params[] = $items_per_page;
$params[] = $offset;

// Chuẩn bị câu lệnh SQL
$stmt = $conn->prepare($sql);

// Xây dựng chuỗi kiểu tham số phù hợp cho câu lệnh SQL
$param_types = str_repeat('s', count($params) - 2);  // Tính toán số lượng tham số kiểu 's' cho điều kiện tìm kiếm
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

    <style>
    #navbarNav {
        background-color: #ffffff;
        color: #000;
    }

    body {
        background-color: #ffffff;
        color: #000;
    }



    .product-item {
        height: 100px;
    }



    /* .row {
        height: 1300px;
    } */

    /* .carousel {
        background-color: rgb(202, 39, 39);
    } */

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

    .arousel-indicators {
        background-color: #0056b3;
    }

    /* .row {
        background-color: rgb(255, 255, 255) !important;
        color: #000 !important;
    } */
    h5 {
        color: #fff !important;
    }
    </style>
</head>

<body class="test">
    <div class="my-container">

        <!-- Phần Header -->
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
                    <a href="../doan2/index.php">
                        <img src="https://tse4.mm.bing.net/th?id=OIP.PJIxTZIq3o3T1LYNObJZNwHaDR&pid=Api&P=0&h=180"
                            alt="Flatstore Logo" class="logo">
                    </a>
                </div>

                <!-- Thanh tìm kiếm -->
                <div class="search-bar">
                    <form action="" method="GET">
                        <input type="text" name="query" placeholder="Tìm kiếm điện thoại...">
                        <button type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>

                <!-- Biểu tượng người dùng và giỏ hàng -->
                <div class="user-cart-icons d-flex align-items-center">
                    <?php if (isset($_SESSION['full_name'])): ?>
                    <a href="../doan2/user/user_profile.php" class="nav-link">
                        <i class="fas fa-user"></i> <?php echo $_SESSION['full_name']; ?>
                    </a>
                    <a href="../doan2/user/logout.php" class="nav-link ml-3"><i class="fas fa-sign-out-alt"></i> Đăng
                        xuất</a>
                    <?php else: ?>
                    <a href="../doan2/user/login.php" class="nav-link"><i class="fas fa-user"></i> Đăng nhập</a>
                    <?php endif; ?>
                    <a href="../doan2/user/cart.php" class="nav-link ml-3"><i class="fas fa-shopping-cart"></i></a>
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
                                <a class="nav-link" href="../doan2/index.php">TRANG CHỦ</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    DANH MỤC
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <?php foreach ($categories as $category): ?>
                                    <a class="dropdown-item"
                                        href="../doan2/index.php?category_id=<?php echo $category['id']; ?>">
                                        <?php echo $category['name']; ?>
                                    </a>
                                    <?php endforeach; ?>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="index.php">Xem tất cả sản phẩm</a>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="../doan2/user/post.php">BÀI VIẾT</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="../doan2/user/about.php">GIỚI THIỆU</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="../doan2/user/contact.php">LIÊN HỆ</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <!-- Banner Carousel -->
            <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                    <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                </ol>
                <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img class="d-block w-100"
                                src="https://cdn2.fptshop.com.vn/unsafe/1920x0/filters:quality(100)/desk_header_9e4a8be977.png"
                                alt="Slide 1">
                        </div>
                        <div class="carousel-item">
                            <img class="d-block w-100"
                                src="https://cdn2.fptshop.com.vn/unsafe/1920x0/filters:quality(100)/desk_header_2ea6c5b3b2.png"
                                alt="Slide 2">
                        </div>
                        <!-- <div class="carousel-item">
            <img class="d-block w-100" src="https://via.placeholder.com/1200x400?text=Slide+3" alt="Slide 3">
        </div> -->

                        <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button"
                            data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="carousel-control-next" href="#carouselExampleIndicators" role="button"
                            data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                        </a>
                    </div></br></br>

                    <div class="container" style="background-color: rgb(255, 255, 255) !important;">
                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <form method="GET" class="d-flex justify-content-end">
                                    <label for="sort" class="mr-2">Sắp xếp theo:</label>
                                    <select name="sort" id="sort" class="form-control w-auto"
                                        onchange="this.form.submit()">
                                        <option value="">Chọn sắp xếp</option>
                                        <option value="asc"
                                            <?php echo isset($_GET['sort']) && $_GET['sort'] == 'asc' ? 'selected' : ''; ?>>
                                            Giá: Thấp đến cao</option>
                                        <option value="desc"
                                            <?php echo isset($_GET['sort']) && $_GET['sort'] == 'desc' ? 'selected' : ''; ?>>
                                            Giá: Cao đến thấp</option>
                                    </select>
                                </form>
                            </div>
                        </div>

                        <div class="row">
                            <?php foreach ($products as $product) { ?>
                            <div class="col-md-3 col-sm-6 mb-4">
                                <div class="product-item card shadow-sm border-0" style="height: 530px;">
                                    <div class="product-img">
                                        <img src="<?php echo $product['thumbnail']; ?>" class="card-img-top"
                                            alt="<?php echo $product['title']; ?>">
                                    </div>
                                    <div class="card-body text-center">
                                        <h5 class="card-title"><?php echo $product['title']; ?></h5>
                                        <p class="text-muted">Danh mục: <?php echo $product['category_name']; ?></p>
                                        <p class="price text-danger fw-bold">Giá:
                                            <?php echo number_format($product['price'], 0, ',', '.'); ?> VND</p>
                                        <form action="../doan2/user/add_to_cart.php" method="POST">
                                            <input type="hidden" name="product_id"
                                                value="<?php echo $product['id']; ?>">
                                            <input type="hidden" name="product_title"
                                                value="<?php echo $product['title']; ?>">
                                            <input type="hidden" name="product_price"
                                                value="<?php echo $product['price']; ?>">
                                            <input type="hidden" name="product_thumbnail"
                                                value="<?php echo $product['thumbnail']; ?>">
                                            <input type="number" name="quantity" value="1" min="1"
                                                class="form-control mb-2" required>
                                            <button type="submit" class="btn btn-success btn-block">Thêm vào giỏ hàng <i
                                                    class="fas fa-shopping-cart"></i></button>
                                        </form>
                                        <a href="../doan2/user/product_detail.php?id=<?php echo $product['id']; ?>"
                                            class="btn btn-primary mt-2 btn-block">Xem chi tiết</a>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="pagination d-flex justify-content-center mt-4">
                        <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>" class="btn btn-outline-primary me-2">Trước</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>"
                            class="btn btn-outline-primary me-2 <?php echo ($i == $page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?>" class="btn btn-outline-primary">Sau</a>
                        <?php endif; ?>
                    </div>

                    <!-- Footer -->
                    <?php
    require "layout/footer.php";
    ?>

                    <!-- JavaScript -->
                    <script>
                    $(document).ready(function() {
                        // Chắc chắn dropdown được khởi tạo đúng cách
                        $('.dropdown-toggle').dropdown();
                    });
                    </script>
                    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
                        rel="stylesheet">
                    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
                    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
                    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
                    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
                </div>
</body>

</html>