<?php
// 1. Xử lý nút Nhân bản món (tạo nhanh 1 bản sao)
if (isset($_GET['nhanban_id'])) {
    $idGoc = (int)$_GET['nhanban_id'];
    $kqGoc = mysqli_query($conn, "SELECT * FROM san_pham WHERE id = $idGoc");
    $goc = mysqli_fetch_assoc($kqGoc);
    if ($goc) {
        $dmId = (int)$goc['danh_muc_id'];
        $tenMoi = $goc['ten_mon'] . " (Bản sao)";
        $moTa = $goc['mo_ta'];
        $giaVon = (int)$goc['gia_von'];
        $giaBan = (int)$goc['gia_ban'];
        $hinhAnh = $goc['hinh_anh'];

        $sqlCopy = "INSERT INTO san_pham (danh_muc_id, ten_mon, mo_ta, gia_von, gia_ban, hinh_anh)
                    VALUES ($dmId, '$tenMoi', '$moTa', $giaVon, $giaBan, '$hinhAnh')";
        mysqli_query($conn, $sqlCopy);
    }
    header("Location: admin.php?page_layout=sanpham&tb=nhanban");
    exit;
}

// 2. Thông báo sau thao tác
$thongBao = "";
if (isset($_GET['tb'])) {
    if ($_GET['tb'] == 'them')    $thongBao = "✓ Đã thêm món mới thành công!";
    if ($_GET['tb'] == 'sua')     $thongBao = "✓ Đã cập nhật thông tin món thành công!";
    if ($_GET['tb'] == 'xoa')     $thongBao = "✓ Đã xóa món khỏi thực đơn!";
    if ($_GET['tb'] == 'nhanban') $thongBao = "✓ Đã nhân bản món thành công!";
}

// 3. Nhận dữ liệu tìm kiếm, lọc danh mục & sắp xếp
$tuKhoa = isset($_GET['tim']) ? trim($_GET['tim']) : "";
$locDm = isset($_GET['danhmuc_id']) ? (int)$_GET['danhmuc_id'] : 0;
$sapXep = isset($_GET['sap_xep']) ? $_GET['sap_xep'] : "moi_nhat";

$sql = "SELECT sp.*, dm.ten_danh_muc
        FROM san_pham sp
        LEFT JOIN danh_muc dm ON sp.danh_muc_id = dm.id
        WHERE 1 = 1";

if ($tuKhoa != "") {
    $sql .= " AND sp.ten_mon LIKE '%$tuKhoa%'";
}
if ($locDm > 0) {
    $sql .= " AND sp.danh_muc_id = $locDm";
}

if ($sapXep == "gia_tang") {
    $sql .= " ORDER BY sp.gia_ban ASC";
} elseif ($sapXep == "gia_giam") {
    $sql .= " ORDER BY sp.gia_ban DESC";
} elseif ($sapXep == "lai_cao") {
    $sql .= " ORDER BY (sp.gia_ban - sp.gia_von) DESC";
} else {
    $sql .= " ORDER BY sp.id DESC";
}

$result = mysqli_query($conn, $sql);
$dsDm = mysqli_query($conn, "SELECT * FROM danh_muc ORDER BY id ASC");
?>

