# Quy tắc làm việc cho dự án MyIdol

## Nguyên tắc chung
- Trao đổi và giải thích bằng tiếng Việt đơn giản, phù hợp với sinh viên mới học lập trình.
- Trước khi làm một giai đoạn, đọc `ROADMAP.md` và xác nhận phạm vi, tiêu chí nghiệm thu của giai đoạn đó.
- Không tự ý xóa, ghi đè hoặc viết lại dự án cũ. Khảo sát mục đích và tác động trước mọi thay đổi lớn.
- Không tự ý thêm framework hoặc thư viện lớn. Nêu lý do và chờ chủ dự án chấp thuận trước khi thêm.
- Không hardcode API key, mật khẩu thật hoặc thông tin nhạy cảm.
- Không làm tính năng chỉ có giao diện giả; không tuyên bố hoàn thành nếu chưa kiểm tra.
- Không bắt đầu giai đoạn tiếp theo cho đến khi chủ dự án hiểu và chấp nhận kết quả giai đoạn hiện tại.

## An toàn và dữ liệu
- Dùng PHP PDO với prepared statements; kiểm tra quyền ở phía server.
- Hash mật khẩu, xác thực đầu vào, escape dữ liệu đầu ra, chống CSRF và quản lý session an toàn.
- Bảo vệ dữ liệu để mỗi Streamer chỉ truy cập dữ liệu được phép.
- Không xác nhận thanh toán chỉ từ ảnh chụp; không giả lập giao dịch thật, không tự động hoàn tiền và không tạo ví nội bộ.
- Ghi lịch sử thao tác quản trị; không cho phép sửa tùy tiện lịch sử giao dịch.

## Báo cáo sau mỗi giai đoạn
- Liệt kê file đã tạo/sửa và giải thích ngắn gọn bằng tiếng Việt.
- Nêu cách cài/chạy, kiểm tra đã thực hiện, kết quả và giới hạn còn lại.
- Kiểm tra cả ứng dụng và database theo tiêu chí của giai đoạn; không bỏ qua lỗi.
- Cập nhật trạng thái và tiêu chí nghiệm thu trong `ROADMAP.md`.

## Trạng thái hiện tại
- Chủ dự án đã yêu cầu tiếp tục sau Giai đoạn 0; Giai đoạn 1 đang triển khai theo `ROADMAP.md`.
- Chỉ làm nền tảng Giai đoạn 1; không bắt đầu đăng nhập/phân quyền của Giai đoạn 2 cho đến khi Giai đoạn 1 được nghiệm thu.
- XAMPP installer hiện bị Windows Application Control chặn; không tìm cách vượt qua chính sách này.
