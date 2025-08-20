<?php
session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php'); 
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Truy vấn số lượng đơn hàng
$sqlOrders = "SELECT COUNT(*) AS total_orders FROM orders"; 
$resultOrders = executeResult($sqlOrders, false);
$total_orders = $resultOrders[0]['total_orders'];

// Truy vấn số lượng người dùng
$sqlUsers = "SELECT COUNT(*) AS total_users FROM user"; 
$resultUsers = executeResult($sqlUsers, false);
$total_users = $resultUsers[0]['total_users'];

// Truy vấn số lượng danh mục
$sqlCategories = "SELECT COUNT(*) AS total_categories FROM category"; 
$resultCategories = executeResult($sqlCategories, false);
$total_categories = $resultCategories[0]['total_categories'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang quản trị</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    
    <!-- <link rel="stylesheet" href="style.css"> -->
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f6f9;
            color: #333;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #2f3542; /* Màu xám đậm */
            color: white;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 30px;
            color: #fff;
            font-weight: bold;
        }

        /* Menu */
        .menu {
            flex-grow: 1;
        }

        .menu ul {
            list-style-type: none;
            padding-left: 0;
        }

        .menu li {
            margin-bottom: 15px;
        }

        .menu a {
            color: #f1f1f1;
            font-size: 16px;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px;
            border-radius: 8px;
            transition: background-color 0.3s ease, padding-left 0.3s ease;
        }

        .menu a i {
            margin-right: 10px; /* Khoảng cách giữa icon và text */
        }

        .menu a:hover,
        .menu li.active a {
            background-color: #1e90ff; /* Màu xanh dương đậm */
            padding-left: 20px;
        }

        /* Thêm các icon cho các mục menu */
        .additional-menu {
            margin-top: 30px;
        }

        .additional-menu ul {
            list-style-type: none;
            padding-left: 0;
        }

        .additional-menu li {
            margin-bottom: 15px;
        }

        .additional-menu a {
            color: #f1f1f1;
            font-size: 14px;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 10px;
            border-radius: 8px;
            transition: background-color 0.3s ease, padding-left 0.3s ease;
        }

        .additional-menu a i {
            margin-right: 10px; /* Khoảng cách giữa icon và text */
        }

        .additional-menu a:hover,
        .additional-menu li.active a {
            background-color: #ff6347; /* Màu cam */
            padding-left: 20px;
        }

        /* Thẻ đăng xuất */
        .logout-btn {
            margin-top: 30px;
            text-align: center;
        }

        .logout-btn a {
            color: #fff;
            background-color: #ff4500; /* Màu cam đỏ */
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            transition: background-color 0.3s ease;
        }

        .logout-btn a i {
            margin-right: 10px; /* Khoảng cách giữa icon và text */
        }

        .logout-btn a:hover {
            background-color: #e63946; /* Màu đỏ */
        }

        /* Căn giữa nội dung khi gọi các file khác */
        .content {
            margin-left: 250px; /* Tạo khoảng cách từ sidebar */
            padding: 40px;
            flex-grow: 1;
            display: flex;
            justify-content: center; /* Căn giữa nội dung theo chiều ngang */
            align-items: center; /* Căn giữa theo chiều dọc */
        }

    </style>
</head>
<body>
<div class="sidebar">
    <h2>ADMIN</h2>
    <div class="menu">
        <ul>
            <li class="<?php echo ($page == 'dashboard') ? 'active' : ''; ?>"><a href="admin.php?page=dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li class="<?php echo ($page == 'category') ? 'active' : ''; ?>"><a href="category.php"><i class="fas fa-th-list"></i> Quản lý danh mục</a></li>
            <li class="<?php echo ($page == 'product') ? 'active' : ''; ?>"><a href="admin.php?page=product"><i class="fas fa-cogs"></i> Quản lý sản phẩm</a></li>
            <li class="<?php echo ($page == 'user') ? 'active' : ''; ?>"><a href="admin.php?page=user"><i class="fas fa-users"></i> Quản lý người dùng</a></li>
            <li class="<?php echo ($page == 'manage_orders') ? 'active' : ''; ?>"><a href="../admin/manage_orders.php"><i class="fas fa-box"></i> Quản lý đơn hàng</a></li>
            <li class="<?php echo ($page == 'contact') ? 'active' : ''; ?>"><a href="admin.php?page=contact"><i class="fas fa-comments"></i> Quản lý phản hồi</a></li>
            <li class="<?php echo ($page == 'revenue') ? 'active' : ''; ?>"><a href="admin.php?page=revenue"><i class="fas fa-chart-line"></i> Quản lý doanh thu</a></li>
            <!-- <li class="<?php echo ($page == 'manage_posts') ? 'active' : ''; ?>"><a href="admin.php?page=manage_posts"><i class="fas fa-newspaper"></i> Quản lý bài viết</a></li> -->
            
        </ul>
    </div>
            <div>
                
            </div>
    <!-- Các mục thêm -->
    <div class="additional-menu">
        <ul>
            <li class="<?php echo ($page == 'add_product') ? 'active' : ''; ?>"><a href="admin.php?page=add_product"><i class="fas fa-plus-circle"></i> Thêm sản phẩm</a></li>
            <li class="<?php echo ($page == 'manage_gallery') ? 'active' : ''; ?>"><a href="admin.php?page=manage_gallery"><i class="fas fa-image"></i> Quản lý hình ảnh</a></li>
            <li class="<?php echo ($page == 'add_user') ? 'active' : ''; ?>"><a href="admin.php?page=add_user"><i class="fas fa-user-plus"></i> Thêm người dùng</a></li>
        </ul>
    </div>

    <div class="logout-btn">
        <a href="../user/login.php"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
    </div>
