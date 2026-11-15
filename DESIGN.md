# Tài liệu thiết kế MyIdol – Giai đoạn 0

**Trạng thái:** Bản đề xuất để chủ dự án duyệt. Đây là tài liệu thiết kế, chưa phải cam kết nghiệp vụ cuối cùng.  
**Phạm vi:** Use Case, kiến trúc, dữ liệu, bảo mật và chiến lược kiểm thử. Chưa tạo mã ứng dụng hay database.

## 1. Mục tiêu và giới hạn phiên bản đầu

MyIdol hỗ trợ nhiều streamer, mỗi streamer quản lý hồ sơ, lịch/slot, fan, chat và cấp độ fan riêng. Admin kiểm duyệt và hỗ trợ xử lý tranh chấp. Fan có thể tìm streamer, theo dõi, đặt lịch và giao tiếp.

Phiên bản đầu dùng xác nhận thanh toán thủ công. QR chỉ cung cấp thông tin để fan chuyển khoản bên ngoài; ứng dụng không gọi ngân hàng, không tạo ví, không xác nhận dựa trên ảnh và không tự động chuyển/hoàn tiền. Chat dùng HTTP polling. Chatbot chỉ hướng dẫn và trả lời FAQ, không quyết định giao dịch hoặc kỷ luật tài khoản.

## 2. Vai trò và quyền chính

| Vai trò | Quyền chính | Giới hạn |
|---|---|---|
| Khách | Xem trang công khai, tìm streamer, đăng ký/đăng nhập | Không xem dữ liệu riêng, không chat/đặt slot |
| Fan | Quản lý hồ sơ, follow, xem lịch, book slot, gửi bằng chứng/ghi chú thanh toán, yêu cầu hủy, chat, báo cáo, xem giao dịch và cấp độ | Chỉ truy cập đơn, chat và dữ liệu cá nhân của mình |
| Streamer | Quản lý hồ sơ, game, lịch/slot, QR nhận tiền, fan follow, quyết định yêu cầu đặt/thanh toán/hủy, quản lý chat, xem thống kê | Chỉ thao tác dữ liệu thuộc tài khoản streamer của mình |
| Admin | Quản lý tài khoản, cảnh cáo/khóa, báo cáo/khiếu nại/tranh chấp, cấu hình cấp độ, xem audit và sức khỏe hệ thống | Không sửa trực tiếp lịch sử giao dịch; mọi hành động quản trị phải có lý do và audit log |

Đề xuất: mỗi tài khoản có đúng một vai trò. Nếu cần một người vừa là fan vừa là streamer, cần chốt mô hình trước khi thiết kế schema tài khoản.

## 3. Use Case cốt lõi

### Tài khoản và hồ sơ

- UC-01: Fan/Streamer đăng ký; hệ thống xác thực dữ liệu, kiểm tra trùng email/tên đăng nhập và lưu mật khẩu dạng hash.
- UC-02: Người dùng đăng nhập/đăng xuất; hệ thống giới hạn thử sai, xoay session ID sau đăng nhập và chặn tài khoản bị khóa.
- UC-03: Fan/Streamer cập nhật hồ sơ của chính mình; server xác minh chủ sở hữu.
- UC-04: Admin cảnh cáo/khóa/mở khóa tài khoản với lý do; ghi audit log.

### Khám phá, follow, lịch và đặt slot

- UC-05: Khách/Fan tìm streamer và lọc theo game/lịch/trạng thái nhận đặt.
- UC-06: Fan Follow/Unfollow streamer; cặp fan-streamer được lưu duy nhất.
- UC-07: Fan xem lịch và tạo yêu cầu đặt một slot còn nhận đặt; server kiểm tra trạng thái slot, thời gian, quyền và đơn trùng trong transaction DB.
- UC-08: Streamer chấp nhận/từ chối yêu cầu. Khi chấp nhận, slot được giữ theo thời hạn thanh toán đã cấu hình; hết hạn thì giải phóng theo quy tắc được duyệt.
- UC-09: Fan xem trạng thái đơn và lịch sử; không thể đọc đơn của fan khác.

### Thanh toán, hủy, khiếu nại

