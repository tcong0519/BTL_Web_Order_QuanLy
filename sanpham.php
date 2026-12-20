<div class="hop">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2 style="margin: 0;">Danh Sách Sản Phẩm / Món</h2>
        <a class="nut nut-xanh" href="admin.php?page_layout=themsanpham">+ Thêm món mới</a>
    </div>

    <?php
    $sql = "SELECT sp.*, dm.ten_danh_muc 
            FROM san_pham sp 
            LEFT JOIN danh_muc dm ON sp.danh_muc_id = dm.id 
            ORDER BY sp.id DESC";
    $result = mysqli_query($conn, $sql);
    ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Hình ảnh</th>
            <th>Tên món</th>
            <th>Danh mục</th>
            <th>Mô tả</th>
            <th>Giá vốn</th>
            <th>Giá bán</th>
            <th>Lãi / 1 món</th>
            <th>Chức năng</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { 
            $lai = $row['gia_ban'] - $row['gia_von'];
        ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td>
                    <?php if (!empty($row['hinh_anh'])) { ?>
                        <img src="<?php echo $row['hinh_anh']; ?>" width="70" height="52" style="object-fit: cover; border-radius: 6px;">
                    <?php } else { ?>
                        <span style="color: #888;">Chưa có</span>
                    <?php } ?>
                </td>
                <td><b><?php echo $row['ten_mon']; ?></b></td>
                <td><?php echo $row['ten_danh_muc']; ?></td>
                <td><?php echo $row['mo_ta']; ?></td>
                <td><?php echo number_format($row['gia_von']); ?>đ</td>
                <td><b><?php echo number_format($row['gia_ban']); ?>đ</b></td>
                <td style="color: green; font-weight: bold;">+<?php echo number_format($lai); ?>đ</td>
                <td>
                    <a class="nut nut-cam" href="admin.php?page_layout=capnhatsanpham&id=<?php echo $row['id']; ?>">Cập nhật</a>
                    <a class="nut nut-do" href="admin.php?page_layout=xoasanpham&id=<?php echo $row['id']; ?>" onclick="return confirm('Bạn muốn xóa món này?')">Xóa</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
