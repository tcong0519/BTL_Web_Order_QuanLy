<?php
// File được nạp trong admin.php sau khi đăng nhập.
if (!isset($_SESSION['admin_id'], $cauHinh)) {
    exit;
}

function chuGD($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

$_SESSION['maGiaoDien'] ??= bin2hex(random_bytes(24));
$loi = '';
$boMau = [
    ['Cà phê', '#fdf6ec', '#5a3825'],
    ['Đất nung', '#fff5ee', '#963e29'],
    ['Matcha', '#f1f8e9', '#31603a'],
    ['Mật ong', '#fffaea', '#925514'],
    ['Biển xanh', '#eff6ff', '#1e3a8a'],
    ['Mận chín', '#fff5f7', '#853458'],
    ['Trà đen', '#f5f4ef', '#263931'],
    ['Hoa tím', '#f9f6ff', '#62438c']
];
$loaiQuan = ['Quán Cafe & Đồ Uống', 'Quán Trà Sữa & Nước Ép', 'Quán Ăn & Nhà Hàng', 'Quán Cafe & Quán Ăn'];
if (!in_array($cauHinh['loai_hinh'], $loaiQuan)) {
    $loaiQuan[] = $cauHinh['loai_hinh'];
}

// Dùng lại ảnh có trong dự án và ảnh sản phẩm do quán tải lên.
$khoAnh = [
    'anh/logo-goc-nho.jpg' => 'Logo Góc Nhỏ',
    'anh/banner.jpg' => 'Hạt cà phê',
    'anh/bac-xiu-cot-dua.jpg' => 'Bạc xỉu cốt dừa',
    'anh/tra-dao-cam-sa.jpg' => 'Trà đào cam sả',
    'anh/banh-mi-chao.jpg' => 'Bánh mì chảo đặc biệt',
    'anh/ca-phe-den-da.jpg' => 'Cà phê đen đá',
    'anh/ca-phe-sua-da.jpg' => 'Cà phê sữa đá',
    'anh/mi-y-sot-bo-bam.jpg' => 'Mì Ý sốt bò bằm'
];
$monMau = [];
$sanPham = $conn->query("SELECT ten_sp, gia_ban, danh_muc_id, hinh_anh FROM san_pham
    WHERE trang_thai = 1 ORDER BY danh_muc_id, id DESC");
foreach ($sanPham as $sp) {
    if ($sp['hinh_anh'] && is_file(__DIR__ . '/' . $sp['hinh_anh'])) {
        $khoAnh[$sp['hinh_anh']] = $sp['ten_sp'];
        if (!isset($monMau[$sp['danh_muc_id']]) && count($monMau) < 3) {
            $monMau[$sp['danh_muc_id']] = $sp;
        }
    }
}
foreach (['logo', 'banner'] as $cot) {
    $anh = $cauHinh[$cot];
    if ($anh && !isset($khoAnh[$anh])) {
        $khoAnh[$anh] = 'Ảnh ' . $cot . ' hiện tại';
    }
}

// Khi đổi ảnh chỉ thay đường dẫn, không xóa file cũ.
function luuAnhQuan($file, $ten, $chon, &$loi) {
    if ($loi != '' || !$file || $file['error'] == UPLOAD_ERR_NO_FILE) {
        return $chon;
    }
    $duoi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($file['error'] != UPLOAD_ERR_OK) {
        $loi = 'Không tải được ' . $ten . '. Vui lòng kiểm tra dung lượng ảnh.';
    } elseif (!in_array($duoi, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true) || !getimagesize($file['tmp_name'])) {
        $loi = 'Hãy chọn ảnh JPG, PNG, GIF hoặc WEBP.';
    } else {
        $dich = 'upload/' . uniqid($ten . '_') . '.' . $duoi;
        if (move_uploaded_file($file['tmp_name'], __DIR__ . '/' . $dich)) {
            return $dich;
        }
        $loi = 'Không lưu được ảnh ' . $ten . '.';
    }
    return $chon;
}

if (isset($_POST['btnLuuGiaoDien'])) {
    $tenQuan = trim($_POST['tenQuan'] ?? '');
    $loaiHinh = $_POST['loaiHinh'] ?? '';
    $moTa = trim($_POST['moTa'] ?? '');
    $diaChi = trim($_POST['diaChi'] ?? '');
    $mauNenMoi = $_POST['mauNen'] ?? '';
    $mauNutMoi = $_POST['mauChuDao'] ?? '';
    $logoMoi = $_POST['logo'] ?? '';
    $biaMoi = $_POST['banner'] ?? '';

    if (!hash_equals($_SESSION['maGiaoDien'], $_POST['maForm'] ?? '')) {
        $loi = 'Phiên chỉnh sửa hết hạn. Hãy tải lại trang.';
    } elseif ($tenQuan == '' || mb_strlen($tenQuan) > 100 || !in_array($loaiHinh, $loaiQuan)) {
        $loi = 'Vui lòng kiểm tra tên và loại hình quán.';
    } elseif (mb_strlen($moTa) > 255 || mb_strlen($diaChi) > 255) {
        $loi = 'Mỗi dòng thông tin chỉ được dài tối đa 255 ký tự.';
    } elseif (!preg_match('/^#[0-9a-f]{6}$/i', $mauNenMoi) || !preg_match('/^#[0-9a-f]{6}$/i', $mauNutMoi)) {
        $loi = 'Màu đã chọn không hợp lệ.';
    } elseif (($logoMoi && !isset($khoAnh[$logoMoi])) || ($biaMoi && !isset($khoAnh[$biaMoi]))) {
        $loi = 'Ảnh không có trong thư viện của quán.';
    }
    $logoMoi = luuAnhQuan($_FILES['fileLogo'] ?? null, 'logo', $logoMoi, $loi);
    $biaMoi = luuAnhQuan($_FILES['fileBanner'] ?? null, 'banner', $biaMoi, $loi);

    if ($loi == '') {
        $conn->execute_query("UPDATE cau_hinh SET ten_quan = ?, loai_hinh = ?, mo_ta = ?,
            dia_chi_lien_he = ?, logo = ?, banner = ?, mau_nen = ?, mau_chu_dao = ? WHERE id = 1",
            [$tenQuan, $loaiHinh, $moTa, $diaChi, $logoMoi, $biaMoi, $mauNenMoi, $mauNutMoi]);
        $_SESSION['daLuuGiaoDien'] = true;
        header('Location: admin.php?page_layout=giaodien');
        exit;
    }
}
?>

<style>
.gd {
    color: #37271e;
    font-size: 14px;
}
.gd .dong, .gd .bo-mau, .gd .dau-mau, .gd .ds-mau {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}
.gd .dong {
    justify-content: space-between;
}
.gd h2, .gd h3, .gd p {
    margin: 0;
}
.gd h2 {
    font-size: 25px;
}
.gd h3 {
    font-size: 17px;
}
.gd p {
    line-height: 1.6;
    margin-top: 7px;
}
.gd .goi-y {
    color: #6f6359;
    font-size: 13px;
}
.gd .cot {
    display: grid;
    grid-template-columns: minmax(0, 45fr) minmax(0, 55fr);
    gap: 22px;
    align-items: start;
    margin-top: 20px;
}
.gd .hop-trang {
    border-radius: 16px;
    border-color: #e6e1da;
    margin: 0 0 14px;
}
.gd .cap {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}
.gd label {
    display: block;
    margin-top: 14px;
}
.gd input, .gd select {
    width: 100%;
    min-width: 0;
    font: 14px Arial;
    color: #392c23;
}
.gd input[type], .gd select {
    margin: 6px 0 0;
    background: white;
    padding: 10px;
    border: 1px solid #ded6cc;
    border-radius: 8px;
}
.gd input[type=color] {
    height: 42px;
    padding: 4px;
    cursor: pointer;
}
.gd button {
    cursor: pointer;
}
.gd .nut {
    padding: 12px 18px;
    border-radius: 24px;
}
.gd .nut-nhe {
    background: #f5f0e9;
    color: #4c372a;
    border: none;
    padding: 9px 12px;
    border-radius: 16px;
    font-weight: bold;
}
.gd .bo-mau {
    margin-top: 15px;
    gap: 7px;
}
.gd .bo-mau button {
    display: flex;
    align-items: center;
    gap: 6px;
    background: white;
    border: 1px solid #e6dfd7;
    padding: 6px 9px;
    border-radius: 18px;
}
.gd .bo-mau button:hover {
    border-color: #694729;
}
.gd .bo-mau span {
    width: 17px;
    height: 17px;
    border-radius: 50%;
}
.gd .xem {
    position: sticky;
    top: 12px;
}
.gd #khungXemTruoc {
    width: 100%;
    padding: 16px;
    margin: 18px auto 0;
    border-radius: 13px;
    overflow-wrap: anywhere;
    border: 1px solid #e6ded3;
}
.gd #khungXemTruoc.nho {
    max-width: 350px;
}
.gd img {
    object-fit: cover;
    display: block;
}
#xtLogo {
    width: 34px;
    height: 34px;
    border-radius: 50%;
}
.gd .dau-mau {
    flex-wrap: nowrap;
}
.gd .ten-mau {
    font: bold 20px Georgia,serif;
    flex: 1;
}
.gd #xtNut, .gd .xt-them {
    padding: 8px 12px;
    font-size: 12px;
    font-weight: bold;
    color: white;
    border-radius: 20px;
}
.gd .bia-mau {
    position: relative;
    overflow: hidden;
    margin: 14px 0 22px;
    color: white;
    background: #382312;
    border-radius: 12px;
}
#xtAnh {
    position: absolute;
    width: 100%;
    height: 100%;
}
.gd .bia-mau div {
    position: relative;
    padding: 25px 18px;
    background: linear-gradient(90deg,#200f04dc,transparent);
}
.gd .bia-mau b {
    font: normal 26px Georgia, serif;
}
.gd .bia-mau i {
    color: #ffdbad;
}
.gd .bia-mau p {
    font-size: 12px;
}
.gd .ds-mau {
    align-items: stretch;
    margin: 12px 0 20px;
    flex-wrap: nowrap;
    overflow-x: auto;
}
.gd .mon-mau {
    background: #ffffff72;
    flex: 1;
    min-width: 112px;
    border-radius: 10px;
    font-size: 13px;
    padding-bottom: 10px;
}
.gd .mon-mau img {
    width: 100%;
    aspect-ratio: 1.55;
    border-radius: 10px 10px 0 0;
}
.gd .mon-mau p, .gd .mon-mau .dong {
    margin: 8px 8px 0;
}
.gd .xt-them {
    padding: 5px 9px;
}
.gd .nho .mon-mau {
    flex: 0 0 78%;
}
.gd .toi-mau .mon-mau {
    background: #392f27;
}
#xtDiaChi {
    font-size: 12px;
}
@media (max-width: 940px) {
    .gd .cot {
        grid-template-columns: 100%;
    }
    .gd .xem {
        position: static;
    }
}
@media (max-width: 510px) {
    .gd .cap {
        grid-template-columns: 100%;
        gap: 0;
    }
    .gd .hop-trang, .gd #khungXemTruoc {
        padding: 12px;
    }
    .gd .ten-mau {
        font-size: 16px;
    }
    .gd input[type=file] {
        font-size: 12px;
    }
    .gd .mon-mau {
        flex: 0 0 80%;
    }
}
</style>

