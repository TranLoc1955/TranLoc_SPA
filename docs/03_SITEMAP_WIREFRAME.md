# TÀI LIỆU CẤU TRÚC WEBSITE & THIẾT KẾ WIREFRAME (SITEMAP & WIREFRAME DESIGN)
## HỆ THỐNG QUẢN LÝ DỊCH VỤ SPA & THƯƠNG MẠI ĐIỆN TỬ — LUMIÈRE SPA

---

### BẢNG THEO DÕI LỊCH SỬ THAY ĐỔI TÀI LIỆU

| Phiên bản | Ngày cập nhật | Người thực hiện | Mô tả nội dung thay đổi |
| :--- | :--- | :--- | :--- |
| **1.0.0** | 09/11/2026 | Senior UI/UX Designer & System Analyst | Khởi tạo tài liệu Sitemap, Route & RBAC Matrix, Wireframe 6 bước đặt lịch, User Flows và Traceability |
| **1.1.0** | 09/11/2026 | Senior System Analyst & UI/UX Designer | **Rà soát & Hoàn thiện (Prompt 03.1)**:<br>- Thống nhất quyền Booking: Guest duyệt Bước 1-3; bắt buộc đăng nhập/đăng ký tại Bước 4; `/booking` (`Public`/`Customer`), `/booking/confirm` (`Customer`).<br>- Bổ sung đầy đủ Wireframe cho các màn hình còn thiếu (Customer, Staff, Admin).<br>- Phân tách rành mạch `/admin/dashboard` (Vận hành tức thời) và `/admin/reports` (Báo cáo chuyên sâu theo FR-DASH-001/002).<br>- Làm rõ mâu thuẫn quyền `no_show`: Thống nhất chỉ Admin có quyền đánh dấu `no_show` để bảo vệ tính khách quan.<br>- Chuẩn hóa quy tắc xử lý Race condition tại Bước 5 (giữ nguyên dịch vụ/KTV, yêu cầu chọn lại slot).<br>- Bổ sung quy tắc bảo mật giao diện, khước từ y khoa và cập nhật Ma trận Traceability chuẩn xác 100% với SRS. |

---

## MỤC LỤC

