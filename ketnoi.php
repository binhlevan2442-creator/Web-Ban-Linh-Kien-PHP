<?php
// THÔNG TIN DATABASE ONLINE
$host = "db4free.net";       // Điền Host
$user = "tên_user_của_bạn";  // Điền User
$pass = "mật_khẩu_của_bạn";  // Điền Pass
$dbname = "tên_db_của_bạn";  // Điền tên DB (Lưu ý: Không phải "baitaplon")

$con = mysqli_connect($host, $user, $pass, $dbname);

if (!$con) {
    die("Lỗi kết nối: " . mysqli_connect_error());
}
mysqli_set_charset($con, "utf8mb4");
?>