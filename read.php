<?php
session_start();
if (!isset($_SESSION['user_login'])) { header("Location: login.php"); exit(); }
require_once 'ketnoi.php';

$sql = "SELECT * FROM bang_gear";
$result = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Quản Lý Kho Hàng</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        img { max-width: 100px; }
    </style>
</head>
<body>
    <h1>DANH SÁCH SẢN PHẨM</h1>
    <p>Admin: <?php echo $_SESSION['ho_ten']; ?> | <a href="logout.php">Đăng xuất</a></p>
    <a href="create.php">+ Thêm Sản Phẩm</a>
    <br><br>
    <table>
        <tr>
            <th>Tên</th>
            <th>Ảnh</th>
            <th>Giá</th>
            <th>Loại</th>
            <th>Hành động</th>
        </tr>
        <?php
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['ten_san_pham'] . "</td>";
            echo "<td><img src='" . $row['anh'] . "'></td>";
            echo "<td>" . number_format($row['gia_tien']) . " VNĐ</td>";
            echo "<td>" . $row['phan_loai'] . "</td>";
            echo "<td>
                    <a href='update.php?id=" . $row['id'] . "'>Sửa</a> | 
                    <a href='delete.php?id=" . $row['id'] . "'>Xóa</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>