<?php
// Xử lý đăng xuất tài khoản
session_start();
session_destroy();
header("Location: dangnhap.php");
?>
