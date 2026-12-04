# BÁO CÁO NGHIỆM THU HỆ THỐNG XÁC THỰC & PHÂN QUYỀN (PROMPT 08)
## DỰ ÁN: LUMIÈRE SPA — LUXURY WELLNESS & E-COMMERCE PLATFORM

> **Tài liệu:** `docs/08_AUTHENTICATION_AUTHORIZATION_REPORT.md`  
> **Dự án:** LUMIÈRE SPA  
> **Phiên bản:** 1.0.0 (Giai đoạn Prompt 08 hoàn tất)  
> **Tác giả:** Senior PHP Backend Developer  
> **Ngày nghiệm thu:** 09/11/2026  
> **Trạng thái:** **HOÀN THÀNH 100% (VERIFIED & PASSED)**

---

## 1. TỔNG QUAN CHỨC NĂNG AUTHENTICATION & AUTHORIZATION

Giai đoạn **08 – Authentication & Authorization** chịu trách nhiệm xây dựng toàn bộ cơ chế xác thực danh tính người dùng và phân quyền truy cập đa vai trò (Role-Based Access Control - RBAC) cho nền tảng **LUMIÈRE SPA**.

Toàn bộ hệ thống được xây dựng trên nền tảng **PHP thuần chuẩn MVC (Model - View - Controller)**, kết nối **MySQL 8+ qua PDO Singleton**, kế thừa bộ giao diện *Luxury Wellness* từ Prompt 04 và nền tảng Core Engine từ Prompt 07.

### Các chức năng chính đã triển khai:
1. **Đăng ký tài khoản Khách hàng (Customer Registration):** Cho phép khách truy cập tạo tài khoản thành viên với đầy đủ validation hai lớp (Frontend HTML5 + Backend PHP), tự động ép buộc vai trò `customer` (ngăn chặn leo thang đặc quyền Privilege Escalation), mã hóa mật khẩu an toàn bằng `password_hash()`.
2. **Đăng nhập hệ thống (Login):** Hỗ trợ đăng nhập cho cả 3 nhóm vai trò (`customer`, `staff`, `admin`), xác thực mật khẩu qua `password_verify()`, kiểm tra trạng thái kích hoạt tài khoản (`active` / `inactive` / `banned`), tự động tái tạo Session ID (`session_regenerate_id(true)`) chống Session Fixation, và cơ chế giới hạn số lần thử (Rate Limiting).
3. **Đăng xuất an toàn (Logout):** Yêu cầu phương thức HTTP `POST` đi kèm mã bảo vệ CSRF Token, hủy toàn bộ biến Session trên Server, xóa Session Cookie phía Client và tái khởi tạo phiên sạch sẽ.
4. **Bảo vệ tuyến đường (AuthMiddleware & RoleMiddleware):** Tự động phát hiện Guest truy cập khu vực riêng tư để chuyển hướng đến `/login` kèm lưu vết URL nội bộ (`intended_url`); chặn các hành vi vượt quyền (Customer hoặc Staff truy cập `/admin/dashboard`) bằng mã lỗi chuẩn `HTTP 403 Forbidden`.
5. **Đồng bộ hóa giao diện:** Thanh Header và Menu di động (Drawer) tự động biến đổi linh hoạt theo trạng thái phiên làm việc (Guest hiển thị nút Đăng nhập / Đăng ký; Logged-in hiển thị huy hiệu Thành viên, liên kết Trung tâm khách hàng và nút Đăng xuất).

---

## 2. DANH MỤC CÁC FILE ĐÃ TẠO MỚI

