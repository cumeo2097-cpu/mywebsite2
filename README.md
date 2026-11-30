# HOMEPRO® US — Nền tảng Dịch vụ Nhà ở, Bảo hiểm & Bất động sản Hoa Kỳ (MVC PHP v8)

**HOMEPRO® US** là hệ thống web thương mại và điều phối vận hành dân dụng tại Hoa Kỳ xây dựng trên kiến trúc **MVC PHP 8.2+ thuần chuẩn** kết hợp **MySQL 8.0 InnoDB (14 bảng chuẩn hóa 3NF)**, **Vue 3 Reactive**, **WebRTC Camera Hai Chiều**, **Phòng Chat Nội bộ** và **SMTP Gmail TLS 587**.

Hệ thống thay thế hoàn toàn mã nguồn ServPro cũ, loại bỏ toàn bộ ảnh SVG minh họa giả, đạt chuẩn tiếp cận **WCAG AAA** và tương thích hoàn toàn trên máy tính (`1440×900`) lẫn thiết bị di động (`390×844`, không tràn ngang `0px`).

---

## 1. Thành phần Bàn giao Chính thức

| Tệp bàn giao | Dung lượng / Quy mô | Mô tả |
| :--- | :--- | :--- |
| `HOMEPRO_US_AAA_Platform_MVC_PHP_v8.zip` | ~366.03 MB (261 tệp) | Mã nguồn hoàn chỉnh `homepro_mvc` (41 tệp PHP, 6 video Full-HD 1080p MP4, 6 ảnh động GIF, 201 ảnh JPG/PNG thực tế, 3 tài liệu PDF hướng dẫn theo vai trò). |
| `homepro_v8_complete_database.sql` | ~11.2 KB (14 bảng) | Lược đồ CSDL MySQL 8.0 / MariaDB `homepro_us_db` chuẩn hóa 3NF `utf8mb4_unicode_ci` với khóa ngoại `ON DELETE CASCADE` / `SET NULL`. |
| `BaoCao_DoAn_HoanChinh_HOMEPRO_US_v8.pdf` | ~14.73 MB (55 trang) | Báo cáo đồ án hoàn chỉnh 4 chương chuẩn học thuật (2 Use Case StarUML, Kiến trúc 3 tầng, ERD `dbdiagram.io` 14 bảng, 6 Sequence Diagrams, 18 ảnh chụp live & 24 Test Cases). |
| `README.md` | Tài liệu dự án | Tài liệu kỹ thuật tổng hợp kiến trúc, phân hệ chức năng, CSDL, cài đặt và tài khoản thử nghiệm. |

---

## 2. Kiến trúc Công nghệ & Tiêu chuẩn Kỹ thuật

- **Back-end:** PHP 8.2+ `strict_types=1`, mô hình **MVC thuần chuẩn** (Front Controller `index.php` -> `Router` -> 7 Controllers -> 4 Models -> PDO Prepared Statements), hỗ trợ CSRF Token (`verify_csrf()`), BCRYPT (`password_hash`/`password_verify`) và chuyển hướng `.htaccess` (`mod_rewrite`).
- **CSDL & Dự phòng Bền vững:** MySQL 8.0 InnoDB gồm 14 bảng 3NF. Tích hợp cơ chế **Dual-Mode Persistence** (`app/Core/Database.php`): tự động dùng `database/runtime_store.json` với đầy đủ dữ liệu khởi tạo nếu môi trường chưa bật MySQL.
- **Front-end & Tương tác:** HTML5, CSS3 đạt chuẩn WCAG AAA (nền Trang chủ `Discord-vivid` không banner), **Vue 3** cho lọc nhanh 112+ dịch vụ (`/shop`) và máy tính khoản vay biệt thự APR (`/villas/{slug}`, `/financing`), thư viện icon chuẩn Phosphor (`<= 24px`).
- **Camera Thời gian thực:** **WebRTC (`navigator.mediaDevices.getUserMedia()`)** cho phép chụp ảnh thực tế trực tiếp từ trình duyệt (kiểm định định dạng Base64 JPG/PNG `600 bytes – 4.5 MB` ở phía server).
- **Email Tích hợp Gmail:** Lớp `App\Core\SmtpMailer` hỗ trợ kết nối Socket `smtp.gmail.com:587` (STARTTLS) bằng App Password trong `smtp_settings`, tự động chuyển sang liên kết mở nhanh Gmail App (`queued_gmail_link`) nếu chưa cấu hình App Password.

---

