# 🛒 Web Quản Lý Bán Linh Kiện Gaming Gear (PHP Thuần)

Đây là bài tập lớn môn Lập trình Web, xây dựng một website quản lý bán hàng đơn giản sử dụng ngôn ngữ PHP và cơ sở dữ liệu MySQL.

## 🚀 Tính năng chính
- **Đăng nhập quản trị viên (Admin Login):** Bảo mật quyền truy cập.
- **Quản lý sản phẩm (CRUD):**
  - Xem danh sách sản phẩm (tên, giá, ảnh, phân loại).
  - Thêm sản phẩm mới.
  - Sửa thông tin sản phẩm.
  - Xóa sản phẩm.
- **Giao diện:** Đơn giản, dễ sử dụng.

## 🛠️ Công nghệ sử dụng
- **Ngôn ngữ:** PHP
- **Cơ sở dữ liệu:** MySQL
- **Giao diện:** HTML/CSS cơ bản

## ⚙️ Hướng dẫn cài đặt (Chạy trên XAMPP)

1. **Tải mã nguồn:**
   - Tải file ZIP hoặc clone repo này về máy tính.
   - Giải nén vào thư mục `htdocs` của XAMPP (ví dụ: `C:\xampp\htdocs\Web-Ban-Linh-Kien-PHP`).

2. **Cài đặt Cơ sở dữ liệu:**
   - Mở **phpMyAdmin** (`http://localhost/phpmyadmin`).
   - Tạo database mới (ví dụ tên là `baitaplon`).
   - Chọn tab **Import (Nhập)** và chọn file `sql_database.sql` có trong code tải về để tạo bảng.

3. **Cấu hình kết nối:**
   - Mở file `ketnoi.php`.
   - Kiểm tra thông tin kết nối (mặc định XAMPP là user: `root`, pass: để trống).

4. **Chạy trang web:**
   - Mở trình duyệt và truy cập: `http://localhost/Web-Ban-Linh-Kien-PHP/login.php`

## 🔑 Tài khoản Admin mặc định
- **Tài khoản:** `admin`
- **Mật khẩu:** `123`

---
*Dự án được thực hiện bởi [Tên Của Bạn]*
