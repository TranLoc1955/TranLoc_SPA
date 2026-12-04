# BÁO CÁO HOÀN THÀNH PROMPT 13 – EMPLOYEE & SCHEDULE MANAGEMENT
## DỰ ÁN: HỆ THỐNG QUẢN LÝ NHÂN SỰ, CHUYÊN MÔN, LỊCH LÀM VIỆC VÀ NGÀY NGHỈ | LUMIÈRE SPA

---

## 1. TỔNG QUAN MODULE

Module **Employee & Schedule Management** được xây dựng và tích hợp vào hệ sinh thái **LUMIÈRE SPA** nhằm cung cấp cho Ban Quản trị (Admin) năng lực quản lý toàn diện đội ngũ kỹ thuật viên (KTV), kỹ năng chuyên môn dịch vụ, ma trận phân ca làm việc 7 ngày trong tuần và quy trình phê duyệt ngày nghỉ phép theo kiến trúc chuẩn **PHP thuần MVC + MySQL 8+ / PDO**.

Module kế thừa toàn bộ hạ tầng xác thực và phân quyền RBAC đa tầng (`AuthMiddleware`, `RoleMiddleware('admin')`, CSRF Token Protection), đồng bộ 100% với hệ thống nhận diện thương hiệu **Luxury Wellness** (Cream `#FDFBF7`, Sage Green `#4A6B5D`, Charcoal `#2D312E`, Champagne Gold `#D4AF37`) đã hoàn thành ở các giai đoạn trước.

### Các mục tiêu cốt lõi đã hoàn thành:
1. **Module 1 – Quản lý Nhân sự & Hồ sơ KTV (Employee Management):**
   - Xem danh sách nhân viên phân trang, tìm kiếm đa năng (Tên, Mã KTV, SĐT, Email, Chức vụ).
   - Lọc đa chiều: theo Trạng thái làm việc (`active`, `on_leave`, `resigned`), theo Dịch vụ chuyên môn đảm nhận, sắp xếp đa dạng.
   - Thêm mới nhân viên: tự động cấp tài khoản đăng nhập bảng `users` với vai trò `staff` (mật khẩu băm an toàn qua `password_hash`), tự động sinh mã KTV (`EMP-XXX`), khởi tạo lịch tuần 7 ngày mặc định.
   - Chỉnh sửa hồ sơ, hỗ trợ tải lên ảnh đại diện chân dung an toàn qua `FileUploader('avatars', 5)`.
   - Xem chi tiết hồ sơ nhân viên (Show View) tổng hợp: thông tin cá nhân, danh mục dịch vụ đảm nhận, lịch tuần và lịch sử ngày nghỉ.
   - Bật/tắt nhanh trạng thái làm việc (`active` <-> `on_leave`).
   - Cơ chế **Safe-Delete & Bảo toàn dữ liệu lịch sử**: Tuyệt đối không xóa cứng nhân viên đã có lịch sử phục vụ cuộc hẹn trong bảng `appointments`; hệ thống tự động chuyển sang trạng thái `resigned` (Đã thôi việc) và khóa tài khoản `users.status = 'inactive'`. Chỉ cho phép xóa cứng khi nhân viên chưa từng phát sinh bất kỳ cuộc hẹn nào.
2. **Module 2 – Phân công Chuyên môn Dịch vụ (Employee Service Assignment):**
   - Khai thác bảng trung gian `employee_services` với ràng buộc duy nhất `(employee_id, service_id)`.
   - Xem danh sách dịch vụ KTV đang đảm nhận.
   - Giao diện phân công dịch vụ theo danh mục trực quan với tính năng Chọn tất cả / Bỏ chọn tất cả.
   - Tự động lọc trùng lặp ID dịch vụ, chống tạo bản ghi rác.
   - Chặn phân công dịch vụ cho nhân viên đã thôi việc (`resigned`).
   - Thực thi lưu phân công trong Database Transaction an toàn; việc gỡ phân công không làm mất mát lịch sử cuộc hẹn cũ.
   - Hỗ trợ hàm tra cứu ngược: Lấy danh sách KTV đủ tiêu chuẩn thực hiện một dịch vụ (`getEmployeesByService`).
3. **Module 3 – Quản lý Lịch Làm Việc Tuần (Employee Schedule Management):**
   - Khai thác bảng `employee_schedules` với ràng buộc duy nhất `(employee_id, day_of_week)`.
   - Bảng ma trận phân ca tuần toàn Spa (Weekly Shift Matrix Grid) trực quan 7 ngày (Thứ Hai &rarr; Chủ Nhật).
   - Thiết lập khung giờ làm việc theo từng ngày (Giờ bắt đầu, Giờ kết thúc, Bật/tắt làm việc).
   - Kiểm tra nghiệp vụ chặt chẽ: `end_time` bắt buộc phải sau `start_time`.
   - Tính năng "Đổi ca nhanh" (Quick Shift Modal) hỗ trợ các preset ca trực phổ biến (Ca Sáng, Ca Chiều, Cả Ngày Sớm, Cả Ngày Muộn, Nghỉ Tuần, Tự chọn giờ).