## 3. Cấu trúc Thư mục Mã nguồn (`homepro_mvc/`)

```text
homepro_mvc/
├── .htaccess                     # Điều hướng mọi tuyến về index.php?__route=...
├── index.php                     # Front Controller & định nghĩa 31 tuyến GET/POST
├── robots.txt                    # Quy tắc SEO crawler & đường dẫn sitemap.xml
├── config/
│   └── config.php                # Tham số ứng dụng, kết nối DB MySQL & SMTP TLS 587
├── app/
│   ├── Core/
│   │   ├── Auth.php              # RBAC, kiểm tra miền email, mã 25 chữ số, VIP PIN
│   │   ├── Controller.php        # Render view/layout & phản hồi JSON
│   │   ├── Database.php          # PDO MySQL 8.0 + tự động seed & Runtime JSON Fallback
│   │   ├── helpers.php           # URL/Asset helpers, CSRF, Flash message, escape XSS
│   │   ├── Router.php            # Bộ định tuyến Regex động + bí danh (/signin, /signup)
│   │   └── SmtpMailer.php        # Socket SMTP STARTTLS 587 gửi thẳng App Gmail
│   ├── Controllers/
│   │   ├── HomeController.php    # Trang chủ, 12 chuyên ngành, Bảo hiểm, 12 Biệt thự, Sitemap
│   │   ├── ShopController.php    # Cửa hàng 112+ DV, thanh toán, đăng ký BH, đặt lịch villa
│   │   ├── AuthController.php    # Đăng nhập 3 bước, Đăng ký @gmail.com, Đăng xuất
│   │   ├── PortalController.php  # Cổng Khách hàng (7 mục), VIP Lounge, Camera chấm lại công
│   │   ├── EmployeeController.php# Cổng Nhân viên (10 mục), Camera đầu ca, cập nhật QA
│   │   ├── AdminController.php   # Điều hành Quản trị (12 mục), duyệt Camera, Gmail, VIP PIN
│   │   └── ChatController.php    # Phòng Chat Nội bộ /chat (#kênh-chung & Direct 1-1)
│   ├── Models/
│   │   ├── CatalogData.php       # Kho dữ liệu 12 ngành, 112+ DV, 8 gói BH, 12 biệt thự 5 phòng
│   │   ├── User.php              # Truy vấn, tạo tài khoản @gmail, cập nhật VIP PIN / trạng thái
│   │   ├── OrderModel.php        # Đơn dịch vụ, hợp đồng bảo hiểm, hồ sơ biệt thự
│   │   └── OpsModel.php          # Điểm danh Camera 2 chiều, Chat, Nhắc nhở, Email, Audit Logs
│   └── Views/
│       ├── layouts/              # Header, Footer, Styles, Dash_Styles, Scripts
│       ├── home/                 # Trang chủ không banner Discord-vivid + video/GIF
│       ├── services/             # 12 chuyên ngành ServiceTitan & chi tiết quy trình 5 bước
│       ├── shop/                 # Cửa hàng 112+ dịch vụ & giỏ hàng Vue 3
│       ├── insurance/            # 8 gói Bảo hiểm Y tế PPO/HSA & Tài sản HO-5
│       ├── villas/ & financing/  # 12 Biệt thự Mỹ (ảnh ngoại thất + 5 phòng) & gói tài trợ
│       ├── auth/                 # 3 trang đăng nhập tách biệt + trang đăng ký @gmail.com
│       ├── portal/               # Giao diện Cổng Khách hàng 7 mục + Camera đối chiếu thợ
│       ├── employee/             # Giao diện Nhân viên 10 mục + Banner nhắc nhở Admin
│       ├── admin/                # Giao diện Điều hành Quản trị 12 mục
│       ├── chat/                 # Giao diện Phòng Chat Nội bộ /chat kiểu Discord
│       └── errors/               # Trang báo lỗi 404
├── assets/
│   ├── docs/                     # 3 tài liệu PDF: Admin Manual, Employee Guide, Customer Guide
│   ├── gifs/                     # 6 ảnh động GIF minh họa quy trình vận hành
│   ├── images/                   # 201 ảnh thực tế (logo, hero, 12 ngành, biệt thự 5 phòng, DV)
│   └── videos/                   # 6 video 1080p MP4 giới thiệu từng mục menu chính
├── database/                     # Lưu runtime_store.json khi chạy chế độ JSON Fallback
└── uploads/                      # Ảnh Camera thực tế (attendance/ & customer_checks/)
```

---

