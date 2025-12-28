<?php
require_once 'ketnoi.php';

if (isset($_POST['btn_save'])) {
    $ten = $_POST['ten_san_pham'];
    $gia = $_POST['gia_tien'];
    $loai = $_POST['phan_loai'];
    $anh = $_POST['anh'];
    $chitiet = $_POST['chi_tiet'];

    $sql = "INSERT INTO bang_gear (ten_san_pham, anh, gia_tien, chi_tiet, phan_loai) 
            VALUES ('$ten', '$anh', '$gia', '$chitiet', '$loai')";
    
    if (mysqli_query($con, $sql)) {
        header("Location: read.php");
    } else {
        echo "Lỗi: " . mysqli_error($con);
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Thêm Sản Phẩm</title></head>
<body>
    <h2>THÊM SẢN PHẨM MỚI</h2>
    <form method="POST">
        <p>Tên sản phẩm: <input type="text" name="ten_san_pham" required></p>
        <p>Link ảnh: <input type="text" name="anh"></p>
        <p>Giá tiền: <input type="number" name="gia_tien" required></p>
        <p>Phân loại: 
            <select name="phan_loai">
                <option value="Chuột">Chuột</option>
                <option value="Bàn phím">Bàn phím</option>
                <option value="Tai nghe">Tai nghe</option>
            </select>
        </p>
        <p>Chi tiết: <textarea name="chi_tiet"></textarea></p>
        <button type="submit" name="btn_save">Lưu lại</button>
        <a href="read.php">Hủy</a>
    </form>
</body>
</html>