- UC-10: Fan xem hướng dẫn/QR của streamer, chuyển khoản ngoài hệ thống, rồi gửi mã tham chiếu hoặc thông tin cần thiết. Không dùng ảnh làm căn cứ tự động.
- UC-11: Streamer đối soát ngoài hệ thống và đánh dấu đã nhận hoặc từ chối; ghi người thao tác, thời điểm, ghi chú và sự kiện trạng thái bất biến.
- UC-12: Fan gửi yêu cầu hủy/hoàn; streamer duyệt/từ chối với ghi chú. Nếu hoàn tiền được duyệt, việc chuyển tiền thực tế do streamer xử lý ngoài hệ thống và xác nhận đã thực hiện; hệ thống chỉ ghi nhận.
- UC-13: Fan hoặc streamer mở tranh chấp/khiếu nại; Admin xem hồ sơ và kết luận bằng sự kiện xử lý có audit. Admin không sửa/xóa sự kiện giao dịch gốc.

### Chat, thông báo, Fan Level và AI

- UC-14: Fan tham gia chat cộng đồng theo streamer; Streamer quản lý phòng, ẩn/xóa theo chính sách đã duyệt. Tin nhắn lưu DB và hiển thị bằng polling có phân trang.
- UC-15: Fan và Streamer nhắn riêng khi đủ điều kiện; mỗi lần đọc/gửi server xác minh thành viên cuộc hội thoại.
- UC-16: Hệ thống tạo thông báo khi có booking, thay đổi thanh toán/hủy, tin nhắn hoặc xử lý báo cáo.
- UC-17: Hệ thống cộng EXP theo các sự kiện hợp lệ, duy nhất; cấp độ độc lập cho mỗi cặp Fan–Streamer; hiển thị hạng và lịch sử EXP.
- UC-18: Admin cấu hình 5 ngưỡng cấp độ; thay đổi cấu hình có hiệu lực theo chính sách được duyệt và có audit.
- UC-19: Người dùng hỏi chatbot về FAQ/quy trình; chatbot trả lời nội dung hỗ trợ, có đường dẫn/hướng dẫn liên hệ người thật khi không chắc chắn.
- UC-20: Fan gửi báo cáo streamer; Admin phân loại, xử lý và thông báo kết quả phù hợp.

## 4. Luồng trạng thái đề xuất

Trạng thái booking nên tách khỏi trạng thái thanh toán và yêu cầu hủy để không gom nhiều ý nghĩa vào một trường:

- Booking: `pending_streamer` → `awaiting_payment` → `confirmed` → `completed`; nhánh khác: `rejected`, `expired`, `cancelled`.
- Payment: `unreported` → `reported_by_fan` → `confirmed_by_streamer` hoặc `rejected_by_streamer`; refund tracking: `not_requested` → `requested` → `approved`/`rejected` → `marked_refunded`.
- Mọi chuyển trạng thái được kiểm tra ở server, lưu sự kiện lịch sử chỉ thêm mới (append-only), giữ người thao tác, thời điểm và ghi chú.

Tên trạng thái và thời hạn giữ slot cần được chủ dự án duyệt. Không xóa lịch sử khi đơn bị hủy.

## 5. Kiến trúc đề xuất

```mermaid
flowchart LR
  B[Trình duyệt: HTML CSS JavaScript] -->|HTTPS / form / fetch polling| P[PHP: định tuyến và kiểm tra quyền]
  P --> S[PHP: nghiệp vụ tài khoản, booking, chat, level]
  S --> D[(MySQL qua PDO prepared statements)]
  S --> F[Kiểm tra session, CSRF, validation, escape]
  S -->|FAQ khi được cấu hình| AI[Nhà cung cấp AI bên ngoài]
  P --> L[Log ứng dụng và audit log]
```

Đề xuất tổ chức PHP thuần theo lớp/module nhỏ: `public` cho điểm vào và tài nguyên tĩnh, `app` cho cấu hình/route/nghiệp vụ, `views` cho HTML, `database` cho schema/seed, `storage` cho log/tệp riêng tư, `docs` cho tài liệu. Không bật truy cập web trực tiếp vào cấu hình hoặc tệp riêng tư. Có thể bắt đầu không cần framework; nếu sau khảo sát XAMPP và yêu cầu triển khai cho thấy cần thư viện, phải giải thích trước.

## 6. Mô hình dữ liệu khái niệm (ERD)

