# BÁO CÁO HOÀN THÀNH PROMPT 12 – SERVICE & SERVICE CATEGORY MANAGEMENT
## DỰ ÁN: HỆ THỐNG QUẢN LÝ DỊCH VỤ VÀ DANH MỤC DỊCH VỤ SPA | LUMIÈRE SPA

---

## 1. TỔNG QUAN MODULE

Module **Service & Service Category Management** được xây dựng và tích hợp vào hệ thống **LUMIÈRE SPA** nhằm cung cấp cho Ban Quản trị (Admin) năng lực quản lý toàn diện danh mục dịch vụ và các gói trị liệu Spa cao cấp theo kiến trúc **PHP thuần MVC + MySQL 8+ / PDO**.

Module kế thừa trực tiếp hạ tầng bảo mật, xác thực và phân quyền RBAC đã xây dựng từ các Prompt 07, 08, 09, 10, 11; đồng thời áp dụng nghiêm ngặt triết lý thiết kế **Luxury Wellness** (Cream `#FDFBF7`, Sage Green `#4A6B5D`, Charcoal `#2D312E`, Champagne Gold `#D4AF37`) đồng bộ 100% với Frontend nguyên bản.

### Các mục tiêu cốt lõi đã hoàn thành:
1. **Module A – Quản lý Danh mục Dịch vụ (Service Category Management):**
   - Xem danh sách danh mục kèm thống kê số lượng dịch vụ liên kết thời gian thực (`COUNT(services.id)`).
   - Thêm mới, chỉnh sửa thông tin danh mục, tự động sinh slug SEO tiếng Việt không dấu chuẩn hóa.
   - Bật/tắt trạng thái hiển thị (`active`/`inactive`) tức thì.
   - Cơ chế **Safe-Delete**: Chặn xóa cứng tuyệt đối nếu danh mục đang có dịch vụ liên kết, hướng dẫn người dùng chuyển sang `inactive` hoặc chuyển dịch vụ trước khi xóa.
2. **Module B – Quản lý Dịch vụ Spa Trị Liệu (Spa Service Management):**
   - Xem danh sách dịch vụ phân trang (Pagination), tìm kiếm đa năng theo Tên dịch vụ hoặc Mã dịch vụ (`service_code`).
   - Lọc đa tiêu chí: theo Danh mục, Trạng thái hoạt động, Khoảng giá, Khoảng thời lượng trị liệu.
   - Sắp xếp linh hoạt qua whitelist (`id-desc`, `price-asc`, `price-desc`, `duration-asc`, `duration-desc`, `name-asc`, `rating`, `popular`).
   - Thêm mới và Chỉnh sửa dịch vụ với đầy đủ các trường: Mã dịch vụ (tự sinh định dạng `SRV-XXX` nếu để trống), Tên, Slug, Thời lượng (phút), Giá niêm yết, Ảnh đại diện (Upload an toàn với giới hạn 5MB và whitelist định dạng ảnh), Mô tả chuyên sâu, Công dụng/Lợi ích, Chống chỉ định y khoa, Quy trình các bước trị liệu đa tầng (JSON Array).
   - Bật/tắt nhanh trạng thái hoạt động (`active`/`inactive`).
   - Xem trang chi tiết dịch vụ (Show View) chuẩn bố cục Luxury Wellness trực quan.
   - Cơ chế **Bảo vệ toàn vẹn lịch sử đặt hẹn (Snapshot Preservation & Auto Soft-Deactivate)**: Kiểm tra bảng `appointment_services`. Nếu dịch vụ đã từng có khách hàng đặt lịch trong quá khứ, hệ thống tự động từ chối xóa cứng và chuyển sang `inactive` (Tạm ngưng phục vụ), đảm bảo snapshot dữ liệu kế toán và lịch sử lịch hẹn không bao giờ bị đứt gãy. Chỉ xóa cứng khi dịch vụ chưa từng phát sinh bất kỳ lịch hẹn nào.

---

## 2. DANH SÁCH TẬP TIN TRIỂN KHAI VÀ CHỈNH SỬA

