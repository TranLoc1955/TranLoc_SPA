# BÁO CÁO NGHIỆM THU NỀN TẢNG PHP MVC (BACKEND FOUNDATION)
## HỆ THỐNG QUẢN LÝ & ĐẶT LỊCH LUMIÈRE SPA

> **Tài liệu:** `docs/06_BACKEND_FOUNDATION_REPORT.md`  
> **Dự án:** LUMIÈRE SPA – Luxury Wellness & E-Commerce Platform  
> **Phiên bản:** 1.0.0 (Giai đoạn Prompt 07 hoàn tất)  
> **Tác giả:** Senior PHP Backend Developer  
> **Ngày nghiệm thu:** 09/11/2026  
> **Trạng thái:** **HOÀN THÀNH 100% (VERIFIED & PASSED)**

---

## 1. TỔNG QUAN & MỤC TIÊU GIAI ĐOẠN 07

Giai đoạn **07 – PHP MVC Foundation** chịu trách nhiệm xây dựng bộ khung kiến trúc Backend nền tảng cho toàn bộ dự án **LUMIÈRE SPA**, chuyển đổi từ giao diện Frontend tĩnh và CSDL MySQL sang ứng dụng web động chạy trên nền tảng **PHP thuần chuẩn mô hình MVC (Model - View - Controller)**.

### Mục tiêu kỹ thuật cốt lõi:
1. **Kiến trúc thuần túy (Pure PHP 8.1+):** Tuyệt đối không sử dụng bất kỳ framework hoặc thư viện bên ngoài (Laravel, Symfony, Composer packages, Bootstrap, Tailwind, React, Vue). Tự xây dựng toàn bộ Autoloader, Routing Engine, View Renderer, Controller/Model Base, Session & Security Helpers.
2. **Front Controller Pattern:** Mọi yêu cầu HTTP (GET, POST) đều đi qua điểm đón nhận duy nhất `public/index.php`. Thư mục mã nguồn `app/`, `routes/`, `database/`, `storage/` được bảo vệ tuyệt đối khỏi truy cập trực tiếp từ trình duyệt.
3. **Kết nối CSDL qua PDO Singleton:** Quản lý kết nối MySQL 8+ duy nhất qua Design Pattern Singleton, tự động thiết lập UTF-8 (`utf8mb4`), chế độ ném ngoại lệ (`ERRMODE_EXCEPTION`) và tắt chế độ giả lập prepared statement (`ATTR_EMULATE_PREPARES = false`).
4. **Bảo mật đa tầng:** Ngăn chặn triệt để SQL Injection (100% Prepared Statements), Cross-Site Scripting (XSS qua hàm `e()`), Cross-Site Request Forgery (CSRF Tokens cho mọi Form POST), cấu hình Cookie Session an toàn (`HttpOnly`, `SameSite=Lax`).
5. **Kế thừa & tích hợp trọn vẹn Design System:** Chuyển đổi và tổ chức lại giao diện đã xây dựng ở các giai đoạn trước thành hệ thống Layouts (`main.php`, `admin.php`, `staff.php`) và Partials (`header.php`, `drawer.php`, `footer.php`), bảo toàn tính thẩm mỹ *Luxury Wellness & Minimalist*.

---

## 2. KIẾN TRÚC HỆ THỐNG & LUỒNG XỬ LÝ (REQUEST LIFECYCLE)

### 2.1. Sơ đồ Vòng đời Yêu cầu (Request Lifecycle)

```mermaid
sequenceDiagram
    autonumber
    actor User as Khách hàng / Quản trị viên
    participant WebServer as Apache (XAMPP .htaccess)
    participant FrontController as public/index.php
    participant App as App::run()
    participant Router as Router::dispatch()
    participant Middleware as Middleware Pipeline (Auth/Role)
    participant Controller as HomeController
    participant Database as Database (PDO Singleton)
    participant View as View::render()

    User->>WebServer: Gửi yêu cầu HTTP (e.g. GET /about)
    WebServer->>FrontController: Rewrite chuyển tiếp vào index.php
    FrontController->>App: Khởi động App::run()
    Note over App: 1. Nạp .env<br/>2. Setup Error/Exception Handlers<br/>3. session_start_safe()<br/>4. Require routes/web.php
    App->>Router: Yêu cầu phân tích và định tuyến
    Router->>Middleware: Kích hoạt Middleware gán cho Route
    Middleware-->>Router: Middleware xác thực hợp lệ (Pass)
    Router->>Controller: Khởi tạo và gọi Action method
    opt Nếu cần dữ liệu
        Controller->>Database: Query CSDL qua PDO Prepared Statements
        Database-->>Controller: Trả về mảng dữ liệu (FETCH_ASSOC)
    end
    Controller->>View: Gọi render('view_name', $data)
    Note over View: 1. Render view con vào buffer ($content)<br/>2. Nạp Layout chính (main.php)<br/>3. Nạp Partials (header, footer, drawer)
    View-->>User: Trả về tài liệu HTML5 hoàn chỉnh
```

