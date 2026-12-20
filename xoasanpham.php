<?php
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Lấy đường dẫn ảnh hiện tại của món trước khi xóa
    $kqAnh = mysqli_query($conn, "SELECT hinh_anh FROM san_pham WHERE id = $id");
    $sp = mysqli_fetch_assoc($kqAnh);
    $anhCu = ($sp) ? $sp['hinh_anh'] : "";

    mysqli_query($conn, "DELETE FROM san_pham WHERE id = $id");

    // Xóa file ảnh cũ trong upload/ nếu không còn món nào khác dùng chung ảnh này
    if (!empty($anhCu) && file_exists($anhCu)) {
        $ktDungChung = mysqli_query($conn, "SELECT id FROM san_pham WHERE hinh_anh = '$anhCu'");
        if (mysqli_num_rows($ktDungChung) == 0) {
            unlink($anhCu);
        }
    }
}
header("Location: admin.php?page_layout=sanpham&tb=xoa");
exit;
?>
