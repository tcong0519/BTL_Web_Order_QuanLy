<?php
// Kết nối cơ sở dữ liệu web_order
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "web_order";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
mysqli_set_charset($conn, "utf8mb4");
?>
