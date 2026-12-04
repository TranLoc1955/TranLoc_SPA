# BÁO CÁO TRIỂN KHAI PROMPT 16 – ADMIN DASHBOARD, APPOINTMENT MANAGEMENT & REPORTS
## HỆ THỐNG QUẢN LÝ VẬN HÀNH, ĐIỀU PHỐI LỊCH HẸN & BÁO CÁO CHIẾN LƯỢC — LUMIÈRE SPA

---

## 1. TỔNG QUAN VÀ MỤC TIÊU TRIỂN KHAI

Tiếp nối nền tảng PHP MVC thuần, bảo mật RBAC, thương mại điện tử, thanh toán, quản lý dịch vụ, nhân sự và lịch hẹn (Prompts 07–15), **Prompt 16** hoàn thiện phân hệ đầu não vận hành dành cho Quản trị viên (Admin) của **LUMIÈRE SPA**:

1. **Admin Dashboard (`/admin/dashboard`):** Bảng điều khiển trung tâm hiển thị trực tiếp toàn bộ chỉ số KPI vận hành thời gian thực từ CSDL MySQL (Doanh thu hôm nay/tuần/tháng, Đơn hàng, Lịch hẹn, Tồn kho sản phẩm, Tình trạng nhân sự trực, Biểu đồ doanh thu thuần CSS 14 ngày, Danh sách đơn & lịch hẹn mới nhất).
2. **Admin Appointment Management (`/admin/appointments`):** Quản trị toàn diện lịch hẹn khách hàng với hai chế độ hiển thị (Dạng bảng phân trang đa tiêu chí & Dạng lịch biểu Timeline Matrix theo khung giờ/KTV), quản lý vòng đời trạng thái (`pending` $\rightarrow$ `confirmed` $\rightarrow$ `in_progress` $\rightarrow$ `completed` / `no_show` / `cancelled`) với cơ chế khóa bi quan (`SELECT ... FOR UPDATE`), và module Điều phối / Thay đổi chuyên viên phục vụ (Reassign Therapist) kiểm soát xung đột 5 tầng.
3. **Admin Strategic Reports (`/admin/reports`):** Trung tâm báo cáo chiến lược doanh thu và hiệu suất với các bộ lọc kỳ báo cáo linh hoạt, phân tích cơ cấu doanh số Sản phẩm vs Dịch vụ, Top 5 mỹ phẩm bán chạy, Top 5 dịch vụ Spa thịnh hành, Phân bố trạng thái ca hẹn, Đánh giá hiệu suất chuyên viên (tỷ lệ hoàn thành %, doanh thu đóng góp), cùng tính năng Xuất tệp tin CSV (UTF-8 BOM) tương thích 100% Microsoft Excel tiếng Việt.

---

## 2. NGUYÊN TẮC DOANH THU & TOÀN VẸN DỮ LIỆU

Để đảm bảo số liệu tài chính phản ánh đúng thực tế kinh doanh, hệ thống áp dụng nghiêm ngặt các nguyên tắc:

- **Chỉ ghi nhận giao dịch đã thanh toán:** Doanh thu chỉ được cộng dồn khi `payment_status = 'paid'` VÀ trạng thái đơn/lịch không bị hủy (`status != 'cancelled'`).
- **Loại trừ tuyệt đối giao dịch rủi ro:** Đơn hàng chờ thu tiền (`unpaid`), giao dịch thất bại hoặc đã hoàn trả (`refunded`), và các đơn bị hủy (`cancelled`) bị loại bỏ hoàn toàn khỏi doanh thu thực nhận.
- **Tách biệt nguồn thu & Loại trừ tích Descartes (Zero Cartesian Join):** Doanh thu Sản phẩm bán lẻ (`orders`) và Dịch vụ trị liệu Spa (`appointments`) được truy vấn độc lập thông qua các hàm tổng hợp chuyên biệt (`COALESCE(SUM(total_price), 0)`), không kết nối chéo bảng gây hiện tượng nhân đôi doanh thu khi một đơn hàng có nhiều sản phẩm (`order_items`) hoặc nhiều bản ghi thanh toán (`payments`).
- **Bảo toàn dữ liệu đóng băng (Snapshot Integrity):** Khi tra cứu chi tiết lịch hẹn, thông tin tên dịch vụ, thời lượng và đơn giá được trích xuất từ bảng snapshot `appointment_services`, đảm bảo bất biến ngay cả khi Admin thay đổi bảng giá dịch vụ trong tương lai.

