<?php
// session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php'); 
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Truy vấn số lượng đơn hàng theo trạng thái
$sqlOrders = "SELECT 
                SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS processing,
                SUM(CASE WHEN status = 'Shipping' THEN 1 ELSE 0 END) AS completed,
                SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) AS pending,
                SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END) AS cancelled
              FROM orders";
$resultOrders = executeResult($sqlOrders, false);
$orders = $resultOrders ? $resultOrders[0] : null;

// Truy vấn số lượng người dùng
$sqlUsers = "SELECT COUNT(*) AS total_users FROM user"; 
$resultUsers = executeResult($sqlUsers, false);
$total_users = $resultUsers ? $resultUsers[0]['total_users'] : 0;

// Truy vấn số lượng danh mục
$sqlCategories = "SELECT COUNT(*) AS total_categories FROM category"; 
$resultCategories = executeResult($sqlCategories, false);
$total_categories = $resultCategories ? $resultCategories[0]['total_categories'] : 0;

// Truy vấn sản phẩm bán chạy
$sqlBestSellers = "SELECT order_details.product_id, SUM(order_details.num) AS total_sold, SUM(order_details.num * product.price) AS total_money
                   FROM order_details
                   JOIN product ON order_details.product_id = product.id
                   GROUP BY order_details.product_id
                   ORDER BY total_money DESC
                   ";  // Chỉ lấy 5 sản phẩm bán chạy nhất
$resultBestSellers = executeResult($sqlBestSellers);
$bestSellers = [];
$productNames = [];
foreach ($resultBestSellers as $product) {
    $bestSellers[] = $product['total_sold'];  // Lưu số lượng bán được
    // Lấy tên sản phẩm
    $sqlProductName = "SELECT title FROM product WHERE id = " . $product['product_id'];
    $productResult = executeResult($sqlProductName);
    $productNames[] = $productResult ? $productResult[0]['title'] : 'Sản phẩm không tên'; // Lưu tên sản phẩm
}

// Truy vấn sản phẩm không bán chạy
$sqlWorstSellers = "SELECT order_details.product_id, SUM(order_details.num) AS total_sold, SUM(order_details.num * product.price) AS total_money
                   FROM order_details
                   JOIN product ON order_details.product_id = product.id
                   GROUP BY order_details.product_id
                   ORDER BY total_money ASC
                   LIMIT 5";  // Chỉ lấy 5 sản phẩm ít bán nhất theo doanh thu

$resultWorstSellers = executeResult($sqlWorstSellers);
$worstSellers = [];
$worstProductNames = [];
foreach ($resultWorstSellers as $product) {
    $worstSellers[] = 0;  // Số lượng bán được là 0
    // Lấy tên sản phẩm không bán chạy
    $sqlProductName = "SELECT title FROM product WHERE id = " . $product['product_id'];
    $productResult = executeResult($sqlProductName);
    $worstProductNames[] = $productResult ? $productResult[0]['title'] : 'Sản phẩm không tên'; // Lưu tên sản phẩm không bán chạy
}
?>

