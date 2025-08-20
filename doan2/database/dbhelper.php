<?php
require_once('config.php');

function execute($sql) {
    $conn = mysqli_connect('localhost', 'root', '', 'webbanhang');
    mysqli_set_charset($conn, 'utf8'); // Đặt charset
    mysqli_query($conn, $sql); // Thêm dấu chấm phẩy ở đây
    mysqli_close($conn); // Đóng kết nối
}

function executeResult($sql, $isSingle = false) {
    $data = null;

    // Kết nối đến cơ sở dữ liệu
    $conn = mysqli_connect('localhost', 'root', '', 'webbanhang');
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Đặt charset
    mysqli_set_charset($conn, 'utf8');

    // Thực hiện truy vấn
    $resultset = mysqli_query($conn, $sql);
    if (!$resultset) {
        die("Query failed: " . mysqli_error($conn)); // Kiểm tra lỗi truy vấn
    }

    if ($isSingle) {
        $data = mysqli_fetch_assoc($resultset); // Sử dụng fetch_assoc để lấy mảng kết hợp
    } else {
        $data = [];
        while ($row = mysqli_fetch_assoc($resultset)) { // Sử dụng fetch_assoc
            $data[] = $row; // Thêm vào mảng
        }
    }

    // Đóng kết nối
    mysqli_close($conn); // Đảm bảo tên hàm đúng là mysqli_close

    return $data;
}

function executeSingleResult($sql) {
    // Thiết lập kết nối với cơ sở dữ liệu
    $conn = new mysqli('localhost', 'root', '', 'webbanhang');

    // Kiểm tra kết nối
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Thực hiện truy vấn
    $result = $conn->query($sql);
    $row = null;

    // Lấy kết quả
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
    }

    // Đóng kết nối
    $conn->close();
    
    return $row;
}


function executePreparedQuery($sql, $params = [], $single = false) { global $conn; // Assuming $conn is your mysqli connection 
    $stmt = $conn->prepare($sql); if ($params) { $types = ''; foreach ($params as $param) { if (is_int($param)) { $types .= 'i'; } elseif (is_double($param)) { $types .= 'd'; } else { $types .= 's'; } } $stmt->bind_param($types, ...$params); } if (!$stmt->execute()) { error_log("Query execution failed: " . $stmt->error); return false; } $result = $stmt->get_result(); if ($single) { return $result ? $result->fetch_assoc() : null; } return $result ? $result->fetch_all(MYSQLI_ASSOC) : []; }

?>