---

## 3. KIẾN TRÚC MÃ NGUỒN VÀ THIẾT KẾ KỸ THUẬT

### 3.1. Các Lớp Điều Khiển (Controllers)

| Controller | Không gian tên | Mục đích & Trách nhiệm |
| :--- | :--- | :--- |
| `DashboardController` | `App\Controllers\Admin` | Nạp số liệu tổng hợp từ `AdminDashboardService`, chuẩn bị dữ liệu biểu đồ và render giao diện `/admin/dashboard`. |
| `AppointmentController` | `App\Controllers\Admin` | Tiếp nhận yêu cầu lọc, tìm kiếm, hiển thị bảng/lịch biểu, xử lý chuyển trạng thái (`confirm`, `cancel`, `noShow`, `updateStatus`), và điều phối KTV (`reassign`). |
| `ReportController` | `App\Controllers\Admin` | Giải mã tham số ngày lọc từ `AdminReportService`, tổng hợp báo cáo chiến lược và xuất luồng tải tệp tin CSV với header chuẩn. |
| `AdminController` | `App\Controllers` | Điểm điều hướng trung tâm, chuyển tiếp an toàn các route mặc định về `Admin\DashboardController`. |

### 3.2. Các Lớp Dịch Vụ Nghiệp Vụ (Services)

| Service | File | Chức năng nghiệp vụ chính |
| :--- | :--- | :--- |
| `AdminDashboardService` | `app/services/AdminDashboardService.php` | - `getStats()`: Tổng hợp toàn bộ KPI vận hành.<br>- `getRevenueStats()`: Doanh thu theo hôm nay, tuần này, tháng này (tách biệt SP & DV).<br>- `getOrderStats()` / `getAppointmentStats()`: Phân tích trạng thái đơn và lịch hẹn.<br>- `getProductInventoryStats()`: Cảnh báo hàng sắp hết ($\le 5$) và hết hàng ($= 0$).<br>- `getEmployeeStats()`: Thống kê số lượng chuyên viên trực và có lịch hẹn hôm nay.<br>- `getUpcomingAppointments()` & `getRecentOrders()`: 5 bản ghi mới nhất.<br>- `get14DayRevenueChart()`: Dữ liệu phân bổ 14 ngày cho biểu đồ CSS. |
| `AppointmentManagementService` | `app/services/AppointmentManagementService.php` | - `getPaginatedAppointments()`: Truy vấn phân trang lịch hẹn với 8 tham số lọc động.<br>- `getCalendarData()`: Tổng hợp dữ liệu ma trận lịch biểu theo chuyên viên và khung giờ trong ngày.<br>- `getAppointmentDetail()`: Nạp thông tin cuộc hẹn kèm snapshot dịch vụ từ `appointment_services`.<br>- `updateStatus()`: Quản lý máy trạng thái với pessimistic locking (`SELECT ... FOR UPDATE`), kiểm tra quy tắc No-show $\ge 30$ phút.<br>- `reassignEmployee()`: Kiểm tra 5 tiêu chí hợp lệ trước khi chuyển giao ca hẹn sang chuyên viên mới. |
| `AdminReportService` | `app/services/AdminReportService.php` | - `resolveDateRange()`: Giải mã các preset thời gian (`today`, `7days`, `14days`, `month`, `last_month`, `custom`).<br>- `getRevenueSummary()`: Tổng hợp doanh thu kỳ lọc, tính tỷ trọng % đóng góp.<br>- `getDailyRevenueBreakdown()`: Bóc tách doanh số chi tiết theo từng ngày.<br>- `getTopProducts()`: Top 5 sản phẩm bán chạy nhất theo số lượng.<br>- `getTopServices()`: Top 5 dịch vụ Spa được đặt nhiều nhất.<br>- `getAppointmentStatusDistribution()`: Cơ cấu trạng thái ca hẹn.<br>- `getEmployeePerformance()`: Thống kê hiệu suất phục vụ KTV (ca giao, ca hoàn tất, tỷ lệ %, doanh thu).<br>- `exportCsv()`: Tạo nội dung CSV định dạng UTF-8 BOM chuẩn Excel. |

### 3.3. Giao Diện Người Dùng (Views)

