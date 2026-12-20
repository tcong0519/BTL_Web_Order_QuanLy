<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sql = "SELECT * FROM danh_muc WHERE id = $id";
$result = mysqli_query($conn, $sql);
$dm = mysqli_fetch_assoc($result);

if (!$dm) {
    echo "<div class='hop'><p class='loi'>Không tìm thấy danh mục này!</p><a class='nut nut-xam' href='admin.php?page_layout=danhmuc'>Quay lại</a></div>";
    return;
}

$loi = "";
if (isset($_POST['tenDanhMuc'])) {
    $tenDanhMuc = trim($_POST['tenDanhMuc']);

    if ($tenDanhMuc == "") {
        $loi = "Vui lòng nhập tên danh mục!";
    } else {
        // Kiểm tra trùng tên với các danh mục khác
        $kt = mysqli_query($conn, "SELECT id FROM danh_muc WHERE ten_danh_muc = '$tenDanhMuc' AND id != $id");
        if (mysqli_num_rows($kt) > 0) {
            $loi = "Tên danh mục '$tenDanhMuc' đã được dùng cho nhóm khác!";
        } else {
            $sqlUpdate = "UPDATE danh_muc SET ten_danh_muc = '$tenDanhMuc' WHERE id = $id";
            if (mysqli_query($conn, $sqlUpdate)) {
                header("Location: admin.php?page_layout=danhmuc&tb=sua");
                exit;
            } else {
                $loi = "Cập nhật thất bại!";
            }
        }
    }
}

// Lấy danh sách các món đang thuộc danh mục này
$kqMon = mysqli_query($conn, "SELECT * FROM san_pham WHERE danh_muc_id = $id ORDER BY id ASC");
$soMon = mysqli_num_rows($kqMon);
?>

<style>
    .khung-form-dm { max-width: 540px; margin: 20px auto; }
    .hop-tb-loi { padding: 10px 14px; border-radius: 6px; font-size: 14px; font-weight: bold; margin-bottom: 14px; background-color: #fce8e6; color: #c5221f; border: 1px solid #f6aea9; }
    .ghi-chu-nho { font-size: 12.5px; color: #666; font-style: italic; margin: -6px 0 14px; }
    .duong-ke { border: none; border-top: 1px solid #e5e7eb; margin: 20px 0 16px; }
    .ds-mon-dm { border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden; margin: 10px 0 12px; }
    .dong-mon-dm { display: flex; justify-content: space-between; align-items: center; padding: 10px 14px; border-bottom: 1px solid #eee; font-size: 14px; }
    .dong-mon-dm:last-child { border-bottom: none; }
    .link-xanh { color: #1a73e8; text-decoration: none; font-size: 13.5px; }
    .link-xanh:hover { text-decoration: underline; }
</style>

<div class="hop khung-form-dm">
    <h2 style="margin-top: 0;">Cập Nhật Danh Mục #<?php echo $dm['id']; ?></h2>

    <?php if ($loi != "") { ?>
        <div class="hop-tb-loi"><?php echo $loi; ?></div>
    <?php } ?>

    <form action="admin.php?page_layout=capnhatdanhmuc&id=<?php echo $id; ?>" method="POST">
        <b>Tên danh mục:</b>
        <input type="text" name="tenDanhMuc" value="<?php echo $dm['ten_danh_muc']; ?>">
        <p class="ghi-chu-nho">* Tự động kiểm tra không trùng tên với danh mục khác.</p>

        <button type="submit" class="nut nut-xanh">Cập nhật</button>
        <a class="nut nut-xam" href="admin.php?page_layout=danhmuc">Quay lại</a>
    </form>

    <hr class="duong-ke">

    <h3 style="margin: 0 0 8px; font-size: 16px;">Các món đang thuộc danh mục này (<?php echo $soMon; ?> món)</h3>
    <?php if ($soMon == 0) { ?>
        <p style="color: #777; font-size: 14px; margin: 6px 0 0;">Chưa có món nào trong danh mục này.</p>
    <?php } else { ?>
        <div class="ds-mon-dm">
            <?php while ($m = mysqli_fetch_assoc($kqMon)) { ?>
                <div class="dong-mon-dm">
                    <span><?php echo $m['ten_mon']; ?></span>
                    <div>
                        <b style="margin-right: 12px;"><?php echo number_format($m['gia_ban']); ?>đ</b>
                        <a class="link-xanh" href="admin.php?page_layout=capnhatsanpham&id=<?php echo $m['id']; ?>">Sửa</a>
                    </div>
                </div>
            <?php } ?>
        </div>
        <a class="link-xanh" href="admin.php?page_layout=sanpham&danhmuc_id=<?php echo $id; ?>">Xem tất cả món thuộc danh mục này →</a>
    <?php } ?>
</div>