</div>


<div class="content">
    <?php
    // Lấy giá trị của page từ URL, nếu không có, mặc định là 'dashboard'
    $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

    // Hiển thị nội dung tương ứng với trang
    switch($page) {
        case 'dashboard':
            include('dashboard.php');
            break;
        case 'category':
            include('category.php');
            break;
        case 'product':
            include('product_list.php');
            break;
        case 'user':
            include('user.php');
            break;
        case 'orders':
            include('manage_orders.php');
            break;
        case 'add_user':
            include('add_user.php');
            break;
        case 'manage_gallery':
            include('manage_gallery.php');
            break;
        case 'add_product':
            include('add_product.php');
            break;
        case 'contact':
            include('manege_contact.php');
            break;
        case 'revenue': // Quản lý doanh thu
            include('revenue.php');
            break;
        case 'manage_posts':
            include('manage_posts.php');
            break;
        default:
            include('dashboard.php');
            break;
    }
    ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Dữ liệu từ PHP
        var totalOrders = <?php echo $total_orders; ?>;
        var totalUsers = <?php echo $total_users; ?>;
        var totalCategories = <?php echo $total_categories; ?>;

        // Biểu đồ đơn hàng
        var ctx1 = document.getElementById('orderChart').getContext('2d');
        var orderChart = new Chart(ctx1, {
            type: 'pie',
            data: {
                labels: ['Đơn hàng', 'Khác'],
                datasets: [{
                    data: [totalOrders, 100 - totalOrders],
                    backgroundColor: ['#FF5733', '#ddd'],
                    hoverBackgroundColor: ['#FF4500', '#ccc']
                }]
            },
            options: {
                responsive: true,
                rotation: -0.5 * Math.PI,  
                cutoutPercentage: 40,  
                animation: {
                    animateScale: true,
                    animateRotate: true,
                },
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return tooltipItem.label + ": " + tooltipItem.raw + " đơn";
                            }
                        }
                    }
                }
            }
        });

        // Biểu đồ người dùng
        var ctx2 = document.getElementById('userChart').getContext('2d');
        var userChart = new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: ['Người dùng', 'Khác'],
                datasets: [{
                    data: [totalUsers, 100 - totalUsers],
                    backgroundColor: ['#33FF57', '#ddd'],
                    hoverBackgroundColor: ['#28a745', '#ccc']
                }]
            },
            options: {
                responsive: true,
                rotation: -0.5 * Math.PI,
                cutoutPercentage: 40,
                animation: {
                    animateScale: true,
                    animateRotate: true,
                },
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return tooltipItem.label + ": " + tooltipItem.raw + " người";
                            }
                        }
                    }
                }
            }
        });

        // Biểu đồ danh mục
        var ctx3 = document.getElementById('categoryChart').getContext('2d');
        var categoryChart = new Chart(ctx3, {
            type: 'pie',
            data: {
                labels: ['Danh mục', 'Khác'],
                datasets: [{
                    data: [totalCategories, 100 - totalCategories],
                    backgroundColor: ['#3357FF', '#ddd'],
                    hoverBackgroundColor: ['#007bff', '#ccc']
                }]
            },
            options: {
                responsive: true,
                rotation: -0.5 * Math.PI,
                cutoutPercentage: 40,
                animation: {
                    animateScale: true,
                    animateRotate: true,
                },
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return tooltipItem.label + ": " + tooltipItem.raw + " danh mục";
                            }
                        }
                    }
                }
            }
        });
    });
</script>
</body>
</html>
