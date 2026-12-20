<?php
session_start();
require 'connect.php';
require_once 'giaodien.php';

function hien($giaTri) {
    return htmlspecialchars((string)$giaTri, ENT_QUOTES, 'UTF-8');
}

function tien($gia) {
    return number_format($gia, 0, ',', '.') . 'đ';
}

$quan = $conn->query("SELECT * FROM cai_dat WHERE id = 1")->fetch_assoc();
if (!$quan) {
    die('Chưa có cấu hình quán.');
}

$quan = anhThuongHieu($quan);
$tenQuan = explode(' - ', $quan['ten_quan'], 2);
if ($quan['ten_quan'] == 'Góc Nhỏ Coffee & Food') {
    $tenQuan = ['Góc Nhỏ', 'Coffee & Food'];
}
$ten = $tenQuan[0];
$nhan = $tenQuan[1] ?? $quan['loai_quan'];
$moCua = explode(' - ', $quan['mo_ta'], 2);
$logo = $quan['logo'] ? $quan['logo'] . '?v=gn4' : '';
$banner = $quan['banner'] ? $quan['banner'] . '?v=gn4' : '';
$mauNen = $quan['mau_nen'] ?: '#fdf6ec';
$mauChinh = $quan['mau_chu_dao'] ?: '#5a3825';
$danhMuc = $conn->query("SELECT * FROM danh_muc ORDER BY id")->fetch_all(MYSQLI_ASSOC);

// Lấy thực đơn một lần. Chỉ dùng giá vốn trong PHP khi tính đơn.
$sanPham = layMon($conn);
$thucDon = [];
$giaVon = [];
$noiBat = monNoiBat($sanPham);
foreach ($sanPham as $id => $dong) {
    $nhom = $dong['ten_danh_muc'] ?: 'Thực đơn';
    $maNhom = (int)$dong['danh_muc_id'];
    $thucDon[$id] = [
        'id' => $id,
        'ten' => $dong['ten_mon'],
        'gia' => (int)$dong['gia_ban'],
        'anh' => $dong['hinh_anh'],
        'moTa' => $dong['mo_ta'] ?? '',
        'nhom' => $nhom,
        'maNhom' => $maNhom,
        'doUong' => preg_match('/cà phê|trà|uống|nước|sinh tố|đá xay|matcha|coffee|cafe/u', mb_strtolower($nhom)) == 1
    ];
    $giaVon[$id] = (int)$dong['gia_von'];
}

// Giữ nguyên hai bảng đơn hàng. Ghi yêu cầu riêng vào phần ghi chú của quán.
$_SESSION['maDatMon'] ??= bin2hex(random_bytes(24));
$loi = '';
$gioCu = [];
$cachNhan = $_POST['cachNhan'] ?? 'taiQuan';
$hoTen = trim($_POST['hoTen'] ?? '');
$sdt = trim($_POST['sdt'] ?? '');
$diaChi = trim($_POST['banDiaChi'] ?? '');
$ghiChu = trim($_POST['ghiChu'] ?? '');