4. **Module 4 – Quản lý Ngày Nghỉ Phép & Cảnh Báo Xung Đột (Employee Time Off):**
   - Khai thác bảng `employee_time_off` kèm liên kết người phê duyệt (`approved_by`).
   - Xem danh sách ngày nghỉ với bộ lọc theo KTV, theo trạng thái (`approved`, `pending`, `rejected`), và theo khoảng thời gian.
   - Đăng ký ngày nghỉ mới với kiểm tra ngày: `end_date >= start_date`.
   - Chặn đăng ký khoảng ngày nghỉ bị trùng lặp với đơn nghỉ khác của cùng nhân viên.
   - **Tính năng Cảnh báo Xung đột Lịch hẹn đã xác nhận (Appointment Conflict Detection)**: Tự động quét bảng `appointments`; nếu KTV có lịch hẹn đã xác nhận trùng vào khoảng ngày nghỉ, hệ thống vẫn lưu đơn nhưng **phát tín hiệu cảnh báo màu vàng nổi bật** nêu rõ số lượng cuộc hẹn bị ảnh hưởng để Admin chủ động vào phân hệ Lịch hẹn điều phối KTV khác thay thế, không tự ý hủy lịch của khách hàng.
   - Phê duyệt / Từ chối / Hủy đơn ngày nghỉ.

---

## 2. DANH SÁCH TẬP TIN TRIỂN KHAI VÀ CHỈNH SỬA

| STT | Tập tin | Phân loại | Mục đích & Trách nhiệm |
|:---:|:---|:---:|:---|
| 1 | `app/helpers/view_helper.php` | Helper (Modified) | Bổ sung `employee_avatar_url()`, `day_of_week_label()`, `employee_status_badge()`, `time_off_status_badge()`, `format_time_hi()` |
| 2 | `app/models/User.php` | Model (Modified) | Bổ sung `phoneExists()`, `createUser()`, `updateUser()`, `updateStatus()`, `deleteUser()` phục vụ tài khoản Staff |
| 3 | `app/models/Employee.php` | Model (New) | Quản lý bảng `employees` JOIN `users`: phân trang, search đa trường, filter đa tầng, `hasAppointments()`, CRUD |
| 4 | `app/models/EmployeeService.php` | Model (New) | Quản lý bảng `employee_services`: lấy dịch vụ theo KTV, gán dịch vụ (Transaction), tra cứu KTV theo dịch vụ |
| 5 | `app/models/EmployeeSchedule.php` | Model (New) | Quản lý bảng `employee_schedules`: cấu hình ca 7 ngày, `getAllWeeklyMatrix()` xuất ma trận tuần toàn Spa |
| 6 | `app/models/EmployeeTimeOff.php` | Model (New) | Quản lý bảng `employee_time_off`: lọc đơn nghỉ, kiểm tra trùng lặp khoảng ngày, phát hiện xung đột lịch hẹn |
| 7 | `app/services/EmployeeService.php` | Service (New) | Xử lý nghiệp vụ nhân sự: validate dữ liệu, tự sinh mã `EMP-XXX`, cấp tài khoản `users`, upload avatar, Safe-Delete |
| 8 | `app/services/ScheduleService.php` | Service (New) | Xử lý nghiệp vụ lịch ca tuần: validate `end_time > start_time`, lưu lịch tuần, cập nhật ca trực nhanh |
| 9 | `app/services/TimeOffService.php` | Service (New) | Xử lý nghiệp vụ ngày nghỉ: validate ngày, kiểm tra trùng lặp, cảnh báo xung đột lịch hẹn đã xác nhận |
| 10 | `app/controllers/Admin/EmployeeController.php` | Controller (New) | Điều hướng quản lý nhân sự: danh sách, thêm, sửa, chi tiết, đổi trạng thái, xóa an toàn, phân công dịch vụ |
| 11 | `app/controllers/Admin/EmployeeScheduleController.php` | Controller (New) | Điều hướng quản lý phân ca tuần: xem ma trận tuần, sửa lịch 7 ngày, đổi ca trực nhanh |
| 12 | `app/controllers/Admin/EmployeeTimeOffController.php` | Controller (New) | Điều hướng quản lý ngày nghỉ phép: danh sách, tạo đơn, sửa đơn, hủy đơn kèm cảnh báo |
| 13 | `app/views/layouts/admin.php` | Layout (Modified) | Bổ sung nhóm điều hướng "Quản lý nhân sự" (Đội Ngũ KTV, Phân Ca Làm Việc, Quản Lý Ngày Nghỉ) |
| 14 | `app/views/admin/employees/index.php` | View (New) | Giao diện bảng danh sách nhân viên, thanh tìm kiếm, bộ lọc trạng thái, lọc chuyên môn, phân trang |
| 15 | `app/views/admin/employees/create.php` | View (New) | Form tạo mới nhân sự: thông tin cá nhân, tài khoản Staff, chuyên môn, upload ảnh, chọn dịch vụ ban đầu |
| 16 | `app/views/admin/employees/edit.php` | View (New) | Form chỉnh sửa hồ sơ nhân sự, đổi mật khẩu, cập nhật chức vụ và phân công chuyên môn |
| 17 | `app/views/admin/employees/show.php` | View (New) | Hồ sơ chi tiết nhân viên: thẻ tóm tắt, danh sách dịch vụ đảm nhận, lịch tuần 7 ngày, lịch sử nghỉ phép |
| 18 | `app/views/admin/employees/services.php` | View (New) | Giao diện phân công chuyên môn dịch vụ theo nhóm danh mục kèm nút Chọn/Bỏ chọn tất cả |
| 19 | `app/views/admin/employee_schedules/index.php` | View (New) | Bảng ma trận phân ca làm việc tuần toàn Spa kèm Modal Đổi ca trực nhanh |
| 20 | `app/views/admin/employee_schedules/edit.php` | View (New) | Form cấu hình lịch làm việc 7 ngày chi tiết của từng nhân viên |
| 21 | `app/views/admin/employee_time_off/index.php` | View (New) | Bảng danh sách ngày nghỉ phép kèm bộ lọc theo KTV, trạng thái và khoảng thời gian |
| 22 | `app/views/admin/employee_time_off/create.php` | View (New) | Form đăng ký ngày nghỉ phép mới kèm thông điệp lưu ý kiểm tra xung đột lịch hẹn |
| 23 | `app/views/admin/employee_time_off/edit.php` | View (New) | Form chỉnh sửa ngày nghỉ phép và cập nhật trạng thái phê duyệt |
| 24 | `routes/web.php` | Route (Modified) | Đăng ký toàn bộ 25 routes quản lý nhân sự, lịch làm việc và ngày nghỉ, bảo vệ bởi RoleMiddleware('admin') |
| 25 | `scratch/test_employee_schedule.php` | Test Suite (New) | Kịch bản kiểm thử tự động 26 ca kiểm thử bao phủ toàn bộ nghiệp vụ Prompt 13 |

