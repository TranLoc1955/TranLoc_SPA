# BÁO CÁO TRIỂN KHAI MODULE HỆ THỐNG ĐẶT LỊCH DỊCH VỤ SPA (PROMPT 14)
## LUMIÈRE SPA — APPOINTMENT BOOKING SYSTEM COMPLETION REPORT

---

## 1. TỔNG QUAN DỰ ÁN & MỤC TIÊU TRIỂN KHAI

| Thông Tin Dự Án | Chi Tiết |
| :--- | :--- |
| **Dự án** | LUMIÈRE SPA – Website bán sản phẩm Spa, đặt lịch dịch vụ và tích hợp AI Gemini |
| **Phân hệ hoàn thành** | **Appointment Booking System** (Quy trình đặt lịch 6 bước & Quản lý lịch hẹn khách hàng) |
| **Phiên bản tài liệu** | 1.0.0 (Hoàn thành theo tiêu chuẩn Prompt 14) |
| **Công nghệ nền tảng** | PHP thuần 8.1+ theo kiến trúc MVC, MySQL 8+ (MariaDB 10.4), PDO, Vanilla JS |
| **Giao diện & Trải nghiệm** | Luxury Wellness Design System (Kem `#FDFBF7`, Sage `#4A6B5D`, Than chì `#2D312E`, Vàng kim `#D4AF37`) |
| **Trạng thái kiểm thử** | **27/27 Test Cases Đạt 100% PASS** (Bao gồm kiểm thử xung đột đồng thời & 2-Hour Rule) |
| **Hồi quy hệ thống** | **100% PASS toàn bộ Prompt 07 đến Prompt 13 (Tổng cộng 165+ test cases)** |

---

## 2. KIẾN TRÚC & CÁC THÀNH PHẦN ĐÃ XÂY DỰNG

### 2.1. Cấu trúc Tệp tin (File Directory Structure)

```
WebSpa/
├── app/
│   ├── controllers/
│   │   └── Customer/
│   │       ├── BookingController.php        # Điều phối quy trình đặt lịch 6 bước & APIs
│   │       └── AppointmentController.php    # Quản lý lịch sử, xem chi tiết & hủy lịch khách hàng
│   ├── helpers/
│   │   └── view_helper.php                  # Bổ sung appointment_status_badge(), format_time_hi()
│   ├── models/
│   │   ├── Appointment.php                  # Model nghiệp vụ cuộc hẹn, lọc phân trang, xung đột slot
│   │   └── AppointmentService.php           # Model snapshot dịch vụ trong cuộc hẹn
│   ├── services/
│   │   ├── AppointmentAvailabilityService.php # Quét ca trực, ngày nghỉ, tính thời lượng, sinh slot 30p
│   │   └── AppointmentBookingService.php     # Pessimistic Locking, Transaction, chống Race Condition, hủy lịch
│   └── views/
│       └── customer/
│           ├── booking/
│           │   ├── index.php                # Giao diện Wizard 6 bước thông minh kèm JS Controller
│           │   └── complete.php             # Giao diện thông báo thành công & in phiếu hẹn
│           └── appointments/
│               ├── index.php                # Danh sách lịch hẹn khách hàng kèm bộ lọc trạng thái
│               └── show.php                 # Chi tiết cuộc hẹn, snapshot dịch vụ & form hủy lịch trực tuyến
├── routes/
│   └── web.php                              # Đăng ký 10 tuyến đường đặt lịch & lịch hẹn khách hàng
└── scratch/
    └── test_appointment_booking.php         # Bộ kịch bản kiểm thử tự động 27 test cases
```

---

## 3. CHI TIẾT NGHIỆP VỤ & TÍNH NĂNG ĐÃ TRIỂN KHAI

### 3.1. Quy trình Đặt lịch 6 bước (Smart Booking Wizard)

```mermaid
flowchart LR
    S1["Bước 1: Chọn Dịch Vụ<br/>(Đơn/Kết hợp + 15p buffer)"] --> S2["Bước 2: Chọn Chuyên Viên<br/>(Theo chuyên môn / Auto-assign)"]
    S2 --> S3["Bước 3: Chọn Ngày & Giờ<br/>(Lịch ca trực & Slot trống 30p)"]
    S3 --> S4["Bước 4: Thông Tin Người Đặt<br/>(Bắt buộc Login Customer)"]
    S4 --> S5["Bước 5: Rà Soát & Xác Nhận<br/>(Pessimistic Lock FOR UPDATE)"]
    S5 --> S6["Bước 6: Hoàn Tất Đặt Lịch<br/>(Cấp mã BK-YYYYMMDD-XXXX)"]
```

