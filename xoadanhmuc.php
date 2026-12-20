<?php
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Kiểm tra xem danh mục còn món nào không trước khi xóa
    $kt = mysqli_query($conn, "SELECT id FROM san_pham WHERE danh_muc_id = $id");
    if (mysqli_num_rows($kt) > 0) {
        header("Location: admin.php?page_layout=danhmuc&loi_xoa=1");
        exit;
    }

    mysqli_query($conn, "DELETE FROM danh_muc WHERE id = $id");
}
header("Location: admin.php?page_layout=danhmuc&tb=xoa");
exit;
?>