| STT | Tập tin | Phân loại | Mục đích & Trách nhiệm |
|:---:|:---|:---:|:---|
| 1 | `app/helpers/view_helper.php` | Helper (Modified) | Bổ sung hàm `service_image_url(?string $thumbnail)` và `format_duration(int $minutes)` |
| 2 | `app/models/ServiceCategory.php` | Model (New) | Truy vấn CSDL bảng `service_categories`: đếm dịch vụ liên kết, kiểm tra trùng tên/slug, CRUD, toggleStatus |
| 3 | `app/models/Service.php` | Model (New) | Truy vấn CSDL bảng `services`: phân trang, search đa trường, filter đa tầng, CRUD, `hasBookingHistory()`, toggleStatus |
| 4 | `app/services/ServiceCategoryService.php` | Service (New) | Xử lý nghiệp vụ danh mục: validation dữ liệu, chuẩn hóa slug, kiểm tra Safe-Delete khi xóa danh mục |
| 5 | `app/services/SpaService.php` | Service (New) | Xử lý nghiệp vụ dịch vụ: validation giá > 0, thời lượng > 0, tự sinh mã `SRV-XXX`, parse quy trình JSON, xử lý Safe-Delete & Auto Soft-Deactivate |
| 6 | `app/controllers/Admin/ServiceCategoryController.php` | Controller (New) | Điều hướng và tiếp nhận request quản lý danh mục dịch vụ của Admin |
| 7 | `app/controllers/Admin/ServiceController.php` | Controller (New) | Điều hướng và tiếp nhận request quản lý dịch vụ Spa, tiếp nhận file upload thumbnail |
| 8 | `app/views/layouts/admin.php` | Layout (Modified) | Bổ sung mục điều hướng `🗂️ Danh Mục Dịch Vụ` (`/admin/service-categories`) trên Sidebar Admin |
| 9 | `app/views/admin/service_categories/index.php` | View (New) | Giao diện danh sách danh mục dịch vụ, tìm kiếm, hiển thị badge số lượng dịch vụ và nút thao tác nhanh |
| 10 | `app/views/admin/service_categories/create.php` | View (New) | Form thêm mới danh mục dịch vụ chuẩn UI Luxury Wellness |
| 11 | `app/views/admin/service_categories/edit.php` | View (New) | Form cập nhật danh mục dịch vụ |
| 12 | `app/views/admin/services/index.php` | View (New) | Giao diện bảng danh sách dịch vụ Spa, bộ lọc kết hợp (search, category, status, sort), badge thời lượng và giá bán |
| 13 | `app/views/admin/services/create.php` | View (New) | Form thêm mới dịch vụ Spa với upload ảnh và hướng dẫn nhập quy trình trị liệu đa bước |
| 14 | `app/views/admin/services/edit.php` | View (New) | Form chỉnh sửa dịch vụ Spa, hiển thị preview ảnh cũ và cho phép thay thế |
| 15 | `app/views/admin/services/show.php` | View (New) | Trang chi tiết dịch vụ: hiển thị đầy đủ thông tin kỹ thuật, timeline quy trình các bước, chỉ định y khoa |
| 16 | `routes/web.php` | Route (Modified) | Đăng ký 14 tuyến đường quản trị dịch vụ và danh mục dịch vụ, bảo vệ bởi AuthMiddleware và RoleMiddleware('admin') |
| 17 | `scratch/test_service_management.php` | Test Suite (New) | Kịch bản kiểm thử tự động 25 ca kiểm thử bao phủ toàn bộ chức năng, nghiệp vụ và bảo mật của Prompt 12 |

---

## 3. CƠ SỞ DỮ LIỆU & QUAN HỆ TOÀN VẸN

Module khai thác và liên kết chặt chẽ giữa 3 bảng dữ liệu chính đã được định nghĩa chuẩn xác trong `database/schema.sql`:

```mermaid
erDiagram
    SERVICE_CATEGORIES ||--o{ SERVICES : "1 : N (ON DELETE RESTRICT)"
    SERVICES ||--o{ APPOINTMENT_SERVICES : "1 : N (ON DELETE RESTRICT)"
    
    SERVICE_CATEGORIES {
        int id PK
        string name "Tên danh mục"
        string slug UK "Đường dẫn SEO"
        string description "Mô tả ngắn"
        string image "Ảnh đại diện"
        int display_order "Thứ tự sắp xếp"
        enum status "active, inactive"
        datetime created_at
    }

    SERVICES {
        int id PK
        int category_id FK "Liên kết service_categories"
        string service_code UK "Mã dịch vụ (SRV-XXX)"
        string name "Tên dịch vụ spa"
        string slug UK "Đường dẫn SEO"
        int duration_minutes "Thời lượng trị liệu (> 0)"
        decimal price "Giá niêm yết (> 0)"
        string thumbnail "Đường dẫn ảnh đại diện"
        text description "Mô tả chi tiết liệu trình"
        json steps "Quy trình các bước trị liệu"
        text benefits "Công dụng & lợi ích"
        text contraindications "Chống chỉ định y khoa"
        decimal rating "Điểm đánh giá (0.00 - 5.00)"
        int review_count "Số lượt đánh giá"
        int bookings_count "Số lượt đã phục vụ"
        boolean is_featured "Dịch vụ nổi bật"
        enum status "active, inactive"
        datetime created_at
    }

    APPOINTMENT_SERVICES {
        int id PK
        int appointment_id FK
        int service_id FK "Liên kết services (Snapshot)"
        string service_name "Snapshot tên tại lúc đặt"
        int duration_minutes "Snapshot thời lượng"
        decimal price "Snapshot giá lúc đặt"
        int execution_order "Thứ tự thực hiện"
        datetime created_at
    }
```

### Các ràng buộc toàn vẹn dữ liệu được đảm bảo:
- **Foreign Key Restrict:** Khóa ngoại `fk_services_category_id` có ràng buộc `ON DELETE RESTRICT`. MySQL sẽ từ chối xóa danh mục nếu còn dịch vụ con. Tầng ứng dụng (`ServiceCategoryService`) chủ động kiểm tra `service_count > 0` trước khi gửi lệnh truy vấn để trả về thông báo nghiệp vụ thân thiện và hướng dẫn rõ ràng cho người dùng.
- **Snapshot Integrity:** Khóa ngoại `fk_appt_services_service_id` tham chiếu `services.id`. Bất kỳ dịch vụ nào đã phát sinh lịch hẹn đặt chỗ của khách hàng (`appointment_services`) đều không thể bị xóa cứng. Phương thức `SpaService::delete()` sử dụng `Service::hasBookingHistory()` để phát hiện và tự động chuyển `status = 'inactive'`, bảo toàn 100% dữ liệu lịch sử doanh thu và đối chiếu của Spa.

---

## 4. DANH SÁCH CÁC TUYẾN ĐƯỜNG (ROUTES)

Tất cả 14 tuyến đường quản trị đều được bảo vệ nghiêm ngặt bởi `AuthMiddleware` và `RoleMiddleware('admin')`:

