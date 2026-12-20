<?php
$loi = "";
if (isset($_POST['tenDanhMuc'])) {
    $tenDanhMuc = $_POST['tenDanhMuc'];
    if (!empty($tenDanhMuc)) {
        $sql = "INSERT INTO danh_muc (ten_danh_muc) VALUES ('$tenDanhMuc')";
        if (mysqli_query($conn, $sql)) {
            header("Location: admin.php?page_layout=danhmuc");
            exit;
        } else {
            $loi = "Thêm danh mục thất bại!";
        }
    } else {
        $loi = "Vui lòng nhập tên danh mục!";
    }
}
?>
<div class="hop" style="width: 420px; margin: 20px auto;">
    <h2>Thêm Danh Mục Mới</h2>
    <form action="admin.php?page_layout=themdanhmuc" method="POST">
        <b>Tên danh mục:</b>
        <input type="text" name="tenDanhMuc" placeholder="VD: Cà phê, Trà trái cây, Món chính...">
        <button type="submit" class="nut nut-xanh">Thêm danh mục</button>
        <a class="nut nut-xam" href="admin.php?page_layout=danhmuc">Quay lại</a>
    </form>
    <?php if ($loi != "") { ?>
        <p class="loi"><?php echo $loi; ?></p>
    <?php } ?>
</div>
