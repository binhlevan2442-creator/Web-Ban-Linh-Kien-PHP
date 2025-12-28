<?php
session_start();
if (!isset($_SESSION['user_login'])) { header("Location: login.php"); exit(); }
require_once 'ketnoi.php';

$id = $_GET['id'];
$row = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM bang_gear WHERE id=$id"));

if (isset($_POST['btn_update'])) {
    $ten = $_POST['ten'];
    $gia = $_POST['gia'];
    $anh = $_POST['anh'];
    
    $sql = "UPDATE bang_gear SET ten_san_pham='$ten', gia_tien='$gia', anh='$anh' WHERE id=$id";
    if (mysqli_query($con, $sql)) header("Location: read.php");
}
?>
<form method="POST">
    Tên: <input type="text" name="ten" value="<?php echo $row['ten_san_pham']; ?>"><br>
    Giá: <input type="number" name="gia" value="<?php echo $row['gia_tien']; ?>"><br>
    Link Ảnh: <input type="text" name="anh" value="<?php echo $row['anh']; ?>"><br>
    <button type="submit" name="btn_update">Cập nhật</button>
</form>