| STT | Phương thức | URI Tuyến đường | Controller & Action | Mục đích |
|:---:|:---:|:---|:---|:---|
| 1 | `GET` | `/admin/service-categories` | `Admin\ServiceCategoryController@index` | Xem danh sách danh mục dịch vụ |
| 2 | `GET` | `/admin/service-categories/create` | `Admin\ServiceCategoryController@create` | Giao diện thêm mới danh mục dịch vụ |
| 3 | `POST` | `/admin/service-categories` | `Admin\ServiceCategoryController@store` | Lưu danh mục dịch vụ mới (CSRF Protected) |
| 4 | `GET` | `/admin/service-categories/{id}/edit` | `Admin\ServiceCategoryController@edit` | Giao diện chỉnh sửa danh mục dịch vụ |
| 5 | `POST` | `/admin/service-categories/{id}` | `Admin\ServiceCategoryController@update` | Cập nhật thông tin danh mục dịch vụ (CSRF Protected) |
| 6 | `POST` | `/admin/service-categories/{id}/toggle-status` | `Admin\ServiceCategoryController@toggleStatus` | Bật/tắt trạng thái danh mục (CSRF Protected) |
| 7 | `POST` | `/admin/service-categories/{id}/delete` | `Admin\ServiceCategoryController@delete` | Xóa danh mục dịch vụ (Safe-Delete, CSRF Protected) |
| 8 | `GET` | `/admin/services` | `Admin\ServiceController@index` | Xem danh sách dịch vụ Spa (Search, Filter, Sort, Pagination) |
| 9 | `GET` | `/admin/services/create` | `Admin\ServiceController@create` | Giao diện thêm mới dịch vụ Spa |
| 10 | `POST` | `/admin/services` | `Admin\ServiceController@store` | Lưu dịch vụ Spa mới kèm upload ảnh (CSRF Protected) |
| 11 | `GET` | `/admin/services/{id}` | `Admin\ServiceController@detail` | Trang chi tiết dịch vụ Spa (Show View) |
| 12 | `GET` | `/admin/services/{id}/edit` | `Admin\ServiceController@edit` | Giao diện chỉnh sửa thông tin dịch vụ Spa |
| 13 | `POST` | `/admin/services/{id}` | `Admin\ServiceController@update` | Cập nhật dịch vụ Spa (CSRF Protected) |
| 14 | `POST` | `/admin/services/{id}/toggle-status` | `Admin\ServiceController@toggleStatus` | Bật/tắt trạng thái hoạt động dịch vụ (CSRF Protected) |
| 15 | `POST` | `/admin/services/{id}/delete` | `Admin\ServiceController@delete` | Xóa dịch vụ Spa (Safe-Delete & Auto Deactivate, CSRF Protected) |

---

## 5. CÁC QUY TẮC NGHIỆP VỤ ĐÃ HIỆN THỰC

### 5.1. Quản lý Danh mục Dịch vụ (Service Category)
1. **Kiểm tra dữ liệu đầu vào:**
   - Tên danh mục bắt buộc nhập (không được chứa toàn khoảng trắng).
   - Tên danh mục không được trùng lặp với danh mục khác trong hệ thống (kiểm tra case-insensitive).
   - Tự động sinh `slug` chuẩn hóa từ tên danh mục. Nếu phát hiện trùng slug, tự động thêm hậu tố số ngẫu nhiên (ví dụ: `-1`, `-2`).
   - Thứ tự hiển thị (`display_order`) phải là số nguyên dương hoặc 0.
2. **Safe-Delete danh mục:**
   - Kiểm tra `COUNT(services.id)` liên kết với danh mục.
   - Nếu `service_count > 0`: Từ chối xóa, thông báo cảnh báo rõ ràng nêu đích danh số lượng dịch vụ đang phụ thuộc, đề xuất chuyển sang trạng thái `inactive` (Tạm ẩn).
   - Nếu `service_count === 0`: Cho phép xóa vĩnh viễn khỏi CSDL.

### 5.2. Quản lý Dịch vụ Spa Trị Liệu (Spa Service)
1. **Kiểm tra dữ liệu đầu vào:**
   - Tên dịch vụ: bắt buộc nhập, độ dài tối đa 255 ký tự.
   - Danh mục: bắt buộc chọn danh mục hợp lệ đang tồn tại trong bảng `service_categories`.
   - Mã dịch vụ (`service_code`): Nếu để trống, hệ thống tự động sinh mã định dạng `SRV-` theo chuỗi ngẫu nhiên chữ hoa; nếu nhập thủ công, kiểm tra tính duy nhất (Unique) trên toàn hệ thống.
   - Giá dịch vụ (`price`): Phải là số dương lớn hơn 0 (`> 0`). Hệ thống không cho phép nhập giá âm hoặc bằng 0.
   - Thời lượng (`duration_minutes`): Phải là số nguyên dương lớn hơn 0 (`> 0` phút).
   - Ảnh đại diện (`thumbnail`): Bắt buộc khi tạo mới. Hỗ trợ tải lên tệp ảnh từ máy tính hoặc giữ nguyên ảnh đã có khi cập nhật.