Mọi giao diện tuân thủ triệt để Hệ thống Thiết kế Sang trọng Thư giãn (*Luxury Wellness Design System*), kế thừa Layout `layouts/admin.php`:

- `app/views/admin/dashboard.php`:
  - 4 khối thẻ KPI chính với viền màu nhận diện (Doanh thu tháng, Đơn hàng, Lịch hẹn Spa, Tồn kho cảnh báo).
  - Biểu đồ cột chồng thuần CSS (Pure CSS Bar Chart) 14 ngày gần nhất hiển thị trực quan tỷ trọng Dịch vụ (Xanh Sage `#4A6B5D`) và Mỹ phẩm (Vàng Gold `#D4AF37`).
  - 2 bảng tóm tắt thời gian thực: 5 ca hẹn sắp diễn ra & 5 đơn hàng mới nhất kèm liên kết điều hướng nhanh.
- `app/views/admin/appointments/index.php`:
  - Thanh công cụ lọc đa chiều: Tìm kiếm (Mã lịch, Tên khách, SĐT), Lọc theo Trạng thái, Chuyên viên, Dịch vụ, Khoảng ngày tùy chọn, Sắp xếp theo ngày/giá tiền.
  - Nút chuyển đổi linh hoạt: **Dạng Bảng (Table View)** & **Dạng Lịch Biểu (Calendar Timeline View)**.
  - Chế độ Lịch biểu: Ma trận hiển thị KTV (theo hàng ngang) và các ca phục vụ (Sáng, Trưa, Chiều, Tối) với thẻ badge trạng thái trực quan.
- `app/views/admin/appointments/detail.php`:
  - Cột trái: Thông tin lịch hẹn, thời gian thực hiện, buffer dọn phòng, phòng trị liệu VIP, bảng dịch vụ snapshot kèm đơn giá đóng băng, ghi chú sức khỏe của khách (`health_notes`), ghi chú nội bộ KTV (`staff_notes`), và lý do hủy ca nếu có.
  - Cột phải: Thông tin liên hệ khách hàng, thông tin KTV phụ trách, Thẻ Thao tác Quản trị (Xác nhận, Bắt đầu phục vụ, Đánh dấu No-show kèm kiểm tra 30 phút, Hủy ca kèm lý do), và Form Điều phối / Chuyển giao KTV.
- `app/views/admin/reports/index.php`:
  - Thanh bộ lọc mốc thời gian nhanh & Form tùy chọn ngày bắt đầu - ngày kết thúc.
  - Nút xuất báo cáo Excel (`admin/reports/export`) tải về tức thì tệp tin `.csv`.
  - Thẻ tổng quan doanh thu, tỷ trọng % và số lượng giao dịch thực nhận.
  - Biểu đồ biến động doanh số hàng ngày dạng cột chồng.
  - Hai bảng xếp hạng: Top 5 sản phẩm bán chạy & Top 5 dịch vụ Spa được ưa chuộng.
  - Bảng tổng hợp hiệu suất phục vụ của từng Kỹ thuật viên kèm thanh đo tỷ lệ hoàn thành (Progress Bar).

---

## 4. MA TRẬN MÁY TRẠNG THÁI & QUY TRÌNH ĐIỀU PHỐI

### 4.1. Máy Trạng Thái Lịch Hẹn Phía Admin

```
[ pending ] ──(Admin Confirm)──> [ confirmed ] ──(Start Service)──> [ in_progress ] ──(Complete)──> [ completed ] (Terminal)
     │                                 │
     ├──(Admin Cancel)────────┐        ├──(Admin Cancel)──────────┐
     │                        │        │                          │
     ▼                        ▼        ▼                          ▼
[ cancelled ] (Terminal)  [ cancelled ] (Terminal)           [ no_show ] (Terminal - Yêu cầu >= 30 phút sau giờ hẹn)
```

1. **Từ `pending`:**
   - Được phép: Chuyển sang `confirmed` (Xác nhận lịch) hoặc `cancelled` (Hủy lịch kèm lý do).
   - Nghiêm cấm: Nhảy cóc sang `in_progress` hoặc `completed`.
2. **Từ `confirmed`:**
   - Được phép: Chuyển sang `in_progress` (Bắt đầu làm dịch vụ), `cancelled` (Khách báo hủy), hoặc `no_show` (Khách không đến).
   - Quy tắc No-show: Chỉ cho phép kích hoạt khi thời điểm hiện tại đã quá giờ bắt đầu ca hẹn ít nhất **30 phút** (`$now >= $aptTimestamp + 1800`).
