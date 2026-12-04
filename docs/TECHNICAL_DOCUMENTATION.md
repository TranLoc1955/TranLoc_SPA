# TÀI LIỆU KỸ THUẬT HỆ THỐNG (TECHNICAL SYSTEM DOCUMENTATION)
## TranLoc SPA – WEBSITE QUẢN LÝ & KINH DOANH DỊCH VỤ SPA TÍCH HỢP GEMINI AI

**Dự án:** TranLoc SPA (CONG TY TNHH CNPM SPA)  
**Phiên bản:** 1.0.0 Production Ready  
**Tác giả:** Đội ngũ Kỹ thuật & Kiến trúc Phần mềm TranLoc SPA  
**Ngày phát hành:** 10/11/2026  

---

## MỤC LỤC
1. [Giới thiệu hệ thống](#1-giới-thiệu-hệ-thống)
2. [Mục tiêu và phạm vi](#2-mục-tiêu-và-phạm-vi)
3. [Công nghệ sử dụng](#3-công-nghệ-sử-dụng)
4. [Kiến trúc hệ thống PHP MVC thuần](#4-kiến-trúc-hệ-thống-php-mvc-thuần)
5. [Cấu trúc thư mục dự án](#5-cấu-trúc-thư-mục-dự-án)
6. [Quy trình tiếp nhận và phân phối yêu cầu (Routing Lifecycle)](#6-quy-trình-tiếp-nhận-và-phân-phối-yêu-cầu-routing-lifecycle)
7. [Tổ chức phân tầng Controller, Model và Service](#7-tổ-chức-phân-tầng-controller-model-và-service)
8. [Cơ chế Xác thực & Phân quyền (Authentication & Authorization)](#8-cơ-chế-xác-thực--phân-quyền-authentication--authorization)
9. [Kiến trúc Cơ sở dữ liệu (Database Architecture)](#9-kiến-trúc-cơ-sở-dữ-liệu-database-architecture)
10. [Sơ đồ thực thể quan hệ (ERD - Entity Relationship Diagram)](#10-sơ-đồ-thực-thể-quan-hệ-erd---entity-relationship-diagram)
11. [Các phân hệ nghiệp vụ cốt lõi](#11-các-phân-hệ-nghiệp-vụ-cốt-lõi)
12. [Quy trình nghiệp vụ Đơn hàng (Order Workflow)](#12-quy-trình-nghiệp-vụ-đơn-hàng-order-workflow)
13. [Quy trình nghiệp vụ Thanh toán & VietQR (Payment Workflow)](#13-quy-trình-nghiệp-vụ-thanh-toán--vietqr-payment-workflow)
14. [Quy trình nghiệp vụ Đặt lịch & Máy trạng thái (Appointment Workflow)](#14-quy-trình-nghiệp-vụ-đặt-lịch--máy-trạng-thái-appointment-workflow)
15. [Kiến trúc Trợ lý ảo Gemini AI Chatbot](#15-kiến-trúc-trợ-lý-ảo-gemini-ai-chatbot)
16. [Kiến trúc Trợ lý Đặt lịch thông minh (AI Booking Assistant)](#16-kiến-trúc-trợ-lý-đặt-lịch-thông-minh-ai-booking-assistant)
17. [Danh mục API & Tuyến đường (Routes) quan trọng](#17-danh-mục-api--tuyến-đường-routes-quan-trọng)
18. [Kiến trúc An toàn Thông tin & Phòng thủ Bảo mật (Security Architecture)](#18-kiến-trúc-an-toàn-thông-tin--phòng-thủ-bảo-mật-security-architecture)
19. [Cấu hình biến môi trường (Environment Configuration)](#19-cấu-hình-biến-môi-trường-environment-configuration)
20. [Hướng dẫn Triển khai (Deployment Guide)](#20-hướng-dẫn-triển-khai-deployment-guide)
21. [Quy trình Sao lưu & Phục hồi Dữ liệu (Backup & Restore)](#21-quy-trình-sao-lưu--phục-hồi-dữ-liệu-backup--restore)
22. [Chẩn đoán sự cố & Khắc phục lỗi (Troubleshooting Guide)](#22-chẩn-đoán-sự-cố--khắc-phục-lỗi-troubleshooting-guide)

---

### 1. Giới thiệu hệ thống
LUMIÈRE SPA là nền tảng số hóa toàn diện dành cho chuỗi Spa trị liệu cao cấp, kết hợp hai mô hình cốt lõi:
- **Thương mại điện tử bán lẻ (E-commerce):** Kinh doanh tinh dầu, mỹ phẩm dưỡng da và nến thơm hữu cơ.
- **Quản lý dịch vụ & Đặt lịch hẹn trực tuyến (Service & Appointment Booking):** Hệ thống đặt lịch thông minh với khả năng khớp nối chuyên viên theo chứng chỉ, tính toán ca trực và ngăn ngừa xung đột lịch hẹn.
- **Trợ lý AI Trí tuệ Nhân tạo (Gemini AI Concierge):** Tư vấn sản phẩm, dịch vụ và hỗ trợ đặt lịch tự động dựa trên dữ liệu thời gian thực từ cơ sở dữ liệu MySQL.

### 2. Mục tiêu và phạm vi
- **Hiệu năng & Độc lập:** Xây dựng trên nền tảng PHP MVC thuần, không phụ thuộc framework cồng kềnh (No Laravel/Symfony), tốc độ tải trang dưới 500ms trên máy chủ tiêu chuẩn.
- **Độ tin cậy dữ liệu:** Đảm bảo tính toán tài chính nhất quán 100%, bảo vệ kho hàng và lịch hẹn bằng cơ chế khóa dòng bi quan (Pessimistic Locking `FOR UPDATE`).
- **Bảo mật chuẩn OWASP:** Phòng chống toàn diện các nguy cơ CSRF, XSS, SQLi, IDOR, Session Hijacking, File Upload và Prompt Injection.

### 3. Công nghệ sử dụng
- **Ngôn ngữ Backend:** PHP 8.1+ (sử dụng Typed Properties, Match Expressions, Nullsafe Operator).
- **Cơ sở dữ liệu:** MySQL 8+ / MariaDB 10.4, Storage Engine: InnoDB, Charset: `utf8mb4_unicode_ci`.
- **Giao tiếp CSDL:** PHP Data Objects (PDO) với Prepared Statements và Transaction Management.
- **Frontend:** HTML5 ngữ nghĩa, CSS3 Variables (Design System tông màu Luxury Wellness: Cream, Warm Beige, Sage Green, Champagne Gold), Vanilla JavaScript (ES6+ Modules, Fetch API).
- **Trí tuệ nhân tạo:** Google Gemini API (`gemini-1.5-flash`), kết nối qua cURL REST API.
- **Máy chủ Web:** Apache 2.4 (hỗ trợ `mod_rewrite`), tương thích Nginx qua FastCGI.

---

### 4. Kiến trúc hệ thống PHP MVC thuần
Hệ thống tuân thủ mô hình kiến trúc phân lớp sạch (Clean Layered Architecture):

```
+-------------------------------------------------------------------------------+
|                                CLIENT BROWSER                                 |
|                HTML5 / CSS3 Variables / Vanilla JS Fetch API                  |
+-------------------------------------------------------------------------------+
                                      |
                                      v (HTTP Requests)
+-------------------------------------------------------------------------------+
|               PUBLIC ENTRY POINT (public/index.php & .htaccess)               |
|      - Bắt đầu vòng đời, nạp Autoloader, nạp Helpers, định nghĩa BASE_DIR     |
+-------------------------------------------------------------------------------+
                                      |
                                      v
+-------------------------------------------------------------------------------+
|                         APP CORE (app/Core/App.php)                           |
|      - Load Environment (.env)                                                |
|      - Centralized Error / Exception Handling (app/storage/logs/app.log)       |
|      - Safe Session Initiation (session_start_safe)                           |
|      - Router Dispatching                                                     |
+-------------------------------------------------------------------------------+
                                      |
                                      v
+-------------------------------------------------------------------------------+
|                 MIDDLEWARE LAYER (AuthMiddleware, RoleMiddleware)             |
|      - Kiểm tra đăng nhập, xác thực Session, phân quyền RBAC (admin/staff)    |
+-------------------------------------------------------------------------------+
                                      |
                                      v
+-------------------------------------------------------------------------------+
|                     CONTROLLER LAYER (app/Controllers/)                       |
|   Admin\           |   Staff\               |   Customer\          |  Api\    |
|   - Nhận Input     |   - Nhận Input         |   - Nhận Input       |  - JSON  |
|   - CSRF Verify    |   - Cập nhật ca trực   |   - Giỏ hàng/Đặt lịch|  - Chat  |
+-------------------------------------------------------------------------------+
                                      |
                                      v
+-------------------------------------------------------------------------------+
|                       SERVICE LAYER (app/Services/)                           |
|   - Đóng gói 100% logic nghiệp vụ, tính toán chiết khấu, đối soát VietQR       |
|   - Quản lý Database Transactions, Pessimistic Locking (SELECT ... FOR UPDATE)|
|   - Tương tác Google Gemini REST API & Xử lý Prompt Sandboxing                |
+-------------------------------------------------------------------------------+
                                      |
                                      v
+-------------------------------------------------------------------------------+
|                        MODEL LAYER (app/Models/)                              |
|   - Kế thừa App\Core\Model, kết nối Singleton Database (PDO)                   |
|   - 100% Prepared Statements, CRUD dữ liệu an toàn                             |
+-------------------------------------------------------------------------------+
                                      |
                                      v
+-------------------------------------------------------------------------------+
|                        DATABASE (MySQL 8+ / MariaDB)                          |
|   23 Bảng InnoDB, Foreign Key Constraints, Transactions ACID                   |
+-------------------------------------------------------------------------------+
```

---

### 5. Cấu trúc thư mục dự án
```
WebSpa/
├── .env                          # Biến môi trường nội bộ (Git-ignored)
├── .env.example                  # File cấu hình mẫu chuẩn
├── .gitignore                    # Loại trừ tệp tạm, logs, uploads, secrets
├── .htaccess                     # Bảo vệ thư mục gốc, chặn truy cập mã nguồn
├── README.md                     # Tài liệu hướng dẫn khởi động dự án
├── app/                          # Mã nguồn ứng dụng MVC
│   ├── config/                   # Cấu hình hệ thống (app.php, database.php, gemini.php, payment.php)
│   ├── Controllers/              # Điều phối xử lý yêu cầu
│   │   ├── Admin/                # Controllers Quản trị viên
│   │   ├── Customer/             # Controllers Khách hàng & Thành viên
│   │   ├── Staff/                # Controllers Kỹ thuật viên
│   │   ├── AuthController.php    # Đăng ký, Đăng nhập, Đăng xuất
│   │   ├── ChatbotController.php # API Chatbot & AI Booking Assistant
│   │   └── HomeController.php    # Trang chủ & Trang tĩnh
│   ├── Core/                     # Các lớp lõi (App, Controller, Model, Router, Database, View)
│   ├── helpers/                  # Hàm trợ giúp (auth, security, session, url, view)
│   ├── Models/                   # Lớp giao tiếp CSDL (23 Models thực thể)
│   ├── Services/                 # Tầng nghiệp vụ chuyên sâu (26 Services)
│   └── Views/                    # Giao diện người dùng (Blade-like PHP Templates)
│       ├── admin/                # Views Quản trị viên
│       ├── auth/                 # Views Đăng ký / Đăng nhập
│       ├── customer/             # Views Khách hàng (Shop, Cart, Booking, Account)
│       ├── errors/               # Giao diện lỗi (403, 404, 500)
│       ├── layouts/              # Template khung chính (header, footer, nav)
│       └── staff/                # Views Kỹ thuật viên
├── database/                     # CSDL & Di trú
│   ├── schema.sql                # DDL cấu trúc 25 bảng CSDL chuẩn
│   └── seed.sql                  # DML dữ liệu khởi tạo chuẩn hóa
├── docs/                         # Toàn bộ tài liệu phân tích, thiết kế & báo cáo
├── public/                       # Thư mục Web Root công khai duy nhất
│   ├── .htaccess                 # Điều hướng Front Controller & chặn tệp ẩn
│   ├── index.php                 # Điểm đón tiếp duy nhất (Front Controller)
│   ├── assets/                   # Tài nguyên tĩnh (css, js, images)
│   └── uploads/                  # Thư mục lưu ảnh tải lên (có .htaccess chống PHP exec)
├── routes/                       # Khai báo tuyến đường
│   └── web.php                   # Định tuyến toàn bộ 16 phân hệ ứng dụng
└── storage/                      # Dữ liệu nội bộ ứng dụng
    └── logs/                     # Nhật ký lỗi ứng dụng (app.log)
```

---

### 6. Quy trình tiếp nhận và phân phối yêu cầu (Routing Lifecycle)
1. **Yêu cầu HTTP gửi đến:** Apache đọc `public/.htaccess` chuyển hướng yêu cầu không phải tệp tĩnh vào `public/index.php`.
2. **Khởi tạo ứng dụng:** `index.php` nạp Autoloader, các Helpers và gọi `App::run()`.
3. **Nạp biến môi trường & Xử lý lỗi:** `App::loadEnvironment()` nạp biến từ `.env`, `setupErrorHandling()` cấu hình bắt lỗi PHP Notices/Warnings thành ErrorException.
4. **Khởi động Session an toàn:** `session_start_safe()` cấu hình cookie `HttpOnly`, `SameSite=Lax`, và `Secure` (tự động bật nếu có HTTPS).
5. **Đăng ký Tuyến đường (Routes):** `routes/web.php` ánh xạ URL và HTTP Verb vào `[Controller::class, 'method']`.
6. **Kiểm tra Middleware:**
   - Tuyến đường công khai: Chuyển tiếp ngay.
   - Tuyến đường yêu cầu đăng nhập: Qua `AuthMiddleware`.
   - Tuyến đường phân quyền: Qua `RoleMiddleware(['admin'])` hoặc `RoleMiddleware(['staff', 'admin'])`.
7. **Điều phối Controller:** Controller kiểm tra CSRF (với POST/PUT/DELETE), chuẩn hóa dữ liệu, gọi Service xử lý và trả về View HTML hoặc JSON Response.

---

### 7. Tổ chức phân tầng Controller, Model và Service
- **Controller Layer:** Đóng vai trò mỏng (Thin Controller). Nhiệm vụ: Tiếp nhận Request, xác thực CSRF Token, kiểm tra Input hợp lệ, gọi Service tương ứng và chuyển tiếp dữ liệu tới View.
- **Service Layer:** Đóng vai trò dày (Fat Service). Nhiệm vụ: Chứa 100% logic nghiệp vụ phức tạp:
  - `OrderService`: Quản lý giỏ hàng, áp dụng voucher, mở Transaction, khóa hàng tồn kho `FOR UPDATE`, trừ kho, hoàn kho.
  - `AppointmentBookingService` & `AppointmentWorkflowService`: Quản lý lịch hẹn 6 bước, tính toán slot trống, thời gian đệm 15p, chống xung đột lịch, máy trạng thái xử lý ca trực.
  - `PaymentService`: Sinh mã VietQR chuẩn EMVCo, xác nhận sao kê, upload minh chứng.
  - `ReviewService`: Kiểm tra quyền đánh giá (đơn đã giao hoặc lịch đã xong), chống gửi trùng.
- **Model Layer:** Kế thừa từ `App\Core\Model`, quản lý tương tác bảng dữ liệu qua Singleton PDO instance, cung cấp các hàm CRUD chuẩn hóa với prepared statements.

---

### 8. Cơ chế Xác thực & Phân quyền (Authentication & Authorization)
- **Hệ thống phân quyền 3 cấp độ (RBAC):**
  1. `customer`: Khách hàng mua sắm, đặt lịch, quản lý đơn hàng cá nhân, gửi nhận xét, nhận thông báo.
  2. `staff`: Kỹ thuật viên xem ca làm việc, cập nhật trạng thái lịch hẹn được phân công (`confirmed` -> `in_progress` -> `completed` / `no_show`).
  3. `admin`: Toàn quyền quản trị hệ thống, duyệt đơn hàng, xác nhận thanh toán, phê duyệt lịch nghỉ, điều phối KTV, quản lý voucher và xem báo cáo doanh thu.
- **Phòng chống tấn công Session:**
  - Tái tạo ID phiên làm việc (`session_regenerate_id(true)`) ngay sau khi đăng nhập thành công.
  - Xóa sạch session và thu hồi cookie khi người dùng đăng xuất.
- **Phòng chống IDOR:**
  - Mọi hàm truy vấn chi tiết đơn hàng hoặc lịch hẹn phía khách hàng đều có mệnh đề kiểm tra: `(int)$entity['user_id'] === (int)current_user_id()`. Khách hàng khác can thiệp đều nhận mã lỗi 403 Forbidden.

---

### 9. Kiến trúc Cơ sở dữ liệu (Database Architecture)
Cơ sở dữ liệu bao gồm **23 bảng nghiệp vụ chính**:
- **Nhóm Người dùng & Nhân sự:** `roles`, `users`, `employees`, `employee_schedules`, `employee_services`, `employee_time_off`.
- **Nhóm Sản phẩm & Mua sắm:** `categories`, `products`, `product_images`, `carts`, `cart_items`, `orders`, `order_items`, `payments`.
- **Nhóm Dịch vụ & Đặt lịch:** `service_categories`, `services`, `appointments`, `appointment_services`.
- **Nhóm Tiếp thị & Khách hàng:** `vouchers`, `voucher_usages`, `reviews`, `notifications`.
- **Nhóm Trợ lý AI:** `chatbot_conversations`, `chatbot_messages`.
- **Nhóm Giám sát:** `activity_logs`.

---

### 10. Sơ đồ thực thể quan hệ (ERD - Entity Relationship Diagram)

```mermaid
erDiagram
    users ||--o{ orders : places
    users ||--o{ appointments : books
    users ||--o{ reviews : writes
    users ||--o{ notifications : receives
    users ||--o| employees : assigns_profile

    categories ||--o{ products : contains
    products ||--o{ product_images : has
    products ||--o{ order_items : ordered_as
    orders ||--o{ order_items : includes
    orders ||--o| payments : pays_for
    orders }o--o| vouchers : applies

    service_categories ||--o{ services : groups
    services ||--o{ appointment_services : booked_in
    appointments ||--o{ appointment_services : details
    employees ||--o{ appointments : serves
    employees ||--o{ employee_schedules : rosters
    employees ||--o{ employee_services : certifies
    employees ||--o{ employee_time_off : requests

    vouchers ||--o{ voucher_usages : logs
    users ||--o{ voucher_usages : uses
    
    users ||--o{ chatbot_conversations : owns
    chatbot_conversations ||--o{ chatbot_messages : contains
```

---

### 11. Các phân hệ nghiệp vụ cốt lõi
1. **Module Mua sắm & Tồn kho:** Cho phép khách hàng thêm sản phẩm vào giỏ, gộp giỏ hàng khách vãng lai khi đăng nhập, kiểm soát tồn kho theo thời gian thực.
2. **Module Đặt lịch thông minh:** Wizard 6 bước lọc theo chuyên môn kỹ thuật viên, tự động tính tổng thời lượng dịch vụ + 15 phút thời gian đệm, kiểm tra lịch trống và ngăn chặn triệt để đặt trùng lịch (Double-booking).
3. **Module Thanh toán VietQR:** Sinh chuỗi mã QR theo chuẩn EMVCo, tạo cú pháp chuyển khoản tự động, cho phép tải lên biên nhận chuyển tiền để kế toán đối soát.
4. **Module Đánh giá có điều kiện:** Chỉ cho phép khách hàng đánh giá sau khi đơn hàng đã giao (`delivered`) hoặc buổi trị liệu đã hoàn tất (`completed`), tự động tính lại điểm sao trung bình cho sản phẩm và dịch vụ.
5. **Module Quản lý Voucher:** Kiểm soát điều kiện áp dụng (giá trị tối thiểu, hạn mức giảm, ngày hiệu lực, giới hạn theo người dùng), khóa dòng bi quan chống vượt hạn mức trong giờ cao điểm.
6. **Module Trung tâm Thông báo:** Hệ thống thông báo thời gian thực trong ứng dụng (In-App Notifications) cập nhật tiến độ đơn hàng và lịch hẹn.

---

### 12. Quy trình nghiệp vụ Đơn hàng (Order Workflow)

```mermaid
flowchart TD
    A["Khách hàng chọn sản phẩm vào Giỏ hàng"] --> B["Tiến hành Checkout & Áp dụng Voucher"]
    B --> C["Khóa hàng tồn kho trong Transaction (Pessimistic Locking)"]
    C --> D{"Đủ tồn kho & Voucher hợp lệ?"}
    D -- Không --> E["Báo lỗi cụ thể & Rollback Transaction"]
    D -- Có --> F["Trừ tồn kho, Tăng used_count Voucher, Tạo Order & Payment"]
    F --> G["Trạng thái: PENDING (Chờ xác nhận / Đối soát)"]
    G --> H["Admin kiểm tra đối soát -> Chuyển CONFIRMED"]
    H --> I["Kho đóng gói niêm phong -> Chuyển PROCESSING"]
    I --> J["Giao bưu tá vận chuyển -> Chuyển SHIPPING"]
    J --> K["Khách nhận kiện hàng -> Chuyển DELIVERED"]
    G -. Khách hoặc Admin hủy .-> L["HỦY ĐƠN: Hoàn trả số lượng tồn kho & Thu hồi lượt dùng Voucher"]
```

---

### 13. Quy trình nghiệp vụ Thanh toán & VietQR (Payment Workflow)
1. **Khởi tạo giao dịch:** Khi đơn hàng hoặc lịch hẹn được tạo, bản ghi `payments` được tự động tạo với trạng thái `pending`.
2. **Phương thức VietQR:**
   - Hệ thống đọc cấu hình ngân hàng tại `app/config/payment.php`.
   - Sinh URL hình ảnh VietQR thông qua API VietQR chuẩn: `https://img.vietqr.io/image/{BANK_CODE}-{ACCOUNT_NUMBER}-compact2.png?amount={AMOUNT}&addInfo={ORDER_CODE}`.
   - Khách hàng quét mã trên App ngân hàng để chuyển khoản đúng số tiền và nội dung.
3. **Đối soát biên lai:** Khách hàng tải ảnh chụp biên lai chuyển tiền thành công lên hệ thống. Kế toán Spa đối soát sao kê ngân hàng và bấm **Xác Nhận Thanh Toán** trong Admin Portal, đơn hàng tự động chuyển sang `confirmed`.

---

### 14. Quy trình nghiệp vụ Đặt lịch & Máy trạng thái (Appointment Workflow)

```mermaid
stateDiagram-v2
    [*] --> Pending: Khách đặt lịch thành công qua Website
    Pending --> Confirmed: Admin / Lễ tân gọi điện xác nhận
    Pending --> Cancelled: Khách hủy (>2h) hoặc Admin hủy
    Confirmed --> InProgress: Kỹ thuật viên đón khách vào phòng & bấm Bắt đầu
    Confirmed --> NoShow: Khách không đến sau 30 phút giờ hẹn
    Confirmed --> Cancelled: Khách hủy (>2h) hoặc Admin hủy
    InProgress --> Completed: Kỹ thuật viên kết thúc liệu trình trị liệu
    Completed --> [*]
    Cancelled --> [*]
    NoShow --> [*]
```

- **Quy tắc chuyển đổi trạng thái (Transition Rules):**
  - Chỉ Admin/Lễ tân có quyền duyệt `pending` sang `confirmed`.
  - Kỹ thuật viên không được phép nhảy cóc trạng thái (ví dụ từ `pending` sang thẳng `completed`).
  - Khách hàng chỉ được hủy lịch trực tuyến nếu thời điểm hủy cách giờ bắt đầu tối thiểu **02 tiếng**.
  - Nút **Đánh dấu Vắng mặt (No-Show)** chỉ hiển thị cho KTV sau khi quá giờ bắt đầu **30 phút**.

---

### 15. Kiến trúc Trợ lý ảo Gemini AI Chatbot
- **Kết nối API:** Sử dụng mô hình `gemini-1.5-flash` thông qua cURL REST API tới Google AI Studio.
- **System Instructions:** Định hình nhân cách `LUMIÈRE Concierge` – Trợ lý tư vấn sắc đẹp lịch thiệp, thấu cảm, văn phong sang trọng và tuân thủ quy tắc khước từ y tế (Medical Disclaimer).
- **Kiểm soát Tần suất (Rate Limiting):** Tối đa 15 yêu cầu / phút trên mỗi phiên làm việc nhằm ngăn ngừa lạm dụng chi phí API.
- **Lưu trữ hội thoại:** Lưu trữ lịch sử tại `chatbot_conversations` và `chatbot_messages` hỗ trợ khách hàng tiếp tục cuộc trò chuyện khi đổi trang.

---

### 16. Kiến trúc Trợ lý Đặt lịch thông minh (AI Booking Assistant)
AI Booking Assistant là tầng xử lý chuyên sâu tích hợp kỹ thuật **RAG (Retrieval-Augmented Generation)**:
1. **Intent & Entity Extraction (`ChatbotIntentService`):**
   - Phân tích câu hỏi tự nhiên của khách hàng thành các ý định: `BOOKING_SERVICE_SELECTION`, `BOOKING_EMPLOYEE_SELECTION`, `BOOKING_DATE_SELECTION`, `BOOKING_TIME_SELECTION`, `BOOKING_AVAILABILITY_CHECK`.
   - Trích xuất thực thể: Tên dịch vụ, thời lượng (phút), ngày hẹn tương đối (*hôm nay, ngày mai, chiều thứ 7*), giờ hẹn (*15h30*).
2. **Đối soát CSDL thời gian thực (`ChatbotContextService`):**
   - Truy vấn trực tiếp các bảng `services`, `employees`, `employee_schedules`, `employee_time_off` và `appointments`.
   - Trả về danh sách kỹ thuật viên hợp lệ và các khung giờ còn trống thực tế.
3. **Rich Card & Deep-Linking (`public/assets/js/chatbot.js`):**
   - Hiển thị thẻ tóm tắt lịch hẹn đề xuất trực quan.
   - Nút bấm **Tiếp Tục Đặt Lịch** chứa tham số mã hóa URL, tự động mở trang `/booking` với toàn bộ dịch vụ, chuyên viên, ngày và giờ đã được điền sẵn 100%.

---

### 17. Danh mục API & Tuyến đường (Routes) quan trọng

```
+-------------------------------------------------------------------------------------------------------+
| METHOD | URI PATH                                 | CONTROLLER ACTION             | QUYỀN TRUY CẬP    |
+--------+------------------------------------------+-------------------------------+-------------------+
| GET    | /                                        | HomeController::index         | Công khai (Guest) |
| GET    | /products                                | ProductController::index      | Công khai         |
| GET    | /products/{slug}                         | ProductController::show       | Công khai         |
| GET    | /services                                | ServiceController::index      | Công khai         |
| GET    | /booking                                 | BookingController::index      | Công khai / User  |
| POST   | /booking/confirm                         | BookingController::confirm    | Đã đăng nhập      |
| POST   | /cart/add                                | CartController::add           | Công khai (Guest) |
| POST   | /checkout/process                        | CheckoutController::process   | Đã đăng nhập      |
| POST   | /api/chatbot/send                        | ChatbotController::send       | CSRF + Rate Limit |
| GET    | /api/chatbot/conversations               | ChatbotController::list       | Chính chủ Session |
| POST   | /api/vouchers/validate                   | VoucherController::validate   | CSRF Token        |
| GET    | /staff/dashboard                         | Staff\DashboardController     | Staff & Admin     |
| POST   | /staff/appointments/{id}/status          | Staff\AppointmentController   | Staff & Admin     |
| GET    | /admin/dashboard                         | Admin\DashboardController     | Chỉ Admin         |
| POST   | /admin/appointments/{id}/reassign        | Admin\AppointmentController   | Chỉ Admin         |
| POST   | /admin/payments/{id}/confirm             | Admin\PaymentController       | Chỉ Admin         |
| GET    | /admin/reports                           | Admin\ReportController        | Chỉ Admin         |
+-------------------------------------------------------------------------------------------------------+
```

---

### 18. Kiến trúc An toàn Thông tin & Phòng thủ Bảo mật (Security Architecture)
- **Xác thực:** Mã hóa mật khẩu một chiều Bcrypt (`password_hash`).
- **Phân quyền RBAC:** Bảo vệ hai lớp ở tầng định tuyến (`RoleMiddleware`) và bên trong phương thức Controller.
- **Chống IDOR:** Xác minh quyền sở hữu `user_id` trên mọi tài nguyên cá nhân.
- **Chống SQLi:** 100% câu lệnh dùng PDO prepared statements.
- **Chống XSS:** Mã hóa đầu ra View qua `e()`, disarm HTML đầu vào trước khi render Markdown trong Chatbot.
- **Chống CSRF:** Cấp phát token ngẫu nhiên trên session, kiểm tra trên 100% form POST/PUT/DELETE.
- **Tải tệp an toàn (`FileUploader`):** Kiểm tra phần mở rộng (`jpg, jpeg, png, webp`), xác thực MIME thực tế qua `finfo_file`, sinh tên ngẫu nhiên, thư mục `public/uploads/.htaccess` chặn thực thi script.
- **Chống Prompt Injection:** Áp dụng ranh giới dữ liệu XML `<user_query>...</user_query>` và chỉ thị hệ thống khước từ phá vỡ quy tắc.

---

### 19. Cấu hình biến môi trường (Environment Configuration)
Tệp `.env` được lưu tại thư mục gốc, cấu hình chuẩn cho Production:

```env
APP_NAME="TranLoc SPA"
APP_COMPANY_NAME="CONG TY TNHH CNPM SPA"
APP_EMAIL=tranlocqb05@gmail.com
APP_HOTLINE=0778591167
APP_ADDRESS="150/8 Nguyễn Như Hạnh, Thanh Khê, Đà Nẵng"
APP_OPENING_HOURS="08:00 - 20:30"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tranlocspa.vn

DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=lumiere_spa_prod
DB_USER=lumiere_user
DB_PASS=MatKhauBaoMatCucCao_2026!
DB_CHARSET=utf8mb4

SESSION_NAME=LUMIERE_PROD_SESS
SESSION_LIFETIME=7200
SESSION_SECURE_COOKIE=true

GEMINI_API_KEY=AIzaSyD_SECRET_PRODUCTION_KEY_DO_NOT_SHARE
GEMINI_MODEL=gemini-1.5-flash
GEMINI_API_URL=https://generativelanguage.googleapis.com/v1beta/models/{model}:generateContent
GEMINI_TIMEOUT=30

BANK_NAME="VietComBank"
BANK_CODE=VCB
BANK_BRANCH="Đà Nẵng"
BANK_ACCOUNT_NUMBER="1036646124"
BANK_ACCOUNT_HOLDER="TRAN VAN LOC"
BANK_TRANSFER_PREFIX="Tran Loc SPA"
```

---

### 20. Hướng dẫn Triển khai (Deployment Guide)

#### A. Triển khai Môi trường Phát triển (Local - XAMPP)
1. Tải và cài đặt XAMPP (hỗ trợ PHP 8.1 trở lên).
2. Sao chép thư mục mã nguồn vào `C:\xampp\htdocs\WebSpa`.
3. Khởi động **Apache** và **MySQL** trên XAMPP Control Panel.
4. Truy cập `http://localhost/phpmyadmin`, tạo cơ sở dữ liệu `lumiere_spa` với bảng mã `utf8mb4_unicode_ci`.
5. Import lần lượt hai tệp:
   - `database/schema.sql` (tạo 25 bảng CSDL).
   - `database/seed.sql` (tạo dữ liệu mẫu chuẩn hóa).
6. Sao chép `.env.example` thành `.env`, điền `GEMINI_API_KEY` của bạn.
7. Mở trình duyệt truy cập: `http://localhost/WebSpa/public` để trải nghiệm hệ thống.

#### B. Triển khai Môi trường Sản xuất (Production - Hosting / VPS)
1. **Chuẩn bị máy chủ:** VPS Ubuntu 22.04 LTS hoặc Cloud Hosting hỗ trợ PHP 8.1+, MySQL 8+, Apache 2.4 / Nginx.
2. **Kích hoạt các PHP Extensions:** `pdo_mysql`, `curl`, `mbstring`, `fileinfo`, `json`, `openssl`.
3. **Thiết lập Web Root:** Cấu hình Document Root của Web Server trỏ thẳng vào thư mục `public/`.
4. **Tạo CSDL & Người dùng chuyên biệt:**
   ```sql
   CREATE DATABASE lumiere_spa_prod CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'lumiere_user'@'localhost' IDENTIFIED BY 'StrongPassword_2026!';
   GRANT SELECT, INSERT, UPDATE, DELETE ON lumiere_spa_prod.* TO 'lumiere_user'@'localhost';
   FLUSH PRIVILEGES;
   ```
5. **Import CSDL:** Chạy lệnh `mysql -u lumiere_user -p lumiere_spa_prod < database/schema.sql` và `seed.sql`.
6. **Cấu hình .env Production:** Đặt `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true` và URL HTTPS.
7. **Phân quyền thư mục ghi:**
   ```bash
   chmod -R 755 public/uploads storage/logs
   chown -R www-data:www-data public/uploads storage/logs
   ```
8. **Kích hoạt SSL/TLS:** Cài đặt chứng chỉ Let's Encrypt Certbot để bật kết nối HTTPS an toàn.

---

### 21. Quy trình Sao lưu & Phục hồi Dữ liệu (Backup & Restore)
- **Sao lưu toàn bộ CSDL (Full Backup):**
  ```bash
  mysqldump -u root -p --default-character-set=utf8mb4 --routines --triggers lumiere_spa > backup_lumiere_spa_$(date +\%Y\%m\%d_\%H\%M\%S).sql
  ```
- **Phục hồi CSDL (Restore Database):**
  ```bash
  mysql -u root -p --default-character-set=utf8mb4 lumiere_spa < backup_lumiere_spa_20261110.sql
  ```
- **Lưu trữ bản sao lưu:** Lưu trữ bản backup tại phân vùng độc lập hoặc đẩy lên dịch vụ đám mây (Amazon S3 / Google Cloud Storage) có mã hóa.

---

### 22. Chẩn đoán sự cố & Khắc phục lỗi (Troubleshooting Guide)
1. **Lỗi "404 Not Found" khi truy cập các trang con:**
   - *Nguyên nhân:* Apache chưa bật `mod_rewrite` hoặc chưa cho phép `AllowOverride All`.
   - *Khắc phục:* Chạy lệnh `sudo a2enmod rewrite` và sửa file VirtualHost cấu hình `<Directory /path/to/public> AllowOverride All </Directory>`.
2. **Lỗi "500 Internal Server Error" (Màn hình Sự cố hệ thống):**
   - *Nguyên nhân:* Ngoại lệ chưa bắt hoặc sai thông tin kết nối CSDL trong `.env`.
   - *Khắc phục:* Mở tệp `storage/logs/app.log` để xem thông điệp lỗi chi tiết kèm stack trace; kiểm tra lại `DB_USER` và `DB_PASS`.
3. **Chatbot phản hồi "Trợ lý AI đang bận hoặc chưa được kích hoạt":**
   - *Nguyên nhân:* `GEMINI_API_KEY` trong `.env` chưa được cấu hình hoặc đã hết hạn ngạch (quota) từ Google Cloud.
   - *Khắc phục:* Kiểm tra tệp `.env`, cập nhật API Key mới từ Google AI Studio và khởi động lại dịch vụ web.