## 4. Phân hệ Chức năng & Cơ chế Phân quyền RBAC

### 4.1 Luồng Đăng nhập Tách biệt 3 Bước & Quy tắc Định danh

| Bước | Tuyến đường | Chức năng xử lý |
| :--- | :--- | :--- |
| Bước 1 | `GET /login` | Chọn vai trò trên nền ảnh biệt thự: Quản trị viên, Nhân viên Kỹ thuật hoặc Khách hàng. |
| Bước 2 | `GET /login/gateway` | Chọn miền xác thực bắt buộc: `@adservpro.com` (Admin), `@servpro.com` (Nhân viên) hoặc `@gmail.com` với nhánh **Khách Thường** / **Khách VIP (Yêu cầu mã PIN Admin)**. |
| Bước 3 | `GET /login/auth` | Giao diện chia đôi: ảnh kiến trúc dọc bên trái + 2 hộp đăng nhập tách biệt bên phải (hộp Khách hàng `@gmail.com` + ô VIP PIN; hộp Nhân sự kèm ô **Mã Bảo mật 25 chữ số có dấu gạch**). |

### 4.2 Quyền hạn Theo 4 Nhóm Tác nhân (Exact Sidebar Parity)

- **Khách vãng lai (Guest):** Khám phá Trang chủ `Discord-vivid` không banner, xem chi tiết quy trình 5 bước của **12 chuyên ngành** (`/services/{slug}` chuẩn ServiceTitan), lọc tìm **112+ dịch vụ** (`/shop`), xem **8 gói bảo hiểm** (`/insurance`), tham quan **12 biệt thự 5 phòng nội thất** & tính trả góp APR (`/villas`, `/financing`), đăng ký tài khoản `@gmail.com` tại `/register`.
- **Khách hàng (`/portal` & `/portal/vip` — Đúng 7 mục):**
  1. Trang tổng quan (Hiển thị ưu đãi VIP giảm tự động `-10%` tại Shop và `5.15% APR` biệt thự).
  2. **Camera Kiểm tra & Chấm công NV:** Mở Camera chụp ảnh xác nhận thợ tới nhà để chấm lại công ngày (`Đúng giờ = 1.0`, `Trễ = 0.5`, `Không tới = 0.0`).
  3. Đơn Dịch vụ Nhà ở (tự động tặng kèm Bảo hiểm Thiết bị khi đơn `>= $1,500`, tặng BHYT PPO + Bảo hiểm Nhà Platinum 1 năm khi đơn `>= $5,000`).
  4. Hợp đồng Bảo hiểm Y tế PPO & Tài sản HO-5.
  5. Hồ sơ Biệt thự Mỹ & Gói Tài trợ.
  6. Hộp thư từ Quản trị viên (đồng bộ với thư Admin gửi).
  7. Tài liệu Hướng dẫn Khách hàng (`HOMEPRO_Customer_Guide.pdf`).
  - *Bảo mật VIP:* Tài khoản Thường không thể truy cập `/portal/vip` hoặc đăng nhập tab VIP khi chưa được Admin cấp mã PIN 6 số.
- **Nhân viên Kỹ thuật (`/employee` — `@servpro.com` — Đúng 10 mục):**
  1. Tổng quan Công việc & Dải cảnh báo đỏ **Nhắc nhở Urgent** từ Admin.
  2. Camera Chấm công (Live WebRTC: `Check-In Sáng`, `Check-Out Chiều`, `Xác nhận Hiện trường`).
  3. Lịch Điểm danh & Đối chiếu Khách chấm (xem trạng thái Admin duyệt + điểm `1.0/0.5/0.0` từ chủ nhà).
  4. Công việc Phân công (`Assigned` -> `In Progress` -> `Completed`).
  5. Nhật ký Hiện trường & QA.
  6. Phòng Chat & Nhắc nhở (`/chat`).
  7. Xe trực & Thiết bị Mỹ (`VAN-CA-04`, `RIG-TX-02`).
  8. Quy chuẩn 12 Ngành Dịch vụ.
  9. Hồ sơ & Mã 25 Chữ số.
  10. Tài liệu Hướng dẫn Nhân viên (`HOMEPRO_Employee_Guide.pdf`).
