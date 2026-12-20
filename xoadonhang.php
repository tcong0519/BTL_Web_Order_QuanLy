<?php
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM chi_tiet_don_hang WHERE don_hang_id = $id");
mysqli_query($conn, "DELETE FROM don_hang WHERE id = $id");
header("Location: admin.php?page_layout=donhang");
?>