---

## 3. CƠ SỞ DỮ LIỆU & QUAN HỆ TOÀN VẸN

Module khai thác và liên kết chặt chẽ giữa 6 bảng dữ liệu đã được định nghĩa chuẩn xác trong `database/schema.sql`:

```mermaid
erDiagram
    USERS ||--|| EMPLOYEES : "1 : 1 (user_id UK)"
    EMPLOYEES ||--o{ EMPLOYEE_SERVICES : "1 : N (CASCADE)"
    SERVICES ||--o{ EMPLOYEE_SERVICES : "1 : N (CASCADE)"
    EMPLOYEES ||--o{ EMPLOYEE_SCHEDULES : "1 : 7 (CASCADE, UK emp_day)"
    EMPLOYEES ||--o{ EMPLOYEE_TIME_OFF : "1 : N (CASCADE)"
    USERS ||--o{ EMPLOYEE_TIME_OFF : "1 : N (approved_by)"
    EMPLOYEES ||--o{ APPOINTMENTS : "1 : N (RESTRICT)"

    EMPLOYEES {
        int id PK
        int user_id FK "Liên kết users.id (UNIQUE)"
        string employee_code UK "Mã nhân viên (EMP-XXX)"
        string title "Chức vụ / Chuyên môn"
        text bio "Tiểu sử & thế mạnh"
        int experience_years "Số năm kinh nghiệm"
        decimal rating "Đánh giá TB (0.00 - 5.00)"
        int review_count "Số lượt đánh giá"
        enum status "active, on_leave, resigned"
        datetime created_at
    }

    EMPLOYEE_SERVICES {
        int id PK
        int employee_id FK
        int service_id FK
        datetime created_at
    }

    EMPLOYEE_SCHEDULES {
        int id PK
        int employee_id FK
        int day_of_week "1: Thứ Hai -> 7: Chủ Nhật (UK emp_day)"
        time start_time "Giờ bắt đầu ca"
        time end_time "Giờ kết thúc ca"
        boolean is_working "Trạng thái làm việc"
        datetime created_at
    }

    EMPLOYEE_TIME_OFF {
        int id PK
        int employee_id FK
        date start_date "Ngày bắt đầu nghỉ"
        date end_date "Ngày kết thúc nghỉ"
        string reason "Lý do nghỉ"
        enum status "pending, approved, rejected"
        int approved_by FK "Liên kết users.id"
        datetime created_at
    }

    APPOINTMENTS {
        int id PK
        string appointment_code UK
        int employee_id FK "Khóa ngoại ON DELETE RESTRICT"
        date appointment_date
        time start_time
        time end_time
        enum status "confirmed, completed, cancelled, ..."
    }
```

