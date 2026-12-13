# MYIDOL – Kế hoạch triển khai đề xuất

**Thời gian mục tiêu:** 16/11/2026 – 25/01/2027 (10 tuần)  
**Trạng thái:** Chủ dự án đã yêu cầu tiếp tục sau Giai đoạn 0; Giai đoạn 1 đang triển khai. XAMPP bị Windows Application Control chặn nên chưa thể kiểm thử runtime/database.
**Repo lúc khảo sát:** Thư mục chưa có file dự án và chưa phải Git repository. Chưa phát hiện công nghệ đã được triển khai. Stack dưới đây là mục tiêu theo yêu cầu, không phải kết quả kiểm chứng từ code hiện có.

## Kết quả khảo sát ban đầu

- Thư mục làm việc hiện không có mã nguồn, cấu hình, schema/database dump hay tài liệu dự án.
- Không tìm thấy `AGENTS.md` có sẵn; file quy tắc mới trong repo được lập cùng kế hoạch này.
- `git status` và lịch sử commit không thể đọc vì thư mục chưa được khởi tạo Git.
- Stack yêu cầu: PHP, MySQL, PDO, HTML/CSS/JavaScript, XAMPP; chat dùng polling; chatbot dùng API nhưng chưa chọn nhà cung cấp.
- Kết luận: đây là điểm khởi đầu mới. Cần xác nhận khả năng cài XAMPP/PHP/MySQL trên máy trước khi nghiệm thu các phần chạy thật.

## Lộ trình 10 tuần

| Tuần / thời gian | Giai đoạn | Phạm vi | Tiêu chí nghiệm thu |
|---|---|---|---|
| 1 · 16–22/11 | 0. Khảo sát và thiết kế | Chốt yêu cầu, vai trò, luồng chính, kiến trúc PHP thuần, mô hình dữ liệu, rủi ro và kế hoạch kiểm thử. Chưa viết code ứng dụng. | Chủ dự án duyệt phạm vi; Use Case, ERD, kiến trúc và kế hoạch giai đoạn được xem xét; các giả định/chỗ chưa rõ được ghi lại. |
| 2 · 23–29/11 | 1. Nền tảng | Cấu trúc thư mục, cấu hình môi trường an toàn, kết nối PDO, schema/migration SQL ban đầu, bố cục responsive dùng chung. | Cài được trên XAMPP theo hướng dẫn; ứng dụng kết nối MySQL; schema tạo mới được; trang nền tảng hiển thị trên desktop và mobile; không lộ thông tin cấu hình. |
| 3 · 30/11–06/12 | 2. Tài khoản và phân quyền | Đăng ký/đăng nhập/đăng xuất, vai trò Admin/Streamer/Fan, hồ sơ cơ bản, session và giới hạn đăng nhập. | Luồng tài khoản chạy với ba vai trò; mật khẩu được hash; endpoint bị chặn đúng quyền; kiểm tra CSRF và truy cập trái phép. |
| 4 · 07–13/12 | 3. Streamer và lịch | Hồ sơ streamer, game, lịch livestream, tạo/cập nhật slot, bật/tắt nhận đặt. | Streamer quản lý được dữ liệu của mình; kiểm tra dữ liệu ngày giờ và xung đột; tài khoản khác không sửa được dữ liệu đó. |
| 5 · 14–20/12 | 4. Fan, tìm kiếm, Follow và Book Slot | Tìm streamer, Follow/Unfollow, xem lịch, tạo yêu cầu đặt slot và theo dõi trạng thái. | Fan thao tác được các luồng; slot không bị đặt vượt khả năng; kiểm tra quyền và trạng thái ở server; dữ liệu ràng buộc đúng streamer. |
| 6 · 21–27/12 | 5. Thanh toán và hoàn tiền | Đơn đặt, thông tin QR do streamer cấu hình, xác nhận thủ công, từ chối, yêu cầu hủy/hoàn tiền, lịch sử giao dịch. | Trạng thái giao dịch chuyển theo quy tắc; có nhật ký; không tự xác nhận từ ảnh, không giả lập giao dịch thật, không tự động hoàn tiền; kiểm tra tranh chấp cơ bản. |
| 7 · 28/12–03/01 | 6. Chat và thông báo | Phòng chat theo streamer, tin nhắn riêng, lưu DB, polling, thông báo và quyền quản lý phòng. | Chỉ người có quyền đọc/gửi; dữ liệu chat được tách theo streamer/cuộc trò chuyện; polling không tải trùng vô hạn; kiểm tra nội dung đầu vào và XSS. |
| 8 · 04–10/01 | 7. Fan Level | Năm cấp độ, EXP theo từng cặp Fan–Streamer, tự nâng cấp, badge/khung tên/danh hiệu, lịch sử và bảng xếp hạng. | EXP ghi nhận đúng sự kiện, không cộng lặp trái phép; cấp độ độc lập từng streamer; thứ hạng và hiển thị chat khớp dữ liệu. |
| 9 · 11–17/01 | 8. Admin và chatbot AI | Quản lý tài khoản, cảnh cáo/khóa, báo cáo, khiếu nại, tranh chấp, audit log, cấu hình level, giám sát; chatbot FAQ qua API. | Quyền Admin được kiểm tra phía server; hành động quản trị có audit log; API key ngoài source control; chatbot có xử lý lỗi/giới hạn và không làm thay nghiệp vụ giao dịch. |
| 10 · 18–25/01 | 9. Kiểm thử và bàn giao | Sửa lỗi, kiểm thử tích hợp, dữ liệu mẫu, hướng dẫn cài/chạy/sử dụng, tài liệu bảo vệ và phương án triển khai. | Bộ kiểm thử được ghi kết quả; SQL tạo DB mới và dữ liệu mẫu chạy được; tài liệu Use Case, ERD, kiến trúc, kiểm thử, sử dụng và kỹ thuật đầy đủ; demo các vai trò trên máy sạch. |

