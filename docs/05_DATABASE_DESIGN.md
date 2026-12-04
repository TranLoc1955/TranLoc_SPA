# THIẾT KẾ CƠ SỞ DỮ LIỆU (DATABASE ARCHITECTURE SPECIFICATION)
## DỰ ÁN: WEBSITE THƯƠNG MẠI ĐIỆN TỬ, ĐẶT LỊCH SPA & TRỢ LÝ AI LUMIÈRE SPA

---

> **Mã tài liệu:** DB-SPEC-PHASE-05  
> **Phiên bản:** 1.0.0  
> **Giai đoạn:** Phase 05 – Database Architecture & Schema Specification  
> **Tác giả:** Senior Database Designer & System Architect  
> **Hệ quản trị CSDL:** MySQL 8.0+ (Storage Engine: InnoDB, Charset: utf8mb4, Collation: utf8mb4_unicode_ci)  
> **Tương thích:** PHP 8.1+, PDO Driver, Apache / XAMPP Stack  
> **Tài liệu căn cứ:**  
> - `docs/01_REQUIREMENTS.md` (Software Requirements Specification)  
> - `docs/02_UI_UX_DESIGN.md` (Design System & UI/UX Guidelines)  
> - `docs/03_SITEMAP_WIREFRAME.md` (Sitemap & Wireframe Matrix)  
> - `docs/FRONTEND_HANDOVER.md` (Hồ sơ bàn giao kỹ thuật Frontend)  
> - `docs/04_FRONTEND_COMPLETION_REPORT.md` (Báo cáo hoàn thành tích hợp giao diện)  

---