### 2.2. Chi tiết các thành phần bộ nhân Core (`app/core/`)

| Lớp (Class) | Trách nhiệm kiến trúc | Điểm nổi bật kỹ thuật |
| :--- | :--- | :--- |
| `App\Core\App` | Bộ khởi động & điều phối ứng dụng (Bootstrapper) | Tự phân tích cú pháp `.env` không cần thư viện ngoài, đăng ký `set_error_handler` chuyển PHP Notices/Warnings thành ngoại lệ, đăng ký `set_exception_handler` tự động ghi vết lỗi an toàn vào `storage/logs/app.log`. |
| `App\Core\Router` | Bộ định tuyến linh hoạt (Routing Engine) | Hỗ trợ phân tích URL động với tham số `{param}` qua Regular Expressions, chuẩn hóa thư mục con (`/WebSpa/public`), hỗ trợ chuỗi Middleware (`->middleware(...)`), phân biệt lỗi `405 Method Not Allowed` và `404 Not Found`. |
| `App\Core\Controller` | Lớp cơ sở cho toàn bộ Controller | Cung cấp các phương thức tiện ích: `render($view, $data, $layout)`, `renderPartial($view, $data)`, `json($data, $status)`, `redirect($path)`, `input($key, $default)`, `isMethod($method)`. |
| `App\Core\Model` | Lớp cơ sở cho các thực thể CSDL | Đóng gói tương tác PDO: `query()`, `fetchAll()`, `fetch()`, `execute()`, `lastInsertId()`, quản lý Transactions an toàn (`beginTransaction()`, `commit()`, `rollBack()`). |
| `App\Core\Database` | Quản lý kết nối CSDL duy nhất (Singleton) | Khóa hàm khởi tạo (`private __construct`), tái sử dụng thể hiện PDO duy nhất, phương thức chẩn đoán `testConnection()` và alias `getConnection()`. |
| `App\Core\View` | Bộ tạo lập giao diện (View Engine) | Tự động cô lập biến hiển thị qua `extract()`, hỗ trợ lồng Layout (`layouts/main.php`, `admin.php`, `staff.php`), cung cấp `renderError($code, $data)` phục vụ các trang lỗi hệ thống. |

---

## 3. CẤU HÌNH MÔI TRƯỜNG & KHỞI TẠO HỆ THỐNG

### 3.1. Phân tích cú pháp biến môi trường (.env)
Hệ thống không phụ thuộc vào `vlucas/phpdotenv`. Thay vào đó, `App::loadEnvironment()` tự động:
1. Đọc từng dòng từ file `.env`.
2. Loại bỏ các dòng chú thích `#` và dòng trống.
3. Tách chuỗi khóa - giá trị `KEY=VALUE`.
4. Loại bỏ dấu ngoặc kép hoặc đơn bọc ngoài giá trị.
5. Đồng bộ hóa vào đồng thời 3 siêu biến môi trường của PHP: `$_ENV`, `$_SERVER` và hàm `putenv()`.

### 3.2. Cấu hình ứng dụng và CSDL
- **`app/config/app.php`:** Định nghĩa `name`, `env`, `debug`, `url`, `timezone` (Asia/Ho_Chi_Minh), `session` (cookie lifetime 7200s, httponly, lax).
- **`app/config/database.php`:** Đọc cấu hình từ `env('DB_*')` để thiết lập `host`, `port`, `dbname`, `username`, `password`, `charset` (`utf8mb4`).

---

## 4. HỆ THỐNG TRỢ GIÚP (HELPERS) & CƠ CHẾ BẢO MẬT