- **Quản trị viên Tối cao (`/admin` — `@adservpro.com` — Đúng 12 mục):**
  1. Tổng quan Điều hành + Chat giao việc nhanh 1-1.
  2. Điều phối Đơn Dịch vụ & Giao việc theo nhân sự.
  3. Quản lý Danh mục 112+ Dịch vụ.
  4. Quản lý Hợp đồng Bảo hiểm.
  5. Quản lý Hồ sơ Biệt thự Mỹ & Tài trợ.
  6. **Duyệt Camera NV & Đối chiếu Khách chấm** (`Pending` -> `Approved` / `Flagged`).
  7. Lịch Điểm danh & Tổng hợp Công ngày.
  8. **Phòng Chat Nội bộ `/chat`:** Phát thông báo `#kênh-chung-kỹ-thuật`, chat 1-1, đính kèm mã đơn giao việc và gửi **Nhắc nhở Khẩn (Urgent)**.
  9. **Gửi Thư Trực tiếp tới App Gmail:** Cấu hình `smtp_settings` TLS 587, soạn thư HTML gửi về App Gmail khách hàng kèm liên kết mở nhanh Gmail.
  10. **Cấp VIP PIN & Mã 25 Số:** Tạo mã PIN VIP 6 số, nâng/hạ hạng VIP, khóa/mở tài khoản.
  11. Nhật ký Kiểm toán Hệ thống (`audit_logs`).
  12. Tài liệu Toàn hệ thống (`HOMEPRO_Admin_System_Manual.pdf`).

---

## 5. Cơ sở dữ liệu MySQL 8.0 (14 Bảng Chuẩn hóa 3NF)

Tệp SQL chuẩn: `homepro_v8_complete_database.sql` (CSDL `homepro_us_db`):

1. `users`: Tài khoản Admin, Nhân viên (`access_code_25`), Khách hàng Thường/VIP (`customer_tier`, `vip_pin`).
2. `service_catalog`: Danh mục 112+ dịch vụ (`sku`, `price_usd`, `duration_label`, `warranty_label`, `bonus_insurance`).
3. `service_orders`: Đơn dịch vụ (`order_code`, `user_id`, `assigned_employee_id`, `vip_discount_usd`, `total_usd`, `bonus_insurance_granted`).
4. `insurance_plans`: 8 gói Bảo hiểm Y tế PPO/HSA, Tài sản HO-5, Lũ lụt & Bảo hành thiết bị.
5. `insurance_policies`: Hợp đồng bảo hiểm phát hành cho khách hàng (`policy_number`, `user_id`, `plan_id`).
6. `villa_listings`: 12 biệt thự Mỹ kèm ảnh ngoại thất, JSON 5 phòng nội thất, gói tài trợ và lãi suất APR.
7. `villa_inquiries`: Hồ sơ đặt lịch Private Tour, đề nghị mua hoặc vay ưu đãi biệt thự.
8. `attendance_logs`: Lịch sử chụp ảnh Camera đầu ca / hiện trường của nhân viên và kết quả duyệt của Admin.
9. `customer_attendance_checks`: Kết quả khách hàng mở Camera kiểm tra thợ tới nhà và chấm lại công (`1.0` / `0.5` / `0.0`).
10. `chat_messages`: Tin nhắn kênh chung toàn đội (`team_broadcast`), chat riêng 1-1 (`direct`), nhắc nhở `Urgent` và thẻ giao việc đính kèm mã đơn.
11. `email_logs`: Nhật ký thư điện tử Admin gửi tới Gmail khách hàng (`smtp_sent` / `queued_gmail_link`).
12. `smtp_settings`: Cấu hình máy chủ SMTP Gmail TLS 587 (`id = 1`).
13. `vip_pins`: Danh sách mã PIN VIP 6 số do Admin cấp phát cho email khách hàng.
14. `audit_logs`: Nhật ký kiểm toán toàn bộ thao tác nhạy cảm (đăng nhập, tiến độ đơn, cấp VIP PIN, gửi Gmail, duyệt chấm công).

---

## 6. Tuyến đường Chính (Router Map)

| Nhóm | Phương thức & Đường dẫn | Quyền truy cập |
| :--- | :--- | :--- |
| Công khai & SEO | `GET /`, `/services`, `/services/{slug}`, `/shop`, `/insurance`, `/villas`, `/villas/{slug}`, `/financing`, `/sitemap.xml` | Tất cả (Public) |
| Giao dịch Thương mại | `POST /shop/checkout`, `/insurance/enroll`, `/villas/book` | Customer / Admin |
| Xác thực 3 Bước | `GET /login`, `/login/gateway`, `/login/auth`, `/register` & `POST /login`, `/register`, `/logout` | Công khai / Phiên đăng nhập |
| Cổng Khách hàng | `GET /portal`, `/portal/vip` & `POST /portal/verify-attendance` | Customer (`/vip` chỉ VIP PIN) |
| Cổng Nhân viên | `GET /employee`, `/employee/chat-poll` & `POST /employee/attendance`, `/employee/job-update`, `/employee/chat-send` | Employee / Admin |
| Phòng Chat Nội bộ | `GET /chat`, `/chat/poll` & `POST /chat/send` | Chỉ Employee & Admin |
| Điều hành Quản trị | `GET /admin` & `POST /admin/assign-order`, `/admin/chat-assign`, `/admin/attendance-verify`, `/admin/save-smtp`, `/admin/send-gmail`, `/admin/grant-vip`, `/admin/user-update` | Chỉ Admin (`@adservpro.com`) |