## MỤC LỤC
1. [Phần 1 – Tổng quan](#phần-1--tổng-quan)
2. [Phần 2 – Danh sách 25 bảng dữ liệu](#phần-2--danh-sách-25-bảng-dữ-liệu)
3. [Phần 3 – Chi tiết cấu trúc từng bảng](#phần-3--chi-tiết-cấu-trúc-từng-bảng)
   - [Nhóm 1 – Tài khoản và nhân viên (Bảng 1 - 3)](#nhóm-1--tài-khoản-và-nhân-viên)
   - [Nhóm 2 – Sản phẩm và đơn hàng (Bảng 4 - 11)](#nhóm-2--sản-phẩm-và-đơn-hàng)
   - [Nhóm 3 – Dịch vụ và đặt lịch (Bảng 12 - 18)](#nhóm-3--dịch-vụ-và-đặt-lịch)
   - [Nhóm 4 – Voucher và đánh giá (Bảng 19 - 21)](#nhóm-4--voucher-và-đánh-giá)
   - [Nhóm 5 – Chatbot AI và hệ thống (Bảng 22 - 25)](#nhóm-5--chatbot-ai-và-hệ-thống)
4. [Phần 4 – Quan hệ giữa các bảng (Database Relationships)](#phần-4--quan-hệ-giữa-các-bảng-database-relationships)
5. [Phần 5 – Sơ đồ thực thể liên kết (Entity Relationship Diagram - ERD)](#phần-5--sơ-đồ-thực-thể-liên-kết-entity-relationship-diagram---erd)
6. [Phần 6 – Ràng buộc toàn vẹn & Quy tắc nghiệp vụ (Business Constraints)](#phần-6--ràng-buộc-toàn-vẹn--quy-tắc-nghiệp-vụ-business-constraints)
7. [Phần 7 – Chiến lược Index và Tối ưu hóa truy vấn](#phần-7--chiến-lược-index-và-tối-ưu-hóa-truy-vấn)
8. [Phần 8 – Quy tắc toàn vẹn tham chiếu (ON DELETE / ON UPDATE)](#phần-8--quy-tắc-toàn-vẹn-tham-chiếu-on-delete--on-update)
9. [Phần 9 – Kiểm tra tính nhất quán & Bảng đối chiếu nguồn](#phần-9--kiểm-tra-tính-nhất-quán--bảng-đối-chiếu-nguồn)

---

## PHẦN 1 – TỔNG QUAN

### 1.1. Mục tiêu thiết kế
Cơ sở dữ liệu của dự án **LUMIÈRE SPA** được thiết kế để giải quyết toàn diện bài toán tích hợp giữa ba trụ cột nghiệp vụ phức tạp:
1. **Bán lẻ trực tuyến (E-Commerce):** Quản lý danh mục mỹ phẩm hữu cơ, giỏ hàng (hỗ trợ cả khách vãng lai và khách đã đăng nhập), quy trình đặt hàng, xử lý tồn kho chống trừ âm, và đối soát thanh toán thủ công (COD, Chuyển khoản ngân hàng VietQR).
2. **Đặt lịch dịch vụ Spa thông minh (Smart Appointment Booking):** Cho phép đặt nhiều dịch vụ trong một lượt, tự động tính tổng thời lượng kèm 15 phút giãn cách (Buffer Time), kiểm tra ca trực và ngày nghỉ của kỹ thuật viên, phân công nhân viên (chỉ định đích danh hoặc tự động cân bằng tải), kiểm soát xung đột lịch hẹn theo thời gian thực (Concurrency Control), và lưu snapshot giá/thời lượng lịch sử.
3. **Trợ lý ảo AI & Hệ thống vận hành:** Lưu trữ lịch sử hội thoại của Chatbot AI Gemini phục vụ Grounding dữ liệu thực tế và phân tích sở thích khách hàng; quản lý mã khuyến mãi (Voucher) đa điều kiện; hệ thống đánh giá xác thực (Verified Reviews); phân phối thông báo và lưu vết kiểm toán quản trị (Activity Logs).

### 1.2. Công nghệ sử dụng
- **Hệ quản trị CSDL:** MySQL Community Server 8.0 trở lên.
- **Engine lưu trữ:** `InnoDB` (Hỗ trợ giao dịch ACID, Foreign Key constraints, Row-level locking).
- **Bộ mã ký tự (Character Set):** `utf8mb4` kết hợp Collation `utf8mb4_unicode_ci` (Lưu trữ hoàn hảo tiếng Việt có dấu, ký tự đặc biệt và biểu tượng cảm xúc Emoji).
- **Môi trường kết nối:** PHP 8.1+ thông qua giao diện **PDO (PHP Data Objects)** với chế độ ném ngoại lệ `PDO::ERRMODE_EXCEPTION` và `PDO::ATTR_EMULATE_PREPARES => false`.

### 1.3. Nguyên tắc thiết kế cốt lõi
1. **Chuẩn hóa dữ liệu (Normalization):** Đạt chuẩn chuẩn hóa 3NF (Third Normal Form) cho toàn bộ hệ thống; áp dụng Denormalization có chủ đích tại các trường thống kê (như `rating`, `review_count`, `bookings_count`, `sales_count`) để tăng tốc tối đa các truy vấn đọc trên trang danh mục mà không phải thực hiện phép tính tổng hợp `COUNT()` / `AVG()` nặng nề trên bảng lớn.
2. **Nguyên tắc bảo toàn giá trị lịch sử (Snapshot Integrity):** Giá sản phẩm trong đơn hàng (`order_items.unit_price`), giá và thời lượng dịch vụ trong lịch hẹn (`appointment_services.price`, `appointment_services.duration_minutes`) phải được sao chép đóng băng tại thời điểm giao dịch phát sinh. Mọi điều chỉnh giá niêm yết trong tương lai của Admin tuyệt đối không làm sai lệch số liệu doanh thu quá khứ.
3. **An toàn tiền tệ:** Toàn bộ cột lưu trữ giá trị tài chính sử dụng kiểu dữ liệu số thực chính xác `DECIMAL(12, 2)`, tuyệt đối không sử dụng `FLOAT` hoặc `DOUBLE` để tránh lỗi sai số dấu phẩy động.
4. **Bảo mật dữ liệu cá nhân & Phân quyền:**
   - Mật khẩu lưu trữ dạng băm an toàn thông qua thuật toán `password_hash()` (Argon2id hoặc Bcrypt cost 12), độ dài `VARCHAR(255)`.
   - Tuyệt đối **không lưu trữ Gemini API Key** hoặc bất kỳ bí mật ứng dụng nào trong Database (API Key được cấu hình riêng trong file `.env` phía máy chủ PHP).
5. **Chiến lược khóa & Xóa an toàn:**
   - Dữ liệu giao dịch (Đơn hàng, Lịch hẹn, Thanh toán, Đánh giá, Nhật ký kiểm toán) **tuyệt đối không bị xóa theo dây chuyền (No Cascading Deletion)**. Áp dụng cơ chế khóa ngoại `ON DELETE RESTRICT` và xóa mềm (`is_deleted` hoặc cập nhật trạng thái `inactive`, `cancelled`).

---

## PHẦN 2 – DANH SÁCH 25 BẢNG DỮ LIỆU

Hệ thống bao gồm chính xác **25 bảng**, được phân loại theo 5 nhóm chức năng logic:

| STT | Tên Bảng (snake_case) | Nhóm Chức Năng | Mục Đích & Mô Tả Nghiệp Vụ Cốt Lõi |
|:---:|---|---|---|
| **1** | `roles` | 1. Tài khoản & Nhân sự | Danh mục vai trò người dùng trong hệ thống (`customer`, `staff`, `admin`). |
| **2** | `users` | 1. Tài khoản & Nhân sự | Bảng tài khoản người dùng tập trung (Khách hàng, Kỹ thuật viên, Quản trị viên). |
| **3** | `employees` | 1. Tài khoản & Nhân sự | Thông tin hồ sơ chuyên môn, chức danh, kỹ năng của Kỹ thuật viên Spa. |
| **4** | `categories` | 2. Sản phẩm & Bán hàng | Danh mục phân loại sản phẩm mỹ phẩm hữu cơ (Chăm sóc da, Tinh dầu, Body care). |
| **5** | `products` | 2. Sản phẩm & Bán hàng | Thông tin sản phẩm bán lẻ, mã SKU, giá bán, thành phần và số lượng tồn kho. |
| **6** | `product_images` | 2. Sản phẩm & Bán hàng | Thư viện hình ảnh chi tiết (Gallery) của từng sản phẩm. |
| **7** | `carts` | 2. Sản phẩm & Bán hàng | Giỏ hàng mua sắm (hỗ trợ liên kết tài khoản hoặc session cookie của khách vãng lai). |
| **8** | `cart_items` | 2. Sản phẩm & Bán hàng | Danh sách từng sản phẩm và số lượng tương ứng được lưu trong giỏ hàng. |
| **9** | `orders` | 2. Sản phẩm & Bán hàng | Đơn hàng mua mỹ phẩm, thông tin nhận hàng, tổng tiền, trạng thái giao vận. |
| **10** | `order_items` | 2. Sản phẩm & Bán hàng | Chi tiết từng sản phẩm trong đơn hàng kèm snapshot giá tại thời điểm mua. |
| **11** | `payments` | 2. Sản phẩm & Bán hàng | Nhật ký giao dịch thanh toán (COD, Chuyển khoản ngân hàng VietQR kèm bằng chứng). |
| **12** | `service_categories` | 3. Dịch vụ & Đặt lịch | Danh mục phân loại dịch vụ trị liệu (Massage, Chăm sóc da mặt, Thải độc body). |
| **13** | `services` | 3. Dịch vụ & Đặt lịch | Chi tiết gói dịch vụ spa, quy trình 4 bước, thời lượng, đơn giá và lưu ý y tế. |
| **14** | `employee_schedules` | 3. Dịch vụ & Đặt lịch | Lịch làm việc hàng tuần theo ca (Thứ Hai đến Chủ Nhật) của từng kỹ thuật viên. |
| **15** | `employee_services` | 3. Dịch vụ & Đặt lịch | Bảng liên kết Many-to-Many giữa Kỹ thuật viên và các Dịch vụ có đủ chứng chỉ thực hiện. |
| **16** | `employee_time_off` | 3. Dịch vụ & Đặt lịch | Đăng ký và quản lý ngày nghỉ phép, nghỉ ốm đột xuất của kỹ thuật viên. |
| **17** | `appointments` | 3. Dịch vụ & Đặt lịch | Cuộc hẹn dịch vụ spa, ngày giờ bắt đầu/kết thúc, buffer 15 phút, KTV phụ trách. |
| **18** | `appointment_services` | 3. Dịch vụ & Đặt lịch | Chi tiết các dịch vụ được thực hiện trong cuộc hẹn kèm snapshot giá và thời lượng. |
| **19** | `vouchers` | 4. Voucher & Đánh giá | Mã khuyến mãi, giảm giá phần trăm hoặc tiền mặt, điều kiện áp dụng và hạn dùng. |
| **20** | `voucher_usages` | 4. Voucher & Đánh giá | Lịch sử ghi nhận từng lần áp dụng mã voucher của khách hàng (chống dùng vượt giới hạn). |
| **21** | `reviews` | 4. Voucher & Đánh giá | Đánh giá và số sao của khách hàng đối với Sản phẩm đã nhận hoặc Dịch vụ đã làm. |
| **22** | `chatbot_conversations` | 5. Chatbot & Hệ thống | Phiên hội thoại giữa khách hàng (hoặc khách vãng lai) với Trợ lý ảo AI Gemini. |
| **23** | `chatbot_messages` | 5. Chatbot & Hệ thống | Chi tiết từng tin nhắn (User, Assistant, System) trong phiên hội thoại. |
| **24** | `notifications` | 5. Chatbot & Hệ thống | Thông báo gửi tới từng người dùng hoặc vai trò (đơn hàng mới, duyệt lịch, kho thấp). |
| **25** | `activity_logs` | 5. Chatbot & Hệ thống | Nhật ký kiểm toán (Audit Trail) ghi lại mọi thao tác quản trị nhạy cảm. |

---

## PHẦN 3 – CHI TIẾT CẤU TRÚC TỪNG BẢNG

---

### NHÓM 1 – TÀI KHOẢN VÀ NHÂN VIÊN

#### 1. Bảng `roles` (Vai trò người dùng)
Quản lý các cấp bậc phân quyền cơ bản trong hệ thống.
- **Primary Key:** `id`
- **Unique Constraints:** `code`
- **Indexes:** `idx_roles_code` (trên cột `code`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `TINYINT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính định danh vai trò |
| `code` | `VARCHAR(30)` | | | NO | | Mã vai trò kỹ thuật (`customer`, `staff`, `admin`) |
| `name` | `VARCHAR(50)` | | | NO | | Tên hiển thị (`Khách hàng`, `Kỹ thuật viên`, `Quản trị viên`) |
| `description` | `VARCHAR(255)` | | | YES | NULL | Mô tả phạm vi phân quyền của vai trò |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm tạo vai trò |

---

#### 2. Bảng `users` (Tài khoản người dùng)
Lưu trữ thông tin định danh của toàn bộ khách hàng và nhân viên hệ thống.
- **Primary Key:** `id`
- **Foreign Keys:** `role_id` $\rightarrow$ `roles(id)` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`)
- **Unique Constraints:** `email`
- **Indexes:** 
  - `idx_users_role_id` (trên cột `role_id`)
  - `idx_users_email` (trên cột `email`)
  - `idx_users_phone` (trên cột `phone`)
  - `idx_users_status` (trên cột `status`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính người dùng |
| `role_id` | `TINYINT UNSIGNED` | | FK | NO | | Khóa ngoại liên kết tới bảng `roles` |
| `full_name` | `VARCHAR(100)` | | | NO | | Họ và tên đầy đủ |
| `email` | `VARCHAR(150)` | | | NO | | Địa chỉ email đăng nhập duy nhất |
| `phone` | `VARCHAR(20)` | | | YES | NULL | Số điện thoại liên lạc chính |
| `password_hash` | `VARCHAR(255)` | | | NO | | Mật khẩu mã hóa Bcrypt / Argon2id |
| `avatar` | `VARCHAR(255)` | | | YES | NULL | Đường dẫn file ảnh đại diện |
| `address` | `VARCHAR(255)` | | | YES | NULL | Địa chỉ cư trú mặc định |
| `tier` | `ENUM('standard', 'silver', 'gold', 'diamond')` | | | NO | `'standard'` | Hạng thành viên tích lũy của khách hàng |
| `status` | `ENUM('active', 'inactive', 'banned')` | | | NO | `'active'` | Trạng thái tài khoản |
| `last_login_at` | `DATETIME` | | | YES | NULL | Thời điểm đăng nhập gần nhất |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm tạo tài khoản |
| `updated_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | Thời điểm cập nhật thông tin gần nhất |

---

#### 3. Bảng `employees` (Hồ sơ kỹ thuật viên & Nhân sự)
Chứa thông tin chuyên môn, chứng chỉ hành nghề của các nhân sự Spa (liên kết 1-1 với tài khoản User có `role = 'staff'`).
- **Primary Key:** `id`
- **Foreign Keys:** `user_id` $\rightarrow$ `users(id)` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`)
- **Unique Constraints:** `user_id`, `employee_code`
- **Indexes:**
  - `idx_employees_status` (trên cột `status`)
  - `idx_employees_rating` (trên cột `rating`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính hồ sơ nhân sự |
| `user_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại 1-1 liên kết tới `users.id` |
| `employee_code` | `VARCHAR(20)` | | | NO | | Mã nhân viên duy nhất (`EMP-001`, `EMP-002`) |
| `title` | `VARCHAR(100)` | | | NO | | Chức danh chuyên môn (`Chuyên Viên Trị Liệu Cấp Cao`) |
| `bio` | `TEXT` | | | YES | NULL | Giới thiệu tiểu sử, phong cách trị liệu |
| `experience_years` | `TINYINT UNSIGNED` | | | NO | `1` | Số năm kinh nghiệm làm việc |
| `rating` | `DECIMAL(3, 2)` | | | NO | `5.00` | Điểm đánh giá trung bình sao (1.00 - 5.00) |
| `review_count` | `INT UNSIGNED` | | | NO | `0` | Tổng số lượt khách đánh giá |
| `status` | `ENUM('active', 'on_leave', 'resigned')` | | | NO | `'active'` | Trạng thái làm việc của nhân viên |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm tạo hồ sơ nhân viên |
| `updated_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | Thời điểm cập nhật hồ sơ |

---

### NHÓM 2 – SẢN PHẨM VÀ ĐƠN HÀNG

#### 4. Bảng `categories` (Danh mục sản phẩm)
Phân loại các dòng mỹ phẩm chăm sóc da và thư giãn.
- **Primary Key:** `id`
- **Unique Constraints:** `slug`
- **Indexes:** `idx_categories_display_order` (trên `display_order`), `idx_categories_status` (trên `status`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính danh mục |
| `name` | `VARCHAR(100)` | | | NO | | Tên danh mục (`Chăm Sóc Da Mặt`, `Tinh Dầu Thiên Nhiên`) |
| `slug` | `VARCHAR(120)` | | | NO | | Đường dẫn URL thân thiện SEO (`cham-soc-da-mat`) |
| `description` | `TEXT` | | | YES | NULL | Mô tả chi tiết về nhóm mỹ phẩm |
| `image` | `VARCHAR(255)` | | | YES | NULL | Ảnh đại diện danh mục |
| `display_order` | `SMALLINT UNSIGNED` | | | NO | `0` | Thứ tự hiển thị ưu tiên trên menu |
| `status` | `ENUM('active', 'inactive')` | | | NO | `'active'` | Trạng thái hoạt động |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm tạo |
| `updated_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | Thời điểm cập nhật |

---

#### 5. Bảng `products` (Sản phẩm mỹ phẩm)
Quản lý các mặt hàng bán lẻ, giá bán và kiểm soát số lượng tồn kho.
- **Primary Key:** `id`
- **Foreign Keys:** `category_id` $\rightarrow$ `categories(id)` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`)
- **Unique Constraints:** `sku`, `slug`
- **Indexes:**
  - `idx_products_category_id` (trên cột `category_id`)
  - `idx_products_price` (trên cột `price`)
  - `idx_products_status` (trên cột `status`)
  - `idx_products_featured` (trên cột `is_featured`)
  - `idx_products_stock` (trên cột `stock_quantity`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính sản phẩm |
| `category_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại danh mục sản phẩm |
| `sku` | `VARCHAR(50)` | | | NO | | Mã quản lý kho hàng duy nhất (`PRD-001`, `PRD-002`) |
| `name` | `VARCHAR(200)` | | | NO | | Tên sản phẩm mỹ phẩm |
| `slug` | `VARCHAR(220)` | | | NO | | Đường dẫn URL SEO duy nhất |
| `price` | `DECIMAL(12, 2)` | | | NO | | Giá bán hiện tại (VNĐ) |
| `original_price` | `DECIMAL(12, 2)` | | | YES | NULL | Giá gốc trước giảm (nếu có khuyến mãi) |
| `stock_quantity` | `INT UNSIGNED` | | | NO | `0` | Số lượng tồn kho thực tế khả dụng |
| `thumbnail` | `VARCHAR(255)` | | | NO | | Ảnh bìa đại diện sản phẩm |
| `description` | `TEXT` | | | YES | NULL | Mô tả công dụng và nguồn gốc |
| `ingredients` | `TEXT` | | | YES | NULL | Bảng thành phần hữu cơ chi tiết |
| `usage_instructions` | `TEXT` | | | YES | NULL | Hướng dẫn sử dụng và bảo quản |
| `rating` | `DECIMAL(3, 2)` | | | NO | `5.00` | Điểm đánh giá sao trung bình |
| `review_count` | `INT UNSIGNED` | | | NO | `0` | Tổng lượt đánh giá hợp lệ |
| `sales_count` | `INT UNSIGNED` | | | NO | `0` | Tổng số lượng sản phẩm đã bán thành công |
| `is_featured` | `BOOLEAN` | | | NO | `FALSE` | Đánh dấu hiển thị nổi bật tại trang chủ |
| `status` | `ENUM('active', 'inactive')` | | | NO | `'active'` | Trạng thái hiển thị mở bán |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm tạo sản phẩm |
| `updated_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | Thời điểm cập nhật thông tin |

---

#### 6. Bảng `product_images` (Bộ sưu tập ảnh sản phẩm)
Lưu trữ thư viện ảnh nhiều góc chụp (Gallery) cho từng sản phẩm.
- **Primary Key:** `id`
- **Foreign Keys:** `product_id` $\rightarrow$ `products(id)` (`ON DELETE CASCADE`, `ON UPDATE CASCADE`)
- **Indexes:** `idx_product_images_product_id` (trên cột `product_id`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính ảnh |
| `product_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại liên kết tới sản phẩm |
| `image_url` | `VARCHAR(255)` | | | NO | | Đường dẫn file ảnh |
| `display_order` | `SMALLINT UNSIGNED` | | | NO | `0` | Thứ tự trình chiếu trong gallery |
| `is_primary` | `BOOLEAN` | | | NO | `FALSE` | Đánh dấu ảnh chính |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm tải lên |

---

#### 7. Bảng `carts` (Giỏ hàng mua sắm)
Lưu trữ phiên giỏ hàng của cả khách hàng đã đăng nhập (`user_id`) hoặc khách vãng lai (`session_id`).
- **Primary Key:** `id`
- **Foreign Keys:** `user_id` $\rightarrow$ `users(id)` (`ON DELETE CASCADE`, `ON UPDATE CASCADE`)
- **Indexes:**
  - `idx_carts_user_id` (trên cột `user_id`)
  - `idx_carts_session_id` (trên cột `session_id`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính giỏ hàng |
| `user_id` | `INT UNSIGNED` | | FK | YES | NULL | Khóa ngoại User nếu đã đăng nhập |
| `session_id` | `VARCHAR(100)` | | | YES | NULL | Mã Session Cookie nếu là khách vãng lai |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm khởi tạo giỏ hàng |
| `updated_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | Thời điểm cập nhật giỏ hàng gần nhất |

---

#### 8. Bảng `cart_items` (Món hàng trong giỏ)
- **Primary Key:** `id`
- **Foreign Keys:** 
  - `cart_id` $\rightarrow$ `carts(id)` (`ON DELETE CASCADE`, `ON UPDATE CASCADE`)
  - `product_id` $\rightarrow$ `products(id)` (`ON DELETE CASCADE`, `ON UPDATE CASCADE`)
- **Unique Constraints:** `cart_id`, `product_id` (Mỗi sản phẩm chỉ xuất hiện 1 dòng trong 1 giỏ)
- **Indexes:** `idx_cart_items_cart_id` (trên `cart_id`), `idx_cart_items_product_id` (trên `product_id`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính món hàng trong giỏ |
| `cart_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại giỏ hàng cha |
| `product_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại sản phẩm được chọn |
| `quantity` | `INT UNSIGNED` | | | NO | `1` | Số lượng chọn mua |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm thêm vào giỏ |
| `updated_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | Thời điểm cập nhật số lượng |

---

#### 9. Bảng `orders` (Đơn hàng thương mại điện tử)
Lưu thông tin giao dịch mua sắm mỹ phẩm, địa chỉ giao hàng và trạng thái đơn.
- **Primary Key:** `id`
- **Foreign Keys:** 
  - `user_id` $\rightarrow$ `users(id)` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`)
  - `voucher_id` $\rightarrow$ `vouchers(id)` (`ON DELETE SET NULL`, `ON UPDATE CASCADE`)
- **Unique Constraints:** `order_code`
- **Indexes:**
  - `idx_orders_order_code` (trên cột `order_code`)
  - `idx_orders_user_id` (trên cột `user_id`)
  - `idx_orders_status` (trên cột `status`)
  - `idx_orders_payment_status` (trên cột `payment_status`)
  - `idx_orders_created_at` (trên cột `created_at`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính đơn hàng |
| `order_code` | `VARCHAR(30)` | | | NO | | Mã tra cứu đơn hàng duy nhất (`ORD-20261109-082`) |
| `user_id` | `INT UNSIGNED` | | FK | YES | NULL | Khóa ngoại tài khoản đặt hàng (NULL nếu là guest) |
| `customer_name` | `VARCHAR(100)` | | | NO | | Họ tên người nhận hàng |
| `customer_phone` | `VARCHAR(20)` | | | NO | | Số điện thoại liên hệ nhận hàng |
| `customer_email` | `VARCHAR(150)` | | | YES | NULL | Email nhận thông báo tình trạng đơn |
| `shipping_address` | `VARCHAR(255)` | | | NO | | Địa chỉ giao hàng chi tiết |
| `subtotal` | `DECIMAL(12, 2)` | | | NO | | Tổng tiền hàng trước chiết khấu (VNĐ) |
| `voucher_id` | `INT UNSIGNED` | | FK | YES | NULL | Mã voucher đã áp dụng |
| `voucher_code` | `VARCHAR(50)` | | | YES | NULL | Lưu trữ snapshot mã voucher đã dùng |
| `discount_amount` | `DECIMAL(12, 2)` | | | NO | `0.00` | Số tiền được giảm trừ |
| `shipping_fee` | `DECIMAL(12, 2)` | | | NO | `0.00` | Phí vận chuyển giao hàng |
| `total_price` | `DECIMAL(12, 2)` | | | NO | | Tổng thanh toán cuối cùng (`subtotal - discount + shipping`) |
| `payment_method` | `ENUM('COD', 'bank_transfer')` | | | NO | `'COD'` | Phương thức thanh toán lựa chọn |
| `payment_status` | `ENUM('unpaid', 'paid', 'refunded')` | | | NO | `'unpaid'` | Trạng thái thanh toán |
| `status` | `ENUM('pending', 'confirmed', 'processing', 'shipping', 'delivered', 'cancelled')` | | | NO | `'pending'` | Vòng đời trạng thái xử lý đơn hàng |
| `is_stock_deducted` | `BOOLEAN` | | | NO | `TRUE` | Cờ ghi nhận đã trừ tồn kho (chống hoàn kho lặp) |
| `notes` | `TEXT` | | | YES | NULL | Ghi chú của khách hàng khi đặt |
| `cancelled_reason` | `VARCHAR(255)` | | | YES | NULL | Lý do hủy đơn nếu đơn bị hủy |
| `cancelled_at` | `DATETIME` | | | YES | NULL | Thời điểm đơn hàng bị hủy |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm đặt hàng |
| `updated_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | Thời điểm cập nhật đơn |

---

#### 10. Bảng `order_items` (Chi tiết mặt hàng trong đơn)
Lưu snapshot giá bán, tên và SKU của từng sản phẩm tại thời điểm chốt đơn.
- **Primary Key:** `id`
- **Foreign Keys:**
  - `order_id` $\rightarrow$ `orders(id)` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`)
  - `product_id` $\rightarrow$ `products(id)` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`)
- **Indexes:**
  - `idx_order_items_order_id` (trên cột `order_id`)
  - `idx_order_items_product_id` (trên cột `product_id`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính dòng chi tiết đơn |
| `order_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại đơn hàng cha |
| `product_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại sản phẩm gốc |
| `product_name` | `VARCHAR(200)` | | | NO | | **Snapshot:** Tên sản phẩm tại thời điểm mua |
| `product_sku` | `VARCHAR(50)` | | | NO | | **Snapshot:** Mã SKU tại thời điểm mua |
| `unit_price` | `DECIMAL(12, 2)` | | | NO | | **Snapshot:** Đơn giá bán tại thời điểm mua (VNĐ) |
| `quantity` | `INT UNSIGNED` | | | NO | `1` | Số lượng đặt mua |
| `subtotal` | `DECIMAL(12, 2)` | | | NO | | Thành tiền dòng (`unit_price * quantity`) |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm tạo bản ghi |

---

#### 11. Bảng `payments` (Lịch sử thanh toán & Đối soát)
Ghi nhận giao dịch tài chính cho đơn hàng (COD hoặc Chuyển khoản VietQR).
- **Primary Key:** `id`
- **Foreign Keys:**
  - `order_id` $\rightarrow$ `orders(id)` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`)
  - `confirmed_by` $\rightarrow$ `users(id)` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`)
- **Unique Constraints:** `payment_code`
- **Indexes:**
  - `idx_payments_order_id` (trên cột `order_id`)
  - `idx_payments_payment_status` (trên cột `payment_status`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính giao dịch thanh toán |
| `order_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại đơn hàng tương ứng |
| `payment_code` | `VARCHAR(50)` | | | NO | | Mã giao dịch nội bộ duy nhất (`PAY-ORD8825-01`) |
| `payment_method` | `ENUM('COD', 'bank_transfer')` | | | NO | | Phương thức thanh toán |
| `amount` | `DECIMAL(12, 2)` | | | NO | | Số tiền thanh toán (VNĐ) |
| `payment_status` | `ENUM('pending', 'completed', 'failed', 'refunded')` | | | NO | `'pending'` | Trạng thái xác nhận giao dịch |
| `bank_reference` | `VARCHAR(100)` | | | YES | NULL | Mã tham chiếu sao kê giao dịch ngân hàng (FT number) |
| `proof_image` | `VARCHAR(255)` | | | YES | NULL | Ảnh chụp hóa đơn/ủy nhiệm chi của khách hàng |
| `confirmed_by` | `INT UNSIGNED` | | FK | YES | NULL | Khóa ngoại Admin thực hiện đối soát thủ công |
| `confirmed_at` | `DATETIME` | | | YES | NULL | Thời điểm Admin bấm xác nhận tiền về tài khoản |
| `notes` | `TEXT` | | | YES | NULL | Ghi chú kế toán hoặc đối soát |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm phát sinh giao dịch |
| `updated_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | Thời điểm cập nhật trạng thái |

---

### NHÓM 3 – DỊCH VỤ VÀ ĐẶT LỊCH

#### 12. Bảng `service_categories` (Danh mục dịch vụ Spa)
Phân loại các gói dịch vụ trị liệu chăm sóc sức khỏe và làm đẹp.
- **Primary Key:** `id`
- **Unique Constraints:** `slug`
- **Indexes:** `idx_service_categories_display_order` (trên `display_order`), `idx_service_categories_status` (trên `status`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính danh mục dịch vụ |
| `name` | `VARCHAR(100)` | | | NO | | Tên nhóm dịch vụ (`Massage Trị Liệu`, `Chăm Sóc Da Mặt`) |
| `slug` | `VARCHAR(120)` | | | NO | | Đường dẫn URL SEO thân thiện (`massage-tri-lieu`) |
| `description` | `TEXT` | | | YES | NULL | Mô tả lợi ích tổng quan của nhóm liệu trình |
| `image` | `VARCHAR(255)` | | | YES | NULL | Ảnh minh họa danh mục dịch vụ |
| `display_order` | `SMALLINT UNSIGNED` | | | NO | `0` | Thứ tự ưu tiên sắp xếp |
| `status` | `ENUM('active', 'inactive')` | | | NO | `'active'` | Trạng thái hiển thị |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm tạo |
| `updated_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | Thời điểm cập nhật |

---

#### 13. Bảng `services` (Dịch vụ trị liệu Spa)
Quản lý các gói trị liệu chuyên sâu, giá, thời lượng chuẩn và chống chỉ định y tế.
- **Primary Key:** `id`
- **Foreign Keys:** `category_id` $\rightarrow$ `service_categories(id)` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`)
- **Unique Constraints:** `service_code`, `slug`
- **Indexes:**
  - `idx_services_category_id` (trên cột `category_id`)
  - `idx_services_price` (trên cột `price`)
  - `idx_services_duration` (trên cột `duration_minutes`)
  - `idx_services_status` (trên cột `status`)
  - `idx_services_featured` (trên cột `is_featured`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính dịch vụ |
| `category_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại danh mục dịch vụ cha |
| `service_code` | `VARCHAR(30)` | | | NO | | Mã dịch vụ duy nhất (`SRV-001`, `SRV-002`) |
| `name` | `VARCHAR(200)` | | | NO | | Tên liệu trình spa trị liệu |
| `slug` | `VARCHAR(220)` | | | NO | | Đường dẫn URL SEO duy nhất |
| `duration_minutes` | `SMALLINT UNSIGNED` | | | NO | | Thời lượng thực hiện chuẩn (ví dụ: 45, 60, 90, 120 phút) |
| `price` | `DECIMAL(12, 2)` | | | NO | | Đơn giá niêm yết hiện tại (VNĐ) |
| `thumbnail` | `VARCHAR(255)` | | | NO | | Ảnh bìa đại diện liệu trình |
| `description` | `TEXT` | | | YES | NULL | Mô tả trải nghiệm trị liệu |
| `steps` | `JSON` | | | YES | NULL | Mảng cấu trúc JSON mô tả quy trình 4 bước chuẩn |
| `benefits` | `TEXT` | | | YES | NULL | Danh sách các lợi ích phục hồi sức khỏe |
| `contraindications` | `TEXT` | | | YES | NULL | Cảnh báo y tế và chống chỉ định (ví dụ: mang thai, tim mạch) |
| `rating` | `DECIMAL(3, 2)` | | | NO | `5.00` | Điểm đánh giá trung bình sao |
| `review_count` | `INT UNSIGNED` | | | NO | `0` | Tổng số lượt khách đánh giá |
| `bookings_count` | `INT UNSIGNED` | | | NO | `0` | Tổng số lượt đã được đặt và hoàn tất |
| `is_featured` | `BOOLEAN` | | | NO | `FALSE` | Đánh dấu dịch vụ tiêu biểu trang chủ |
| `status` | `ENUM('active', 'inactive')` | | | NO | `'active'` | Trạng thái cung cấp dịch vụ |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm tạo dịch vụ |
| `updated_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | Thời điểm cập nhật dịch vụ |

---

#### 14. Bảng `employee_schedules` (Lịch làm việc cố định theo ca của KTV)
Quản lý khung giờ làm việc chuẩn từ Thứ Hai đến Chủ Nhật cho từng nhân viên.
- **Primary Key:** `id`
- **Foreign Keys:** `employee_id` $\rightarrow$ `employees(id)` (`ON DELETE CASCADE`, `ON UPDATE CASCADE`)
- **Unique Constraints:** `employee_id`, `day_of_week` (Mỗi nhân viên chỉ có 1 cấu hình ca cho mỗi thứ trong tuần)
- **Indexes:**
  - `idx_schedules_emp_day` (trên cột `employee_id`, `day_of_week`)
  - `idx_schedules_is_working` (trên cột `is_working`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính ca làm việc |
| `employee_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại nhân viên trị liệu |
| `day_of_week` | `TINYINT UNSIGNED` | | | NO | | Ngày trong tuần (1: Thứ Hai, 2: Thứ Ba, ..., 7: Chủ Nhật) |
| `start_time` | `TIME` | | | NO | `'08:30:00'` | Giờ bắt đầu ca trực |
| `end_time` | `TIME` | | | NO | `'17:30:00'` | Giờ kết thúc ca trực |
| `is_working` | `BOOLEAN` | | | NO | `TRUE` | Có làm việc vào thứ này hay không (FALSE = ngày nghỉ cố định) |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm thiết lập |
| `updated_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | Thời điểm cập nhật ca |

---

#### 15. Bảng `employee_services` (Kỹ năng & Dịch vụ được phân công của KTV)
Bảng trung gian thiết lập quan hệ Many-to-Many giữa Kỹ thuật viên và Dịch vụ họ có đủ trình độ chuyên môn để thực hiện.
- **Primary Key:** `id`
- **Foreign Keys:**
  - `employee_id` $\rightarrow$ `employees(id)` (`ON DELETE CASCADE`, `ON UPDATE CASCADE`)
  - `service_id` $\rightarrow$ `services(id)` (`ON DELETE CASCADE`, `ON UPDATE CASCADE`)
- **Unique Constraints:** `employee_id`, `service_id` (Một nhân viên không gán trùng một dịch vụ)
- **Indexes:**
  - `idx_emp_services_emp` (trên cột `employee_id`)
  - `idx_emp_services_srv` (trên cột `service_id`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính kỹ năng |
| `employee_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại nhân viên |
| `service_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại dịch vụ có thể đảm nhận |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm gán kỹ năng |

---

#### 16. Bảng `employee_time_off` (Quản lý ngày nghỉ phép của KTV)
Ghi nhận các ngày nghỉ phép năm, nghỉ ốm, nghỉ đột xuất để loại trừ khỏi khung giờ đặt lịch của khách.
- **Primary Key:** `id`
- **Foreign Keys:**
  - `employee_id` $\rightarrow$ `employees(id)` (`ON DELETE CASCADE`, `ON UPDATE CASCADE`)
  - `approved_by` $\rightarrow` `users(id)` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`)
- **Indexes:**
  - `idx_time_off_emp_dates` (trên cột `employee_id`, `start_date`, `end_date`)
  - `idx_time_off_status` (trên cột `status`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính đơn nghỉ phép |
| `employee_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại nhân viên xin nghỉ |
| `start_date` | `DATE` | | | NO | | Ngày bắt đầu nghỉ |
| `end_date` | `DATE` | | | NO | | Ngày kết thúc nghỉ |
| `reason` | `VARCHAR(255)` | | | YES | NULL | Lý do xin nghỉ (Nghỉ ốm, việc gia đình, phép năm) |
| `status` | `ENUM('pending', 'approved', 'rejected')` | | | NO | `'pending'` | Trạng thái xét duyệt đơn |
| `approved_by` | `INT UNSIGNED` | | FK | YES | NULL | Khóa ngoại Admin phê duyệt |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm gửi đơn |
| `updated_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | Thời điểm phê duyệt |

---

#### 17. Bảng `appointments` (Lịch hẹn dịch vụ Spa)
Bảng trung tâm quản lý các cuộc hẹn trị liệu, thời gian bắt đầu, kết thúc (đã cộng buffer 15 phút), nhân viên phụ trách và trạng thái.
- **Primary Key:** `id`
- **Foreign Keys:**
  - `user_id` $\rightarrow$ `users(id)` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`)
  - `employee_id` $\rightarrow$ `employees(id)` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`)
  - `voucher_id` $\rightarrow$ `vouchers(id)` (`ON DELETE SET NULL`, `ON UPDATE CASCADE`)
- **Unique Constraints:** `appointment_code`
- **Indexes:**
  - `idx_appointments_code` (trên cột `appointment_code`)
  - `idx_appointments_emp_date_time` (trên cột `employee_id`, `appointment_date`, `start_time`, `end_time`) – **Tối ưu kiểm tra xung đột trùng lịch**
  - `idx_appointments_user_id` (trên cột `user_id`)
  - `idx_appointments_status` (trên cột `status`)
  - `idx_appointments_date` (trên cột `appointment_date`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính cuộc hẹn |
| `appointment_code` | `VARCHAR(30)` | | | NO | | Mã đặt hẹn tra cứu duy nhất (`BK-20261111-041`) |
| `user_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại tài khoản khách hàng đặt lịch |
| `employee_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại Kỹ thuật viên phụ trách duy nhất |
| `customer_name` | `VARCHAR(100)` | | | NO | | Họ và tên khách hàng đến trải nghiệm |
| `customer_phone` | `VARCHAR(20)` | | | NO | | Số điện thoại liên hệ xác nhận |
| `customer_email` | `VARCHAR(150)` | | | YES | NULL | Email nhận thư xác nhận và nhắc lịch hẹn |
| `appointment_date` | `DATE` | | | NO | | Ngày hẹn phục vụ (`YYYY-MM-DD`) |
| `start_time` | `TIME` | | | NO | | Giờ bắt đầu phục vụ liệu trình (`HH:MM:SS`) |
| `end_time` | `TIME` | | | NO | | Giờ kết thúc cuộc hẹn (Bao gồm cả thời lượng DV + 15m buffer) |
| `total_duration` | `SMALLINT UNSIGNED` | | | NO | | Tổng thời lượng trị liệu thực tế của các dịch vụ (phút) |
| `buffer_minutes` | `TINYINT UNSIGNED` | | | NO | `15` | Thời gian đệm vệ sinh/chuẩn bị phòng cố định (phút, không tính phí) |
| `subtotal` | `DECIMAL(12, 2)` | | | NO | | Tổng giá trị dịch vụ trước giảm giá (VNĐ) |
| `voucher_id` | `INT UNSIGNED` | | FK | YES | NULL | Khóa ngoại mã giảm giá áp dụng (nếu có) |
| `voucher_code` | `VARCHAR(50)` | | | YES | NULL | **Snapshot:** Lưu mã code voucher đã dùng |
| `discount_amount` | `DECIMAL(12, 2)` | | | NO | `0.00` | Số tiền giảm trừ ưu đãi |
| `total_price` | `DECIMAL(12, 2)` | | | NO | | Tổng tiền thanh toán cuối cùng (`subtotal - discount`) |
| `payment_method` | `ENUM('COD', 'bank_transfer')` | | | NO | `'COD'` | Hình thức thanh toán (COD = Thanh toán tại quầy) |
| `payment_status` | `ENUM('unpaid', 'paid', 'refunded')` | | | NO | `'unpaid'` | Trạng thái thanh toán phí dịch vụ |
| `status` | `ENUM('pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'no_show')` | | | NO | `'pending'` | Vòng đời trạng thái lịch hẹn |
| `health_notes` | `TEXT` | | | YES | NULL | Ghi chú tình trạng sức khỏe/vùng đau mỏi của khách |
| `room` | `VARCHAR(50)` | | | YES | NULL | Phòng trị liệu được phân bổ (`Phòng VIP 02`) |
| `staff_notes` | `TEXT` | | | YES | NULL | Ghi chú kỹ thuật viên sau khi hoàn tất liệu trình |
| `cancelled_reason` | `VARCHAR(255)` | | | YES | NULL | Lý do hủy lịch hẹn |
| `cancelled_at` | `DATETIME` | | | YES | NULL | Thời điểm hủy lịch |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm đặt lịch |
| `updated_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | Thời điểm cập nhật trạng thái |

---

#### 18. Bảng `appointment_services` (Dịch vụ trong cuộc hẹn)
Lưu trữ danh sách các dịch vụ được khách chọn trong cùng một cuộc hẹn kèm snapshot giá và thời lượng.
- **Primary Key:** `id`
- **Foreign Keys:**
  - `appointment_id` $\rightarrow$ `appointments(id)` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`)
  - `service_id` $\rightarrow$ `services(id)` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`)
- **Indexes:**
  - `idx_appt_services_appt_id` (trên cột `appointment_id`)
  - `idx_appt_services_srv_id` (trên cột `service_id`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính chi tiết dịch vụ |
| `appointment_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại cuộc hẹn cha |
| `service_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại dịch vụ spa gốc |
| `service_name` | `VARCHAR(200)` | | | NO | | **Snapshot:** Tên dịch vụ tại thời điểm đặt |
| `duration_minutes` | `SMALLINT UNSIGNED` | | | NO | | **Snapshot:** Thời lượng liệu trình (phút) tại thời điểm đặt |
| `price` | `DECIMAL(12, 2)` | | | NO | | **Snapshot:** Đơn giá dịch vụ tại thời điểm đặt (VNĐ) |
| `execution_order` | `TINYINT UNSIGNED` | | | NO | `1` | Thứ tự thực hiện dịch vụ trong cuộc hẹn |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm tạo bản ghi |

---

### NHÓM 4 – VOUCHER VÀ ĐÁNH GIÁ

#### 19. Bảng `vouchers` (Mã khuyến mãi & Ưu đãi)
Quản lý các chương trình ưu đãi giảm giá phần trăm hoặc giảm tiền mặt.
- **Primary Key:** `id`
- **Unique Constraints:** `code`
- **Indexes:**
  - `idx_vouchers_code` (trên cột `code`)
  - `idx_vouchers_validity` (trên cột `start_date`, `end_date`, `is_active`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính voucher |
| `code` | `VARCHAR(50)` | | | NO | | Mã voucher viết hoa không dấu duy nhất (`LUMIERE20`, `WELCOME50`) |
| `name` | `VARCHAR(150)` | | | NO | | Tên chương trình ưu đãi |
| `discount_type` | `ENUM('percentage', 'fixed')` | | | NO | | Loại giảm giá: theo tỷ lệ `%` hoặc số tiền cố định `VNĐ` |
| `discount_value` | `DECIMAL(12, 2)` | | | NO | | Giá trị giảm (% từ 1-100 hoặc số tiền VNĐ) |
| `max_discount_amount` | `DECIMAL(12, 2)` | | | YES | NULL | Mức giảm tối đa (áp dụng cho loại `percentage`) |
| `min_order_value` | `DECIMAL(12, 2)` | | | NO | `0.00` | Giá trị đơn hàng/lịch hẹn tối thiểu để được áp dụng |
| `start_date` | `DATETIME` | | | NO | | Thời điểm bắt đầu có hiệu lực |
| `end_date` | `DATETIME` | | | NO | | Thời điểm kết thúc hiệu lực |
| `usage_limit` | `INT UNSIGNED` | | | NO | `100` | Tổng số lượt dùng tối đa toàn hệ thống |
| `used_count` | `INT UNSIGNED` | | | NO | `0` | Tổng số lượt đã được khách sử dụng |
| `per_user_limit` | `TINYINT UNSIGNED` | | | NO | `1` | Số lần tối đa 1 khách hàng được phép áp dụng |
| `applicable_to` | `ENUM('all', 'product', 'service')` | | | NO | `'all'` | Phạm vi áp dụng cho Sản phẩm, Dịch vụ hoặc Tất cả |
| `is_active` | `BOOLEAN` | | | NO | `TRUE` | Trạng thái kích hoạt chương trình |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm tạo |
| `updated_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | Thời điểm cập nhật cấu hình voucher |

---

#### 20. Bảng `voucher_usages` (Nhật ký sử dụng Voucher)
Ghi nhận cụ thể từng lượt khách hàng áp dụng voucher cho đơn hàng hoặc lịch hẹn.
- **Primary Key:** `id`
- **Foreign Keys:**
  - `voucher_id` $\rightarrow$ `vouchers(id)` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`)
  - `user_id` $\rightarrow$ `users(id)` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`)
  - `order_id` $\rightarrow$ `orders(id)` (`ON DELETE SET NULL`, `ON UPDATE CASCADE`)
  - `appointment_id` $\rightarrow$ `appointments(id)` (`ON DELETE SET NULL`, `ON UPDATE CASCADE`)
- **Indexes:**
  - `idx_voucher_usages_user_voucher` (trên cột `user_id`, `voucher_id`) – **Chặn dùng vượt `per_user_limit`**
  - `idx_voucher_usages_order_id` (trên cột `order_id`)
  - `idx_voucher_usages_appt_id` (trên cột `appointment_id`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính lượt dùng |
| `voucher_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại voucher được áp dụng |
| `user_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại người dùng áp dụng |
| `order_id` | `INT UNSIGNED` | | FK | YES | NULL | Khóa ngoại đơn hàng mỹ phẩm (nếu dùng cho đơn) |
| `appointment_id` | `INT UNSIGNED` | | FK | YES | NULL | Khóa ngoại lịch hẹn spa (nếu dùng cho lịch hẹn) |
| `discount_amount` | `DECIMAL(12, 2)` | | | NO | | Số tiền thực tế được giảm trừ trong giao dịch |
| `used_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm sử dụng |

---

#### 21. Bảng `reviews` (Đánh giá & Xếp hạng sao)
Quản lý đánh giá xác thực từ người dùng (Verified Reviews) cho sản phẩm hoặc dịch vụ.
- **Primary Key:** `id`
- **Foreign Keys:**
  - `user_id` $\rightarrow$ `users(id)` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`)
  - `product_id` $\rightarrow$ `products(id)` (`ON DELETE CASCADE`, `ON UPDATE CASCADE`)
  - `service_id` $\rightarrow$ `services(id)` (`ON DELETE CASCADE`, `ON UPDATE CASCADE`)
  - `order_item_id` $\rightarrow$ `order_items(id)` (`ON DELETE SET NULL`, `ON UPDATE CASCADE`)
  - `appointment_id` $\rightarrow$ `appointments(id)` (`ON DELETE SET NULL`, `ON UPDATE CASCADE`)
- **Unique Constraints:**
  - `uk_review_user_order_item` (trên cột `user_id`, `order_item_id`) – Mỗi món hàng trong đơn chỉ đánh giá 1 lần
  - `uk_review_user_appointment` (trên cột `user_id`, `appointment_id`) – Mỗi cuộc hẹn chỉ đánh giá 1 lần
- **Indexes:**
  - `idx_reviews_product_id` (trên cột `product_id`, `status`)
  - `idx_reviews_service_id` (trên cột `service_id`, `status`)
  - `idx_reviews_user_id` (trên cột `user_id`)
  - `idx_reviews_status` (trên cột `status`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính đánh giá |
| `user_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại khách hàng thực hiện đánh giá |
| `reviewable_type` | `ENUM('product', 'service')` | | | NO | | Loại đối tượng đánh giá: Sản phẩm hoặc Dịch vụ |
| `product_id` | `INT UNSIGNED` | | FK | YES | NULL | Khóa ngoại sản phẩm (nếu đánh giá sản phẩm) |
| `service_id` | `INT UNSIGNED` | | FK | YES | NULL | Khóa ngoại dịch vụ (nếu đánh giá dịch vụ) |
| `order_item_id` | `INT UNSIGNED` | | FK | YES | NULL | **Chứng thực mua hàng:** Liên kết dòng đơn hàng đã giao |
| `appointment_id` | `INT UNSIGNED` | | FK | YES | NULL | **Chứng thực trải nghiệm:** Liên kết lịch hẹn đã hoàn thành |
| `rating` | `TINYINT UNSIGNED` | | | NO | | Điểm số xếp hạng từ 1 đến 5 sao |
| `comment` | `TEXT` | | | YES | NULL | Nội dung nhận xét chi tiết của khách hàng |
| `status` | `ENUM('pending', 'approved', 'hidden')` | | | NO | `'approved'` | Trạng thái kiểm duyệt nội dung của Admin |
| `is_featured` | `BOOLEAN` | | | NO | `FALSE` | Đánh dấu phản hồi xuất sắc ghim lên trang chủ |
| `admin_reply` | `TEXT` | | | YES | NULL | Lời cảm ơn hoặc phản hồi chính thức từ Ban Quản lý Spa |
| `replied_at` | `DATETIME` | | | YES | NULL | Thời điểm phản hồi của Spa |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm gửi đánh giá |
| `updated_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | Thời điểm cập nhật |

---

### NHÓM 5 – CHATBOT AI VÀ HỆ THỐNG

#### 22. Bảng `chatbot_conversations` (Phiên hội thoại Trợ lý AI)
Lưu thông tin phiên tương tác giữa khách hàng hoặc khách vãng lai với AI Concierge.
- **Primary Key:** `id`
- **Foreign Keys:** `user_id` $\rightarrow$ `users(id)` (`ON DELETE SET NULL`, `ON UPDATE CASCADE`)
- **Indexes:**
  - `idx_conversations_session_token` (trên cột `session_token`)
  - `idx_conversations_user_id` (trên cột `user_id`)
  - `idx_conversations_created_at` (trên cột `created_at`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính phiên hội thoại |
| `session_token` | `VARCHAR(100)` | | | NO | | Mã định danh phiên ẩn danh lưu ở cookie khách vãng lai |
| `user_id` | `INT UNSIGNED` | | FK | YES | NULL | Khóa ngoại người dùng nếu khách đã đăng nhập |
| `title` | `VARCHAR(200)` | | | YES | NULL | Tiêu đề tóm tắt chủ đề trò chuyện (do AI tạo) |
| `metadata` | `JSON` | | | YES | NULL | Dữ liệu ngữ cảnh phiên (thiết bị, IP, trang đang xem) |
| `status` | `ENUM('active', 'ended')` | | | NO | `'active'` | Trạng thái phiên chat |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm bắt đầu trò chuyện |
| `updated_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | Thời điểm có tin nhắn mới nhất |

---

#### 23. Bảng `chatbot_messages` (Tin nhắn trong phiên Chatbot)
Lưu trữ toàn bộ nội dung tin nhắn phục vụ duy trì ngữ cảnh đàm thoại đa lượt (Multi-turn Conversation Context).
- **Primary Key:** `id`
- **Foreign Keys:** `conversation_id` $\rightarrow$ `chatbot_conversations(id)` (`ON DELETE CASCADE`, `ON UPDATE CASCADE`)
- **Indexes:** `idx_chatbot_messages_conv_id` (trên cột `conversation_id`, `created_at`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính tin nhắn |
| `conversation_id` | `INT UNSIGNED` | | FK | NO | | Khóa ngoại phiên trò chuyện cha |
| `sender_role` | `ENUM('user', 'assistant', 'system')` | | | NO | | Vai trò bên gửi tin nhắn |
| `message` | `TEXT` | | | NO | | Nội dung văn bản tin nhắn |
| `referenced_service_ids` | `JSON` | | | YES | NULL | Mảng ID các dịch vụ spa được AI gợi ý kèm theo |
| `referenced_product_ids` | `JSON` | | | YES | NULL | Mảng ID các sản phẩm mỹ phẩm được AI gợi ý |
| `disclaimer_included` | `BOOLEAN` | | | NO | `FALSE` | Đánh dấu tin nhắn đã kèm tuyên bố miễn trừ y tế |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm gửi tin |

---

#### 24. Bảng `notifications` (Thông báo người dùng & Quản trị)
Quản lý các thông báo đẩy nội bộ (In-app Notifications) gửi tới từng khách hàng, nhân viên hoặc toàn bộ quản trị viên.
- **Primary Key:** `id`
- **Foreign Keys:** `user_id` $\rightarrow$ `users(id)` (`ON DELETE CASCADE`, `ON UPDATE CASCADE`)
- **Indexes:**
  - `idx_notifications_user_unread` (trên cột `user_id`, `is_read`) – **Truy vấn siêu nhanh thông báo chưa đọc**
  - `idx_notifications_target_role` (trên cột `target_role`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính thông báo |
| `user_id` | `INT UNSIGNED` | | FK | YES | NULL | Khóa ngoại người nhận cụ thể (NULL nếu gửi theo role) |
| `target_role` | `ENUM('customer', 'staff', 'admin')` | | | YES | NULL | Nhóm vai trò nhận thông báo |
| `title` | `VARCHAR(150)` | | | NO | | Tiêu đề thông báo ngắn gọn |
| `message` | `VARCHAR(255)` | | | NO | | Nội dung chi tiết thông điệp |
| `type` | `ENUM('order', 'appointment', 'inventory', 'system', 'promo')` | | | NO | | Phân loại ngữ cảnh thông báo |
| `reference_type` | `VARCHAR(50)` | | | YES | NULL | Tên bảng thực thể liên quan (`orders`, `appointments`) |
| `reference_id` | `INT UNSIGNED` | | | YES | NULL | Khóa chính của bản ghi liên quan (order_id, appointment_id) |
| `is_read` | `BOOLEAN` | | | NO | `FALSE` | Trạng thái đã đọc hay chưa |
| `read_at` | `DATETIME` | | | YES | NULL | Thời điểm người dùng mở xem thông báo |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm phát thông báo |

---

#### 25. Bảng `activity_logs` (Nhật ký kiểm toán hoạt động quản trị)
Ghi nhận toàn bộ vết kiểm toán (Audit Trail) đối với các hành động trọng yếu của Quản trị viên và Nhân viên.
- **Primary Key:** `id`
- **Foreign Keys:** `user_id` $\rightarrow$ `users(id)` (`ON DELETE SET NULL`, `ON UPDATE CASCADE`)
- **Indexes:**
  - `idx_activity_logs_user_id` (trên cột `user_id`)
  - `idx_activity_logs_action` (trên cột `action`)
  - `idx_activity_logs_module` (trên cột `module`)
  - `idx_activity_logs_created_at` (trên cột `created_at`)

| Column | Data Type | PK | FK | NULL | Default | Description |
|---|---|:---:|:---:|:---:|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | PK | | NO | | Khóa chính dòng nhật ký |
| `user_id` | `INT UNSIGNED` | | FK | YES | NULL | Khóa ngoại tài khoản Admin/Staff thực hiện thao tác |
| `action` | `VARCHAR(50)` | | | NO | | Mã hành động kỹ thuật (`UPDATE_ORDER_STATUS`, `CANCEL_APPT`) |
| `module` | `VARCHAR(50)` | | | NO | | Phân hệ bị tác động (`orders`, `appointments`, `products`) |
| `record_id` | `INT UNSIGNED` | | | YES | NULL | ID của bản ghi mục tiêu bị chỉnh sửa |
| `old_values` | `JSON` | | | YES | NULL | Giá trị thuộc tính trước khi thay đổi (JSON diff) |
| `new_values` | `JSON` | | | YES | NULL | Giá trị mới sau khi cập nhật (JSON diff) |
| `description` | `VARCHAR(255)` | | | NO | | Mô tả hành động dạng văn bản đọc được |
| `ip_address` | `VARCHAR(45)` | | | YES | NULL | Địa chỉ IP của máy khách (Hỗ trợ cả IPv4 và IPv6) |
| `user_agent` | `VARCHAR(255)` | | | YES | NULL | Chuỗi nhận diện trình duyệt và hệ điều hành |
| `created_at` | `DATETIME` | | | NO | `CURRENT_TIMESTAMP` | Thời điểm thực hiện hành vi |

---

## PHẦN 4 – QUAN HỆ GIỮA CÁC BẢNG (DATABASE RELATIONSHIPS)

### 4.1. Quan hệ One-to-One (1:1)
- **`users` (1) $\longleftrightarrow$ (1) `employees`:**
  - Mỗi kỹ thuật viên là một tài khoản trong bảng `users` có `role = 'staff'`.
  - Khóa ngoại `employees.user_id` có ràng buộc `UNIQUE` đảm bảo mỗi User chỉ có tối đa một hồ sơ nhân viên tương ứng.

### 4.2. Quan hệ One-to-Many (1:N)
- **`roles` (1) $\longrightarrow$ (N) `users`:** Một vai trò có nhiều người dùng.
- **`categories` (1) $\longrightarrow$ (N) `products`:** Một danh mục sản phẩm chứa nhiều sản phẩm mỹ phẩm.
- **`products` (1) $\longrightarrow$ (N) `product_images`:** Một sản phẩm có nhiều hình ảnh góc chụp chi tiết.
- **`users` (1) $\longrightarrow$ (N) `carts`:** Một người dùng có giỏ hàng (thường là 1 giỏ active).
- **`carts` (1) $\longrightarrow$ (N) `cart_items`:** Một giỏ hàng chứa nhiều dòng sản phẩm.
- **`users` (1) $\longrightarrow$ (N) `orders`:** Một khách hàng có thể đặt nhiều đơn hàng qua thời gian.
- **`orders` (1) $\longrightarrow$ (N) `order_items`:** Một đơn hàng chứa nhiều dòng sản phẩm mua kèm snapshot giá.
- **`orders` (1) $\longrightarrow$ (N) `payments`:** Một đơn hàng có thể có một hoặc nhiều giao dịch thanh toán (ví dụ: thanh toán lại khi thất bại).
- **`service_categories` (1) $\longrightarrow$ (N) `services`:** Một danh mục dịch vụ chứa nhiều liệu trình spa.
- **`employees` (1) $\longrightarrow$ (N) `employee_schedules`:** Một nhân viên có lịch làm việc cố định cho 7 ngày trong tuần.
- **`employees` (1) $\longrightarrow$ (N) `employee_time_off`:** Một nhân viên có thể gửi nhiều đơn xin nghỉ phép qua các đợt.
- **`users` (1) $\longrightarrow$ (N) `appointments`:** Một khách hàng có thể đặt nhiều cuộc hẹn trị liệu.
- **`employees` (1) $\longrightarrow$ (N) `appointments`:** Một kỹ thuật viên được phân công phục vụ nhiều cuộc hẹn khác nhau.
- **`appointments` (1) $\longrightarrow$ (N) `appointment_services`:** Một cuộc hẹn trị liệu có thể bao gồm nhiều dịch vụ kết hợp.
- **`vouchers` (1) $\longrightarrow$ (N) `voucher_usages`:** Một mã voucher được nhiều khách hàng sử dụng nhiều lần.
- **`users` (1) $\longrightarrow$ (N) `reviews`:** Một khách hàng có thể viết nhiều đánh giá cho các đơn/lịch hẹn khác nhau.
- **`users` (1) $\longrightarrow$ (N) `chatbot_conversations`:** Một khách hàng có thể mở nhiều phiên trò chuyện với AI.
- **`chatbot_conversations` (1) $\longrightarrow$ (N) `chatbot_messages`:** Một phiên chat chứa chuỗi nhiều tin nhắn đàm thoại.
- **`users` (1) $\longrightarrow$ (N) `notifications`:** Một người dùng nhận nhiều thông báo cá nhân.
- **`users` (1) $\longrightarrow$ (N) `activity_logs`:** Một quản trị viên/nhân viên tạo ra nhiều bản ghi nhật ký kiểm toán.

### 4.3. Quan hệ Many-to-Many (N:M) đã được giải quyết qua bảng trung gian
- **`employees` $\longleftrightarrow$ `services`:** Giải quyết thông qua bảng trung gian **`employee_services`**. Một KTV có thể thực hiện nhiều dịch vụ và một dịch vụ có thể được phụ trách bởi nhiều KTV.
- **`appointments` $\longleftrightarrow$ `services`:** Giải quyết thông qua bảng trung gian **`appointment_services`**. Cho phép một cuộc hẹn gộp nhiều dịch vụ, đồng thời một dịch vụ được đặt trong nhiều cuộc hẹn.
- **`carts` $\longleftrightarrow$ `products`:** Giải quyết thông qua bảng trung gian **`cart_items`**.
- **`orders` $\longleftrightarrow$ `products`:** Giải quyết thông qua bảng trung gian **`order_items`**.
- **`users` $\longleftrightarrow$ `vouchers`:** Giải quyết thông qua bảng trung gian **`voucher_usages`**.

---

## PHẦN 5 – SƠ ĐỒ THỰC THỂ LIÊN KẾT (ENTITY RELATIONSHIP DIAGRAM - ERD)

Do hệ thống bao gồm 25 bảng, sơ đồ ERD được trình bày theo cấu trúc tổng thể và chi tiết từng phân hệ bằng cú pháp Mermaid chuẩn:

```mermaid
erDiagram
    %% NHÓM 1: TÀI KHOẢN VÀ NHÂN VIÊN
    roles ||--o{ users : "assigns"
    users ||--o| employees : "has_profile"
    
    %% NHÓM 2: SẢN PHẨM VÀ BÁN HÀNG
    categories ||--o{ products : "contains"
    products ||--o{ product_images : "has_gallery"
    users ||--o{ carts : "owns"
    carts ||--|{ cart_items : "contains"
    products ||--o{ cart_items : "added_to"
    users ||--o{ orders : "places"
    orders ||--|{ order_items : "includes"
    products ||--o{ order_items : "ordered_in"
    orders ||--o{ payments : "paid_by"
    
    %% NHÓM 3: DỊCH VỤ VÀ ĐẶT LỊCH
    service_categories ||--o{ services : "contains"
    employees ||--o{ employee_schedules : "works_on"
    employees ||--o{ employee_time_off : "requests"
    employees ||--o{ employee_services : "certifies"
    services ||--o{ employee_services : "qualified_to"
    users ||--o{ appointments : "books"
    employees ||--o{ appointments : "conducts"
    appointments ||--|{ appointment_services : "consists_of"
    services ||--o{ appointment_services : "included_in"

    %% NHÓM 4: VOUCHER VÀ ĐÁNH GIÁ
    vouchers ||--o{ voucher_usages : "tracks"
    users ||--o{ voucher_usages : "redeems"
    orders ||--o{ voucher_usages : "applied_to"
    appointments ||--o{ voucher_usages : "applied_to"
    users ||--o{ reviews : "writes"
    products ||--o{ reviews : "reviewed_in"
    services ||--o{ reviews : "reviewed_in"
    order_items ||--o| reviews : "verifies_purchase"
    appointments ||--o| reviews : "verifies_service"

    %% NHÓM 5: CHATBOT VÀ HỆ THỐNG
    users ||--o{ chatbot_conversations : "chats_in"
    chatbot_conversations ||--|{ chatbot_messages : "contains"
    users ||--o{ notifications : "receives"
    users ||--o{ activity_logs : "triggers"

    %% THỰC THỂ VÀ THUỘC TÍNH CỐT LÕI
    roles {
        tinyint id PK
        string code UK
        string name
    }

    users {
        int id PK
        tinyint role_id FK
        string full_name
        string email UK
        string phone
        string password_hash
        string tier
        string status
    }

    employees {
        int id PK
        int user_id FK,UK
        string employee_code UK
        string title
        decimal rating
        string status
    }

    categories {
        int id PK
        string name
        string slug UK
    }

    products {
        int id PK
        int category_id FK
        string sku UK
        string name
        string slug UK
        decimal price
        int stock_quantity
        string status
    }

    orders {
        int id PK
        string order_code UK
        int user_id FK
        decimal subtotal
        decimal total_price
        string payment_method
        string payment_status
        string status
    }

    order_items {
        int id PK
        int order_id FK
        int product_id FK
        string product_name
        decimal unit_price
        int quantity
    }

    services {
        int id PK
        int category_id FK
        string service_code UK
        string name
        smallint duration_minutes
        decimal price
        string status
    }

    appointments {
        int id PK
        string appointment_code UK
        int user_id FK
        int employee_id FK
        date appointment_date
        time start_time
        time end_time
        smallint total_duration
        tinyint buffer_minutes
        decimal total_price
        string status
    }

    appointment_services {
        int id PK
        int appointment_id FK
        int service_id FK
        string service_name
        smallint duration_minutes
        decimal price
    }

    vouchers {
        int id PK
        string code UK
        string discount_type
        decimal discount_value
        int usage_limit
        int used_count
    }

    reviews {
        int id PK
        int user_id FK
        string reviewable_type
        int product_id FK
        int service_id FK
        tinyint rating
        string status
    }
```

---

## PHẦN 6 – RÀNG BUỘC TOÀN VẸN & QUY TẮC NGHIỆP VỤ (BUSINESS CONSTRAINTS)

### 6.1. Xử lý Trùng lịch & Kiểm soát đồng thời (Concurrency Control & Anti Double-Booking)
**Vấn đề cốt lõi:**
Nếu hai khách hàng bấm đặt lịch cho cùng một Kỹ thuật viên tại cùng một khung giờ gần như đồng thời:
- Chỉ sử dụng câu lệnh `SELECT ... FOR UPDATE` trên bảng `appointments` **là KHÔNG ĐỦ**, vì tại thời điểm kiểm tra, cuộc hẹn mới **chưa hề tồn tại dòng dữ liệu nào trong bảng** để khóa hàng (Row-level lock). Cơ chế Gap Lock của InnoDB ở mức cô lập thông thường vẫn có thể tạo ra kẽ hở xuất hiện Phantom Rows hoặc gây ra lỗi Deadlock khi cả 2 giao dịch cùng cố gắng chèn khóa khoảng trống.

**Giải pháp toàn diện 3 lớp được thiết kế:**
1. **Lớp 1: Khóa tuần tự hóa cấp Kỹ thuật viên (Employee Serialization Lock):**
   Trong Transaction của Backend PHP, trước khi kiểm tra thời gian, tiến hành khóa bản ghi đại diện của chính Kỹ thuật viên đó:
   ```sql
   START TRANSACTION;
   -- Khóa dòng nhân viên phụ trách để tuần tự hóa toàn bộ yêu cầu đặt lịch nhắm vào nhân viên này
   SELECT id FROM employees WHERE id = :employee_id FOR UPDATE;
   ```
2. **Lớp 2: Câu truy vấn kiểm tra giao cắt thời gian chuẩn mực:**
   Một cuộc hẹn mới $[S_{new}, E_{new}]$ bị xem là trùng với cuộc hẹn hiện hữu $[S_{old}, E_{old}]$ nếu thỏa mãn điều kiện giao cắt toán học:
   $$(S_{new} < E_{old}) \quad \text{AND} \quad (E_{new} > S_{old})$$
   Câu lệnh SQL kiểm tra:
   ```sql
   SELECT COUNT(*) AS conflict_count
   FROM appointments
   WHERE employee_id = :employee_id
     AND appointment_date = :appointment_date
     AND status NOT IN ('cancelled', 'no_show')
     AND (start_time < :new_end_time AND end_time > :new_start_time);
   ```
   *(Nếu `conflict_count > 0` $\rightarrow$ Rollback giao dịch và trả về thông báo khung giờ vừa có người giữ chỗ).*
3. **Lớp 3: Kiểm tra Ca trực và Ngày nghỉ:**
   Đảm bảo giờ hẹn nằm trọn vẹn trong ca làm việc:
   ```sql
   SELECT COUNT(*) FROM employee_schedules
   WHERE employee_id = :employee_id AND day_of_week = :day_of_week
     AND is_working = TRUE
     AND start_time <= :new_start_time AND end_time >= :new_end_time;
   ```
   Và KTV không có lịch nghỉ phép đã duyệt:
   ```sql
   SELECT COUNT(*) FROM employee_time_off
   WHERE employee_id = :employee_id AND status = 'approved'
     AND :appointment_date BETWEEN start_date AND end_date;
   ```

### 6.2. Kiểm soát Tồn kho & Chống hoàn kho nhiều lần (Inventory Ledger Integrity)
1. **Trừ kho tại thời điểm đặt hàng:**
   Khi đơn hàng chuyển sang `pending`, hệ thống thực thi câu lệnh trừ có điều kiện an toàn:
   ```sql
   UPDATE products 
   SET stock_quantity = stock_quantity - :qty,
       sales_count = sales_count + :qty
   WHERE id = :product_id AND stock_quantity >= :qty;
   ```
   *(Nếu số dòng bị tác động `rowCount == 0` $\rightarrow$ Tồn kho không đủ, Rollback đơn hàng lập tức).*
2. **Chống hoàn kho lặp lại (Idempotent Inventory Restoration):**
   Trên bảng `orders`, trường `is_stock_deducted` (BOOLEAN) bảo đảm nguyên tắc: Chỉ hoàn kho khi đơn bị hủy **VÀ** cờ `is_stock_deducted = TRUE`:
   ```sql
   -- Chỉ thực hiện hoàn kho nếu cờ is_stock_deducted đang là TRUE
   UPDATE orders 
   SET status = 'cancelled', 
       is_stock_deducted = FALSE,
       cancelled_at = NOW(),
       cancelled_reason = :reason
   WHERE id = :order_id AND is_stock_deducted = TRUE;
   ```
   Sau đó cộng lại tồn kho cho từng sản phẩm trong `order_items`. Nếu có ai đó cố tình gọi API hủy đơn lần thứ 2, câu lệnh `WHERE is_stock_deducted = TRUE` sẽ trả về 0 dòng, ngăn chặn triệt để hành vi cộng lặp tồn kho.

### 6.3. Kiểm soát Sử dụng Voucher Chặt chẽ
Để chống tình trạng 1 mã voucher bị sử dụng quá số lượt quy định:
1. Kiểm tra tổng lượt dùng: `used_count < usage_limit`.
2. Kiểm tra giới hạn cá nhân bằng bảng `voucher_usages`:
   ```sql
   SELECT COUNT(*) FROM voucher_usages 
   WHERE voucher_id = :voucher_id AND user_id = :user_id;
   ```
   *(Số lượt đã dùng phải nhỏ hơn `vouchers.per_user_limit`).*
3. Cập nhật tăng biến đếm có điều kiện:
   ```sql
   UPDATE vouchers 
   SET used_count = used_count + 1 
   WHERE id = :voucher_id AND used_count < usage_limit;
   ```

### 6.4. Ràng buộc Đánh giá Xác thực (Verified Reviews Only)
1. Để đánh giá **Sản phẩm**: Khách hàng bắt buộc phải có `order_item_id` thuộc một đơn hàng có `orders.status = 'delivered'` và thuộc quyền sở hữu của chính `user_id` đó. Ràng buộc `UNIQUE KEY uk_review_user_order_item (user_id, order_item_id)` đảm bảo mỗi món hàng đã mua chỉ được gửi đánh giá đúng 1 lần duy nhất.
2. Để đánh giá **Dịch vụ**: Khách hàng bắt buộc phải có `appointment_id` có `appointments.status = 'completed'` và `appointments.user_id = :current_user_id`. Ràng buộc `UNIQUE KEY uk_review_user_appointment (user_id, appointment_id)` ngăn chặn đánh giá trùng lặp hoặc đánh giá ảo khi chưa trải nghiệm dịch vụ.

### 6.5. Quy định Hủy Lịch Hẹn Trước 2 Giờ
Trên tầng nghiệp vụ Backend, logic hủy lịch hẹn được đối chiếu:
$$\text{TIMESTAMPTZ}(\text{appointment\_date} + \text{start\_time}) - \text{NOW()} \ge 2 \text{ hours}$$
Nếu khoảng cách thời gian nhỏ hơn 120 phút, hệ thống từ chối cập nhật trạng thái và yêu cầu khách liên hệ Hotline Spa trực tiếp.

---

## PHẦN 7 – CHIẾN LƯỢC INDEX VÀ TỐI ƯU HÓA TRUY VẤN

Để đảm bảo thời gian phản hồi máy chủ đạt tiêu chuẩn **NFR-PERF-001** (TTFB $< 500\text{ms}$), hệ thống đã thiết lập các chỉ mục tối ưu sau:

| Bảng Mục Tiêu | Tên Chỉ Mục (Index Name) | Các Cột Tham Gia (Columns) | Loại Index | Lý Do Tối Ưu Hóa & Truy Vấn Áp Dụng |
|---|---|---|:---:|---|
| `users` | `idx_users_email` | `email` | UNIQUE | Tối ưu hóa xác thực đăng nhập người dùng bằng Email (`SELECT * FROM users WHERE email = ?`). |
| `users` | `idx_users_role_id` | `role_id` | BTREE | Tối ưu hóa truy vấn lọc danh sách nhân viên hoặc danh sách khách hàng của Admin. |
| `products` | `idx_products_cat_status` | `category_id`, `status` | BTREE | Tối ưu hóa trang danh mục sản phẩm (`WHERE category_id = ? AND status = 'active'`). |
| `products` | `idx_products_price` | `price` | BTREE | Hỗ trợ lọc theo khoảng giá và sắp xếp giá tăng/giảm trên trang cửa hàng. |
| `products` | `idx_products_stock` | `stock_quantity` | BTREE | Phục vụ cảnh báo sản phẩm sắp hết hàng (`stock_quantity <= 5`) trên Admin Dashboard. |
| `orders` | `idx_orders_user_created` | `user_id`, `created_at` | BTREE | Tối ưu trang Lịch sử mua hàng của khách (`WHERE user_id = ? ORDER BY created_at DESC`). |
| `orders` | `idx_orders_status` | `status` | BTREE | Hỗ trợ Admin lọc đơn theo trạng thái (Chờ xác nhận, Đang giao, Đã giao). |
| `services` | `idx_services_cat_status` | `category_id`, `status` | BTREE | Tối ưu tải danh sách dịch vụ theo nhóm danh mục trị liệu. |
| `appointments` | `idx_appt_emp_date_time` | `employee_id`, `appointment_date`, `start_time`, `end_time` | BTREE | **Chỉ mục tối quan trọng:** Tăng tốc thuật toán kiểm tra xung đột trùng lịch hẹn của KTV. |
| `appointments` | `idx_appt_user_date` | `user_id`, `appointment_date` | BTREE | Tối ưu trang Quản lý lịch hẹn cá nhân của khách hàng. |
| `appointments` | `idx_appt_status_date` | `status`, `appointment_date` | BTREE | Tối ưu Dashboard hiển thị số cuộc hẹn trong ngày của Staff và Admin. |
| `employee_schedules` | `idx_sched_emp_day` | `employee_id`, `day_of_week`, `is_working` | BTREE | Tăng tốc độ kiểm tra ca trực khả dụng của nhân viên. |
| `employee_time_off` | `idx_timeoff_emp_dates` | `employee_id`, `start_date`, `end_date`, `status` | BTREE | Tăng tốc độ quét kiểm tra KTV có đang trong kỳ nghỉ phép hay không. |
| `voucher_usages` | `idx_vusage_user_voucher` | `user_id`, `voucher_id` | BTREE | Kiểm tra nhanh chóng xem khách hàng đã dùng voucher bao nhiêu lần. |
| `reviews` | `idx_reviews_prod_status` | `product_id`, `status` | BTREE | Tải danh sách đánh giá đã duyệt hiển thị trên trang Chi tiết sản phẩm. |
| `reviews` | `idx_reviews_srv_status` | `service_id`, `status` | BTREE | Tải danh sách đánh giá đã duyệt hiển thị trên trang Chi tiết dịch vụ. |
| `chatbot_messages` | `idx_cb_msg_conv_created` | `conversation_id`, `created_at` | BTREE | Tải lịch sử tin nhắn của một phiên chat theo trình tự thời gian tăng dần. |
| `notifications` | `idx_notif_user_unread` | `user_id`, `is_read` | BTREE | Đếm nhanh số lượng thông báo chưa đọc hiển thị lên Badge quả chuông của Header. |
| `activity_logs` | `idx_actlogs_module_rec` | `module`, `record_id`, `created_at` | BTREE | Tra cứu nhanh lịch sử thay đổi của một đơn hàng hoặc một lịch hẹn cụ thể. |

---

## PHẦN 8 – QUY TẮC TOÀN VẸN THAM CHIẾU (ON DELETE / ON UPDATE)

Hệ thống tuân thủ nghiêm ngặt nguyên tắc **Bảo toàn Dữ liệu Giao dịch Lịch sử**, phân loại rõ các hành vi của Khóa ngoại:

### 8.1. Các quan hệ sử dụng `ON DELETE RESTRICT` (Chặn xóa hoàn toàn)
Áp dụng cho các thực thể cha mà khi đã phát sinh dữ liệu giao dịch trong quá khứ thì **tuyệt đối không được phép xóa cứng khỏi Database**:
1. `roles` $\rightarrow$ `users`: Không được xóa một vai trò nếu vẫn còn tài khoản thuộc vai trò đó.
2. `users` $\rightarrow$ `orders`: Không được xóa tài khoản người dùng nếu người này đã từng phát sinh đơn hàng (bảo toàn sổ sách kế toán).
3. `users` $\rightarrow$ `appointments`: Không được xóa tài khoản người dùng nếu đã từng đặt lịch hẹn.
4. `employees` $\rightarrow$ `appointments`: Không được xóa hồ sơ Kỹ thuật viên nếu người này đã từng thực hiện các cuộc hẹn trong quá khứ (KTV nghỉ việc sẽ được đổi trạng thái `status = 'resigned'`).
5. `products` $\rightarrow$ `order_items`: Không được xóa sản phẩm nếu đã có khách mua sản phẩm đó (Sản phẩm ngừng kinh doanh sẽ chuyển sang `status = 'inactive'`).
6. `services` $\rightarrow$ `appointment_services`: Không được xóa dịch vụ spa nếu đã có khách đặt dịch vụ đó.
7. `categories` $\rightarrow$ `products`: Không được xóa danh mục nếu đang chứa sản phẩm trực thuộc.
8. `service_categories` $\rightarrow$ `services`: Không được xóa danh mục dịch vụ nếu đang chứa dịch vụ trực thuộc.

### 8.2. Các quan hệ sử dụng `ON DELETE CASCADE` (Xóa phụ thuộc cấp dưới)
Chỉ áp dụng cho các bảng dữ liệu phụ thuộc thuần túy (Weak Entities), không thể tồn tại độc lập nếu bản ghi cha bị xóa:
1. `products` $\rightarrow$ `product_images`: Khi xóa một sản phẩm thử nghiệm (chưa có đơn hàng), toàn bộ ảnh gallery liên quan sẽ tự động bị xóa theo.
2. `carts` $\rightarrow$ `cart_items`: Khi xóa giỏ hàng (hoặc user bị xóa), các món trong giỏ tự động dọn dẹp.
3. `employees` $\rightarrow$ `employee_schedules`: Khi xóa hồ sơ nhân viên thử nghiệm, cấu hình ca làm việc tự động xóa.
4. `employees` $\rightarrow$ `employee_services`: Kỹ năng được phân công tự động giải phóng.
5. `employees` $\rightarrow$ `employee_time_off`: Đơn nghỉ phép của KTV tự động xóa.
6. `chatbot_conversations` $\rightarrow$ `chatbot_messages`: Khi xóa một phiên trò chuyện, toàn bộ các tin nhắn trong phiên đó tự động bị xóa.
7. `users` $\rightarrow$ `notifications`: Khi xóa tài khoản người dùng, các thông báo nội bộ của người đó tự động xóa.

### 8.3. Các quan hệ sử dụng `ON DELETE SET NULL` (Hủy liên kết mềm)
Áp dụng cho các trường khóa ngoại tùy chọn (Optional Foreign Keys):
1. `orders.voucher_id`: Khi Admin xóa một chương trình voucher cũ, trường `voucher_id` trên đơn hàng được gán về `NULL`, nhưng trường `orders.voucher_code` và `orders.discount_amount` vẫn được giữ nguyên vẹn để bảo toàn giá trị thanh toán.
2. `appointments.voucher_id`: Tương tự voucher của đơn hàng.
3. `chatbot_conversations.user_id`: Nếu tài khoản khách hàng bị xóa, phiên trò chuyện AI vẫn được giữ lại phục vụ phân tích dữ liệu ẩn danh (`user_id = NULL`).
4. `activity_logs.user_id`: Nếu tài khoản Admin bị xóa, bản ghi nhật ký kiểm toán vẫn được lưu giữ vĩnh viễn (`user_id = NULL`) kèm thông tin văn bản trong `description`.

---

## PHẦN 9 – KIỂM TRA TÍNH NHẤT QUÁN & BẢNG ĐỐI CHIẾU NGUỒN

Để đảm bảo cơ sở dữ liệu đáp ứng 100% tài liệu yêu cầu và hỗ trợ hoàn hảo giao diện người dùng đã hoàn thành ở Phase 04, bảng đối chiếu chi tiết đã được lập:

| Nhóm Chức Năng | Đối Chiếu SRS (`01_REQUIREMENTS.md`) | Đối Chiếu Sitemap & Wireframe (`03_SITEMAP_WIREFRAME.md`) | Đối Chiếu Frontend Handover & Demo Data (`demo-data.js`) | Đánh Giá Tính Tương Thích & Hướng Xử Lý |
|---|---|---|---|---|
| **Tài khoản & Phân quyền** | Đáp ứng FR-AUTH-001 đến 005 (Đăng ký, Đăng nhập, Quản lý hồ sơ, RBAC 3 vai trò). | Khớp trang `login.html`, `register.html`, `profile.html` và phân quyền route Admin/Staff. | Bảng `users` và `roles` tương thích hoàn toàn cấu trúc tài khoản mẫu trong `demo-data.js`. | **100% Nhất quán.** Không tạo thêm bảng phân quyền phức tạp do hệ thống chỉ có 3 vai trò cố định. |
| **Sản phẩm & Tồn kho** | Đáp ứng FR-PROD-001 đến 003, FR-CART-001 đến 003, FR-ORD-001 đến 004. | Khớp trang `products.html`, `product-detail.html`, `cart.html`, `checkout.html`, `order-tracking.html`. | 10 sản phẩm mẫu (SKU `PRD-001` - `PRD-010`) ánh xạ hoàn hảo các trường: `sku`, `price`, `stock_quantity`, `ingredients`, `usage_instructions`. | **100% Nhất quán.** Đã bổ sung cờ `is_stock_deducted` để giải quyết triệt để rủi ro hoàn kho lặp. |
| **Dịch vụ & Đặt lịch** | Đáp ứng FR-SRV-001 đến 003, FR-BOOK-001 đến 006 (Buffer 15 phút, chọn KTV hoặc tự động, hủy trước 2h). | Khớp hoàn toàn Wizard 6 bước `booking.html`, chi tiết dịch vụ `service-detail.html`, lịch Staff `schedule.html`. | 6 dịch vụ mẫu (`SRV-001` - `SRV-006`) có quy trình 4 bước lưu dạng `JSON` trong cột `services.steps`. Bảng `appointment_services` hỗ trợ đặt nhiều dịch vụ trong 1 lượt. | **100% Nhất quán.** Đã xây dựng phương án khóa tuần tự KTV (`SELECT ... FOR UPDATE`) giải quyết rủi ro Concurrency. |
| **Voucher & Khuyến mãi** | Đáp ứng FR-VOU-001 đến 003 (Mã code, loại giảm, đơn tối thiểu, số lượt dùng). | Khớp trang quản trị `vouchers.html` và ô nhập mã giảm giá tại `cart.html`, `checkout.html`. | Các mã mẫu `LUMIERE20`, `WELCOME20`, `RELAX100K`, `GLOWSUMMER` tương thích hoàn toàn thuộc tính của bảng `vouchers`. | **100% Nhất quán.** Bảng `voucher_usages` đảm bảo kiểm soát chặt chẽ số lần dùng của từng cá nhân. |
| **Đánh giá & Xếp hạng** | Đáp ứng FR-REV-001 và 002 (Chỉ đánh giá khi đã nhận hàng hoặc hoàn tất dịch vụ). | Khớp trang quản trị `reviews.html` và khu vực đánh giá trên trang chi tiết sản phẩm/dịch vụ. | Hỗ trợ 2 khóa ngoại chứng thực: `order_item_id` (đơn hàng giao thành công) và `appointment_id` (lịch hẹn hoàn tất). | **100% Nhất quán.** Khóa duy nhất `uk_review_user_order_item` và `uk_review_user_appointment` chặn đứng đánh giá ảo. |
| **Trợ lý AI Gemini** | Đáp ứng FR-BOT-001 đến 003, Mục 4.1 - 4.3 (Lưu lịch sử, System prompt, Grounding DB). | Khớp widget Chatbot trên giao diện Customer và trang quản trị lịch sử chat `admin/chatbot.html`. | Bảng `chatbot_conversations` và `chatbot_messages` lưu đủ `session_token`, `user_id`, `sender_role`, `referenced_service_ids`. | **100% Nhất quán.** Tuyệt đối không lưu API Key trong DB; bảo vệ dữ liệu nhạy cảm theo đúng SRS. |
| **Audit Logs & Thông báo** | Đáp ứng FR-LOG-001, FR-NOTIF-001. | Khớp trang `admin/activity-logs.html` và Popover thông báo trên thanh Header Admin/Staff. | Bảng `activity_logs` lưu đủ `old_values`, `new_values` dạng JSON, `ip_address`, `user_agent`. Bảng `notifications` hỗ trợ đếm chưa đọc. | **100% Nhất quán.** Cung cấp đầy đủ bằng chứng kiểm toán cho Ban Quản lý Spa. |

---

### Ghi nhận các điểm lưu ý kỹ thuật cho Phase 06 (Database Implementation)
1. **Khởi tạo Dữ liệu mẫu (Data Seeding):** Toàn bộ dữ liệu mẫu Master từ `frontend/assets/js/demo-data.js` (10 sản phẩm, 6 dịch vụ, 6 nhân viên, 19 lịch hẹn, 15 đơn hàng, 4 vouchers) sẽ được chuyển đổi 1:1 thành tệp mã nguồn SQL Seeder `database/seed.sql` trong Phase 06.
2. **Khóa an toàn khi triển khai:** Tệp `schema.sql` sẽ sử dụng cú pháp chuẩn `DROP TABLE IF EXISTS ... CASCADE;` có sắp xếp thứ tự bảng phụ thuộc trước, bảng cha sau để không gặp lỗi ràng buộc khóa ngoại khi khởi tạo lại cơ sở dữ liệu.
3. **Môi trường XAMPP:** Toàn bộ kiểu dữ liệu và cú pháp đều tương thích 100% với phiên bản MariaDB 10.4+ / MySQL 8.0 đi kèm bộ cài XAMPP thông dụng hiện nay.

---

> **KẾT LUẬN:**  
> Tài liệu thiết kế cơ sở dữ liệu **`docs/05_DATABASE_DESIGN.md`** đã hoàn thiện toàn diện, chuẩn hóa 25 bảng dữ liệu, giải quyết triệt để các bài toán khó về xung đột lịch hẹn và kiểm soát kho hàng, đảm bảo tính kế thừa hoàn hảo từ các giai đoạn trước và sẵn sàng để lập trình tệp SQL trong Phase 06.
