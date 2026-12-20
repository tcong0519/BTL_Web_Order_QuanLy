<?php
$loi = "";
$thongBao = "";

if (isset($_POST['tenMon']) && isset($_POST['danhMucId']) && isset($_POST['giaVon']) && isset($_POST['giaBan'])) {
    $tenMon = trim($_POST['tenMon']);
    $danhMucId = (int)$_POST['danhMucId'];
    $moTa = trim($_POST['moTa']);
    $giaVon = (int)$_POST['giaVon'];
    $giaBan = (int)$_POST['giaBan'];
    $target_file = "";
    $uploadOk = 1;

    // Kiểm tra và tải ảnh lên thư mục upload/
    if (isset($_FILES["fileToUpload"]["name"]) && !empty($_FILES["fileToUpload"]["name"])) {
        $target_dir = "upload/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $tenFile = basename($_FILES["fileToUpload"]["name"]);
        $duoiFile = strtolower(pathinfo($tenFile, PATHINFO_EXTENSION));

        if ($duoiFile != "jpg" && $duoiFile != "jpeg" && $duoiFile != "png" && $duoiFile != "gif" && $duoiFile != "webp") {
            $loi = "Chỉ chấp nhận file ảnh JPG, JPEG, PNG, GIF, WEBP!";
            $uploadOk = 0;
        } else {
            $duongDan = $target_dir . time() . "_" . $tenFile;
            if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $duongDan)) {
                $target_file = $duongDan;
            } else {
                $loi = "Tải ảnh lên thất bại!";
                $uploadOk = 0;
            }
        }
    }

    if ($uploadOk == 1) {
        if ($tenMon != "" && $danhMucId > 0 && $giaBan > 0) {
            $sql = "INSERT INTO san_pham (danh_muc_id, ten_mon, mo_ta, gia_von, gia_ban, hinh_anh)
                    VALUES ($danhMucId, '$tenMon', '$moTa', $giaVon, $giaBan, '$target_file')";
            if (mysqli_query($conn, $sql)) {
                if (isset($_POST['btnThemTiep'])) {
                    $thongBao = "✓ Đã thêm món '$tenMon'! Bạn có thể nhập tiếp món mới bên dưới.";
                } else {
                    header("Location: admin.php?page_layout=sanpham&tb=them");
                    exit;
                }
            } else {
                $loi = "Thêm sản phẩm thất bại!";
            }
        } else {
            $loi = "Vui lòng nhập đầy đủ Tên món, Danh mục và Giá bán lớn hơn 0!";
        }
    }
}

$dsDm = mysqli_query($conn, "SELECT * FROM danh_muc ORDER BY id ASC");
?>

<style>
    .khung-form-sp { max-width: 620px; margin: 20px auto; }
    .hang-2 { display: flex; gap: 14px; flex-wrap: wrap; }
    .hang-2 > div { flex: 1; min-width: 220px; }
    .hop-tb { padding: 10px 14px; border-radius: 6px; font-size: 14px; font-weight: bold; margin-bottom: 14px; }
    .hop-tb-ok { background-color: #e6f4ea; color: #137333; border: 1px solid #b7e1cd; }
    .hop-tb-loi { background-color: #fce8e6; color: #c5221f; border: 1px solid #f6aea9; }
    .hop-lai { padding: 10px 14px; border-radius: 6px; font-size: 13.5px; font-weight: bold; margin: 2px 0 14px; }
    .lai-ok { background-color: #e6f4ea; color: #137333; border: 1px solid #b7e1cd; }
    .lai-lo { background-color: #fce8e6; color: #c5221f; border: 1px solid #f6aea9; }
    .hang-anh { display: flex; gap: 16px; align-items: flex-start; flex-wrap: wrap; margin-bottom: 14px; }
    .o-xem-truoc { width: 105px; text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 6px; background-color: #fafafa; }
    .o-xem-truoc img { width: 90px; height: 90px; object-fit: cover; border-radius: 6px; display: none; margin: 0 auto 4px; }
    .o-xem-truoc .anh-trong { width: 90px; height: 90px; border-radius: 6px; background-color: #eee; color: #888; font-size: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 4px; }
    .nut-xanh-duong { background-color: #2563eb; }
    .hang-nut { display: flex; gap: 8px; flex-wrap: wrap; }
</style>

<div class="hop khung-form-sp">
    <h2 style="margin-top: 0;">Thêm Món Mới</h2>

    <?php if ($thongBao != "") { ?>
        <div class="hop-tb hop-tb-ok"><?php echo $thongBao; ?></div>
    <?php } ?>
    <?php if ($loi != "") { ?>
        <div class="hop-tb hop-tb-loi"><?php echo $loi; ?></div>
    <?php } ?>

    <form action="admin.php?page_layout=themsanpham" method="POST" enctype="multipart/form-data">
        <div class="hang-2">
            <div>
                <b>Tên món:</b>
                <input type="text" name="tenMon" placeholder="VD: Cà phê muối, Phở bò tái...">
            </div>
            <div>
                <b>Danh mục:</b>
                <select name="danhMucId">
                    <?php while ($dm = mysqli_fetch_assoc($dsDm)) { ?>
                        <option value="<?php echo $dm['id']; ?>"><?php echo $dm['ten_danh_muc']; ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <b>Mô tả ngắn:</b>
        <input type="text" name="moTa" placeholder="Mô tả hương vị hoặc thành phần...">

        <div class="hang-2">
            <div>
                <b>Giá vốn nguyên liệu (VNĐ):</b>
                <input type="number" name="giaVon" id="giaVon" value="10000" min="0" oninput="tinhLai()">
            </div>
            <div>
                <b>Giá bán cho khách (VNĐ):</b>
                <input type="number" name="giaBan" id="giaBan" value="30000" min="1000" oninput="tinhLai()">
            </div>
        </div>

        <div id="hopLai" class="hop-lai lai-ok"></div>

        <div class="hang-anh">
            <div style="flex: 1; min-width: 240px;">
                <b>Hình ảnh món (JPG, PNG, WEBP):</b>
                <input type="file" name="fileToUpload" accept="image/*" onchange="xemTruocAnh(this)">
                <div style="font-size: 12.5px; color: #666; font-style: italic; margin-top: -6px;">* Tự kiểm tra định dạng ảnh hợp lệ</div>
            </div>
            <div class="o-xem-truoc">
                <img id="anhXemTruoc" src="" alt="">
                <div id="khungTrong" class="anh-trong">Chưa có ảnh</div>
                <small style="color: #555;">Xem trước ảnh</small>
            </div>
        </div>

        <div class="hang-nut">
            <button type="submit" name="btnThem" class="nut nut-xanh">Thêm món</button>
            <button type="submit" name="btnThemTiep" class="nut nut-xanh-duong">Lưu & Thêm tiếp</button>
            <a class="nut nut-xam" href="admin.php?page_layout=sanpham">Quay lại</a>
        </div>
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
        hop.innerHTML = "✓ Dự kiến lãi: +" + lai.toLocaleString("vi-VN") + "đ / món (Biên lợi nhuận: " + phanTram + "%)";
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
        trong.style.display = "none";
    }
}

tinhLai();
</script>