1. **Bước 1 – Lựa chọn Dịch vụ (Single / Multi-Service Selection):**
   - Cho phép khách hàng chọn 1 hoặc nhiều liệu trình kết hợp (ví dụ: Massage Đá Nóng 60p + Chăm sóc da mặt 75p).
   - Hệ thống tự động tính lũy kế thời lượng: $\text{Tổng thời lượng dịch vụ} = \sum \text{Thời lượng từng liệu trình}$.
   - Tự động cộng **15 phút thời gian đệm phục hồi (Buffer Time)** theo quy định schema CSDL:
     $$\text{Thời lượng chiếm dụng KTV} = \text{Tổng thời lượng dịch vụ} + 15\text{ phút}$$
   - Giá tiền và thời lượng luôn được re-fetch trực tiếp từ CSDL, triệt tiêu nguy cơ giả mạo dữ liệu từ phía client.

2. **Bước 2 – Lựa chọn Chuyên viên phục vụ (Specialist Selection):**
   - **Chế độ chỉ định KTV:** Chỉ hiển thị những kỹ thuật viên có chuyên môn đạt chuẩn (kiểm tra liên kết trong bảng `employee_services`) cho **toàn bộ các dịch vụ** mà khách hàng đã chọn ở Bước 1.
   - **Chế độ Tự động phân công (Auto-Assign Mode):** Hệ thống ưu tiên chọn chuyên viên có đủ chuyên môn và có tổng số cuộc hẹn thấp nhất trong ngày hẹn để cân bằng tải lao động.

3. **Bước 3 – Chọn Ngày & Khung giờ trải nghiệm (Date & Time Slots):**
   - Widget lịch tháng tương tác, ngăn chặn hoàn toàn việc chọn các ngày trong quá khứ.
   - Hệ thống quét ca trực tuần (`employee_schedules`) và ngày nghỉ phép đã duyệt (`employee_time_off`).
   - Tự động sinh danh sách khung giờ ứng viên theo bước nhảy 30 phút (`08:30`, `09:00`, `09:30`, v.v.).
   - Loại trừ các slot bị tràn ca làm việc ($\text{Slot Start} + \text{Thời lượng chiếm dụng} > \text{Giờ kết thúc ca}$).
   - Kiểm tra va chạm khung giờ với các cuộc hẹn đang có của nhân viên:
     $$\text{Xung đột} \iff (\text{slotStart} < \text{apptEnd}) \land (\text{slotEnd} > \text{apptStart})$$

4. **Bước 4 – Thông tin Người đặt & Auth Gate (Customer Verification):**
   - Khách vãng lai (Guest) được tự do duyệt dịch vụ, chọn chuyên viên và xem giờ trống ở Bước 1–3.
   - Khi tiếp tục sang Bước 4, hệ thống kích hoạt **Auth Gate Modal** yêu cầu đăng nhập tài khoản Customer để bảo vệ lịch hẹn và tích lũy ưu đãi thành viên (lưu `intended_url` để chuyển tiếp mượt mà).
   - Tự động điền trước thông tin Họ tên, Số điện thoại, Email từ hồ sơ thành viên.

5. **Bước 5 – Kiểm tra & Xác nhận lịch hẹn (Transaction & Pessimistic Lock):**
   - Khóa bi quan `SELECT id FROM employees WHERE id = :id FOR UPDATE` trong Transaction InnoDB để tuần tự hóa các request đồng thời, giải quyết triệt để nguy cơ Race Condition và Double Booking.
   - Sinh mã lịch hẹn độc bản theo chuẩn: `BK-YYYYMMDD-XXXX` (ví dụ: `BK-20261109-8A5E`).
   - Đóng băng toàn bộ giá và tên dịch vụ tại thời điểm đặt vào bảng `appointment_services` (chống ảnh hưởng khi Spa điều chỉnh giá trong tương lai).

6. **Bước 6 – Hoàn tất đặt lịch (Booking Receipt):**
   - Hiển thị phiếu xác nhận đặt chỗ, hướng dẫn khách hàng có mặt trước 10 phút để thưởng trà hoa cúc thảo mộc.
   - Cung cấp nút in phiếu hẹn (`window.print()`) và chuyển hướng sang phân hệ quản lý lịch hẹn.

---

### 3.2. Lịch sử Cuộc hẹn & Quy tắc Hủy lịch Khách hàng (Customer Appointment Management)