<style>
    .dau-hop { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 14px; }
    .dau-hop h2 { margin: 0; }
    .thanh-loc { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; margin-bottom: 14px; }
    .thanh-loc input { width: 220px; margin: 0; }
    .thanh-loc select { width: auto; min-width: 175px; margin: 0; }
    .hop-tb-ok { padding: 10px 14px; border-radius: 6px; font-size: 14px; font-weight: bold; margin-bottom: 14px; background-color: #e6f4ea; color: #137333; border: 1px solid #b7e1cd; }
    .anh-sp { width: 54px; height: 54px; object-fit: cover; border-radius: 6px; display: block; margin: 0 auto; }
    .mo-ta-nho { font-size: 12.5px; color: #666; margin-top: 2px; }
    .nut-xanh-duong { background-color: #2563eb; }
    .ghi-chu { margin: 12px 0 0; font-size: 13px; color: #666; font-style: italic; }
</style>

<div class="hop">
    <div class="dau-hop">
        <h2>Danh Sách Sản Phẩm / Món</h2>
        <a class="nut nut-xanh" href="admin.php?page_layout=themsanpham">+ Thêm món mới</a>
    </div>

    <form action="admin.php" method="GET" class="thanh-loc">
        <input type="hidden" name="page_layout" value="sanpham">
        <input type="text" name="tim" value="<?php echo $tuKhoa; ?>" placeholder="Tìm tên món...">

        <select name="danhmuc_id">
            <option value="0">Tất cả danh mục</option>
            <?php while ($dm = mysqli_fetch_assoc($dsDm)) { ?>
                <option value="<?php echo $dm['id']; ?>" <?php if ($locDm == $dm['id']) echo "selected"; ?>>
                    <?php echo $dm['ten_danh_muc']; ?>
                </option>
            <?php } ?>
        </select>

        <select name="sap_xep">
            <option value="moi_nhat" <?php if ($sapXep == "moi_nhat") echo "selected"; ?>>Sắp xếp: Mới nhất</option>
            <option value="gia_tang" <?php if ($sapXep == "gia_tang") echo "selected"; ?>>Giá bán: Thấp đến cao</option>
            <option value="gia_giam" <?php if ($sapXep == "gia_giam") echo "selected"; ?>>Giá bán: Cao đến thấp</option>
            <option value="lai_cao"  <?php if ($sapXep == "lai_cao")  echo "selected"; ?>>Lãi cao nhất</option>
        </select>

        <button type="submit" class="nut">Lọc</button>
        <?php if ($tuKhoa != "" || $locDm > 0 || $sapXep != "moi_nhat") { ?>
            <a class="nut nut-xam" href="admin.php?page_layout=sanpham">Đặt lại</a>
        <?php } ?>
    </form>

    <?php if ($thongBao != "") { ?>
        <div class="hop-tb-ok"><?php echo $thongBao; ?></div>
    <?php } ?>

    <table>
        <tr>
            <th style="width: 55px;">ID</th>
            <th style="width: 80px;">Hình ảnh</th>
            <th style="text-align: left;">Tên món</th>
            <th>Danh mục</th>
            <th>Giá vốn</th>
            <th>Giá bán</th>
            <th>Lãi / 1 món</th>
            <th style="width: 245px;">Chức năng</th>
        </tr>
        <?php if (mysqli_num_rows($result) == 0) { ?>
            <tr>
                <td colspan="8" style="color: #666;">Không có món nào phù hợp.</td>
            </tr>
        <?php } ?>

        <?php while ($row = mysqli_fetch_assoc($result)) {
            $lai = $row['gia_ban'] - $row['gia_von'];
            $phanTram = ($row['gia_ban'] > 0) ? round(($lai / $row['gia_ban']) * 100) : 0;
        ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td>
                    <?php if (!empty($row['hinh_anh'])) { ?>
                        <img src="<?php echo $row['hinh_anh']; ?>" class="anh-sp" alt="">
                    <?php } else { ?>
                        <span style="color: #888; font-size: 12px;">Chưa có</span>
                    <?php } ?>
                </td>
                <td style="text-align: left;">
                    <b><?php echo $row['ten_mon']; ?></b>
                    <?php if (!empty($row['mo_ta'])) { ?>
                        <div class="mo-ta-nho"><?php echo $row['mo_ta']; ?></div>
                    <?php } ?>
                </td>
                <td><?php echo $row['ten_danh_muc']; ?></td>
                <td><?php echo number_format($row['gia_von']); ?>đ</td>
                <td><b><?php echo number_format($row['gia_ban']); ?>đ</b></td>
                <td>
                    <?php if ($lai > 0) { ?>
                        <b style="color: #188038;">+<?php echo number_format($lai); ?>đ (<?php echo $phanTram; ?>%)</b>
                    <?php } else { ?>
                        <b style="color: #d93025;"><?php echo number_format($lai); ?>đ (Cảnh báo lỗ)</b>
                    <?php } ?>
                </td>
                <td>
                    <a class="nut nut-xanh-duong" href="admin.php?page_layout=sanpham&nhanban_id=<?php echo $row['id']; ?>" onclick="return confirm('Nhân bản món này?')">Nhân bản</a>
                    <a class="nut nut-cam" href="admin.php?page_layout=capnhatsanpham&id=<?php echo $row['id']; ?>">Cập nhật</a>
                    <a class="nut nut-do" href="admin.php?page_layout=xoasanpham&id=<?php echo $row['id']; ?>" onclick="return confirm('Bạn muốn xóa món này?')">Xóa</a>
                </td>
            </tr>
        <?php } ?>
    </table>

    <p class="ghi-chu">* Khi xóa món, hệ thống tự động dọn ảnh cũ trong thư mục upload/ để tránh file rác.</p>
</div>
