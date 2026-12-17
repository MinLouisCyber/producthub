# HuMi (ProductHub) – Cài đặt trên XAMPP cho Windows

Project đã có bản sao dữ liệu trong `database/producthub_fashion.sql`. Để chạy trên máy khác với dữ liệu đã xuất, **chỉ nhập file này** và sao chép cả thư mục ảnh.

## 1. Chuẩn bị XAMPP

1. Cài XAMPP có PHP 8.1 trở lên.
2. Mở **XAMPP Control Panel**, nhấn **Start** ở hai dòng **Apache** và **MySQL**.
3. Khi cả hai đã chạy, mở [phpMyAdmin](http://localhost/phpmyadmin/) để kiểm tra.

## 2. Sao chép mã nguồn

Giải nén hoặc chép thư mục `producthub` vào `C:\xampp\htdocs\`. Nếu cài XAMPP ở nơi khác, dùng thư mục `htdocs` của bản cài đó.

Kiểm tra các đường dẫn sau để tránh giải nén thừa một cấp thư mục.

```text
C:\xampp\htdocs\producthub\
├── .htaccess
├── app\
├── config\
├── database\
│   └── producthub_fashion.sql
└── public\
    ├── index.php
    ├── assets\
    └── uploads\
```

Giữ nguyên các file `.htaccess`. Sao chép cả `public/assets/` và `public/uploads/` vì cơ sở dữ liệu chỉ lưu đường dẫn ảnh.

## 3. Nhập dữ liệu bằng phpMyAdmin

1. Mở [phpMyAdmin](http://localhost/phpmyadmin/), chọn **Mới (New)** ở cột bên trái.
2. Đặt tên cơ sở dữ liệu là `producthub_fashion`, chọn `utf8mb4_unicode_ci` rồi nhấn **Tạo (Create)**.
3. Chọn `producthub_fashion` ở cột bên trái, mở tab **Nhập (Import)**.
4. Nhấn **Chọn tệp**, chọn `C:\xampp\htdocs\producthub\database\producthub_fashion.sql`.
5. Giữ định dạng **SQL**, kéo xuống cuối trang và nhấn **Nhập (Import)**.
6. Kiểm tra đủ 4 bảng gồm `categories`, `products`, `product_attributes` và `users`.

Nếu cơ sở dữ liệu đã có bảng, hãy sao lưu trước. Để giữ dữ liệu hiện có, tạo một cơ sở dữ liệu trống với tên khác, nhập bản sao vào đó rồi cập nhật tên ở bước 4.

## 4. Kiểm tra kết nối MySQL

Nếu máy dùng các giá trị mặc định dưới đây, chuyển thẳng sang bước 5.

| Thông số            | Mặc định             |
| ------------------- | -------------------- |
| Máy chủ             | `127.0.0.1`          |
| Cổng MySQL          | `3306`               |
| Cơ sở dữ liệu       | `producthub_fashion` |
| Tên đăng nhập MySQL | `root`               |
| Mật khẩu MySQL      | Để trống             |

Nếu cấu hình máy khác, sao chép `config/local.example.php` thành `config/local.php`. Mở bản sao và sửa các giá trị tương ứng, chẳng hạn `port` nếu MySQL chạy ở cổng khác hoặc `password` nếu có mật khẩu. Giữ thông tin đăng nhập riêng trên máy của bạn.

## 5. Mở và kiểm tra website

- [Trang cửa hàng](http://localhost/producthub/) — kiểm tra danh sách và ảnh sản phẩm.
- [Trang đăng nhập](http://localhost/producthub/index.php?route=login) — dùng tài khoản quản trị và mật khẩu đã dùng trên máy cũ tại thời điểm xuất dữ liệu.
- [Trang quản trị](http://localhost/producthub/index.php?route=dashboard) — sau khi đăng nhập, mở **Sản phẩm** để kiểm tra dữ liệu.

Nếu Apache chạy ở cổng 8080, thay `localhost` bằng `localhost:8080` trong các liên kết trên.

## Xử lý lỗi thường gặp

| Hiện tượng                                    | Cách kiểm tra                                                                                                                                               |
| --------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Lỗi 404 hoặc 403 khi mở cửa hàng              | Kiểm tra `producthub/public/index.php`, file `producthub/.htaccess` và cấu hình Apache cho phép `mod_rewrite` cùng `AllowOverride All` trong thư mục dự án. |
| Lỗi kết nối dữ liệu                           | Kiểm tra MySQL đang chạy, tên cơ sở dữ liệu, cổng và thông tin trong `config/local.php`.                                                                    |
| Báo bảng đã tồn tại khi nhập SQL              | Dừng nhập lại và kiểm tra cơ sở dữ liệu đang chọn. Dùng một cơ sở dữ liệu trống nếu cần nhập lại từ đầu.                                                    |
| Thiếu ảnh hoặc không tải được ảnh lên         | Kiểm tra hai thư mục ảnh ở bước 2 và quyền ghi của Apache đối với `public/uploads/`.                                                                        |
| Báo thiếu hàm PHP hoặc trình điều khiển MySQL | Kiểm tra các tiện ích `pdo_mysql`, `mbstring`, `fileinfo` trong `php.ini` của Apache. Khởi động lại Apache sau khi chỉnh.                                   |

## Tài khoản admin

admin:Admin@123