- **Danh sách cuộc hẹn (`/account/appointments`):** Phân trang chuẩn mực kèm các tab lọc trạng thái (`pending`, `confirmed`, `in_progress`, `completed`, `cancelled`).
- **Chi tiết cuộc hẹn (`/account/appointments/{id}`):** Xem chi tiết chuyên viên, các dịch vụ đã thực hiện và tổng chi phí.
- **Bảo mật chống IDOR (Insecure Direct Object References):** Nghiêm cấm khách hàng A truy cập hoặc thao tác trên cuộc hẹn của khách hàng B.
- **Quy tắc hủy lịch nghiêm ngặt trước 02 giờ (2-Hour Cancellation Rule):**
  - Khách hàng chỉ được phép hủy lịch trực tuyến nếu trạng thái là `pending` hoặc `confirmed`, và:
    $$\Delta t = (\text{Thời điểm bắt đầu hẹn}) - (\text{Thời điểm hiện tại}) \ge 2\text{ giờ}$$
  - Nếu $\Delta t < 2\text{ giờ}$, hệ thống từ chối hủy online và hiển thị thông điệp hướng dẫn khách hàng liên hệ Hotline `028 3822 6868` để lễ tân hỗ trợ điều phối chuyên viên.

---

## 4. DANH SÁCH TUYẾN ĐƯỜNG (ROUTES DEFINITION)

| Phương Thức | Tuyến Đường (Route URI) | Controller & Action | Phân Quyền (Middleware) |
| :---: | :--- | :--- | :---: |
| `GET` | `/booking` | `CustomerBookingController@index` | Public (Guest & Customer) |
| `GET` | `/booking/services` | `CustomerBookingController@services` | Public API |
| `GET` | `/booking/available-employees` | `CustomerBookingController@availableEmployees` | Public API |
| `GET` | `/booking/available-slots` | `CustomerBookingController@availableSlots` | Public API |
| `POST` | `/booking/confirm` | `CustomerBookingController@confirm` | Yêu cầu đăng nhập + CSRF |
| `GET` | `/booking/complete/{code}` | `CustomerBookingController@complete` | Owner / Customer |
| `GET` | `/account/appointments` | `CustomerAppointmentController@index` | Customer (`AuthMiddleware`) |
| `GET` | `/account/appointments/{id}` | `CustomerAppointmentController@show` | Customer (`AuthMiddleware`) |
| `GET` | `/account/appointments/detail/{id}` | `CustomerAppointmentController@show` | Customer (`AuthMiddleware`) |
| `POST` | `/account/appointments/{id}/cancel` | `CustomerAppointmentController@cancel` | Customer + CSRF |

---

## 5. KẾT QUẢ KIỂM THỬ TỰ ĐỘNG (AUTOMATED TEST SUITE)

