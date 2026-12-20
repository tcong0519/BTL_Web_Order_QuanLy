<div class="hop">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2 style="margin: 0;">Danh Mục Thực Đơn</h2>
        <a class="nut nut-xanh" href="admin.php?page_layout=themdanhmuc">+ Thêm danh mục</a>
    </div>
    <p style="color: #666; font-size: 14px;">
        Tùy mô hình quán: nếu là quán cafe thì thêm nhóm đồ uống (Cà phê, Trà...); nếu là quán ăn thì thêm nhóm đồ ăn (Cơm, Phở, Lẩu...).
    </p>

    <?php
    $sql = "SELECT * FROM danh_muc ORDER BY id ASC";
    $result = mysqli_query($conn, $sql);
    ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Tên Danh Mục</th>
            <th>Chức năng</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><b><?php echo $row['ten_danh_muc']; ?></b></td>
                <td>
                    <a class="nut nut-cam" href="admin.php?page_layout=capnhatdanhmuc&id=<?php echo $row['id']; ?>">Cập nhật</a>
                    <a class="nut nut-do" href="admin.php?page_layout=xoadanhmuc&id=<?php echo $row['id']; ?>" onclick="return confirm('Bạn muốn xóa danh mục này?')">Xóa</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
