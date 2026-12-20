<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$kqSp = mysqli_query($conn, "SELECT * FROM san_pham WHERE id = $id");
$sp = mysqli_fetch_assoc($kqSp);

if (!$sp) {
    echo "<div class='hop'><p class='loi'>Không tìm thấy món này!</p><a class='nut nut-xam' href='admin.php?page_layout=sanpham'>Quay lại</a></div>";
    return;
}

$loi = "";
if (isset($_POST['tenMon']) && isset($_POST['danhMucId']) && isset($_POST['giaVon']) && isset($_POST['giaBan'])) {
    $tenMon = trim($_POST['tenMon']);
    $danhMucId = (int)$_POST['danhMucId'];
    $moTa = trim($_POST['moTa']);
    $giaVon = (int)$_POST['giaVon'];
    $giaBan = (int)$_POST['giaBan'];
    $anhCu = $sp['hinh_anh'];
    $target_file = $anhCu;
    $uploadOk = 1;
    $canXoaAnhCu = false;

    // Nếu tích chọn xóa ảnh hiện tại
    if (isset($_POST['xoaAnhCu']) && $_POST['xoaAnhCu'] == 1) {
        $target_file = "";
        $canXoaAnhCu = true;
    }

    // Nếu chọn ảnh mới -> kiểm tra định dạng, lưu ảnh mới & đánh dấu xóa ảnh cũ
    if (isset($_FILES['fileToUpload']['name']) && !empty($_FILES['fileToUpload']['name'])) {
        $target_dir = "upload/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $tenFile = basename($_FILES['fileToUpload']['name']);
        $duoiFile = strtolower(pathinfo($tenFile, PATHINFO_EXTENSION));

        if ($duoiFile != "jpg" && $duoiFile != "jpeg" && $duoiFile != "png" && $duoiFile != "gif" && $duoiFile != "webp") {
            $loi = "Chỉ chấp nhận file ảnh JPG, JPEG, PNG, GIF, WEBP!";
            $uploadOk = 0;
        } else {
            $duongDan = $target_dir . time() . "_" . $tenFile;
            if (move_uploaded_file($_FILES['fileToUpload']['tmp_name'], $duongDan)) {
                $target_file = $duongDan;
                $canXoaAnhCu = true;
            } else {
                $loi = "Tải ảnh mới thất bại!";
                $uploadOk = 0;
            }
        }
    }

    if ($uploadOk == 1) {
        if ($tenMon != "" && $danhMucId > 0 && $giaBan > 0) {
            $sqlUpdate = "UPDATE san_pham
                          SET ten_mon = '$tenMon', danh_muc_id = $danhMucId, mo_ta = '$moTa', gia_von = $giaVon, gia_ban = $giaBan, hinh_anh = '$target_file'
                          WHERE id = $id";
            if (mysqli_query($conn, $sqlUpdate)) {
                // Dọn file ảnh cũ nếu không còn món nào khác dùng chung
                if ($canXoaAnhCu && !empty($anhCu) && $anhCu != $target_file && file_exists($anhCu)) {
                    $ktDungChung = mysqli_query($conn, "SELECT id FROM san_pham WHERE hinh_anh = '$anhCu'");
                    if (mysqli_num_rows($ktDungChung) == 0) {
                        unlink($anhCu);
                    }
                }
                header("Location: admin.php?page_layout=sanpham&tb=sua");
                exit;
            } else {
                $loi = "Cập nhật thất bại!";
            }
        } else {
            $loi = "Vui lòng nhập đầy đủ Tên món và Giá bán lớn hơn 0!";
        }
    }
}

// Đếm số phần đã bán của món này từ các đơn đã hoàn thành
$sqlDaBan = "SELECT SUM(ct.so_luong) AS tong_ban
             FROM chi_tiet_don_hang ct
             JOIN don_hang dh ON ct.don_hang_id = dh.id
             WHERE ct.san_pham_id = $id AND dh.trang_thai = 'Đã hoàn thành'";