// Đọc lại giỏ hàng khi đặt món hoặc tra cứu để giữ món đang chọn.
$traCuu = isset($_POST['sdt_tracuu']) || isset($_GET['sdt_tracuu']);
if (isset($_POST['btnDatMon']) || isset($_POST['sdt_tracuu'])) {
    $tongTien = 0;
    $tongVon = 0;
    $yeuCau = [];
    $maMon = $_POST['maMon'] ?? [];
    if (!is_array($maMon) || count($maMon) == 0) {
        if (isset($_POST['btnDatMon'])) {
            $loi = 'Hãy chọn món trước khi đặt.';
        }
        $maMon = [];
    }
    foreach ($maMon as $i => $ma) {
        $id = (int)$ma;
        $sl = (int)($_POST['soLuong'][$i] ?? 0);
        $ghiMon = trim($_POST['ghiMon'][$i] ?? '');
        if (!isset($thucDon[$id]) || $sl < 1 || $sl > 99) {
            $loi = 'Có món đã ngừng bán hoặc số lượng không hợp lệ. Hãy kiểm tra lại giỏ hàng.';
            continue;
        }
        $mon = $thucDon[$id];
        if ($mon['gia'] != (int)($_POST['donGia'][$i] ?? -1)) {
            $loi = 'Giá món đã thay đổi. Vui lòng kiểm tra lại tổng tiền.';
        }
        $gioCu[] = ['id' => $id, 'sl' => $sl, 'ghi' => $ghiMon];
        $tongTien += $mon['gia'] * $sl;
        $tongVon += $giaVon[$id] * $sl;
        if ($ghiMon != '') {
            $yeuCau[] = $sl . ' × ' . $mon['ten'] . ' (' . $ghiMon . ')';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btnDatMon'])) {
    $noiNhan = '';
    $hinhThuc = '';
    if ($cachNhan == 'taiQuan' && $diaChi != '') {
        $hinhThuc = 'Ngồi tại bàn';
        $noiNhan = preg_match('/^bàn /iu', $diaChi) ? $diaChi : 'Bàn ' . $diaChi;
    } elseif ($cachNhan == 'mangVe') {
        $hinhThuc = 'Mang về';
        $noiNhan = 'Khách nhận tại quầy';
    } elseif ($cachNhan == 'giaoHang' && $diaChi != '') {
        $hinhThuc = 'Giao tận nơi';
        $noiNhan = $diaChi;
    }

    if ($ghiChu != '') {
        $yeuCau[] = $ghiChu;
    }
    $ghiDon = implode(' / ', $yeuCau);
    if (!hash_equals($_SESSION['maDatMon'], $_POST['maForm'] ?? '')) {
        $loi = 'Đơn đã được gửi hoặc phiên đặt món đã hết hạn. Vui lòng kiểm tra lại.';
    } elseif ($hoTen == '' || mb_strlen($hoTen) > 100 || $noiNhan == '' || mb_strlen($noiNhan) > 200) {
        $loi = 'Vui lòng kiểm tra họ tên và nơi nhận món.';
    } elseif (!preg_match('/^0[0-9]{9}$/', $sdt)) {
        $loi = 'Số điện thoại cần có 10 chữ số, bắt đầu bằng số 0.';
    } elseif (preg_match('/[<>]/', $hoTen . $noiNhan . $ghiDon)) {
        $loi = 'Vui lòng nhập thông tin không chứa thẻ HTML.';
    } elseif (mb_strlen($ghiDon) > 255) {
        $loi = 'Vui lòng rút gọn các ghi chú xuống 255 ký tự.';
    }

    if ($loi == '') {
        $conn->begin_transaction();
        try {
            $conn->execute_query("INSERT INTO don_hang
                (ho_ten, sdt, hinh_thuc, ban_dia_chi, ghi_chu, tong_gia_von, tong_tien, trang_thai, ngay_dat)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'Chờ xác nhận', CURDATE())",
                [$hoTen, $sdt, $hinhThuc, $noiNhan, $ghiDon, $tongVon, $tongTien]);
            $maDon = $conn->insert_id;
            foreach ($gioCu as $dong) {
                $id = $dong['id'];
                $mon = $thucDon[$id];
                $sl = $dong['sl'];
                $conn->execute_query("INSERT INTO chi_tiet_don_hang
                    (don_hang_id, san_pham_id, ten_mon, so_luong, gia_von, gia_ban, thanh_tien)
                    VALUES (?, ?, ?, ?, ?, ?, ?)",
                    [$maDon, $id, $mon['ten'], $sl, $giaVon[$id], $mon['gia'], $sl * $mon['gia']]);
            }
            $conn->commit();
            $_SESSION['donGocNho'] = $maDon;
            $_SESSION['vuaDat'] = true;
            unset($_SESSION['maDatMon']);
            header('Location: index.php?don=1');
            exit;
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();
            $loi = 'Chưa lưu được đơn. Vui lòng thử lại.';
        }
    }
}

// Tra cứu theo số điện thoại. Chỉ hiện món, tổng tiền và trạng thái.
$sdtTra = trim($_POST['sdt_tracuu'] ?? $_GET['sdt_tracuu'] ?? '');
$loiTra = '';
$ketQuaTra = [];
if ($traCuu) {
    if (!preg_match('/^0[0-9]{9}$/', $sdtTra)) {
        $loiTra = 'Vui lòng nhập số điện thoại gồm 10 chữ số.';
    } else {
        $dsDon = $conn->execute_query("SELECT dh.id, dh.ngay_dat, dh.hinh_thuc, dh.trang_thai,
            dh.tong_tien, ct.ten_mon, ct.so_luong
            FROM don_hang dh LEFT JOIN chi_tiet_don_hang ct ON ct.don_hang_id = dh.id
            WHERE dh.sdt = ? ORDER BY dh.id DESC, ct.id", [$sdtTra]);
        foreach ($dsDon as $dong) {
            $ma = $dong['id'];
            if (!isset($ketQuaTra[$ma])) {
                $ketQuaTra[$ma] = $dong;
                $ketQuaTra[$ma]['mon'] = [];
            }
            if ($dong['ten_mon']) {
                $ketQuaTra[$ma]['mon'][] = $dong['so_luong'] . ' × ' . $dong['ten_mon'];
            }
        }
        if (!$ketQuaTra) {
            $loiTra = 'Chưa tìm thấy đơn nào với số điện thoại này.';
        }
    }
}

// Hiện biên nhận của đơn vừa đặt trong phiên này.
$don = null;
if (isset($_SESSION['donGocNho'])) {
    $don = $conn->execute_query("SELECT id, trang_thai, ngay_dat, hinh_thuc, ban_dia_chi, ghi_chu, tong_tien
        FROM don_hang WHERE id = ?", [$_SESSION['donGocNho']])->fetch_assoc();
    if ($don) {
        $chiTiet = $conn->execute_query("SELECT ten_mon, so_luong, thanh_tien
            FROM chi_tiet_don_hang WHERE don_hang_id = ? ORDER BY id", [$don['id']]);
    }
}

function theMon($mon, $lon) {
    $id = $mon['id'];
    ?>
    <article class="the-mon <?= $lon ? 'the-lon' : 'the-ngang' ?>" <?= $lon ? '' : 'id="mon' . $id . '"' ?>>
        <button type="button" class="khung-anh" onclick="xemMon(<?= $id ?>)">
            <img class="anh-mon" src="<?= hien($mon['anh']) ?>" alt="<?= hien($mon['ten']) ?>">
        </button>
        <div class="thong-tin">
            <div>
                <span class="nhan-dm"><?= hien($mon['nhom']) ?></span>
                <h3><button type="button" onclick="xemMon(<?= $id ?>)"><?= hien($mon['ten']) ?></button></h3>
                <?php if (!$lon && $mon['moTa']) { ?>
                    <p class="mo-ta-mon"><?= hien($mon['moTa']) ?></p>
                <?php } ?>
                <b class="gia-mon"><?= tien($mon['gia']) ?></b>
            </div>
            <button type="button" class="them" aria-label="Thêm <?= hien($mon['ten']) ?> vào giỏ"
                title="Thêm nhanh" onclick="themVaoGio(<?= $id ?>, 1, '')">+</button>
        </div>
    </article>
    <?php
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= hien($quan['ten_quan']) ?></title>
    <?php if ($logo) { ?>
        <link rel="icon" href="<?= hien($logo) ?>">
    <?php } ?>
    <link rel="stylesheet" href="style.css?v=gn4">
    <style>
        .cua-hang {
            --nen: <?= hien($mauNen) ?>;
            --chinh: <?= hien($mauChinh) ?>;
        }
    </style>
</head>
<body class="cua-hang" onkeydown="if (event.key == 'Escape') dongKhung()">
<header class="dau-trang">
    <div class="rong hang">
        <a class="thuong-hieu" href="#trangChu" onclick="chonMuc(0)">
            <?php if ($logo) { ?>
                <img class="logo-quan" src="<?= hien($logo) ?>" alt="">
            <?php } ?>
            <span><?= hien($ten) ?><small><?= hien($nhan) ?></small></span>
        </a>
        <nav id="menu">
            <a class="muc dang-chon" href="#trangChu" onclick="chonMuc(0)">Trang chủ</a>
            <a class="muc" href="#thucDon" onclick="chonMuc(1)">Thực đơn</a>
            <a class="muc" href="#gioiThieu" onclick="chonMuc(2)">Về quán</a>
            <a class="muc" href="#lienHe" onclick="chonMuc(3)">Liên hệ</a>
            <button onclick="moKhung('traCuu')">Tra cứu đơn</button>
        </nav>
        <div class="cong-cu">
            <button onclick="timMon()" aria-label="Tìm món" class="nut-tron"><span class="kinh"></span></button>
            <button onclick="doiCheDo()" aria-label="Đổi sáng tối" class="nut-tron" id="cheDo">☾</button>
            <button class="nut-gio" onclick="moKhung('datMon')" aria-label="Giỏ hàng">
                <span class="tui"></span><span class="chu-gio">Giỏ hàng</span><b id="demGio">0</b>
            </button>
            <button class="mo-menu" onclick="doiMenu()" aria-label="Mở điều hướng">☰</button>
        </div>
    </div>
</header>

<main id="trangChu">
    <div class="rong">
        <section class="banner" aria-label="Giới thiệu quán">
            <img id="anhBia" src="<?= hien($banner ?: $logo ?: 'upload/logo-goc-nho.jpg') ?>" alt=""
                style="display:<?= $banner ? 'block' : 'none' ?>">
            <div class="chu-banner">
                <div class="nhan"><span></span><b id="loiChao">Chào mừng bạn</b></div>
                <h1 id="tieuDe">Món ngon tròn vị,<br><i>đồ uống đúng gu.</i></h1>
                <p id="moTa"><?= hien($quan['mo_ta']) ?></p>
                <a class="dat-ngay" href="#thucDon" onclick="return datNgay()">Đặt món ngay <span>→</span></a>
            </div>
            <?php if ($noiBat) { ?>
                <div class="doi-anh">
                    <button onclick="doiAnh(-1)" aria-label="Ảnh trước">‹</button>
                    <span id="viTri"></span>
                    <button onclick="doiAnh(1)" aria-label="Ảnh tiếp theo">›</button>
                </div>
            <?php } ?>
        </section>

        <?php if ($noiBat) { ?>
            <section class="khoi">
                <div class="hang">
                    <h2>Món nổi bật</h2>
                    <a class="lien-ket" href="#thucDon" onclick="chonMuc(1)">Xem thực đơn <span>→</span></a>
                </div>
                <div class="noi-bat">
                    <?php foreach ($noiBat as $id) { theMon($thucDon[$id], true); } ?>
                </div>
            </section>
        <?php } ?>

        <section id="thucDon" class="khoi">
            <div class="hang dau-loc">
                <h2>Thực đơn</h2>
                <div class="bo-loc">
                    <label class="tim">
                        <span class="kinh"></span>
                        <input id="tim" type="search" value="<?= hien($_GET['tim'] ?? '') ?>"
                            placeholder="Tìm tên món" aria-label="Tìm tên món" oninput="locMon()">
                    </label>
                    <select id="khoangGia" aria-label="Khoảng giá" onchange="locMon()">
                        <option value="">Mọi mức giá</option>
                        <option value="thap">Dưới 30.000đ</option>
                        <option value="vua">30.000 – 40.000đ</option>
                        <option value="cao">Trên 40.000đ</option>
                    </select>
                    <select id="sapXep" aria-label="Sắp xếp giá" onchange="locMon()">
                        <option value="">Sắp xếp</option>
                        <option value="tang">Giá tăng dần</option>
                        <option value="giam">Giá giảm dần</option>
                    </select>
                </div>
            </div>
            <div class="cac-nhom">
                <button id="nhom0" onclick="chonNhom(0)">Tất cả</button>
                <?php foreach ($danhMuc as $dm) { ?>
                    <button id="nhom<?= $dm['id'] ?>" onclick="chonNhom(<?= $dm['id'] ?>)">
                        <?= hien($dm['ten_danh_muc']) ?>
                    </button>
                <?php } ?>
            </div>
            <div class="hang ket-qua">
                <span id="ketQua" aria-live="polite"></span>
                <button onclick="datLai()">Xóa bộ lọc</button>
            </div>
            <div class="luoi-mon">
                <?php foreach ($thucDon as $mon) { theMon($mon, false); } ?>
            </div>
        </section>

        <section id="gioiThieu" class="cau-chuyen">
            <img src="<?= hien(anhQuan('upload/ca-phe-den-da.jpg') ?: $banner) ?>" alt="Cà phê tại <?= hien($ten) ?>">
            <div>
                <div class="nhan"><span></span>Về quán</div>
                <h2>Chuyện của <?= hien($ten) ?></h2>
                <p>Có người ghé vì ly cà phê sáng, có người hẹn bạn bên một bữa trưa. Ở <?= hien($ten) ?>, chúng mình muốn dành cho bạn một chỗ ngồi thân quen giữa những giờ bận rộn.</p>
                <p><?= hien($quan['mo_ta']) ?></p>
                <a href="#thucDon" class="lien-ket" onclick="chonMuc(1)">Chọn món của bạn <span>→</span></a>
            </div>
        </section>
    </div>
</main>

<footer id="lienHe">
    <div class="rong hang">
        <div>
            <strong><?= hien($ten) ?></strong>
            <p><?= hien($moCua[1] ?? $quan['mo_ta']) ?></p>
        </div>
        <div>
            <b>Liên hệ</b>
            <p><?= hien($quan['dia_chi']) ?><br>
                <a href="tel:<?= hien($quan['sdt_lien_he']) ?>"><?= hien($quan['sdt_lien_he']) ?></a>
            </p>
        </div>
        <div><a href="#trangChu" onclick="chonMuc(0)">Về đầu trang ↑</a>
            <p><a href="<?= ($_SESSION['dangnhap'] ?? '') == 'thanhcong' ? 'admin.php' : 'dangnhap.php' ?>">Quản trị</a></p>
        </div>
    </div>
</footer>

<!-- Chọn món và giỏ hàng dùng chung lớp nền. -->
<div class="lop-phu" id="lopPhu" onclick="if (event.target == this) dongKhung()">
    <section class="hop" id="chiTiet" role="dialog" aria-label="Chi tiết món">
        <div class="hang dau-hop">
            <b id="nhomChiTiet"></b>
            <button class="dong" onclick="dongKhung()" aria-label="Đóng chi tiết">×</button>
        </div>
        <img id="anhChiTiet" alt="">
        <div class="hang ten-chi-tiet">
            <h2 id="tenChiTiet"></h2>
            <b id="giaChiTiet"></b>
        </div>
        <p id="moTaChiTiet"></p>
        <div id="tuyChon" class="hai-o">
            <label>Đường
                <select id="duong">
                    <option value="">Bình thường</option>
                    <option>Không đường</option>
                    <option>30% đường</option>
                    <option>50% đường</option>
                    <option>70% đường</option>
                </select>
            </label>
            <label>Đá
                <select id="da">
                    <option value="">Bình thường</option>
                    <option>Không đá</option>
                    <option>Ít đá</option>
                    <option>Đá riêng</option>
                </select>
            </label>
        </div>
        <label>Ghi chú cho món này
            <input id="ghiMon" type="text" maxlength="120" placeholder="Ví dụ, để riêng phần sốt">
        </label>
        <div class="hang mua">
            <div class="so-luong">
                <button onclick="tangSo(-1)" aria-label="Giảm số lượng">−</button>
                <b id="sl">1</b>
                <button onclick="tangSo(1)" aria-label="Tăng số lượng">+</button>
            </div>
            <button class="nut-chinh" onclick="themTuChiTiet()" id="nutThem"></button>
        </div>
        <div id="goiY"></div>
    </section>

    <section class="hop" id="datMon" role="dialog" aria-label="Giỏ hàng">
        <div class="hang dau-hop">
            <h2>Giỏ hàng</h2>
            <button class="dong" onclick="dongKhung()" aria-label="Đóng giỏ hàng">×</button>
        </div>
        <div id="gioTrong">
            <p>Bạn chưa chọn món nào.</p>
            <a class="nut-chinh" href="#thucDon" onclick="dongKhung(); chonMuc(1)">Xem thực đơn</a>
        </div>
        <form id="formDat" action="index.php" method="post" onsubmit="return kiemTraDatMon()">
            <input type="hidden" name="maForm" value="<?= hien($_SESSION['maDatMon']) ?>">
            <div id="danhSachChon"></div>
            <div id="duLieuDon"></div>
            <div class="hang thao-tac">
                <a href="#thucDon" onclick="dongKhung(); chonMuc(1)">+ Chọn thêm món</a>
                <button type="button" onclick="xoaHetGio()">Xóa tất cả</button>
            </div>
            <div class="hang tong">
                <b id="tongSo"></b>
                <strong id="tongTien"></strong>
            </div>
            <label>Hình thức nhận món
                <select id="cachNhan" name="cachNhan" onchange="doiNoiNhan(true)">
                    <option value="taiQuan">Dùng tại quán</option>
                    <option value="mangVe" <?= $cachNhan == 'mangVe' ? 'selected' : '' ?>>Mang về</option>
                    <option value="giaoHang" <?= $cachNhan == 'giaoHang' ? 'selected' : '' ?>>Giao hàng</option>
                </select>
            </label>
            <label id="noiNhan"><span id="nhanNoi">Số bàn</span>
                <input type="text" id="banDiaChi" name="banDiaChi" maxlength="190" value="<?= hien($diaChi) ?>">
            </label>
            <div class="hai-o">
                <label>Họ và tên
                    <input id="hoTen" name="hoTen" maxlength="100" required value="<?= hien($hoTen) ?>">
                </label>
                <label>Số điện thoại
                    <input type="tel" id="sdt" name="sdt" maxlength="10" required value="<?= hien($sdt) ?>">
                </label>
            </div>
            <label>Ghi chú chung <small id="demChu"></small>
                <input name="ghiChu" id="ghiChu" maxlength="255" oninput="demGhiChu()" value="<?= hien($ghiChu) ?>">
            </label>
            <button type="submit" class="nut-chinh" name="btnDatMon" id="guiDon">Xác nhận đặt món</button>
        </form>
        <p class="loi" role="alert" id="loi"><?= hien($loi) ?></p>
    </section>

    <section class="hop" id="traCuu" role="dialog" aria-label="Tra cứu đơn hàng">
        <div class="hang dau-hop">
            <h2>Tra cứu đơn hàng</h2>
            <button class="dong" onclick="dongKhung()" aria-label="Đóng tra cứu">×</button>
        </div>
        <?php if ($don) { ?>
            <button class="lien-ket" onclick="moKhung('donMoi')">Xem đơn vừa đặt #<?= $don['id'] ?> →</button>
        <?php } ?>
        <form method="post" action="index.php">
            <div id="gioTraCuu"></div>
            <label>Số điện thoại đặt món
                <input type="tel" name="sdt_tracuu" value="<?= hien($sdtTra) ?>" required
                    maxlength="10" pattern="0[0-9]{9}" placeholder="Nhập số điện thoại gồm 10 chữ số">
            </label>
            <button type="submit" class="nut-chinh">Xem đơn</button>
        </form>
        <p class="loi"><?= hien($loiTra) ?></p>
        <?php foreach ($ketQuaTra as $ma => $dong) { ?>
            <article class="don-tra">
                <div class="hang">
                    <b>Đơn #<?= $ma ?></b>
                    <strong><?= hien($dong['trang_thai']) ?></strong>
                </div>
                <small><?= hien($dong['ngay_dat']) ?> · <?= hien($dong['hinh_thuc']) ?></small>
                <p><?= hien(implode(', ', $dong['mon'])) ?></p>
                <b>Tổng tiền <?= tien($dong['tong_tien']) ?></b>
            </article>
        <?php } ?>
    </section>

    <?php if ($don) { ?>
        <section class="hop" id="donMoi" role="dialog" aria-label="Đơn hàng vừa đặt">
            <div class="hang dau-hop">
                <h2>Đơn hàng #<?= $don['id'] ?></h2>
                <button class="dong" onclick="dongKhung()" aria-label="Đóng đơn hàng">×</button>
            </div>
            <?php if (!empty($_SESSION['vuaDat'])) { ?>
                <p>Đặt món thành công. Cảm ơn bạn!</p>
            <?php } ?>
            <p><b><?= hien($don['trang_thai']) ?></b> · <?= hien($don['ngay_dat']) ?></p>
            <p><?= hien($don['hinh_thuc']) ?> · <?= hien($don['ban_dia_chi']) ?></p>
            <?php foreach ($chiTiet as $ct) { ?>
                <div class="hang dong-don">
                    <span><?= $ct['so_luong'] ?> × <?= hien($ct['ten_mon']) ?></span>
                    <b><?= tien($ct['thanh_tien']) ?></b>
                </div>
            <?php } ?>
            <p><?= hien($don['ghi_chu']) ?></p>
            <div class="hang tong">Tổng tiền <b><?= tien($don['tong_tien']) ?></b></div>
            <a class="nut-chinh" href="index.php?don=1" onclick="return !gioHang.length || confirm('Tải lại sẽ xóa giỏ hiện tại. Tiếp tục?')">Cập nhật trạng thái</a>
        </section>
    <?php } ?>
</div>

<div id="thongBao" role="status"></div>
<script>
    var monAn = <?= json_encode($thucDon, JSON_UNESCAPED_UNICODE) ?>;
    var anhNoiBat = [0<?php foreach ($noiBat as $id) { echo ', ' . $id; } ?>];
    var anhChinh = <?= json_encode($banner) ?>;
    var gioHang = <?= json_encode($gioCu, JSON_UNESCAPED_UNICODE) ?>;
    var danhMuc = <?= (int)($_GET['danh_muc'] ?? $_GET['danh_muc_id'] ?? 0) ?>;
    var khungDau = "<?= $loi ? 'datMon' : ($traCuu ? 'traCuu' : ($don && isset($_GET['don']) ? 'donMoi' : '')) ?>";
</script>
<?php unset($_SESSION['vuaDat']); ?>
<script src="script.js?v=gn4"></script>
</body>
</html>