## Cổng kiểm tra bắt buộc

Sau mỗi giai đoạn, trước khi đề xuất chuyển tiếp:

1. Chạy theo đúng môi trường đã chọn và ghi rõ lệnh/thao tác.
2. Kiểm tra schema và dữ liệu liên quan trong MySQL; kiểm tra tính toàn vẹn và quyền truy cập chéo.
3. Chạy các ca kiểm tra thành công, thất bại và truy cập trái phép thuộc phạm vi giai đoạn.
4. Báo cáo file thay đổi, kết quả, lỗi còn lại và giới hạn bằng tiếng Việt.
5. Chờ chủ dự án hiểu và chấp nhận kết quả rồi mới chuyển giai đoạn.

## Các quyết định cần chốt trong Giai đoạn 0

- Phiên bản PHP/MySQL mục tiêu theo XAMPP đang có trên máy.
- Cách tổ chức thư mục và cách đưa cấu hình bí mật vào môi trường local.
- Quy tắc giá, thời lượng slot, hủy, hạn xác nhận và xử lý tranh chấp.
- Quy tắc cộng EXP, ngưỡng của năm cấp và các hành động được tính EXP.
- Nhà cung cấp AI, ngân sách/giới hạn API và nội dung FAQ cố định khi API không khả dụng.
- Phạm vi upload ảnh, lưu trữ QR và chính sách dữ liệu cá nhân.

## Trạng thái

- [x] Khảo sát repo ban đầu (thư mục trống; chưa có Git).
- [x] Lập thiết kế đề xuất: Use Case, kiến trúc, ERD khái niệm, bảo mật và kiểm thử (`DESIGN.md`).
- [x] Chủ dự án yêu cầu tiếp tục sau Giai đoạn 0 (13/12/2026); các giả định nghiệp vụ chưa chốt vẫn được ghi ở `DESIGN.md` mục 9.
- [x] Bắt đầu Giai đoạn 1: cấu trúc PHP, cấu hình `.env`, PDO, schema nền và giao diện responsive.
- [ ] Cài/chạy XAMPP PHP 8.4 và MariaDB để kiểm tra runtime, kết nối DB và tạo schema.
- [ ] Nghiệm thu Giai đoạn 1 sau khi các bước kiểm tra trên đạt.
- [ ] Chỉ bắt đầu Giai đoạn 2 sau khi chủ dự án chấp nhận kết quả Giai đoạn 1.

### Báo cáo Giai đoạn 1 (đang làm)

- Đã tạo `.gitignore`, `.env.example`, `src/Support/Environment.php`, `src/Database/Connection.php`, `src/bootstrap.php`, `public/index.php`, `public/assets/css/style.css` và `database/schema.sql`.
- Đã cập nhật `README.md` với cách cài/chạy local và ghi rõ không cần Composer/thư viện PHP ngoài ở nền tảng hiện tại.
- Đã tải XAMPP 8.4.28 từ liên kết Apache Friends/SourceForge; SHA-1 khớp checksum Apache Friends (`3f3344e7efe586013ee8d17f30e5b1f2df5bd931`).
- Installer chưa chạy: Windows Application Control chặn file. XAMPP và PHP chưa được cài; chưa thể kiểm tra cú pháp PHP bằng PHP, kết nối PDO hoặc chạy schema trên MariaDB.
- Không dùng dữ liệu giả hoặc tài khoản thật. Schema mới chỉ tạo database nền, bảng migration và bảng tài khoản khung; chưa có luồng tài khoản.