<div class="container mt-5">
    <h3 class="text-center">Thống kê</h3>
    <div class="row">
        <!-- Biểu đồ tròn: Số lượng người dùng -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-light">
                <div class="card-header text-center bg-primary text-white">Số lượng người dùng</div>
                <div class="card-body">
                    <canvas id="usersChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Biểu đồ tròn: Đơn hàng theo trạng thái -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-light">
                <div class="card-header text-center bg-success text-white">Đơn hàng theo trạng thái</div>
                <div class="card-body">
                    <canvas id="ordersChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Biểu đồ tròn: Số lượng danh mục -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-light">
                <div class="card-header text-center bg-warning text-dark">Số lượng danh mục</div>
                <div class="card-body">
                    <canvas id="categoriesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Biểu đồ sản phẩm bán chạy -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-light">
                <div class="card-header text-center bg-info text-white">Sản phẩm bán chạy</div>
                <div class="card-body">
                    <canvas id="bestSellersChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Biểu đồ sản phẩm không bán chạy -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-light">
                <div class="card-header text-center bg-danger text-white">Sản phẩm không bán chạy</div>
                <div class="card-body">
                    <canvas id="worstSellersChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Thêm script cho biểu đồ -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Dữ liệu từ PHP
        var total_users = <?php echo json_encode($total_users); ?>;
        var total_categories = <?php echo json_encode($total_categories); ?>;
        var orders = <?php echo json_encode($orders); ?>;
        var bestSellers = <?php echo json_encode($bestSellers); ?>;
        var worstSellers = <?php echo json_encode($worstSellers); ?>;
        var productNames = <?php echo json_encode($productNames); ?>;
        var worstProductNames = <?php echo json_encode($worstProductNames); ?>;

        // Biểu đồ tròn: Số lượng người dùng
        var ctx1 = document.getElementById('usersChart').getContext('2d');
        new Chart(ctx1, {
            type: 'pie',
            data: {
                labels: ['Người dùng'],
                datasets: [{
                    data: [total_users],
                    backgroundColor: ['#4e73df'],
                    hoverBackgroundColor: ['#2e59d9']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        backgroundColor: '#f8f9fc',
                        bodyColor: '#2c3e50',
                    }
                }
            }
        });

        // Biểu đồ tròn: Đơn hàng theo trạng thái
        var ctx2 = document.getElementById('ordersChart').getContext('2d');
        new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: ['Đang giao', 'Hoàn thành', 'Chờ xử lý', 'Đã hủy'],
                datasets: [{
                    data: [
                        orders.processing || 0,
                        orders.completed || 0,
                        orders.pending || 0,
                        orders.cancelled || 0
                    ],
                    backgroundColor: ['#33FF57', '#28a745', '#FFEB3B', '#FF5733'],
                    hoverBackgroundColor: ['#28a745', '#33FF57', '#FF5733', '#FF4500']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        backgroundColor: '#f8f9fc',
                        bodyColor: '#2c3e50',
                    }
                }
            }
        });

        // Biểu đồ tròn: Số lượng danh mục
        var ctx3 = document.getElementById('categoriesChart').getContext('2d');
        new Chart(ctx3, {
            type: 'pie',
            data: {
                labels: ['Danh mục'],
                datasets: [{
                    data: [total_categories],
                    backgroundColor: ['#f39c12'],
                    hoverBackgroundColor: ['#e67e22']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        backgroundColor: '#f8f9fc',
                        bodyColor: '#2c3e50',
                    }
                }
            }
        });

        // Biểu đồ sản phẩm bán chạy
        var ctx4 = document.getElementById('bestSellersChart').getContext('2d');
        new Chart(ctx4, {
            type: 'bar',
            data: {
                labels: productNames, // Tên sản phẩm bán chạy
                datasets: [{
                    label: 'Sản phẩm bán chạy',
                    data: bestSellers,  // Số lượng bán được của từng sản phẩm
                    backgroundColor: '#33FF57',
                    hoverBackgroundColor: '#28a745'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    x: { 
                        beginAtZero: true 
                    }
                }
            }
        });

        // Biểu đồ sản phẩm không bán chạy
        var ctx5 = document.getElementById('worstSellersChart').getContext('2d');
        new Chart(ctx5, {
            type: 'bar',
            data: {
                labels: worstProductNames, // Tên sản phẩm không bán chạy
                datasets: [{
                    label: 'Sản phẩm không bán chạy',
                    data: worstSellers,  // Số lượng bán được của từng sản phẩm không bán
                    backgroundColor: '#FF5733',
                    hoverBackgroundColor: '#FF4500'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    x: { 
                        beginAtZero: true 
                    }
                }
            }
        });
    });
</script>

<!-- Thêm các script bổ sung cho Bootstrap nếu cần -->
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