### Các ràng buộc toàn vẹn dữ liệu:
1. **Ràng buộc khóa ngoại `fk_employees_user_id`**: Mỗi bản ghi trong `employees` luôn gắn liền với một tài khoản người dùng trong `users` (`user_id UNIQUE`). Khi tạo nhân viên, hệ thống mở Database Transaction tạo cả 2 bản ghi cùng lúc.
2. **Ràng buộc duy nhất `uk_emp_services_emp_srv`**: Đảm bảo không bao giờ phát sinh 2 bản ghi phân công cùng một dịch vụ cho một nhân viên.
3. **Ràng buộc duy nhất `uk_schedules_emp_day`**: Mỗi nhân viên chỉ có tối đa một bản ghi lịch làm việc cho mỗi ngày trong tuần (từ ngày 1 đến ngày 7).
4. **Bảo toàn lịch sử cuộc hẹn (`Safe-Delete`)**: Bảng `appointments` có khóa ngoại `employee_id` với cơ chế `ON DELETE RESTRICT`. Phương thức `EmployeeService::delete()` chủ động kiểm tra `Employee::hasAppointments($id)`. Nếu đã có lịch sử cuộc hẹn, hệ thống từ chối xóa cứng và tự động chuyển `status = 'resigned'`, khóa tài khoản `users.status = 'inactive'`, bảo toàn 100% dữ liệu lịch sử đặt hẹn của Spa.

---

## 4. DANH SÁCH TUYẾN ĐƯỜNG (ROUTES)

Tất cả các tuyến đường quản trị đều được bảo vệ bởi `AuthMiddleware` và `RoleMiddleware('admin')`:

| Nhóm chức năng | Phương thức | URI Tuyến đường | Controller & Action | Mục đích |
|:---|:---:|:---|:---|:---|
| **Quản lý Nhân sự** | `GET` | `/admin/employees` | `Admin\EmployeeController@index` | Bảng danh sách nhân viên KTV |
| | `GET` | `/admin/staff` | `Admin\EmployeeController@index` | Alias đường dẫn Kỹ thuật viên |
| | `GET` | `/admin/employees/create` | `Admin\EmployeeController@create` | Form thêm mới nhân viên |
| | `POST` | `/admin/employees` | `Admin\EmployeeController@store` | Lưu nhân viên mới (CSRF Protected) |
| | `GET` | `/admin/employees/{id}` | `Admin\EmployeeController@detail` | Hồ sơ chi tiết nhân viên (Show View) |
| | `GET` | `/admin/employees/{id}/edit` | `Admin\EmployeeController@edit` | Form chỉnh sửa nhân viên |
| | `POST` | `/admin/employees/{id}` | `Admin\EmployeeController@update` | Cập nhật nhân viên (CSRF Protected) |
| | `POST` | `/admin/employees/{id}/toggle-status` | `Admin\EmployeeController@toggleStatus` | Bật/tắt trạng thái làm việc (CSRF Protected) |
| | `POST` | `/admin/employees/{id}/delete` | `Admin\EmployeeController@delete` | Xóa an toàn nhân viên (Safe-Delete) |
| **Phân công Dịch vụ** | `GET` | `/admin/employees/{id}/services` | `Admin\EmployeeController@services` | Giao diện phân công chuyên môn |
| | `POST` | `/admin/employees/{id}/services` | `Admin\EmployeeController@updateServices` | Cập nhật phân công dịch vụ (CSRF Protected) |
| **Lịch làm việc ca tuần**| `GET` | `/admin/employee-schedules` | `Admin\EmployeeScheduleController@index`| Bảng ma trận ca tuần toàn Spa |
| | `GET` | `/admin/employees/{id}/schedules` | `Admin\EmployeeScheduleController@edit` | Form cấu hình lịch 7 ngày của KTV |
| | `POST` | `/admin/employees/{id}/schedules/update` | `Admin\EmployeeScheduleController@update` | Lưu lịch làm việc tuần (CSRF Protected) |
| | `POST` | `/admin/employee-schedules/quick-update`| `Admin\EmployeeScheduleController@quickUpdate`| Cập nhật nhanh một ca trực (CSRF Protected) |
| **Quản lý Ngày nghỉ** | `GET` | `/admin/employee-time-off` | `Admin\EmployeeTimeOffController@index` | Danh sách ngày nghỉ phép |
| | `GET` | `/admin/employee-time-off/create` | `Admin\EmployeeTimeOffController@create`| Form đăng ký ngày nghỉ mới |
| | `POST` | `/admin/employee-time-off` | `Admin\EmployeeTimeOffController@store` | Lưu ngày nghỉ & cảnh báo xung đột (CSRF) |
| | `GET` | `/admin/employee-time-off/{id}/edit` | `Admin\EmployeeTimeOffController@edit` | Form chỉnh sửa ngày nghỉ |
| | `POST` | `/admin/employee-time-off/{id}` | `Admin\EmployeeTimeOffController@update`| Cập nhật ngày nghỉ (CSRF Protected) |
| | `POST` | `/admin/employee-time-off/{id}/cancel` | `Admin\EmployeeTimeOffController@cancel`| Hủy bỏ ngày nghỉ (CSRF Protected) |

