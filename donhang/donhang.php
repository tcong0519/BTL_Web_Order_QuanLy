<?php
if (isset($_GET['hoanthanh'])) {
    $idDon = $_GET['hoanthanh'];
    mysqli_query($conn, "UPDATE don_hang SET trang_thai = 'Đã hoàn thành' WHERE id = $idDon");
    header("Location: admin.php?page_layout=donhang");
    exit;
}

if (isset($_GET['huy'])) {
    $idDon = $_GET['huy'];
    mysqli_query($conn, "UPDATE don_hang SET trang_thai = 'Đã hủy' WHERE id = $idDon");
    header("Location: admin.php?page_layout=donhang");
    exit;
}

$loc = "";
if (isset($_GET['trang_thai'])) {
    $loc = $_GET['trang_thai'];
}

$sql = "SELECT * FROM don_hang";
if ($loc != "") {
    $sql .= " WHERE trang_thai = '$loc'";
}
$sql .= " ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="hop">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <h2 style="margin: 0;">Danh Sách Đơn Khách Đặt</h2>
        <div>
            <a class="nut <?php if ($loc != '') echo 'nut-xam'; ?>" href="admin.php?page_layout=donhang">Tất cả</a>
            <a class="nut <?php if ($loc == 'Chờ xác nhận') { echo 'nut-cam'; } else { echo 'nut-xam'; } ?>" href="admin.php?page_layout=donhang&trang_thai=Chờ xác nhận">Chờ xác nhận</a>
            <a class="nut <?php if ($loc == 'Đã hoàn thành') { echo 'nut-xanh'; } else { echo 'nut-xam'; } ?>" href="admin.php?page_layout=donhang&trang_thai=Đã hoàn thành">Đã hoàn thành</a>
            <a class="nut <?php if ($loc == 'Đã hủy') { echo 'nut-do'; } else { echo 'nut-xam'; } ?>" href="admin.php?page_layout=donhang&trang_thai=Đã hủy">Đã hủy</a>
        </div>
    </div>

    <table>
        <tr>
            <th>Mã đơn</th>
            <th>Ngày đặt</th>
            <th>Khách hàng</th>
            <th>Hình thức & Nơi nhận</th>
            <th>Các món khách chọn</th>
            <th>Tổng vốn</th>
            <th>Tổng thu</th>
            <th>Lãi đơn</th>
            <th>Trạng thái</th>
            <th>Chức năng</th>
        </tr>
        <?php if (mysqli_num_rows($result) == 0) { ?>
            <tr><td colspan="10">Chưa có đơn hàng nào.</td></tr>
        <?php } ?>

        <?php while ($row = mysqli_fetch_assoc($result)) {
            $donId = $row['id'];
            $dsCt = mysqli_query($conn, "SELECT * FROM chi_tiet_don_hang WHERE don_hang_id = $donId");
            $laiDon = $row['tong_tien'] - $row['tong_gia_von'];
        ?>
            <tr>
                <td><b>#<?php echo $row['id']; ?></b></td>
                <td><?php echo $row['ngay_dat']; ?></td>
                <td>
                    <b><?php echo $row['ho_ten']; ?></b><br>
                    <?php echo $row['sdt']; ?>
                </td>
                <td>
                    <b><?php echo $row['hinh_thuc']; ?></b><br>
                    <?php echo $row['ban_dia_chi']; ?>
                    <?php if (!empty($row['ghi_chu'])) { ?>
                        <br><small style="color: #b85c00;">Ghi chú: <?php echo $row['ghi_chu']; ?></small>
                    <?php } ?>
                </td>
                <td style="text-align: left;">
                    <?php while ($ct = mysqli_fetch_assoc($dsCt)) { ?>
                        <div>- <?php echo $ct['ten_mon']; ?> <b>x<?php echo $ct['so_luong']; ?></b> (<?php echo number_format($ct['thanh_tien']); ?>đ)</div>
                    <?php } ?>
                </td>
                <td><?php echo number_format($row['tong_gia_von']); ?>đ</td>
                <td><b><?php echo number_format($row['tong_tien']); ?>đ</b></td>
                <td style="color: green; font-weight: bold;">+<?php echo number_format($laiDon); ?>đ</td>
                <td>
                    <?php if ($row['trang_thai'] == 'Đã hoàn thành') { ?>
                        <span class="ok">Đã hoàn thành</span>
                    <?php } elseif ($row['trang_thai'] == 'Đã hủy') { ?>
                        <span class="loi">Đã hủy</span>
                    <?php } else { ?>
                        <b style="color: #e67e22;">Chờ xác nhận</b>
                    <?php } ?>
                </td>
                <td>
                    <?php if ($row['trang_thai'] == 'Chờ xác nhận') { ?>
                        <a class="nut nut-xanh" href="admin.php?page_layout=donhang&hoanthanh=<?php echo $row['id']; ?>">Hoàn thành</a>
                        <a class="nut nut-cam" href="admin.php?page_layout=donhang&huy=<?php echo $row['id']; ?>">Hủy</a>
                    <?php } ?>
                    <a class="nut nut-do" href="admin.php?page_layout=xoadonhang&id=<?php echo $row['id']; ?>" onclick="return confirm('Xóa đơn hàng này?')">Xóa</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
