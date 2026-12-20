<?php
$id = $_GET['id'];
$sql = "SELECT * FROM danh_muc WHERE id = $id";
$result = mysqli_query($conn, $sql);
$dm = mysqli_fetch_assoc($result);

$loi = "";
if (isset($_POST['tenDanhMuc'])) {
    $tenDanhMuc = $_POST['tenDanhMuc'];
    if (!empty($tenDanhMuc)) {
        $sqlUpdate = "UPDATE danh_muc SET ten_danh_muc = '$tenDanhMuc' WHERE id = $id";
        if (mysqli_query($conn, $sqlUpdate)) {
            header("Location: admin.php?page_layout=danhmuc");
            exit;
        } else {
            $loi = "Cập nhật thất bại!";
        }
    } else {
        $loi = "Vui lòng nhập tên danh mục!";
    }
}
?>
<div class="hop" style="width: 420px; margin: 20px auto;">
    <h2>Cập Nhật Danh Mục</h2>
    <form action="admin.php?page_layout=capnhatdanhmuc&id=<?php echo $id; ?>" method="POST">
        <b>Tên danh mục:</b>
        <input type="text" name="tenDanhMuc" value="<?php echo $dm['ten_danh_muc']; ?>">
        <button type="submit" class="nut nut-xanh">Cập nhật</button>
        <a class="nut nut-xam" href="admin.php?page_layout=danhmuc">Quay lại</a>
    </form>
    <?php if ($loi != "") { ?>
        <p class="loi"><?php echo $loi; ?></p>
    <?php } ?>
</div>
