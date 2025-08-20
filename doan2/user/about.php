<?php
session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Về Chúng Tôi</title>
    <link href="../style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <style>
    body {
        font-family: 'Roboto', sans-serif;
        background-color: #f0f2f5;
        color: #333;
    }

    .about-container {
        margin: 0 auto;
        max-width: 1200px;
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .about-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .about-header h1 {
        font-size: 40px;
        font-weight: bold;
        color: #007bff;
    }

    .about-header p {
        font-size: 18px;
        color: #666;
    }

    .about-section {
        margin-top: 30px;
    }

    .about-section img {
        width: 100%;
        border-radius: 15px;
        margin-bottom: 20px;
    }

    .about-section-title {
        font-size: 28px;
        font-weight: bold;
        color: #007bff;
        margin-bottom: 15px;
    }

    .about-content {
        line-height: 1.8;
        font-size: 18px;
        color: #555;
    }

    .about-list {
        list-style-type: none;
        padding: 0;
    }

    .about-list li {
        margin-bottom: 10px;
        position: relative;
        padding-left: 30px;
    }

    .about-list li::before {
        content: '✔';
        position: absolute;
        left: 0;
        color: #007bff;
        font-size: 20px;
    }

    .about-footer {
        margin-top: 40px;
        text-align: center;
    }

    .about-footer a {
        color: #007bff;
        font-weight: bold;
        text-decoration: none;
        padding: 10px 20px;
        border: 2px solid #007bff;
        border-radius: 50px;
        transition: all 0.3s ease-in-out;
    }

    .about-footer a:hover {
        background: #007bff;
        color: white;
    }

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
    color: #000;
} */
    </style>
</head>

<body>
    <?php require "../layout/header.php"; ?>
    <div class="container py-5" style="background-color: rgb(255, 255, 255) !important;">
        <div class="about-container">
            <div class="about-header">
                <h1>Về Chúng Tôi</h1>
                <p>Cùng khám phá sứ mệnh, giá trị và câu chuyện của chúng tôi!</p>
            </div>
            <div class="about-section">
                <div class="about-section-title">Sứ Mệnh Của Chúng Tôi</div>
                <div class="about-content">
                    <p>Chúng tôi hướng đến việc tạo ra một nền tảng mua sắm hiện đại, tiện ích và đáng tin cậy. Với cam
                        kết mang lại <strong>sản phẩm chất lượng cao</strong> cùng dịch vụ vượt trội, chúng tôi luôn
                        đồng hành cùng khách hàng trong hành trình chinh phục công nghệ.</p>
                    <img src="https://lh7-rt.googleusercontent.com/docsz/AD_4nXc8uSiRVog3VWXIaIKEIhzK-_tORE7McviucZeETKYmGHKlh8PZuowstWvs4J0MbT-rfPZU3hdL2zl4i16mwLa_lw5E7WgEjUAEc72gY37weIEUb6KLL3nndW-wO2Kw4dJIbTQNWWgAAqkyv1Z9G5SAU74?key=4sKsXqO6pa1ByxNZvU2utA"
                        alt="Sứ Mệnh Của Chúng Tôi">
                </div>
            </div>
            <div class="about-section">
                <div class="about-section-title">Tầm Nhìn</div>
                <div class="about-content">
                    <p>Chúng tôi không chỉ là một cửa hàng điện thoại mà còn là người bạn đồng hành đáng tin cậy trong
                        cuộc sống công nghệ số. Định hướng của chúng tôi là trở thành một <strong>hệ sinh thái công
                            nghệ</strong>, nơi mọi người tìm thấy sản phẩm, dịch vụ và cộng đồng đáng tin cậy.</p>
                </div>
            </div>
            <div class="about-section">
                <div class="about-section-title">Chúng Tôi Cung Cấp</div>
                <ul class="about-list">
                    <li>Các dòng điện thoại thông minh từ Apple, Samsung, Xiaomi, Oppo...</li>
                    <li>Phụ kiện chất lượng cao: tai nghe, ốp lưng, sạc nhanh...</li>
                    <li>Dịch vụ bảo hành, sửa chữa uy tín và nhanh chóng.</li>
                </ul>
                <img src="https://lh7-rt.googleusercontent.com/docsz/AD_4nXfmQ_hOMBmiaOG6kG0QUaHXy_Zuxz9g0FheGL-PiJjuXlMLMf9KeUOaJkkj_wHyd0vNxUNYBgkwxXwLL5VOZKckfcAcnXFp1hOhKA2JYXXOrO5JQCmgXL-b78o8JU4rNa5Ygk1Tn22oCS3KpoypaFtR_00p?key=4sKsXqO6pa1ByxNZvU2utA"
                    alt="Sản Phẩm">
            </div>
            <div class="about-section">
                <div class="about-section-title">Giá Trị Cốt Lõi</div>
                <div class="about-content">
                    <p>Chúng tôi luôn đặt <strong>khách hàng làm trung tâm</strong>, đảm bảo mọi trải nghiệm mua sắm đều
                        hài lòng và đáng nhớ. Chúng tôi cam kết:</p>
                    <ul class="about-list">
                        <li>Cung cấp sản phẩm chính hãng, giá cả minh bạch.</li>
                        <li>Đổi trả dễ dàng trong vòng 7 ngày.</li>
                        <li>Dịch vụ hỗ trợ 24/7 với đội ngũ chuyên nghiệp.</li>
                    </ul>
                </div>
            </div>
            <div class="about-footer">
                <a href="../index.php">Quay Về Trang Chủ</a>
            </div>
        </div>
    </div>
    <?php require "../layout/footer.php"; ?>
</body>

</html>