```mermaid
erDiagram
  USERS ||--o| FAN_PROFILES : has
  USERS ||--o| STREAMER_PROFILES : has
  USERS ||--o{ ADMIN_AUDIT_LOGS : performs
  STREAMER_PROFILES ||--o{ STREAMER_GAMES : offers
  GAMES ||--o{ STREAMER_GAMES : listed
  STREAMER_PROFILES ||--o{ STREAM_SLOTS : schedules
  USERS ||--o{ FOLLOWS : fan
  STREAMER_PROFILES ||--o{ FOLLOWS : followed
  STREAM_SLOTS ||--o{ BOOKINGS : booked
  USERS ||--o{ BOOKINGS : creates
  BOOKINGS ||--o{ PAYMENT_EVENTS : records
  BOOKINGS ||--o{ CANCELLATION_REQUESTS : has
  BOOKINGS ||--o{ DISPUTES : may_have
  STREAMER_PROFILES ||--o| COMMUNITY_ROOMS : owns
  COMMUNITY_ROOMS ||--o{ MESSAGES : contains
  CONVERSATIONS ||--o{ CONVERSATION_MEMBERS : includes
  USERS ||--o{ CONVERSATION_MEMBERS : joins
  CONVERSATIONS ||--o{ MESSAGES : contains
  USERS ||--o{ MESSAGES : sends
  USERS ||--o{ NOTIFICATIONS : receives
  USERS ||--o{ REPORTS : submits
  STREAMER_PROFILES ||--o{ REPORTS : reported
  USERS ||--o{ FAN_LEVELS : earns
  STREAMER_PROFILES ||--o{ FAN_LEVELS : scopes
  FAN_LEVELS ||--o{ EXP_EVENTS : tracks
  USERS ||--o{ ADMIN_AUDIT_LOGS : subject

  USERS {
    bigint id PK
    varchar email UK
    varchar password_hash
    enum role
    enum status
    datetime created_at
  }
  FAN_PROFILES {
    bigint user_id PK,FK
    varchar display_name
  }
  STREAMER_PROFILES {
    bigint id PK
    bigint user_id FK,UK
    varchar slug UK
    varchar display_name
    boolean booking_enabled
  }
  GAMES {
    bigint id PK
    varchar name UK
  }
  STREAMER_GAMES {
    bigint streamer_id PK,FK
    bigint game_id PK,FK
  }
  STREAM_SLOTS {
    bigint id PK
    bigint streamer_id FK
    datetime starts_at
    datetime ends_at
    decimal price
    enum status
  }
  FOLLOWS {
    bigint fan_id PK,FK
    bigint streamer_id PK,FK
    datetime created_at
  }
  BOOKINGS {
    bigint id PK
    bigint slot_id FK
    bigint fan_id FK
    enum status
    datetime created_at
  }
  PAYMENT_EVENTS {
    bigint id PK
    bigint booking_id FK
    bigint actor_user_id FK
    varchar event_type
    varchar reference_note
    datetime created_at
  }
  CANCELLATION_REQUESTS {
    bigint id PK
    bigint booking_id FK
    bigint requester_user_id FK
    enum status
    text reason
  }
  DISPUTES {
    bigint id PK
    bigint booking_id FK
    bigint opened_by FK
    enum status
  }
  COMMUNITY_ROOMS {
    bigint id PK
    bigint streamer_id FK,UK
    boolean enabled
  }
  CONVERSATIONS {
    bigint id PK
    enum type
  }
  CONVERSATION_MEMBERS {
    bigint conversation_id PK,FK
    bigint user_id PK,FK
  }
  MESSAGES {
    bigint id PK
    bigint sender_id FK
    bigint room_id FK
    bigint conversation_id FK
    text body
    datetime created_at
  }
  NOTIFICATIONS {
    bigint id PK
    bigint user_id FK
    varchar type
    datetime read_at
  }
  REPORTS {
    bigint id PK
    bigint reporter_id FK
    bigint streamer_id FK
    enum status
  }
  FAN_LEVELS {
    bigint id PK
    bigint fan_id FK
    bigint streamer_id FK
    int exp_total
    int level
  }
  EXP_EVENTS {
    bigint id PK
    bigint fan_level_id FK
    varchar source_type
    bigint source_id
    int exp_delta
    datetime created_at
  }
  ADMIN_AUDIT_LOGS {
    bigint id PK
    bigint actor_admin_id FK
    bigint subject_user_id FK
    varchar action
    text reason
    datetime created_at
  }
```

Đây là ERD khái niệm. Trước khi viết schema cần chốt unique/index, xóa mềm, chính sách lưu nội dung chat, ảnh/QR, timezone, precision tiền và ràng buộc slot không bị đặt hai lần.

## 7. Yêu cầu bảo mật và riêng tư

