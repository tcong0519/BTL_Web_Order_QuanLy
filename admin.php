<?php
ob_start();
session_start();
if (!isset($_SESSION['dangnhap']) || $_SESSION['dangnhap'] != "thanhcong") {
    header("Location: dangnhap.php");
    exit;
}
include 'connect.php';

$kqCaiDat = mysqli_query($conn, "SELECT * FROM cai_dat WHERE id = 1");
$caiDat = mysqli_fetch_assoc($kqCaiDat);

$mauChuDao = '#5a3825';
if (!empty($caiDat['mau_chu_dao'])) {
    $mauChuDao = $caiDat['mau_chu_dao'];
}

$page = 'tongquan';
if (isset($_GET['page_layout'])) {
    $page = $_GET['page_layout'];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Trị - <?php echo $caiDat['ten_quan']; ?></title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            color: #222;
        }
        .thanh-tren-admin {
            background-color: <?php echo $mauChuDao; ?>;
            color: white;
            padding: 12px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .menu-admin {
            list-style: none;
            margin: 0;
            padding: 0 28px;
            display: flex;
            gap: 8px;
            background-color: #282C34;
            flex-wrap: wrap;
        }
        .menu-admin li a {
            display: block;
            text-decoration: none;
            color: white;
            padding: 13px 16px;
            font-size: 14px;
            font-weight: bold;
        }
        .menu-admin li a:hover,
        .menu-admin li a.dang-chon {
            background-color: <?php echo $mauChuDao; ?>;
        }
        .noi-dung-admin {
            width: 94%;
            margin: 22px auto 40px;
        }
        .hop {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-sizing: border-box;
        }
        .ds-thong-ke {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .o-thong-ke {
            flex: 1;
            min-width: 200px;
            background-color: white;
            border: 1px solid #ddd;
            border-left: 5px solid <?php echo $mauChuDao; ?>;
            border-radius: 8px;
            padding: 14px 16px;
        }
        .o-thong-ke span {
            font-size: 13px;
            color: #666;
            display: block;
        }
        .o-thong-ke b {
            font-size: 22px;
            display: block;
            margin-top: 6px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
            background-color: white;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 9px 10px;
            text-align: center;
            font-size: 14px;
        }
        th {
            background-color: #e9edf2;
        }
        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="file"],
        select {
            width: 100%;
            box-sizing: border-box;
            padding: 8px 10px;
            margin: 6px 0 12px;
            border: 1px solid #bbb;
            border-radius: 6px;
        }
        .nut-them, .nut {
            display: inline-block;
            background-color: <?php echo $mauChuDao; ?>;
            color: white;
            text-decoration: none;
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }
        .nut-xanh {
            background-color: #188038;
        }
        .nut-cam {
            background-color: #e67e22;
        }
        .nut-do {
            background-color: #d93025;
        }
        .nut-xam {
            background-color: #5f6368;
        }
        .loi {
            color: red;
            font-weight: bold;
        }
        .ok {
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <header>
        <div class="thanh-tren-admin">
            <div>
                <b style="font-size: 18px;">QUẢN TRỊ QUÁN: <?php echo $caiDat['ten_quan']; ?></b>
                <span style="font-size: 13px; margin-left: 10px;">(Xin chào: amdin)</span>
            </div>
            <div>
                <a class="nut nut-xam" href="index.php" target="_blank">Xem Trang Chủ</a>
                <a class="nut nut-do" href="dangxuat.php" onclick="return confirm('Bạn có chắc chắn muốn đăng xuất không?');">Đăng xuất</a>
            </div>
        </div>
        <nav>
            <ul class="menu-admin">
                <li><a class="<?php if ($page == 'tongquan') echo 'dang-chon'; ?>" href="admin.php?page_layout=tongquan">Doanh thu & Tổng quan</a></li>
                <li><a class="<?php if ($page == 'donhang') echo 'dang-chon'; ?>" href="admin.php?page_layout=donhang">Đơn hàng Order</a></li>
                <li><a class="<?php if ($page == 'danhmuc' || $page == 'themdanhmuc' || $page == 'capnhatdanhmuc') echo 'dang-chon'; ?>" href="admin.php?page_layout=danhmuc">Danh mục món</a></li>
                <li><a class="<?php if ($page == 'sanpham' || $page == 'themsanpham' || $page == 'capnhatsanpham') echo 'dang-chon'; ?>" href="admin.php?page_layout=sanpham">Sản phẩm / Món</a></li>
                <li><a class="<?php if ($page == 'dongvon') echo 'dang-chon'; ?>" href="admin.php?page_layout=dongvon">Quản lý Dòng vốn</a></li>
                <li><a class="<?php if ($page == 'giaodien') echo 'dang-chon'; ?>" href="admin.php?page_layout=giaodien">Đổi Banner, Logo & Màu nền</a></li>
            </ul>
        </nav>
    </header>

    <div class="noi-dung-admin">
        <?php
        switch ($page) {
            case 'tongquan':
                include 'tongquan.php';
                break;
            case 'donhang':
                include 'donhang/donhang.php';
                break;
            case 'xoadonhang':
                include 'donhang/xoadonhang.php';
                break;
            case 'danhmuc':
                include 'danhmuc/danhmuc.php';
                break;
            case 'themdanhmuc':
                include 'danhmuc/themdanhmuc.php';
                break;
            case 'capnhatdanhmuc':
                include 'danhmuc/capnhatdanhmuc.php';
                break;
            case 'xoadanhmuc':
                include 'danhmuc/xoadanhmuc.php';
                break;
            case 'sanpham':
                include 'sanpham/sanpham.php';
                break;
            case 'themsanpham':
                include 'sanpham/themsanpham.php';
                break;
            case 'capnhatsanpham':
                include 'sanpham/capnhatsanpham.php';
                break;
            case 'xoasanpham':
                include 'sanpham/xoasanpham.php';
                break;
            case 'dongvon':
                include 'von/dongvon.php';
                break;
            case 'xoadongvon':
                include 'von/xoadongvon.php';
                break;
            case 'giaodien':
                include 'giaodien.php';
                break;
            default:
                include 'tongquan.php';
                break;
        }
        ?>
    </div>
</body>
</html>
