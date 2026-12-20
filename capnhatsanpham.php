<?php
$id = $_GET['id'];
$kqSp = mysqli_query($conn, "SELECT * FROM san_pham WHERE id = $id");
$sp = mysqli_fetch_assoc($kqSp);

$loi = "";
if (isset($_POST['tenMon']) && isset($_POST['danhMucId']) && isset($_POST['giaVon']) && isset($_POST['giaBan'])) {
    $tenMon = $_POST['tenMon'];
    $danhMucId = $_POST['danhMucId'];
    $moTa = $_POST['moTa'];
    $giaVon = $_POST['giaVon'];
    $giaBan = $_POST['giaBan'];
    $target_file = $sp['hinh_anh'];

    
    if ($_FILES['fileToUpload']['error'] == 0) {
        $duongDan = "upload/" . $_FILES['fileToUpload']['name'];
        if (move_uploaded_file($_FILES['fileToUpload']['tmp_name'], $duongDan)) {
            $target_file = $duongDan;
        }
    }

    if ($tenMon != "" && $danhMucId > 0 && $giaBan > 0) {
        $sqlUpdate = "UPDATE san_pham
                      SET ten_mon = '$tenMon', danh_muc_id = $danhMucId, mo_ta = '$moTa', gia_von = $giaVon, gia_ban = $giaBan, hinh_anh = '$target_file'
                      WHERE id = $id";
        if (mysqli_query($conn, $sqlUpdate)) {
            header("Location: admin.php?page_layout=sanpham");
            exit;
        } else {
            $loi = "Cập nhật thất bại!";
        }
    } else {
        $loi = "Vui lòng nhập đầy đủ Tên món và Giá bán!";
    }
}

$dsDm = mysqli_query($conn, "SELECT * FROM danh_muc");
?>
<div class="hop" style="width: 480px; margin: 20px auto;">
    <h2>Cập Nhật Món</h2>
    <form action="admin.php?page_layout=capnhatsanpham&id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
        <b>Tên món:</b>
        <input type="text" name="tenMon" value="<?php echo $sp['ten_mon']; ?>">

        <b>Danh mục:</b>
        <select name="danhMucId">
            <?php while ($dm = mysqli_fetch_assoc($dsDm)) { ?>
                <option value="<?php echo $dm['id']; ?>" <?php if ($dm['id'] == $sp['danh_muc_id']) echo 'selected'; ?>>
                    <?php echo $dm['ten_danh_muc']; ?>
                </option>
            <?php } ?>
        </select>

        <b>Mô tả ngắn:</b>
        <input type="text" name="moTa" value="<?php echo $sp['mo_ta']; ?>">

        <b>Giá vốn nguyên liệu (VNĐ):</b>
        <input type="number" name="giaVon" value="<?php echo $sp['gia_von']; ?>">

        <b>Giá bán cho khách (VNĐ):</b>
        <input type="number" name="giaBan" value="<?php echo $sp['gia_ban']; ?>">

        <?php if (!empty($sp['hinh_anh'])) { ?>
            <p>Ảnh hiện tại:<br><img src="<?php echo $sp['hinh_anh']; ?>" width="100" style="border-radius: 6px; margin-top: 4px;"></p>
        <?php } ?>

        <b>Đổi ảnh mới (bỏ trống nếu giữ ảnh cũ):</b>
        <input type="file" name="fileToUpload">

        <button type="submit" class="nut nut-xanh">Lưu cập nhật</button>
        <a class="nut nut-xam" href="admin.php?page_layout=sanpham">Quay lại</a>
    </form>
    <?php if ($loi != "") { ?>
        <p class="loi"><?php echo $loi; ?></p>
    <?php } ?>
</div>
