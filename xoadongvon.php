<?php
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM dong_von WHERE id = $id");
header("Location: admin.php?page_layout=dongvon");
?>