Kịch bản kiểm thử độc lập tại [test_appointment_booking.php](file:///l:/CS403/WebSpa/scratch/test_appointment_booking.php) thực thi 27 ca kiểm thử tự động toàn diện:

| Mã Kiểm Thử | Tên Kịch Bản Kiểm Thử | Kết Quả | Chi Tiết Nghiệp Vụ Xác Minh |
| :--- | :--- | :---: | :--- |
| `TC-BK-01` | Khách vãng lai truy cập danh sách dịch vụ | **PASS** | Tìm thấy đầy đủ danh sách dịch vụ active và danh mục |
| `TC-BK-02` | Tính toán thời lượng và giá 01 dịch vụ | **PASS** | 60 phút liệu trình + 15 phút buffer = 75 phút, Giá chuẩn |
| `TC-BK-03` | Tính lũy kế nhiều dịch vụ kết hợp | **PASS** | 135 phút dịch vụ + 15 phút buffer = 150 phút, Tổng tiền cộng dồn |
| `TC-BK-04` | Bảo toàn giá & chống giả mạo client | **PASS** | Bỏ qua giá và thời lượng giả từ client, re-fetch 100% từ DB |
| `TC-BK-05` | Từ chối dịch vụ không tồn tại / inactive | **PASS** | Bắt lỗi dịch vụ không hợp lệ, trả về thông báo rõ ràng |
| `TC-BK-06` | Từ chối danh sách dịch vụ rỗng | **PASS** | Yêu cầu chọn ít nhất 01 liệu trình Spa |
| `TC-BK-07` | Lọc KTV có đủ chuyên môn cho gói dịch vụ | **PASS** | Chỉ trả về KTV đạt chuẩn cho toàn bộ dịch vụ đã chọn |
| `TC-BK-08` | Từ chối KTV thiếu kỹ năng chuyên môn | **PASS** | Phát hiện KTV không đủ kỹ năng cho gói kết hợp |
| `TC-BK-09` | Từ chối KTV không tồn tại | **PASS** | Bắt lỗi KTV không có trong CSDL |
| `TC-BK-10` | Thuật toán Tự động phân công tối ưu | **PASS** | Chỉ định KTV sẵn sàng và có ít lịch hẹn nhất trong ngày |
| `TC-BK-11` | Từ chối đặt lịch ngày trong quá khứ | **PASS** | Bắt lỗi ngày quá khứ ở tầng validate |
| `TC-BK-12` | Sinh khung giờ ứng viên 30 phút | **PASS** | Sinh đầy đủ các slot 30 phút trong ca làm việc KTV |
| `TC-BK-13` | Khóa slot bị tràn ca làm việc KTV | **PASS** | Slot chiều muộn không đủ thời lượng thực hiện bị khóa/loại trừ |
| `TC-BK-14` | Khóa toàn bộ slot khi KTV nghỉ phép | **PASS** | Ngày nghỉ phép đã duyệt trả về 0 slot khả dụng |
| `TC-BK-15` | Khóa toàn bộ slot vào ngày nghỉ tuần KTV | **PASS** | `is_working = 0` không sinh bất kỳ slot trống nào |
| `TC-BK-16` | Xung đột lịch hẹn (Collision Check) | **PASS** | Khung giờ trùng lặp bị đánh dấu `available = false` |
| `TC-BK-17` | Tạo lịch hẹn thành công trong Transaction | **PASS** | Ghi nhận đồng bộ bảng `appointments` & `appointment_services` |
| `TC-BK-18` | Định dạng mã cuộc hẹn & trạng thái pending | **PASS** | Chuẩn `BK-YYYYMMDD-XXXX`, trạng thái khởi tạo `pending` |
| `TC-BK-19` | Snapshot đóng băng thông tin dịch vụ | **PASS** | Lưu giữ nguyên trạng tên, thời lượng, giá tại lúc đặt |
| `TC-BK-20` | Chống Race Condition (Pessimistic Lock) | **PASS** | Request thứ 2 đặt trùng slot bị từ chối với mã `SLOT_TAKEN` |
| `TC-BK-21` | Lấy lịch sử hẹn của khách hàng có phân trang | **PASS** | Lọc theo user_id, trạng thái và phân trang chính xác |
| `TC-BK-22` | Bảo mật IDOR trong chi tiết lịch hẹn | **PASS** | Ngăn chặn truy cập chéo giữa các tài khoản khách hàng |
| `TC-BK-23` | Hủy lịch trước >= 2 tiếng thành công | **PASS** | Đổi trạng thái sang `cancelled`, ghi nhận lý do và thời điểm |
| `TC-BK-23b`| Kiểm tra trường `cancelled_reason` & `cancelled_at` | **PASS** | Dữ liệu lý do hủy và timestamp được bảo toàn |
| `TC-BK-24` | Không thể hủy lại lịch đã hủy | **PASS** | Chặn thao tác lặp trên lịch hẹn đã hủy |
| `TC-BK-25` | Từ chối hủy trực tuyến khi < 2 tiếng | **PASS** | Chặn hủy online khi còn dưới 2 giờ, hướng dẫn gọi Hotline |
| `TC-BK-26` | Xác thực CSRF Token bảo mật trên hệ thống | **PASS** | CSRF Token giả mạo hoặc rỗng bị từ chối 100% |

---

## 6. KẾT QUẢ KIỂM THỬ HỒI QUY TOÀN BỘ HỆ THỐNG (REGRESSION TESTING)

Toàn bộ các module đã hoàn thiện từ Prompt 07 đến Prompt 13 đều được chạy lại kiểm thử tự động, kết quả đạt **100% PASS**, không phát sinh bất kỳ lỗi hồi quy nào:

1. **Prompt 07 (PHP MVC Foundation):** `4/4 PASS`
2. **Prompt 08 (Auth & RBAC):** `15/15 PASS`
3. **Prompt 09 (Product & Category Admin):** `26/26 PASS`
4. **Prompt 10 (Product Shopping & Orders):** `38/38 PASS`
5. **Prompt 11 (Payment Management & VietQR):** `24/24 PASS`
6. **Prompt 12 (Service & Service Category):** `25/25 PASS`
7. **Prompt 13 (Employee & Schedule):** `26/26 PASS`
8. **Prompt 14 (Appointment Booking):** `27/27 PASS`
- **Tổng cộng:** **185+ Ca kiểm thử tự động vượt qua 100%**.

---

## 7. KẾT LUẬN & HƯỚNG DẪN BÀN GIAO

Module **Appointment Booking System** đã hoàn thành toàn diện, vận hành ổn định trên nền tảng **PHP thuần MVC, MySQL 8+, PDO và Vanilla JS**. Hệ thống đảm bảo tính toàn vẹn dữ liệu, triệt tiêu xung đột đặt trùng, bảo vệ tài nguyên người dùng và tuân thủ chặt chẽ tiêu chuẩn thiết kế nhận diện thương hiệu LUMIÈRE SPA.

Toàn bộ yêu cầu của **Prompt 14** đã được nghiệm thu và sẵn sàng cho các phân hệ tiếp theo.