---

## 5. QUY TẮC NGHIỆP VỤ ĐÃ HIỆN THỰC

### 5.1. Quản lý Nhân sự & Cấp tài khoản
- **Họ tên**: Bắt buộc nhập, độ dài từ 2 đến 100 ký tự.
- **Email**: Bắt buộc nhập, định dạng email chuẩn, duy nhất trên toàn hệ thống bảng `users`.
- **Số điện thoại**: Định dạng 10 chữ số chuẩn viễn thông Việt Nam (đầu số 03, 05, 07, 08, 09), duy nhất trên toàn hệ thống.
- **Mã nhân viên**: Định dạng `EMP-XXX`. Nếu để trống, hệ thống tự động sinh số thứ tự tiếp theo đảm bảo không trùng lặp.
- **Mật khẩu**: Mặc định gán `Staff@2026` nếu không nhập, băm bảo mật bằng `password_hash(..., PASSWORD_DEFAULT)`.
- **Số năm kinh nghiệm**: Số nguyên dương hoặc 0.
- **Safe-Delete**: Kiểm tra bảng `appointments`. Nếu đã có lịch hẹn &rarr; chuyển `status = 'resigned'` và `users.status = 'inactive'`. Chỉ xóa cứng khi chưa từng phát sinh cuộc hẹn.

### 5.2. Phân công Chuyên môn Dịch vụ
- Chỉ phân công dịch vụ cho nhân viên đang hoạt động (`active` hoặc `on_leave`). Chặn tuyệt đối phân công cho nhân viên đã thôi việc (`resigned`).
- Tự động lọc trùng lặp ID dịch vụ đầu vào (`array_unique`).
- Khi gỡ bỏ một dịch vụ khỏi danh sách chuyên môn của KTV, dữ liệu lịch sử các cuộc hẹn đã xác nhận hoặc đã hoàn thành trước đó không bị ảnh hưởng do `appointment_services` đã lưu snapshot thông tin dịch vụ lúc đặt.

### 5.3. Quản lý Lịch làm việc ca tuần
- Thời gian làm việc của mỗi ngày phải thỏa mãn: `end_time > start_time`.
- Các ca trực mẫu được chuẩn hóa:
  - Ca Sáng: `08:30 - 14:30`
  - Ca Chiều: `14:30 - 20:30`
  - Cả Ngày Sớm: `08:30 - 17:30`
  - Cả Ngày Muộn: `11:30 - 20:30`
  - Nghỉ Tuần: `is_working = 0`
- Khởi tạo tự động 7 ngày cho nhân viên mới (Thứ 2 đến Thứ 7 làm việc, Chủ Nhật nghỉ).

### 5.4. Quản lý Ngày nghỉ phép & Cảnh báo xung đột
- Khoảng ngày nghỉ hợp lệ: `end_date >= start_date`.
- Chống trùng lặp: Không cho phép đăng ký khoảng ngày nghỉ bị giao thoa với một đơn nghỉ khác của cùng nhân viên (trừ các đơn đã bị từ chối `rejected`).
- **Phát hiện & Cảnh báo Xung đột Cuộc hẹn**:
  - Truy vấn `appointments` theo `employee_id` và `appointment_date BETWEEN start_date AND end_date` với trạng thái khác `cancelled` và `completed`.
  - Nếu phát hiện có cuộc hẹn bị trùng, hệ thống **không tự ý hủy cuộc hẹn** mà vẫn ghi nhận đơn nghỉ và trả về thông điệp cảnh báo màu vàng nổi bật để Admin điều phối KTV khác.

---

## 6. KIẾN TRÚC BẢO MẬT & TOÀN VẸN DỮ LIỆU

