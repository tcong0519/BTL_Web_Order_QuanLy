<?php
$tuKhoa = "";
if (isset($_GET['tim'])) {
    $tuKhoa = trim($_GET['tim']);
}

$thongBao = "";
if (isset($_GET['tb'])) {
    if ($_GET['tb'] == 'them') $thongBao = "✓ Đã thêm danh mục mới thành công!";
    if ($_GET['tb'] == 'sua')  $thongBao = "✓ Đã cập nhật danh mục thành công!";
    if ($_GET['tb'] == 'xoa')  $thongBao = "✓ Đã xóa danh mục thành công!";
}

$loi = "";
if (isset($_GET['loi_xoa'])) {
    $loi = "⚠ Không thể xóa danh mục này vì đang có món ăn / đồ uống bên trong!";
}

$sql = "SELECT dm.*, COUNT(sp.id) AS so_mon
        FROM danh_muc dm
        LEFT JOIN san_pham sp ON dm.id = sp.danh_muc_id";
if ($tuKhoa != "") {
    $sql .= " WHERE dm.ten_danh_muc LIKE '%$tuKhoa%'";
}
$sql .= " GROUP BY dm.id ORDER BY dm.id ASC";
$result = mysqli_query($conn, $sql);
?>

<style>
    .dau-hop { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 14px; }
    .dau-hop h2 { margin: 0; }
    .thanh-tim { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; margin-bottom: 14px; }
    .thanh-tim input { width: 250px; margin: 0; }
    .hop-tb { padding: 10px 14px; border-radius: 6px; font-size: 14px; font-weight: bold; margin-bottom: 14px; }
    .hop-tb-ok { background-color: #e6f4ea; color: #137333; border: 1px solid #b7e1cd; }
    .hop-tb-loi { background-color: #fce8e6; color: #c5221f; border: 1px solid #f6aea9; }
    .link-mon { color: #1a73e8; text-decoration: none; font-weight: bold; }
    .link-mon:hover { text-decoration: underline; }
    .nut-khoa { background-color: #e5e7eb; color: #9ca3af; cursor: not-allowed; }
    .ghi-chu { margin: 12px 0 0; font-size: 13px; color: #666; font-style: italic; }
</style>

<div class="hop">
    <div class="dau-hop">
        <h2>Danh Mục Thực Đơn</h2>
        <a class="nut nut-xanh" href="admin.php?page_layout=themdanhmuc">+ Thêm danh mục</a>
    </div>

    <!-- ============= thanh tìm kiếm ========================== -->
    <form action="admin.php" method="GET" class="thanh-tim">
        <input type="hidden" name="page_layout" value="danhmuc">
        <input type="text" name="tim" value="<?php echo $tuKhoa; ?>" placeholder="Tìm tên danh mục...">
        <button type="submit" class="nut">Tìm kiếm</button>
        <?php if ($tuKhoa != "") { ?>
            <a class="nut nut-xam" href="admin.php?page_layout=danhmuc">Tất cả</a>
        <?php } ?>
    </form>

    <?php if ($thongBao != "") { ?>
        <div class="hop-tb hop-tb-ok"><?php echo $thongBao; ?></div>
    <?php } ?>
    <?php if ($loi != "") { ?>
        <div class="hop-tb hop-tb-loi"><?php echo $loi; ?></div>
    <?php } ?>

    <table>
        <tr>
            <th style="width: 70px;">ID</th>
            <th style="text-align: left;">Tên Danh Mục</th>
            <th style="width: 160px;">Số lượng món</th>
            <th style="width: 210px;">Chức năng</th>
        </tr>
        <?php if (mysqli_num_rows($result) == 0) { ?>
            <tr>
                <td colspan="4" style="color: #666;">Không tìm thấy danh mục nào phù hợp.</td>
            </tr>
        <?php } ?>

        <?php while ($row = mysqli_fetch_assoc($result)) {
            $soMon = (int)$row['so_mon'];
        ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td style="text-align: left;"><b><?php echo $row['ten_danh_muc']; ?></b></td>
                <td>
                    <?php if ($soMon > 0) { ?>
                        <a class="link-mon" href="admin.php?page_layout=sanpham&danhmuc_id=<?php echo $row['id']; ?>">
                            <?php echo $soMon; ?> món →
                        </a>
                    <?php } else { ?>
                        <span style="color: #888;">0 món</span>
                    <?php } ?>
                </td>
                <td>
                    <a class="nut nut-cam" href="admin.php?page_layout=capnhatdanhmuc&id=<?php echo $row['id']; ?>">Cập nhật</a>
                    <?php if ($soMon > 0) { ?>
                        <span class="nut nut-khoa" title="Không thể xóa vì đang có <?php echo $soMon; ?> món">🔒 Xóa</span>
                    <?php } else { ?>
                        <a class="nut nut-do" href="admin.php?page_layout=xoadanhmuc&id=<?php echo $row['id']; ?>" onclick="return confirm('Bạn muốn xóa danh mục này?')">Xóa</a>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </table>

    <p class="ghi-chu">* Chỉ cho phép xóa danh mục khi có 0 món để tránh lỗi dữ liệu thực đơn.</p>
</div>
