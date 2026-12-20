<?php
session_start();
include 'connect.php';

$sqlCaiDat = "SELECT * FROM cai_dat WHERE id = 1";
$kqCaiDat = mysqli_query($conn, $sqlCaiDat);
$caiDat = mysqli_fetch_assoc($kqCaiDat);
if (!$caiDat) {
    die("Chưa có dữ liệu trong database. Hãy import file database.sql vào phpMyAdmin!");
}

$loi = "";
$thongBao = "";

if (isset($_POST['hoTen']) && isset($_POST['sdt']) && isset($_POST['duLieuGio'])) {
    $hoTen = $_POST['hoTen'];
    $sdt = $_POST['sdt'];
    $hinhThuc = $_POST['hinhThuc'];
    $banDiaChi = $_POST['banDiaChi'];
    $ghiChu = $_POST['ghiChu'];
    $duLieuGio = $_POST['duLieuGio'];

    if ($hinhThuc == "Mang về" && $banDiaChi == "") {
        $banDiaChi = "Khách nhận tại quầy";
    }

    if ($hoTen == "" || $sdt == "" || $banDiaChi == "") {
        $loi = "Vui lòng nhập đầy đủ Họ tên, SĐT và Số bàn / Địa chỉ!";
    } elseif ($duLieuGio == "") {
        $loi = "Vui lòng chọn ít nhất 1 món trong thực đơn!";
    } else {
        $mangCap = explode(",", $duLieuGio);
        $dsMonMua = [];
        $tongTien = 0;
        $tongGiaVon = 0;

        for ($i = 0; $i < count($mangCap); $i++) {
            $tach = explode(":", $mangCap[$i]);
            if (count($tach) == 2) {
                $idMon = $tach[0];
                $soLuong = $tach[1];
                if ($idMon > 0 && $soLuong > 0) {
                    $kqMon = mysqli_query($conn, "SELECT * FROM san_pham WHERE id = $idMon");
                    $mon = mysqli_fetch_assoc($kqMon);
                    if ($mon) {
                        $thanhTien = $mon['gia_ban'] * $soLuong;
                        $tienVon = $mon['gia_von'] * $soLuong;
                        $tongTien += $thanhTien;
                        $tongGiaVon += $tienVon;
                        $dsMonMua[] = [
                            'id' => $idMon,
                            'ten_mon' => $mon['ten_mon'],
                            'so_luong' => $soLuong,
                            'gia_von' => $mon['gia_von'],
                            'gia_ban' => $mon['gia_ban'],
                            'thanh_tien' => $thanhTien
                        ];
                    }
                }
            }
        }

        if (count($dsMonMua) > 0) {
            $ngayHomNay = date("Y-m-d");
            $sqlThemDon = "INSERT INTO don_hang (ho_ten, sdt, hinh_thuc, ban_dia_chi, ghi_chu, tong_gia_von, tong_tien, trang_thai, ngay_dat)
                           VALUES ('$hoTen', '$sdt', '$hinhThuc', '$banDiaChi', '$ghiChu', $tongGiaVon, $tongTien, 'Chờ xác nhận', '$ngayHomNay')";
            if (mysqli_query($conn, $sqlThemDon)) {
                $donHangId = mysqli_insert_id($conn);
                for ($j = 0; $j < count($dsMonMua); $j++) {
                    $m = $dsMonMua[$j];
                    $tenMonSql = $m['ten_mon'];
                    $sqlChiTiet = "INSERT INTO chi_tiet_don_hang (don_hang_id, san_pham_id, ten_mon, so_luong, gia_von, gia_ban, thanh_tien)
                                   VALUES ($donHangId, {$m['id']}, '$tenMonSql', {$m['so_luong']}, {$m['gia_von']}, {$m['gia_ban']}, {$m['thanh_tien']})";
                    mysqli_query($conn, $sqlChiTiet);
                }
                header("Location: index.php?ok=" . $donHangId);
                exit;
            } else {
                $loi = "Đặt món thất bại, vui lòng thử lại!";
            }
        } else {
            $loi = "Danh sách món không hợp lệ!";
        }
    }
}

if (isset($_GET['ok'])) {
    $thongBao = "Đặt món thành công! Mã đơn của bạn là #" . $_GET['ok'];
}

$danhMucChon = 0;
if (isset($_GET['danh_muc'])) {
    $danhMucChon = $_GET['danh_muc'];
}

$tuKhoa = "";
if (isset($_GET['tim'])) {
    $tuKhoa = $_GET['tim'];
}

$dsDanhMuc = mysqli_query($conn, "SELECT * FROM danh_muc");

$sqlSanPham = "SELECT sp.*, dm.ten_danh_muc 
               FROM san_pham sp 
               LEFT JOIN danh_muc dm ON sp.danh_muc_id = dm.id 
               WHERE 1 = 1";
