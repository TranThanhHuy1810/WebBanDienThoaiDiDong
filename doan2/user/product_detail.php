<?php
session_start(); // Khởi động session
require_once('../database/config.php');
require_once('../database/dbhelper.php'); 
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect('localhost', 'root', '', 'webbanhang');
// Lấy ID của sản phẩm từ URL
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    // Nếu không có ID hợp lệ, chuyển hướng về trang chủ
    header('Location: ../doan2/index.php');
    exit();
}


// Thêm truy vấn để lấy hình ảnh từ bảng Galery
$sql_gallery = "SELECT * FROM Galery WHERE product_id = ?";
$stmt_gallery = $conn->prepare($sql_gallery);
$stmt_gallery->bind_param("i", $product_id);
$stmt_gallery->execute();
$result_gallery = $stmt_gallery->get_result();
$gallery_images = $result_gallery->fetch_all(MYSQLI_ASSOC); // Lấy danh sách hình ảnh



// Truy vấn chi tiết sản phẩm dựa trên product_id
$sql = "SELECT p.*, c.name as category_name 
        FROM product p 
        LEFT JOIN category c ON p.category_id = c.id 
        WHERE p.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc(); // Lấy chi tiết sản phẩm

if ($product == null) {
    // Nếu không tìm thấy sản phẩm, chuyển hướng về trang chủ
    header('Location: ../doan2/index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['title']); ?> - Chi tiết sản phẩm</title>
    <link rel="icon" href="https://tse4.mm.bing.net/th?id=OIP.6YStykgv_9Jxsx-OEWsm3wHaFb&pid=Api&P=0&h=180"
        type="image/x-icon">
    <link href="../style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
    .product-detail {
        margin-top: 30px;
    }

    .product-thumbnail {
        width: 100%;
        max-width: 400px;
        height: auto;
    }

    .product-info h1 {
        font-size: 24px;
        margin-bottom: 20px;
    }

    .product-info .price {
        color: #ff5722;
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .product-info .category,
    .product-info .description {
        margin-bottom: 10px;
        color: #fff;
    }

    .btn-buy {
        background-color: #28a745;
        color: #fff;
        margin-top: 20px;
    }

    .btn-buy:hover {
        background-color: #218838;
    }

    /* Style cho các hình ảnh con */
    .thumbnail-img {
        width: 80px;
        height: 80px;
        margin-right: 10px;
        cursor: pointer;
        border: 1px solid #ddd;
        transition: transform 0.3s ease;
    }

    .thumbnail-img:hover {
        transform: scale(1.1);
    }

    /* Phóng to hình ảnh chính */
    .zoom-container {
        position: relative;
        width: 100%;
        max-width: 600px;
        margin: 0 auto;
        overflow: hidden;
    }

    .zoom-container img {
        width: 100%;
        transition: transform 0.3s ease;
        cursor: pointer;
    }

    /* Phóng to khi người dùng click vào ảnh */
    .zoom-container.zoomed img {
        transform: scale(2);
        /* Tăng kích thước ảnh */
    }
    </style>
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


    /* .container {
        background-color: #ffffff !important;
        color: #ffffff;
    }

    #navbarNav {
        background-color: rgb(255, 255, 255);
    }

    .container {
        background-color: #ffffff !important;
        color: #000;
    } */
    </style>
</head>

<body>
    <?php
    require "../layout/header.php";
    ?>

    <!-- Phần hiển thị hình ảnh -->
    <div class="container product-detail" style="background-color: rgb(255, 255, 255) !important; color: #fff;">
        <div class="row">
            <!-- Ảnh sản phẩm -->
            <div class="col-md-6">
                <div id="productCarousel" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        <?php foreach ($gallery_images as $index => $image): ?>
                        <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                            <div class="zoom-container" id="zoomContainer">
                                <img src="<?php echo htmlspecialchars($image['thumbnail']); ?>" class="d-block w-100"
                                    alt="Gallery Image" id="mainImage" onclick="toggleZoom()">
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <a class="carousel-control-prev" href="#productCarousel" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#productCarousel" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>

                <!-- Thêm hình ảnh con dưới ảnh chính -->
                <div class="mt-3">
                    <div class="d-flex">
                        <?php foreach ($gallery_images as $image): ?>
                        <img src="<?php echo htmlspecialchars($image['thumbnail']); ?>" class="thumbnail-img"
                            alt="Gallery Image"
                            onclick="changeMainImage('<?php echo htmlspecialchars($image['thumbnail']); ?>')">
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Thông tin sản phẩm -->
            <div class="col-md-6" style="color: #000 !important;">
                <div class="product-info" style="color: #000 !important;">
                    <h1><?php echo htmlspecialchars($product['title']); ?></h1>
                    <p class="category">Danh mục: <?php echo htmlspecialchars($product['category_name']); ?></p>
                    <p class="price"><?php echo number_format($product['price'], 0, ',', '.'); ?> VND</p>
                    <p class="description" style="color: #000 !important;">
                        <?php echo htmlspecialchars($product['description']); ?></p>

                    <!-- Form thêm vào giỏ hàng -->
                    <form action="../user/add_to_cart.php" method="POST">
                        <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product['id']); ?>">
                        <input type="hidden" name="product_title"
                            value="<?php echo htmlspecialchars($product['title']); ?>">
                        <input type="hidden" name="product_price"
                            value="<?php echo htmlspecialchars($product['price']); ?>">
                        <input type="hidden" name="product_thumbnail"
                            value="<?php echo htmlspecialchars($product['thumbnail']); ?>">
                        <input type="number" name="quantity" value="1" min="1" required><br>
                        <button type="submit" class="btn btn-success btn-buy">Thêm vào giỏ hàng</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- Footer -->
    <?php
    require "../layout/footer.php";
    ?>



    <!-- JavaScript -->
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Hàm thay đổi ảnh chính khi người dùng click vào hình ảnh con
    function changeMainImage(imageSrc) {
        document.getElementById("mainImage").src = imageSrc;
    }

    // Hàm phóng to thu nhỏ hình ảnh khi click vào ảnh chính
    function toggleZoom() {
        var zoomContainer = document.getElementById("zoomContainer");
        zoomContainer.classList.toggle("zoomed");
    }
    </script>
</body>

</html>