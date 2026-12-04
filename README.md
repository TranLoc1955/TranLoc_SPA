# ✧ TranLoc SPA — Luxury Wellness & E-Commerce Platform
## HỆ THỐNG QUẢN LÝ & KINH DOANH DỊCH VỤ SPA TÍCH HỢP GEMINI AI

> Website thương mại điện tử mỹ phẩm cao cấp, đặt lịch dịch vụ trị liệu Spa trực tuyến và Trợ lý AI Concierge thông minh (Google Gemini API).  
> Kiến trúc **Pure PHP 8.1+ MVC**, **MySQL 8+ / MariaDB 10.4 qua PDO**, **HTML5, CSS3 Variables, Vanilla JavaScript** chuẩn phong cách *Luxury Wellness Minimalist*.

---

## 📑 MỤC LỤC
1. [Tổng Quan Dự Án](#-1-tổng-quan-dự-án)
2. [Các Tính Năng Cốt Lõi (16 Phân Hệ)](#-2-các-tính-năng-cốt-lõi-16-phân-hệ)
3. [Công Nghệ & Ràng Buộc Kỹ Thuật](#-3-công-nghệ--ràng-buộc-kỹ-thuật)
4. [Yêu Cầu Môi Trường](#-4-yêu-cầu-môi-trường)
5. [Hướng Dẫn Cài Đặt & Chạy Local (XAMPP)](#-5-hướng-dẫn-cài-đặt--chạy-local-xampp)
6. [Cấu Hình Biến Môi Trường (.env)](#-6-cấu-hình-biến-môi-trường-env)
7. [Tài Khoản Thử Nghiệm (Demo Accounts)](#-7-tài-khoản-thử-nghiệm-demo-accounts)
8. [Kiểm Thử Toàn Diện Hệ Thống (Testing Suites)](#-8-kiểm-thử-toàn-diện-hệ-thống-testing-suites)
9. [Cấu Trúc Thư Mục Hệ Thống](#-9-cấu-trúc-thư-mục-hệ-thống)
10. [Hướng Dẫn Triển Khai Môi Trường Sản Xuất (Production)](#-10-hướng-dẫn-triển-khai-môi-trường-sản-xuất-production)
11. [Danh Mục Tài Liệu Bàn Giao (Documentation)](#-11-danh-mục-tài-liệu-bàn-giao-documentation)
12. [Thông Tin Phiên Bản](#-12-thông-tin-phiên-bản)

---

## 🌿 1. Tổng Quan Dự Án

**TranLoc SPA** (`CONG TY TNHH CNPM SPA`) là giải pháp số hóa toàn diện dành cho chuỗi Spa trị liệu cao cấp, kết nối liền mạch giữa trải nghiệm mua sắm bán lẻ của khách hàng, quy trình vận hành ca trực của kỹ thuật viên và hệ thống điều hành tập trung của Ban Giám đốc:

- **Thương mại điện tử:** Mua sắm mỹ phẩm, serum thảo dược, tinh dầu và nến thơm cao cấp; quản lý giỏ hàng, áp dụng voucher và thanh toán chuyển khoản VietQR tự động.
- **Đặt lịch Spa thông minh:** Quy trình đặt hẹn 6 bước, tự động tính tổng thời lượng + 15 phút thời gian đệm phục hồi chuẩn, lọc chuyên viên theo chứng chỉ hành nghề, ngăn ngừa triệt để đặt trùng lịch (Double-Booking).
- **Cổng làm việc Kỹ thuật viên (Staff Portal):** Theo dõi ca trực trong ngày, xem ghi chú sức khỏe của khách hàng, cập nhật máy trạng thái lịch hẹn (`confirmed` -> `in_progress` -> `completed` / `no_show`).
- **Trung tâm điều hành Quản trị viên (Admin Portal):** Dashboard KPI thời gian thực, biểu đồ doanh thu 14 ngày, quản lý sản phẩm, dịch vụ, nhân sự, lịch làm việc, đối soát giao dịch VietQR, duyệt đơn nghỉ phép, điều phối kỹ thuật viên, kiểm duyệt đánh giá và quản lý mã giảm giá.
- **Trợ lý Trí tuệ Nhân tạo Gemini AI (TranLoc Concierge / TranLoc AI):** Tư vấn gói trị liệu theo thể trạng, gợi ý mỹ phẩm, tra cứu đơn hàng/lịch hẹn từ CSDL MySQL và AI Booking Assistant hỗ trợ điền sẵn lịch hẹn sang Wizard 6 bước.

---

## 💎 2. Các Tính Năng Cốt Lõi (16 Phân Hệ)

| Phân Hệ | Mô Tả Chức Năng Chính |
|:---|:---|
| **1. Frontend & Design System** | Giao diện chuẩn Luxury Wellness, bảng màu Cream (`#FDFBF7`), Sage Green (`#6A8D73`), Deep Olive (`#344336`), Champagne Gold (`#C4A470`), Typography Cormorant Garamond & Inter, Responsive 100% |
| **2. Authentication & RBAC** | Đăng ký, đăng nhập, bảo vệ chống Session Fixation, phân quyền 3 cấp độ: `admin`, `staff`, `customer` |
| **3. Product Management** | CRUD sản phẩm, danh mục, SKU, tồn kho, lọc giá, phân trang, soft-delete bảo toàn dữ liệu kế toán |
| **4. Cart & Order Engine** | Giỏ hàng Guest & Customer, đồng bộ khi login, checkout, trừ tồn kho bi quan (`FOR UPDATE`), hoàn kho khi hủy |
| **5. Payment & VietQR Gateway**| Tạo mã VietQR chuẩn EMVCo, tải ảnh bằng chứng chuyển tiền, kế toán đối soát duyệt thanh toán |
| **6. Spa Service Management** | Nhóm liệu trình, thời lượng (phút), giá niêm yết, thời gian đệm 15p, liên kết chứng chỉ chuyên môn |
| **7. Employee & Schedule** | Quản lý kỹ thuật viên, ca trực tuần (Weekly Roster), duyệt đơn nghỉ phép tự động khóa slot giờ |
| **8. Customer Appointment Booking**| Wizard 6 bước đặt lịch, tự động tính toán ma trận slot giờ trống, chống xung đột lịch |
| **9. Staff Dashboard & Flow** | Cổng kỹ thuật viên, xem ca trực, ghi chú bệnh lý khách hàng, thực thi máy trạng thái phục vụ |
| **10. Admin Reports & Analytics** | KPI doanh thu, biểu đồ 14 ngày, báo cáo top dịch vụ, báo cáo hiệu suất chuyên viên, điều phối KTV |
| **11. Gemini AI Chatbot** | Kết nối Google Gemini API (`gemini-1.5-flash`), rate limit 15 req/phút, bảo vệ phiên, widget chat nổi |
| **12. AI Database Integration** | Kỹ thuật RAG truy vấn dữ liệu thực tế từ MySQL, bảng so sánh trực quan, phòng thủ Prompt Injection |
| **13. Review & Rating System** | Đánh giá sau khi mua hàng (`delivered`) hoặc hoàn tất trị liệu (`completed`), chống spam, admin phản hồi |
| **14. Voucher Engine** | Quản lý mã ưu đãi, kiểm soát hạn mức, chiết khấu % hoặc cố định, khóa dòng chống race condition |
| **15. Customer Notifications** | Trung tâm thông báo In-App thời gian thực, đếm tin chưa đọc, thông báo tiến độ đơn hàng/lịch hẹn |
| **16. AI Booking Assistant** | Trích xuất ý định và thực thể ngày/giờ/dịch vụ tự nhiên, prefill dữ liệu sang form `/booking` |

---

## 🛠 3. Công Nghệ & Ràng Buộc Kỹ Thuật

- **Ngôn ngữ Backend:** PHP 8.1+ (sử dụng Typed Properties, Match Expressions, Nullsafe Operator, Typed Return).
- **Kiến trúc:** PHP MVC tự xây dựng sạch sẽ, độc lập, không dùng Laravel/Symfony.
- **Cơ sở dữ liệu:** MySQL 8.0+ / MariaDB 10.4+, Engine InnoDB, Bảng mã `utf8mb4_unicode_ci`.
- **Giao tiếp CSDL:** PHP Data Objects (PDO) chuẩn Singleton Pattern, 100% Prepared Statements.
- **Giao diện Frontend:** HTML5 ngữ nghĩa, CSS3 Variables, Vanilla JavaScript (ES6+ Modules, Fetch API). Tuyệt đối không dùng Bootstrap, Tailwind, React, Vue, jQuery.
- **Trí tuệ nhân tạo:** Google Gemini API (`gemini-1.5-flash`).
- **Môi trường:** XAMPP (Apache + MariaDB) trên Windows/Linux/macOS; tương thích Nginx / Apache VPS.

---

## 💻 4. Yêu Cầu Môi Trường

- **PHP:** Phiên bản 8.1 trở lên (khuyên dùng PHP 8.1 hoặc PHP 8.2).
- **PHP Extensions:** `pdo_mysql`, `curl`, `mbstring`, `fileinfo`, `json`, `openssl`.
- **MySQL / MariaDB:** Phiên bản 8.0+ hoặc MariaDB 10.4+.
- **Web Server:** Apache 2.4 (yêu cầu bật module `mod_rewrite`) hoặc Nginx.
- **Công cụ khuyến nghị:** XAMPP 8.1+ trên Windows / macOS / Linux.

---

## 🚀 5. Hướng Dẫn Cài Đặt & Chạy Local (XAMPP)

### Bước 1: Sao chép mã nguồn vào thư mục Web
Sao chép toàn bộ thư mục `WebSpa` vào thư mục `htdocs` của XAMPP:
```
C:\xampp\htdocs\WebSpa
```

### Bước 2: Khởi động Apache và MySQL
Mở **XAMPP Control Panel**, nhấn **Start** cho cả hai dịch vụ **Apache** và **MySQL**.

### Bước 3: Tạo và Khởi tạo Cơ sở Dữ liệu
1. Mở trình duyệt truy cập: `http://localhost/phpmyadmin`
2. Tạo mới một cơ sở dữ liệu có tên: `lumiere_spa` với bảng mã `utf8mb4_unicode_ci`.
3. Nhấn vào tab **Import** và nhập lần lượt 2 tệp theo đúng thứ tự:
   - `L:\CS403\WebSpa\database\schema.sql` (Khởi tạo cấu trúc 25 bảng CSDL).
   - `L:\CS403\WebSpa\database\seed.sql` (Khởi tạo dữ liệu mẫu chuẩn hóa).

*Hoặc thực thi qua Command Line (nhanh và chính xác nhất):*
```bash
mysql -u root lumiere_spa < database/schema.sql
mysql -u root lumiere_spa < database/seed.sql
```

### Bước 4: Thiết lập Biến Môi trường (.env)
Sao chép tệp `.env.example` thành `.env`:
```bash
cp .env.example .env
```
Mở tệp `.env` và cập nhật khóa Gemini API của bạn:
```env
APP_NAME="TranLoc SPA"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=lumiere_spa
DB_USER=root
DB_PASS=

GEMINI_API_KEY=your_gemini_api_key_here
```
*(Đăng ký và lấy khóa API miễn phí tại: https://aistudio.google.com/app/apikey)*

### Bước 5: Truy cập Website
Mở trình duyệt truy cập (khi chưa đăng nhập sẽ tự động vào trang Đăng nhập):
```
http://localhost
```

---

## 🔐 6. Cấu Hình Biến Môi Trường (.env)

Tệp `.env` quản lý các thông số vận hành của hệ thống:

```env
# Ứng dụng
APP_NAME="TranLoc SPA"
APP_ENV=local              # 'local' khi phát triển, 'production' khi triển khai chính thức
APP_DEBUG=true             # 'true' trên local, 'false' BẮT BUỘC TRÊN PRODUCTION
APP_URL=http://localhost

# Cơ sở dữ liệu
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=lumiere_spa
DB_USER=root
DB_PASS=
DB_CHARSET=utf8mb4

# Phiên làm việc & Bảo mật
SESSION_NAME=LUMIERE_SESSION
SESSION_LIFETIME=7200
SESSION_SECURE_COOKIE=false # 'false' trên HTTP local, 'true' trên HTTPS production

# Trí tuệ Nhân tạo Google Gemini
GEMINI_API_KEY=your_gemini_api_key_here
GEMINI_MODEL=gemini-1.5-flash
GEMINI_API_URL=https://generativelanguage.googleapis.com/v1beta/models/{model}:generateContent
GEMINI_TIMEOUT=30

APP_COMPANY_NAME="CONG TY TNHH CNPM SPA"
APP_EMAIL=tranlocqb05@gmail.com
APP_HOTLINE=0778591167
APP_ADDRESS="150/8 Nguyễn Như Hạnh, Thanh Khê, Đà Nẵng"
APP_OPENING_HOURS="08:00 - 20:30"

# Thanh toán Chuyển khoản VietQR
BANK_NAME="VietComBank"
BANK_CODE=VCB
BANK_BRANCH="Đà Nẵng"
BANK_ACCOUNT_NUMBER="1036646124"
BANK_ACCOUNT_HOLDER="TRAN VAN LOC"
BANK_TRANSFER_PREFIX="Tran Loc SPA"
```

---

## 👥 7. Tài Khoản Thử Nghiệm (Demo Accounts)

> [!WARNING]
> Các tài khoản dưới đây được tạo sẵn trong tệp `database/seed.sql` nhằm phục vụ việc kiểm thử hệ thống. **BẮT BUỘC ĐỔI MẬT KHẨU** ngay lập tức trước khi triển khai lên môi trường Internet Production.

| Vai Trò (Role) | Email Đăng Nhập | Mật Khẩu Khởi Tạo | Quyền Hạn Truy Cập |
|:---|:---|:---:|:---|
| **Quản trị viên (Admin)** | `admin@lumiere.test` | `Lumiere@2026` | Toàn quyền quản trị tại `/admin/dashboard` |
| **Kỹ thuật viên (Staff 1)**| `staff@lumiere.test` | `Lumiere@2026` | Cổng chuyên viên tại `/staff/dashboard` (KTV Cấp Cao) |
| **Kỹ thuật viên (Staff 2)**| `thuhala@lumiere.test`| `Lumiere@2026` | Cổng chuyên viên tại `/staff/dashboard` (KTV Massage) |
| **Khách hàng thân thiết** | `customer@lumiere.test` | `Lumiere@2026` | Chuyển tới `/home`, mua sắm, đặt lịch, `/account` |
| **Khách hàng mới** | `hoangyen@gmail.com` | `Lumiere@2026` | Khách hàng đã phát sinh đơn hàng & lịch hẹn mẫu |

---

## 🧪 8. Kiểm Thử Toàn Diện Hệ Thống (Testing Suites)

Dự án trang bị **15 bộ kịch bản kiểm thử tự động**, bao phủ 100% các phân hệ nghiệp vụ và bảo mật.

Để chạy toàn bộ bài kiểm thử tự động:
```bash
php scratch/run_all_tests.php
```

**Kết quả kiểm thử thực tế đạt được:**
```text
======================================================================
 TỔNG HỢP KIỂM THỬ HỆ THỐNG LUMIÈRE SPA (PROMPTS 08 - 22)
======================================================================
test_auth.php                        | PASS   |  15 PASS |  0 FAIL
test_product_category.php            | PASS   |  26 PASS |  0 FAIL
test_shopping_order.php              | PASS   |  38 PASS |  0 FAIL
test_payment_management.php          | PASS   |  24 PASS |  0 FAIL
test_service_management.php          | PASS   |  25 PASS |  0 FAIL
test_employee_schedule.php           | PASS   |  26 PASS |  0 FAIL
test_appointment_booking.php         | PASS   |  27 PASS |  0 FAIL
test_staff_dashboard_workflow.php    | PASS   |  22 PASS |  0 FAIL
test_admin_dashboard_reports.php     | PASS   |  26 PASS |  0 FAIL
test_gemini_chatbot.php              | PASS   |  26 PASS |  0 FAIL
test_ai_database_integration.php     | PASS   |  22 PASS |  0 FAIL
test_review_management.php           | PASS   |  30 PASS |  0 FAIL
test_voucher_notification.php        | PASS   |  32 PASS |  0 FAIL
test_ai_booking_assistant.php        | PASS   |  35 PASS |  0 FAIL
test_system_integration.php          | PASS   |  37 PASS |  0 FAIL
======================================================================
 -> 100% TẤT CẢ MODULES ĐÃ VƯỢT QUA KIỂM THỬ HỆ THỐNG! (411/411 PASS)
```

---

## 📁 9. Cấu Trúc Thư Mục Hệ Thống

```text
WebSpa/
├── .env.example                  # File mẫu biến môi trường
├── .gitignore                    # Danh sách loại trừ Git
├── .htaccess                     # Root Protection & Rewrite sang public/
├── README.md                     # Tài liệu tổng quan này
│
├── app/                          # Ứng dụng MVC
│   ├── config/                   # app.php, database.php, gemini.php, payment.php
│   ├── Controllers/              # Admin/, Customer/, Staff/, Auth, Chatbot, Home
│   ├── Core/                     # App, Controller, Model, Router, Database, View
│   ├── helpers/                  # auth, security, session, url, view
│   ├── Models/                   # 23 Model thực thể CSDL
│   ├── Services/                 # 26 Service xử lý nghiệp vụ chuyên sâu
│   └── Views/                    # Templates giao diện (admin, staff, customer, layouts)
│
├── database/                     # DDL & DML CSDL
│   ├── schema.sql                # 25 bảng CSDL chuẩn InnoDB
│   └── seed.sql                  # Dữ liệu khởi tạo chuẩn hóa
│
├── docs/                         # Hồ sơ tài liệu kỹ thuật & bàn giao đầy đủ
│   ├── 01_REQUIREMENTS.md        # Đặc tả yêu cầu phần mềm (SRS)
│   ├── 02_UI_UX_DESIGN.md        # Hướng dẫn thiết kế Design System
│   ├── 03_SITEMAP_WIREFRAME.md   # Bản đồ website & Wireframe
│   ├── 05_DATABASE_DESIGN.md     # Bản vẽ thiết kế CSDL
│   ├── 22_TESTING_REPORT.md      # Báo cáo kiểm thử tích hợp toàn diện
│   ├── 22_SECURITY_AUDIT.md      # Báo cáo kiểm toán an ninh bảo mật
│   ├── 22_RELEASE_READINESS_REPORT.md # Báo cáo đánh giá mức độ sẵn sàng
│   ├── USER_MANUAL_CUSTOMER.md   # Hướng dẫn sử dụng cho Khách hàng
│   ├── USER_MANUAL_STAFF.md      # Hướng dẫn sử dụng cho Kỹ thuật viên
│   ├── USER_MANUAL_ADMIN.md      # Hướng dẫn sử dụng cho Quản trị viên
│   ├── TECHNICAL_DOCUMENTATION.md# Tài liệu kỹ thuật chi tiết
│   └── FINAL_PROJECT_REPORT.md   # Báo cáo tổng kết dự án
│
├── public/                       # Web Root công khai duy nhất
│   ├── .htaccess                 # Rewrite Front Controller & chặn tệp ẩn
│   ├── index.php                 # Entry Point duy nhất của ứng dụng
│   ├── assets/                   # css, js, images
│   └── uploads/                  # Thư mục tải ảnh (.htaccess chặn PHP execution)
│
└── storage/                      # Dữ liệu nội bộ
    └── logs/                     # app.log ghi vết ngoại lệ an toàn
```

---

## 🌐 10. Hướng Dẫn Triển Khai Môi Trường Sản Xuất (Production)

### 1. Chuẩn bị Máy chủ (VPS / Cloud Server)
- Khuyên dùng hệ điều hành: Ubuntu 22.04 LTS hoặc AlmaLinux 9.
- Cài đặt Nginx hoặc Apache 2.4, PHP 8.1+ FPM, MySQL 8+.

### 2. Thiết lập Web Server Document Root
Cấu hình máy chủ web trỏ Document Root **thẳng vào thư mục `public/`**:
```nginx
# Cấu hình Nginx mẫu
server {
    listen 80;
    server_name lumierespa.vn;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    server_name lumierespa.vn;
    root /var/www/WebSpa/public;
    index index.php index.html;

    ssl_certificate /etc/letsencrypt/live/lumierespa.vn/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/lumierespa.vn/privkey.pem;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
    }

    location ~ /\. {
        deny all;
    }

    location ^~ /uploads/ {
        # Chặn thực thi mã PHP trong thư mục uploads
        location ~ \.(php|phtml|phar)$ {
            deny all;
        }
    }
}
```

### 3. Tạo Cơ sở Dữ liệu & Người dùng chuyên biệt
```bash
mysql -u root -p
```
```sql
CREATE DATABASE lumiere_spa_prod CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'lumiere_user'@'localhost' IDENTIFIED BY 'StrongPassword_2026!';
GRANT SELECT, INSERT, UPDATE, DELETE ON lumiere_spa_prod.* TO 'lumiere_user'@'localhost';
FLUSH PRIVILEGES;
```
Import dữ liệu:
```bash
mysql -u lumiere_user -p lumiere_spa_prod < database/schema.sql
mysql -u lumiere_user -p lumiere_spa_prod < database/seed.sql
```

### 4. Cấu hình .env trên Production
```bash
cp .env.example .env
nano .env
```
Thiết lập:
- `APP_ENV=production`
- `APP_DEBUG=false` *(Bắt buộc để tắt hiển thị lỗi ra màn hình)*
- `APP_URL=https://lumierespa.vn`
- `SESSION_SECURE_COOKIE=true` *(Bắt buộc bật cho HTTPS)*
- Cập nhật tài khoản CSDL `lumiere_user` và `GEMINI_API_KEY` chính thức.

### 5. Phân quyền thư mục
```bash
chown -R www-data:www-data /var/www/WebSpa
chmod -R 755 /var/www/WebSpa
chmod -R 775 /var/www/WebSpa/storage /var/www/WebSpa/public/uploads
```

---

## 📚 11. Danh Mục Tài Liệu Bàn Giao (Documentation)

Hệ thống tài liệu đầy đủ được lưu trữ trong thư mục [docs/](file:///l:/CS403/WebSpa/docs):
- [USER_MANUAL_CUSTOMER.md](file:///l:/CS403/WebSpa/docs/USER_MANUAL_CUSTOMER.md): Sổ tay hướng dẫn chi tiết dành cho Khách hàng (23 chức năng).
- [USER_MANUAL_STAFF.md](file:///l:/CS403/WebSpa/docs/USER_MANUAL_STAFF.md): Sổ tay hướng dẫn dành cho Kỹ thuật viên Spa.
- [USER_MANUAL_ADMIN.md](file:///l:/CS403/WebSpa/docs/USER_MANUAL_ADMIN.md): Sổ tay điều hành và quản trị hệ thống dành cho Quản lý & Admin.
- [TECHNICAL_DOCUMENTATION.md](file:///l:/CS403/WebSpa/docs/TECHNICAL_DOCUMENTATION.md): Tài liệu kỹ thuật chi tiết về kiến trúc MVC, Routing, Database ERD, Security và API.
- [22_TESTING_REPORT.md](file:///l:/CS403/WebSpa/docs/22_TESTING_REPORT.md): Báo cáo kiểm thử tích hợp 411 ca kiểm thử.
- [22_SECURITY_AUDIT.md](file:///l:/CS403/WebSpa/docs/22_SECURITY_AUDIT.md): Báo cáo kiểm toán an ninh thông tin theo chuẩn OWASP.
- [22_RELEASE_READINESS_REPORT.md](file:///l:/CS403/WebSpa/docs/22_RELEASE_READINESS_REPORT.md): Báo cáo đánh giá mức độ sẵn sàng triển khai.
- [FINAL_PROJECT_REPORT.md](file:///l:/CS403/WebSpa/docs/FINAL_PROJECT_REPORT.md): Báo cáo tổng kết toàn diện toàn bộ dự án.

---

## 🏷 12. Thông Tin Phiên Bản

- **Tên dự án:** TranLoc SPA – Luxury Wellness & Beauty Care (`CONG TY TNHH CNPM SPA`)
- **Liên hệ:** Email `tranlocqb05@gmail.com` | Hotline `0778591167` | Địa chỉ `150/8 Nguyễn Như Hạnh, Thanh Khê, Đà Nẵng` (`08:00 - 20:30`)
- **Phiên bản:** 1.0.0 Production Ready
- **Giai đoạn:** Hoàn tất Prompt 23 – Deployment & Final Documentation
- **Tác giả:** Đội ngũ Phát triển Phần mềm TranLoc SPA
- **Bản quyền:** © 2026 TranLoc SPA (CONG TY TNHH CNPM SPA). All rights reserved.
