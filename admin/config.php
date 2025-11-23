<?php
if (!defined('BASE_URL')) {
  define('BASE_URL', '/Lamborghini1/');
}
$servername = "localhost";
$db_username = "root";
$db_password = ""; // nếu MySQL có mật khẩu thì điền vào
$dbname = "quanlyxe"; // ⚠️ ĐỔI từ quanlyxe → lamborghini

$conn = new mysqli($servername, $db_username, $db_password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
$conn->set_charset("utf8");
?>
