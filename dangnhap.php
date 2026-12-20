<?php
ob_start();
session_start();
include 'connect.php';

if (isset($_SESSION['dangnhap']) && $_SESSION['dangnhap'] == "thanhcong") {
    header("Location: admin.php");
    exit;
}

$thongBaoLoi = "";
if (isset($_POST['user']) && isset($_POST['password'])) {
    $user = $_POST['user'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM nguoi_dung WHERE ten_dang_nhap = '$user' AND mat_khau = '$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $nguoiDung = mysqli_fetch_assoc($result);
        $_SESSION['dangnhap'] = "thanhcong";
        $_SESSION['ho_ten'] = $nguoiDung['ho_ten'];
        header("Location: admin.php");
        exit;
    } else {
        $thongBaoLoi = "Tên đăng nhập hoặc mật khẩu không chính xác!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập Quản Trị</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f2ece4;
        }
        .khoi {
            border: 1px solid #ccc;
            border-radius: 12px;
            width: 340px;
            margin: 15vh auto;
            background-color: white;
            padding: 24px;
            box-sizing: border-box;
            text-align: center;
        }
        h1 {
            margin: 0 0 16px;
            font-size: 24px;
            color: #5a3825;
        }
        input {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #bbb;
            border-radius: 6px;
        }
        button {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            background-color: #5a3825;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            opacity: 0.9;
        }
        .goi-y {
            margin-top: 14px;
            padding: 10px;
            background-color: #fdf6ec;
            border: 1px dashed #c8a987;
            border-radius: 6px;
            font-size: 13px;
        }
        .loi {
            color: red;
            font-weight: bold;
            margin-top: 10px;
        }
        a {
            color: #5a3825;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="khoi">
        <h1>Đăng Nhập Admin</h1>
        <form action="dangnhap.php" method="POST">
            <input type="text" name="user" placeholder="Tên đăng nhập">
            <input type="password" name="password" placeholder="Mật khẩu">
            <button type="submit">Đăng Nhập</button>
        </form>

        <?php if ($thongBaoLoi != "") { ?>
            <p class="loi"><?php echo $thongBaoLoi; ?></p>
        <?php } ?>

        <div class="goi-y">
            Tài khoản: <b>admin</b> | Mật khẩu: <b>123456</b>
        </div>

        <p style="margin-top: 14px;">
            <a href="index.php"><- Quay về trang khách hàng</a>
        </p>
    </div>
</body>
</html>