1. [Tổng quan Kiến trúc Thông tin (Information Architecture Overview)](#1-tổng-quan-kiến-trúc-thông-tin-information-architecture-overview)
2. [Cấu trúc Sitemap Toàn diện (Comprehensive Sitemap Tree)](#2-cấu-trúc-sitemap-toàn-diện-comprehensive-sitemap-tree)
3. [Bảng Phân định Route, Quyền truy cập & Phương thức HTTP (Route & RBAC Matrix)](#3-bảng-phân-định-route-quyền-truy-cập--phương-thức-http-route--rbac-matrix)
4. [Thiết kế Hệ thống Điều hướng (Navigation System Architecture)](#4-thiết-kế-hệ-thống-điều-hướng-navigation-system-architecture)
5. [Wireframe Chi tiết Từng Màn hình (Detailed Screen Wireframes)](#5-wireframe-chi-tiết-từng-màn-hình-detailed-screen-wireframes)
   - 5.1. [Phân hệ Khách hàng (Customer Website)](#51-phân-hệ-khách-hàng-customer-website)
   - 5.2. [Quy trình Đặt lịch Dịch vụ Chuẩn 6 Bước (Smart Booking Wizard)](#52-quy-trình-đặt-lịch-dịch-vụ-chuẩn-6-bước-smart-booking-wizard)
   - 5.3. [Phân hệ Quản lý Cá nhân Khách hàng (Customer Account)](#53-phân-hệ-quản-lý-cá-nhân-khách-hàng-customer-account)
   - 5.4. [Phân hệ Nhân viên Kỹ thuật (Staff Dashboard & Schedule)](#54-phân-hệ-nhân-viên-kỹ-thuật-staff-dashboard--schedule)
   - 5.5. [Phân hệ Quản trị viên (Admin Dashboard & Management Modules)](#55-phân-hệ-quản-trị-viên-admin-dashboard--management-modules)
   - 5.6. [AI Chatbot Widget Wireframe (Luxury Concierge)](#56-ai-chatbot-widget-wireframe-luxury-concierge)
6. [Mô tả Các Luồng Người dùng Trọng yếu (Core User Flows)](#6-mô-tả-các-luồng-người-dùng-trọng-yếu-core-user-flows)
7. [Quy chuẩn Wireframe Đáp ứng Đa Thiết bị (Responsive Adaptations)](#7-quy-chuẩn-wireframe-đáp-ứng-đa-thiết-bị-responsive-adaptations)
8. [Quy chuẩn Bảo mật Dữ liệu & An toàn Giao diện (Security & Privacy UI Rules)](#8-quy-chuẩn-bảo-mật-dữ-liệu--an-toàn-giao-diện-security--privacy-ui-rules)
9. [Ma trận Truy vết Yêu cầu Phần mềm (Traceability Matrix)](#9-ma-trận-truy-vết-yêu-cầu-phần-mềm-traceability-matrix)
10. [Ghi nhận Điểm Cần Xác nhận & Giả định Thiết kế (Open Questions)](#10-ghi-nhận-điểm-cần-xác-nhận--giả-định-thiết-kế-open-questions)

---

## 1. TỔNG QUAN KIẾN TRÚC THÔNG TIN (INFORMATION ARCHITECTURE OVERVIEW)

Hệ thống **LUMIÈRE SPA** là giải pháp số hóa toàn diện dành cho **01 cơ sở Spa duy nhất** (Single-facility), phân tách tuyệt đối ranh giới quyền hạn giữa 3 nhóm người dùng: **Customer** (Khách hàng & Khách vãng lai), **Staff** (Kỹ thuật viên trị liệu), và **Admin** (Quản trị viên / Chủ Spa).

### Nguyên tắc cốt lõi:
1. **Phân quyền thực thi tại Backend**: Giao diện chỉ hiển thị những gì người dùng được phép thao tác. Quyền truy cập được bảo vệ ở tầng Router/Middleware, không dựa vào việc ẩn nút trên trình duyệt.
2. **Quy trình Đặt lịch Khách vãng lai thân thiện (Guest-friendly Booking)**: Khách chưa đăng nhập (Guest) được phép tự do khám phá dịch vụ, chọn chuyên viên và tra cứu khung giờ trống (Bước 1, 2, 3). Khi chuyển sang Bước 4 (Nhập thông tin cá nhân), hệ thống kích hoạt chốt chặn xác thực (Modal Đăng nhập / Đăng ký nhanh) để liên kết lịch hẹn vào tài khoản cá nhân.
3. **Phân tách rành mạch Vận hành và Báo cáo chiến lược**:
   - `/admin/dashboard`: Trung tâm chỉ huy vận hành hàng ngày (KPI tức thời, tác vụ khẩn cấp, đơn hàng/lịch hẹn mới).
   - `/admin/reports`: Trung tâm phân tích kinh doanh chuyên sâu (Lọc theo khoảng ngày, cơ cấu doanh thu, hiệu suất KTV, Top dịch vụ/sản phẩm).
4. **Bảo mật và Quyền riêng tư Y tế**: Ghi chú sức khỏe là hoàn toàn tự nguyện, bảo mật nội bộ; Trợ lý ảo AI tuyệt đối không chẩn đoán y khoa.

---

## 2. CẤU TRÚC SITEMAP TOÀN DIỆN (COMPREHENSIVE SITEMAP TREE)

```mermaid
graph TD
    Root["LUMIÈRE SPA SYSTEM"]

    subgraph CustomerPortal ["1. Customer / Guest Portal (Public & Auth)"]
        Home["Trang chủ (/)"]
        About["Về chúng tôi (/about)"]
        Services["Dịch vụ Spa (/services & /services/{slug})"]
        Products["Cửa hàng Mỹ phẩm (/products & /products/{slug})"]
        Cart["Giỏ hàng (/cart)"]
        Checkout["Thanh toán (/checkout)"]
        OrderSuccess["Đặt hàng thành công (/order/success/{code})"]
        BookingWizard["Đặt lịch 6 bước (/booking)"]
        BookingSuccess["Đặt lịch thành công (/booking/success/{code})"]
        AuthLogin["Đăng nhập (/login)"]
        AuthRegister["Đăng ký (/register)"]
        Chatbot["Trợ lý ảo Gemini (/api/chatbot/message)"]
    end

    subgraph CustomerAccountPortal ["2. Customer Account Portal (Auth: Customer)"]
        CustProfile["Hồ sơ cá nhân & Đổi mật khẩu (/account/profile)"]
        CustOrders["Đơn hàng của tôi (/account/orders & {code})"]
        CustAppointments["Lịch hẹn của tôi (/account/appointments & {id})"]
        CustReview["Đánh giá Sản phẩm / Dịch vụ (/reviews/create)"]
    end

    subgraph StaffPortal ["3. Staff Portal (Auth: Staff)"]
        StaffDash["Staff Dashboard (/staff/dashboard)"]
        StaffSchedule["Lịch làm việc cá nhân (/staff/schedule)"]
        StaffAppointments["Danh sách lịch hẹn hôm nay (/staff/appointments)"]
        StaffApptDetail["Chi tiết lịch hẹn & Cập nhật (/staff/appointments/{id})"]
        StaffProfile["Hồ sơ nhân viên & Đổi mật khẩu (/staff/profile)"]
    end

    subgraph AdminPortal ["4. Admin Portal (Auth: Admin)"]
        AdminDash["Admin Dashboard tổng quan (/admin/dashboard)"]
        AdminReports["Báo cáo & Thống kê doanh thu (/admin/reports)"]
        AdminServices["Quản lý Dịch vụ Spa (/admin/services)"]
        AdminCategories["Quản lý Danh mục SP & DV (/admin/categories)"]
        AdminProducts["Quản lý Sản phẩm & Kho (/admin/products)"]
        AdminOrders["Quản lý Đơn hàng & Duyệt thanh toán (/admin/orders)"]
        AdminBookings["Quản lý Lịch hẹn & Điều phối KTV (/admin/appointments)"]
        AdminStaff["Quản lý Nhân viên KTV (/admin/staff)"]
        AdminSchedules["Quản lý Lịch làm việc & Ngày nghỉ (/admin/schedules)"]
        AdminVouchers["Quản lý Voucher Khuyến mãi (/admin/vouchers)"]
        AdminReviews["Kiểm duyệt Đánh giá (/admin/reviews)"]
        AdminChatbot["Nhật ký Hội thoại AI Chatbot (/admin/chatbot/logs)"]
        AdminLogs["Nhật ký Hoạt động Hệ thống (/admin/logs)"]
    end

    Root --> CustomerPortal
    Root --> CustomerAccountPortal
    Root --> StaffPortal
    Root --> AdminPortal
```

---

## 3. BẢNG PHÂN ĐỊNH ROUTE, QUYỀN TRUY CẬP & PHƯƠNG THỨC HTTP (ROUTE & RBAC MATRIX)

| Route URI | Phương thức | Tên màn hình / Chức năng | Phân quyền RBAC | Ràng buộc bảo mật & Quy tắc nghiệp vụ |
| :--- | :---: | :--- | :--- | :--- |
| `/` | `GET` | Trang chủ (Homepage) | `Public` | Công khai, giới thiệu dịch vụ chữ ký, mỹ phẩm tiêu biểu. |
| `/about` | `GET` | Giới thiệu thương hiệu Spa | `Public` | Không gian cơ sở, câu chuyện thảo dược, đội ngũ chuyên gia. |
| `/services` | `GET` | Danh sách Dịch vụ Spa | `Public` | Lọc theo danh mục, hiển thị thời lượng (phút), giá niêm yết. |
| `/services/{slug}` | `GET` | Chi tiết Dịch vụ Spa | `Public` | Mô tả các bước liệu trình, nút điều hướng đặt lịch. |
| `/products` | `GET` | Cửa hàng Mỹ phẩm | `Public` | Phân trang, lọc danh mục, tìm kiếm, hiển thị tồn kho. |
| `/products/{slug}` | `GET` | Chi tiết Sản phẩm | `Public` | Thành phần hữu cơ, hướng dẫn sử dụng, đánh giá đã duyệt. |
| `/cart` | `GET` | Giỏ hàng mua sắm | `Public` / `Customer` | Quản lý item trong Session (khách) hoặc đồng bộ tài khoản. |
| `/cart/add` | `POST` | Thêm vào giỏ hàng (AJAX) | `Public` / `Customer` | Kiểm tra tồn kho khả dụng thời gian thực (`stock_quantity`). |
| `/cart/update` | `POST` | Cập nhật số lượng (AJAX)| `Public` / `Customer` | Kiểm tra giới hạn kho, tính lại Subtotal & Grand Total. |
| `/cart/remove` | `POST` | Xóa món khỏi giỏ hàng | `Public` / `Customer` | Xóa bản ghi trong Session/DB. |
| `/checkout` | `GET` | Màn hình Thanh toán | `Customer` | **Bắt buộc Customer**; nếu là Guest chuyển hướng qua `/login`. |
| `/checkout/process`| `POST` | Xử lý tạo đơn hàng | `Customer` | Bọc Database Transaction, trừ tồn kho tức thì (`pending`). |
| `/order/success/{code}`| `GET`| Đặt hàng thành công | `Customer` | Xem mã đơn, hướng dẫn COD hoặc mã QR VietQR động. |
| `/booking` | `GET` | Wizard Đặt lịch 6 bước | `Public` / `Customer` | **Guest được xem Bước 1, 2, 3; Bắt buộc đăng nhập tại Bước 4**. |
| `/booking/confirm` | `POST` | Chốt lưu lịch hẹn | `Customer` | **Chỉ Customer đã xác thực**; kiểm tra xung đột slot tại server. |
| `/booking/success/{code}`| `GET`| Đặt lịch thành công | `Customer` | Xuất mã lịch hẹn, phiếu xác nhận và hướng dẫn chuẩn bị. |
| `/login` | `GET`, `POST`| Đăng nhập hệ thống | `Public` | Tái tạo Session ID chống Session Fixation; điều hướng theo role. |
| `/register` | `GET`, `POST`| Đăng ký tài khoản | `Public` | Chỉ đăng ký role `customer`; băm mật khẩu chuẩn BCRYPT. |
| `/logout` | `POST` | Đăng xuất an toàn | `Authenticated` | Xác thực CSRF Token, hủy session và cookie phiên làm việc. |
| `/account/profile` | `GET`, `POST`| Quản lý Hồ sơ cá nhân | `Customer` | Đổi tên, SĐT, địa chỉ mặc định, đổi mật khẩu cá nhân. |
| `/account/orders` | `GET` | Đơn hàng của tôi | `Customer` | Lọc theo trạng thái; chỉ xem đơn khớp `user_id` sở hữu. |
| `/account/orders/{code}`| `GET`| Chi tiết đơn hàng | `Customer` | Xem snapshot giá, phí ship, địa chỉ nhận hàng, hủy đơn `pending`. |
| `/account/appointments`| `GET`| Lịch hẹn của tôi | `Customer` | Xem danh sách lịch sắp tới và lịch sử đã trải nghiệm. |
| `/account/appointments/{id}`| `GET`| Chi tiết lịch hẹn | `Customer` | Xem chi tiết dịch vụ, KTV phục vụ, nút hủy nếu cách giờ hẹn $\ge 2$h. |
| `/reviews/create` | `POST` | Gửi đánh giá sao | `Customer` | Chỉ gửi khi đơn đã `delivered` hoặc lịch hẹn đã `completed`. |
| `/api/chatbot/message`| `POST` | Endpoint Chatbot AI | `Public` / `Customer` | Backend gọi Gemini API, grounding dữ liệu MySQL thực tế. |
| `/staff/dashboard` | `GET` | Dashboard Nhân viên | `Staff` | Ca làm việc hôm nay, tiến độ phục vụ khách hàng. |
| `/staff/schedule` | `GET` | Lịch làm việc cá nhân | `Staff` | Xem ca trực trong tuần/tháng, ngày nghỉ được duyệt. |
| `/staff/appointments` | `GET` | Lịch hẹn được phân công | `Staff` | Chỉ xem danh sách khách gán đúng `staff_id` của mình. |
| `/staff/appointments/{id}`| `GET`| Chi tiết ca trị liệu | `Staff` | Xem dịch vụ cần làm, ghi chú thể trạng tùy chọn của khách. |
| `/staff/appointments/{id}/status`| `POST`| Cập nhật tiến độ ca | `Staff` | **Chỉ được chuyển sang `in_progress` hoặc `completed`**. |
| `/staff/profile` | `GET`, `POST`| Thông tin cá nhân Staff | `Staff` | Xem thông tin hồ sơ KTV, cập nhật mật khẩu. |
| `/admin/dashboard` | `GET` | Dashboard Vận hành | `Admin` | 4 thẻ KPI tức thời, biểu đồ 14 ngày, việc khẩn cấp hôm nay. |
| `/admin/reports` | `GET` | Báo cáo & Thống kê | `Admin` | Báo cáo doanh thu lọc theo ngày, Top DV/SP, hiệu suất KTV. |
| `/admin/services` | `GET`, `POST`| Quản lý Dịch vụ Spa | `Admin` | CRUD dịch vụ, định giá, thời lượng, Soft Delete (`active`/`inactive`). |
| `/admin/categories` | `GET`, `POST`| Quản lý Danh mục | `Admin` | Quản lý danh mục Sản phẩm & Dịch vụ. |
| `/admin/products` | `GET`, `POST`| Quản lý Sản phẩm & Kho | `Admin` | CRUD sản phẩm, điều chỉnh số lượng tồn kho `stock_quantity`. |
| `/admin/orders` | `GET` | Quản lý Đơn hàng | `Admin` | Xem toàn bộ đơn hàng, lọc theo trạng thái, tìm mã đơn. |
| `/admin/orders/{id}/status`| `POST`| Cập nhật trạng thái đơn| `Admin` | Duyệt thanh toán chuyển khoản, đổi trạng thái giao hàng. |
| `/admin/appointments` | `GET` | Quản lý Lịch hẹn Spa | `Admin` | Quản lý lịch hẹn toàn Spa dạng Calendar/List, lọc KTV. |
| `/admin/appointments/{id}/dispatch`| `POST`| Điều phối / Đổi KTV | `Admin` | Phân công lại KTV (hệ thống tự động kiểm tra slot trống). |
| `/admin/appointments/{id}/status`| `POST`| Quản lý trạng thái hẹn | `Admin` | Duyệt `confirmed`, hủy lịch, **đánh dấu `no_show`** (Độc quyền Admin). |
| `/admin/staff` | `GET`, `POST`| Quản lý Nhân sự KTV | `Admin` | Tạo tài khoản `staff`, quản lý hồ sơ chuyên môn, khóa tài khoản. |
| `/admin/schedules` | `GET`, `POST`| Phân ca & Ngày nghỉ Spa| `Admin` | Cấu hình ca làm việc cho KTV, chốt ngày Spa đóng cửa. |
| `/admin/vouchers` | `GET`, `POST`| Quản lý Voucher | `Admin` | Thiết lập mã ưu đãi, hạn mức, ngày bắt đầu/kết thúc. |
| `/admin/reviews` | `GET`, `POST`| Kiểm duyệt Đánh giá | `Admin` | Duyệt hoặc ẩn bình luận của khách hàng. |
| `/admin/chatbot/logs` | `GET` | Nhật ký Hội thoại AI | `Admin` | Xem lịch sử hỏi đáp của khách hàng để tối ưu prompt. |
| `/admin/logs` | `GET` | Nhật ký Hoạt động Hệ thống| `Admin` | Xem vết kiểm toán (Audit Logs) các thao tác nhạy cảm. |

---

## 4. THIẾT KẾ HỆ THỐNG ĐIỀU HƯỚNG (NAVIGATION SYSTEM ARCHITECTURE)

### 4.1. Điều hướng Khách hàng (Customer Navigation)
- **Desktop Header (Cao 80px / Thu gọn 64px khi cuộn)**:
  - *Logo*: Wordmark `LUMIÈRE SPA` thanh mảnh căn trái.
  - *Menu chính*: *Trang chủ*, *Dịch vụ Spa*, *Sản phẩm*, *Về chúng tôi*.
  - *Tiện ích*:
    - Icon Kính lúp (Mở ô tìm kiếm toàn trang).
    - Icon Giỏ hàng (Kèm badge số lượng item màu đỏ đất).
    - Nút Đặt lịch hẹn nổi bật: `[ ĐẶT LỊCH NGAY ]` (Sage Green nhã nhặn).
    - Nút Tài khoản: Khi chưa đăng nhập -> Chữ *"Đăng nhập"*; Khi đã đăng nhập -> Tên khách kèm Dropdown (*Lịch hẹn của tôi*, *Đơn hàng của tôi*, *Hồ sơ cá nhân*, *Đăng xuất*).
- **Mobile Header (Cao 64px) & Drawer**:
  - Nút Hamburger bên trái mở Drawer vuốt mượt từ cạnh trái chiếm `85%` bề ngang.
  - Logo căn giữa; Giỏ hàng và Nút đặt lịch nhanh bên phải.
- **Thanh CTA Đáy Cố định Mobile (Sticky Mobile Bottom Bar 56px)**:
  - Tự động hiển thị khi duyệt trang chi tiết Dịch vụ hoặc Sản phẩm: Hiển thị Giá tiền niêm yết và Nút bấm **[ ĐẶT LỊCH NGAY ]** hoặc **[ THÊM VÀO GIỎ ]**.

### 4.2. Điều hướng Nhân viên (Staff Navigation)
- **Giao diện Tablet/Mobile-first**:
  - Thanh đầu trang (Header Staff): Tên KTV (*Mai Phương*), Trạng thái ca trực (*Đang trong ca trực: 08:30 - 17:30*), Nút Đăng xuất.
  - Thanh Tab điều hướng chính (3 mục):
    1. **Hôm nay**: Ca phục vụ tiếp theo & Danh sách khách trong ngày.
    2. **Lịch làm việc**: Xem ca trực tuần này và tuần tới.
    3. **Hồ sơ cá nhân**: Xem thông tin KTV và đổi mật khẩu.
  - Không có các menu quản trị doanh thu hay cấu hình hệ thống.

### 4.3. Điều hướng Quản trị viên (Admin Navigation)
- **Sidebar Trái Cố định (Rộng 260px / Thu gọn 70px)**:
  - Nền trầm quý phái `#1F2621`. Menu phân thành 5 nhóm logic:
    - **TỔNG QUAN**: Dashboard vận hành (`/admin/dashboard`), Báo cáo doanh thu (`/admin/reports`).
    - **DỊCH VỤ & LỊCH HẸN**: Quản lý lịch hẹn (`/admin/appointments`), Quản lý dịch vụ (`/admin/services`), Danh mục dịch vụ, Lịch làm việc & Ngày nghỉ (`/admin/schedules`).
    - **BÁN HÀNG & KHO**: Quản lý đơn hàng (`/admin/orders`), Quản lý sản phẩm (`/admin/products`), Danh mục sản phẩm.
    - **MARKETING & CHĂM SÓC**: Quản lý voucher (`/admin/vouchers`), Kiểm duyệt đánh giá (`/admin/reviews`), Lịch sử AI Chatbot (`/admin/chatbot/logs`).
    - **HỆ THỐNG**: Quản lý nhân viên (`/admin/staff`), Nhật ký hoạt động (`/admin/logs`).
- **Topbar Quản trị (Cao 64px)**:
  - Breadcrumb định vị phân cấp; Chuông thông báo (Badge đỏ nhắc lịch hẹn `pending`, đơn hàng mới, tồn kho cảnh báo); Hồ sơ Admin.

---

## 5. WIREFRAME CHI TIẾT TỪNG MÀN HÌNH (DETAILED SCREEN WIREFRAMES)

### 5.1. Phân hệ Khách hàng (Customer Website)

#### 5.1.1. Trang chủ (Homepage — Route: `/`)
- **Mục đích**: Truyền tải tinh thần thương hiệu Luxury Wellness và dẫn dắt chuyển đổi đặt lịch/mua sắm.
- **Bố cục chính**:
  1. *Hero Section (Ảnh tĩnh cao cấp)*: Ảnh chụp không gian Spa tràn ngập ánh sáng tự nhiên; Tiêu đề `Cormorant Garamond`: *"Nơi Thân - Tâm - Trí Tìm Về Miền Tĩnh Lặng"*; 2 nút CTA: `[ ĐẶT LỊCH HẸN NGAY ]` và `[ KHÁM PHÁ DỊCH VỤ ]`.
  2. *Brand Story*: Giới thiệu cam kết thảo dược tự nhiên và kỹ thuật viên tay nghề cao.
  3. *Featured Services*: 3 thẻ dịch vụ chữ ký (Massage Đá Nóng, Trẻ Hóa Da Ngọc Trai, Thải Độc Thảo Dược) kèm thời lượng và giá.
  4. *Editorial Wellness Showcase*: Bố cục tạp chí nghệ thuật giới thiệu phòng VIP và bồn sục khoáng.
  5. *Featured Products*: Lưới 4 sản phẩm bán chạy nhất kèm nút thêm nhanh vào giỏ hàng.
  6. *Customer Testimonials*: Đánh giá 5 sao từ khách hàng thực tế.
  7. *Promotion Banner*: Mã voucher chào mừng khách hàng mới (`WELCOME20`).
  8. *Footer*: Giờ mở cửa (08:30 - 20:30), Hotline, Địa chỉ, Bản đồ, Chính sách bảo mật.

#### 5.1.2. Giới thiệu Spa (About Us — Route: `/about`)
- **Mục đích**: Xây dựng niềm tin thương hiệu và giới thiệu quy chuẩn trị liệu đẳng cấp.
- **Bố cục chính**:
  - *Hero Banner*: Ảnh toàn cảnh cơ sở Spa kèm lời tựa triết lý an yên.
  - *Không gian trị liệu (The Sanctuary)*: Thư viện ảnh phòng trị liệu đơn, phòng đôi và phòng xông hơi thảo dược.
  - *Đội ngũ Chuyên gia (Master Therapists)*: Giới thiệu chứng chỉ chuyên môn và đạo đức nghề nghiệp của KTV.
  - *Cam kết Xanh & Hữu cơ*: Nguồn gốc 100% tinh dầu thiên nhiên không hóa chất bảo quản.
  - *Nút CTA đáy trang*: `[ ĐẶT HẸN TRẢI NGHIỆM NGAY ]`.

#### 5.1.3. Danh sách & Chi tiết Dịch vụ Spa (Routes: `/services`, `/services/{slug}`)
- **Danh sách Dịch vụ (`/services`)**:
  - Toolbar lọc theo Danh mục (Chăm sóc da, Massage, Thư giãn) và Tìm kiếm theo tên.
  - Lưới Dịch vụ (3 cột Desktop / 1 cột Mobile): Thẻ dịch vụ ảnh 16:9, Badge thời lượng (*⏱ 60 Phút*), Tên dịch vụ H3, Mô tả ngắn lợi ích, Giá niêm yết và Nút **[ Đặt lịch ngay ]** (Dẫn thẳng tới Wizard với `service_id` chọn sẵn).
- **Chi tiết Dịch vụ (`/services/{slug}`)**:
  - Cột trái: Ảnh không gian liệu trình sắc nét, quy chuẩn phòng riêng.
  - Cột phải: Tên dịch vụ H2, Thời lượng chính xác, Giá niêm yết, Lợi ích trị liệu, Nút lớn **[ ĐẶT LỊCH LIỆU TRÌNH NÀY ]**.
  - Phần thân trang: Quy trình trị liệu từng bước (Quy chuẩn 4 bước chăm sóc), Chống chỉ định (ví dụ: phụ nữ mang thai dưới 3 tháng), và Đánh giá từ khách đã thực hiện liệu trình.

#### 5.1.4. Danh sách & Chi tiết Sản phẩm (Routes: `/products`, `/products/{slug}`)
- **Danh sách Sản phẩm (`/products`)**:
  - Bộ lọc danh mục dạng viên thuốc (Filter Pills), sắp xếp theo Giá / Đánh giá.
  - Lưới 4 cột: Ảnh 1:1, Danh mục, Tên sản phẩm, Đánh giá sao, Giá bán, Nút **[ Thêm vào giỏ ]** (AJAX không reload).
- **Chi tiết Sản phẩm (`/products/{slug}`)**:
  - Cột trái: Ảnh chính 1:1 lớn + 4 thumbnail phụ chuyển ảnh mượt mà.
  - Cột phải: Tên H2, Đánh giá sao, Tình trạng kho (*"Còn 12 sản phẩm"*), Bộ chọn số lượng, Nút **[ THÊM VÀO GIỎ HÀNG ]** và **[ MUA NGAY ]**.
  - Accordion: Thành phần hữu cơ, Hướng dẫn sử dụng chuẩn Spa, Chính sách giao hàng.
  - Danh sách Đánh giá từ người mua thực tế (chỉ đơn `delivered` mới được viết đánh giá).

#### 5.1.5. Giỏ hàng & Thanh toán (Routes: `/cart`, `/checkout`, `/order/success/{code}`)
- **Giỏ hàng (`/cart`)**: Danh sách món, bộ nút tăng giảm số lượng AJAX, ô nhập mã Voucher ưu đãi, khối tạm tính và nút **[ TIẾN HÀNH THANH TOÁN ]**.
- **Thanh toán (`/checkout`)**:
  - Cột trái: Form thông tin người nhận hàng; Lựa chọn phương thức thanh toán: `COD` hoặc `Chuyển khoản ngân hàng`.
  - Cột phải: Sticky tóm tắt đơn hàng (Danh sách món, snapshot giá, giảm giá voucher, tổng tiền thanh toán).
  - Nút hành động: **[ XÁC NHẬN ĐẶT HÀNG ]**.
- **Đặt hàng thành công (`/order/success/{code}`)**:
  - Hiển thị mã đơn hàng (VD: `ORD-20261109-082`).
  - Nếu chọn Chuyển khoản ngân hàng: Hiển thị ngay khung tài khoản của Spa kèm **Mã QR VietQR** tự động điền đúng số tiền và nội dung chuyển khoản là mã đơn hàng.

#### 5.1.6. Đăng nhập & Đăng ký (Routes: `/login`, `/register`)
- **Mục đích**: Xác thực người dùng, điều hướng đúng phân hệ.
- **Bố cục Form tối giản giữa màn hình**:
  - Form Đăng nhập: Email / SĐT, Mật khẩu, Checkbox "Ghi nhớ đăng nhập", Nút **[ ĐĂNG NHẬP ]**, Link chuyển sang Đăng ký.
  - Form Đăng ký: Họ và tên, Email, Số điện thoại (10 chữ số), Mật khẩu ($\ge 8$ ký tự), Xác nhận mật khẩu, Nút **[ ĐĂNG KÝ TÀI KHOẢN ]**.

---

### 5.2. QUY TRÌNH ĐẶT LỊCH DỊCH VỤ CHUẨN 6 BƯỚC (SMART BOOKING WIZARD)

Quy trình đặt lịch tuân thủ nghiêm ngặt **6 bước nghiệp vụ thống nhất** trên mọi thiết bị:

```text
====================================================================================================
                        ĐẶT LỊCH TRẢI NGHIỆM LIỆU TRÌNH — LUMIÈRE SPA
   (1) Dịch vụ  ->  (2) Chuyên viên  ->  (3) Ngày & Giờ  ->  [4] Thông tin  ->  (5) Xác nhận  ->  (6) Hoàn tất
====================================================================================================
```

#### Quy tắc Chuyển đổi Khách vãng lai (Guest Auth Gate):
- **Bước 1, 2, 3**: Khách vãng lai (`Guest`) được tự do truy cập, chọn dịch vụ, chọn KTV và xem lưới khung giờ trống thực tế.
- **Điểm chốt chặn tại Bước 3 -> Bước 4**:
  - Khi khách là `Guest` bấm nút `[ TIẾP TỤC: NHẬP THÔNG TIN > ]`, hệ thống mở **Modal Đăng nhập / Đăng ký nhanh**.
  - Khách đăng nhập thành công -> Hệ thống tự động điền thông tin cá nhân và chuyển thẳng sang Bước 4 mà không làm mất các dịch vụ/KTV/giờ đã chọn.
  - Nếu đã đăng nhập (`Customer`) từ trước -> Chuyển thẳng sang Bước 4 mượt mà.

#### Chi tiết 6 Bước:
1. **Bước 1: Chọn dịch vụ (Select Services)**:
   - Danh sách dịch vụ dạng thẻ có Checkbox, cho phép chọn nhiều dịch vụ cùng lúc.
   - Thanh tóm tắt tự động tính: $\sum \text{Thời lượng}$ + $15 \text{ phút Buffer Time}$ và $\sum \text{Giá tiền}$.
2. **Bước 2: Chọn Kỹ thuật viên (Select Staff)**:
   - Tùy chọn A: `[ ★ ] Để hệ thống tự động phân công Chuyên viên phù hợp nhất`.
   - Tùy chọn B: Danh sách KTV kèm ảnh đại diện, chức danh và đánh giá sao.
3. **Bước 3: Chọn Ngày & Giờ (Select Date & Time)**:
   - Thanh chọn ngày trượt ngang. Lưới slot chia 3 buổi: Sáng, Chiều, Tối.
   - Slot có 3 trạng thái: *Available (Còn trống)*, *Selected (Đang chọn)*, *Unavailable (Đã kín / Ngoài ca - disabled)*.
4. **Bước 4: Thông tin khách hàng (Customer Information)**:
   - Thông tin liên hệ bắt buộc: Họ tên, Số điện thoại, Email.
   - Thông tin thể trạng (HOÀN TOÀN TÙY CHỌN): Tình trạng da, vùng cơ cần chăm sóc kỹ, mức áp lực massage (Nhẹ / Vừa / Mạnh). Dòng nhắc bảo mật nội bộ.
5. **Bước 5: Xem lại & Xác nhận (Review & Confirm)**:
   - Bảng tóm tắt toàn bộ thông tin lịch hẹn, giá tiền, KTV phục vụ, quy định đến trước 10 phút, chính sách hủy trực tuyến trước $\ge 2$ tiếng.
   - Nút bấm: **[ XÁC NHẬN HOÀN TẤT ĐẶT LỊCH ]**.
   - **Xử lý Xung đột đồng thời (Race Condition)**: Backend kiểm tra lại tình trạng khả dụng của slot. Nếu slot vừa bị người khác đặt trước, hệ thống hiển thị Toast cảnh báo, giữ nguyên lựa chọn Dịch vụ và KTV của khách, chỉ yêu cầu khách chọn lại khung giờ khác ở Bước 3.
6. **Bước 6: Hoàn tất Đặt lịch (Booking Receipt)**:
   - Xuất mã lịch hẹn nổi bật (VD: `BK-20261109-041`), nút In phiếu hẹn, nút Xem lịch hẹn của tôi.

---

### 5.3. Phân hệ Quản lý Cá nhân Khách hàng (Customer Account)

#### 5.3.1. Hồ sơ Cá nhân (Profile — Route: `/account/profile`)
- Form xem và cập nhật: Họ tên, Email (Readonly), Số điện thoại, Địa chỉ giao hàng mặc định, Tải lên Avatar.
- Form Đổi mật khẩu: Mật khẩu hiện tại, Mật khẩu mới, Xác nhận mật khẩu mới.

#### 5.3.2. Lịch hẹn của tôi & Chi tiết (Routes: `/account/appointments`, `/account/appointments/{id}`)
- Danh sách thẻ lịch hẹn phân chia thành: *Lịch hẹn sắp tới* và *Lịch sử trải nghiệm*.
- Thẻ hiển thị: Mã lịch hẹn, Ngày giờ hẹn, KTV phục vụ, Danh sách dịch vụ, Badge trạng thái.
- Trang Chi tiết:
  - Hiển thị đầy đủ thông tin dịch vụ, ghi chú thể trạng đã gửi.
  - Nút **[ Hủy lịch hẹn ]**: Chỉ hiển thị khi thời gian hiện tại cách giờ hẹn bắt đầu $\ge 2$ tiếng.
  - Nút **[ Viết đánh giá ]**: Hiển thị sau khi trạng thái lịch hẹn chuyển sang `completed`.

#### 5.3.3. Đơn hàng của tôi & Chi tiết (Routes: `/account/orders`, `/account/orders/{code}`)
- Danh sách đơn hàng kèm bộ lọc trạng thái.
- Trang Chi tiết: Mã đơn, Thời gian đặt, Tiến độ giao hàng, Danh sách sản phẩm kèm ảnh và giá snapshot, Địa chỉ nhận hàng, Phương thức thanh toán (COD / Chuyển khoản VietQR).
- Nút **[ Hủy đơn hàng ]** (nếu đơn đang `pending`), Nút **[ Đánh giá sản phẩm ]** (nếu đơn đã `delivered`).

---

### 5.4. Phân hệ Nhân viên Kỹ thuật (Staff Dashboard & Schedule)

#### 5.4.1. Staff Dashboard (Route: `/staff/dashboard`)
- Thẻ ca trực hôm nay: Giờ bắt đầu, Giờ kết thúc, Trạng thái trong ca.
- Thẻ nổi bật: **Ca phục vụ hiện tại / tiếp theo** (Tên khách, Giờ hẹn, Liệu trình thực hiện, Ghi chú thể trạng của khách).
- Hai nút hành động lớn một chạm:
  - **[ BẮT ĐẦU LIỆU TRÌNH ]**: Cập nhật trạng thái sang `in_progress`.
  - **[ HOÀN THÀNH LIỆU TRÌNH ]**: Cập nhật trạng thái sang `completed`.
- Danh sách lịch hẹn trong ngày của riêng nhân viên này.

#### 5.4.2. Lịch làm việc cá nhân (Staff Schedule — Route: `/staff/schedule`)
- Giao diện Lịch theo tuần và tháng: Hiển thị các ngày có ca trực, giờ bắt đầu/kết thúc ca, các ngày nghỉ phép đã được Admin phê duyệt.
- Chỉ đọc (Readonly), Staff không tự ý sửa ca làm việc.

#### 5.4.3. Hồ sơ Nhân viên (Staff Profile — Route: `/staff/profile`)
- Hiển thị thông tin KTV: Họ tên, Email, Chức danh chuyên môn, Tiểu sử kinh nghiệm.
- Form đổi mật khẩu tài khoản KTV định kỳ.

---

### 5.5. Phân hệ Quản trị viên (Admin Dashboard & Management Modules)

#### 5.5.1. Admin Dashboard Vận hành (Route: `/admin/dashboard` — FR-DASH-001)
- **Tập trung vào chỉ số vận hành tức thời**:
  - 4 Thẻ KPI: Doanh thu hôm nay (Tách Doanh thu Dịch vụ & Doanh thu Bán hàng), Lịch hẹn mới chờ duyệt (`pending`), Đơn hàng mới chờ gói (`pending`), Sản phẩm sắp hết hàng (`stock <= 5`).
  - Biểu đồ doanh thu 14 ngày gần nhất (Doanh thu Dịch vụ vs Sản phẩm).
  - Bảng 5 Lịch hẹn sắp diễn ra trong ngày kèm nút duyệt nhanh / đổi KTV.
  - Bảng 5 Đơn hàng mới nhất cần đóng gói / xác nhận chuyển khoản.

#### 5.5.2. Báo cáo & Thống kê Chuyên sâu (Route: `/admin/reports` — FR-DASH-002)
- **Tập trung vào phân tích chiến lược**:
  - Bộ chọn khoảng thời gian tùy chỉnh (Từ ngày - Đến ngày, Hôm nay, Tuần này, Tháng này, Quý này).
  - Biểu đồ phân tích doanh thu chi tiết (Xu hướng tăng trưởng).
  - Bảng xếp hạng Top 5 Dịch vụ Spa được đặt nhiều nhất.
  - Bảng xếp hạng Top 5 Mỹ phẩm bán chạy nhất.
  - Báo cáo Hiệu suất Kỹ thuật viên: Bảng thống kê từng KTV (Số ca phục vụ, tỷ lệ hoàn thành, đánh giá sao trung bình).
  - Nút xuất dữ liệu báo cáo (Export).

#### 5.5.3. Quản lý Dịch vụ Spa & Danh mục (Routes: `/admin/services`, `/admin/categories`)
- Bảng danh sách dịch vụ: Tên, Danh mục, Thời lượng (phút), Giá niêm yết, Trạng thái (`active`/`inactive`), Thao tác (Sửa, Đổi trạng thái).
- Form Thêm/Sửa Dịch vụ: Tên, Slug, Danh mục, Thời lượng, Giá bán, Quy trình thực hiện, Ảnh minh họa.

#### 5.5.4. Quản lý Sản phẩm & Kho hàng (Route: `/admin/products`)
- Bảng danh sách sản phẩm: Ảnh thumbnail, Tên sản phẩm, Danh mục, Giá gốc, Giá ưu đãi, Tồn kho khả dụng (`stock_quantity`), Trạng thái.
- Form Thêm/Sửa Sản phẩm: Nhập thông tin chi tiết, tải ảnh sản phẩm 1:1, điều chỉnh số lượng tồn kho.

#### 5.5.5. Quản lý Đơn hàng & Duyệt Thanh toán (Route: `/admin/orders`)
- Bảng danh sách đơn hàng toàn hệ thống kèm bộ lọc trạng thái (*Pending, Confirmed, Processing, Shipping, Delivered, Cancelled*).
- Chi tiết đơn hàng: Xem danh sách món, địa chỉ giao hàng.
- **Thao tác Duyệt Chuyển khoản**: Admin đối soát tiền đã vào tài khoản ngân hàng của Spa và bấm **[ Xác nhận đã thanh toán ]** -> Hệ thống chuyển `payment_status = 'paid'` và đơn hàng sang `confirmed`.

#### 5.5.6. Quản lý Lịch hẹn & Điều phối KTV (Route: `/admin/appointments`)
- Chế độ xem Lịch (Calendar View) và Bảng danh sách (Table View).
- **Thao tác Điều phối (Dispatch / Reassign)**: Modal chọn KTV thay thế khi có nhân viên bận đột xuất (kiểm tra tự động không giao cắt giờ).
- **Quyền độc quyền Admin**: Duyệt lịch `confirmed`, Hủy lịch, và **Đánh dấu `no_show`** (khách không đến sau 30 phút).

#### 5.5.7. Quản lý Nhân sự KTV & Lịch làm việc (Routes: `/admin/staff`, `/admin/schedules`)
- Quản lý Nhân viên: Thêm KTV mới, gán chuyên môn, tạo tài khoản `staff`, Khóa/Mở tài khoản.
- Phân ca làm việc: Lưới phân ca theo tuần cho từng KTV (Giờ bắt đầu - Giờ kết thúc); Đánh dấu ngày nghỉ lễ Spa đóng cửa.

#### 5.5.8. Quản lý Voucher, Đánh giá & Nhật ký AI Chatbot (Routes: `/admin/vouchers`, `/admin/reviews`, `/admin/chatbot/logs`, `/admin/logs`)
- *Quản lý Voucher*: Tạo mã giảm giá (% hoặc số tiền), giá trị đơn tối thiểu, hạn sử dụng, tổng số lượt dùng.
- *Kiểm duyệt Đánh giá*: Xem bình luận của khách, nút Bỏ duyệt / Ẩn bình luận tiêu cực/vi phạm.
- *Nhật ký AI Chatbot*: Xem danh sách câu hỏi của khách hàng, phân loại câu hỏi (Tư vấn da, Giá dịch vụ, Đặt lịch), đánh giá chất lượng phản hồi của Gemini.
- *Nhật ký Hoạt động (Audit Logs)*: Ghi vết thời gian thực mọi thao tác nhạy cảm (duyệt đơn, đổi trạng thái lịch, sửa giá, khóa tài khoản).

---

### 5.6. AI CHATBOT WIDGET WIREFRAME (LUXURY CONCIERGE)

```text
+-------------------------------------------------------------------------+
|  LUMIÈRE CONCIERGE — TRỢ LÝ CHĂM SÓC SẮC ĐẸP TRỰC TUYẾN      [ _ ] [ x ]|
+-------------------------------------------------------------------------+
|  (Phiên trò chuyện được bảo mật nội bộ)                                 |
|                                                                         |
|  [Avatar AI] Dạ chào chị Hoàng Yến, em là trợ lý LUMIÈRE SPA.           |
|              Em có thể hỗ trợ chị tìm hiểu liệu trình thư giãn hay      |
|              hướng dẫn đặt lịch hôm nay ạ?                              |
|                                                                         |
|  +-------------------------------------------------------------------+  |
|  | Gợi ý nhanh: [ Bảng giá Massage ] [ Tư vấn da khô ] [ Đặt lịch ]  |  |
|  +-------------------------------------------------------------------+  |
|                                                                         |
|                                    Chị muốn tìm gói massage body        |
|                                    giảm mỏi cổ vai gáy vào chiều mai [Y]|
|                                                                         |
|  [Avatar AI] Dạ bên em có gói "Massage Trị Liệu Thảo Dược Cổ Vai Gáy"   |
|              (Thời lượng 60 phút - Giá niêm yết: 550.000 đ) rất thích   |
|              hợp để giải tỏa căng cơ thắt lưng và vai gáy ạ.            |
|                                                                         |
|              +-------------------------------------------------------+  |
|              | [Ảnh] Massage Trị Liệu Thảo Dược Cổ Vai Gáy (60p)     |  |
|              | Giá niêm yết: 550.000 đ · Đánh giá: ★★★★★ (5.0)       |  |
|              |                                                       |  |
|              |  [ >>> BẤM VÀO ĐÂY ĐỂ ĐẶT LỊCH GÓI NÀY NGAY <<< ]     |  |
|              +-------------------------------------------------------+  |
|                                                                         |
|  (• • • Trợ lý đang phản hồi...)                                        |
+-------------------------------------------------------------------------+
|  Nhập câu hỏi của bạn tại đây...                                [ GỬI ] |
+-------------------------------------------------------------------------+
```

- **Quy tắc An toàn Nghiệp vụ của Chatbot**:
  1. Thẻ Card trong khung chat chứa nút bấm trỏ trực tiếp đến link `/booking?service_id=X` (chọn sẵn dịch vụ ở Bước 1).
  2. Chatbot **tuyệt đối không tự ý tạo giao dịch vào Database** khi người dùng chưa tự tay xác nhận trên giao diện web.
  3. Khi gặp lỗi kết nối API Gemini: Hiển thị thông báo nhã nhặn kèm số điện thoại Hotline.
  4. **Medical Disclaimer**: Không đưa ra kết luận bệnh lý da liễu hoặc cam kết điều trị y khoa.

---

## 6. MÔ TẢ CÁC LUỒNG NGƯỜI DÙNG TRỌNG YẾU (CORE USER FLOWS)

### 6.1. Luồng Khách hàng Mua sản phẩm & Thanh toán

```mermaid
flowchart TD
    Start([Khách vào Cửa hàng /products]) --> Browse[Xem & Lọc sản phẩm]
    Browse --> Detail[Xem Chi tiết Sản phẩm]
    Detail --> AddCart{Thêm vào giỏ hàng}
    AddCart --> CheckStock{Kiểm tra tồn kho?}
    CheckStock -- Hết hàng --> AlertOut[Báo lỗi: Sản phẩm tạm hết hàng] --> Detail
    CheckStock -- Còn hàng --> CartPage[Vào trang Giỏ hàng /cart]
    CartPage --> ApplyVoucher[Nhập mã Voucher - nếu có]
    ApplyVoucher --> GoCheckout[Bấm Tiến hành Thanh toán]
    GoCheckout --> CheckAuth{Đã đăng nhập?}
    CheckAuth -- Chưa --> LoginPage[Đăng nhập / Đăng ký] --> GoCheckout
    CheckAuth -- Rồi --> InputShipping[Nhập địa chỉ & Chọn Phương thức]
    InputShipping --> ConfirmOrder[Bấm Xác nhận Đặt hàng]
    ConfirmOrder --> DBTransaction[Mở Database Transaction]
    DBTransaction --> LockStock[Khóa & Trừ tồn kho SELECT FOR UPDATE]
    LockStock --> CreateOrder[Tạo bản ghi đơn hàng 'pending']
    CreateOrder --> PaymentChoice{Phương thức?}
    PaymentChoice -- COD --> SuccessCOD[Trang Thành công: Chờ Shipper giao]
    PaymentChoice -- Chuyển khoản --> SuccessBank[Trang Thành công: Quét mã VietQR]
    SuccessBank --> AdminVerify[Admin đối soát tài khoản & Duyệt 'confirmed']
    SuccessCOD --> ShipperDelivered[Giao hàng thành công & Thu tiền]
    AdminVerify --> ShipperDelivered
    ShipperDelivered --> FinishDelivered[Đơn chuyển 'delivered' -> Cho phép Đánh giá]
```

---

### 6.2. Luồng Khách hàng Đặt lịch Dịch vụ Spa (6-Step Booking Flow)

```mermaid
flowchart TD
    B_Start([Khách bấm Đặt lịch]) --> Step1[Bước 1: Chọn 1 hoặc nhiều Dịch vụ]
    Step1 --> CalcDuration[Tính Tổng thời lượng + 15p Buffer]
    CalcDuration --> Step2[Bước 2: Chọn KTV hoặc Tự động gán]
    Step2 --> Step3[Bước 3: Chọn Ngày & Khung giờ trống]
    Step3 --> ClickNext3[Bấm Tiếp tục sang Bước 4]
    ClickNext3 --> CheckAuthGate{Đã đăng nhập?}
    CheckAuthGate -- Khách vãng lai (Guest) --> ShowAuthModal[Mở Modal Đăng nhập / Đăng ký]
    ShowAuthModal -- Đăng nhập thành công --> Step4[Bước 4: Nhập Thông tin & Ghi chú thể trạng tùy chọn]
    CheckAuthGate -- Đã đăng nhập (Customer) --> Step4
    Step4 --> Step5[Bước 5: Xem lại toàn bộ thông tin lịch hẹn]
    Step5 --> SubmitBooking[Bấm Xác nhận Đặt lịch]
    SubmitBooking --> DB_Lock[Backend kiểm tra xung đột slot thời gian thực]
    DB_Lock --> ConflictCheck{Bị trùng slot đồng thời?}
    ConflictCheck -- Bị trùng --> ErrorDouble[Báo lỗi: Khung giờ vừa có người đặt. Giữ nguyên DV/KTV] --> Step3
    ConflictCheck -- Hợp lệ --> CreateAppt[Tạo lịch hẹn trạng thái 'pending']
    CreateAppt --> Step6[Bước 6: Màn hình Hoàn tất & Xuất mã Lịch hẹn]
    Step6 --> AdminConfirm[Admin duyệt sang 'confirmed']
    AdminConfirm --> StaffExecute[Staff bấm Bắt đầu 'in_progress' -> Hoàn thành 'completed']
```

---

### 6.3. Luồng Nhân viên Phục vụ Ca trị liệu (Staff Execution Flow)

```mermaid
flowchart TD
    S_Start([Staff đăng nhập /staff/dashboard]) --> S_View[Xem ca trực & danh sách khách hôm nay]
    S_View --> S_Select[Xem chi tiết khách hàng tiếp theo]
    S_Select --> S_ReadNotes[Đọc ghi chú thể trạng & vùng đau mỏi của khách]
    S_ReadNotes --> S_Welcome[Đón khách vào phòng trị liệu]
    S_Welcome --> S_ClickStart[Bấm 'BẮT ĐẦU LIỆU TRÌNH']
    S_ClickStart --> S_DB_InProg[Backend cập nhật trạng thái 'in_progress']
    S_DB_InProg --> S_Treating[Thực hiện liệu trình chuyên môn]
    S_Treating --> S_ClickDone[Bấm 'HOÀN THÀNH LIỆU TRÌNH']
    S_ClickDone --> S_DB_Done[Backend cập nhật trạng thái 'completed']
    S_DB_Done --> S_Reception[Hướng dẫn khách ra quầy tiếp tân thanh toán & thưởng trà]
```

---

### 6.4. Luồng Tương tác AI Chatbot Tư vấn & Điều hướng Đặt lịch

```mermaid
flowchart TD
    Chat_Start([Khách mở Widget Chatbot]) --> Chat_Ask[Khách nhập câu hỏi bằng tiếng Việt]
    Chat_Ask --> Chat_API[Gửi AJAX POST tới /api/chatbot/message]
    Chat_API --> Chat_Backend[Backend PHP trích xuất câu hỏi & Session]
    Chat_Backend --> Chat_QueryDB[Truy vấn MySQL: Dịch vụ & Sản phẩm 'active']
    Chat_QueryDB --> Chat_Prompt[Đóng gói: System Prompt + Dữ liệu thật + Câu hỏi]
    Chat_Prompt --> Chat_Gemini[Gọi Google Gemini API qua cURL]
    Chat_Gemini --> Chat_Response[Gemini sinh câu trả lời tư vấn lịch thiệp]
    Chat_Response --> Chat_CheckIntent{Khách có nhu cầu đặt lịch?}
    Chat_CheckIntent -- Có --> Chat_AttachCard[Kèm thẻ Rich Card dịch vụ + Link /booking?service_id=X]
    Chat_CheckIntent -- Không --> Chat_SendReply[Gửi văn bản giải đáp thuần túy]
    Chat_AttachCard --> Chat_UI[Frontend hiển thị bong bóng tin nhắn]
    Chat_SendReply --> Chat_UI
    Chat_UI --> Chat_ClickBook[Khách nhấp nút trên thẻ -> Chuyển sang Bước 1 Booking]
```

---

## 7. QUY CHUẨN WIREFRAME ĐÁP ỨNG ĐA THIẾT BỊ (RESPONSIVE ADAPTATIONS)

| Thành phần giao diện | Màn hình Desktop (>= 1200px) | Màn hình Tablet (768px - 1199px) | Màn hình Mobile (< 768px) |
| :--- | :--- | :--- | :--- |
| **Thanh Điều hướng (Header)** | Menu ngang dàn trải 5 liên kết, Icon tiện ích bên phải | Menu ngang thu gọn padding, đầy đủ icon | Biến thành Drawer Menu vuốt từ cạnh trái, logo căn giữa |
| **Quy trình Đặt lịch (6 bước)** | **6 bước dàn ngang hoàn chỉnh**, lịch chọn ngày to | **6 bước ngang thu gọn nhãn chữ**, ngày chọn dạng trượt | **Thanh chỉ báo `BƯỚC [3/6]`**, ngày trượt ngang, nút CTA cố định đáy |
| **Lưới Sản phẩm (Products)** | 4 cột đều nhau | 2 hoặc 3 cột | 2 cột tối ưu xem sản phẩm trên điện thoại |
| **Lưới Dịch vụ (Services)** | 3 cột thẻ ngang phong cách tạp chí | 2 cột | 1 cột đơn, ảnh 16:9 full chiều rộng |
| **Admin Sidebar** | Cố định rộng 260px mở sẵn | Thu nhỏ dạng biểu tượng icon (70px) có tooltip | Ẩn hoàn toàn trong ngăn kéo trượt, mở qua nút Hamburger |
| **Bảng dữ liệu (Data Tables)** | Hiển thị đầy đủ mọi cột dữ liệu | Cho phép cuộn ngang (Scrollable Table) | Tự động chuyển đổi thành dạng Thẻ danh sách (Card List View) |
| **Chatbot Widget** | Cửa sổ nổi 380x540px góc phải dưới | Cửa sổ nổi 360x500px | Cửa sổ mở rộng dạng Bottom Sheet toàn màn hình |
| **Thao tác Nhân viên (Staff)** | Bảng danh sách hàng ngang | Thẻ tác vụ to rõ | Thẻ tác vụ dọc đơn cột, nút bấm to tối thiểu 52px |

---

## 8. QUY CHUẨN BẢO MẬT DỮ LIỆU & AN TOÀN GIAO DIỆN (SECURITY & PRIVACY UI RULES)

1. **Quyền riêng tư về Thể trạng Khách hàng**:
   - Ghi chú tình trạng da, vùng đau mỏi và mức độ áp lực massage tại Bước 4 là **hoàn toàn tùy chọn (Optional)**.
   - Thông tin này **tuyệt đối không bao giờ hiển thị công khai** trên website hoặc trong các đánh giá.
   - Chỉ có Kỹ thuật viên (Staff) được phân công phục vụ ca đó và Quản trị viên (Admin) mới có quyền xem thông tin ghi chú trên dashboard nội bộ.
2. **Khước từ Trách nhiệm Y khoa của Chatbot (Medical Disclaimer)**:
   - Chatbot không được chẩn đoán bệnh lý da liễu hoặc cam kết hiệu quả điều trị y khoa. Khi phát hiện từ khóa bệnh lý nặng, Chatbot luôn khuyến nghị thăm khám bác sĩ chuyên khoa da liễu.
3. **Chống lộ thông tin chéo (Anti-IDOR on UI)**:
   - Giao diện tài khoản khách hàng chỉ render các đơn hàng và lịch hẹn có `user_id` trùng khớp với phiên đăng nhập hiện tại. Tuyệt đối không để lộ dữ liệu cá nhân của khách hàng khác.

---

## 9. MA TRẬN TRUY VẾT YÊU CẦU PHẦN MỀM (TRACEABILITY MATRIX)

Ma trận dưới đây xác lập mối liên kết chặt chẽ 1:1 giữa các màn hình Wireframe với các Mã yêu cầu chức năng (FR) và Mã Use Case (UC) từ tài liệu chuẩn [docs/01_REQUIREMENTS.md](file:///l:/CS403/WebSpa/docs/01_REQUIREMENTS.md):

| Tên Màn hình / Phân hệ Wireframe | Mã Yêu cầu Chức năng (FR ID) | Mã Use Case (UC ID) | Vai trò (Actor) | Phân cấp Triển khai |
| :--- | :--- | :--- | :--- | :--- |
| **Trang chủ (Homepage)** | `FR-SRV-001`, `FR-PROD-001` | `UC-02`, `UC-04` | Public / Customer | **Core (v1.0)** |
| **Giới thiệu Spa (About Us)** | `FR-SRV-001` | N/A | Public / Customer | **Core (v1.0)** |
| **Danh mục & Chi tiết Dịch vụ** | `FR-SRV-001`, `FR-SRCH-001` | `UC-04` | Public / Customer | **Core (v1.0)** |
| **Danh mục & Chi tiết Sản phẩm** | `FR-PROD-001`, `FR-SRCH-001` | `UC-02` | Public / Customer | **Core (v1.0)** |
| **Giỏ hàng mua sắm (Shopping Cart)**| `FR-CART-001`, `FR-CART-002` | `UC-02` | Public / Customer | **Core (v1.0)** |
| **Thanh toán đơn hàng (Checkout)** | `FR-ORD-001`, `FR-PAY-001`, `FR-PAY-002`, `FR-VOU-002` | `UC-03` | Customer | **Core (v1.0)** |
| **Đặt hàng thành công & VietQR** | `FR-ORD-001`, `FR-PAY-002` | `UC-03` | Customer | **Core (v1.0)** |
| **Đặt lịch Spa: Bước 1 (Dịch vụ)** | `FR-BOK-001` | `UC-04` | Public / Customer | **Core (v1.0)** |
| **Đặt lịch Spa: Bước 2 (KTV)** | `FR-BOK-002` | `UC-04` | Public / Customer | **Core (v1.0)** |
| **Đặt lịch Spa: Bước 3 (Ngày & Giờ)**| `FR-BOK-002` | `UC-04` | Public / Customer | **Core (v1.0)** |
| **Đặt lịch Spa: Bước 4 (Thông tin)**| `FR-BOK-003` | `UC-04` | Customer (Bắt buộc) | **Core (v1.0)** |
| **Đặt lịch Spa: Bước 5 (Xác nhận)** | `FR-BOK-003` | `UC-04` | Customer | **Core (v1.0)** |
| **Đặt lịch Spa: Bước 6 (Hoàn tất)** | `FR-BOK-003` | `UC-04` | Customer | **Core (v1.0)** |
| **Đăng ký / Đăng nhập / Đăng xuất**| `FR-AUTH-001`, `FR-AUTH-002`, `FR-AUTH-003`, `FR-AUTH-004` | `UC-01` | All Actors | **Core (v1.0)** |
| **Hồ sơ cá nhân & Đổi mật khẩu** | `FR-USER-001`, `FR-USER-002` | `UC-01` | Customer / Staff / Admin | **Core (v1.0)** |
| **Lịch hẹn của tôi & Chi tiết** | `FR-BOK-003`, `FR-REV-001` | `UC-04` | Customer | **Core (v1.0)** |
| **Đơn hàng của tôi & Chi tiết** | `FR-ORD-003`, `FR-REV-001` | `UC-03` | Customer | **Core (v1.0)** |
| **Gửi Đánh giá Sao & Bình luận** | `FR-REV-001` | N/A | Customer (Đủ điều kiện) | **Core (v1.0)** |
| **AI Chatbot Widget (Luxury Concierge)**| `FR-BOT-001`, `FR-BOT-002`, `FR-BOT-003`, `FR-BOT-004` | `UC-08` | Public / Customer | **Core (v1.0)** |
| **Staff Dashboard & Ca hôm nay** | `FR-DASH-003`, `FR-SCH-002` | `UC-05` | Staff | **Core (v1.0)** |
| **Staff Cập nhật Lịch hẹn (Bắt đầu/Xong)**| `FR-BOK-004` | `UC-05` | Staff | **Core (v1.0)** |
| **Staff Xem Lịch làm việc cá nhân**| `FR-SCH-002` | N/A | Staff | **Core (v1.0)** |
| **Staff Quản lý Hồ sơ cá nhân** | `FR-USER-001`, `FR-USER-002` | `UC-01` | Staff | **Core (v1.0)** |
| **Admin Dashboard tổng quan** | `FR-DASH-001` | N/A | Admin | **Core (v1.0)** |
| **Admin Báo cáo & Thống kê** | `FR-DASH-002` | N/A | Admin | **Core (v1.0)** |
| **Admin Quản lý Sản phẩm & Kho** | `FR-PROD-002` | N/A | Admin | **Core (v1.0)** |
| **Admin Quản lý Danh mục (SP & DV)**| `FR-CAT-001` | N/A | Admin | **Core (v1.0)** |
| **Admin Quản lý Menu Dịch vụ Spa** | `FR-SRV-002` | `UC-06` | Admin | **Core (v1.0)** |
| **Admin Quản lý Đơn hàng & Duyệt Bank**| `FR-ORD-002`, `FR-PAY-002` | `UC-03` | Admin | **Core (v1.0)** |
| **Admin Quản lý Lịch hẹn & Điều phối**| `FR-BOK-005` | N/A | Admin | **Core (v1.0)** |
| **Admin Quản lý KTV & Lịch làm việc**| `FR-EMP-001`, `FR-SCH-001` | `UC-07` | Admin | **Core (v1.0)** |
| **Admin Quản lý Voucher & Khuyến mãi**| `FR-VOU-001` | N/A | Admin | **Core (v1.0)** |
| **Admin Quản lý Đánh giá khách hàng**| `FR-REV-002` | N/A | Admin | **Core (v1.0)** |
| **Admin Xem Nhật ký AI Chatbot** | `FR-BOT-005` | N/A | Admin | **Core (v1.0)** |
| **Admin Xem Nhật ký Hoạt động (Logs)**| `FR-LOG-001` | N/A | Admin | **Core (v1.0)** |

---

## 10. GHI NHẬN ĐIỂM CẦN XÁC NHẬN & GIẢ ĐỊNH THIẾT KẾ (OPEN QUESTIONS)

1. **Làm rõ mâu thuẫn quyền đánh dấu `no_show` giữa các phần trong SRS**:
   - *Đối chiếu SRS*: Tại Mục 2.2 (RBAC Matrix) và FR-BOK-004, Staff chỉ được phép cập nhật trạng thái `in_progress` và `completed`. Trong khi tại UC-05 có nhắc câu *"Admin hoặc Staff đánh dấu no_show"*.
   - *Giải pháp kiến trúc thống nhất*: Để ngăn ngừa rủi ro tiêu cực (Staff tự ý đánh dấu khách không đến để né tránh ca phục vụ), tài liệu quy chuẩn thống nhất **CHỈ ADMIN có quyền đánh dấu `no_show`** trên trang Quản lý lịch hẹn. Staff chỉ có thể báo cáo miệng/nội bộ cho Quản lý.
2. **Kỹ thuật xử lý Race Condition tại Bước 5 Booking**:
   - Tài liệu quy định về mặt nghiệp vụ: Khi bấm xác nhận, Backend phải kiểm tra lại tính khả dụng của slot. Nếu xảy ra xung đột, hệ thống thông báo lịch thiệp và giữ lại dịch vụ/KTV đã chọn để khách chỉ cần chọn lại slot giờ.
   - Các giải pháp kỹ thuật chuyên sâu (Optimistic Locking, Pessimistic Locking hay Redis Lock) sẽ được phân tích và chốt cụ thể ở tài liệu `04_SYSTEM_ARCHITECTURE.md`.
