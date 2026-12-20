<?php
$tuNgay = "";
if (isset($_GET['tu_ngay'])) {
    $tuNgay = $_GET['tu_ngay'];
}

$denNgay = "";
if (isset($_GET['den_ngay'])) {
    $denNgay = $_GET['den_ngay'];
}

$sqlDon = "SELECT * FROM don_hang WHERE 1 = 1";
if ($tuNgay != "") {
    $sqlDon .= " AND ngay_dat >= '$tuNgay'";
}
if ($denNgay != "") {
    $sqlDon .= " AND ngay_dat <= '$denNgay'";
}

$tongDoanhThu = 0;
$tongGiaVonMon = 0;
$soDonHoanThanh = 0;
$soDonCho = 0;

$kqDon = mysqli_query($conn, $sqlDon);
while ($d = mysqli_fetch_assoc($kqDon)) {
    if ($d['trang_thai'] == 'Đã hoàn thành') {
        $tongDoanhThu += $d['tong_tien'];
        $tongGiaVonMon += $d['tong_gia_von'];
        $soDonHoanThanh++;
    }
    if ($d['trang_thai'] == 'Chờ xác nhận') {
        $soDonCho++;
    }
}
$loiNhuanBanMon = $tongDoanhThu - $tongGiaVonMon;

$vonBanDau = $caiDat['von_ban_dau'];
$tongThu = 0;
$tongChi = 0;
$kqDv = mysqli_query($conn, "SELECT * FROM dong_von");
while ($dv = mysqli_fetch_assoc($kqDv)) {
    if ($dv['loai'] == 'Thu') {
        $tongThu += $dv['so_tien'];
    } else {
        $tongChi += $dv['so_tien'];
    }
}

$doanhThuTatCa = 0;
$kqAll = mysqli_query($conn, "SELECT tong_tien FROM don_hang WHERE trang_thai = 'Đã hoàn thành'");
while ($r = mysqli_fetch_assoc($kqAll)) {
    $doanhThuTatCa += $r['tong_tien'];
}
$quyVonHienTai = $vonBanDau + $tongThu + $doanhThuTatCa - $tongChi;

$duLieuThang = [];
for ($k = 5; $k >= 0; $k--) {
    $moc = strtotime("-$k months");
    $maThang = date("Y-m", $moc);
    $duLieuThang[] = [
        'ma' => $maThang,
        'nhan' => "Tháng " . date("n", $moc),
        'doanh_thu' => 0,
        'loi_nhuan' => 0
    ];
}

$kqThang = mysqli_query($conn, "SELECT * FROM don_hang WHERE trang_thai = 'Đã hoàn thành'");
while ($dt = mysqli_fetch_assoc($kqThang)) {
    $thangDon = substr($dt['ngay_dat'], 0, 7);
    for ($i = 0; $i < count($duLieuThang); $i++) {
        if ($duLieuThang[$i]['ma'] == $thangDon) {
            $duLieuThang[$i]['doanh_thu'] += $dt['tong_tien'];
            $duLieuThang[$i]['loi_nhuan'] += ($dt['tong_tien'] - $dt['tong_gia_von']);
        }
    }
}

$giaTriLonNhat = 0;
for ($i = 0; $i < count($duLieuThang); $i++) {
    if ($duLieuThang[$i]['doanh_thu'] > $giaTriLonNhat) {
        $giaTriLonNhat = $duLieuThang[$i]['doanh_thu'];
    }
}
if ($giaTriLonNhat == 0) {
    $giaTriLonNhat = 100000;
}

$dkNgayCt = "";
if ($tuNgay != "") {
    $dkNgayCt .= " AND dh.ngay_dat >= '$tuNgay'";
}
if ($denNgay != "") {
    $dkNgayCt .= " AND dh.ngay_dat <= '$denNgay'";
}

$sqlThongKeMon = "SELECT ct.* FROM chi_tiet_don_hang ct
                  LEFT JOIN don_hang dh ON ct.don_hang_id = dh.id
                  WHERE dh.trang_thai = 'Đã hoàn thành' $dkNgayCt";