$kqBan = mysqli_query($conn, $sqlDaBan);
$dongBan = mysqli_fetch_assoc($kqBan);
$daBan = ($dongBan && $dongBan['tong_ban'] > 0) ? (int)$dongBan['tong_ban'] : 0;

// Tìm ID món trước và món sau để chuyển nhanh
$kqTruoc = mysqli_query($conn, "SELECT id FROM san_pham WHERE id < $id ORDER BY id DESC LIMIT 1");
$monTruoc = mysqli_fetch_assoc($kqTruoc);
$kqSau = mysqli_query($conn, "SELECT id FROM san_pham WHERE id > $id ORDER BY id ASC LIMIT 1");
$monSau = mysqli_fetch_assoc($kqSau);

$dsDm = mysqli_query($conn, "SELECT * FROM danh_muc ORDER BY id ASC");
?>

<style>
    .khung-form-sp { max-width: 640px; margin: 20px auto; }
    .dau-cap-nhat { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 14px; }
    .tieu-de-badge { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .tieu-de-badge h2 { margin: 0; }
    .nhan-da-ban { background-color: #dbeafe; color: #1d4ed8; padding: 4px 10px; border-radius: 20px; font-size: 13px; font-weight: bold; }
    .nut-chuyen { background-color: #fff; color: #333; border: 1px solid #ccc; padding: 6px 11px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; }
    .nut-chuyen:hover { background-color: #f3f4f6; }
    .nut-chuyen-tat { color: #bbb; border-color: #e5e7eb; cursor: default; }
    .hang-2 { display: flex; gap: 14px; flex-wrap: wrap; }
    .hang-2 > div { flex: 1; min-width: 220px; }
    .hop-tb-loi { padding: 10px 14px; border-radius: 6px; font-size: 14px; font-weight: bold; margin-bottom: 14px; background-color: #fce8e6; color: #c5221f; border: 1px solid #f6aea9; }
    .hop-lai { padding: 10px 14px; border-radius: 6px; font-size: 13.5px; font-weight: bold; margin: 2px 0 14px; }
    .lai-ok { background-color: #e6f4ea; color: #137333; border: 1px solid #b7e1cd; }
    .lai-lo { background-color: #fce8e6; color: #c5221f; border: 1px solid #f6aea9; }
    .khung-anh-sua { display: flex; gap: 18px; align-items: flex-start; flex-wrap: wrap; margin-bottom: 16px; }
    .anh-hien-tai { width: 92px; height: 92px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd; display: block; margin: 6px 0; }
    .anh-chua-co { width: 92px; height: 92px; border-radius: 8px; background-color: #eee; color: #888; font-size: 12px; display: flex; align-items: center; justify-content: center; margin: 6px 0; }
    .nhan-xoa-anh { color: #d93025; font-size: 13px; font-weight: bold; cursor: pointer; }
</style>

<div class="hop khung-form-sp">
    <div class="dau-cap-nhat">
        <div class="tieu-de-badge">
            <h2>Cập Nhật Món #<?php echo $sp['id']; ?></h2>
            <span class="nhan-da-ban">Đã bán: <?php echo $daBan; ?> phần</span>
        </div>
        <div style="display: flex; gap: 6px;">
            <?php if ($monTruoc) { ?>
                <a class="nut-chuyen" href="admin.php?page_layout=capnhatsanpham&id=<?php echo $monTruoc['id']; ?>">← Món trước</a>
            <?php } else { ?>
                <span class="nut-chuyen nut-chuyen-tat">← Món trước</span>
            <?php } ?>

            <?php if ($monSau) { ?>
                <a class="nut-chuyen" href="admin.php?page_layout=capnhatsanpham&id=<?php echo $monSau['id']; ?>">Món sau →</a>
            <?php } else { ?>
                <span class="nut-chuyen nut-chuyen-tat">Món sau →</span>
            <?php } ?>
        </div>
    </div>

    <?php if ($loi != "") { ?>
        <div class="hop-tb-loi"><?php echo $loi; ?></div>
    <?php } ?>

    <form action="admin.php?page_layout=capnhatsanpham&id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
        <div class="hang-2">
            <div>
                <b>Tên món:</b>
                <input type="text" name="tenMon" value="<?php echo $sp['ten_mon']; ?>">
            </div>
            <div>
                <b>Danh mục:</b>
                <select name="danhMucId">
                    <?php while ($dm = mysqli_fetch_assoc($dsDm)) { ?>
                        <option value="<?php echo $dm['id']; ?>" <?php if ($dm['id'] == $sp['danh_muc_id']) echo 'selected'; ?>>
                            <?php echo $dm['ten_danh_muc']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <b>Mô tả ngắn:</b>
        <input type="text" name="moTa" value="<?php echo $sp['mo_ta']; ?>">

        <div class="hang-2">
            <div>
                <b>Giá vốn nguyên liệu (VNĐ):</b>
                <input type="number" name="giaVon" id="giaVon" value="<?php echo $sp['gia_von']; ?>" min="0" oninput="tinhLai()">
            </div>
            <div>
                <b>Giá bán cho khách (VNĐ):</b>
                <input type="number" name="giaBan" id="giaBan" value="<?php echo $sp['gia_ban']; ?>" min="1000" oninput="tinhLai()">
            </div>
        </div>

        <div id="hopLai" class="hop-lai lai-ok"></div>

        <div class="khung-anh-sua">
            <div>
                <b>Ảnh hiện tại:</b>
                <?php if (!empty($sp['hinh_anh'])) { ?>
                    <img id="anhXemTruoc" src="<?php echo $sp['hinh_anh']; ?>" class="anh-hien-tai" alt="">
                    <label class="nhan-xoa-anh">
                        <input type="checkbox" name="xoaAnhCu" value="1"> Xóa ảnh hiện tại
                    </label>
                <?php } else { ?>
                    <img id="anhXemTruoc" src="" class="anh-hien-tai" style="display: none;" alt="">
                    <div id="khungTrong" class="anh-chua-co">Chưa có ảnh</div>
                <?php } ?>
            </div>
            <div style="flex: 1; min-width: 240px;">
                <b>Đổi ảnh mới (tự xóa ảnh cũ):</b>
                <input type="file" name="fileToUpload" accept="image/*" onchange="xemTruocAnh(this)">
                <div style="font-size: 12.5px; color: #666; font-style: italic; margin-top: -6px;">* Bỏ trống nếu muốn giữ nguyên ảnh cũ</div>
            </div>
        </div>

        <button type="submit" class="nut nut-xanh">Lưu cập nhật</button>
        <a class="nut nut-xam" href="admin.php?page_layout=sanpham">Quay lại</a>
    </form>
</div>

<script>
function tinhLai() {
    var giaVon = Number(document.getElementById("giaVon").value) || 0;
    var giaBan = Number(document.getElementById("giaBan").value) || 0;
    var hop = document.getElementById("hopLai");
    var lai = giaBan - giaVon;
    var phanTram = (giaBan > 0) ? ((lai / giaBan) * 100).toFixed(1) : 0;

    if (lai > 0) {
        hop.className = "hop-lai lai-ok";
        hop.innerHTML = "✓ Lãi hiện tại: +" + lai.toLocaleString("vi-VN") + "đ / món (Biên lợi nhuận: " + phanTram + "%)";
    } else {
        hop.className = "hop-lai lai-lo";
        hop.innerHTML = "⚠ Cảnh báo lỗ / hòa vốn: " + lai.toLocaleString("vi-VN") + "đ / món (" + phanTram + "%)";
    }
}

function xemTruocAnh(input) {
    if (input.files && input.files[0]) {
        var img = document.getElementById("anhXemTruoc");
        var trong = document.getElementById("khungTrong");
        img.src = URL.createObjectURL(input.files[0]);
        img.style.display = "block";
        if (trong) {
            trong.style.display = "none";
        }
    }
}

tinhLai();
</script>