3. **Từ `in_progress`:**
   - Được phép: Chuyển sang `completed` (Hoàn thành buổi trị liệu).
   - Nghiêm cấm: Hủy ca hoặc chuyển ngược về các trạng thái trước.
4. **Trạng thái kết thúc (`completed`, `cancelled`, `no_show`):**
   - Đóng băng vĩnh viễn, không cho phép chỉnh sửa trạng thái để bảo toàn tính toàn vẹn kiểm toán.

### 4.2. Quy Trình Điều Phối Kỹ Thuật Viên (5 Tầng Xác Thực)

Khi Admin thực hiện thao tác điều phối sang KTV mới (`POST /admin/appointments/{id}/reassign`):
1. **Trạng thái ca hẹn:** Chỉ áp dụng cho ca ở trạng thái `pending` hoặc `confirmed`. Ca đang thực hiện hoặc đã kết thúc bị từ chối.
2. **Trạng thái chuyên viên:** KTV mới phải tồn tại và đang ở trạng thái `active`.
3. **Năng lực chuyên môn:** KTV mới phải có chứng chỉ / được phân công phụ trách **tất cả** các dịch vụ có trong lịch hẹn đó.
4. **Lịch làm việc trong ngày:** KTV mới phải có lịch trực vào ngày hẹn (`is_working = 1`) và khung giờ hẹn phải nằm trọn vẹn trong ca trực (`start_time >= shift_start` và `end_time <= shift_end`).
5. **Đơn nghỉ phép & Xung đột giờ hẹn:** KTV mới không được có đơn nghỉ phép đã duyệt trong ngày đó, và không có bất kỳ lịch hẹn nào khác đang trùng lặp thời gian trong cùng khung giờ.

Toàn bộ thao tác cập nhật và xác thực được thực hiện bên trong **Database Transaction** với cơ chế khóa dòng (`SELECT ... FOR UPDATE`), loại trừ triệt để tình trạng Race Condition.

---

## 5. BẢO MẬT VÀ PHÂN QUYỀN HỆ THỐNG

1. **Phân quyền vai trò nghiêm ngặt (RBAC):**
   - Tuyến đường `/admin/*` được bảo vệ bằng `RoleMiddleware('admin')`.
   - Tài khoản `customer` hoặc `staff` khi cố ý truy cập trái phép vào `/admin/dashboard`, `/admin/appointments` hoặc `/admin/reports` lập tức bị chặn với mã phản hồi **HTTP 403 Forbidden**.
2. **Bảo vệ chống tấn công CSRF:**
   - Mọi biểu mẫu POST (Xác nhận, Bắt đầu, Hoàn thành, Hủy ca, No-show, Điều phối KTV) đều được bảo vệ bởi hàm `csrf_field()` và kiểm thực nghiêm ngặt bằng `validate_csrf()` / `verify_csrf_token()`.
3. **Chống tấn công XSS:**
   - Toàn bộ dữ liệu hiển thị (mã lịch, tên khách hàng, số điện thoại, ghi chú sức khỏe, lý do hủy ca) đều được làm sạch qua hàm helper `e()` (`htmlspecialchars` với cờ `ENT_QUOTES`).
4. **Xuất tệp tin CSV chuẩn hóa:**
   - Tệp tin xuất báo cáo được tiền tố bằng mã nhị phân **UTF-8 BOM (`\xEF\xBB\xBF`)**, đảm bảo mở trực tiếp trên Microsoft Excel (Windows/macOS) không bị lỗi bảng mã tiếng Việt.

---

## 6. KẾT QUẢ KIỂM THỬ TỰ ĐỘNG

### 6.1. Kiểm Thử Module Prompt 16 (`scratch/test_admin_dashboard_reports.php`)

Đã xây dựng bộ kiểm thử tự động gồm **26 Test Cases** bao phủ toàn bộ các yêu cầu chức năng và bảo mật:

| Mã kiểm thử | Tên trường hợp kiểm thử | Kết quả | Chi tiết kết quả thực tế |
| :--- | :--- | :---: | :--- |
| `TC01_DASHBOARD_LIVE_DATA` | Admin mở Dashboard -> Dữ liệu trực tiếp từ DB | **PASS** | Trả về đầy đủ số liệu thực tế từ MySQL (Doanh thu tháng, đơn hàng, lịch hẹn). |
| `TC02_DASHBOARD_REVENUE_MATH` | Tính toán số học doanh thu Dashboard chính xác | **PASS** | Tổng doanh thu = Doanh thu sản phẩm + Doanh thu dịch vụ (Hôm nay, Tuần, Tháng). |
| `TC03_DASHBOARD_SEPARATE_PRODUCT_SERVICE` | Tách biệt doanh thu Sản phẩm và Dịch vụ | **PASS** | Doanh số bóc tách riêng biệt, giá trị $\ge 0$. |
| `TC04_PENDING_ORDERS_EXCLUDED` | Đơn hàng chưa thanh toán không tính doanh thu | **PASS** | Loại trừ toàn bộ đơn `unpaid` và `pending` khỏi doanh thu thực nhận. |
| `TC05_REFUNDED_ORDERS_EXCLUDED` | Đơn đã hoàn tiền hoặc đã hủy bị loại trừ | **PASS** | Giao dịch `refunded` và `cancelled` không được tính vào doanh thu. |
| `TC06_DASHBOARD_APPOINTMENT_STATS` | Thống kê số lượng lịch hẹn theo trạng thái | **PASS** | Khớp chính xác với số liệu SELECT COUNT từ bảng `appointments`. |
| `TC07_DASHBOARD_UPCOMING_APPOINTMENTS` | Lấy danh sách 5 lịch hẹn sắp tới | **PASS** | Trả về tối đa 5 ca tương lai sắp xếp theo ngày giờ gần nhất. |
| `TC08_APPOINTMENTS_LIST_ALL` | Admin xem danh sách lịch hẹn phân trang | **PASS** | Phân trang chuẩn xác, tổng số ca hiển thị khớp CSDL. |
| `TC09_APPOINTMENTS_FILTER_EMPLOYEE` | Bộ lọc lịch hẹn theo Kỹ thuật viên | **PASS** | 100% lịch hẹn trả về thuộc đúng ID KTV được chọn. |
| `TC10_APPOINTMENTS_FILTER_STATUS` | Bộ lọc lịch hẹn theo Trạng thái | **PASS** | 100% lịch hẹn trả về khớp với trạng thái yêu cầu (`completed`). |
| `TC11_APPOINTMENTS_DETAIL_SNAPSHOT` | Chi tiết lịch hẹn chứa thông tin snapshot | **PASS** | Tên dịch vụ, thời lượng và đơn giá được trích xuất nguyên vẹn từ `appointment_services`. |
| `TC12_VALID_STATUS_TRANSITION` | Cập nhật trạng thái hợp lệ (`pending` $\rightarrow$ `confirmed`) | **PASS** | Chuyển trạng thái thành công trong CSDL. |
| `TC13_INVALID_STATUS_TRANSITION` | Cập nhật trạng thái không hợp lệ bị từ chối | **PASS** | Chặn nhảy cóc từ `confirmed` sang `completed` mà không qua `in_progress`. |
| `TC14_NO_SHOW_TIME_RULE` | Quy tắc 30 phút cho No-show | **PASS** | Chặn đánh dấu No-show trước khi quá giờ hẹn 30 phút. |
| `TC15_REPORTS_REVENUE_ACCURACY` | Báo cáo doanh thu kỳ lọc chính xác | **PASS** | Tính toán chuẩn xác doanh thu kỳ lọc theo ngày bắt đầu và kết thúc. |
| `TC16_REPORTS_TOP_PRODUCTS` | Thống kê Top 5 sản phẩm bán chạy nhất | **PASS** | Sắp xếp theo số lượng bán và doanh thu thực nhận. |
| `TC17_REPORTS_TOP_SERVICES` | Thống kê Top 5 dịch vụ Spa được đặt nhiều nhất | **PASS** | Sắp xếp theo lượt đặt và doanh thu thực tế. |
| `TC18_REPORTS_EMPLOYEE_PERFORMANCE` | Báo cáo hiệu suất làm việc của KTV | **PASS** | Tính toán đúng ca giao, ca hoàn tất, hủy, vắng và tỷ lệ hoàn thành %. |
| `TC19_REPORTS_DATE_FILTER_PRESETS` | Bộ giải mã khoảng thời gian lọc linh hoạt | **PASS** | Xử lý chính xác các mốc `today`, `7days`, `month`, `custom`. |
| `TC20_REPORTS_EMPTY_STATE` | Kỳ lọc không có dữ liệu trả về 0 an toàn | **PASS** | Xử lý an toàn kỳ rỗng, không xảy ra lỗi chia cho 0 (*division by zero*). |
| `TC21_CUSTOMER_RBAC_FORBIDDEN` | Customer truy cập Admin Portal bị chặn 403 | **PASS** | `RoleMiddleware` chặn vai trò `customer` truy cập vào module Admin. |
| `TC22_STAFF_RBAC_FORBIDDEN` | Staff truy cập Admin Portal bị chặn 403 | **PASS** | `RoleMiddleware` chặn vai trò `staff` truy cập vào module Admin. |
| `TC23_CSRF_PROTECTION` | CSRF Token không hợp lệ bị từ chối | **PASS** | Bắt lỗi bảo vệ an toàn khi token bị thiếu hoặc sai lệch. |
| `TC24_NO_CARTESIAN_DUPLICATE_REVENUE` | Không xảy ra hiện tượng nhân đôi doanh thu | **PASS** | Doanh thu tổng hợp khớp tuyệt đối với tổng `orders.total_price`. |
| `TC25_CSV_EXPORT_UTF8_BOM` | Xuất báo cáo CSV chứa UTF-8 BOM chuẩn | **PASS** | Tệp tin bắt đầu bằng `\xEF\xBB\xBF` và chứa đủ 5 phân mục báo cáo. |
| `TC26_REASSIGN_THERAPIST_VALIDATION` | Xác thực điều phối KTV không hợp lệ | **PASS** | Từ chối chuyển giao ca hẹn sang KTV không tồn tại hoặc không đủ điều kiện. |

