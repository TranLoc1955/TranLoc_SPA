# TÀI LIỆU ĐẶC TẢ YÊU CẦU PHẦN MỀM (SRS)
## HỆ THỐNG QUẢN LÝ DỊCH VỤ SPA & THƯƠNG MẠI ĐIỆN TỬ — LUMIÈRE SPA

---

### BẢNG THEO DÕI LỊCH SỬ THAY ĐỔI TÀI LIỆU

| Phiên bản | Ngày cập nhật | Người thực hiện | Mô tả nội dung thay đổi |
| :--- | :--- | :--- | :--- |
| **1.0.0** | 09/11/2026 | BA / Software Architect | Khởi tạo tài liệu SRS đầy đủ cho dự án LUMIÈRE SPA |

---

## MỤC LỤC

1. [Giới thiệu dự án](#1-giới-thiệu-dự-án)
   - 1.1. [Mục đích xây dựng hệ thống](#11-mục-đích-xây-dựng-hệ-thống)
   - 1.2. [Bài toán thực tế cần giải quyết](#12-bài-toán-thực-tế-cần-giải-quyết)
   - 1.3. [Phạm vi dự án](#13-phạm-vi-dự-án)
   - 1.4. [Mục tiêu chính và mục tiêu phụ](#14-mục-tiêu-chính-và-mục-tiêu-phụ)
   - 1.5. [Đối tượng sử dụng](#15-đối-tượng-sử-dụng)
   - 1.6. [Thuật ngữ và định nghĩa](#16-thuật-ngữ-và-định-nghĩa)
2. [Phân tích Actor và Ma trận phân quyền](#2-phân-tích-actor-và-ma-trận-phân-quyền)
   - 2.1. [Danh sách Actor](#21-danh-sách-actor)
   - 2.2. [Ma trận phân quyền chi tiết (RBAC Matrix)](#22-ma-trận-phân-quyền-chi-tiết-rbac-matrix)
3. [Yêu cầu chức năng (Functional Requirements - FR)](#3-yêu-cầu-chức-năng-functional-requirements---fr)
   - 3.1. [Nhóm 1: Authentication & Authorization](#nhóm-1-authentication--authorization)
   - 3.2. [Nhóm 2: User Profile Management](#nhóm-2-user-profile-management)
   - 3.3. [Nhóm 3: Product Management](#nhóm-3-product-management)
   - 3.4. [Nhóm 4: Category Management](#nhóm-4-category-management)
   - 3.5. [Nhóm 5: Shopping Cart](#nhóm-5-shopping-cart)
   - 3.6. [Nhóm 6: Checkout & Order Management](#nhóm-6-checkout--order-management)
   - 3.7. [Nhóm 7: Payment Management](#nhóm-7-payment-management)
   - 3.8. [Nhóm 8: Spa Service Management](#nhóm-8-spa-service-management)
   - 3.9. [Nhóm 9: Employee Management](#nhóm-9-employee-management)
   - 3.10. [Nhóm 10: Employee Schedule Management](#nhóm-10-employee-schedule-management)
   - 3.11. [Nhóm 11: Appointment Booking](#nhóm-11-appointment-booking)
   - 3.12. [Nhóm 12: Voucher & Promotion](#nhóm-12-voucher--promotion)
   - 3.13. [Nhóm 13: Review & Rating](#nhóm-13-review--rating)
   - 3.14. [Nhóm 14: AI Chatbot](#nhóm-14-ai-chatbot)
   - 3.15. [Nhóm 15: Notification](#nhóm-15-notification)
   - 3.16. [Nhóm 16: Dashboard & Reporting](#nhóm-16-dashboard--reporting)
   - 3.17. [Nhóm 17: Activity Log](#nhóm-17-activity-log)
   - 3.18. [Nhóm 18: Search & Filtering](#nhóm-18-search--filtering)
4. [Yêu cầu chi tiết AI Chatbot (Gemini Integration)](#4-yêu-cầu-chi-tiết-ai-chatbot-gemini-integration)
5. [Quy tắc nghiệp vụ Đặt lịch (Appointment Booking Business Rules)](#5-quy-tắc-nghiệp-vụ-đặt-lịch-appointment-booking-business-rules)
6. [Quy tắc nghiệp vụ Thương mại điện tử (E-commerce Business Rules)](#6-quy-tắc-nghiệp-vụ-thương-mại-điện-tử-e-commerce-business-rules)
7. [Yêu cầu phi chức năng (Non-Functional Requirements - NFR)](#7-yêu-cầu-phi-chức-năng-non-functional-requirements---nfr)
8. [Đặc tả Use Case chi tiết (Use Case Specifications)](#8-đặc-tả-use-case-chi-tiết-use-case-specifications)
9. [Bảng tổng hợp Quy tắc nghiệp vụ (Business Rules Summary - BR)](#9-bảng-tổng-hợp-quy-tắc-nghiệp-vụ-business-rules-summary---br)
10. [Phạm vi dự án (In-Scope & Out-of-Scope)](#10-phạm-vi-dự-án-in-scope--out-of-scope)
11. [Câu hỏi mở & Giả định kỹ thuật (Open Questions & Assumptions)](#11-câu-hỏi-mở--giả-định-kỹ-thuật-open-questions--assumptions)

---

## 1. GIỚI THIỆU DỰ ÁN

### 1.1. Mục đích xây dựng hệ thống
Dự án **LUMIÈRE SPA** hướng tới xây dựng một nền tảng số hóa toàn diện, đồng nhất phục vụ cho một cơ sở Spa cao cấp duy nhất. Hệ thống kết hợp ba trụ cột chính:
1. **Trải nghiệm khách hàng sang trọng trực tuyến**: Giới thiệu thương hiệu, quảng bá dịch vụ trị liệu/thư giãn và bán lẻ các dòng mỹ phẩm chăm sóc da cao cấp chuẩn Spa.
2. **Hệ thống đặt lịch thông minh (Smart Appointment Booking)**: Tự động hóa quy trình chọn dịch vụ, lựa chọn chuyên viên (KTV), kiểm tra lịch trống và tránh trùng lịch theo thời gian thực.
3. **Trung tâm điều hành và quản trị (Admin & Staff Operation)**: Quản lý tối ưu ca làm việc của kỹ thuật viên, theo dõi xử lý lịch hẹn, đơn hàng thương mại điện tử, kho hàng, khuyến mại và báo cáo doanh thu.
4. **Tích hợp Trợ lý ảo AI (Gemini AI Chatbot)**: Tư vấn bán hàng và chăm sóc khách hàng 24/7 với dữ liệu được neo (grounding) chính xác từ cơ sở dữ liệu thực tế.

### 1.2. Bài toán thực tế cần giải quyết
Trước khi xây dựng hệ thống, Spa gặp phải các vấn đề vận hành thủ công:
- **Tắc nghẽn đặt lịch**: Khách hàng gọi điện/nhắn tin qua fanpage, nhân viên dễ ghi nhận trùng khung giờ, sai lệch thời gian chuẩn bị của kỹ thuật viên, hoặc bỏ sót yêu cầu của khách.
- **Rời rạc giữa bán hàng và dịch vụ**: Bán mỹ phẩm chăm sóc tại nhà tách biệt với hồ sơ liệu trình dịch vụ, gây khó khăn trong việc tư vấn cá nhân hóa.
- **Tốn nhân lực trực tổng đài**: Khách hàng thường hỏi đi hỏi lại thông tin bảng giá, mô tả liệu trình, giờ mở cửa và kiểm tra tình trạng còn lịch.
- **Khó khăn trong phân bổ nguồn lực**: Quản lý không có công cụ trực quan để điều phối ca làm việc, dẫn đến tình trạng kỹ thuật viên lúc quá tải, lúc nhàn rỗi.

### 1.3. Phạm vi dự án
- **Quy mô triển khai**: Dành riêng cho **01 cơ sở Spa duy nhất**. Hệ thống không thiết kế kiến trúc đa chi nhánh (multi-branch) và không phải nền tảng sàn nhiều Spa (multi-tenant marketplace).
- **Phân hệ người dùng**: Gồm 3 phân hệ trực quan: Customer Portal (Web khách hàng), Staff Portal (Dashboard nhân viên/kỹ thuật viên), và Admin Portal (Bảng điều khiển quản trị viên).
- **Hạ tầng công nghệ**: Backend PHP thuần mô hình MVC, Database MySQL 8.0+, Frontend HTML5/CSS3/JavaScript thuần, tích hợp Gemini API thông qua Backend PHP cURL/PDO an toàn.

### 1.4. Mục tiêu chính và mục tiêu phụ
- **Mục tiêu chính**:
  - Tự động hóa 100% quy trình tìm kiếm và đặt lịch hẹn dịch vụ Spa theo thời gian thực.
  - Vận hành trơn tru kênh bán lẻ mỹ phẩm (E-commerce) với quy trình duyệt đơn và thanh toán minh bạch.
  - Giảm thiểu 80% thời gian trả lời các câu hỏi lặp lại của khách hàng nhờ Trợ lý AI Gemini.
  - Quản lý ca làm việc của kỹ thuật viên khoa học, loại bỏ hoàn toàn tình trạng đặt trùng lịch (double-booking).
- **Mục tiêu phụ**:
  - Xây dựng hình ảnh thương hiệu Spa sang trọng (*Luxury Wellness & Minimalist*) trên môi trường số.
  - Thu thập đánh giá minh bạch từ khách hàng đã trải nghiệm dịch vụ/sản phẩm thực tế.
  - Cung cấp số liệu thống kê doanh thu và tần suất dịch vụ chính xác giúp chủ Spa đưa ra quyết định kinh doanh.

### 1.5. Đối tượng sử dụng
1. **Khách hàng (Customer)**: Người có nhu cầu tìm hiểu dịch vụ Spa, đặt lịch hẹn thư giãn, mua sắm sản phẩm chăm sóc da và nhận tư vấn tự động qua AI.
2. **Nhân viên / Kỹ thuật viên (Staff)**: Chuyên viên trị liệu tại Spa, cần theo dõi ca làm việc, tiếp nhận danh sách khách hàng được phân công và cập nhật tiến độ lịch hẹn.
3. **Quản trị viên (Admin)**: Chủ Spa hoặc Quản lý cấp cao, toàn quyền điều phối nhân sự, dịch vụ, sản phẩm, khuyến mãi, đơn hàng, cấu hình AI và kiểm soát báo cáo doanh thu.

### 1.6. Thuật ngữ và định nghĩa

| Thuật ngữ | Tên tiếng Anh đầy đủ | Định nghĩa trong hệ thống LUMIÈRE SPA |
| :--- | :--- | :--- |
| **Actor** | System Actor | Vai trò người dùng tương tác trực tiếp với hệ thống (Customer, Staff, Admin). |
| **Booking / Appointment**| Service Appointment | Lịch hẹn dịch vụ Spa của khách hàng, bao gồm 1 hoặc nhiều dịch vụ, được gán cho 1 nhân viên trong một khung giờ xác định. |
| **Service Duration** | Duration (Minutes) | Thời lượng thực hiện của một dịch vụ Spa (tính bằng phút, ví dụ: 45p, 60p, 90p). |
| **Buffer Time** | Turnaround / Transition Time | Thời gian đệm nghỉ ngơi/chuẩn bị phòng giữa 2 lượt khách của kỹ thuật viên (mặc định: 15 phút). |
| **Slot** | Time Slot | Khung giờ hợp lệ có thể bắt đầu dịch vụ, thỏa mãn ca làm việc và không trùng với lịch hẹn khác. |
| **Double-booking** | Overlapping Booking | Hiện tượng xung đột khi 2 khách hàng bị gán vào cùng 1 kỹ thuật viên trong khoảng thời gian trùng nhau. |
| **Snapshot Price** | Historical Price Capture | Giá trị sản phẩm/dịch vụ tại thời điểm tạo đơn/lịch hẹn, không bị ảnh hưởng bởi các thay đổi giá sau này. |
| **COD** | Cash on Delivery | Hình thức thanh toán bằng tiền mặt khi nhận hàng tại nhà. |
| **Bank Transfer** | Manual Wire Transfer | Hình thức chuyển khoản ngân hàng, khách hàng quét mã QR/chuyển khoản và Admin đối soát thủ công. |
| **Grounding** | AI Context Grounding | Cơ chế cung cấp dữ liệu thực tế từ Database vào prompt gửi tới Gemini API để chống ảo giác (Anti-hallucination). |
| **RBAC** | Role-Based Access Control | Cơ chế kiểm soát quyền truy cập dựa trên vai trò ở tầng Backend. |

---

## 2. PHÂN TÍCH ACTOR VÀ MA TRẬN PHÂN QUYỀN

### 2.1. Danh sách Actor
Hệ thống LUMIÈRE SPA hỗ trợ chính xác 3 vai trò:
1. **Customer**: Người dùng công khai trên website hoặc người dùng đã tạo tài khoản khách hàng.
2. **Staff**: Nhân viên/Kỹ thuật viên trị liệu được Admin cấp tài khoản.
3. **Admin**: Quản trị viên cấp cao nhất của hệ thống.

*Lưu ý kiến trúc*: Khách vãng lai chưa đăng nhập (Guest) được xếp vào tập con của Customer với các quyền công khai (Xem thông tin, tra cứu sản phẩm, hỏi Chatbot). Khi tiến hành Checkout hoặc Xác nhận Đặt lịch, hệ thống yêu cầu đăng nhập hoặc tự động tạo tài khoản Customer.

### 2.2. Ma trận phân quyền chi tiết (RBAC Matrix)

Ký hiệu:
- **`CRUD`**: Toàn quyền (Create, Read, Update, Delete).
- **`R`**: Chỉ đọc / Xem (Read only).
- **`U`**: Cập nhật hạn chế theo phạm vi tài khoản của chính mình (Self-Update).
- **`C`**: Tạo mới trong phạm vi cá nhân (Create).
- **`-`**: Không có quyền (Bị chặn ở tầng Backend/Middleware).

| Phân hệ / Nghiệp vụ chức năng | Guest | Customer | Staff | Admin | Ghi chú phạm vi Backend |
| :--- | :---: | :---: | :---: | :---: | :--- |
| **Xem Trang chủ, Giới thiệu, Sản phẩm, Dịch vụ** | R | R | R | R | Công khai toàn bộ |
| **Đăng ký tài khoản (Customer)** | C | - | - | - | Chỉ cho phép tạo role `customer` |
| **Đăng nhập / Đăng xuất** | C | C | C | C | Phân tách Session theo role |
| **Quản lý Profile cá nhân** | - | R, U | R, U | R, U | Chỉ sửa thông tin cá nhân của chính mình |
| **Thêm giỏ hàng, Giỏ hàng** | R, C, U | R, C, U | - | - | Staff/Admin không thao tác mua hàng trên cùng phiên |
| **Tạo đơn hàng (Checkout)** | - | C | - | - | Yêu cầu tài khoản Customer |
| **Xem lịch sử đơn hàng của mình** | - | R | - | - | Chỉ xem đơn hàng khớp với `user_id` |
| **Quản lý toàn bộ đơn hàng** | - | - | - | CRUD | Admin xem, duyệt, đổi trạng thái |
| **Đặt lịch hẹn Spa (Booking)** | - | C | - | - | Customer tạo và xác nhận lịch hẹn |
| **Xem lịch hẹn của chính mình** | - | R | - | - | Lọc theo `user_id` của Customer |
| **Hủy lịch hẹn của mình (Theo quy tắc BR)** | - | U | - | - | Chỉ hủy khi còn trước giờ hẹn tối thiểu 2h |
| **Xem Dashboard cá nhân Staff** | - | - | R | - | Thống kê số lịch hẹn trong ngày/tuần |
| **Xem Lịch làm việc được phân công** | - | - | R | - | Chỉ xem ca trực của bản thân |
| **Xem Lịch hẹn được phân công** | - | - | R | - | Chỉ xem lịch hẹn gán cho `staff_id` của mình |
| **Cập nhật trạng thái lịch hẹn** | - | - | U | CRUD | Staff chỉ đổi: *In Progress*, *Completed*; Admin toàn quyền |
| **Quản lý danh mục & Sản phẩm** | - | - | - | CRUD | Chỉ Admin có quyền quản lý |
| **Quản lý danh mục & Dịch vụ Spa** | - | - | - | CRUD | Chỉ Admin có quyền quản lý |
| **Quản lý Tài khoản (User & Staff)** | - | - | - | CRUD | Tạo tài khoản Staff, Khóa/Mở tài khoản |
| **Quản lý Lịch làm việc & Ngày nghỉ** | - | - | - | CRUD | Phân ca cho Staff, chốt ngày nghỉ của Spa |
| **Quản lý Voucher & Khuyến mãi** | - | R (Xem) | - | CRUD | Customer chỉ xem/áp dụng mã hợp lệ |
| **Đánh giá Sản phẩm / Dịch vụ** | - | C, R | - | CRUD | Khách hàng chỉ đánh giá đơn/lịch đã Hoàn thành |
| **Sử dụng AI Chatbot** | C, R | C, R | - | R | Khách hàng tương tác; Admin xem nhật ký chat |
| **Báo cáo & Thống kê doanh thu** | - | - | - | R | Doanh thu đơn hàng, dịch vụ, hiệu suất KTV |
| **Nhật ký hoạt động (Activity Logs)** | - | - | - | R | Ghi vết hành động nhạy cảm trên hệ thống |

---

## 3. YÊU CẦU CHỨC NĂNG (FUNCTIONAL REQUIREMENTS - FR)

### Nhóm 1: Authentication & Authorization

#### FR-AUTH-001: Đăng ký tài khoản Khách hàng
- **Mô tả**: Cho phép khách hàng mới đăng ký tài khoản bằng Họ tên, Email, Số điện thoại và Mật khẩu.
- **Actor**: Guest / Customer.
- **Điều kiện tiên quyết**: Chưa đăng nhập hệ thống.
- **Luồng xử lý chính**:
  1. Người dùng truy cập trang Đăng ký, nhập đầy đủ Họ tên, Email, SĐT, Mật khẩu và Xác nhận mật khẩu.
  2. Người dùng nhấn nút "Đăng ký".
  3. Hệ thống kiểm tra hợp lệ: Email đúng định dạng, SĐT hợp lệ (10 chữ số), Mật khẩu tối thiểu 8 ký tự, khớp xác nhận.
  4. Hệ thống kiểm tra trùng lặp Email và SĐT trong cơ sở dữ liệu.
  5. Hệ thống băm mật khẩu bằng thuật toán an toàn (`password_hash` với `PASSWORD_DEFAULT` / BCRYPT/Argon2ID).
  6. Tạo bản ghi mới trong bảng `users` với role mặc định là `customer`, trạng thái `active`.
  7. Tự động thiết lập phiên đăng nhập (Session) hoặc điều hướng tới trang Đăng nhập kèm thông báo thành công.
- **Luồng ngoại lệ**:
  - *Email hoặc SĐT đã tồn tại*: Báo lỗi cụ thể "Email hoặc Số điện thoại đã được đăng ký".
  - *Dữ liệu không hợp lệ*: Giữ lại các trường đã nhập (trừ mật khẩu) và hiển thị thông báo lỗi tương ứng tại từng trường.
- **Kết quả**: Tài khoản Customer mới được tạo và lưu trữ an toàn trong Database.
- **Mức độ ưu tiên**: High.

#### FR-AUTH-002: Đăng nhập hệ thống đa vai trò
- **Mô tả**: Xác thực người dùng (Customer, Staff, Admin) bằng Email/SĐT và Mật khẩu, điều hướng đúng Dashboard theo quyền.
- **Actor**: Guest / Khách hàng / Nhân viên / Quản trị viên.
- **Điều kiện tiên quyết**: Đã có tài khoản đang ở trạng thái `active`.
- **Luồng xử lý chính**:
  1. Người dùng nhập Email (hoặc SĐT) và Mật khẩu.
  2. Hệ thống kiểm tra định dạng và truy vấn bản ghi tương ứng từ database.
  3. Sử dụng `password_verify` để so khớp mật khẩu đã băm.
  4. Kiểm tra trạng thái tài khoản: Nếu `status != 'active'` -> Chặn đăng nhập.
  5. Khởi tạo phiên làm việc bảo mật (gọi `session_regenerate_id(true)` chống Session Fixation).
  6. Lưu thông tin danh tính vào Session: `user_id`, `role`, `full_name`, `email`.
  7. Điều hướng dựa trên role:
     - `admin` -> `/admin/dashboard`
     - `staff` -> `/staff/dashboard`
     - `customer` -> Trang chủ hoặc trang yêu cầu trước đó.
- **Luồng ngoại lệ**:
  - *Sai thông tin đăng nhập*: Hiển thị lỗi chung "Email hoặc mật khẩu không chính xác" (tránh lộ thông tin email tồn tại).
  - *Tài khoản bị khóa*: Hiển thị thông báo "Tài khoản của bạn đã bị tạm khóa. Vui lòng liên hệ Hotline".
- **Kết quả**: Session người dùng được khởi tạo với vai trò chuẩn xác.
- **Mức độ ưu tiên**: High.

#### FR-AUTH-003: Đăng xuất an toàn
- **Mô tả**: Hủy bỏ hoàn toàn phiên làm việc hiện tại của người dùng.
- **Actor**: Customer, Staff, Admin.
- **Điều kiện tiên quyết**: Đang đăng nhập.
- **Luồng xử lý chính**:
  1. Người dùng nhấn nút "Đăng xuất".
  2. Hệ thống kiểm tra CSRF token của yêu cầu đăng xuất.
  3. Xóa dữ liệu `$_SESSION`, hủy cookie phiên và gọi `session_destroy()`.
  4. Điều hướng về trang đăng nhập hoặc trang chủ kèm thông báo đã đăng xuất.
- **Luồng ngoại lệ**: Nếu session không tồn tại, điều hướng về trang chủ.
- **Kết quả**: Phiên làm việc bị hủy hoàn toàn, không thể back trình duyệt để thao tác lại các trang yêu cầu quyền.
- **Mức độ ưu tiên**: High.

#### FR-AUTH-004: Kiểm soát phân quyền ở tầng Backend (RBAC Middleware)
- **Mô tả**: Chặn toàn bộ các truy cập trái phép vào các route của Customer, Staff, Admin từ URL trực tiếp.
- **Actor**: Hệ thống.
- **Điều kiện tiên quyết**: Mọi HTTP Request gửi tới Controller.
- **Luồng xử lý chính**:
  1. Router/Middleware nhận diện route thuộc khu vực nào (`/admin/*`, `/staff/*`, `/customer/*`).
  2. Kiểm tra Session hiện tại:
     - Nếu chưa đăng nhập mà truy cập route bảo vệ -> Lưu intended URL, chuyển hướng về `/login` kèm thông báo.
     - Nếu đã đăng nhập nhưng role không khớp với quyền yêu cầu của route -> Trả về mã lỗi HTTP 403 Forbidden và hiển thị giao diện báo lỗi phân quyền.
- **Luồng ngoại lệ**: Không có.
- **Kết quả**: Tuyệt đối ngăn chặn leo quyền trái phép (Privilege Escalation).
- **Mức độ ưu tiên**: High.

---

### Nhóm 2: User Profile Management

#### FR-USER-001: Xem và cập nhật thông tin cá nhân
- **Mô tả**: Cho phép người dùng xem và cập nhật Họ tên, Số điện thoại, Địa chỉ giao hàng mặc định, Ảnh đại diện.
- **Actor**: Customer, Staff, Admin.
- **Điều kiện tiên quyết**: Đã đăng nhập.
- **Luồng xử lý chính**:
  1. Người dùng vào trang "Thông tin cá nhân".
  2. Hệ thống hiển thị các thông tin hiện tại (Họ tên, Email - Readonly, SĐT, Địa chỉ, Avatar).
  3. Người dùng cập nhật dữ liệu và nhấn "Lưu thay đổi".
  4. Backend kiểm tra: SĐT đúng định dạng, file ảnh (nếu có) phải là JPG/PNG/WEBP < 2MB.
  5. Cập nhật bản ghi trong cơ sở dữ liệu và cập nhật session hiển thị.
- **Luồng ngoại lệ**: Định dạng ảnh không đúng hoặc dung lượng vượt quá giới hạn -> Báo lỗi cụ thể.
- **Kết quả**: Thông tin hồ sơ được cập nhật mới.
- **Mức độ ưu tiên**: Medium.

#### FR-USER-002: Đổi mật khẩu
- **Mô tả**: Người dùng chủ động thay đổi mật khẩu định kỳ để bảo mật.
- **Actor**: Customer, Staff, Admin.
- **Điều kiện tiên quyết**: Đã đăng nhập.
- **Luồng xử lý chính**:
  1. Người dùng nhập: Mật khẩu hiện tại, Mật khẩu mới, Xác nhận mật khẩu mới.
  2. Hệ thống xác thực mật khẩu hiện tại bằng `password_verify`.
  3. Kiểm tra mật khẩu mới: Không trùng mật khẩu cũ, độ dài tối thiểu 8 ký tự.
  4. Băm mật khẩu mới và cập nhật vào database.
- **Luồng ngoại lệ**: Mật khẩu hiện tại sai hoặc xác nhận mật khẩu không khớp -> Báo lỗi.
- **Kết quả**: Mật khẩu mới có hiệu lực cho các lần đăng nhập tiếp theo.
- **Mức độ ưu tiên**: Medium.

---

### Nhóm 3: Product Management

#### FR-PROD-001: Xem danh sách và chi tiết sản phẩm (Phía Khách hàng)
- **Mô tả**: Hiển thị danh sách sản phẩm theo dạng lưới (Grid), phân trang và trang chi tiết sản phẩm đầy đủ thông tin.
- **Actor**: Guest, Customer.
- **Điều kiện tiên quyết**: Sản phẩm đang ở trạng thái `active`.
- **Luồng xử lý chính**:
  1. Khách hàng truy cập trang Cửa hàng (`/products`).
  2. Hệ thống hiển thị danh sách sản phẩm gồm: Ảnh đại diện, Tên, Danh mục, Giá niêm yết, Giá khuyến mãi (nếu có), Tình trạng tồn kho (Còn hàng / Tạm hết hàng).
  3. Khách hàng nhấp vào 1 sản phẩm -> Chuyển đến trang chi tiết: Hiển thị bộ sưu tập ảnh, Mô tả chi tiết liệu trình/thành phần mỹ phẩm, Thể tích/Dung tích, Số lượng tồn khả dụng, Nút thêm vào giỏ hàng và danh sách Đánh giá.
- **Luồng ngoại lệ**: Sản phẩm bị ẩn (`inactive`) hoặc ID không tồn tại -> Trả về lỗi 404 Not Found.
- **Kết quả**: Khách hàng nắm bắt đầy đủ thông tin sản phẩm.
- **Mức độ ưu tiên**: High.

#### FR-PROD-002: Quản lý sản phẩm (Phía Admin - CRUD)
- **Mô tả**: Cho phép Admin tạo mới, chỉnh sửa thông tin, tải lên hình ảnh, điều chỉnh tồn kho và ẩn/xóa sản phẩm.
- **Actor**: Admin.
- **Điều kiện tiên quyết**: Đăng nhập quyền Admin.
- **Luồng xử lý chính**:
  1. Admin truy cập mục Quản lý sản phẩm (`/admin/products`).
  2. Thêm mới / Chỉnh sửa: Nhập Tên sản phẩm, Slug (tự sinh), Danh mục, Giá bán gốc, Giá khuyến mãi, Số lượng tồn kho, Mô tả ngắn, Mô tả chi tiết HTML, Ảnh đại diện, Bộ sưu tập ảnh phụ.
  3. Kiểm tra tính hợp lệ ở Backend: Tên không để trống, Giá >= 0, Tồn kho >= 0.
  4. Lưu thông tin vào Database, xử lý upload lưu trữ ảnh tại thư mục `public/uploads/products/`.
- **Luồng ngoại lệ**: Nếu sản phẩm đã phát sinh đơn hàng trong quá khứ -> Không cho phép xóa cứng (Hard Delete), chỉ cho phép chuyển trạng thái `inactive` (Soft Delete).
- **Kết quả**: Danh mục sản phẩm được cập nhật theo ý quản trị viên.
- **Mức độ ưu tiên**: High.

---

### Nhóm 4: Category Management

#### FR-CAT-001: Quản lý danh mục Sản phẩm & Dịch vụ (Admin)
- **Mô tả**: Quản lý các nhóm danh mục phân loại (cho cả Sản phẩm và Dịch vụ Spa).
- **Actor**: Admin.
- **Điều kiện tiên quyết**: Đăng nhập quyền Admin.
- **Luồng xử lý chính**:
  1. Admin quản lý 2 nhóm danh mục: Danh mục Sản phẩm (ví dụ: Tinh dầu, Kem dưỡng, Serum trị liệu) và Danh mục Dịch vụ (ví dụ: Chăm sóc da mặt, Massage trị liệu toàn thân, Tắm dưỡng thảo mộc).
  2. Thao tác: Tạo mới, Đổi tên, Cập nhật mô tả, Thay đổi thứ tự hiển thị, Bật/Tắt trạng thái.
- **Luồng ngoại lệ**: Không được xóa danh mục nếu đang chứa ít nhất 1 sản phẩm hoặc dịch vụ đang hoạt động (Phải chuyển sản phẩm/dịch vụ sang danh mục khác trước).
- **Kết quả**: Cấu trúc phân loại sản phẩm/dịch vụ rõ ràng, phục vụ tìm kiếm và điều hướng.
- **Mức độ ưu tiên**: High.

---

### Nhóm 5: Shopping Cart

#### FR-CART-001: Thêm sản phẩm vào giỏ hàng (AJAX Cart)
- **Mô tả**: Khách hàng chọn số lượng và thêm sản phẩm vào giỏ hàng mà không bị tải lại trang.
- **Actor**: Guest, Customer.
- **Điều kiện tiên quyết**: Sản phẩm còn hàng (`stock_quantity > 0`).
- **Luồng xử lý chính**:
  1. Khách hàng chọn số lượng mong muốn (mặc định 1) tại danh sách hoặc trang chi tiết và bấm "Thêm vào giỏ hàng".
  2. Frontend gửi request AJAX tới `/api/cart/add`.
  3. Backend kiểm tra:
     - Số lượng yêu cầu thêm + Số lượng đang có trong giỏ <= Tồn kho thực tế trong DB.
  4. Cập nhật dữ liệu giỏ hàng (Lưu trữ trong Session đối với khách chưa hoàn tất hoặc đồng bộ Database nếu đã đăng nhập).
  5. Backend trả về JSON: Thành công, Tổng số lượng item trong giỏ, Tổng tiền tạm tính.
  6. Frontend cập nhật badge giỏ hàng trên header và hiển thị Toast thông báo thanh lịch.
- **Luồng ngoại lệ**:
  - *Vượt quá tồn kho*: Trả về lỗi "Số lượng yêu cầu vượt quá số lượng còn lại trong kho (Còn: X)".
  - *Sản phẩm ngưng kinh doanh*: Báo lỗi "Sản phẩm hiện không khả dụng".
- **Kết quả**: Sản phẩm được lưu trữ chính xác trong giỏ hàng.
- **Mức độ ưu tiên**: High.

#### FR-CART-002: Cập nhật và Xóa sản phẩm trong giỏ hàng
- **Mô tả**: Khách hàng có thể tăng/giảm số lượng hoặc xóa bỏ sản phẩm khỏi giỏ hàng.
- **Actor**: Guest, Customer.
- **Điều kiện tiên quyết**: Đang có sản phẩm trong giỏ hàng.
- **Luồng xử lý chính**:
  1. Khách hàng vào trang Giỏ hàng (`/cart`).
  2. Thao tác nút `+` / `-` số lượng hoặc nhập số trực tiếp; thao tác nút icon "Xóa".
  3. Hệ thống kiểm tra lại tồn kho tức thời: Nếu hợp lệ -> Tính lại Subtotal từng dòng và Grand Total toàn giỏ hàng.
- **Luồng ngoại lệ**: Nếu giảm về 0, hệ thống hỏi xác nhận xóa sản phẩm khỏi giỏ hàng.
- **Kết quả**: Giỏ hàng hiển thị chính xác tổng chi phí cần thanh toán.
- **Mức độ ưu tiên**: High.

---

### Nhóm 6: Checkout & Order Management

#### FR-ORD-001: Quy trình đặt hàng (Checkout Flow)
- **Mô tả**: Chuyển đổi giỏ hàng thành Đơn hàng chính thức với đầy đủ thông tin giao nhận và thanh toán.
- **Actor**: Customer.
- **Điều kiện tiên quyết**: Giỏ hàng có ít nhất 1 sản phẩm; Đã đăng nhập tài khoản Customer.
- **Luồng xử lý chính**:
  1. Khách hàng nhấn "Tiến hành thanh toán" từ giỏ hàng.
  2. Nhập/Xác nhận thông tin giao nhận: Họ tên người nhận, SĐT người nhận, Địa chỉ giao hàng chi tiết, Ghi chú đơn hàng.
  3. Nhập mã giảm giá Voucher (nếu có) -> Hệ thống kiểm tra điều kiện và trừ tiền giảm giá.
  4. Lựa chọn Phương thức thanh toán: COD hoặc Chuyển khoản ngân hàng.
  5. Khách hàng xem lại Tóm tắt đơn hàng (Danh sách món, Đơn giá snapshot, Phí vận chuyển, Giảm giá voucher, Tổng tiền thanh toán).
  6. Khách hàng nhấn "Xác nhận đặt hàng".
  7. Backend mở Database Transaction:
     - Khóa và kiểm tra lại tồn kho các sản phẩm (`SELECT ... FOR UPDATE`).
     - Nếu tồn kho đủ: Trừ số lượng tồn kho `stock_quantity`.
     - Tạo bản ghi mới vào bảng `orders` với mã đơn duy nhất (VD: `ORD-20261109-XXXX`), trạng thái mặc định: `pending`.
     - Tạo các bản ghi chi tiết đơn hàng trong `order_items` lưu giá snapshot tại thời điểm mua.
     - Cập nhật số lần sử dụng của Voucher (nếu có dùng).
     - Xóa rỗng giỏ hàng.
     - Commit Transaction.
  8. Điều hướng khách hàng tới trang "Đặt hàng thành công" (`/order/success/{order_code}`) hiển thị thông tin chi tiết và hướng dẫn thanh toán chuyển khoản (nếu chọn Chuyển khoản).
- **Luồng ngoại lệ**:
  - *Một sản phẩm vừa bị người khác mua hết*: Rollback Transaction, trả về thông báo "Sản phẩm [Tên] vừa hết hàng, vui lòng điều chỉnh giỏ hàng".
  - *Voucher hết hạn hoặc không đủ điều kiện*: Báo lỗi voucher, giữ nguyên đơn hàng để khách áp mã khác hoặc tiếp tục.
- **Kết quả**: Đơn hàng mới được tạo thành công, tồn kho được trừ an toàn.
- **Mức độ ưu tiên**: High.

#### FR-ORD-002: Quản lý và xử lý vòng đời đơn hàng (Admin)
- **Mô tả**: Admin xem danh sách đơn hàng, lọc theo trạng thái và cập nhật tiến độ giao hàng.
- **Actor**: Admin.
- **Điều kiện tiên quyết**: Đăng nhập quyền Admin.
- **Luồng xử lý chính**:
  1. Admin truy cập `/admin/orders`, lọc danh sách theo: Trạng thái (`pending`, `confirmed`, `processing`, `shipping`, `delivered`, `cancelled`), Ngày tạo, Mã đơn, Tên khách hàng.
  2. Bấm xem chi tiết đơn hàng: Thông tin khách hàng, địa chỉ, lịch sử thanh toán, danh sách sản phẩm kèm ảnh và số lượng.
  3. Cập nhật trạng thái tuần tự theo quy định:
     - `pending` -> `confirmed` (Đã liên hệ/đối soát chuyển khoản thành công).
     - `confirmed` -> `processing` (Đang đóng gói).
     - `processing` -> `shipping` (Đã bàn giao đơn vị vận chuyển).
     - `shipping` -> `delivered` (Giao hàng và thu tiền thành công).
- **Luồng ngoại lệ**:
  - *Hủy đơn hàng (`cancelled`)*: Nếu đơn hàng bị hủy khi chưa sang trạng thái `shipping`, hệ thống tự động hoàn lại số lượng tồn kho tương ứng của các sản phẩm trong đơn.
- **Kết quả**: Vòng đời đơn hàng được phản ánh minh bạch và đồng bộ với khách hàng.
- **Mức độ ưu tiên**: High.

#### FR-ORD-003: Theo dõi đơn hàng cá nhân (Khách hàng)
- **Mô tả**: Khách hàng theo dõi danh sách đơn hàng đã mua và chi tiết tiến độ.
- **Actor**: Customer.
- **Điều kiện tiên quyết**: Đã đăng nhập.
- **Luồng xử lý chính**:
  1. Khách hàng vào mục "Đơn hàng của tôi".
  2. Xem danh sách tóm lược các đơn hàng đã đặt kèm trạng thái trực quan.
  3. Bấm xem chi tiết đơn: Thông tin tiến độ, địa chỉ, phương thức thanh toán, số tiền.
  4. Nếu đơn hàng đang ở trạng thái `pending`, khách hàng có nút "Hủy đơn hàng" (Kèm lý do).
- **Luồng ngoại lệ**: Đơn hàng đã chuyển sang `processing` hoặc `shipping` thì không thể hủy qua website, hiển thị hướng dẫn gọi Hotline.
- **Kết quả**: Khách hàng chủ động kiểm soát trạng thái đơn hàng.
- **Mức độ ưu tiên**: High.

---

### Nhóm 7: Payment Management

#### FR-PAY-001: Thanh toán khi nhận hàng (COD)
- **Mô tả**: Khách hàng chọn trả tiền mặt khi Shipper giao hàng tận nơi.
- **Actor**: Customer, Admin.
- **Điều kiện tiên quyết**: Đơn hàng chọn hình thức thanh toán COD.
- **Luồng xử lý chính**:
  1. Đơn hàng được tạo với `payment_method = 'COD'`, `payment_status = 'unpaid'`.
  2. Khi Shipper giao hàng thành công và Admin đổi trạng thái đơn sang `delivered`, hệ thống tự động cập nhật `payment_status = 'paid'`, lưu thời điểm thanh toán.
- **Kết quả**: Ghi nhận doanh thu COD chính xác.
- **Mức độ ưu tiên**: High.

#### FR-PAY-002: Chuyển khoản ngân hàng thủ công (VietQR Manual Transfer)
- **Mô tả**: Hệ thống hiển thị thông tin tài khoản ngân hàng của Spa kèm mã QR tạo theo cú pháp chuẩn (Nội dung: Mã đơn hàng). Admin xác nhận tiền về thủ công.
- **Actor**: Customer, Admin.
- **Điều kiện tiên quyết**: Đơn hàng chọn hình thức `bank_transfer`.
- **Luồng xử lý chính**:
  1. Tại trang Đặt hàng thành công, hiển thị thông tin chuyển khoản: Ngân hàng, Số tài khoản, Chủ tài khoản, Số tiền chính xác, Nội dung chuyển khoản bắt buộc: `[Mã đơn hàng]`.
  2. Khách hàng thực hiện chuyển khoản qua app ngân hàng của mình.
  3. Trạng thái ban đầu: `payment_status = 'unpaid'`, đơn hàng ở `pending`.
  4. Admin kiểm tra sao kê tài khoản ngân hàng của Spa: Khi thấy giao dịch khớp mã đơn, Admin bấm "Xác nhận đã nhận tiền" trên Admin Dashboard.
  5. Hệ thống chuyển `payment_status = 'paid'` và tự động chuyển trạng thái đơn hàng sang `confirmed`.
- **Luồng ngoại lệ**: Quá 24 giờ kể từ khi tạo đơn chuyển khoản mà Admin chưa xác nhận thanh toán -> Đơn hàng có thể chuyển sang trạng thái cảnh báo hoặc tự động hủy (hoàn tồn kho) tùy cấu hình Admin.
- **Kết quả**: Quy trình thanh toán chuyển khoản an toàn, không giả lập cổng thanh toán tự động khi chưa có kết nối thật.
- **Mức độ ưu tiên**: High.

---

### Nhóm 8: Spa Service Management

#### FR-SRV-001: Xem danh mục và chi tiết dịch vụ Spa
- **Mô tả**: Giới thiệu danh sách liệu trình trị liệu của Spa với hình ảnh sang trọng, thời lượng và giá niêm yết.
- **Actor**: Guest, Customer.
- **Điều kiện tiên quyết**: Dịch vụ đang ở trạng thái `active`.
- **Luồng xử lý chính**:
  1. Khách hàng truy cập trang Dịch vụ (`/services`).
  2. Lọc theo danh mục: Chăm sóc da mặt (Facial), Massage toàn thân (Body Therapy), Thư giãn thảo dược, Liệu trình trẻ hóa.
  3. Bấm vào chi tiết dịch vụ: Xem mô tả lợi ích, quy trình thực hiện các bước, thời lượng liệu trình (ví dụ: 60 phút, 90 phút), giá tiền niêm yết và nút "Đặt lịch ngay".
- **Kết quả**: Khách hàng chọn lựa được dịch vụ phù hợp với nhu cầu chăm sóc sức khỏe.
- **Mức độ ưu tiên**: High.

#### FR-SRV-002: Quản lý dịch vụ Spa (Admin CRUD)
- **Mô tả**: Cho phép Admin thêm mới, chỉnh sửa thông tin dịch vụ, định giá, thiết lập thời lượng và gắn kỹ thuật viên có chuyên môn.
- **Actor**: Admin.
- **Điều kiện tiên quyết**: Đăng nhập quyền Admin.
- **Luồng xử lý chính**:
  1. Admin vào mục `/admin/services`.
  2. Thêm mới / Cập nhật dịch vụ: Tên dịch vụ, Slug, Danh mục, Thời lượng (phút: 30, 45, 60, 90, 120), Giá niêm yết, Giá ưu đãi, Mô tả quy trình, Ảnh minh họa, Trạng thái (`active`/`inactive`).
  3. Lưu thông tin vào Database.
- **Luồng ngoại lệ**: Không được xóa cứng dịch vụ nếu đã có lịch hẹn trong quá khứ hoặc tương lai (Chỉ được chuyển trạng thái `inactive`).
- **Kết quả**: Bảng dịch vụ Spa luôn phản ánh đúng menu dịch vụ thực tế.
- **Mức độ ưu tiên**: High.

---

### Nhóm 9: Employee Management

#### FR-EMP-001: Quản lý hồ sơ Nhân viên / Kỹ thuật viên (Admin)
- **Mô tả**: Admin quản lý danh sách kỹ thuật viên của Spa, tạo tài khoản và phân quyền `staff`.
- **Actor**: Admin.
- **Điều kiện tiên quyết**: Đăng nhập quyền Admin.
- **Luồng xử lý chính**:
  1. Admin truy cập `/admin/staff`.
  2. Bấm "Thêm nhân viên mới": Nhập Họ tên, Email đăng nhập, SĐT, Chức danh chuyên môn (ví dụ: Chuyên viên Massage trị liệu, Kỹ thuật viên Chăm sóc da chuyên sâu), Ảnh chân dung, Tiểu sử kinh nghiệm.
  3. Hệ thống tạo tài khoản trong `users` với role `staff` và tạo bản ghi chi tiết trong `staff_profiles`.
  4. Mật khẩu khởi tạo được gửi cho nhân viên hoặc do Admin bàn giao.
  5. Admin có thể cập nhật thông tin hoặc Khóa/Mở khóa tài khoản nhân viên.
- **Luồng ngoại lệ**: Email/SĐT trùng với tài khoản đã có -> Báo lỗi.
- **Kết quả**: Nhân viên có tài khoản để đăng nhập vào Staff Dashboard.
- **Mức độ ưu tiên**: High.

---

### Nhóm 10: Employee Schedule Management

#### FR-SCH-001: Thiết lập ca làm việc và lịch nghỉ của Nhân viên (Admin)
- **Mô tả**: Admin cấu hình ca trực định kỳ cho từng kỹ thuật viên và thiết lập các ngày nghỉ lễ/nghỉ phép.
- **Actor**: Admin.
- **Điều kiện tiên quyết**: Nhân viên đang ở trạng thái hoạt động.
- **Luồng xử lý chính**:
  1. Admin vào trang Quản lý ca làm việc (`/admin/schedules`).
  2. Xem giao diện Lịch theo Tuần/Tháng của toàn bộ KTV.
  3. Phân ca cho KTV: Chọn KTV, Ngày làm việc, Giờ bắt đầu ca (ví dụ: 08:30), Giờ kết thúc ca (ví dụ: 17:30 hoặc 20:30).
  4. Đăng ký ngày nghỉ / Giờ nghỉ đột xuất: Đánh dấu KTV nghỉ phép hoặc Spa đóng cửa vào các dịp đặc biệt.
  5. Hệ thống lưu cấu hình vào bảng `staff_schedules` và `spa_closures`.
- **Luồng ngoại lệ**: Không được xếp ca làm việc nếu ngày đó đã có lịch nghỉ phép được phê duyệt trước.
- **Kết quả**: Dữ liệu ca làm việc là cơ sở chính xác để tính toán các slot đặt lịch trống cho khách hàng.
- **Mức độ ưu tiên**: High.

#### FR-SCH-002: Xem lịch làm việc cá nhân (Staff)
- **Mô tả**: Kỹ thuật viên đăng nhập vào hệ thống để theo dõi ca làm việc trong tuần của mình.
- **Actor**: Staff.
- **Điều kiện tiên quyết**: Đăng nhập quyền Staff.
- **Luồng xử lý chính**:
  1. Nhân viên vào `/staff/schedule`.
  2. Xem danh sách các ngày làm việc, giờ bắt đầu và kết thúc ca trực trong tuần hiện tại và tuần tới.
- **Kết quả**: Nhân viên chủ động nắm bắt thời gian biểu công việc.
- **Mức độ ưu tiên**: Medium.

---

### Nhóm 11: Appointment Booking

#### FR-BOK-001: Chọn dịch vụ và Tính tổng thời lượng đặt lịch
- **Mô tả**: Khách hàng có thể chọn một hoặc nhiều dịch vụ trị liệu trong cùng một lượt đặt hẹn.
- **Actor**: Customer.
- **Điều kiện tiên quyết**: Đã đăng nhập tài khoản Customer.
- **Luồng xử lý chính**:
  1. Khách hàng truy cập trang Đặt lịch (`/booking`).
  2. Chọn từ danh sách dịch vụ: Có thể tick chọn nhiều dịch vụ (Ví dụ: Chăm sóc da mặt chuyên sâu 60p + Massage cổ vai gáy 30p).
  3. Hệ thống tính toán tức thời:
     - Tổng thời lượng dịch vụ = $\sum (\text{Thời lượng từng dịch vụ})$ (Ví dụ: 60 + 30 = 90 phút).
     - Tổng thời lượng chiếm dụng slot = Tổng thời lượng dịch vụ + Thời gian đệm chuẩn bị (`Buffer Time` = 15 phút) = 105 phút.
     - Tổng chi phí tạm tính = $\sum (\text{Đơn giá từng dịch vụ})$.
- **Luồng ngoại lệ**: Nếu khách hàng chưa chọn dịch vụ nào mà bấm tiếp tục -> Báo lỗi "Vui lòng chọn ít nhất 1 dịch vụ".
- **Kết quả**: Xác định được tổng thời lượng cần tìm slot trống.
- **Mức độ ưu tiên**: High.

#### FR-BOK-002: Lựa chọn Kỹ thuật viên và Tính toán Slot trống (Dynamic Slot Generation)
- **Mô tả**: Khách hàng chọn ngày hẹn và chọn Kỹ thuật viên (hoặc chọn "Hệ thống tự động phân công"). Hệ thống truy vấn Backend trả về danh sách khung giờ bắt đầu hợp lệ.
- **Actor**: Customer.
- **Điều kiện tiên quyết**: Đã hoàn thành bước chọn dịch vụ (FR-BOK-001).
- **Luồng xử lý chính**:
  1. Khách hàng chọn Ngày muốn đến Spa (Chỉ được chọn từ ngày hiện tại trở đi, tối đa trước 30 ngày).
  2. Khách hàng chọn Chuyên viên mong muốn:
     - *Trường hợp A (Chỉ định KTV cụ thể)*: Khách hàng chọn KTV Nguyễn Thị A.
     - *Trường hợp B (Tự động gán)*: Chọn "Bất kỳ chuyên viên nào (Ưu tiên lịch trống sớm nhất)".
  3. Frontend gửi request AJAX tới `/api/booking/available-slots` kèm: Ngày, Danh sách ID dịch vụ, KTV ID (nếu có).
  4. Backend chạy thuật toán kiểm tra slot:
     - Lấy ca làm việc của KTV trong ngày.
     - Lấy danh sách các lịch hẹn hiện hữu của KTV (`confirmed`, `in_progress`, `pending`).
     - Lấy các khoảng thời gian nghỉ/chặn lịch.
     - Chia lưới các mốc thời gian bắt đầu khả dĩ (mỗi bước nhảy 30 phút, từ giờ mở cửa đến trước giờ đóng cửa trừ đi Tổng thời lượng).
     - Đối với mỗi mốc thời gian, kiểm tra nếu: $[\text{Giờ bắt đầu}, \text{Giờ bắt đầu} + \text{Tổng thời lượng} + \text{Buffer Time}]$ nằm hoàn toàn trong ca trực và không giao cắt (overlap) với bất kỳ lịch hẹn nào đã có.
     - Nếu thỏa mãn: Thêm mốc giờ đó vào danh sách Slot hợp lệ.
  5. Trả về danh sách các slot (Ví dụ: 09:00, 09:30, 14:00, 15:30) để hiển thị lên giao diện dưới dạng các nút bấm trực quan.
- **Luồng ngoại lệ**: Ngày đã chọn rơi vào ngày nghỉ của Spa hoặc KTV đã kín lịch -> Hiển thị thông báo "Rất tiếc ngày này đã hết khung giờ phù hợp, vui lòng chọn ngày khác".
- **Kết quả**: Khách hàng chỉ có thể bấm chọn các khung giờ thực tế đang còn trống.
- **Mức độ ưu tiên**: High.

#### FR-BOK-003: Xác nhận và Lưu lịch hẹn với cơ chế chống xung đột (Concurrency Lock)
- **Mô tả**: Khách hàng xác nhận thông tin đặt lịch; hệ thống kiểm tra lần cuối ở Backend để ngăn chặn 2 người đặt trùng slot cùng thời điểm.
- **Actor**: Customer.
- **Điều kiện tiên quyết**: Đã chọn dịch vụ, KTV, ngày và slot giờ hợp lệ.
- **Luồng xử lý chính**:
  1. Khách hàng kiểm tra tóm tắt: Tên khách hàng, SĐT liên hệ, Danh sách dịch vụ, KTV phục vụ, Thời gian bắt đầu và dự kiến kết thúc, Tổng tiền, Ghi chú đặc biệt (ví dụ: dị ứng da, áp lực massage nhẹ).
  2. Khách hàng nhấn "Xác nhận đặt lịch".
  3. Backend mở Transaction kèm cơ chế khóa hàng chống Race Condition:
     - Kiểm tra lại xem KTV được chọn có còn rảnh trong khung giờ đó không (`SELECT ... FOR UPDATE` trên bảng appointments).
     - Nếu khách hàng chọn "Tự động gán", Backend tìm KTV rảnh phù hợp nhất tại slot đó và gán `staff_id`.
     - Nếu slot vẫn còn trống: Tạo bản ghi vào `appointments` với trạng thái `pending`, tạo các dòng chi tiết vào `appointment_services` lưu giá snapshot và thời lượng.
     - Commit Transaction.
  4. Hiển thị màn hình thông báo Đặt lịch thành công, mã lịch hẹn (VD: `BK-20261109-XXXX`), và thông tin dặn dò trước khi đến Spa.
- **Luồng ngoại lệ**:
  - *Xung đột đồng thời (Race Condition)*: Một khách hàng khác vừa đặt xong slot đó trước vài mili-giây -> Rollback Transaction, trả về lỗi: "Khung giờ này vừa có người đặt trước, vui lòng chọn khung giờ khác".
- **Kết quả**: Lịch hẹn được ghi nhận an toàn, đảm bảo nguyên tắc 1 KTV chỉ phục vụ 1 lịch hẹn tại 1 thời điểm.
- **Mức độ ưu tiên**: High.

#### FR-BOK-004: Quản lý lịch hẹn và cập nhật trạng thái (Staff)
- **Mô tả**: Kỹ thuật viên xem danh sách khách hàng được phân công trong ngày và cập nhật tiến độ phục vụ.
- **Actor**: Staff.
- **Điều kiện tiên quyết**: Đăng nhập quyền Staff.
- **Luồng xử lý chính**:
  1. Staff vào `/staff/appointments`.
  2. Xem danh sách lịch hẹn hôm nay được phân công: Giờ hẹn, Tên khách hàng, SĐT, Danh sách dịch vụ cần làm, Ghi chú yêu cầu của khách.
  3. Cập nhật trạng thái lịch hẹn:
     - Khi khách đến phòng và bắt đầu liệu trình: Staff nhấn "Bắt đầu phục vụ" -> Trạng thái đổi thành `in_progress`.
     - Khi hoàn thành liệu trình: Staff nhấn "Hoàn thành" -> Trạng thái đổi thành `completed`.
- **Luồng ngoại lệ**: Staff không thể đổi trạng thái lịch hẹn của nhân viên khác. Staff không có quyền tự ý xóa bỏ lịch hẹn.
- **Kết quả**: Tiến độ phục vụ thực tế tại Spa được số hóa theo thời gian thực.
- **Mức độ ưu tiên**: High.

#### FR-BOK-005: Điều phối toàn diện Lịch hẹn (Admin)
- **Mô tả**: Admin có quyền xem lịch hẹn toàn Spa dưới dạng Lịch (Calendar View), xác nhận lịch mới, đổi KTV phục vụ hoặc hủy lịch khi có sự cố.
- **Actor**: Admin.
- **Điều kiện tiên quyết**: Đăng nhập quyền Admin.
- **Luồng xử lý chính**:
  1. Admin vào `/admin/appointments`.
  2. Xem biểu đồ lịch hẹn theo ngày/tuần, lọc theo KTV và trạng thái: `pending`, `confirmed`, `in_progress`, `completed`, `cancelled`, `no_show`.
  3. Duyệt lịch hẹn mới: Bấm "Xác nhận lịch hẹn" -> Trạng thái đổi từ `pending` sang `confirmed`.
  4. Điều phối lại KTV: Cho phép đổi KTV khác nếu KTV ban đầu có việc đột xuất (Hệ thống tự động kiểm tra xem KTV mới có trùng lịch khung giờ đó không).
  5. Đánh dấu khách không đến (`no_show`) nếu quá giờ hẹn 30 phút mà khách không phản hồi.
- **Kết quả**: Admin kiểm soát 100% tình hình vận hành tại Spa.
- **Mức độ ưu tiên**: High.

---

### Nhóm 12: Voucher & Promotion

#### FR-VOU-001: Quản lý mã giảm giá (Admin CRUD)
- **Mô tả**: Admin tạo và quản lý các chương trình ưu đãi, voucher giảm giá cho đơn hàng hoặc dịch vụ.
- **Actor**: Admin.
- **Điều kiện tiên quyết**: Đăng nhập quyền Admin.
- **Luồng xử lý chính**:
  1. Admin vào `/admin/vouchers`.
  2. Tạo Voucher mới: Nhập Mã code (ví dụ: `LUMIERE20`, `WELCOME50`), Loại giảm giá (Theo phần trăm `%` hoặc Số tiền cố định `VNĐ`), Giá trị giảm, Mức giảm tối đa, Giá trị đơn hàng tối thiểu áp dụng, Ngày bắt đầu, Ngày hết hạn, Tổng số lượt sử dụng tối đa, Giới hạn số lượt/người dùng.
  3. Phạm vi áp dụng: Toàn bộ đơn hàng hoặc áp dụng riêng cho Dịch vụ / Sản phẩm.
  4. Lưu vào bảng `vouchers`.
- **Kết quả**: Voucher sẵn sàng được người dùng áp dụng.
- **Mức độ ưu tiên**: Medium.

#### FR-VOU-002: Kiểm tra và Áp dụng mã Voucher (Customer)
- **Mô tả**: Khách hàng nhập mã giảm giá tại màn hình Giỏ hàng hoặc Thanh toán để nhận ưu đãi.
- **Actor**: Customer.
- **Điều kiện tiên quyết**: Giỏ hàng có sản phẩm/dịch vụ thỏa mãn điều kiện.
- **Luồng xử lý chính**:
  1. Khách hàng nhập mã code vào ô "Mã giảm giá" và nhấn "Áp dụng".
  2. Backend kiểm tra:
     - Mã có tồn tại và đang `active`?
     - Ngày hiện tại có nằm trong khoảng `[start_date, end_date]`?
     - Tổng số lượt dùng còn lại > 0?
     - Khách hàng hiện tại chưa dùng vượt quá số lần cho phép?
     - Giá trị đơn hàng có >= `min_order_value`?
  3. Nếu hợp lệ: Tính toán số tiền được giảm và trừ trực tiếp vào tổng tiền đơn hàng, hiển thị chi tiết giảm giá.
- **Luồng ngoại lệ**: Bất kỳ điều kiện nào không thỏa mãn -> Trả về thông báo lỗi rõ ràng (Ví dụ: "Mã giảm giá đã hết hạn", "Đơn hàng tối thiểu phải từ 500.000đ để áp dụng mã này").
- **Kết quả**: Số tiền thanh toán được cập nhật chính xác theo khuyến mãi.
- **Mức độ ưu tiên**: High.

---

### Nhóm 13: Review & Rating

#### FR-REV-001: Đánh giá Sản phẩm và Dịch vụ (Khách hàng đủ điều kiện)
- **Mô tả**: Chỉ cho phép khách hàng đã mua và nhận sản phẩm thành công (`delivered`) hoặc đã hoàn thành lịch hẹn (`completed`) được gửi đánh giá và chấm điểm sao.
- **Actor**: Customer.
- **Điều kiện tiên quyết**: Khách hàng sở hữu đơn hàng/lịch hẹn tương ứng với trạng thái hợp lệ; Chưa từng đánh giá sản phẩm/lịch hẹn đó.
- **Luồng xử lý chính**:
  1. Khách hàng truy cập vào đơn hàng đã nhận hoặc lịch hẹn đã hoàn thành.
  2. Nhấn nút "Viết đánh giá".
  3. Chọn số sao đánh giá (1 đến 5 sao), nhập nội dung bình luận (tối thiểu 10 ký tự, tối đa 500 ký tự).
  4. Nhấn "Gửi đánh giá".
  5. Backend lưu bản ghi vào bảng `reviews` với trạng thái mặc định: `approved` (hoặc `pending_approval` tùy cấu hình Admin).
- **Luồng ngoại lệ**: Người dùng cố tình gửi request đánh giá cho sản phẩm chưa từng mua -> Backend kiểm tra và từ chối với lỗi 403 Forbidden.
- **Kết quả**: Đánh giá được hiển thị công khai trên trang chi tiết sản phẩm/dịch vụ, điểm đánh giá trung bình được cập nhật lại.
- **Mức độ ưu tiên**: Medium.

#### FR-REV-002: Quản lý và kiểm duyệt Đánh giá (Admin)
- **Mô tả**: Admin theo dõi danh sách đánh giá từ khách hàng, có quyền ẩn các bình luận vi phạm tiêu chuẩn đạo đức hoặc ngôn từ không phù hợp.
- **Actor**: Admin.
- **Điều kiện tiên quyết**: Đăng nhập quyền Admin.
- **Luồng xử lý chính**:
  1. Admin vào `/admin/reviews`.
  2. Xem danh sách đánh giá kèm thông tin khách hàng, số sao, nội dung và đối tượng được đánh giá.
  3. Bấm "Ẩn" đối với đánh giá chứa từ ngữ phản cảm, spam hoặc kích động thù địch.
- **Kết quả**: Bảo đảm uy tín và hình ảnh thương hiệu Spa cao cấp.
- **Mức độ ưu tiên**: Low.

---

### Nhóm 14: AI Chatbot (Gemini Integration)

*(Chi tiết xem thêm tại [Mục 4](#4-yêu-cầu-chi-tiết-ai-chatbot-gemini-integration))*

#### FR-BOT-001: Giao tiếp tư vấn tự nhiên qua Chatbot Widget
- **Mô tả**: Cung cấp khung chat nổi ở góc phải màn hình, tiếp nhận câu hỏi của khách hàng bằng tiếng Việt tự nhiên và phản hồi thông minh, lịch thiệp theo phong cách nhân viên chăm sóc khách hàng Spa cao cấp.
- **Actor**: Guest, Customer.
- **Điều kiện tiên quyết**: Khách hàng mở widget chat.
- **Luồng xử lý chính**:
  1. Người dùng gõ câu hỏi (ví dụ: "Mình bị da dầu mụn thì nên dùng liệu trình nào bên bạn?").
  2. Frontend gửi tin nhắn qua AJAX tới Backend Endpoint `/api/chatbot/message`.
  3. Backend tiếp nhận, đối chiếu Session và gọi Gemini Service với Context định hình vai trò (System Instructions) và Dữ liệu thực tế từ Database.
  4. Trả về câu trả lời định dạng Markdown/Text tự nhiên.
  5. Frontend hiển thị bong bóng tin nhắn phản hồi.
- **Mức độ ưu tiên**: High.

#### FR-BOT-002: Tư vấn Dịch vụ và Sản phẩm có Grounding dữ liệu thực tế
- **Mô tả**: Khi người dùng hỏi về giá, thành phần, công dụng hoặc dịch vụ phù hợp, AI phải trả lời bằng dữ liệu thật trong cơ sở dữ liệu MySQL, không được tự bịa giá hay bịa liệu trình.
- **Actor**: Guest, Customer.
- **Điều kiện tiên quyết**: Dữ liệu sản phẩm/dịch vụ trong DB có trạng thái `active`.
- **Luồng xử lý chính**:
  1. Backend phân tích câu hỏi người dùng (Intent Detection hoặc tìm kiếm từ khóa/full-text search trên bảng `services`, `products`).
  2. Backend truy vấn các bản ghi phù hợp và đưa vào phần Context (Prompt Injection an toàn) cung cấp cho Gemini API: *"Dưới đây là danh sách dịch vụ và giá niêm yết hiện có tại LUMIÈRE SPA: [...]"*.
  3. Gemini tổng hợp câu trả lời tư vấn lịch sự, chuẩn xác, kèm mức giá chính xác lấy từ DB.
- **Mức độ ưu tiên**: High.

#### FR-BOT-003: Hỗ trợ thu thập thông tin và Điều hướng Đặt lịch
- **Mô tả**: Chatbot hướng dẫn khách hàng các bước đặt lịch, thu thập nhu cầu và gửi link/nút bấm đưa khách đến màn hình Đặt lịch với dịch vụ đã được chọn sẵn.
- **Actor**: Customer, Guest.
- **Điều kiện tiên quyết**: Không có.
- **Luồng xử lý chính**:
  1. Khách hàng thể hiện ý muốn: "Tôi muốn đặt lịch massage body vào chiều mai".
  2. Chatbot phân tích nhu cầu, giới thiệu gói phù hợp (Ví dụ: "Gói Massage Body Trị Liệu Thảo Dược 60 phút").
  3. Chatbot trả lời xác nhận và đính kèm đường link/nút bấm trực quan: `[Đặt lịch gói này ngay]` (Trỏ về URL `/booking?service_id=X`).
  4. Khách hàng click nút -> Chuyển đến trang Đặt lịch với dịch vụ đã tick chọn sẵn, khách chỉ cần chọn giờ và KTV.
- **Quy tắc bắt buộc**: Chatbot **KHÔNG** tự ý âm thầm tạo bản ghi lịch hẹn vào Database khi khách hàng chưa trực tiếp xem tóm tắt và nhấn "Xác nhận đặt lịch" trên giao diện web.
- **Mức độ ưu tiên**: High.

#### FR-BOT-004: Tra cứu trạng thái đơn hàng cá nhân
- **Mô tả**: Khách hàng đã đăng nhập có thể hỏi chatbot về tình trạng đơn hàng của mình.
- **Actor**: Customer (Đã đăng nhập).
- **Điều kiện tiên quyết**: Đang có session đăng nhập hợp lệ.
- **Luồng xử lý chính**:
  1. Khách hàng hỏi: "Đơn hàng mới nhất của tôi đã được giao chưa?".
  2. Backend kiểm tra `user_id` từ Session hiện tại, truy vấn bảng `orders` lấy đơn hàng gần nhất của đúng user đó.
  3. Backend cung cấp mã đơn, trạng thái (`shipping`, `processing`...) cho Gemini để soạn câu trả lời thân thiện: "Dạ thưa chị, đơn hàng ORD-20261109-001 của chị đang trong quá trình vận chuyển...".
- **Luồng ngoại lệ**: Người dùng chưa đăng nhập hỏi đơn hàng -> Chatbot lịch sự yêu cầu người dùng đăng nhập tài khoản trước để bảo mật thông tin.
- **Mức độ ưu tiên**: Medium.

#### FR-BOT-005: Quản lý và theo dõi lịch sử Chatbot (Admin)
- **Mô tả**: Cho phép Admin xem lại các phiên hội thoại giữa khách hàng và Chatbot để đánh giá chất lượng tư vấn và tinh chỉnh System Prompt.
- **Actor**: Admin.
- **Điều kiện tiên quyết**: Đăng nhập quyền Admin.
- **Luồng xử lý chính**:
  1. Admin vào `/admin/chatbot/logs`.
  2. Xem danh sách phiên chat theo `session_id`, thời gian, phân loại câu hỏi (Tư vấn dịch vụ, Sản phẩm, Đặt lịch, Khiếu nại).
  3. Đọc chi tiết đối thoại câu hỏi - câu trả lời.
- **Kết quả**: Giúp chủ Spa hiểu rõ nhu cầu thực tế và từ khóa khách hàng hay tìm kiếm.
- **Mức độ ưu tiên**: Medium.

---

### Nhóm 15: Notification

#### FR-NOTIF-001: Thông báo tức thời trên giao diện (Flash Messages & Badges)
- **Mô tả**: Hiển thị thông báo Toast / Banner nổi sau mỗi hành động (Thành công, Thất bại, Cảnh báo).
- **Actor**: Customer, Staff, Admin.
- **Điều kiện tiên quyết**: Có tương tác gửi dữ liệu.
- **Luồng xử lý chính**:
  1. Khi Controller xử lý xong, lưu flash message vào Session: `$_SESSION['flash'] = ['type' => 'success', 'message' => 'Đặt lịch thành công!']`.
  2. Trang kế tiếp tải lên, thành phần thông báo render thông điệp với màu sắc chuẩn Luxury (Sage Green cho thành công, Đỏ trầm cho lỗi).
  3. Thông báo tự động biến mất sau 4 giây hoặc khi người dùng bấm dấu đóng `x`.
- **Mức độ ưu tiên**: Medium.

---

### Nhóm 16: Dashboard & Reporting

#### FR-DASH-001: Admin Dashboard tổng quan
- **Mô tả**: Bảng điều khiển trung tâm hiển thị các chỉ số kinh doanh quan trọng và biểu đồ trực quan.
- **Actor**: Admin.
- **Điều kiện tiên quyết**: Đăng nhập quyền Admin.
- **Luồng xử lý chính**:
  1. Admin truy cập `/admin/dashboard`.
  2. Hệ thống tổng hợp và hiển thị các thẻ chỉ số (KPI Cards):
     - Doanh thu hôm nay, tuần này, tháng này (Tách riêng Doanh thu Bán hàng và Doanh thu Dịch vụ Spa).
     - Số lượng lịch hẹn mới cần duyệt (`pending`).
     - Số lượng đơn hàng mới cần xử lý (`pending`).
     - Số sản phẩm sắp hết hàng trong kho (`stock_quantity <= 5`).
  3. Bảng danh sách 5 lịch hẹn sắp diễn ra gần nhất và 5 đơn hàng mới nhất.
- **Mức độ ưu tiên**: High.

#### FR-DASH-002: Báo cáo thống kê chi tiết
- **Mô tả**: Xuất báo cáo doanh thu theo khoảng thời gian tùy chọn và thống kê Top dịch vụ/sản phẩm bán chạy.
- **Actor**: Admin.
- **Điều kiện tiên quyết**: Đăng nhập quyền Admin.
- **Luồng xử lý chính**:
  1. Admin chọn khoảng ngày: Từ ngày - Đến ngày.
  2. Hệ thống tính toán và xuất dữ liệu:
     - Biểu đồ đường/cột doanh thu theo ngày.
     - Danh sách Top 5 dịch vụ được đặt nhiều nhất.
     - Danh sách Top 5 sản phẩm bán chạy nhất.
     - Hiệu suất phục vụ của từng Kỹ thuật viên (Số lượt phục vụ, tỷ lệ hoàn thành).
- **Mức độ ưu tiên**: Medium.

#### FR-DASH-003: Staff Dashboard cá nhân
- **Mô tả**: Bảng thông tin làm việc hàng ngày dành riêng cho từng Kỹ thuật viên.
- **Actor**: Staff.
- **Điều kiện tiên quyết**: Đăng nhập quyền Staff.
- **Luồng xử lý chính**:
  1. Staff truy cập `/staff/dashboard`.
  2. Hiển thị: Ca làm việc hôm nay (Giờ bắt đầu - Giờ kết thúc), Số lượng khách hàng được phân công trong ngày, Lịch hẹn tiếp theo chuẩn bị diễn ra.
- **Mức độ ưu tiên**: High.

---

### Nhóm 17: Activity Log

#### FR-LOG-001: Ghi nhật ký hoạt động hệ thống (System Activity Log)
- **Mô tả**: Tự động ghi lại các thao tác thay đổi dữ liệu trọng yếu nhằm phục vụ truy vết và an ninh dữ liệu.
- **Actor**: Hệ thống.
- **Điều kiện tiên quyết**: Phát sinh các hành động: Đổi trạng thái đơn hàng, Hủy lịch hẹn, Sửa giá/tồn kho sản phẩm, Khóa tài khoản, Đăng nhập sai quá nhiều lần.
- **Luồng xử lý chính**:
  1. Khi một sự kiện nhạy cảm diễn ra, hệ thống tự động ghi bản ghi vào bảng `activity_logs`:
     - `user_id` thực hiện.
     - `action` (ví dụ: `UPDATE_ORDER_STATUS`, `CANCEL_APPOINTMENT`).
     - `description` (Ví dụ: "Admin duyệt đơn ORD-001 sang Confirmed").
     - `ip_address` và `user_agent`.
     - `created_at`.
  2. Admin có thể xem danh sách nhật ký tại `/admin/logs`.
- **Mức độ ưu tiên**: Medium.

---

### Nhóm 18: Search & Filtering

#### FR-SRCH-001: Tìm kiếm và Bộ lọc nâng cao Sản phẩm / Dịch vụ
- **Mô tả**: Hỗ trợ khách hàng nhanh chóng tìm kiếm sản phẩm hoặc liệu trình theo từ khóa và tiêu chí lọc.
- **Actor**: Guest, Customer.
- **Điều kiện tiên quyết**: Không có.
- **Luồng xử lý chính**:
  1. Khách hàng nhập từ khóa vào ô tìm kiếm (Tìm theo Tên hoặc Mô tả sản phẩm/dịch vụ).
  2. Kết hợp bộ lọc đa tiêu chí:
     - Lọc theo Danh mục (Category).
     - Lọc theo Khoảng giá (Min price - Max price).
     - Lọc theo Thời lượng (Dành riêng cho Dịch vụ Spa: 30p, 60p, 90p, >90p).
     - Sắp xếp: Mới nhất, Giá tăng dần, Giá giảm dần, Đánh giá cao nhất.
  3. Hệ thống trả về kết quả khớp và hiển thị rõ ràng số lượng kết quả tìm thấy.
- **Mức độ ưu tiên**: High.

---

## 4. YÊU CẦU CHI TIẾT AI CHATBOT (GEMINI INTEGRATION)

### 4.1. Mục tiêu và Giới hạn hành vi của AI
Trợ lý AI của LUMIÈRE SPA đóng vai trò là một chuyên viên tư vấn cao cấp (Luxury Spa Concierge). Chatbot phải bảo đảm các nguyên tắc an toàn nghiêm ngặt sau:
1. **Tuyệt đối không bịa đặt dữ liệu (Anti-Hallucination & Grounding)**:
   - Giá dịch vụ, giá sản phẩm, thời lượng liệu trình, tình trạng tồn kho phải lấy 100% từ cơ sở dữ liệu thật của Spa.
   - Khi không tìm thấy thông tin hoặc sản phẩm đã hết hàng, AI phải trung thực thông báo: "Dạ hiện tại sản phẩm này bên em đang tạm hết hàng, chị có thể tham khảo sản phẩm tương tự là...".
2. **Không tự ý thay đổi dữ liệu (Read-only for Database)**:
   - AI **không có quyền** trực tiếp chạy câu lệnh `INSERT`, `UPDATE`, `DELETE` vào Database để tự tạo đơn hàng hoặc tự chốt lịch hẹn.
   - Khi khách hàng muốn đặt lịch hoặc mua hàng, AI thu thập thông tin và tạo ra đường dẫn điều hướng chứa sẵn tham số để khách hàng tự xác nhận trên UI.
3. **Bảo mật và Phân quyền dữ liệu (Privacy & Authorization)**:
   - AI chỉ tra cứu thông tin cá nhân (Đơn hàng, Lịch hẹn) khi người dùng **đã đăng nhập** và chỉ được đọc dữ liệu thuộc quyền sở hữu của chính `user_id` đó.
   - Tuyệt đối không để lộ dữ liệu của khách hàng này cho khách hàng khác.
4. **Bảo mật API Key**:
   - Khóa bí mật `GEMINI_API_KEY` được lưu trữ an toàn trong file cấu hình môi trường `.env` phía máy chủ Backend.
   - Phía Frontend JavaScript chỉ gọi tới Backend Endpoint nội bộ (`POST /api/chatbot/message`), hoàn toàn không giao tiếp trực tiếp với máy chủ Google Gemini.

### 4.2. Kiến trúc luồng xử lý RAG / Grounding của Chatbot

```mermaid
sequenceDiagram
    autonumber
    actor Customer as Khách hàng
    participant UI as Chat Widget (Vanilla JS)
    participant API as Chatbot API Controller (PHP)
    participant Service as GeminiService (PHP)
    participant DB as MySQL Database
    participant Gemini as Google Gemini API

    Customer->>UI: Nhập câu hỏi ("Liệu trình trị mụn giá bao nhiêu?")
    UI->>API: POST /api/chatbot/message (Session Cookie, Message)
    API->>API: Xác thực Session & Sanitize câu hỏi
    API->>DB: Truy vấn dữ liệu liên quan (Services, Products active)
    DB-->>API: Trả về kết quả (Tên, Giá, Mô tả thực tế)
    API->>Service: Đóng gói Context (System Prompt + Grounding Data + User Message)
    Service->>Gemini: HTTP POST Request (Gemini 1.5/2.0 API, Server Key)
    Gemini-->>Service: Trả về câu trả lời tự nhiên (JSON response)
    Service-->>API: Parse text phản hồi
    API->>DB: Lưu lịch sử tin nhắn (chat_messages)
    API-->>UI: Response JSON {status: success, reply: "..."}
    UI-->>Customer: Render bong bóng tin nhắn (Markdown hỗ trợ)
```

### 4.3. Định dạng System Prompt định hình phong cách
System Instructions gửi kèm mỗi phiên gọi Gemini:
> *"Bạn là LUMIÈRE Concierge - Trợ lý ảo tư vấn chăm sóc sắc đẹp cao cấp của LUMIÈRE SPA. Phong cách giao tiếp: Nhã nhặn, sang trọng, lịch thiệp, xưng hô 'Dạ/Em' và 'Chị/Anh'. Luôn cung cấp thông tin chuẩn xác dựa trên danh mục dịch vụ và sản phẩm được cung cấp bên dưới. Không được tự bịa ra dịch vụ hoặc mức giá không có trong danh mục. Khi khách muốn đặt lịch hẹn, hãy giới thiệu gói phù hợp và gửi kèm đường dẫn đặt lịch."*

---

## 5. QUY TẮC NGHIỆP VỤ ĐẶT LỊCH (APPOINTMENT BOOKING BUSINESS RULES)

### 5.1. Quy tắc thời lượng và Slot
- **Thời lượng tổng**: Một lịch hẹn có thể bao gồm $N$ dịch vụ ($N \ge 1$). 
  $$\text{Total Duration} = \sum_{i=1}^{N} \text{Service Duration}_i$$
- **Thời gian đệm chuẩn bị (Buffer Time)**: Mặc định cố định **15 phút** sau mỗi lịch hẹn. Khoảng thời gian này dành cho KTV thu dọn ga giường, khử khuẩn thiết bị và chuẩn bị dụng cụ cho lượt khách kế tiếp.
  $$\text{Slot Block} = \text{Total Duration} + \text{Buffer Time}$$
- **Giới hạn ca trực**: Khung giờ của lịch hẹn $[\text{Start Time}, \text{Start Time} + \text{Slot Block}]$ phải nằm trọn vẹn trong khoảng thời gian làm việc có hiệu lực của Kỹ thuật viên trong ngày đó.

### 5.2. Quy tắc Phân công Nhân viên
- **Tùy chọn chỉ định**: Khách hàng có quyền chọn đích danh 1 Kỹ thuật viên yêu thích. Nếu chọn KTV đích danh, danh sách khung giờ trống chỉ được tính dựa trên lịch của KTV đó.
- **Tùy chọn tự động**: Nếu khách chọn "Bất kỳ chuyên viên nào", hệ thống sẽ quét toàn bộ danh sách KTV có ca trực hôm đó. Khung giờ nào có **ít nhất 1 KTV rảnh** thì được xem là hợp lệ. Khi khách xác nhận, hệ thống tự động gán cho KTV có ít lịch hẹn nhất trong ngày để cân bằng tải công việc.
- **Quy tắc duy nhất**: Trong phiên bản 1.0, mỗi lịch hẹn chỉ phân công cho duy nhất **01 Kỹ thuật viên phụ trách xuyên suốt**.

### 5.3. Xử lý đồng thời và Tránh Double-booking (Concurrency Control)
Để xử lý trường hợp 2 khách hàng cùng mở một khung giờ và bấm "Xác nhận đặt lịch" gần như cùng một giây:
1. Backend bắt buộc sử dụng **MySQL Transaction** với mức cô lập phù hợp.
2. Kiểm tra xung đột thời gian bằng câu truy vấn kiểm tra giao cắt:
   ```sql
   -- Điều kiện hai khoảng thời gian [A_start, A_end] và [B_start, B_end] giao cắt nhau:
   (new_start < existing_end) AND (new_end > existing_start)
   ```
3. Khóa các bản ghi liên quan trong bảng lịch hẹn bằng `SELECT ... FOR UPDATE` trước khi thực hiện câu lệnh `INSERT`.
4. Nếu phát hiện đã có lịch hẹn được xác nhận hoặc đang chờ xử lý trong khung giờ đó, hủy giao dịch (Rollback) và thông báo ngay cho người đến sau.

### 5.4. Vòng đời Trạng thái Lịch hẹn (Appointment Lifecycle)

```mermaid
stateDiagram-v2
    [*] --> Pending: Khách hàng tạo lịch thành công
    Pending --> Confirmed: Admin duyệt lịch hẹn
    Pending --> Cancelled: Khách hàng / Admin hủy lịch
    Confirmed --> In_Progress: KTV bấm bắt đầu phục vụ
    Confirmed --> Cancelled: Khách hàng / Admin hủy lịch
    Confirmed --> No_Show: Quá giờ hẹn 30p khách không đến
    In_Progress --> Completed: KTV hoàn thành liệu trình
    Completed --> [*]
    Cancelled --> [*]
    No_Show --> [*]
```

- **Quy định hủy lịch của Khách hàng**: Khách hàng chỉ được phép hủy lịch hẹn trực tuyến khi thời gian hiện tại cách giờ hẹn bắt đầu **tối thiểu 2 tiếng**. Nếu dưới 2 tiếng, nút hủy trên giao diện sẽ bị vô hiệu hóa và yêu cầu liên hệ trực tiếp số điện thoại Hotline của Spa.

---

## 6. QUY TẮC NGHIỆP VỤ THƯƠNG MẠI ĐIỆN TỬ (E-COMMERCE BUSINESS RULES)

### 6.1. Quy trình mua hàng và Quản lý Tồn kho
1. **Kiểm tra tồn kho 2 lớp**:
   - Lớp 1 (UI / Add to Cart): Kiểm tra tồn kho khả dụng tại thời điểm bấm thêm vào giỏ.
   - Lớp 2 (Checkout Execution): Kiểm tra khóa dòng tồn kho trong Database Transaction tại thời điểm bấm "Xác nhận đặt hàng".
2. **Cơ chế trừ tồn kho**: Tồn kho được trừ ngay khi đơn hàng được tạo thành công ở trạng thái `pending`.
3. **Cơ chế hoàn tồn kho**: Nếu đơn hàng chuyển sang trạng thái `cancelled`, toàn bộ số lượng của các sản phẩm tương ứng trong đơn phải được cộng hoàn trả lại vào `stock_quantity`.

### 6.2. Giá Snapshot (Snapshot Pricing)
- Tại thời điểm đặt hàng, giá bán của từng sản phẩm được sao chép và lưu cứng vào bảng `order_items`.
- Mọi điều chỉnh về giá của sản phẩm trong tương lai của Admin tuyệt đối không làm thay đổi giá trị của các đơn hàng đã tạo trong quá khứ.

### 6.3. Vòng đời Trạng thái Đơn hàng (Order Lifecycle)

```mermaid
stateDiagram-v2
    [*] --> Pending: Khách đặt hàng thành công
    Pending --> Confirmed: Admin xác nhận đơn (hoặc đối soát Bank xong)
    Pending --> Cancelled: Khách hủy / Admin hủy (Hoàn tồn kho)
    Confirmed --> Processing: Nhân viên kho đóng gói sản phẩm
    Confirmed --> Cancelled: Admin hủy đơn (Hoàn tồn kho)
    Processing --> Shipping: Bàn giao đơn vị vận chuyển
    Shipping --> Delivered: Khách nhận hàng thành công
    Shipping --> Cancelled: Giao hàng thất bại / Khách từ chối (Hoàn tồn kho)
    Delivered --> [*]
    Cancelled --> [*]
```

### 6.4. Phương thức thanh toán phiên bản đầu
- **COD (Thanh toán khi nhận hàng)**:
  - Khách nhận hàng và thanh toán tiền mặt cho Shipper.
  - Sau khi Shipper xác nhận giao thành công, Admin đổi trạng thái đơn sang `delivered`, hệ thống tự động đổi `payment_status = 'paid'`.
- **Chuyển khoản ngân hàng thủ công (Manual Bank Transfer)**:
  - Hiển thị thông tin STK và mã QR thanh toán kèm mã đơn.
  - Đơn hàng giữ trạng thái `pending` và `payment_status = 'unpaid'`.
  - Admin đối soát tài khoản ngân hàng và bấm nút "Xác nhận đã thanh toán" trên Admin Dashboard để kích hoạt quy trình đóng gói giao hàng.

---

## 7. YÊU CẦU PHI CHỨC NĂNG (NON-FUNCTIONAL REQUIREMENTS - NFR)

### 7.1. Bảo mật (Security)
- **NFR-SEC-001 (SQL Injection)**: Sử dụng 100% PDO Prepared Statements có ràng buộc tham số (parameter binding) cho mọi thao tác truy vấn Database. Tuyệt đối không nối chuỗi biến trực tiếp vào câu lệnh SQL.
- **NFR-SEC-002 (XSS Protection)**: Toàn bộ dữ liệu do người dùng nhập trước khi render ra màn hình HTML bắt buộc phải được bọc qua hàm xử lý ký tự an toàn `htmlspecialchars($data, ENT_QUOTES, 'UTF-8')`.
- **NFR-SEC-003 (CSRF Protection)**: Mọi form gửi dữ liệu thay đổi trạng thái (`POST`, `PUT`, `DELETE`) phải chứa token CSRF ngẫu nhiên lưu trong Session và được kiểm tra hợp lệ tại tầng Middleware trước khi xử lý.
- **NFR-SEC-004 (Password Hashing)**: Mật khẩu người dùng được băm bằng thuật toán chuẩn công nghiệp `password_hash()` với độ phức tạp cao (BCRYPT / Argon2ID). Tuyệt đối không lưu mật khẩu dạng bản rõ (plain-text) hoặc MD5/SHA1.
- **NFR-SEC-005 (RBAC Enforcement)**: Mọi route hành động phía Backend phải kiểm tra quyền của Session trước khi thực hiện. Chặn đứng lỗi IDOR (Insecure Direct Object References) bằng cách kiểm tra quyền sở hữu bản ghi (ví dụ: Customer A chỉ xem được đơn hàng của chính Customer A).
- **NFR-SEC-006 (Secret Key Protection)**: Khóa API Gemini và cấu hình Database được lưu trong file `.env`. File này bắt buộc nằm trong `.gitignore` và bị chặn truy cập từ web browser thông qua cấu hình `.htaccess`.

### 7.2. Hiệu năng (Performance)
- **NFR-PERF-001 (Page Load Time)**: Thời gian phản hồi trang máy chủ (Server Response Time / TTFB) dưới **500ms** trong điều kiện mạng nội bộ/máy chủ chuẩn XAMPP. Thời gian tải toàn trang hoàn chỉnh (FCP) dưới **1.5 giây**.
- **NFR-PERF-002 (Database Indexing)**: Các trường thường xuyên dùng để tìm kiếm, lọc và kết nối bảng (`user_id`, `category_id`, `status`, `order_code`, `appointment_date`, `staff_id`, `created_at`) phải được đánh chỉ mục (Index) đầy đủ trong MySQL.
- **NFR-PERF-003 (Chatbot Response Latency)**: Thời gian phản hồi của Chatbot phụ thuộc vào mạng tới Gemini API, mục tiêu trả lời trong vòng **1.5 đến 3.0 giây**. Frontend có hiệu ứng loading (nhấp nháy dots) để người dùng không cảm thấy gián đoạn.

### 7.3. Tính khả dụng và Trải nghiệm người dùng (Usability)
- **NFR-USA-001 (Design Language)**: Tuân thủ triệt để phong cách **Luxury Wellness & Minimalist**. Màu sắc chủ đạo: Cream (`#FDFBF7`), Beige (`#F4EFEB`), Sage Green (`#8A9A86`), Champagne Gold (`#D4AF37`), Dark Charcoal (`#2C2A29`).
- **NFR-USA-002 (Typography)**: Font tiêu đề sang trọng (`Cormorant Garamond` hoặc `Playfair Display`), font nội dung rõ ràng, dễ đọc (`Inter`).
- **NFR-USA-003 (Responsive Design)**: Giao diện thích ứng linh hoạt (Responsive 100%) trên các độ phân giải: Mobile (375px+), Tablet (768px+) và Desktop (1200px+).

### 7.4. Độ tin cậy và Tính toàn vẹn dữ liệu (Reliability & Data Integrity)
- **NFR-REL-001 (ACID Transactions)**: Các quy trình then chốt (Tạo đơn hàng, Đặt lịch hẹn, Trừ/Hoàn tồn kho) phải được bao bọc trong MySQL Transactions. Nếu bất kỳ bước nào thất bại, toàn bộ thao tác phải được Rollback nguyên vẹn.
- **NFR-REL-002 (Foreign Key Constraints)**: Thiết lập ràng buộc khóa ngoại (Foreign Keys) với hành vi bảo vệ (`ON DELETE RESTRICT` hoặc `ON UPDATE CASCADE`) cho các mối quan hệ cha-con cốt lõi, ngăn chặn dữ liệu mồ côi (orphaned records).

### 7.5. Khả năng bảo trì (Maintainability)
- **NFR-MTN-001 (Clean Architecture)**: Tuân thủ mô hình MVC thuần. Mã nguồn phân tách rõ ràng: Model chỉ lo thao tác dữ liệu, Controller chỉ điều phối luồng và gọi Service, View chỉ chứa mã hiển thị HTML và echo biến. Tuyệt đối không viết câu lệnh SQL bên trong View.
- **NFR-MTN-002 (Coding Standard)**: Tuân thủ chuẩn PSR-12 cho mã nguồn PHP. Tên biến, hàm, class đặt bằng tiếng Anh mang tính gợi tả.

---

## 8. ĐẶC TẢ USE CASE CHI TIẾT (USE CASE SPECIFICATIONS)

### 8.1. Sơ đồ Use Case tổng quát

```mermaid
flowchart LR
    subgraph Actors
        Customer["Khách hàng (Customer)"]
        Staff["Nhân viên (Staff)"]
        Admin["Quản trị viên (Admin)"]
    end

    subgraph Auth & Profile
        UC01["UC-01: Đăng ký & Đăng nhập"]
        UC_Prof["Quản lý thông tin cá nhân"]
    end

    subgraph ECommerce
        UC02["UC-02: Mua hàng & Giỏ hàng"]
        UC03["UC-03: Thanh toán & Xử lý đơn"]
    end

    subgraph BookingModule
        UC04["UC-04: Đặt lịch dịch vụ Spa"]
        UC05["UC-05: Tiếp nhận & Cập nhật lịch hẹn"]
        UC07["UC-07: Quản lý lịch làm việc & Phân ca"]
    end

    subgraph Management
        UC06["UC-06: Quản lý Dịch vụ & Sản phẩm"]
        UC_Rep["Báo cáo & Thống kê doanh thu"]
    end

    subgraph AIModule
        UC08["UC-08: Tương tác tư vấn qua AI Chatbot"]
    end

    Customer --> UC01
    Customer --> UC_Prof
    Customer --> UC02
    Customer --> UC03
    Customer --> UC04
    Customer --> UC08

    Staff --> UC01
    Staff --> UC_Prof
    Staff --> UC05

    Admin --> UC01
    Admin --> UC03
    Admin --> UC05
    Admin --> UC06
    Admin --> UC07
    Admin --> UC_Rep
    Admin --> UC08
```

---

### 8.2. Đặc tả các Use Case cốt lõi

#### UC-01: Đăng ký và Đăng nhập
- **Mã Use Case**: UC-01
- **Tên Use Case**: Đăng ký và Đăng nhập tài khoản
- **Actor**: Guest, Customer, Staff, Admin
- **Mô tả**: Cho phép người dùng đăng ký tài khoản khách hàng mới hoặc đăng nhập vào hệ thống để truy cập đúng phân hệ được phân quyền.
- **Điều kiện tiên quyết**: Chưa đăng nhập vào hệ thống.
- **Luồng xử lý chính (Đăng nhập)**:
  1. Người dùng nhập Email/SĐT và Mật khẩu.
  2. Hệ thống kiểm tra mật khẩu đã mã hóa trong DB bằng `password_verify()`.
  3. Kiểm tra trạng thái tài khoản đang `active`.
  4. Hệ thống tái tạo Session ID để chống tấn công cố định phiên.
  5. Thiết lập thông tin Session và chuyển hướng đến Dashboard tương ứng của vai trò.
- **Luồng thay thế (Đăng ký Customer)**:
  1. Người dùng nhập thông tin đăng ký (Họ tên, Email, SĐT, Mật khẩu).
  2. Hệ thống kiểm tra tính duy nhất của Email và SĐT.
  3. Băm mật khẩu và lưu tài khoản mới với role `customer`.
  4. Tự động đăng nhập và đưa người dùng về trang chủ.
- **Hậu điều kiện**: Phiên đăng nhập hợp lệ được thiết lập.

---

#### UC-02: Mua hàng (Thêm giỏ hàng & Quản lý giỏ hàng)
- **Mã Use Case**: UC-02
- **Tên Use Case**: Thêm và quản lý sản phẩm trong giỏ hàng
- **Actor**: Guest, Customer
- **Mô tả**: Khách hàng chọn mua sản phẩm chăm sóc da và điều chỉnh số lượng trong giỏ hàng.
- **Điều kiện tiên quyết**: Sản phẩm đang bày bán và còn tồn kho.
- **Luồng xử lý chính**:
  1. Khách hàng xem danh mục hoặc chi tiết sản phẩm, chọn số lượng và bấm "Thêm vào giỏ".
  2. Hệ thống kiểm tra tồn kho khả dụng qua API AJAX.
  3. Cập nhật giỏ hàng trong Session (hoặc DB).
  4. Cập nhật badge số lượng giỏ hàng trên giao diện và hiển thị Toast thông báo.
  5. Khách hàng có thể truy cập trang `/cart` để tăng/giảm số lượng hoặc xóa sản phẩm.
- **Luồng thay thế**: Nếu số lượng yêu cầu vượt quá số lượng trong kho, hệ thống hiển thị thông báo lỗi và không thêm vào giỏ.
- **Hậu điều kiện**: Giỏ hàng lưu trữ đúng danh mục sản phẩm khách muốn mua.

---

#### UC-03: Thanh toán và Xử lý Đơn hàng
- **Mã Use Case**: UC-03
- **Tên Use Case**: Thanh toán đơn hàng và Quản trị đơn hàng
- **Actor**: Customer, Admin
- **Mô tả**: Khách hàng chốt đơn hàng mỹ phẩm và Admin kiểm tra, đóng gói, giao hàng.
- **Điều kiện tiên quyết**: Giỏ hàng có sản phẩm; Khách hàng đã đăng nhập tài khoản.
- **Luồng xử lý chính**:
  1. Khách hàng vào trang Checkout, xác nhận thông tin người nhận hàng, địa chỉ giao hàng.
  2. Áp dụng mã Voucher (nếu có) -> Hệ thống trừ tiền giảm giá.
  3. Chọn phương thức thanh toán: COD hoặc Chuyển khoản ngân hàng.
  4. Bấm "Xác nhận đặt hàng".
  5. Hệ thống khởi tạo Database Transaction: Khóa và trừ tồn kho, tạo bản ghi `orders` (trạng thái `pending`), tạo chi tiết `order_items` lưu giá snapshot, xóa giỏ hàng.
  6. Khách hàng nhận được mã đơn và hướng dẫn chuyển khoản (nếu chọn Chuyển khoản).
  7. Admin xem danh sách đơn hàng mới trên Admin Dashboard, xác nhận tiền về (với Chuyển khoản) hoặc xác nhận đơn (với COD) và chuyển trạng thái sang `confirmed` -> `processing` -> `shipping` -> `delivered`.
- **Luồng thay thế**: Nếu thanh toán chuyển khoản quá thời hạn hoặc khách yêu cầu hủy, Admin hủy đơn và hệ thống tự động hoàn lại tồn kho cho sản phẩm.
- **Hậu điều kiện**: Đơn hàng hoàn tất vòng đời, sản phẩm được giao đến tay khách hàng.

---

#### UC-04: Đặt lịch dịch vụ Spa
- **Mã Use Case**: UC-04
- **Tên Use Case**: Khách hàng đặt lịch hẹn dịch vụ Spa
- **Actor**: Customer
- **Mô tả**: Khách hàng lựa chọn một hoặc nhiều dịch vụ, chọn Kỹ thuật viên (hoặc để hệ thống tự xếp) và chọn khung giờ hợp lệ còn trống.
- **Điều kiện tiên quyết**: Đã đăng nhập tài khoản Customer.
- **Luồng xử lý chính**:
  1. Khách hàng vào trang Đặt lịch (`/booking`).
  2. Chọn 1 hoặc nhiều dịch vụ (Ví dụ: Chăm sóc da + Massage).
  3. Hệ thống tính tổng thời lượng = Tổng thời lượng dịch vụ + 15 phút Buffer Time.
  4. Khách hàng chọn Ngày hẹn và Kỹ thuật viên mong muốn (hoặc chọn "Tự động gán").
  5. Hệ thống tính toán và hiển thị các khung giờ trống thỏa mãn ca làm việc và không trùng lịch.
  6. Khách hàng bấm chọn một khung giờ (Ví dụ: 14:00 - 15:45).
  7. Khách hàng nhập ghi chú cá nhân và bấm "Xác nhận đặt lịch".
  8. Backend mở Transaction: Khóa và kiểm tra lại slot, tạo bản ghi `appointments` với trạng thái `pending`.
  9. Hệ thống hiển thị thông báo đặt lịch thành công kèm mã lịch hẹn.
- **Luồng thay thế (Xung đột đồng thời)**: Nếu trong lúc khách đang xác nhận mà có khách khác nhanh tay đặt trước đúng khung giờ đó, Backend trả về thông báo "Khung giờ này vừa có người đặt, quý khách vui lòng chọn giờ khác".
- **Hậu điều kiện**: Lịch hẹn được tạo trong cơ sở dữ liệu với trạng thái `pending`.

---

#### UC-05: Nhân viên tiếp nhận và Cập nhật Lịch hẹn
- **Mã Use Case**: UC-05
- **Tên Use Case**: Xử lý và hoàn thành lịch hẹn dịch vụ
- **Actor**: Staff, Admin
- **Mô tả**: Kỹ thuật viên xem danh sách lịch hẹn của bản thân và cập nhật trạng thái phục vụ khách hàng.
- **Điều kiện tiên quyết**: Đăng nhập quyền Staff; Đã được phân công lịch hẹn.
- **Luồng xử lý chính**:
  1. Nhân viên truy cập Staff Dashboard, xem danh sách lịch hẹn trong ngày.
  2. Xem chi tiết thông tin dịch vụ và các lưu ý đặc biệt của khách hàng.
  3. Khi đón khách vào phòng trị liệu: Bấm "Bắt đầu phục vụ" (Trạng thái chuyển sang `in_progress`).
  4. Khi hoàn thành toàn bộ liệu trình: Bấm "Hoàn thành" (Trạng thái chuyển sang `completed`).
  5. Khách hàng tiến hành thanh toán dịch vụ tại quầy tiếp tân của Spa.
- **Luồng thay thế**: Nếu khách hàng không đến sau 30 phút tính từ giờ hẹn, Admin hoặc Staff đánh dấu `no_show`.
- **Hậu điều kiện**: Lịch hẹn được hoàn thành, sẵn sàng để khách hàng gửi đánh giá chất lượng.

---

#### UC-06: Admin quản lý Dịch vụ Spa
- **Mô tả**: Thêm mới, chỉnh sửa thông tin mô tả, thời lượng, giá tiền của các dịch vụ Spa.
- **Actor**: Admin
- **Điều kiện tiên quyết**: Đăng nhập quyền Admin.
- **Luồng xử lý chính**:
  1. Admin vào mục Quản lý Dịch vụ (`/admin/services`).
  2. Thực hiện thêm mới dịch vụ hoặc cập nhật dịch vụ hiện có: Tên dịch vụ, Danh mục, Thời lượng (phút), Giá niêm yết, Ảnh minh họa, Mô tả các bước liệu trình.
  3. Nhấn "Lưu". Dữ liệu được cập nhật tức thời trên website.
- **Hậu điều kiện**: Menu dịch vụ của Spa được cập nhật chính xác.

---

#### UC-07: Admin quản lý Lịch làm việc và Phân ca
- **Mô tả**: Thiết lập ca trực cho từng kỹ thuật viên và chặn các ngày nghỉ của Spa.
- **Actor**: Admin
- **Điều kiện tiên quyết**: Đăng nhập quyền Admin.
- **Luồng xử lý chính**:
  1. Admin mở giao diện `/admin/schedules`.
  2. Chọn Kỹ thuật viên và chọn các ngày trong tuần.
  3. Điền giờ bắt đầu và giờ kết thúc ca làm việc (Ví dụ: 09:00 - 18:00).
  4. Đánh dấu các ngày nghỉ phép của nhân viên hoặc ngày lễ toàn Spa nghỉ.
  5. Lưu cấu hình. Thuật toán tìm slot trống sẽ tự động áp dụng cấu hình này.
- **Hậu điều kiện**: Lịch trực nhân viên được xác lập làm căn cứ tính toán đặt lịch.

---

#### UC-08: Khách hàng sử dụng AI Chatbot
- **Mô tả**: Khách hàng trò chuyện với trợ lý ảo Gemini để nhận tư vấn mỹ phẩm, dịch vụ và được hướng dẫn đặt lịch hẹn.
- **Actor**: Guest, Customer
- **Điều kiện tiên quyết**: Mở widget chat trên website.
- **Luồng xử lý chính**:
  1. Khách hàng gửi tin nhắn thắc mắc (về tình trạng da, bảng giá dịch vụ, tìm kiếm sản phẩm).
  2. Backend tiếp nhận, truy xuất dữ liệu sản phẩm/dịch vụ từ MySQL và chuyển giao cho Gemini API cùng System Prompt.
  3. Gemini tổng hợp câu trả lời tư vấn tinh tế, chuẩn xác theo dữ liệu Spa và gửi về Frontend.
  4. Nếu khách hàng có nhu cầu đặt lịch, Chatbot gửi link trực tiếp đưa khách đến form Đặt lịch với dịch vụ tương ứng đã được điền sẵn.
- **Luồng thay thế**: Nếu người dùng hỏi các vấn đề không liên quan đến Spa hoặc cố tình tấn công prompt (Prompt Injection), AI lịch sự từ chối và hướng sự tập trung về dịch vụ chăm sóc sắc đẹp của LUMIÈRE SPA.
- **Hậu điều kiện**: Khách hàng được giải đáp thắc mắc nhanh chóng và điều hướng đặt lịch hiệu quả.

---

## 9. BẢNG TỔNG HỢP QUY TẮC NGHIỆP VỤ (BUSINESS RULES SUMMARY - BR)

| Mã BR | Tên quy tắc nghiệp vụ | Mô tả chi tiết quy tắc | Phân hệ liên quan |
| :--- | :--- | :--- | :--- |
| **BR-001** | Kiểm soát phân quyền tuyệt đối tại Backend | Mọi request truy cập các chức năng quản trị hoặc dữ liệu cá nhân phải được kiểm tra quyền của Session ở tầng Backend, không dựa vào việc ẩn/hiện nút ở giao diện. | Toàn hệ thống |
| **BR-002** | Giới hạn đặt lịch theo ca làm việc của KTV | Khung giờ hẹn của khách hàng $[\text{Giờ bắt đầu}, \text{Giờ kết thúc} + 15p]$ bắt buộc phải nằm trọn vẹn trong ca trực hợp lệ của Kỹ thuật viên đó. | Booking / Staff |
| **BR-003** | Chống đặt trùng lịch (No Double-Booking) | Một Kỹ thuật viên tại một thời điểm chỉ phục vụ tối đa duy nhất 01 lịch hẹn. Tuyệt đối không cho phép tạo lịch hẹn có khoảng thời gian giao cắt với lịch hẹn đã có của KTV. | Booking |
| **BR-004** | Thời gian đệm chuẩn bị (Buffer Time) | Sau mỗi lịch hẹn, hệ thống tự động cộng thêm 15 phút đệm để KTV dọn dẹp, khử khuẩn phòng và chuẩn bị dụng cụ trước khi đón lượt khách tiếp theo. | Booking |
| **BR-005** | Tính tổng thời lượng gộp dịch vụ | Khi khách đặt nhiều dịch vụ trong 1 lịch hẹn, tổng thời lượng chiếm chỗ bằng tổng thời lượng của các dịch vụ đã chọn cộng với 15 phút Buffer Time. | Booking |
| **BR-006** | Cơ chế khóa đồng thời khi đặt lịch | Backend phải sử dụng Transaction và `SELECT ... FOR UPDATE` khi kiểm tra và chốt lịch để loại trừ hoàn toàn nguy cơ 2 khách hàng đặt cùng một slot giờ tại cùng một mili-giây. | Booking |
| **BR-007** | Quy định hủy lịch hẹn của Khách hàng | Khách hàng chỉ có thể tự hủy lịch hẹn trực tuyến khi thời điểm hủy cách giờ hẹn bắt đầu từ **2 tiếng trở lên**. Dưới 2 tiếng, bắt buộc phải liên hệ Hotline Spa. | Booking / Customer |
| **BR-008** | Lưu giá Snapshot cho Đơn hàng & Dịch vụ | Đơn giá sản phẩm và đơn giá dịch vụ phải được lưu cứng vào bảng chi tiết tại thời điểm tạo giao dịch, không bị thay đổi khi bảng giá niêm yết thay đổi sau này. | Order / Booking |
| **BR-009** | Trừ và hoàn trả tồn kho tự động | Tồn kho sản phẩm được trừ ngay khi tạo đơn hàng (`pending`). Nếu đơn hàng chuyển sang trạng thái `cancelled`, hệ thống tự động hoàn lại tồn kho tương ứng. | Order / Inventory |
| **BR-010** | Điều kiện đánh giá minh bạch | Khách hàng chỉ được quyền viết đánh giá cho sản phẩm nếu đã có đơn hàng ở trạng thái `delivered`, hoặc cho dịch vụ nếu đã có lịch hẹn ở trạng thái `completed`. | Review |
| **BR-011** | Giới hạn và điều kiện áp dụng Voucher | Voucher chỉ có hiệu lực khi: Đang `active`, nằm trong khoảng ngày bắt đầu/kết thúc, còn lượt dùng, giá trị đơn hàng đạt mức tối thiểu và chưa vượt quá số lần cho phép/khách hàng. | Voucher / Order |
| **BR-012** | Chatbot không tự ý tạo giao dịch | AI Chatbot chỉ có quyền đọc dữ liệu để tư vấn. Chatbot tuyệt đối không tự ý thêm bản ghi đơn hàng hoặc lịch hẹn vào Database khi khách hàng chưa chủ động xác nhận trên giao diện web. | AI Chatbot |
| **BR-013** | Grounding dữ liệu AI chống ảo giác | Thông tin về bảng giá, thành phần sản phẩm, quy trình dịch vụ và tình trạng tồn kho do Chatbot trả lời phải dựa 100% trên dữ liệu truy vấn từ MySQL, không tự suy diễn. | AI Chatbot |
| **BR-014** | Bảo mật API Key của bên thứ ba | Toàn bộ khóa bảo mật của Gemini API và kết nối Database phải đặt trong file cấu hình `.env` máy chủ, tuyệt đối không gửi hoặc xuất hiện trong mã nguồn JavaScript phía Client. | Security |
| **BR-015** | Đối soát thanh toán chuyển khoản thủ công | Đối với hình thức thanh toán Chuyển khoản ngân hàng, chỉ khi Quản trị viên (Admin) đối soát tiền đã nổi trên tài khoản ngân hàng và bấm xác nhận trên hệ thống thì đơn hàng mới chuyển sang trạng thái `confirmed`. | Payment / Order |

---

## 10. PHẠM VI DỰ ÁN (IN-SCOPE & OUT-OF-SCOPE)

### 10.1. Trong phạm vi phiên bản 1.0 (In-Scope)
- Website dành cho **01 cơ sở Spa duy nhất** mang thương hiệu LUMIÈRE SPA.
- Đầy đủ 3 phân hệ tương ứng với 3 vai trò: **Customer Website**, **Staff Dashboard**, **Admin Dashboard**.
- Phân hệ E-commerce hoàn chỉnh: Danh mục, Chi tiết sản phẩm, Giỏ hàng AJAX, Checkout, Theo dõi đơn hàng, Quản lý kho cơ bản (Tồn kho).
- Phương thức thanh toán phiên bản đầu: **COD** (Tiền mặt khi nhận hàng) và **Chuyển khoản ngân hàng** (Hiển thị thông tin/QR VietQR và Admin đối soát thủ công).
- Phân hệ Booking hoàn chỉnh: Đặt nhiều dịch vụ cùng lúc, tự chọn hoặc tự gán KTV, tính toán slot trống tự động theo ca trực, loại trừ trùng lịch và Buffer Time 15 phút.
- Phân hệ AI Chatbot: Tích hợp Gemini API thông qua Backend PHP, grounding dữ liệu từ MySQL, hỗ trợ tư vấn dịch vụ, sản phẩm và điều hướng đặt lịch.
- Quản lý Voucher khuyến mãi, Đánh giá sản phẩm/dịch vụ của khách hàng đủ điều kiện.
- Báo cáo thống kê doanh thu và hoạt động cơ bản trên Admin Dashboard.
- Phong cách giao diện chuẩn **Luxury Wellness & Minimalist**, responsive đa thiết bị, sử dụng thuần HTML5, CSS3, JavaScript.

### 10.2. Ngoài phạm vi phiên bản 1.0 (Out-of-Scope)
- **Không phát triển ứng dụng di động riêng biệt (Native Mobile App iOS/Android)**: Chỉ phát triển giao diện Web Responsive tối ưu cho trình duyệt di động.
- **Không quản lý nhiều chi nhánh (Multi-branch)**: Không có logic chuyển đổi chi nhánh, kho hàng theo chi nhánh hay phân bổ nhân sự giữa các cơ sở.
- **Không xây dựng sàn thương mại điện tử nhiều Spa (Multi-tenant Marketplace)**: Không có cơ chế đăng ký gian hàng cho các chủ Spa khác.
- **Không tích hợp cổng thanh toán trực tuyến tự động phức tạp (VNPAY, MoMo, ZaloPay, Stripe)**: Nhằm đảm bảo tính thực tế, an toàn và không giả lập luồng thanh toán khi chưa có hợp đồng doanh nghiệp với các bên trung gian thanh toán.
- **Không xây dựng hệ thống tích điểm thành viên đa tầng phức tạp (Loyalty Tier/Points)**: Giữ luồng mua sắm và đặt lịch tinh gọn, hiệu quả nhất.
- **Không tích hợp thiết bị phần cứng IoT**: Không tích hợp khóa từ, máy in hóa đơn chuyên dụng hoặc cảm biến tại phòng trị liệu.

---

## 11. CÂU HỎI MỞ & GIẢ ĐỊNH KỸ THUẬT (OPEN QUESTIONS & ASSUMPTIONS)

### 11.1. Các giả định kỹ thuật (Technical Assumptions)
1. **Môi trường máy chủ**: Dự án chạy trên máy chủ Apache với module `mod_rewrite` được kích hoạt sẵn để xử lý Pretty URL (Routing tập trung qua `public/index.php`).
2. **Khung giờ hoạt động của Spa**: Mặc định giờ mở cửa nhận khách của Spa là từ **08:30 sáng** đến **20:30 tối** các ngày trong tuần (có thể điều chỉnh bởi Admin qua cấu hình lịch làm việc).
3. **Mô hình AI Gemini**: Sử dụng endpoint chính thức của Google Gemini API (model `gemini-1.5-flash` hoặc `gemini-2.0-flash` tùy hạn ngạch) để đảm bảo tốc độ phản hồi nhanh nhất và tiết kiệm chi phí/token.
4. **Session Storage**: Trong môi trường đơn máy chủ (XAMPP/Single Server), phiên làm việc được quản lý mặc định qua file session bảo mật của PHP.

### 11.2. Điểm cần người dùng (Chủ đầu tư) xác nhận thêm (Open Questions)
1. **Chính sách đặt cọc dịch vụ Spa**: Phiên bản 1.0 hiện đang thiết kế theo hướng *Khách đặt lịch giữ chỗ trước và thanh toán toàn bộ chi phí tại quầy sau khi trải nghiệm liệu trình*. Spa có yêu cầu bắt buộc khách phải chuyển khoản đặt cọc trước một phần chi phí (ví dụ: 20% hoặc 100.000đ) đối với các dịch vụ có giá trị cao không?
2. **Hình ảnh mỹ phẩm & Banner Spa**: Trong quá trình dựng giao diện ở Prompt 02, nhóm phát triển có thể sử dụng các hình ảnh thẩm mỹ chuẩn phong cách Luxury Wellness từ Unsplash/Pexels với tỷ lệ khung hình thống nhất không?
3. **Thời gian lưu trữ hội thoại Chatbot**: Admin có muốn giới hạn tự động dọn dẹp các đoạn chat ẩn danh không phát sinh giao dịch sau 30 ngày để tối ưu dung lượng Database không?
