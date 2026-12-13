# MyIdol

Website hỗ trợ streamer quản lý hoạt động livestream và kết nối với người hâm mộ. Dự án dùng PHP, PDO, MariaDB/MySQL và HTML/CSS/JavaScript, hướng tới chạy local bằng XAMPP.

## Yêu cầu

- Windows 10/11 64-bit.
- XAMPP cài tại `C:\xampp`, gồm Apache, PHP, MariaDB và phpMyAdmin.
- Git để lấy mã nguồn. Dự án chưa cần Composer hay thư viện PHP bên ngoài.

XAMPP hiện cung cấp cả MariaDB thay cho MySQL. Ứng dụng kết nối bằng PDO MySQL và dùng các kiểu dữ liệu tương thích MySQL/MariaDB.

## Chạy local

1. Mở XAMPP Control Panel, bật **MySQL** (MariaDB).
2. Mở `http://localhost/phpmyadmin`, chọn tab **Import**, tải lên file `database/schema.sql`.
3. Sao chép `.env.example` thành `.env` ở thư mục gốc. Nếu thiết lập MariaDB local khác mặc định, cập nhật `DB_USER` và `DB_PASSWORD` trong `.env`. Không commit file `.env`.
4. Mở PowerShell tại thư mục dự án và chạy:

   ```powershell
   C:\xampp\php\php.exe -S 127.0.0.1:8000 -t public
   ```

5. Mở `http://127.0.0.1:8000`.

Trang nền hiển thị trạng thái kết nối DB. Không dùng cấu hình tài khoản mặc định của XAMPP cho môi trường công khai.

## Cấu trúc chính

- `public/`: điểm vào web và tài nguyên tĩnh.
- `src/`: cấu hình môi trường và kết nối PDO.
- `database/schema.sql`: schema nền ban đầu.
- `AGENTS.md`, `DESIGN.md`, `ROADMAP.md`: quy tắc làm việc, thiết kế và lộ trình.

Chưa có chức năng đăng nhập/đặt lịch. Những tính năng đó sẽ được làm ở các giai đoạn tiếp theo sau khi chủ dự án duyệt từng giai đoạn.