<div class="gd">
    <form action="admin.php?page_layout=giaodien" method="post" enctype="multipart/form-data"
        onsubmit="return xacNhanGo()">
        <input type="hidden" name="maForm" value="<?= chuGD($_SESSION['maGiaoDien']) ?>">
        <div class="dong">
            <div>
                <h2>Giao diện cửa hàng</h2>
                <p class="goi-y">Chọn màu và hình ảnh rồi xem thử trước khi lưu.</p>
            </div>
            <button class="nut" type="submit" name="btnLuuGiaoDien">Lưu thay đổi</button>
        </div>
        <?php if ($loi) { ?>
            <p class="loi"><?= chuGD($loi) ?></p>
        <?php } elseif (!empty($_SESSION['daLuuGiaoDien'])) { ?>
            <p class="ok">Đã lưu giao diện. <a href="index.php" target="_blank">Xem trang chủ ↗</a></p>
        <?php } ?>
        <?php unset($_SESSION['daLuuGiaoDien']); ?>

        <div class="cot">
            <div>
                <section class="hop-trang">
                    <h3>Thông tin quán</h3>
                    <label>Tên quán
                        <input type="text" id="ipTenQuan" name="tenQuan" maxlength="100" required
                            oninput="capNhatXemTruoc()" value="<?= chuGD($cauHinh['ten_quan']) ?>">
                    </label>
                    <label>Loại hình
                        <select name="loaiHinh" id="ipLoai" onchange="capNhatXemTruoc()">
                            <?php foreach ($loaiQuan as $loai) { ?>
                                <option <?= $loai == $cauHinh['loai_hinh'] ? 'selected' : '' ?>><?= chuGD($loai) ?></option>
                            <?php } ?>
                        </select>
                    </label>
                    <label>Mô tả và giờ mở cửa
                        <input type="text" id="ipMoTa" name="moTa" maxlength="255"
                            value="<?= chuGD($cauHinh['mo_ta']) ?>" oninput="capNhatXemTruoc()">
                    </label>
                    <label>Địa chỉ và số điện thoại
                        <input type="text" id="ipDiaChi" name="diaChi" maxlength="255"
                            value="<?= chuGD($cauHinh['dia_chi_lien_he']) ?>" oninput="capNhatXemTruoc()">
                    </label>
                </section>

                <section class="hop-trang">
                    <div class="dong">
                        <h3>Màu sắc</h3>
                        <button type="button" class="nut-nhe" onclick="chonBoMau('#fdf6ec', '#5a3825')">Màu mặc định</button>
                    </div>
                    <div class="cap">
                        <label>Màu nền
                            <input type="color" name="mauNen" id="ipMauNen"
                                oninput="capNhatXemTruoc()" value="<?= chuGD($cauHinh['mau_nen']) ?>">
                        </label>
                        <label>Màu chủ đạo
                            <input type="color" name="mauChuDao" id="ipMauChuDao"
                                oninput="capNhatXemTruoc()" value="<?= chuGD($cauHinh['mau_chu_dao']) ?>">
                        </label>
                    </div>
                    <div class="bo-mau">
                        <?php foreach ($boMau as $mau) { ?>
                            <button type="button" onclick="chonBoMau('<?= $mau[1] ?>','<?= $mau[2] ?>')">
                                <span style="background:<?= $mau[2] ?>"></span><?= $mau[0] ?>
                            </button>
                        <?php } ?>
                    </div>
                </section>

                <section class="hop-trang">
                    <h3>Logo và banner</h3>
                    <p class="goi-y">Chọn ảnh có sẵn để xem ngay. Nếu chọn tệp từ máy, quán sẽ dùng tệp đó sau khi lưu.</p>
                    <?php foreach (['logo' => 'Logo', 'banner' => 'Banner'] as $cot => $nhan) { ?>
                        <div class="cap">
                            <label><?= $nhan ?> có sẵn
                                <select name="<?= $cot ?>" id="<?= $cot ?>" onchange="capNhatXemTruoc()">
                                    <option value="">Gỡ <?= $nhan ?></option>
                                    <?php foreach ($khoAnh as $duongDan => $tenAnh) { ?>
                                        <option value="<?= chuGD($duongDan) ?>"
                                            <?= $duongDan == $cauHinh[$cot] ? 'selected' : '' ?>><?= chuGD($tenAnh) ?></option>
                                    <?php } ?>
                                </select>
                            </label>
                            <label>Tải <?= $cot ?> mới
                                <input name="file<?= $nhan ?>" id="file<?= $nhan ?>" type="file" accept=".jpg,.jpeg,.png,.gif,.webp">
                            </label>
                        </div>
                    <?php } ?>
                </section>
            </div>
            <section class="hop-trang xem">
                <div class="dong">
                    <h3>Xem trước</h3>
                    <div>
                        <button type="button" class="nut-nhe" id="nutDoiMay" onclick="doiMay()">Điện thoại</button>
                        <button type="button" class="nut-nhe" id="nutDoiMau" onclick="doiMau()">Chế độ tối</button>
                    </div>
                </div>
                <div id="khungXemTruoc">
                    <div class="dau-mau">
                        <img id="xtLogo" alt="">
                        <span class="ten-mau" id="xtTenMenu"></span>
                        <span id="xtNut">Giỏ hàng</span>
                    </div>
                    <div class="bia-mau">
                        <img id="xtAnh" alt="">
                        <div>
                            <b>Một chút cà phê,<br><i>một góc bình yên.</i></b>
                            <p id="xtMoTa"></p>
                        </div>
                    </div>
                    <b class="ten-mau">Món nổi bật</b>
                    <div class="ds-mau">
                        <?php foreach ($monMau as $sp) { ?>
                            <div class="mon-mau">
                                <img src="<?= chuGD($sp['hinh_anh']) ?>" alt="">
                                <p><?= chuGD($sp['ten_sp']) ?></p>
                                <div class="dong">
                                    <b><?= number_format($sp['gia_ban'], 0, ',', '.') ?>đ</b>
                                    <span class="xt-them">+</span>
                                </div>
                            </div>
                        <?php } ?>
                        <?php if (!$monMau) { ?>
                            <p>Chưa có món đang bán kèm ảnh.</p>
                        <?php } ?>
                    </div>
                    <b id="xtLoai"></b>
                    <p id="xtDiaChi"></p>
                </div>
                <p class="goi-y">Bản xem thử thu nhỏ dùng món đang bán. Chỉ nút Lưu thay đổi mới cập nhật trang khách.</p>
            </section>
        </div>
        <button type="submit" class="nut" name="btnLuuGiaoDien">Lưu thay đổi</button>
    </form>