| Nguy cơ bảo mật | Biện pháp phòng vệ triển khai trong Module |
|:---|:---|
| **Xác thực & Phân quyền (RBAC)** | Mọi route Admin đều được kiểm tra kép qua `AuthMiddleware` (yêu cầu đăng nhập) và `RoleMiddleware('admin')` (kiểm tra vai trò Quản trị viên). Khách hàng (`customer`) và Nhân viên (`staff`) truy cập sẽ bị từ chối với mã phản hồi HTTP `403 Forbidden`. |
| **Tấn công CSRF** | 100% các request thay đổi trạng thái (`POST`) đều yêu cầu `csrf_field()`. Token được kiểm tra bằng hàm `verify_csrf_token()` sử dụng `hash_equals` chống timing attack. |
| **Tải lên mã độc (File Upload)** | `FileUploader('avatars', 5)` kiểm tra dung lượng tối đa 5MB, giới hạn extension (`jpg`, `jpeg`, `png`, `webp`) và xác thực MIME type thực tế bằng `finfo` (chặn tệp PHP đổi đuôi thành .jpg). Thư mục tải lên được bảo vệ bằng `.htaccess` chặn thực thi script. |
| **Tấn công SQL Injection** | 100% câu truy vấn đều sử dụng PDO Prepared Statements với tham số được bind kiểu dữ liệu cụ thể (`PARAM_INT`, `PARAM_STR`). |
| **Tấn công Cross-Site Scripting (XSS)** | Toàn bộ dữ liệu người dùng nhập (tên, chức vụ, tiểu sử, lý do nghỉ) khi kết xuất ra HTML đều được xử lý qua helper `e()` sử dụng `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`. |
| **Tính toàn vẹn giao dịch (ACID)** | Các thao tác tạo/sửa nhân viên, phân công dịch vụ, cập nhật lịch làm việc đều được thực thi trong Database Transaction (`beginTransaction`, `commit`, `rollBack`), đảm bảo không bao giờ để lại dữ liệu dở dang nếu xảy ra lỗi. |

---

## 7. KẾT QUẢ KIỂM THỬ TOÀN DIỆN (AUTOMATED TEST SUITE)