2. **Xử lý cấu trúc quy trình các bước trị liệu (Steps JSON Parser):**
   - Admin có thể nhập quy trình trị liệu dưới dạng văn bản đơn giản (mỗi dòng một bước theo cú pháp: `Tên bước | Mô tả chi tiết`).
   - `SpaService::parseStepsInput()` tự động chuẩn hóa và lưu trữ thành mảng JSON chuẩn:
     ```json
     [
       {"step": 1, "title": "Thăm khám & Khởi động", "desc": "Kỹ thuật viên kiểm tra vùng cơ đau mỏi..."},
       {"step": 2, "title": "Trị liệu chuyên sâu", "desc": "Áp dụng kỹ thuật massage đá nóng..."}
     ]
     ```
   - Khi hiển thị, View tự động giải mã và kết xuất thành giao diện Timeline các bước trực quan.
3. **Safe-Delete & Bảo toàn Snapshot Lịch sử Đặt hẹn:**
   - Khi Admin kích hoạt yêu cầu xóa dịch vụ:
     - Hệ thống truy vấn bảng `appointment_services` để kiểm tra sự tồn tại của `service_id`.
     - **Trường hợp đã có lịch sử đặt hẹn:** Hệ thống **tuyệt đối không xóa bản ghi khỏi MySQL**, mà tự động cập nhật `status = 'inactive'` (Tạm ngưng phục vụ), đồng thời thông báo cho Admin rằng dịch vụ đã được bảo toàn để phục vụ đối soát kế toán và hiển thị lịch sử cho khách hàng.
     - **Trường hợp chưa từng phát sinh lịch hẹn:** Hệ thống thực hiện xóa cứng (Hard Delete) bản ghi khỏi CSDL một cách an toàn.

---

## 6. KIẾN TRÚC BẢO MẬT & CHỐNG TẤN CÔNG

| Nguy cơ bảo mật | Biện pháp phòng vệ triển khai trong Module |
|:---|:---|
| **Truy cập trái phép (Authentication)** | Mọi route Admin đều đi qua `AuthMiddleware`. Khách vãng lai (Guest) truy cập sẽ bị chuyển hướng đến `/login` kèm lưu trữ `intended_url`. |
| **Leo thang đặc quyền (Authorization - RBAC)** | `RoleMiddleware('admin')` kiểm tra vai trò người dùng trong phiên làm việc. Mọi yêu cầu từ tài khoản `customer` hoặc `staff` đều bị chặn đứng với mã phản hồi HTTP `403 Forbidden`. |
| **Tấn công Cross-Site Request Forgery (CSRF)** | 100% các request thay đổi trạng thái (`POST`) đều yêu cầu `csrf_field()`. Token được kiểm tra bằng hàm an toàn chống timing attack `verify_csrf_token()` (`hash_equals`). |
| **Tấn công Cross-Site Scripting (XSS)** | Toàn bộ dữ liệu hiển thị trên các View (tên, mô tả, chỉ định y khoa, quy trình) đều được xử lý qua helper `e()` sử dụng `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`. |
| **Tấn công tải lên mã độc (Malicious File Upload)** | `FileUploader` áp dụng nguyên tắc kiểm tra an toàn đa tầng: kiểm tra dung lượng tối đa 5MB, kiểm tra phần mở rộng tệp (`jpg`, `jpeg`, `png`, `webp`), kiểm tra MIME Type thực tế từ nội dung tệp bằng `finfo` (chặn tệp PHP/Shell đổi đuôi thành .jpg). Thư mục lưu trữ `public/uploads/` được bảo vệ bằng tệp cấu hình `.htaccess` vô hiệu hóa hoàn toàn việc thực thi mã script. |
| **Tấn công SQL Injection** | 100% các câu lệnh truy vấn trong `ServiceCategory` và `Service` đều sử dụng Prepared Statements của PDO với tham số được bind nghiêm ngặt. |