---

## 7. Hướng dẫn Cài đặt & Triển khai trên XAMPP

1. **Giải nén mã nguồn:** Giải nén `HOMEPRO_US_AAA_Platform_MVC_PHP_v8.zip` vào `C:\xampp\htdocs\homepro_mvc\`.
2. **Bật Apache & MySQL:** Trong XAMPP Control Panel, khởi động **Apache** (đảm bảo bật `mod_rewrite`) và **MySQL**.
3. **Import Cơ sở dữ liệu:**
   - Truy cập `http://localhost/phpmyadmin`.
   - Import tệp `homepro_v8_complete_database.sql` (tự tạo CSDL `homepro_us_db` và 14 bảng chuẩn 3NF).
4. **Kiểm tra cấu hình (`config/config.php`):**
   - Mặc định: `DB_HOST = 127.0.0.1`, `DB_PORT = 3306`, `DB_NAME = homepro_us_db`, `DB_USER = root`, `DB_PASS = ''`.
   - Nếu dùng Gmail SMTP thực tế: đăng nhập Admin -> mục **9. Gửi Thư tới App Gmail** -> nhập tài khoản Gmail & Google App Password 16 ký tự để gửi thư qua `smtp.gmail.com:587`.
5. **Truy cập ứng dụng:** Mở `http://localhost/homepro_mvc/` trên Chrome/Edge. Lưu ý trình duyệt chỉ cho phép WebRTC Camera trên nguồn an toàn (`http://localhost/...`, `http://127.0.0.1/...` hoặc `https://`).

---

## 8. Danh sách 5 Tài khoản Demo Chuẩn

| Vai trò | Email đăng nhập | Mật khẩu | Mã Bảo mật 25 Chữ số / VIP PIN | Cổng truy cập |
| :--- | :--- | :--- | :--- | :--- |
| Quản trị viên (Admin) | `director@adservpro.com` | `Admin@2026` | `562-651-1145-2120-12541-849201` | `/admin` (12 mục) |
| Nhân viên HVAC & Smart | `marcus.vance@servpro.com` | `Staff@2026` | `784-912-3305-6418-90234-517628` | `/employee` (10 mục) |
| Nhân viên Plumbing & Remodel | `elena.brooks@servpro.com` | `Staff@2026` | `419-208-7751-3940-62815-930472` | `/employee` (10 mục) |
| Khách hàng Thường | `david.nguyen@gmail.com` | `Guest@2026` | Không yêu cầu PIN | `/portal` (7 mục) |
| Khách hàng VIP | `victoria.sterling@gmail.com` | `Vip@2026` | VIP PIN: `882491` | `/portal/vip` (7 mục + VIP) |

---

## 9. Kết quả Kiểm thử & Xác minh Chất lượng

- **PHP Syntax Lint:** `0` lỗi trên toàn bộ `41` tệp PHP.
- **Quét Anti-AI-Slop & Tài sản Ảnh:** `0` thẻ `<svg>` / `data:image/svg+xml` minh họa giả trong PHP/HTML/CSS; `0` rò rỉ đường dẫn thô hay banner quảng cáo rác trên giao diện người dùng.
- **Kiểm thử Chức năng & Phân quyền RBAC:** **24/24 Test Cases Pass** (bao gồm khóa chéo miền email, xác thực đủ 25 chữ số, chặn Khách Thường vào `/portal/vip`, kiểm tra Camera Base64, Phòng Chat `/chat`, gửi Gmail log và cấp VIP PIN).
- **Kiểm thử Trình duyệt Trực tiếp:** Đã xác minh hiển thị trên Apache ở độ phân giải Desktop (`1440×900`) và Mobile (`390×844`) với `0` lỗi Console, `0` lỗi tải tài nguyên và `0px` tràn ngang.