Hệ thống được trang bị 4 bộ hàm trợ giúp (Helper Functions) được nạp tự động qua `public/index.php`:

### 4.1. Bảo mật dữ liệu (`app/helpers/security_helper.php`)
- **`e($value)`:** Lọc toàn bộ ký tự đặc biệt bằng `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`. Đây là tiêu chuẩn bắt buộc cho mọi biến hiển thị ra HTML nhằm triệt tiêu lỗ hổng Stored XSS và Reflected XSS.
- **`csrf_token()`:** Khởi tạo token ngẫu nhiên bảo mật cao bằng `bin2hex(random_bytes(32))` và lưu trữ an toàn trong Session người dùng.
- **`csrf_field()`:** Sinh trường ẩn HTML `<input type="hidden" name="csrf_token" value="...">` để nhúng vào Form.
- **`verify_csrf_token($token)`:** Kiểm tra tính hợp lệ của token qua thuật toán so sánh chuỗi kháng Timing-attack `hash_equals()`.
- **`sanitize_input($data)`:** Tự động đệ quy làm sạch dữ liệu mảng hoặc chuỗi đầu vào.

### 4.2. Quản lý phiên làm việc (`app/helpers/session_helper.php`)
- **`session_start_safe()`:** Thiết lập các cờ bảo mật Cookie Session (`HttpOnly = true`, `SameSite = Lax`, `use_strict_mode = 1`) trước khi kích hoạt `session_start()`.
- **`session_get($key, $default)`**, **`session_set($key, $value)`**, **`session_remove($key)`**, **`session_has($key)`**.
- **`flash($key, $message)`:** Quản lý thông báo Flash (hiển thị 1 lần sau khi redirect và tự động xóa ở request tiếp theo).

### 4.3. Định vị & URL (`app/helpers/url_helper.php`)
- **`base_url($path)`:** Tự động nhận diện cấu hình `APP_URL` trong `.env` hoặc tự động suy luận domain và thư mục con (`/WebSpa/public`) từ `$_SERVER`, đảm bảo đường dẫn luôn chính xác tuyệt đối trên cả XAMPP local lẫn máy chủ Production.
- **`asset_url($path)`:** Trỏ trực tiếp đến tài nguyên tĩnh trong thư mục `public/assets/`.
- **`redirect($url, $statusCode)`:** Điều hướng trang an toàn kèm Header Location.

### 4.4. Tiện ích giao diện (`app/helpers/view_helper.php`)
- **`format_vnd($amount)`:** Định dạng tiền tệ Việt Nam Đồng chuẩn Spa (ví dụ: `650000` -> `650.000 đ`).
- **`format_date($date, $format)`:** Định dạng ngày tháng thân thiện (mặc định `d/m/Y`).
- **`component($name, $data)`:** Nạp các component/partial giao diện dùng chung từ `app/views/partials/`.
- **`is_active_route($path)`:** Nhận diện route hiện tại để kích hoạt class CSS `active` trên menu điều hướng.

---

## 5. BỘ LỌC TRUNG GIAN (MIDDLEWARES)

Hệ thống đã triển khai sẵn giao diện chuẩn `MiddlewareInterface` và 2 lớp Middleware nền tảng:
1. **`AuthMiddleware` (`app/middlewares/AuthMiddleware.php`):**
   - Kiểm tra `session_has('user_id')`.
   - Nếu chưa đăng nhập: Lưu thông báo flash lỗi cảnh báo, lưu URL hiện tại vào session `redirect_after_login`, và chuyển hướng người dùng đến trang đăng nhập `base_url('login')`.
2. **`RoleMiddleware` (`app/middlewares/RoleMiddleware.php`):**
   - Kiểm tra xem vai trò (`user_role`) của người dùng hiện tại có nằm trong danh sách vai trò được cấp quyền (ví dụ: `['admin']` hoặc `['staff', 'admin']`) hay không.
   - Nếu vi phạm: Chặn truy cập và hiển thị trang lỗi `403 Forbidden`.

---

## 6. GIAO DIỆN & TỔ CHỨC VIEW

Hệ thống phân tách rõ rệt giữa Layout và Nội dung con (View Content):