---

## 7. KẾT QUẢ KIỂM THỬ TOÀN DIỆN (AUTOMATED TEST SUITE)

Kịch bản kiểm thử tự động độc lập [`scratch/test_service_management.php`](file:///l:/CS403\WebSpa/scratch/test_service_management.php) bao gồm 25 ca kiểm thử thực tế được thực thi trên môi trường local PHP 8.1.25 / MySQL 8+ (MariaDB 10.4.32):

| Mã Test | Nội dung kiểm thử | Kết quả | Chi tiết kết quả kiểm tra |
|:---:|:---|:---:|:---|
| **CAT-01** | Admin xem danh sách danh mục dịch vụ kèm số lượng dịch vụ liên kết | **PASS** | Lấy thành công 4 danh mục. Danh mục đầu tiên có 3 dịch vụ liên kết. |
| **CAT-02** | Admin thêm mới danh mục dịch vụ hợp lệ | **PASS** | Tạo thành công danh mục mới kèm slug SEO chuẩn hóa. |
| **CAT-03** | Thêm danh mục dịch vụ trùng tên (Bị từ chối) | **PASS** | Hệ thống phát hiện trùng tên và báo lỗi chính xác. |
| **CAT-04** | Thêm danh mục dịch vụ với tên để trống (Bị từ chối) | **PASS** | Bắt lỗi tên bắt buộc nhập. |
| **CAT-05** | Admin chỉnh sửa danh mục dịch vụ | **PASS** | Cập nhật thành công tên mới và thứ tự hiển thị (`display_order`). |
| **CAT-06** | Bật/Tắt trạng thái danh mục dịch vụ (`active` -> `inactive`) | **PASS** | Danh mục chuyển trạng thái sang `inactive` tức thì. |
| **CAT-07** | Safe-Delete: Xóa danh mục đang có dịch vụ liên kết (Bị chặn) | **PASS** | Hệ thống từ chối xóa, bảo toàn dữ liệu và trả về thông điệp hướng dẫn rõ ràng. |
| **CAT-08** | Safe-Delete: Xóa danh mục rỗng không có dịch vụ liên kết | **PASS** | Đã xóa vĩnh viễn danh mục khỏi CSDL thành công. |
| **SRV-01** | Admin xem danh sách dịch vụ Spa kèm phân trang & sắp xếp | **PASS** | Lấy danh sách thành công, ghi nhận tổng cộng 8 dịch vụ chuẩn bị sẵn. |
| **SRV-02** | Admin thêm dịch vụ Spa hợp lệ đầy đủ các trường | **PASS** | Tạo thành công dịch vụ mới với mã `SRV-TEST-...`, giá niêm yết 750.000 đ. |
| **SRV-03** | Thêm dịch vụ với giá bán bằng 0 hoặc âm (Bị từ chối) | **PASS** | Bắt lỗi giá bán phải lớn hơn 0 (> 0). |
| **SRV-04** | Thêm dịch vụ với thời lượng bằng 0 hoặc âm (Bị từ chối) | **PASS** | Bắt lỗi thời lượng phải lớn hơn 0 (> 0 phút). |
| **SRV-05** | Thêm dịch vụ chọn danh mục không tồn tại (Bị từ chối) | **PASS** | Bắt lỗi danh mục không hợp lệ trong hệ thống. |
| **SRV-06** | Thêm dịch vụ trùng mã dịch vụ (`service_code`) (Bị từ chối) | **PASS** | Bắt lỗi trùng mã dịch vụ duy nhất. |
| **SRV-07** | Tìm kiếm dịch vụ theo từ khóa tiếng Việt có dấu | **PASS** | Tìm thấy chính xác dịch vụ khớp với từ khóa 'Đá Nóng'. |
| **SRV-08** | Lọc dịch vụ theo danh mục | **PASS** | Lọc thành công 4 dịch vụ thuộc Danh mục ID #1. |
| **SRV-09** | Bật/Tắt trạng thái hoạt động dịch vụ (`active` -> `inactive`) | **PASS** | Dịch vụ chuyển trạng thái sang `inactive` tức thì. |
| **SRV-10** | Admin chỉnh sửa dịch vụ Spa (Thời lượng, giá bán, tên mới) | **PASS** | Cập nhật tên mới, thời lượng 75 phút, giá mới 890.000 đ thành công. |
| **SRV-11** | Safe-Delete: Bảo vệ dịch vụ đã có lịch sử đặt hẹn (Auto Inactive) | **PASS** | Dịch vụ không bị xóa cứng mà tự động chuyển sang `inactive` để bảo toàn snapshot kế toán. |
| **SRV-12** | Safe-Delete: Xóa vĩnh viễn dịch vụ chưa từng phát sinh lịch hẹn | **PASS** | Đã xóa hoàn toàn bản ghi khỏi CSDL khi không có lịch hẹn liên kết. |
| **SEC-01** | Phân quyền: Khách hàng (Customer) truy cập `/admin/services` | **PASS** | `RoleMiddleware` chặn Customer và kích hoạt mã lỗi 403 Forbidden. |
| **SEC-02** | Phân quyền: Nhân viên (Staff) truy cập `/admin/services` | **PASS** | `RoleMiddleware` chặn Staff truy cập module chỉnh sửa dịch vụ của Admin (403 Forbidden). |
| **SEC-03** | Bảo mật CSRF Token trên các POST endpoint | **PASS** | `verify_csrf_token()` từ chối token giả mạo bằng `hash_equals`. |
| **SEC-04** | Chặn tải lên tệp tin mã độc thực thi (PHP/Shell/Script) | **PASS** | Hệ thống phát hiện định dạng cấm và chặn tải lên qua xác thực MIME type bằng `finfo`. |
| **SEC-05** | XSS Output Escaping (Ký tự HTML độc hại không bị thực thi) | **PASS** | Dữ liệu độc hại được escape an toàn thành thực thể HTML qua hàm `e()`. |

**TỔNG KẾT KIỂM THỬ PROMPT 12:** **25/25 CA KIỂM THỬ ĐẠT (100% PASS)**

---

## 8. KẾT QUẢ KIỂM THỬ HỒI QUY TOÀN BỘ DỰ ÁN (REGRESSION TESTS)

Tất cả các bộ kiểm thử tự động của các module đã hoàn thành trước đó đều được chạy lại để kiểm tra mức độ ảnh hưởng và tính tương thích chéo:

1. **Prompt 07 (PHP MVC Foundation):** `scratch/test_mvc.php` -> **4/4 PASS (100%)**
2. **Prompt 08 (Auth & Authorization):** `scratch/test_auth.php` -> **15/15 PASS (100%)**
3. **Prompt 09 (Product & Category Management):** `scratch/test_product_category.php` -> **26/26 PASS (100%)**
4. **Prompt 10 (Shopping, Cart & Order Management):** `scratch/test_shopping_order.php` -> **38/38 PASS (100%)**
5. **Prompt 11 (Payment Management & Reconciliation):** `scratch/test_payment_management.php` -> **24/24 PASS (100%)**
6. **Prompt 12 (Service & Service Category Management):** `scratch/test_service_management.php` -> **25/25 PASS (100%)**

**TỔNG CỘNG HỆ THỐNG:** **132/132 CA KIỂM THỬ TỰ ĐỘNG ĐẠT 100% (ZERO REGRESSION)**

---

## 9. HƯỚNG DẪN DÀNH CHO ADMIN (WALKTHROUGH)

### 9.1. Quản lý Danh mục Dịch vụ (`/admin/service-categories`)
1. Đăng nhập tài khoản Quản trị viên:
   - Email: `admin@lumiere.test`
   - Mật khẩu: `Lumiere@2026`
2. Truy cập Sidebar bên trái: Nhấp chọn mục **"🗂️ Danh Mục Dịch Vụ"**.
3. Xem danh sách danh mục: Cột "Số dịch vụ" hiển thị số lượng dịch vụ thực tế thuộc từng danh mục.
4. Thêm danh mục: Nhấp nút **"+ Thêm Danh Mục"**, điền tên danh mục, mô tả, thứ tự hiển thị và nhấn "Lưu Danh Mục".
5. Xóa danh mục:
   - Nếu danh mục đang có dịch vụ: Nút Xóa sẽ kích hoạt thông báo cảnh báo và từ chối xóa để bảo toàn dữ liệu.
   - Admin có thể bấm nút toggle để ẩn danh mục (`Tạm ẩn`), dịch vụ sẽ không hiển thị trên trang chủ cho khách đặt lịch.

### 9.2. Quản lý Dịch vụ Spa (`/admin/services`)
1. Truy cập mục **"💆 Dịch Vụ Spa"** trên Sidebar Admin.
2. Tìm kiếm và lọc dịch vụ:
   - Nhập từ khóa tên dịch vụ (ví dụ: `Đá Nóng`) hoặc mã dịch vụ (ví dụ: `SRV-001`).
   - Lọc theo Danh mục hoặc Trạng thái (Đang hoạt động / Tạm ngưng).
   - Sắp xếp theo Giá tăng dần/giảm dần, Thời lượng trị liệu hoặc Độ phổ biến.
3. Thêm mới dịch vụ:
   - Nhấp nút **"+ Thêm Dịch Vụ Mới"**.
   - Nhập Tên, chọn Danh mục, nhập Thời lượng (phút) và Giá dịch vụ (> 0).
   - Tải lên ảnh đại diện liệu trình (JPG/PNG/WEBP < 5MB).
   - Nhập Quy trình các bước trị liệu theo cú pháp `Tên bước | Mô tả` (mỗi bước trên một dòng).
   - Nhập Công dụng và Chống chỉ định y khoa.
   - Nhấn **"Lưu Dịch Vụ"**.
4. Xem chi tiết: Nhấp vào icon con mắt (👁️) hoặc tên dịch vụ để mở trang Show View xem bố cục đầy đủ của liệu trình.
5. Xóa an toàn: Nhấp nút Xóa. Nếu dịch vụ đã từng có khách hàng đặt lịch trong quá khứ, hệ thống sẽ tự động chuyển sang trạng thái "Tạm ngưng phục vụ" (Inactive) và thông báo lý do bảo toàn lịch sử rõ ràng.

---

## 10. GIỚI HẠN HIỆN TẠI & PHẠM VI TIẾP THEO

- **Nằm trong phạm vi đã hoàn thành của Prompt 12:** Toàn bộ backend quản lý danh mục và dịch vụ Spa dành cho Admin, upload ảnh dịch vụ, validation, search/filter/sort, phân trang, Safe-Delete bảo vệ snapshot lịch sử đặt hẹn.
- **Ngoài phạm vi của Prompt 12 (sẽ triển khai ở các Prompt tiếp theo theo đúng lộ trình SRS):**
  - Prompt 13: Giao diện đặt hẹn dịch vụ Spa phía Khách hàng (Customer Booking Flow), chọn Kỹ thuật viên, chọn ngày giờ khả dụng, áp dụng Voucher giảm giá cho lịch hẹn.
  - Prompt 14: Phân hệ Nhân viên Kỹ thuật viên (Staff Interface), xem lịch phục vụ cá nhân, chấm công, cập nhật trạng thái buổi hẹn.
  - Prompt 15+: Tích hợp Chatbot AI Gemini tư vấn liệu trình Spa tự động dựa trên hồ sơ khách hàng.

---

> **XÁC NHẬN:** Module Prompt 12 đã được hoàn thiện 100% đúng chuẩn kỹ thuật, đáp ứng toàn bộ tiêu chí trong tài liệu yêu cầu SRS và UI/UX Design System của LUMIÈRE SPA. Hệ thống đã dừng lại đúng phạm vi cam kết và sẵn sàng cho Prompt 13.