if ($danhMucChon > 0) {
    $sqlSanPham .= " AND sp.danh_muc_id = $danhMucChon";
}
if ($tuKhoa != "") {
    $sqlSanPham .= " AND sp.ten_mon LIKE '%$tuKhoa%'";
}
$sqlSanPham .= " ORDER BY sp.danh_muc_id ASC, sp.id DESC";
$dsSanPham = mysqli_query($conn, $sqlSanPham);

$sdtTraCuu = "";
if (isset($_GET['sdt_tracuu'])) {
    $sdtTraCuu = $_GET['sdt_tracuu'];
}

$mauNen = '#f8f4ee';
if (!empty($caiDat['mau_nen'])) {
    $mauNen = $caiDat['mau_nen'];
}

$mauChuDao = '#5a3825';
if (!empty($caiDat['mau_chu_dao'])) {
    $mauChuDao = $caiDat['mau_chu_dao'];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $caiDat['ten_quan']; ?></title>
    <link rel="stylesheet" href="style.css?v=2">
    <style>
        body {
            background-color: <?php echo $mauNen; ?>;
        }
        nav,
        .nut-dat,
        .nut-dm.dang-chon,
        .nut-dm:hover,
        th {
            background-color: <?php echo $mauChuDao; ?>;
            color: white;
        }
        aside {
            border-color: <?php echo $mauChuDao; ?>;
        }
        .gia-ban {
            color: <?php echo $mauChuDao; ?>;
        }
    </style>
</head>
<body>

<nav>
    <div class="thuong-hieu">
        <?php if (!empty($caiDat['logo'])) { ?>
            <img class="logo" src="<?php echo $caiDat['logo']; ?>" alt="Logo">
        <?php } ?>
        <div>
            <b class="ten-quan"><?php echo $caiDat['ten_quan']; ?></b>
            <span class="loai-quan"><?php echo $caiDat['loai_quan']; ?></span>
        </div>
    </div>
    <div class="menu">
        <a href="index.php">Trang chủ</a>
        <a href="#thucDon">Thực đơn</a>
        <a href="#traCuu">Tra cứu đơn</a>
        <a href="#lienHe">Liên hệ</a>
        <?php if (isset($_SESSION['dangnhap']) && $_SESSION['dangnhap'] == "thanhcong") { ?>
            <a href="admin.php">Trang Admin</a>
        <?php } else { ?>
            <a href="dangnhap.php">Đăng nhập Admin</a>
        <?php } ?>
        <button type="button" class="nut-sang-toi" onclick="doiCheDo()">Sáng / Tối</button>
    </div>
</nav>

<div class="banner" <?php if (!empty($caiDat['banner'])) { ?>style="background-image: url('<?php echo $caiDat['banner']; ?>');"<?php } else { ?>style="background-color: <?php echo $mauChuDao; ?>;"<?php } ?>>
    <div class="lop-phu-banner">
        <p class="loi-chao" id="loiChao">Chào mừng quý khách!</p>
        <h1><?php echo $caiDat['ten_quan']; ?></h1>
        <p><?php echo $caiDat['mo_ta']; ?></p>
    </div>
</div>

<main>
    <aside>
        <h2>Giỏ Đặt Món</h2>
        <div id="khungGioHang" class="hop-gio">
            <p class="gio-trong">Chưa chọn món nào. Hãy bấm <b>+ Chọn món</b> ở thực đơn!</p>
        </div>
        <p class="tong-tien-gio" id="tongTienGio">Đã chọn: 0 món | Tổng: 0đ</p>

        <form action="index.php" method="POST" onsubmit="return kiemTraForm()">
            <input type="hidden" name="duLieuGio" id="duLieuGio" value="">

            <p class="nhan-form">Hình thức nhận món:</p>
            <div class="nhom-radio">
                <label><input type="radio" name="hinhThuc" value="Ngồi tại bàn" checked> Tại bàn</label>
                <label><input type="radio" name="hinhThuc" value="Mang về"> Mang về</label>
                <label><input type="radio" name="hinhThuc" value="Giao tận nơi"> Giao hàng</label>
            </div>

            <p class="nhan-form">Họ và tên:</p>
            <input type="text" name="hoTen" id="hoTen" placeholder="Nhập họ tên của bạn">

            <p class="nhan-form">Số điện thoại:</p>
            <input type="text" name="sdt" id="sdt" placeholder="Nhập SĐT 10 số (VD: 0912345678)">

            <p class="nhan-form">Số bàn / Địa chỉ nhận:</p>
            <input type="text" name="banDiaChi" id="banDiaChi" placeholder="VD: Bàn 03 hoặc địa chỉ nhà...">

            <p class="nhan-form">Ghi chú món:</p>
            <input type="text" name="ghiChu" id="ghiChu" placeholder="VD: Ít đá, không cay, thêm hành...">

            <button type="submit" class="nut-dat">Đặt Món Ngay</button>
        </form>

        <p class="loi" id="loi"><?php echo $loi; ?></p>
        <?php if ($thongBao != "") { ?>
            <p class="ok"><?php echo $thongBao; ?></p>
        <?php } ?>
    </aside>

    <section>
        <div class="dau-muc" id="thucDon">
            <h2>Thực Đơn Của Quán</h2>
            <form class="form-tim" action="index.php" method="GET">
                <input type="text" name="tim" value="<?php echo $tuKhoa; ?>" placeholder="Tìm tên món...">
                <button type="submit" class="nut-dat">Tìm</button>
            </form>
        </div>

        <div class="ds-danh-muc">
            <a class="nut-dm <?php if ($danhMucChon == 0) echo 'dang-chon'; ?>" href="index.php">Tất cả</a>
            <?php while ($dm = mysqli_fetch_assoc($dsDanhMuc)) { ?>
                <a class="nut-dm <?php if ($danhMucChon == $dm['id']) echo 'dang-chon'; ?>" href="index.php?danh_muc=<?php echo $dm['id']; ?>">
                    <?php echo $dm['ten_danh_muc']; ?>
                </a>
            <?php } ?>
        </div>

        <div class="ds-mon">
            <?php if (mysqli_num_rows($dsSanPham) == 0) { ?>
                <p>Chưa có món nào trong danh mục này.</p>
            <?php } ?>

            <?php while ($sp = mysqli_fetch_assoc($dsSanPham)) { ?>
                <div class="card">
                    <?php if (!empty($sp['hinh_anh'])) { ?>
                        <img class="anh-mon" src="<?php echo $sp['hinh_anh']; ?>" alt="">
                    <?php } else { ?>
                        <div class="anh-mon anh-trong">
                            <?php echo $sp['ten_mon']; ?>
                        </div>
                    <?php } ?>

                    <span class="ten-nhom"><?php echo $sp['ten_danh_muc']; ?></span>
                    <b class="ten-mon"><?php echo $sp['ten_mon']; ?></b>
                    <p class="mo-ta-mon"><?php echo $sp['mo_ta']; ?></p>
                    <p class="gia-ban"><?php echo number_format($sp['gia_ban']); ?>đ</p>

                    <button type="button" class="nut-dat" onclick="chonMon(<?php echo $sp['id']; ?>, '<?php echo $sp['ten_mon']; ?>', <?php echo $sp['gia_ban']; ?>)">
                        + Chọn món
                    </button>
                </div>
            <?php } ?>
        </div>

        <div class="khung-tra-cuu" id="traCuu">
            <h2>Tra Cứu Đơn Hàng Đã Đặt</h2>
            <form class="form-tim" action="index.php#traCuu" method="GET" style="margin-bottom: 12px;">
                <input type="text" name="sdt_tracuu" value="<?php echo $sdtTraCuu; ?>" placeholder="Nhập số điện thoại của bạn để xem đơn...">
                <button type="submit" class="nut-dat">Xem đơn</button>
            </form>

            <?php if ($sdtTraCuu != "") { 
                $kqTraCuu = mysqli_query($conn, "SELECT * FROM don_hang WHERE sdt = '$sdtTraCuu' ORDER BY id DESC");
            ?>
                <table>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Ngày đặt</th>
                        <th>Hình thức</th>
                        <th>Các món đã đặt</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                    </tr>
                    <?php if (mysqli_num_rows($kqTraCuu) == 0) { ?>
                        <tr><td colspan="6">Không tìm thấy đơn hàng nào với số điện thoại này.</td></tr>
                    <?php } ?>
                    <?php while ($don = mysqli_fetch_assoc($kqTraCuu)) { 
                        $idDon = $don['id'];
                        $kqCt = mysqli_query($conn, "SELECT * FROM chi_tiet_don_hang WHERE don_hang_id = $idDon");
                    ?>
                        <tr>
                            <td><b>#<?php echo $don['id']; ?></b></td>
                            <td><?php echo $don['ngay_dat']; ?></td>
                            <td>
                                <?php echo $don['hinh_thuc']; ?><br>
                                <small><?php echo $don['ban_dia_chi']; ?></small>
                            </td>
                            <td style="text-align: left;">
                                <?php while ($ct = mysqli_fetch_assoc($kqCt)) { ?>
                                    <div>- <?php echo $ct['ten_mon']; ?> (x<?php echo $ct['so_luong']; ?>)</div>
                                <?php } ?>
                            </td>
                            <td><b><?php echo number_format($don['tong_tien']); ?>đ</b></td>
                            <td><b><?php echo $don['trang_thai']; ?></b></td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } ?>
        </div>
    </section>
</main>

<footer id="lienHe">
    <b><?php echo $caiDat['ten_quan']; ?></b><br>
    Địa chỉ: <?php echo $caiDat['dia_chi']; ?> | Hotline: <?php echo $caiDat['sdt_lien_he']; ?>
</footer>

<script src="script.js?v=2"></script>
</body>
</html>
