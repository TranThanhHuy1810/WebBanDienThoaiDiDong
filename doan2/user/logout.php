<?php
session_start();
session_destroy();
// Chuyển hướng về trang đăng nhập hoặc trang chủ
header('Location: ../user/login.php');
exit();
?>