Kịch bản kiểm thử tự động [`scratch/test_employee_schedule.php`](file:///l:/CS403\WebSpa/scratch/test_employee_schedule.php) bao gồm 26 ca kiểm thử thực tế được thực thi trên môi trường local PHP 8.1.25 / MySQL 8+ (MariaDB 10.4.32):

| Mã Test | Nội dung kiểm thử | Kết quả | Chi tiết kết quả kiểm tra |
|:---:|:---|:---:|:---|
| **EMP-01** | Admin xem danh sách nhân viên kèm thông tin tài khoản liên kết | **PASS** | Lấy danh sách thành công, tổng cộng 6 nhân viên. KTV đầu tiên đảm nhận 3 dịch vụ. |
| **EMP-02** | Admin thêm nhân viên hợp lệ (Tự cấp User role Staff và Lịch tuần) | **PASS** | Tạo thành công KTV mới kèm User role_id = 2 và khởi tạo đủ 7 ngày ca trực tuần. |
| **EMP-03** | Thêm nhân viên với email trùng (Bị từ chối) | **PASS** | Hệ thống phát hiện email đã tồn tại và trả về thông báo lỗi chính xác. |
| **EMP-04** | Thêm nhân viên với số điện thoại không đúng chuẩn (Bị từ chối) | **PASS** | Bắt lỗi số điện thoại không hợp lệ theo chuẩn đầu số viễn thông Việt Nam. |
| **EMP-05** | Chỉnh sửa thông tin nhân viên (Tên mới, chức danh, kinh nghiệm) | **PASS** | Cập nhật thành công tên mới, chức vụ và nâng số năm kinh nghiệm lên 5 năm. |
| **EMP-06** | Chuyển trạng thái nhân viên (`active` &rarr; `on_leave`) | **PASS** | Nhân viên chuyển sang trạng thái "Đang nghỉ phép" tức thì. |
| **EMP-07** | Safe-Delete: Bảo vệ nhân viên có lịch sử cuộc hẹn (Chuyển sang `resigned`) | **PASS** | Hồ sơ được bảo toàn với status='resigned' và tài khoản user_status='inactive'. |
| **EMP-08** | Safe-Delete: Xóa vĩnh viễn nhân viên chưa từng phát sinh cuộc hẹn | **PASS** | Đã xóa hoàn toàn hồ sơ Employee, User và các bảng liên kết khỏi CSDL. |
| **SRV-ASN-01** | Phân công dịch vụ hợp lệ cho nhân viên | **PASS** | Phân công thành công 3 dịch vụ chuyên môn cho KTV. |
| **SRV-ASN-02** | Phân công dịch vụ trùng lặp trong mảng đầu vào | **PASS** | Hệ thống tự động lọc trùng `array_unique`, không tạo bản ghi rác trong CSDL. |
| **SRV-ASN-03** | Phân công dịch vụ cho nhân viên đã thôi việc (Bị từ chối) | **PASS** | Hệ thống chặn phân công dịch vụ cho nhân viên có trạng thái `resigned`. |
| **SRV-ASN-04** | Tra cứu danh sách nhân viên có thể thực hiện một dịch vụ | **PASS** | Tìm thấy chính xác danh sách các KTV đủ tiêu chuẩn phục vụ dịch vụ chỉ định. |
| **SCH-01** | Thiết lập lịch làm việc tuần 7 ngày hợp lệ | **PASS** | Lưu thành công 7 ca trực. Ngày Chủ Nhật được ghi nhận là Nghỉ tuần. |
| **SCH-02** | Giờ kết thúc trước hoặc bằng giờ bắt đầu (Bị từ chối) | **PASS** | Hệ thống phát hiện lỗi và báo rõ: Giờ kết thúc phải sau giờ bắt đầu. |
| **SCH-03** | Cập nhật ca trực với định dạng giờ sai (Bị từ chối) | **PASS** | Hệ thống từ chối định dạng giờ không hợp lệ. |
| **SCH-04** | Cập nhật nhanh một ca trực lẻ (Quick Shift Update) | **PASS** | Cập nhật thành công ca trực Thứ Tư thành 10:00 - 19:00. |
| **TO-01** | Tạo ngày nghỉ phép hợp lệ cho nhân viên | **PASS** | Đã tạo thành công ngày nghỉ và lưu vào CSDL với trạng thái `approved`. |
| **TO-02** | Ngày kết thúc nghỉ trước ngày bắt đầu (Bị từ chối) | **PASS** | Bắt lỗi ngày kết thúc không được trước ngày bắt đầu. |
| **TO-03** | Tạo ngày nghỉ trùng khoảng thời gian đã đăng ký trước đó (Bị từ chối) | **PASS** | Hệ thống phát hiện khoảng ngày nghỉ bị trùng lặp và từ chối lưu. |
| **TO-04** | Ngày nghỉ trùng với lịch hẹn đã xác nhận (Cảnh báo Admin) | **PASS** | Hệ thống phát hiện 1 cuộc hẹn bị trùng và hiển thị thông điệp cảnh báo rõ ràng. |
| **TO-05** | Hủy bỏ đơn ngày nghỉ phép | **PASS** | Đơn nghỉ chuyển trạng thái sang `rejected` thành công. |
| **SEC-01** | Phân quyền: Khách hàng (Customer) truy cập `/admin/employees` | **PASS** | `RoleMiddleware` chặn Customer và kích hoạt mã lỗi 403 Forbidden. |
| **SEC-02** | Phân quyền: Nhân viên (Staff) truy cập `/admin/employees` | **PASS** | `RoleMiddleware` chặn Staff truy cập module quản lý nhân sự của Admin (403). |
| **SEC-03** | Bảo vệ CSRF Token trên các POST endpoint quản lý nhân sự | **PASS** | `verify_csrf_token()` từ chối token giả mạo bằng `hash_equals`. |
| **SEC-04** | Chặn tải lên tệp tin mã độc thực thi (PHP/Shell/Script) | **PASS** | Hệ thống phát hiện định dạng cấm và chặn tải lên qua xác thực MIME bằng `finfo`. |
| **SEC-05** | XSS Output Escaping khi hiển thị dữ liệu nhân viên | **PASS** | Dữ liệu độc hại được escape an toàn qua hàm `e()`. |

**TỔNG KẾT KIỂM THỬ PROMPT 13:** **26/26 CA KIỂM THỬ ĐẠT (100% PASS)**

---

## 8. KẾT QUẢ KIỂM THỬ HỒI QUY TOÀN BỘ DỰ ÁN (REGRESSION TESTS)

Tất cả các bộ kiểm thử tự động của các module đã hoàn thành trước đó đều được chạy lại để kiểm tra mức độ ảnh hưởng và tính tương thích chéo:

1. **Prompt 07 (PHP MVC Foundation):** `scratch/test_mvc.php` &rarr; **4/4 PASS (100%)**
2. **Prompt 08 (Auth & Authorization):** `scratch/test_auth.php` &rarr; **15/15 PASS (100%)**
3. **Prompt 09 (Product & Category Management):** `scratch/test_product_category.php` &rarr; **26/26 PASS (100%)**
4. **Prompt 10 (Shopping, Cart & Order Management):** `scratch/test_shopping_order.php` &rarr; **38/38 PASS (100%)**
5. **Prompt 11 (Payment Management & Reconciliation):** `scratch/test_payment_management.php` &rarr; **24/24 PASS (100%)**
6. **Prompt 12 (Service & Service Category Management):** `scratch/test_service_management.php` &rarr; **25/25 PASS (100%)**
7. **Prompt 13 (Employee & Schedule Management):** `scratch/test_employee_schedule.php` &rarr; **26/26 PASS (100%)**

**TỔNG CỘNG TOÀN HỆ THỐNG:** **158/158 CA KIỂM THỬ TỰ ĐỘNG ĐẠT 100% (ZERO REGRESSION)**

---

## 9. HƯỚNG DẪN DÀNH CHO ADMIN (WALKTHROUGH)

### 9.1. Quản lý Đội ngũ Kỹ thuật viên (`/admin/employees`)
1. Đăng nhập tài khoản Quản trị viên:
   - Email: `admin@lumiere.test`
   - Mật khẩu: `Lumiere@2026`
2. Nhấp chọn mục **"👩‍⚕️ Đội Ngũ Kỹ Thuật Viên"** trên Sidebar Admin.
3. Thêm nhân viên mới:
   - Nhấp nút **"+ Thêm Nhân Viên Mới"**.
   - Điền Họ tên, Email đăng nhập, Số điện thoại, Chức vụ, Số năm kinh nghiệm, Tiểu sử.
   - Chọn ảnh chân dung đại diện (JPG/PNG &le; 5MB).
   - Đánh dấu chọn các dịch vụ Spa mà KTV có đủ chứng chỉ thực hiện.
   - Nhấn **"Lưu Hồ Sơ Nhân Viên"**. Hệ thống sẽ tự động tạo tài khoản Staff, cấp mã định danh `EMP-XXX` và khởi tạo lịch tuần 7 ngày.
4. Xem chi tiết hồ sơ: Nhấp icon con mắt (👁️) hoặc tên KTV để xem trang Show View gồm đầy đủ thông tin cá nhân, danh mục dịch vụ, lịch ca 7 ngày và lịch sử nghỉ phép.
5. Phân công dịch vụ: Nhấp badge dịch vụ hoặc nút **"💆‍♀️ Phân Công Dịch Vụ"**, đánh dấu các dịch vụ theo danh mục và nhấn Lưu.

### 9.2. Quản lý Bảng Phân Ca Làm Việc Tuần (`/admin/employee-schedules`)
1. Nhấp chọn mục **"🕒 Phân Ca Làm Việc"** trên Sidebar Admin.
2. Giao diện hiển thị bảng ma trận tuần với từng cột đại diện cho các ngày từ Thứ Hai đến Chủ Nhật.
3. Đổi ca nhanh cho một nhân viên:
   - Nhấp nút "Đổi ca" dưới ô ngày tương ứng của KTV, hoặc nút **"+ Đổi Ca Nhanh"** ở góc trên.
   - Chọn loại ca (Ca Sáng, Ca Chiều, Cả Ngày Sớm, Cả Ngày Muộn, Nghỉ Tuần, hoặc Tự chọn giờ).
   - Nhấn **"Lưu Ca Trực"**. Bảng ma trận sẽ cập nhật tức thì.
4. Cấu hình lịch 7 ngày chi tiết: Nhấp icon bánh răng (⚙️) ở cột Thao tác của KTV để mở form cấu hình giờ cho cả 7 ngày trong tuần.

### 9.3. Quản lý Ngày Nghỉ Phép (`/admin/employee-time-off`)
1. Nhấp chọn mục **"🏖️ Quản Lý Ngày Nghỉ"** trên Sidebar Admin.
2. Đăng ký ngày nghỉ mới:
   - Nhấp nút **"+ Đăng Ký Ngày Nghỉ"**.
   - Chọn KTV, chọn ngày bắt đầu và ngày kết thúc, nhập lý do nghỉ.
   - Nhấn **"Lưu Ngày Nghỉ"**.
3. Cảnh báo trùng lịch hẹn:
   - Nếu trong khoảng ngày nghỉ này, KTV đang có lịch hẹn đã xác nhận của khách hàng, hệ thống sẽ hiển thị thanh thông báo màu vàng cảnh báo số lượng cuộc hẹn bị ảnh hưởng để Admin chủ động vào phân hệ Lịch hẹn điều phối người thay thế.

---

## 10. GIỚI HẠN HIỆN TẠI & PHẠM VI TIẾP THEO

- **Nằm trong phạm vi đã hoàn thành của Prompt 13:** Toàn bộ backend quản lý nhân viên, tài khoản Staff, phân công chuyên môn dịch vụ, lịch làm việc tuần, ma trận phân ca, quản lý ngày nghỉ phép và cảnh báo xung đột lịch hẹn.
- **Ngoài phạm vi của Prompt 13 (sẽ triển khai ở các Prompt tiếp theo theo đúng lộ trình SRS):**
  - Prompt 14: Quy trình đặt lịch dịch vụ phía Khách hàng (Customer Booking Flow), tự động tính toán khung giờ trống dựa trên lịch tuần và ngày nghỉ của KTV, tự động phân bổ KTV khả dụng.
  - Prompt 15: Phân hệ Nhân viên Kỹ thuật viên (Staff Dashboard & Workflow), xem lịch phục vụ cá nhân, chấm công và xác nhận hoàn thành buổi trị liệu.
  - Prompt 16+: Tích hợp AI Gemini gợi ý liệu trình phù hợp với hồ sơ sức khỏe của khách hàng.

---

> **XÁC NHẬN:** Module Prompt 13 đã được hoàn thiện 100% đúng chuẩn kỹ thuật, đáp ứng toàn bộ tiêu chí trong tài liệu yêu cầu SRS và UI/UX Design System của LUMIÈRE SPA. Hệ thống đã dừng lại đúng phạm vi cam kết và sẵn sàng cho Prompt 14.
