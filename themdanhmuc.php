<?php
$loi = "";
$thongBao = "";

if (isset($_POST['tenDanhMuc'])) {
    $tenDanhMuc = trim($_POST['tenDanhMuc']);

    if ($tenDanhMuc == "") {
        $loi = "Vui lòng nhập tên danh mục!";
    } else {
        // Kiểm tra trùng tên danh mục
        $kt = mysqli_query($conn, "SELECT id FROM danh_muc WHERE ten_danh_muc = '$tenDanhMuc'");
        if (mysqli_num_rows($kt) > 0) {
            $loi = "Tên danh mục '$tenDanhMuc' đã tồn tại!";
        } else {
            $sql = "INSERT INTO danh_muc (ten_danh_muc) VALUES ('$tenDanhMuc')";
            if (mysqli_query($conn, $sql)) {
                if (isset($_POST['btnThemTiep'])) {
                    $thongBao = "✓ Đã thêm danh mục '$tenDanhMuc'! Bạn có thể nhập tiếp bên dưới.";
                } else {
                    header("Location: admin.php?page_layout=danhmuc&tb=them");
                    exit;
                }
            } else {
                $loi = "Thêm danh mục thất bại!";
            }
        }
    }
}
?>

<style>
    .khung-form-dm { max-width: 520px; margin: 20px auto; }
    .hop-tb { padding: 10px 14px; border-radius: 6px; font-size: 14px; font-weight: bold; margin-bottom: 14px; }
    .hop-tb-ok { background-color: #e6f4ea; color: #137333; border: 1px solid #b7e1cd; }
    .hop-tb-loi { background-color: #fce8e6; color: #c5221f; border: 1px solid #f6aea9; }
    .ghi-chu-nho { font-size: 12.5px; color: #666; font-style: italic; margin: -6px 0 14px; }
    .nhom-goi-y { display: flex; flex-wrap: wrap; gap: 8px; margin: 8px 0 18px; }
    .chip-goi-y { padding: 6px 12px; border-radius: 20px; border: 1px solid #ccc; background-color: #f4f6f8; color: #333; font-size: 13px; cursor: pointer; }
    .chip-goi-y:hover { background-color: #e5e7eb; }
    .nut-xanh-duong { background-color: #2563eb; }
    .hang-nut { display: flex; gap: 8px; flex-wrap: wrap; }
</style>

<div class="hop khung-form-dm">
    <h2 style="margin-top: 0;">Thêm Danh Mục Mới</h2>

    <?php if ($thongBao != "") { ?>
        <div class="hop-tb hop-tb-ok"><?php echo $thongBao; ?></div>
    <?php } ?>
    <?php if ($loi != "") { ?>
        <div class="hop-tb hop-tb-loi"><?php echo $loi; ?></div>
    <?php } ?>

    <form action="admin.php?page_layout=themdanhmuc" method="POST">
        <b>Tên danh mục:</b>
        <input type="text" name="tenDanhMuc" id="tenDanhMuc" placeholder="VD: Trà sữa, Bánh ngọt...">
        <p class="ghi-chu-nho">* Tự động kiểm tra tránh thêm trùng tên danh mục đã có.</p>

        <b>Gợi ý nhanh (bấm để điền):</b>
        <div class="nhom-goi-y">
            <button type="button" class="chip-goi-y" onclick="chonGoiY('Trà sữa')">+ Trà sữa</button>
            <button type="button" class="chip-goi-y" onclick="chonGoiY('Bánh ngọt')">+ Bánh ngọt</button>
            <button type="button" class="chip-goi-y" onclick="chonGoiY('Nước ép')">+ Nước ép</button>
            <button type="button" class="chip-goi-y" onclick="chonGoiY('Đồ ăn vặt')">+ Đồ ăn vặt</button>
        </div>

        <div class="hang-nut">
            <button type="submit" name="btnThem" class="nut nut-xanh">Thêm danh mục</button>
            <button type="submit" name="btnThemTiep" class="nut nut-xanh-duong">Lưu & Thêm tiếp</button>
            <a class="nut nut-xam" href="admin.php?page_layout=danhmuc">Quay lại</a>
        </div>
    </form>
</div>

<script>
function chonGoiY(ten) {
    document.getElementById("tenDanhMuc").value = ten;
}
</script>