**Tổng kết:** **26 / 26 Kiểm thử thành công (100% PASS)**.

---

### 6.2. Kiểm Thử Hồi Quy Toàn Hệ Thống (Prompts 07 – 16)

Tiến hành chạy toàn bộ chuỗi kịch bản kiểm thử tự động của dự án từ Prompt 07 đến Prompt 16 để đảm bảo không phát sinh bất kỳ lỗi hồi quy (*regression bug*) nào:

| Prompt | Module kiểm thử | File kịch bản test | Số ca kiểm thử | Kết quả |
| :---: | :--- | :--- | :---: | :---: |
| **07** | PHP MVC Foundation & Core Architecture | `scratch/test_mvc.php` | 4 | **4 / 4 PASS (100%)** |
| **08** | Authentication, Authorization & RBAC | `scratch/test_auth.php` | 15 | **15 / 15 PASS (100%)** |
| **09** | Product & Category Management | `scratch/test_product_category.php` | 26 | **26 / 26 PASS (100%)** |
| **10** | Shopping Cart, Checkout & Order Management | `scratch/test_shopping_order.php` | 38 | **38 / 38 PASS (100%)** |
| **11** | Payment Management & VietQR Reconciliation | `scratch/test_payment_management.php` | 24 | **24 / 24 PASS (100%)** |
| **12** | Service & Service Category Management | `scratch/test_service_management.php` | 25 | **25 / 25 PASS (100%)** |
| **13** | Employee & Schedule Management | `scratch/test_employee_schedule.php` | 26 | **26 / 26 PASS (100%)** |
| **14** | Appointment Booking System | `scratch/test_appointment_booking.php` | 27 | **27 / 27 PASS (100%)** |
| **15** | Staff Dashboard & Appointment Workflow | `scratch/test_staff_dashboard_workflow.php` | 22 | **22 / 22 PASS (100%)** |
| **16** | Admin Dashboard, Appointments & Reports | `scratch/test_admin_dashboard_reports.php` | 26 | **26 / 26 PASS (100%)** |
| **TỔNG** | **Toàn bộ hệ thống Backend LUMIÈRE SPA** | **10 File kiểm thử tự động** | **233** | **233 / 233 PASS (100%)** |

---

## 7. HƯỚNG DẪN KIỂM THỬ THỦ CÔNG TRÊN TRÌNH DUYỆT (XAMPP)

