<?php
// session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php'); 
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Lấy ngày hôm nay
$today = date('Y-m-d'); // Đảm bảo ngày định dạng đúng với dữ liệu (YYYY-MM-DD)

// Truy vấn doanh thu theo ngày, tháng, năm
$sqlRevenueDaily = "SELECT DATE(order_date) as day, SUM(total_money) as revenue FROM orders GROUP BY DATE(order_date) ORDER BY day DESC LIMIT 7";
$revenueDaily = executeResult($sqlRevenueDaily);

$sqlRevenueMonthly = "SELECT MONTH(order_date) as month, SUM(total_money) as revenue FROM orders GROUP BY MONTH(order_date) ORDER BY month DESC LIMIT 12";
$revenueMonthly = executeResult($sqlRevenueMonthly);

$sqlRevenueYearly = "SELECT YEAR(order_date) as year, SUM(total_money) as revenue FROM orders GROUP BY YEAR(order_date) ORDER BY year DESC LIMIT 5";
$revenueYearly = executeResult($sqlRevenueYearly);

// Lọc doanh thu của ngày hôm nay
$todayRevenue = array_filter($revenueDaily, function($item) use ($today) {
    return $item['day'] == $today;
});

// Tính tổng doanh thu hôm nay
$totalRevenueToday = array_sum(array_column($todayRevenue, 'revenue'));

// Tính tổng doanh thu trong tháng này
$currentMonth = date('m');
$currentYear = date('Y');
$monthRevenue = array_filter($revenueMonthly, function($item) use ($currentMonth, $currentYear) {
    return $item['month'] == $currentMonth;
});
$totalRevenueMonth = array_sum(array_column($monthRevenue, 'revenue'));

// Tính tổng doanh thu trong năm nay
$yearRevenue = array_filter($revenueYearly, function($item) use ($currentYear) {
    return $item['year'] == $currentYear;
});
$totalRevenueYear = array_sum(array_column($yearRevenue, 'revenue'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thống kê doanh thu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            display: flex;
            justify-content: space-between; /* Để căn trái phải */
        }

        .content {
            margin-left: 150px; /* Giảm khoảng cách bên trái */
            margin-right: 20px; /* Giảm khoảng cách bên phải */
            padding: 40px;
            flex-grow: 1; /* Đảm bảo nội dung chiếm không gian còn lại */
        }

        .card {
            width: 100%;
            max-width: 1500px; /* Điều chỉnh kích thước tối đa của các thẻ để chúng rộng hơn */
            margin: 20px 0 ;  /* Để tạo khoảng cách giữa các thẻ */
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .card-header {
            background-color: #007bff;
            color: #fff;
            font-size: 20px;
            text-align: center;
            padding: 15px;
            border-radius: 8px 8px 0 0;
        }

        .card-body {
            display: flex;
            justify-content: center; /* Căn giữa nội dung trong card */
            padding: 20px;  /* Thêm khoảng đệm cho thẻ */
        }

        canvas {
            width: 100% !important;
            height: 500px !important;  /* Tăng chiều cao của biểu đồ */
        }

        .revenue-summary {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }

        .revenue-summary .revenue-item {
            width: 100%;
            max-width: 350px; /* Mở rộng kích thước các phần tử tóm tắt doanh thu */
        }

        .revenue-summary .revenue-item h5 {
            font-size: 18px;
        }

        .revenue-summary .revenue-item span {
            font-size: 22px;
            font-weight: bold;
            color: #007bff;
        }

        .container {
            display: flex;
            justify-content: center; /* Căn giữa theo chiều ngang */
            align-items: center;     /* Căn giữa theo chiều dọc */
            flex-direction: column;
            max-width: 1200px; /* Mở rộng không gian chứa */
            margin: 0 auto;
        }
    </style>
</head>
<body>
<div class="content">
    <div class="container">
        <!-- Thống kê doanh thu theo ngày -->
        <div class="card">
            <div class="card-header">Doanh thu theo ngày</div>
            <div class="card-body">
                <canvas id="revenueDailyChart"></canvas>
            </div>
        </div>

        <!-- Thống kê doanh thu theo tháng -->
        <div class="card">
            <div class="card-header">Doanh thu theo tháng</div>
            <div class="card-body">
                <canvas id="revenueMonthlyChart"></canvas>
            </div>
        </div>

        <!-- Thống kê doanh thu theo năm -->
        <div class="card">
            <div class="card-header">Doanh thu theo năm</div>
            <div class="card-body">
                <canvas id="revenueYearlyChart"></canvas>
            </div>
        </div>

        <!-- Tóm tắt doanh thu -->
        <div class="revenue-summary row">
            <div class="col-md-4 revenue-item">
                <h5>Doanh thu tháng này:</h5>
                <span><?php echo number_format($totalRevenueMonth, 0, ',', '.') . " VND"; ?></span>
            </div>
            <div class="col-md-4 revenue-item">
                <h5>Doanh thu năm nay:</h5>
                <span><?php echo number_format($totalRevenueYear, 0, ',', '.') . " VND"; ?></span>
            </div>
            <div class="col-md-4 revenue-item">
                <h5>Doanh thu hôm nay:</h5>
                <span><?php echo number_format($totalRevenueToday, 0, ',', '.') . " VND"; ?></span>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var revenueDaily = <?php echo json_encode($revenueDaily); ?>;
        var revenueMonthly = <?php echo json_encode($revenueMonthly); ?>;
        var revenueYearly = <?php echo json_encode($revenueYearly); ?>;

        // Biểu đồ doanh thu theo ngày
        var ctxDaily = document.getElementById('revenueDailyChart').getContext('2d');
        var dailyChart = new Chart(ctxDaily, {
            type: 'bar',
            data: {
                labels: revenueDaily.map(item => item.day),
                datasets: [{
                    label: 'Doanh thu (VND)',
                    data: revenueDaily.map(item => item.revenue),
                    backgroundColor: '#007bff',
                    borderColor: '#0056b3',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    x: {
                        beginAtZero: true
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) { return value.toLocaleString(); }
                        }
                    }
                }
            }
        });

        // Biểu đồ doanh thu theo tháng
        var ctxMonthly = document.getElementById('revenueMonthlyChart').getContext('2d');
        var monthlyChart = new Chart(ctxMonthly, {
            type: 'bar',
            data: {
                labels: revenueMonthly.map(item => 'Tháng ' + item.month),
                datasets: [{
                    label: 'Doanh thu (VND)',
                    data: revenueMonthly.map(item => item.revenue),
                    backgroundColor: '#28a745',
                    borderColor: '#218838',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    x: {
                        beginAtZero: true
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) { return value.toLocaleString(); }
                        }
                    }
                }
            }
        });

        // Biểu đồ doanh thu theo năm
        var ctxYearly = document.getElementById('revenueYearlyChart').getContext('2d');
        var yearlyChart = new Chart(ctxYearly, {
            type: 'bar',
            data: {
                labels: revenueYearly.map(item => item.year),
                datasets: [{
                    label: 'Doanh thu (VND)',
                    data: revenueYearly.map(item => item.revenue),
                    backgroundColor: '#ffc107',
                    borderColor: '#e0a800',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    x: {
                        beginAtZero: true
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) { return value.toLocaleString(); }
                        }
                    }
                }
            }
        });
    });
</script>

</body>
</html>