| STT | File / Đường Dẫn | Mục Đích & Trách Nhiệm | Kích Thước |
| :---: | :--- | :--- | :---: |
| 1 | [`app/models/User.php`](file:///l:/CS403/WebSpa/app/models/User.php) | Model tương tác bảng `users` và `roles`: tìm theo Email/ID, kiểm tra trùng email, tạo khách hàng mới, cập nhật thời điểm đăng nhập, cập nhật hash mật khẩu. | 3,745 bytes |
| 2 | [`app/services/AuthService.php`](file:///l:/CS403/WebSpa/app/services/AuthService.php) | Service xử lý nghiệp vụ: validation đăng ký/đăng nhập, kiểm tra trạng thái tài khoản, rate limiting chống brute-force (tối đa 5 lần thử, khóa 15 phút). | 7,163 bytes |
| 3 | [`app/controllers/AuthController.php`](file:///l:/CS403/WebSpa/app/controllers/AuthController.php) | Controller điều khiển luồng: `showLogin`, `login`, `showRegister`, `register`, `logout`, `account` (hồ sơ cá nhân) và điều hướng theo vai trò. | 7,208 bytes |
| 4 | [`app/controllers/AdminController.php`](file:///l:/CS403/WebSpa/app/controllers/AdminController.php) | Controller điều khiển Dashboard Vận Hành dành riêng cho Super Admin (`/admin/dashboard`). | 448 bytes |
| 5 | [`app/controllers/StaffController.php`](file:///l:/CS403/WebSpa/app/controllers/StaffController.php) | Controller điều khiển Cổng Ca Trực dành cho Kỹ thuật viên Spa (`/staff/dashboard`). | 446 bytes |
| 6 | [`app/helpers/auth_helper.php`](file:///l:/CS403/WebSpa/app/helpers/auth_helper.php) | Các hàm trợ giúp kiểm tra phiên toàn cục: `is_logged_in()`, `auth_user()`, `current_user_role()`, `has_role()`. | 1,440 bytes |
| 7 | [`app/views/auth/login.php`](file:///l:/CS403/WebSpa/app/views/auth/login.php) | Giao diện Đăng nhập chuẩn Luxury Wellness, tích hợp Form POST, CSRF token, thông báo lỗi inline/general và khung tài khoản demo. | 3,922 bytes |
| 8 | [`app/views/auth/register.php`](file:///l:/CS403/WebSpa/app/views/auth/register.php) | Giao diện Đăng ký thành viên, lưới 2 cột số điện thoại/email, kiểm tra mật khẩu xác nhận, điều khoản dịch vụ và CSRF token. | 4,960 bytes |
| 9 | [`app/views/customer/account.php`](file:///l:/CS403/WebSpa/app/views/customer/account.php) | Giao diện Trung Tâm Khách Hàng (Hồ sơ thành viên, thông tin định danh, ngày đăng ký, nút đăng xuất POST CSRF). | 4,594 bytes |
| 10 | [`app/views/admin/dashboard.php`](file:///l:/CS403/WebSpa/app/views/admin/dashboard.php) | Nội dung Bảng điều khiển quản trị Admin: thống kê nhanh KPI, giám sát bảo mật phân quyền. | 2,752 bytes |
| 11 | [`app/views/staff/dashboard.php`](file:///l:/CS403/WebSpa/app/views/staff/dashboard.php) | Nội dung Cổng Kỹ thuật viên: danh sách ca trực trong ngày, trạng thái sẵn sàng phục vụ. | 1,940 bytes |
| 12 | [`scratch/test_auth.php`](file:///l:/CS403/WebSpa/scratch/test_auth.php) | Kịch bản kiểm thử tự động toàn diện 15 ca kiểm thử bắt buộc theo Section 14 của Prompt. | 8,988 bytes |
| 13 | [`scratch/test_http_auth.php`](file:///l:/CS403/WebSpa/scratch/test_http_auth.php) | Kịch bản kiểm thử HTTP thực tế (cURL end-to-end: cookie, 302 redirect, 403 forbidden, session fixation). | 6,550 bytes |
| 14 | [`docs/08_AUTHENTICATION_AUTHORIZATION_REPORT.md`](file:///l:/CS403/WebSpa/docs/08_AUTHENTICATION_AUTHORIZATION_REPORT.md) | Báo cáo nghiệm thu hoàn chỉnh Giai đoạn 08. | File hiện tại |

---

## 3. DANH MỤC CÁC FILE ĐÃ CHỈNH SỬA

| STT | File / Đường Dẫn | Nội Dung Chỉnh Sửa |
| :---: | :--- | :--- |
| 1 | [`routes/web.php`](file:///l:/CS403/WebSpa/routes/web.php) | Khai báo các tuyến đường Authentication & Authorization (`/login`, `/register`, `/logout`, `/account`, `/profile`, `/staff/dashboard`, `/admin/dashboard`) kèm ràng buộc Middleware tương ứng. |
| 2 | [`public/index.php`](file:///l:/CS403/WebSpa/public/index.php) | Tự động nạp helper mới: `require_once BASE_DIR . '/app/helpers/auth_helper.php'`. |
| 3 | [`app/middlewares/RoleMiddleware.php`](file:///l:/CS403/WebSpa/app/middlewares/RoleMiddleware.php) | Nâng cấp constructor chấp nhận cả chuỗi đơn hoặc mảng vai trò (ví dụ: `['staff', 'admin']`), chặn truy cập và render giao diện lỗi 403 Forbidden. |
| 4 | [`app/helpers/url_helper.php`](file:///l:/CS403/WebSpa/app/helpers/url_helper.php) | Bổ sung kiểm tra an toàn `isset($_SERVER['SERVER_PORT'])` trong `current_url()`, tránh lỗi Notice trong môi trường CLI. Thêm cờ `TESTING_MODE` cho `redirect()` phục vụ kiểm thử. |
| 5 | [`app/helpers/security_helper.php`](file:///l:/CS403/WebSpa/app/helpers/security_helper.php) | Sử dụng `session_start_safe()` trong `csrf_token()` và `verify_csrf_token()` thay cho `session_start()` thông thường để loại trừ cảnh báo header. |
| 6 | [`app/views/partials/customer/header.php`](file:///l:/CS403/WebSpa/app/views/partials/customer/header.php) | Kiểm tra `is_logged_in()`: Khách hàng đã đăng nhập hiển thị icon `user-check` trỏ về `/account`, Guest hiển thị icon `user` trỏ về `/login`. |
| 7 | [`app/views/partials/customer/drawer.php`](file:///l:/CS403/WebSpa/app/views/partials/customer/drawer.php) | Kiểm tra `is_logged_in()`: hiển thị tên thành viên, vai trò người dùng, chuyển đổi nút Đăng xuất thành Form POST có CSRF token. |
| 8 | [`app/views/layouts/admin.php`](file:///l:/CS403/WebSpa/app/views/layouts/admin.php) | Chuyển đổi nút "Đăng xuất" ở footer thanh Sidebar thành Form POST kèm mã bảo mật CSRF. |
| 9 | [`app/views/layouts/staff.php`](file:///l:/CS403/WebSpa/app/views/layouts/staff.php) | Chuyển đổi nút "Đăng xuất" ở footer thanh Sidebar thành Form POST kèm mã bảo mật CSRF. |

---

## 4. QUY TRÌNH NGHIỆP VỤ (CORE WORKFLOWS)

### 4.1. Quy Trình Đăng Ký (Register Flow)

```mermaid
flowchart TD
    Start(["Khách truy cập mở trang /register"]) --> FillForm["Nhập Form: Họ tên, Email, SĐT, Mật khẩu, Xác nhận MK, Điều khoản"]
    FillForm --> SubmitReg["Gửi POST /register kèm CSRF Token"]
    SubmitReg --> CSRFCheck{"Kiểm tra CSRF Token hợp lệ?"}
    
    CSRFCheck -- Không --> CSRFFail["Flash cảnh báo bảo mật\nRedirect về /register"]
    CSRFCheck -- Có --> Validation{"Validate dữ liệu tại Backend:\n- Email đúng định dạng & chưa tồn tại?\n- Mật khẩu >= 6 ký tự & khớp nhau?\n- SĐT hợp lệ?\n- Đồng ý điều khoản?"}
    
    Validation -- Thất bại --> ShowErrors["Render lại view auth/register\nHiển thị lỗi cụ thể từng trường\nGiữ lại old inputs (trừ mật khẩu)"]
    Validation -- Hợp lệ --> HashPass["Hash mật khẩu:\npassword_hash(pwd, PASSWORD_DEFAULT)"]
    
    HashPass --> ForceCustomer["Backend tự động gán role_id = 1 (Customer)\nBỏ qua mọi tham số role từ client"]
    ForceCustomer --> InsertDB[("INSERT INTO users (tier='standard', status='active')")]
    InsertDB --> FlashSuccess["Flash thông báo thành công\nLưu prefill_email vào session"]
    FlashSuccess --> RedirectLogin["Chuyển hướng đến /login"]
```

### 4.2. Quy Trình Đăng Nhập (Login Flow)

```mermaid
flowchart TD
    StartLogin(["Người dùng mở trang /login"]) --> CheckLoggedIn{"Đã có Session đăng nhập?"}
    CheckLoggedIn -- Có --> RedirectRole["Điều hướng ngay về Dashboard tương ứng theo Role"]
    CheckLoggedIn -- Chưa --> InputLogin["Nhập Email và Mật khẩu"]
    
    InputLogin --> SubmitLogin["Gửi POST /login kèm CSRF Token"]
    SubmitLogin --> CSRFCheckLogin{"Kiểm tra CSRF Token?"}
    CSRFCheckLogin -- Không --> CSRFError["Báo lỗi CSRF -> Redirect /login"]
    CSRFCheckLogin -- Có --> RateCheck{"Kiểm tra Rate Limiting?\n(Số lần sai liên tiếp >= 5)"}
    
    RateCheck -- Quá giới hạn --> Lockout["Từ chối đăng nhập:\nKhóa tạm thời 15 phút"]
    RateCheck -- Chưa vượt --> QueryDB["Truy vấn CSDL bảng users JOIN roles theo Email"]
    
    QueryDB --> UserExist{"Người dùng có tồn tại?"}
    UserExist -- Không --> RecordFail["Ghi nhận 1 lần thử sai\nBáo: 'Email hoặc mật khẩu không chính xác'"]
    UserExist -- Có --> StatusCheck{"Kiểm tra trạng thái tài khoản?"}
    
    StatusCheck -- Banned/Inactive --> RejectStatus["Từ chối: 'Tài khoản đã bị vô hiệu hóa hoặc tạm khóa'"]
    StatusCheck -- Active --> VerifyPass{"password_verify(pwd, password_hash)?"}
    
    VerifyPass -- Sai --> RecordFail
    VerifyPass -- Đúng --> ClearRate["Xóa bộ đếm đăng nhập sai"]
    
    ClearRate --> RehashCheck{"password_needs_rehash()?"}
    RehashCheck -- Có --> UpdateHash["Cập nhật hash mới vào DB"]
    RehashCheck -- Không --> UpdateLoginTime["UPDATE users SET last_login_at = NOW()"]
    UpdateHash --> UpdateLoginTime
    
    UpdateLoginTime --> RegenSession["Tái tạo Session ID:\nsession_regenerate_id(true)"]
    RegenSession --> SaveSession["Lưu Session:\nuser_id, user_name, user_email, user_role, user_tier"]
    SaveSession --> CheckIntended{"Có intended_url nội bộ hợp lệ?"}
    
    CheckIntended -- Có --> RedirectIntended["Chuyển hướng đến intended_url (nếu đúng quyền)"]
    CheckIntended -- Không --> RedirectByRole["Điều hướng theo Role:\n- Admin -> /admin/dashboard\n- Staff -> /staff/dashboard\n- Customer -> /account"]
```

### 4.3. Quy Trình Đăng Xuất (Logout Flow)

```mermaid
sequenceDiagram
    autonumber
    actor User as Người dùng (Admin / Staff / Customer)
    participant Browser as Trình duyệt Web
    participant AuthCtrl as AuthController::logout()
    participant SessionServer as PHP Session Engine

    User->>Browser: Nhấn nút "Đăng Xuất"
    Browser->>AuthCtrl: Gửi HTTP POST /logout (kèm csrf_token)
    Note over AuthCtrl: 1. Kiểm tra isMethod('POST')<br/>2. verify_csrf_token()
    alt CSRF không hợp lệ hoặc dùng GET
        AuthCtrl-->>Browser: Chặn yêu cầu, chuyển hướng về trang chủ
    else CSRF hợp lệ
        AuthCtrl->>SessionServer: $_SESSION = [] (Xóa toàn bộ biến phiên)
        AuthCtrl->>Browser: Set-Cookie: LUMIERE_SESSION=deleted; Expires=Past
        AuthCtrl->>SessionServer: session_destroy() (Hủy phiên trên máy chủ)
        AuthCtrl->>SessionServer: session_start_safe() (Khởi tạo phiên mới)
        Note over AuthCtrl: flash('success', 'Bạn đã đăng xuất tài khoản an toàn.')
        AuthCtrl-->>Browser: HTTP 302 Redirect về /login
    end
```

---

## 5. CƠ CHẾ HOẠT ĐỘNG CỦA SESSION & BẢO MẬT

Hệ thống tuân thủ các tiêu chuẩn bảo mật phiên làm việc:
1. **Cookie Configuration:**
   - `HttpOnly = true`: Ngăn chặn mã độc JavaScript (XSS) truy xuất vào Session Cookie.
   - `SameSite = Lax`: Chống tấn công giả mạo yêu cầu qua trang chéo (Cross-Site Request Forgery - CSRF).
   - `use_strict_mode = 1`: Ngăn chặn Session Adoption từ các Session ID không xác thực.
   - `Cookie Lifetime = 7200s` (2 giờ): Tự động hết hạn phiên không hoạt động.
2. **Session Fixation Prevention:**
   - Ngay sau khi `password_verify()` thành công, `session_regenerate_id(true)` được kích hoạt để xóa bỏ ID phiên cũ và cấp phát một định danh phiên hoàn toàn mới, vô hiệu hóa các cuộc tấn công cố định phiên.
3. **Dữ liệu lưu trữ an toàn trong Session:**
   - Chỉ lưu các trường cần thiết: `user_id`, `user_name`, `user_email`, `user_role`, `user_tier`, `user_avatar`.
   - **Tuyệt đối không lưu mật khẩu hoặc password hash trong Session**.

---

## 6. MA TRẬN PHÂN QUYỀN TRUY CẬP (AUTHORIZATION MATRIX)

| Phân Vùng / Tuyến Đường | Khách Vãng Lai (Guest) | Khách Hàng (Customer) | Kỹ Thuật Viên (Staff) | Quản Trị Viên (Admin) | Rào Chắn Kiểm Soát |
| :--- | :---: | :---: | :---: | :---: | :--- |
| **Trang chủ (`/`)** | Cho phép | Cho phép | Cho phép | Cho phép | Public Route |
| **Giới thiệu (`/about`)** | Cho phép | Cho phép | Cho phép | Cho phép | Public Route |
| **Chẩn đoán DB (`/db-test`)** | Debug / Local | Debug / Local | Debug / Local | Debug / Local | Chế độ `APP_DEBUG` |
| **Đăng nhập / Đăng ký (`/login`, `/register`)** | Cho phép | Tự redirect | Tự redirect | Tự redirect | `AuthController::showLogin` |
| **Đăng xuất (`/logout`)** | Từ chối | Cho phép | Cho phép | Cho phép | Bắt buộc `POST` + `CSRF` |
| **Tài khoản cá nhân (`/account`, `/profile`)** | 302 về `/login` | Cho phép | Cho phép | Cho phép | `AuthMiddleware` |
| **Cổng Kỹ thuật viên (`/staff/dashboard`)** | 302 về `/login` | **403 Forbidden** | Cho phép | Cho phép | `RoleMiddleware(['staff', 'admin'])` |
| **Cổng Quản trị (`/admin/dashboard`)** | 302 về `/login` | **403 Forbidden** | **403 Forbidden** | Cho phép | `RoleMiddleware('admin')` |

---

## 7. CÁC BIỆN PHÁP BẢO MẬT ĐÃ TRIỂN KHAI

1. **Phòng chống SQL Injection:** Toàn bộ truy vấn đọc và ghi bảng `users` trong [`app/models/User.php`](file:///l:/CS403/WebSpa/app/models/User.php) đều sử dụng 100% PDO Prepared Statements với tham số ràng buộc `:email`, `:id`, `:role_id`, `:full_name`, `:password_hash`.
2. **Phòng chống Cross-Site Scripting (XSS):** Mọi dữ liệu người dùng hiển thị ra giao diện HTML (trong Form Đăng ký, Đăng nhập, Trang tài khoản) đều được bọc qua hàm `e()` (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`).
3. **Phòng chống Cross-Site Request Forgery (CSRF):**
   - Mọi biểu mẫu quan trọng (`POST /login`, `POST /register`, `POST /logout`) đều tích hợp trường ẩn `<?= csrf_field() ?>`.
   - Backend sử dụng hàm `verify_csrf_token()` so khớp token bằng `hash_equals()` kháng Timing Attack. Form thiếu token hoặc sai token đều bị chặn ngay lập tức.
4. **Bảo mật mật khẩu (Password Hashing):** Sử dụng thuật toán `PASSWORD_DEFAULT` (Bcrypt với cost chuẩn). Khi đăng nhập, hệ thống tự động kiểm tra `password_needs_rehash()` để tự nâng cấp độ phức tạp hash khi cấu hình PHP thay đổi.
5. **Chống tấn công Brute-force (Login Attempt Protection):** Giới hạn tối đa 5 lần thử đăng nhập thất bại liên tiếp cho mỗi cặp Email + IP. Khi vượt ngưỡng, hệ thống tự động khóa tạm thời trong 15 phút (900 giây) mà không khóa vĩnh viễn tài khoản người dùng.
6. **Chống leo thang đặc quyền (Privilege Escalation Protection):** Khi đăng ký, backend cố định `role_id = 1` (`customer`). Mọi tham số client cố tình truyền `role=admin` hay `role_id=3` đều bị phớt lờ hoàn toàn.

---

## 8. KẾT QUẢ KIỂM THỬ THỰC TẾ

### 8.1. Kiểm thử 15 ca kiểm thử bắt buộc (Unit & Logic Test Suite)
Chạy kịch bản tự động `C:\xampp\php\php.exe scratch/test_auth.php`:

```text
======================================================================
 KIỂM THỬ TỰ ĐỘNG BẢO MẬT & PHÂN QUYỀN (PROMPT 08) - LUMIÈRE SPA
======================================================================

 [PASS] Test 1: Đăng ký Customer hợp lệ
        -> Tạo tài khoản ID #19 thành công trong CSDL.
 [PASS] Test 2: Đăng ký email đã tồn tại
        -> Hệ thống bắt lỗi trùng email: 'Địa chỉ email này đã được sử dụng. Vui lòng đăng nhập hoặc dùng email khác.'
 [PASS] Test 3: Đăng ký mật khẩu xác nhận không khớp
        -> Hệ thống bắt lỗi: 'Mật khẩu xác nhận không trùng khớp.'
 [PASS] Test 4: Đăng ký tự truyền role Admin (Backend vẫn chỉ tạo Customer)
        -> Backend bỏ qua client input và ép buộc role_id = 1 (customer).
 [PASS] Test 5: Đăng nhập đúng thông tin (admin@lumiere.test)
        -> Đăng nhập thành công, nhận diện đúng vai trò: Quản trị viên
 [PASS] Test 6: Đăng nhập sai mật khẩu
        -> Từ chối đăng nhập với thông điệp an toàn: 'Email hoặc mật khẩu không chính xác.'
 [PASS] Test 7: Đăng nhập email không tồn tại
        -> Từ chối đăng nhập với thông điệp: 'Email hoặc mật khẩu không chính xác.'
 [PASS] Test 8: Đăng nhập tài khoản bị vô hiệu hóa (status = banned)
        -> Hệ thống phát hiện tài khoản bị khóa và từ chối cấp quyền: 'Tài khoản của bạn đã bị vô hiệu hóa. Vui lòng liên hệ ban quản lý LUMIÈRE SPA để được hỗ trợ.'
 [PASS] Test 9: Customer truy cập /admin/dashboard
        -> RoleMiddleware chặn Customer và kích hoạt mã lỗi 403 Forbidden.
 [PASS] Test 10: Staff truy cập /admin/dashboard
        -> RoleMiddleware chặn Staff truy cập phân hệ Admin (403 Forbidden).
 [PASS] Test 11: Admin truy cập /admin/dashboard
        -> RoleMiddleware cho phép Admin truy cập hợp lệ (Pass).
 [PASS] Test 12: Guest truy cập /account
        -> AuthMiddleware chặn Guest và lưu intended_url để redirect sau khi login.
 [PASS] Test 13: Người dùng Logout (Session bị hủy)
        -> Session đã bị xóa sạch hoàn toàn, is_logged_in() trả về false.
 [PASS] Test 14: Gửi Form thiếu CSRF Token
        -> Hàm verify_csrf_token() từ chối token rỗng và token giả mạo bằng hash_equals.
 [PASS] Test 15: Thử đăng nhập liên tục sai mật khẩu (Rate Limit)
        -> Hệ thống tự động kích hoạt tạm khóa sau 5 lần thất bại: 'Bạn đã thử đăng nhập sai quá nhiều lần. Để bảo mật tài khoản, vui lòng thử lại sau 15 phút.'

======================================================================
 KẾT QUẢ TỔNG HỢP: 15/15 PASS | 0 FAIL (100% THÀNH CÔNG)
======================================================================
```

### 8.2. Kiểm thử HTTP End-to-End thực tế qua cURL
Chạy kịch bản `C:\xampp\php\php.exe scratch/test_http_auth.php`:

```text
=======================================================
 KIỂM TRA HTTP REQUEST & REDIRECTS (PROMPT 08)
=======================================================

1. Guest truy cập /account:
   HTTP Code: 302 -> Location: /login (PASS)
2. Lấy trang /login:
   CSRF Token & Session Cookie HttpOnly hợp lệ (PASS)
3. Gửi form Đăng nhập Customer:
   HTTP Code: 302 -> Location: /account (PASS)
4. Customer truy cập /account:
   HTTP Code: 200 (PASS)
5. Customer cố tình truy cập /admin/dashboard:
   HTTP Code: 403 Forbidden (PASS)
6. Gửi form Đăng nhập Admin:
   HTTP Code: 302 -> Location: /admin/dashboard (PASS)
7. Admin truy cập /admin/dashboard:
   HTTP Code: 200 (PASS)
8. Gửi form Đăng nhập Staff (KTV):
   HTTP Code: 302 -> Location: /staff/dashboard (PASS)
9. Staff truy cập /staff/dashboard:
   HTTP Code: 200 (PASS)
10. Staff cố tình truy cập /admin/dashboard:
    HTTP Code: 403 Forbidden (PASS)
11. Gửi form Đăng xuất POST /logout:
    HTTP Code: 302 -> Location: /login (PASS)
12. Thử truy cập lại /account bằng phiên cũ sau Logout:
    HTTP Code: 302 -> Location: /login (PASS)
=======================================================
 TOÀN BỘ 12/12 KIỂM TRA HTTP END-TO-END HOÀN TẤT THÀNH CÔNG!
=======================================================
```

---

## 9. DANH MỤC TÀI KHOẢN MẪU & CÁCH ĐĂNG NHẬP

Mật khẩu chung cho toàn bộ tài khoản demo: **`Lumiere@2026`**

| Vai Trò | Email Đăng Nhập | Mật Khẩu | Trang Điều Hướng Sau Login | Quyền Hạn |
| :--- | :--- | :--- | :--- | :--- |
| **Super Admin** | `admin@lumiere.test` | `Lumiere@2026` | `http://localhost/WebSpa/public/admin/dashboard` | Quản trị toàn hệ thống, toàn quyền xem báo cáo, điều phối lịch hẹn. |
| **Staff (KTV)** | `staff@lumiere.test` | `Lumiere@2026` | `http://localhost/WebSpa/public/staff/dashboard` | Xem lịch ca trực, phục vụ khách hàng. Không được vào Admin. |
| **Customer** | `customer@lumiere.test` | `Lumiere@2026` | `http://localhost/WebSpa/public/account` | Đặt lịch spa, xem hồ sơ thành viên cá nhân. Không được vào Staff/Admin. |

---

## 10. PHẠM VI CHƯA TRIỂN KHAI (THEO SECTION 15)

Các tính năng sau đây được chủ động giữ lại theo đúng đặc tả của Prompt 08 (sẽ triển khai ở các prompt sau):
1. **Quên mật khẩu qua Email OTP:** Trên form Login đã hiển thị hộp thoại thông báo hướng dẫn khách liên hệ lễ tân, chưa gửi email thật vì chưa cấu hình Mail Server.
2. **Xác thực 2 lớp (2FA) & Đăng nhập Google/Facebook OAuth:** Nằm ngoài phạm vi PHP MVC cơ bản.
3. **Quản lý CRUD người dùng (User Management):** Sẽ được triển khai trong phân hệ Quản trị Admin ở Prompt 13.
4. **Danh mục sản phẩm, đặt lịch spa, giỏ hàng:** Dành cho Prompt 09, 10, 11.

---

## 11. KẾT LUẬN & SẴN SÀNG BÀN GIAO

Giai đoạn **Prompt 08 – Authentication & Authorization** đã hoàn thành 100% mục tiêu:
- Kiến trúc code sạch sẽ, tuân thủ mô hình MVC thuần.
- Không sử dụng framework ngoài, tối ưu tuyệt đối cho môi trường XAMPP.
- Đạt 100% các tiêu chí bảo mật (XSS, CSRF, SQL Injection, Session Fixation, Brute-force Rate Limit, RBAC).
- Sẵn sàng chuyển sang **Prompt 09 – Service Catalog & Online Booking Engine**.

---
*Báo cáo kết thúc ngày 09/11/2026. LUMIÈRE SPA Development Team.*
