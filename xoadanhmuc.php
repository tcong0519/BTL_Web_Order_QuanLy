<?php
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM danh_muc WHERE id = $id");
header("Location: admin.php?page_layout=danhmuc");
?>