- Mật khẩu dùng `password_hash`/`password_verify`; PDO prepared statements; validate theo whitelist; output HTML được escape.
- Kiểm tra role, trạng thái tài khoản, quyền sở hữu và membership ở mọi request phía server. Không tin ID do trình duyệt gửi.
- CSRF token cho thao tác thay đổi dữ liệu; cookie session `HttpOnly`, `SameSite`, `Secure` khi chạy HTTPS; đổi session ID sau đăng nhập và logout xóa session.
- Giới hạn đăng nhập bằng tài khoản/IP theo cấu hình; không tiết lộ email tồn tại trong thông báo lỗi.
- Giới hạn tốc độ chat/polling/AI, độ dài tin nhắn, phân trang và thời gian lưu; chống XSS và spam.
- Không đưa API key vào repo/trình duyệt; cấu hình local ngoài webroot và hướng dẫn không commit bí mật.
- Tệp QR/ảnh nếu có cần giới hạn loại/kích thước, đổi tên ngẫu nhiên, không thực thi và kiểm tra quyền tải.
- Audit log chỉ ghi thông tin cần thiết, không ghi mật khẩu/token/khóa bí mật; giới hạn truy cập log.
- Cần xác định thông báo quyền riêng tư, thời gian lưu/xóa tài khoản và dữ liệu giao dịch trước khi triển khai thật.

## 8. Kế hoạch kiểm thử theo giai đoạn

| Nhóm | Ví dụ kiểm tra đạt | Ví dụ kiểm tra không đạt |
|---|---|---|
| Cài đặt và DB | Tạo DB từ SQL mới; PDO kết nối; charset/timezone đúng | Sai thông tin DB hiển thị lỗi kỹ thuật/secret cho người dùng |
| Tài khoản/quyền | Mỗi vai trò vào đúng khu vực; hash xác minh được | Fan gọi URL admin; user khóa đăng nhập; CSRF giả |
| Tách dữ liệu | Streamer A chỉ sửa slot và phòng của A | Thay ID trên request để xem/sửa dữ liệu streamer B |
| Slot/booking | Hai request đồng thời không chiếm cùng slot; hết hạn giải phóng đúng | Slot đã nhận đặt vẫn được book; giá âm hoặc thời gian sai |
| Thanh toán | Streamer ghi nhận xác nhận/từ chối; event có actor và timestamp | Fan tự xác nhận; Admin sửa event gốc; ảnh tự đổi trạng thái |
| Chat | Thành viên hợp lệ đọc/gửi, polling theo cursor | Người ngoài đọc DM; payload XSS; gửi quá giới hạn |
| EXP | Sự kiện hợp lệ cộng đúng một lần cho đúng streamer | Gửi lặp request nhân EXP hoặc ảnh hưởng streamer khác |
| Admin/AI | Audit có lý do; AI lỗi thì có FAQ/dự phòng an toàn | Lộ API key; chatbot bịa trạng thái thanh toán hoặc tự phê duyệt |
| Responsive | Kiểm tra các trang chính ở màn hình hẹp và rộng | Bảng/form tràn ngang hoặc thao tác chính không dùng được |

Ở giai đoạn code, kết quả phải ghi từng ca: mã ca, bước chạy, dữ liệu đầu vào, kết quả mong đợi, kết quả thực tế và đạt/không đạt. Không tuyên bố kiểm thử đã chạy nếu chỉ mới lập kế hoạch.

## 9. Giả định cần chủ dự án xác nhận

Để lên Giai đoạn 1, đề xuất mặc định cần được duyệt hoặc sửa:

1. Một tài khoản mang một vai trò; streamer cũng có thể dùng một tài khoản fan riêng nếu muốn trải nghiệm fan.
2. Booking chỉ có hiệu lực sau khi streamer chấp nhận và xác nhận thanh toán thủ công; slot được giữ trong thời hạn cấu hình.
3. Giá lưu theo VND, đơn vị nguyên đồng; thanh toán ngoài ứng dụng; QR và hướng dẫn do streamer tự cấu hình.
4. Hoàn tiền chỉ được ghi nhận sau khi streamer xử lý chuyển tiền ngoài ứng dụng; app không giữ tiền.
5. Nội dung chat community/DM được lưu trong DB để vận hành; cần chủ dự án duyệt thời hạn lưu và cách xử lý tin bị ẩn.
6. Fan Level/EXP: chưa chốt số EXP, nguồn EXP, ngưỡng cấp độ, xử lý hoàn/hủy booking và chống cộng trùng.
7. Chatbot dùng FAQ được kiểm duyệt; nhà cung cấp AI và ngân sách chưa chọn; nếu chưa có API thì dùng FAQ tĩnh.
8. XAMPP/PHP/MySQL phiên bản cụ thể chưa biết; cần xác nhận từ máy phát triển trước khi chọn cú pháp/DDL.