</div>

<script>
var toi = false;
var nho = false;
var coLogo = <?= empty($cauHinh['logo']) ? 'false' : 'true' ?>;
var coBanner = <?= empty($cauHinh['banner']) ? 'false' : 'true' ?>;

function o(id) {
    return document.getElementById(id);
}

function doiMay() {
    nho = !nho;
    o("nutDoiMay").textContent = nho ? "Máy tính" : "Điện thoại";
    capNhatXemTruoc();
}

function doiMau() {
    toi = !toi;
    o("nutDoiMau").textContent = toi ? "Chế độ sáng" : "Chế độ tối";
    capNhatXemTruoc();
}

function chonBoMau(nen, nut) {
    o("ipMauNen").value = nen;
    o("ipMauChuDao").value = nut;
    toi = false;
    o("nutDoiMau").textContent = "Chế độ tối";
    capNhatXemTruoc();
}

function xemAnh(id, duongDan) {
    o(id).style.display = duongDan ? "block" : "none";
    if (duongDan) {
        o(id).src = duongDan;
    }
}

function capNhatXemTruoc() {
    var khung = o("khungXemTruoc");
    var mauNut = toi ? "#824d2a" : o("ipMauChuDao").value;
    khung.className = (nho ? "nho " : "") + (toi ? "toi-mau" : "");
    khung.style.backgroundColor = toi ? "#1b1714" : o("ipMauNen").value;
    khung.style.color = toi ? "#fff4e3" : "#332219";
    o("xtNut").style.backgroundColor = mauNut;
    var nut = document.getElementsByClassName("xt-them");
    for (var i = 0; i < nut.length; i++) {
        nut[i].style.backgroundColor = mauNut;
    }
    o("xtTenMenu").textContent = o("ipTenQuan").value.split(" - ")[0];
    o("xtTenMenu").style.color = toi ? "#ffcf92" : mauNut;
    o("xtLoai").textContent = o("ipLoai").value;
    o("xtMoTa").textContent = o("ipMoTa").value;
    o("xtDiaChi").textContent = o("ipDiaChi").value;
    xemAnh("xtLogo", o("logo").value);
    xemAnh("xtAnh", o("banner").value);
}

function xacNhanGo() {
    var goLogo = coLogo && !o("logo").value && !o("fileLogo").value;
    var goBanner = coBanner && !o("banner").value && !o("fileBanner").value;
    if (goLogo || goBanner) {
        var ten = goLogo && goBanner ? "logo và banner" : (goLogo ? "logo" : "banner");
        return confirm("Gỡ " + ten + " khỏi trang chủ? Ảnh gốc vẫn được giữ lại.");
    }
    return true;
}
capNhatXemTruoc();
</script>