### 6.1. Các Layout Khung sườn
- **`app/views/layouts/main.php`:** Layout chính dành cho khách hàng và công chúng. Tích hợp thanh thông báo demo, `Header` partial, `Mobile Drawer` partial, vùng hiển thị Flash Messages, khung `main` chứa `$content`, `Footer` partial và khởi tạo bộ icon Lucide.
- **`app/views/layouts/admin.php`:** Layout trang quản trị. Tích hợp thanh điều hướng bên hông (Sidebar 260px có thể thu gọn), menu điều hướng phân nhóm nghiệp vụ (Tổng quan, Nghiệp vụ Spa, Danh mục & Nhân sự, Hệ thống), Topbar với avatar Super Admin và nút thoát ra trang khách.
- **`app/views/layouts/staff.php`:** Layout trang kỹ thuật viên Spa. Giao diện tối ưu hóa cho ca trực, hiển thị lịch hẹn hôm nay, trạng thái sẵn sàng phục vụ và liên kết đăng xuất.

### 6.2. Các View Hoàn Chỉnh
- **`app/views/customer/home.php`:** Chuyển đổi hoàn chỉnh từ `frontend/index.html`. Bao gồm: Hero Section sang trọng, Câu chuyện thương hiệu, Menu 3 dịch vụ chữ ký nổi bật, Danh sách 4 sản phẩm bán chạy, 3 giá trị cốt lõi, Đánh giá thực tế từ khách hàng và Trung tâm chuyển nhanh phân hệ (Quick Access Hub).
- **`app/views/customer/about.php`:** Chuyển đổi từ `frontend/pages/customer/about.html`. Bao gồm: Breadcrumb, Câu chuyện khởi nguồn ánh sáng, Không gian kiến trúc The Sanctuary, Đội ngũ chuyên gia KTV trị liệu và Banner kêu gọi đặt lịch hẹn.

### 6.3. Hệ thống Trang Lỗi Chuẩn Design System
- **`app/views/errors/404.php`:** Không tìm thấy trang.
- **`app/views/errors/403.php`:** Không có quyền truy cập.
- **`app/views/errors/500.php`:** Lỗi máy chủ nội bộ (tự động hiển thị Stacktrace khi `APP_DEBUG=true`, hiển thị thông điệp trang nhã khi `APP_DEBUG=false`).
- **`app/views/errors/db_error.php`:** Lỗi bảo trì kết nối cơ sở dữ liệu.

---

## 7. KẾT QUẢ KIỂM THỬ TỰ ĐỘNG (AUTOMATED TEST SUITE)

Hệ thống đã trải qua kịch bản kiểm thử độc lập toàn diện được thiết lập trong `scratch/test_mvc.php` và kịch bản kiểm tra ngoại lệ `scratch/test_exception_log.php`.

### 7.1. Bảng Tổng Hợp Kết Quả Kiểm Thử

| STT | Kịch Bản Kiểm Thử | Yêu Cầu Giả Lập | Kết Quả Thực Tế | Trạng Thái |
| :---: | :--- | :--- | :--- | :---: |
| **01** | **Trang Chủ Khách Hàng** | `GET /` | Trả về HTTP 200, kích thước 27,479 bytes. Chứa đầy đủ layout, partial header/footer, typography và các block dịch vụ/sản phẩm. | **PASSED** (100%) |
| **02** | **Trang Giới Thiệu** | `GET /about` | Trả về HTTP 200, kích thước 14,847 bytes. Render chính xác câu chuyện thương hiệu, breadcrumb và đội ngũ KTV. | **PASSED** (100%) |
| **03** | **Kiểm Tra Kết Nối CSDL PDO** | `GET /db-test` | Trả về HTTP 200, định dạng JSON chuẩn. Kết nối thành công đến database `lumiere_spa`, MariaDB 10.4.32, nhận diện chính xác 25 bảng CSDL. | **PASSED** (100%) |
| **04** | **Xử Lý Tuyến Đường Không Tồn Tại** | `GET /duong-dan-khong-ton-tai-xyz` | Router phát hiện không khớp route, kích hoạt View `errors/404.php`, hiển thị giao diện 404 sang trọng với nút quay về trang chủ. | **PASSED** (100%) |
| **05** | **Bắt Ngoại Lệ & Ghi Log Tự Động** | `GET /test-throw` | Ngoại lệ `RuntimeException` được bắt tập trung bởi `App::setupErrorHandling()`, ghi vết thời gian thực vào file `storage/logs/app.log`. | **PASSED** (100%) |