$kqCt = mysqli_query($conn, $sqlThongKeMon);

$thongKeMon = [];
while ($ct = mysqli_fetch_assoc($kqCt)) {
    $ten = $ct['ten_mon'];
    $viTri = -1;
    for ($i = 0; $i < count($thongKeMon); $i++) {
        if ($thongKeMon[$i]['ten_mon'] == $ten) {
            $viTri = $i;
        }
    }
    if ($viTri == -1) {
        $thongKeMon[] = [
            'ten_mon' => $ten,
            'so_luong' => $ct['so_luong'],
            'tien_von' => $ct['gia_von'] * $ct['so_luong'],
            'doanh_thu' => $ct['thanh_tien']
        ];
    } else {
        $thongKeMon[$viTri]['so_luong'] += $ct['so_luong'];
        $thongKeMon[$viTri]['tien_von'] += $ct['gia_von'] * $ct['so_luong'];
        $thongKeMon[$viTri]['doanh_thu'] += $ct['thanh_tien'];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doanh Thu & Tổng Quan</title>
    <style>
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
        .dau-bieu-do {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 16px;
        }
        .dau-bieu-do h2 {
            margin: 0;
        }
        .chu-thich {
            display: flex;
            gap: 16px;
            font-size: 13px;
            font-weight: bold;
        }
        .o-mau {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 3px;
            margin-right: 5px;
            vertical-align: middle;
        }
        .khung-bieu-do {
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            height: 240px;
            padding: 30px 10px 0;
            border-bottom: 2px solid #ccc;
            background-image: linear-gradient(to top, #f1f1f1 1px, transparent 1px);
            background-size: 100% 48px;
            gap: 10px;
        }
        .nhom-cot {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100%;
            justify-content: flex-end;
        }
        .hai-cot {
            display: flex;
            align-items: flex-end;
            gap: 8px;
            height: 185px;
            width: 100%;
            justify-content: center;
        }
        .cot-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            height: 100%;
            width: 44px;
        }
        .so-tren-cot {
            font-size: 11px;
            font-weight: bold;
            color: #333;
            margin-bottom: 4px;
            white-space: nowrap;
        }
        .cot {
            width: 100%;
            border-radius: 5px 5px 0 0;
            min-height: 2px;
        }
        .cot-doanh-thu {
            background-color: #1f78b4;
        }
        .cot-loi-nhuan {
            background-color: #2ecc71;
        }
        .nhan-thang {
            margin-top: 8px;
            font-size: 13px;
            color: #555;
            font-weight: bold;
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
    </style>
</head>
<body>
<?php if ($soDonCho > 0) { ?>
    <div class="hop" style="background-color: #fff8e6; border-color: #f0c36d;">
        Đang có <b><?php echo $soDonCho; ?></b> đơn đặt món mới chờ xác nhận!
        <a class="nut nut-cam" href="admin.php?page_layout=donhang&trang_thai=Chờ xác nhận" style="margin-left: 10px;">Xem & Duyệt ngay</a>
    </div>
<?php } ?>

<div class="ds-thong-ke">
    <div class="o-thong-ke">
        <span>Tổng doanh thu bán hàng</span>
        <b style="color: green;"><?php echo number_format($tongDoanhThu); ?>đ</b>
        <small><?php echo $soDonHoanThanh; ?> đơn đã hoàn thành</small>
    </div>
    <div class="o-thong-ke">
        <span>Tổng giá vốn món đã bán</span>
        <b><?php echo number_format($tongGiaVonMon); ?>đ</b>
        <small>Tiền vốn nguyên liệu</small>
    </div>
    <div class="o-thong-ke">
        <span>Lợi nhuận gộp bán món</span>
        <b style="color: #0b57d0;"><?php echo number_format($loiNhuanBanMon); ?>đ</b>
        <small>Doanh thu trừ giá vốn món</small>
    </div>
    <div class="o-thong-ke">
        <span>Quỹ dòng vốn hiện tại</span>
        <b style="color: #b85c00;"><?php echo number_format($quyVonHienTai); ?>đ</b>
        <small>Vốn đầu + Thu + Doanh thu - Chi</small>
    </div>
</div>

<div class="hop">
    <div class="dau-bieu-do">
        <div>
            <h2>Biểu Đồ Doanh Thu & Lợi Nhuận Qua Các Tháng</h2>
            <small style="color: #666;">Thống kê 6 tháng gần nhất (<?php echo $duLieuThang[0]['nhan']; ?> - <?php echo $duLieuThang[5]['nhan']; ?>)</small>
        </div>
        <div class="chu-thich">
            <span><i class="o-mau" style="background-color: #1f78b4;"></i>Doanh thu (đ)</span>
            <span><i class="o-mau" style="background-color: #2ecc71;"></i>Lợi nhuận (đ)</span>
        </div>
    </div>

    <div class="khung-bieu-do">
        <?php for ($i = 0; $i < count($duLieuThang); $i++) {
            $th = $duLieuThang[$i];
            $caoDt = round(($th['doanh_thu'] / $giaTriLonNhat) * 100);
            $caoLn = round(($th['loi_nhuan'] / $giaTriLonNhat) * 100);
        ?>
            <div class="nhom-cot">
                <div class="hai-cot">
                    <div class="cot-wrap">
                        <span class="so-tren-cot"><?php echo number_format($th['doanh_thu']); ?>đ</span>
                        <div class="cot cot-doanh-thu" style="height: <?php echo $caoDt; ?>%;"></div>
                    </div>
                    <div class="cot-wrap">
                        <span class="so-tren-cot"><?php echo number_format($th['loi_nhuan']); ?>đ</span>
                        <div class="cot cot-loi-nhuan" style="height: <?php echo $caoLn; ?>%;"></div>
                    </div>
                </div>
                <div class="nhan-thang"><?php echo $th['nhan']; ?></div>
            </div>
        <?php } ?>
    </div>
</div>

<div class="hop">
    <h2>Lọc Doanh Thu Theo Khoảng Ngày</h2>
    <form action="admin.php" method="GET" style="display: flex; gap: 14px; align-items: flex-end; flex-wrap: wrap;">
        <input type="hidden" name="page_layout" value="tongquan">
        <div>
            <b>Từ ngày:</b>
            <input type="date" name="tu_ngay" value="<?php echo $tuNgay; ?>" style="margin-bottom: 0;">
        </div>
        <div>
            <b>Đến ngày:</b>
            <input type="date" name="den_ngay" value="<?php echo $denNgay; ?>" style="margin-bottom: 0;">
        </div>
        <div>
            <button type="submit" class="nut">Xem thống kê</button>
            <a class="nut nut-xam" href="admin.php?page_layout=tongquan">Xem tất cả</a>
        </div>
    </form>

    <h3 style="margin-top: 24px;">Bảng Doanh Thu & Lợi Nhuận Theo Từng Món</h3>
    <table>
        <tr>
            <th>Tên món</th>
            <th>Số lượng đã bán</th>
            <th>Tổng giá vốn</th>
            <th>Tổng doanh thu</th>
            <th>Tiền lãi</th>
        </tr>
        <?php if (count($thongKeMon) == 0) { ?>
            <tr><td colspan="5">Chưa có món nào hoàn thành trong khoảng thời gian này.</td></tr>
        <?php } ?>
        <?php for ($i = 0; $i < count($thongKeMon); $i++) { 
            $item = $thongKeMon[$i];
            $lai = $item['doanh_thu'] - $item['tien_von'];
        ?>
            <tr>
                <td><b><?php echo $item['ten_mon']; ?></b></td>
                <td><?php echo $item['so_luong']; ?> phần</td>
                <td><?php echo number_format($item['tien_von']); ?>đ</td>
                <td><b><?php echo number_format($item['doanh_thu']); ?>đ</b></td>
                <td style="color: green; font-weight: bold;">+<?php echo number_format($lai); ?>đ</td>
            </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>