1. **Khởi động môi trường:**
   - Khởi động Apache và MySQL trên bảng điều khiển XAMPP Control Panel.
   - Truy cập website tại: `http://localhost/CS403/WebSpa`
2. **Đăng nhập với tư cách Quản trị viên (Admin):**
   - URL đăng nhập: `http://localhost/CS403/WebSpa/login`
   - Email: `admin@lumiere.test`
   - Mật khẩu: `Admin@123456`
   - Sau khi đăng nhập thành công, hệ thống tự động chuyển hướng đến `/admin/dashboard`.
3. **Kiểm tra Dashboard vận hành:**
   - Quan sát 4 thẻ KPI doanh thu, đơn hàng, lịch hẹn hôm nay và cảnh báo tồn kho.
   - Rê chuột lên các cột trong biểu đồ 14 ngày để xem chi tiết doanh số Dịch vụ vs Sản phẩm.
   - Nhấp vào "Xem chi tiết" ở bảng lịch hẹn hoặc đơn hàng gần đây.
4. **Kiểm tra Quản lý & Điều phối Lịch hẹn:**
   - Truy cập: `http://localhost/CS403/WebSpa/admin/appointments`
   - Sử dụng thanh lọc để tìm kiếm theo tên khách hàng hoặc lọc trạng thái `pending`.
   - Chuyển sang tab **"Lịch Biểu (Calendar)"** để theo dõi ma trận phân bổ ca theo chuyên viên KTV.
   - Bấm vào một ca hẹn để xem chi tiết: Kiểm tra snapshot dịch vụ, ghi chú sức khỏe, thử nghiệm các nút thao tác trạng thái (`Xác nhận`, `Bắt đầu`, `Hoàn thành`, `Hủy ca`).
   - Thử nghiệm chức năng **Điều phối / Đổi KTV**: Chọn một chuyên viên khác và xác nhận chuyển giao ca hẹn.
5. **Kiểm tra Báo cáo Chiến lược & Xuất CSV:**
   - Truy cập: `http://localhost/CS403/WebSpa/admin/reports`
   - Chọn các mốc lọc thời gian: "Hôm nay", "7 ngày qua", "Tháng này", hoặc chọn khoảng ngày tùy chỉnh và bấm "Lọc".
   - Quan sát bảng Top 5 sản phẩm bán chạy, Top 5 dịch vụ Spa và Báo cáo hiệu suất KTV.
   - Nhấp nút **"Xuất Báo Cáo CSV (Excel)"** để tải về tệp tin `.csv` và mở trực tiếp bằng Microsoft Excel để kiểm tra tính toàn vẹn ký tự tiếng Việt có dấu.
6. **Kiểm tra Phân quyền RBAC:**
   - Đăng xuất tài khoản Admin, đăng nhập bằng tài khoản `staff@lumiere.test` hoặc `customer@lumiere.test`.
   - Cố ý gõ trực tiếp URL `http://localhost/CS403/WebSpa/admin/dashboard` hoặc `http://localhost/CS403/WebSpa/admin/reports`.
   - Hệ thống hiển thị trang lỗi `403 - Quyền Truy Cập Bị Từ Chối` theo chuẩn giao diện LUMIÈRE SPA.

---

## 8. TUYÊN BỐ PHẠM VI & SẴN SÀNG CHO PROMPT TIẾP THEO

- **Tuân thủ giới hạn kỹ thuật:** Không sử dụng bất kỳ thư viện hoặc framework nào ngoài PHP thuần 8.1+, MySQL 8+, PDO, HTML5, Vanilla CSS và JavaScript.
- **Tuân thủ ranh giới phạm vi Prompt 16:** Đã dừng lại tuyệt đối tại đây. Không triển khai trước các tính năng thuộc các Prompt sau:
  - Chưa tích hợp AI Chatbot Google Gemini (Prompt 17).
  - Chưa tích hợp Voucher / Khuyến mãi nâng cao (Prompt 18).
  - Chưa tích hợp Đánh giá & Phản hồi dịch vụ / Review (Prompt 19).
  - Chưa tích hợp Cổng thanh toán trực tuyến qua bên thứ ba (VNPay, MoMo).
- **Trạng thái:** Toàn bộ mã nguồn, cấu trúc CSDL và tài liệu báo cáo của **Prompt 16** đã hoàn tất xuất sắc và sẵn sàng tiếp nhận yêu cầu tiếp theo từ khách hàng.