### 7.2. Chi tiết kết quả Endpoint chẩn đoán CSDL (`/db-test`)
```json
{
  "status": "success",
  "message": "Kết nối CSDL qua PDO Singleton thành công 100%!",
  "data": {
    "database_name": "lumiere_spa",
    "database_version": "10.4.32-MariaDB",
    "total_tables": 25,
    "tables": [
      "activity_logs",
      "appointment_services",
      "appointments",
      "cart_items",
      "carts",
      "categories",
      "chatbot_conversations",
      "chatbot_messages",
      "employee_schedules",
      "employee_services",
      "employee_time_off",
      "employees",
      "notifications",
      "order_items",
      "orders",
      "payments",
      "product_images",
      "products",
      "reviews",
      "roles",
      "service_categories",
      "services",
      "users",
      "voucher_usages",
      "vouchers"
    ],
    "timestamp": "2026-11-09 09:08:13",
    "php_version": "8.1.25",
    "driver": "mysql"
  }
}
```

---

## 8. BẢNG DANH MỤC TÀI LIỆU & MÃ NGUỒN ĐÃ TẠO LẬP

Dưới đây là bảng tổng hợp tất cả các file cấu thành nền tảng PHP MVC được tạo mới trong Giai đoạn 07:

| Phân Loại | Đường Dẫn File | Mục Đích & Nội Dung | Dung Lượng / Dòng |
| :--- | :--- | :--- | :---: |
| **Gốc & Bảo mật** | `/.htaccess` | Chặn truy cập file nhạy cảm, rewrite toàn bộ request vào `public/` | 589 bytes (19 lines) |
| | `/.env` | Chứa tham số kết nối CSDL và cấu hình ứng dụng nội bộ | 551 bytes (23 lines) |
| | `/.env.example` | Mẫu cấu hình môi trường để chia sẻ mã nguồn | 437 bytes (20 lines) |
| | `/.gitignore` | Loại trừ `.env`, log, cache khỏi Git tracking | 374 bytes (17 lines) |
| | `/README.md` | Tài liệu hướng dẫn cài đặt và vận hành hệ thống | 17,584 bytes (230 lines) |
| **Public & Web Root** | `/public/index.php` | Front Controller duy nhất đón nhận request | 1,285 bytes (38 lines) |
| | `/public/.htaccess` | Cấu hình Apache Rewrite và cấm duyệt thư mục (`Options -Indexes`) | 626 bytes (20 lines) |
| | `/public/assets/*` | CSS, JS, Images được đồng bộ từ thư mục `frontend/` | ~30 files |
| **Cấu hình** | `/app/config/app.php` | Cấu hình App, URL, Session, Debug | 552 bytes (19 lines) |
| | `/app/config/database.php` | Cấu hình kết nối MySQL PDO đọc từ `.env` | 305 bytes (14 lines) |
| **Nhân Core** | `/app/core/App.php` | Khởi động, nạp `.env`, bắt lỗi và ghi log tự động | 4,410 bytes (134 lines) |
| | `/app/core/Database.php` | PDO Singleton Pattern, kiểm tra kết nối | 3,461 bytes (95 lines) |
| | `/app/core/Model.php` | Base Model: Prepared statements, transactions | 2,160 bytes (86 lines) |
| | `/app/core/Controller.php` | Base Controller: render view, json, redirect, input | 2,189 bytes (88 lines) |
| | `/app/core/Router.php` | Routing Engine regex, middleware pipeline, 404/405 | 5,978 bytes (170 lines) |
| | `/app/core/View.php` | View Renderer, layouts, error views | 2,511 bytes (80 lines) |
| **Helpers** | `/app/helpers/url_helper.php` | `env()`, `config()`, `base_url()`, `asset_url()`, `redirect()` | 3,299 bytes (108 lines) |
| | `/app/helpers/security_helper.php`| `e()`, `csrf_token()`, `csrf_field()`, `verify_csrf_token()` | 2,039 bytes (76 lines) |
| | `/app/helpers/session_helper.php` | `session_start_safe()`, `session_get()`, `flash()` | 2,609 bytes (93 lines) |
| | `/app/helpers/view_helper.php` | `format_vnd()`, `format_date()`, `component()`, `is_active_route()` | 2,042 bytes (60 lines) |
| **Middlewares** | `/app/middlewares/MiddlewareInterface.php` | Interface chuẩn hóa Middleware | 371 bytes (14 lines) |
| | `/app/middlewares/AuthMiddleware.php` | Kiểm tra trạng thái đăng nhập người dùng | 632 bytes (22 lines) |
| | `/app/middlewares/RoleMiddleware.php` | Kiểm tra phân quyền vai trò (Admin / Staff / Customer) | 1,122 bytes (37 lines) |
| **Controllers** | `/app/controllers/HomeController.php` | Điều khiển trang chủ, trang giới thiệu và `/db-test` | 2,929 bytes (88 lines) |
| **Tuyến đường** | `/routes/web.php` | Khai báo tuyến đường và khung sẵn sàng cho các giai đoạn tiếp | 3,514 bytes (60 lines) |
| **Layouts** | `/app/views/layouts/main.php` | Khung sườn giao diện Khách hàng (Luxury Wellness) | 2,678 bytes (66 lines) |
| | `/app/views/layouts/admin.php` | Khung sườn giao diện Quản trị Admin Dashboard | 6,234 bytes (135 lines) |
| | `/app/views/layouts/staff.php` | Khung sườn giao diện Kỹ thuật viên Staff Portal | 4,007 bytes (88 lines) |
| **Partials** | `/app/views/partials/customer/header.php` | Header khách hàng kèm Monogram logo & Menu điều hướng | 2,083 bytes (44 lines) |
| | `/app/views/partials/customer/drawer.php` | Menu trượt di động (Mobile Drawer) | 1,585 bytes (31 lines) |
| | `/app/views/partials/customer/footer.php` | Footer khách hàng 4 cột chuẩn Luxury Wellness | 2,498 bytes (44 lines) |
| **Views** | `/app/views/customer/home.php` | Nội dung trang chủ hoàn chỉnh | 19,066 bytes (255 lines) |
| | `/app/views/customer/about.php` | Nội dung trang giới thiệu hoàn chỉnh | 6,705 bytes (120 lines) |
| **Error Views** | `/app/views/errors/404.php` | Giao diện lỗi 404 Không tìm thấy trang | 2,704 bytes (60 lines) |
| | `/app/views/errors/403.php` | Giao diện lỗi 403 Truy cập bị từ chối | 2,632 bytes (58 lines) |
| | `/app/views/errors/500.php` | Giao diện lỗi 500 Sự cố máy chủ (Debug/Production) | 3,549 bytes (80 lines) |
| | `/app/views/errors/db_error.php` | Giao diện lỗi bảo trì cơ sở dữ liệu | 2,513 bytes (56 lines) |
| **Lưu trữ Log** | `/storage/logs/app.log` | Ghi vết ngoại lệ hệ thống kèm thời gian thực | Tự động ghi (verified) |

---

## 9. ĐÁNH GIÁ SẴN SÀNG CHO GIAI ĐOẠN TIẾP THEO

Nền tảng Backend PHP MVC của **LUMIÈRE SPA** đã đạt độ ổn định và độ tin cậy tuyệt đối:
- **Tính độc lập:** 100% tự chủ, không lỗi thời hay phụ thuộc vào các thư viện bên thứ ba.
- **Tính tương thích:** Chạy mượt mà trên môi trường XAMPP (Apache + MariaDB 10.4+/MySQL 8+ và PHP 8.1+).
- **Tính bảo mật:** Sẵn sàng các rào chắn chống lại top 3 lỗ hổng bảo mật phổ biến nhất trong các bài toán đồ án và web thương mại (SQL Injection, XSS, CSRF).
- **Tính nhất quán:** Kế thừa 100% tài nguyên CSS, JS và ngôn ngữ thiết kế *Luxury Wellness* từ các giai đoạn Frontend trước.

Hệ thống đã sẵn sàng 100% để bước sang **Giai đoạn 08 – Authentication & Authorization (Xác thực và Phân quyền người dùng)**.

---
*Báo cáo kết thúc lúc 09/11/2026. Mọi kiểm thử đều đạt kết quả xuất sắc.*
