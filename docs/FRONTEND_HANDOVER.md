# TÀI LIỆU BÀN GIAO FRONTEND (FRONTEND HANDOVER SPECIFICATION)
## DỰ ÁN: HỆ THỐNG WEBSITE THƯƠNG MẠI ĐIỆN TỬ & DỊCH VỤ LUMIÈRE SPA

---

> **Phiên bản:** 1.0.0  
> **Giai đoạn:** Kết thúc Phase 04 (04A đến 04F) – Sẵn sàng chuyển giao sang Phase 05 (Backend Architecture & PHP MVC)  
> **Tác giả:** Senior Frontend Developer & Frontend QA Engineer  
> **Trạng thái:** Hoàn thành nghiệm thu tích hợp (Integration & Polish Complete)  
> **Công nghệ áp dụng:** Pure HTML5, Semantic CSS3 (CSS Variables, Flexbox, Grid), Vanilla JavaScript (ES6+). Tuyệt đối không framework, không runtime dependency bên ngoài.

---

## MỤC LỤC
1. [Tổng quan kiến trúc Frontend](#1-tổng-quan-kiến-trúc-frontend)
2. [Cấu trúc thư mục chi tiết](#2-cấu-trúc-thư-mục-chi-tiết)
3. [Ma trận danh mục 39 trang giao diện](#3-ma-trận-danh-mục-39-trang-giao-diện)
4. [Hệ thống thành phần dùng chung (Shared UI Components)](#4-hệ-thống-thành-phần-dùng-chung-shared-ui-components)
5. [Tổ chức CSS và Design System Tokens](#5-tổ-chức-css-và-design-system-tokens)
6. [Kiến trúc JavaScript & Quản lý trạng thái Client-side](#6-kiến-trúc-javascript--quản-lý-trạng-thái-client-side)
7. [Hệ thống dữ liệu mẫu đồng bộ (Unified Master Demo Data)](#7-hệ-thống-dữ-liệu-mẫu-đồng-bộ-unified-master-demo-data)
8. [Đặc tả các luồng nghiệp vụ tương tác Frontend](#8-đặc-tả-các-luồng-nghiệp-vụ-tương-tác-frontend)
9. [Đặc tả biểu mẫu (Forms) & Hợp đồng dữ liệu API (API Payload Contracts)](#9-đặc-tả-biểu-mẫu-forms--hợp-đồng-dữ-liệu-api-api-payload-contracts)
10. [Ánh xạ thực thể cơ sở dữ liệu MySQL (Database Entity Mapping)](#10-ánh-xạ-thực-thể-cơ-sở-dữ-liệu-mysql-database-entity-mapping)
11. [Đặc tả bảo mật & Tích hợp Proxy Gemini AI](#11-đặc-tả-bảo-mật--tích-hợp-proxy-gemini-ai)
12. [Hướng dẫn bóc tách Template Partials cho PHP MVC](#12-hướng-dẫn-bóc-tách-template-partials-cho-php-mvc)
13. [Những lưu ý kỹ thuật cốt lõi khi triển khai Backend](#13-những-lưu-ý-kỹ-thuật-cốt-lõi-khi-triển-khai-backend)

---

## 1. TỔNG QUAN KIẾN TRÚC FRONTEND

Toàn bộ giao diện người dùng của dự án **LUMIÈRE SPA** đã được thiết kế và hiện thực hóa dựa trên tiêu chuẩn kiến trúc web hiện đại, thẩm mỹ **Luxury Wellness kết hợp Minimalist**, tuân thủ nghiêm ngặt 3 tài liệu nền tảng:
- `docs/01_REQUIREMENTS.md` (Software Requirements Specification)
- `docs/02_UI_UX_DESIGN.md` (Design System & UI/UX Guidelines)
- `docs/03_SITEMAP_WIREFRAME.md` (Sitemap & Wireframe Specification)

Hệ thống bao gồm 3 phân hệ cổng thông tin độc lập nhưng có khả năng tương tác và liên kết dữ liệu chặt chẽ:
1. **Customer / Public Portal (18 trang):** Giới thiệu thương hiệu, danh mục sản phẩm, danh mục dịch vụ, quy trình đặt lịch 6 bước (Stateful Booking Wizard), giỏ hàng, thanh toán mô phỏng, tra cứu đơn hàng và quản lý tài khoản người dùng cá nhân.
2. **Staff Portal (5 trang):** Dành riêng cho Kỹ thuật viên / Chuyên viên trị liệu (Therapist), tập trung vào theo dõi lịch làm việc cá nhân, quản lý tiếp nhận lịch hẹn hàng ngày, cập nhật trạng thái trị liệu chuẩn quy trình và quản lý hồ sơ chuyên môn.
3. **Admin Portal (16 trang):** Trung tâm quản trị toàn diện cho Ban Giám đốc và Quản lý Spa: Giám sát doanh thu và KPI thời gian thực, Báo cáo phân tích chuyên sâu (Doanh thu, Tỷ lệ lấp đầy kỹ thuật viên, Hiệu suất sản phẩm/dịch vụ), Quản lý danh mục Sản phẩm & Dịch vụ, Quản trị Đơn hàng & Lịch hẹn, Điều phối Nhân viên & Ca trực, Cấu hình Khuyến mãi (Voucher), Kiểm duyệt Đánh giá (Review), Giám sát Lịch sử Trò chuyện Chatbot AI & Cấu hình Tri thức, và Tra cứu Nhật ký Hoạt động (Activity Logs).

---

## 2. CẤU TRÚC THƯ MỤC CHI TIẾT

```text
frontend/
├── index.html                           # Trang chủ Customer + Quick Portal Access Hub (Điều hướng nhanh 3 phân hệ)
├── assets/
│   ├── css/
│   │   ├── variables.css                # Master Design Tokens: Bảng màu (Sage, Cream, Gold), Typography, Spacing, Shadows, Radius
│   │   ├── reset.css                    # CSS Reset chuẩn hiện đại: box-sizing, margin/padding normalize
│   │   ├── components.css               # Core Components: Buttons, Inputs, Cards, Badges, Modals, Toast, Tables, Breadcrumb
│   │   ├── customer.css                 # Style chuyên biệt phân hệ Khách hàng: Hero, Catalog Grid, Cart, Profile, Booking Flow
│   │   ├── staff.css                    # Style chuyên biệt phân hệ Kỹ thuật viên: Mobile-first card list, Shift cards, Action states
│   │   ├── admin.css                    # Style chuyên biệt phân hệ Quản trị: Admin Layout, Fixed Sidebar, Stats KPI, Data Table, Modals
│   │   └── responsive.css               # Global Media Queries: Desktop (1440px), Laptop (1280px), Tablet (768px), Mobile (375px)
│   ├── js/
│   │   ├── demo-data.js                 # MASTER UNIFIED DEMO DATA ENGINE (Nguồn dữ liệu chân lý đơn nhất cho toàn hệ thống)
│   │   ├── main.js                      # Core Utilities: Header stickiness, Mobile nav drawer, Scroll observer, Global helpers
│   │   ├── components.js                # Core UI Modules: Toast Manager, Modal Engine, Tabs, Accordions, Dropdown controller
│   │   ├── customer.js                  # Customer Portal Controller: Cart manager, Checkout simulator, Order tracking, Profile tabs
│   │   ├── booking.js                   # 6-Step Stateful Booking Wizard Engine: Step validation, 15m buffer, Guest auth gate
│   │   ├── staff-demo-data.js           # Staff Persona Context & Weekly Schedule bridge (kết nối trực tiếp window.LumiereData)
│   │   ├── staff.js                     # Staff Portal Controller: Appointment filtering, State transitions, Shift viewer
│   │   ├── admin-demo-data.js           # Admin Context, KPI calculations, Operations & Analytics dataset
│   │   └── admin.js                     # Admin Portal Controller: Sidebar collapse, Filter/Search, Modal CRUD simulator, Popovers
│   └── images/
│       ├── logo.svg                     # Logo vector chuẩn nhận diện thương hiệu LUMIÈRE SPA
│       └── ...                          # Assets hình ảnh phục vụ giao diện tĩnh và minh họa
└── pages/
    ├── customer/                        # 17 trang phân hệ Khách hàng & Công cộng
    │   ├── about.html                   # Câu chuyện thương hiệu, Triết lý Wellness, Không gian trị liệu & Đội ngũ chuyên gia
    │   ├── services.html                # Danh mục dịch vụ spa: Phân loại danh mục, Tìm kiếm, Lọc thời lượng/khoảng giá
    │   ├── service-detail.html          # Chi tiết dịch vụ: Quy trình 4 bước chuẩn, Lợi ích, Chống chỉ định y khoa, Đặt lịch nhanh
    │   ├── products.html                # Danh mục mỹ phẩm cao cấp: Lọc danh mục, Sắp xếp giá, Trạng thái tồn kho
    │   ├── product-detail.html          # Chi tiết sản phẩm: Gallery ảnh, Thành phần organic, Hướng dẫn sử dụng, Thêm giỏ hàng
    │   ├── cart.html                    # Giỏ hàng mua sắm: Tăng/giảm số lượng, Xóa món, Tạm tính, Áp dụng Voucher
    │   ├── checkout.html                # Thanh toán đơn hàng: Địa chỉ nhận hàng, Phương thức COD/VietQR/MoMo, Tóm tắt thanh toán
    │   ├── order-success.html           # Xác nhận đặt hàng thành công: Mã đơn hàng, Thông tin thanh toán, Nút tra cứu & Về trang chủ
    │   ├── order-tracking.html          # Tra cứu đơn hàng công khai: Nhập mã đơn hàng & SĐT, Xem tiến trình 4 giai đoạn
    │   ├── booking.html                 # ĐẶT LỊCH TRỰC TUYẾN 6 BƯỚC: Chọn DV -> KTV -> Ngày/Giờ -> Thông tin -> Xác nhận -> Hoàn tất
    │   ├── login.html                   # Đăng nhập tài khoản khách hàng: Validate client-side, Điều hướng sau đăng nhập
    │   ├── register.html                # Đăng ký thành viên: Xác thực mật khẩu, Điều khoản dịch vụ & Chính sách bảo mật
    │   ├── profile.html                 # Hồ sơ cá nhân: Cập nhật thông tin, Đổi mật khẩu, Lịch sử tích lũy điểm hội viên
    │   ├── orders.html                  # Lịch sử đơn hàng: Danh sách đơn hàng đã mua, Lọc trạng thái, Xem chi tiết
    │   ├── order-detail.html            # Chi tiết đơn hàng cá nhân: Chi tiết sản phẩm, Vận chuyển, Hủy đơn (khi đang Chờ xử lý)
    │   ├── appointments.html            # Lịch sử lịch hẹn cá nhân: Danh sách cuộc hẹn, Lọc Đã xác nhận/Hoàn tất/Đã hủy
    │   └── appointment-detail.html      # Chi tiết lịch hẹn: Dịch vụ, KTV phục vụ, Thời gian, Ghi chú sức khỏe, Hủy hẹn trước 2h
    ├── staff/                           # 5 trang phân hệ Nhân viên / Kỹ thuật viên
    │   ├── dashboard.html               # Staff Dashboard: Ca trực hôm nay, Lịch hẹn tiếp theo nổi bật, KPI hoàn thành ca
    │   ├── appointments.html            # Danh sách lịch hẹn được phân công: Bộ lọc tab trạng thái, Tìm kiếm khách hàng/mã hẹn
    │   ├── appointment-detail.html      # Chi tiết lịch hẹn kỹ thuật viên: Ghi chú y tế/sức khỏe, Thao tác chuyển đổi trạng thái
    │   ├── schedule.html                # Lịch làm việc cá nhân 7 ngày (Weekly Timeline): Xem chi tiết ca sáng/chiều/tối
    │   └── profile.html                 # Hồ sơ chuyên viên: Chứng chỉ hành nghề, Kỹ năng sở trường, Đánh giá trung bình sao
    └── admin/                           # 16 trang phân hệ Quản trị viên
        ├── dashboard.html               # Admin Master Dashboard: 4 thẻ KPI doanh thu, Biểu đồ 14 ngày, Cảnh báo kho & Lịch hẹn
        ├── reports.html                 # Báo cáo thống kê: Bộ lọc khoảng thời gian, Phân tích doanh thu DV/SP, Công suất KTV
        ├── products.html                # Quản lý Sản phẩm: Bảng dữ liệu 10 sản phẩm, Tìm kiếm, Lọc danh mục/tồn kho, Modal Thêm/Sửa
        ├── categories.html              # Quản lý Danh mục Sản phẩm: Cây danh mục, Số lượng sản phẩm liên kết, Modal quản lý
        ├── orders.html                  # Quản lý Đơn hàng: Bảng dữ liệu, Lọc trạng thái giao hàng/thanh toán, Thao tác xử lý
        ├── order-detail.html            # Chi tiết Đơn hàng Admin: Đối soát thanh toán VietQR, Cập nhật trạng thái vận chuyển
        ├── services.html                # Quản lý Dịch vụ: Danh sách 6 liệu trình, Giá, Thời lượng, Modal tạo/chỉnh sửa quy trình
        ├── service-categories.html      # Quản lý Danh mục Dịch vụ: Phân loại Massage, Chăm sóc da, Thải độc, Chăm sóc cơ thể
        ├── appointments.html            # Quản lý Lịch hẹn: Toàn bộ lịch đặt, Lọc theo ngày/KTV/trạng thái, Đổi chuyên viên
        ├── appointment-detail.html      # Chi tiết Lịch hẹn Admin: Điều phối nhân sự, Phòng dịch vụ, Xác nhận thủ công
        ├── staff.html                   # Quản lý Nhân viên: Danh sách 6 kỹ thuật viên, Vai trò, Trạng thái hoạt động, Modal nhân sự
        ├── schedules.html               # Quản lý Phân ca & Lịch trực: Bảng ma trận 7 ngày cho toàn bộ nhân sự, Điều phối ca
        ├── vouchers.html                # Quản lý Mã giảm giá (Vouchers): Mã code, Mức giảm, Điều kiện đơn tối thiểu, Hạn dùng
        ├── reviews.html                 # Quản lý Đánh giá & Phản hồi: Kiểm duyệt review từ khách, Đánh dấu Nổi bật / Ẩn vi phạm
        ├── chatbot.html                 # Quản lý Trợ lý AI (Gemini Assistant): Lịch sử hội thoại, Cấu hình Prompt & Kiến thức Spa
        └── activity-logs.html           # Nhật ký Hoạt động Hệ thống: Bảng ghi nhận audit trail (Admin, IP, Hành động, Thời điểm)
```

---

## 3. MA TRẬN DANH MỤC 39 TRANG GIAO DIỆN

Toàn bộ 39 trang HTML đều hoạt động trơn tru với định dạng đường dẫn tương đối chuẩn xác, không gặp bất kỳ lỗi 404 hoặc liên kết gãy.

| STT | Phân hệ | Tên File | Tiêu đề Trang | Phạm vi Phân quyền (Auth Scope) | Mục đích & Nghiệp vụ cốt lõi |
|---|---|---|---|---|---|
| 1 | Root | `index.html` | Trang Chủ LUMIÈRE SPA | Public / Guest / Customer | Trang chủ thương hiệu + Hub điều hướng truy cập nhanh 3 cổng |
| 2 | Customer | `pages/customer/about.html` | Câu Chuyện Thương Hiệu | Public / Guest | Giới thiệu triết lý Wellness, không gian spa và đội ngũ chuyên gia |
| 3 | Customer | `pages/customer/services.html` | Danh Mục Dịch Vụ | Public / Guest | Bảng giá và danh sách 6 dịch vụ trị liệu cao cấp, lọc & tìm kiếm |
| 4 | Customer | `pages/customer/service-detail.html` | Chi Tiết Dịch Vụ | Public / Guest | Mô tả liệu trình 4 bước, lợi ích sức khỏe, lưu ý y tế, nút đặt hẹn |
| 5 | Customer | `pages/customer/products.html` | Cửa Hàng Mỹ Phẩm | Public / Guest | Trưng bày 10 sản phẩm hữu cơ, lọc theo phân loại, phân trang |
| 6 | Customer | `pages/customer/product-detail.html` | Chi Tiết Sản Phẩm | Public / Guest | Thư viện ảnh, bảng thành phần chi tiết, đánh giá sao, thêm giỏ hàng |
| 7 | Customer | `pages/customer/cart.html` | Giỏ Hàng | Public / Guest | Quản lý sản phẩm đã chọn, cập nhật số lượng, áp mã giảm giá |
| 8 | Customer | `pages/customer/checkout.html` | Thanh Toán Đơn Hàng | Public / Customer | Thu thập thông tin giao hàng, chọn COD/VietQR/MoMo, xác nhận đặt mua |
| 9 | Customer | `pages/customer/order-success.html` | Đặt Hàng Thành Công | Public / Customer | Xác thực đơn hàng, hiển thị mã đơn, thông tin chuyển khoản VietQR |
| 10 | Customer | `pages/customer/order-tracking.html` | Tra Cứu Đơn Hàng | Public / Guest | Tra cứu công khai lộ trình vận chuyển bằng Mã Đơn và Số điện thoại |
| 11 | Customer | `pages/customer/booking.html` | Đặt Lịch Trực Tuyến | Public (B1-B3) / Customer (B4-B6) | Wizard 6 bước đặt hẹn trị liệu thông minh, tích hợp kiểm tra xung đột |
| 12 | Customer | `pages/customer/login.html` | Đăng Nhập | Guest Only | Form đăng nhập email/mật khẩu, ghi nhớ đăng nhập, chuyển hướng |
| 13 | Customer | `pages/customer/register.html` | Đăng Ký Tài Khoản | Guest Only | Tạo tài khoản khách hàng mới với validation đầy đủ các trường |
| 14 | Customer | `pages/customer/profile.html` | Tài Khoản Của Tôi | Customer Authenticated | Thông tin cá nhân, cập nhật SĐT/địa chỉ, thống kê tích lũy điểm VIP |
| 15 | Customer | `pages/customer/orders.html` | Lịch Sử Mua Hàng | Customer Authenticated | Danh sách các đơn hàng đã đặt, lọc theo trạng thái xử lý |
| 16 | Customer | `pages/customer/order-detail.html` | Chi Tiết Đơn Hàng | Customer Authenticated | Thông tin chi tiết món hàng, trạng thái thanh toán, nút hủy đơn chờ |
| 17 | Customer | `pages/customer/appointments.html` | Lịch Hẹn Của Tôi | Customer Authenticated | Danh sách các lịch hẹn trị liệu đã đặt, quản lý sắp tới/quá khứ |
| 18 | Customer | `pages/customer/appointment-detail.html` | Chi Tiết Lịch Hẹn | Customer Authenticated | Thông tin chuyên viên, phòng trị liệu, quy định hủy hẹn trước 2 giờ |
| 19 | Staff | `pages/staff/dashboard.html` | Bảng Điều Khiển Nhân Viên | Staff Only (Role: `staff`) | Ca trực hôm nay, lịch hẹn tiếp theo trong ngày, thống kê hoàn thành |
| 20 | Staff | `pages/staff/appointments.html` | Danh Sách Lịch Hẹn | Staff Only (Role: `staff`) | Quản lý toàn bộ lịch hẹn được giao, chuyển đổi trạng thái dịch vụ |
| 21 | Staff | `pages/staff/appointment-detail.html` | Chi Tiết Lịch Hẹn KTV | Staff Only (Role: `staff`) | Xem hồ sơ sức khỏe khách, phòng trị liệu, thao tác Bắt đầu/Hoàn tất |
| 22 | Staff | `pages/staff/schedule.html` | Lịch Làm Việc Tuần | Staff Only (Role: `staff`) | Lịch trực ca 7 ngày trong tuần, phòng trị liệu được phân công |
| 23 | Staff | `pages/staff/profile.html` | Hồ Sơ Chuyên Viên | Staff Only (Role: `staff`) | Xem đánh giá cá nhân, số giờ trị liệu, cập nhật kỹ năng chuyên môn |
| 24 | Admin | `pages/admin/dashboard.html` | Tổng Quan Quản Trị | Admin Only (Role: `admin`) | 4 thẻ KPI, biểu đồ doanh thu 14 ngày, cảnh báo kho thấp, đơn cần duyệt |
| 25 | Admin | `pages/admin/reports.html` | Báo Cáo & Thống Kê | Admin Only (Role: `admin`) | Phân tích doanh thu theo kỳ, cơ cấu dịch vụ/sản phẩm, tỷ lệ hủy lịch |
| 26 | Admin | `pages/admin/products.html` | Quản Lý Sản Phẩm | Admin Only (Role: `admin`) | Danh sách 10 sản phẩm, tồn kho, lọc danh mục, Modal Thêm & Sửa |
| 27 | Admin | `pages/admin/categories.html` | Danh Mục Sản Phẩm | Admin Only (Role: `admin`) | Quản lý 4 nhóm danh mục mỹ phẩm, số lượng liên kết, trạng thái |
| 28 | Admin | `pages/admin/orders.html` | Quản Lý Đơn Hàng | Admin Only (Role: `admin`) | Danh sách đơn hàng toàn hệ thống, lọc thanh toán/vận chuyển |
| 29 | Admin | `pages/admin/order-detail.html` | Chi Tiết Đơn Hàng Admin | Admin Only (Role: `admin`) | Chi tiết sản phẩm, đối soát thanh toán ngân hàng, chuyển trạng thái |
| 30 | Admin | `pages/admin/services.html` | Quản Lý Dịch Vụ | Admin Only (Role: `admin`) | Danh mục 6 dịch vụ spa, quy trình thực hiện, giá tiền, thời lượng |
| 31 | Admin | `pages/admin/service-categories.html` | Danh Mục Dịch Vụ | Admin Only (Role: `admin`) | Quản lý 4 nhóm dịch vụ (Massage, Chăm sóc da, Thải độc, Body Care) |
| 32 | Admin | `pages/admin/appointments.html` | Quản Lý Lịch Hẹn | Admin Only (Role: `admin`) | Giám sát toàn bộ lịch hẹn, phân bổ kỹ thuật viên, lọc theo ngày |
| 33 | Admin | `pages/admin/appointment-detail.html` | Chi Tiết Lịch Hẹn Admin | Admin Only (Role: `admin`) | Điều chỉnh kỹ thuật viên, phòng thực hiện, xác nhận/hủy thủ công |
| 34 | Admin | `pages/admin/staff.html` | Quản Lý Nhân Viên | Admin Only (Role: `admin`) | Danh sách 6 nhân sự, thông tin liên lạc, chuyên môn, Modal tạo mới |
| 35 | Admin | `pages/admin/schedules.html` | Quản Lý Phân Ca | Admin Only (Role: `admin`) | Bảng ma trận phân ca hàng tuần cho toàn bộ kỹ thuật viên |
| 36 | Admin | `pages/admin/vouchers.html` | Quản Lý Mã Khuyến Mãi | Admin Only (Role: `admin`) | Tạo và cấu hình mã Voucher (LUMIERE20, RELAX100K...), hạn dùng |
| 37 | Admin | `pages/admin/reviews.html` | Quản Lý Đánh Giá | Admin Only (Role: `admin`) | Kiểm duyệt nội dung phản hồi của khách, ghim nổi bật hoặc ẩn đánh giá |
| 38 | Admin | `pages/admin/chatbot.html` | Quản Lý Trợ Lý AI | Admin Only (Role: `admin`) | Lịch sử chat của khách hàng, cấu hình System Prompt & Tri thức Spa |
| 39 | Admin | `pages/admin/activity-logs.html` | Nhật Ký Hoạt Động | Admin Only (Role: `admin`) | Bảng ghi nhận vết kiểm toán hệ thống (Audit Trail) bảo mật |

---

## 4. HỆ THỐNG THÀNH PHẦN DÙNG CHUNG (SHARED UI COMPONENTS)

Tất cả các thành phần giao diện đã được chuẩn hóa theo Design System tại `frontend/assets/css/components.css` và `frontend/assets/js/components.js`.

### 4.1. Customer Header & Navigation
- **Desktop Header:** Bao gồm Logo thương hiệu, thanh menu chính (`Dịch Vụ`, `Sản Phẩm`, `Về Chúng Tôi`, `Tra Cứu Đơn Hàng`), icon Giỏ hàng có Badge số lượng động, icon Hồ sơ/Đăng nhập và nút CTA nổi bật `"Đặt Lịch Hẹn"`.
- **Mobile Drawer Menu:** Hamburger button kích hoạt drawer trượt mượt mà từ cạnh phải, hỗ trợ backdrop overlay, đóng bằng phím `Escape` hoặc chạm ngoài vùng chọn.

### 4.2. Staff & Admin Sidebar Layout
- **Admin Sidebar:** Cố định bên trái (`width: 260px`, thu nhỏ thành `width: 72px` khi collapsed). Hỗ trợ icon trực quan từ thư viện Lucide, phân chia ranh giới logic giữa Tổng quan, Nghiệp vụ Spa, Bán hàng, Nhân sự, Tiếp thị và Hệ thống.
- **Top Navigation Bar:** Chứa Breadcrumb động, ô tìm kiếm nhanh toàn hệ thống, Popover Thông báo thời gian thực và User Profile Dropdown có nút `"Đăng xuất"`.

### 4.3. Dialog & Modal Engine (`Lumiere.Modal`)
- Cấu trúc HTML chuẩn Accessibility: `role="dialog"`, `aria-modal="true"`, `aria-labelledby`.
- Hỗ trợ đóng qua 3 phương thức: Nút đóng `×`, click vùng Backdrop mờ bên ngoài, và phím bấm `Escape`.
- Tự động khóa cuộn trang (`body.modal-open { overflow: hidden; }`) tránh hiện tượng double scrollbar.

### 4.4. Toast Notification Manager (`Lumiere.Toast`)
- Hiển thị cố định ở góc trên bên phải màn hình (`position: fixed; top: 24px; right: 24px; z-index: 9999`).
- Hỗ trợ 4 biến thể ngữ nghĩa: `success` (xanh lá Sage), `error` (đỏ đất nung), `warning` (vàng hổ phách), `info` (xanh olive).
- Tự động biến mất sau 3.5 giây với hiệu ứng trượt mượt mà (`transform: translateY(-8px); opacity: 0`).

### 4.5. Data Table Component
- Thiết kế riêng cho Admin & Staff: Hỗ trợ striped row, hover highlight, cột hiển thị Badge trạng thái bo tròn tinh tế, và thanh Actions gọn gàng (Xem chi tiết, Sửa, Xóa).
- Đi kèm Pagination phân trang đồng bộ: Nút Trước/Sau và danh sách trang động.

---

## 5. TỔ CHỨC CSS VÀ DESIGN SYSTEM TOKENS

Bảng biến màu và cấu hình Design System tại `frontend/assets/css/variables.css`:

```css
:root {
  /* Bảng màu chính - Luxury Wellness Palette */
  --color-sage: #8A9A86;
  --color-sage-light: #B4C2B0;
  --color-sage-dark: #586854;
  --color-sage-bg: #F4F6F3;

  --color-cream: #FDFBF7;
  --color-cream-dark: #F5EFEB;
  --color-beige: #E6DFD5;
  --color-beige-dark: #D4C9BC;

  --color-gold: #C2A676;
  --color-gold-light: #DFC9A2;
  --color-gold-dark: #8F7244;

  /* Màu sắc trung tính */
  --color-charcoal: #2D312E;
  --color-charcoal-light: #4A504B;
  --color-slate: #737A74;
  --color-muted: #9DA39E;
  --color-border: #E8E5DF;
  --color-white: #FFFFFF;

  /* Typography */
  --font-heading: 'Playfair Display', Georgia, serif;
  --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;

  /* Spacing Scale (Hệ 8px) */
  --space-1: 4px;   --space-2: 8px;   --space-3: 12px;
  --space-4: 16px;  --space-5: 20px;  --space-6: 24px;
  --space-8: 32px;  --space-10: 40px; --space-12: 48px;
  --space-16: 64px; --space-20: 80px;

  /* Border Radius */
  --radius-sm: 4px;  --radius-md: 8px;  --radius-lg: 12px;
  --radius-xl: 16px; --radius-full: 9999px;

  /* Shadows */
  --shadow-sm: 0 1px 3px rgba(45, 49, 46, 0.05);
  --shadow-md: 0 4px 12px rgba(45, 49, 46, 0.08);
  --shadow-lg: 0 10px 25px rgba(45, 49, 46, 0.12);
}
```

---

## 6. KIẾN TRÚC JAVASCRIPT & QUẢN LÝ TRẠNG THÁI CLIENT-SIDE

Hệ thống JavaScript thuần được cấu trúc theo mô hình Module Pattern (Revealing Module Pattern & Object Literal Pattern), đảm bảo đóng gói phạm vi biến và tránh xung đột biến toàn cục:

### 6.1. Thứ tự nạp file (Execution Load Order)
1. **Thư viện Icon:** `https://unpkg.com/lucide@latest` (Render icon SVG vector).
2. **Master Demo Data:** `assets/js/demo-data.js` (Khởi tạo `window.LumiereData`).
3. **Core Application:** `assets/js/main.js` (Khởi tạo `window.Lumiere` và các helper cơ bản).
4. **Core UI Modules:** `assets/js/components.js` (Khởi tạo `Lumiere.Toast`, `Lumiere.Modal`, Tab Controller).
5. **Context Data & Controller Phân hệ:**
   - Với Customer: `assets/js/customer.js` (và `assets/js/booking.js` trên trang đặt lịch).
   - Với Staff: `assets/js/staff-demo-data.js` -> `assets/js/staff.js`.
   - Với Admin: `assets/js/admin-demo-data.js` -> `assets/js/admin.js`.

### 6.2. Danh mục các khóa LocalStorage được sử dụng trên Frontend
Các thao tác Client-side sử dụng LocalStorage để mô phỏng tương tác người dùng mượt mà trước khi Backend PHP sẵn sàng:

| Khóa LocalStorage | Kiểu Dữ Liệu | Mục Đích Sử Dụng | Thời Hạn Lưu Trữ | Lưu Ý Bảo Mật & Chuyển Đổi Backend |
|---|---|---|---|---|
| `lumiere_cart` | `Array<CartItem>` | Lưu trữ giỏ hàng mỹ phẩm của khách (ID, tên, giá, số lượng, ảnh) | Persistent cho đến khi hoàn tất đặt hàng | Chuyển đổi sang PHP Session `$_SESSION['cart']` hoặc Database Cart khi user login |
| `lumiere_active_voucher` | `Object` | Thông tin mã giảm giá đang kích hoạt (mã code, phần trăm hoặc số tiền giảm) | Xóa khi đặt đơn hàng xong | Sẽ được validate trực tiếp phía Server PHP bằng Controller API |
| `lumiere_custom_orders` | `Array<Order>` | Lưu trữ các đơn hàng mới do người dùng vừa thực hiện Checkout mô phỏng | Phiên làm việc / Demo | Backend sẽ nhận payload từ Checkout form và ghi vào bảng `orders` |
| `lumiere_custom_appointments` | `Array<Appt>` | Lưu trữ lịch hẹn mới được tạo từ trang `booking.html` | Phiên làm việc / Demo | Backend sẽ nhận POST request, kiểm tra double booking và ghi bảng `appointments` |
| `lumiere_admin_sidebar_collapsed` | `Boolean` | Lưu trạng thái thu gọn/mở rộng thanh điều hướng Admin (`true`/`false`) | Persistent trên trình duyệt của Admin | Giữ nguyên Client-side UX cookie/storage |
| `lumiere_auth_user` | `Object` | Mô phỏng thông tin khách hàng đang đăng nhập (Tên, Email, SĐT, Tier) | Phiên làm việc | **BẮT BUỘC THAY THẾ** hoàn toàn bằng PHP Secure Session (`$_SESSION['user_id']`) |

---

## 7. HỆ THỐNG DỮ LIỆU MẪU ĐỒNG BỘ (UNIFIED MASTER DEMO DATA)

File `frontend/assets/js/demo-data.js` đóng vai trò là Single Source of Truth cho toàn bộ 3 phân hệ. Mọi ID, tên sản phẩm, mã dịch vụ, tên kỹ thuật viên, mã đơn hàng đều được ánh xạ 1:1 chuẩn xác:

### 7.1. Danh mục 10 Sản phẩm Mỹ phẩm Cao cấp (`products`)
| ID | Mã SKU | Tên Sản Phẩm | Danh Mục | Giá Niêm Yết | Tồn Kho | Trạng Thái |
|---|---|---|---|---|---|---|
| 1 | `PRD-001` | Tinh Dầu Thảo Mộc Phục Hồi Da Tràm Trà | Chăm sóc da mặt | 450.000 đ | 45 chai | Còn hàng |
| 2 | `PRD-002` | Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen | Chăm sóc da mặt | 890.000 đ | 28 lọ | Còn hàng |
| 3 | `PRD-003` | Kem Dưỡng Ẩm Chuyên Sâu Hoa Trà & Vitamin E | Chăm sóc da mặt | 620.000 đ | 35 hộp | Còn hàng |
| 4 | `PRD-004` | Tinh Dầu Oải Hương Nguyên Chất Lavender Provence | Tinh dầu thiên nhiên | 380.000 đ | 50 chai | Còn hàng |
| 5 | `PRD-005` | Tinh Dầu Cam Ngọt Thư Giãn Ylang & Sweet Orange | Tinh dầu thiên nhiên | 320.000 đ | 40 chai | Còn hàng |
| 6 | `PRD-006` | Muối Tẩy Tế Bào Chết Toàn Thân Thảo Dược & Muối Hồng | Chăm sóc cơ thể | 350.000 đ | 60 hũ | Còn hàng |
| 7 | `PRD-007` | Sữa Dưỡng Thể Cấp Ẩm Chuyên Sâu Bơ Hạt Mỡ & Yến Mạch | Chăm sóc cơ thể | 480.000 đ | 30 chai | Còn hàng |
| 8 | `PRD-008` | Nến Thơm Trị Liệu Gỗ Đàn Hương & Bạch Đậu Khấu | Liệu pháp mùi hương | 550.000 đ | **3 hộp** | **Sắp hết hàng (Low Stock)** |
| 9 | `PRD-009` | Nước Cân Bằng Da Hoa Cúc La Mã & Rau Má Hữu Cơ | Chăm sóc da mặt | 360.000 đ | 52 chai | Còn hàng |
| 10 | `PRD-010` | Dầu Massage Toàn Thân Hạnh Nhân & Ngọc Lan Tây | Liệu pháp mùi hương | 420.000 đ | **2 chai** | **Sắp hết hàng (Low Stock)** |

### 7.2. Danh mục 6 Dịch vụ Trị liệu Spa (`services`)
| ID | Mã Dịch Vụ | Tên Dịch Vụ Trị Liệu | Nhóm Danh Mục | Thời Lượng | Giá Niêm Yết | Quy Trình 4 Bước Chuẩn |
|---|---|---|---|---|---|---|
| 1 | `SRV-001` | Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc | Massage Trị Liệu | 60 phút | 650.000 đ | Khởi động bấm huyệt -> Trị liệu đá nóng -> Xoa bóp tinh dầu -> Đắp khăn ấm |
| 2 | `SRV-002` | Chăm Sóc Da Mặt Chuyên Sâu Tế Bào Gốc Hoa Sen | Chăm Sóc Da Mặt | 75 phút | 850.000 đ | Tẩy trang & Xông hơi -> Hút tạp chất -> Điện di tế bào gốc -> Đắp mặt nạ hoa sen |
| 3 | `SRV-003` | Trị Liệu Thải Độc & Trẻ Hóa Da Toàn Thân Body Detox | Thải Độc & Trẻ Hóa | 90 phút | 1.200.000 đ | Tẩy da chết muối hồng -> Quấn nóng thải độc thảo dược -> Massage bạch huyết -> Thoa dưỡng thể |
| 4 | `SRV-004` | Massage Cổ Vai Gáy Chuyên Sâu Đả Thông Kinh Lạc | Massage Trị Liệu | 45 phút | 950.000 đ | Thăm khám huyệt vị -> Day ấn huyệt đạo cổ vai gáy -> Chườm túi thảo mộc -> Giãn cơ thụ động |
| 5 | `SRV-005` | Gói Nghỉ Dưỡng Toàn Diện LUMIÈRE Signature Day Spa | Thư Giãn Toàn Diện | 120 phút | 1.500.000 đ | Ngâm chân thảo dược -> Xông hơi đá muối Himalaya -> Massage Body đá nóng -> Chăm sóc da mặt |
| 6 | `SRV-006` | Trị Liệu Trẻ Hóa Da Công Nghệ Sinh Học Tinh Chất Vàng | Chăm Sóc Da Mặt | 90 phút | 1.800.000 đ | Thải độc da chuyên sâu -> Chiếu ánh sáng sinh học -> Điện di vàng 24k nano -> Khóa ẩm collagen |

### 7.3. Danh sách 6 Nhân viên Chuyên môn & Quản trị (`staff`)
| ID | Mã NV | Họ và Tên | Vai Trò | Chức Danh Chuyên Môn | Kỹ Năng Sở Trường | Đánh Giá |
|---|---|---|---|---|---|---|
| 1 | `EMP-001` | Nguyễn Mai Phương | Kỹ thuật viên | Chuyên Viên Trị Liệu Cấp Cao | Massage Trị Liệu Đá Nóng, Trị Liệu Cổ Vai Gáy | 5.0 ★ |
| 2 | `EMP-002` | Trần Thu Hà | Kỹ thuật viên | Kỹ Thuật Viên Massage & Body Care | Massage Body, Quấn Nóng Thảo Dược, Trẻ Hóa | 4.9 ★ |
| 3 | `EMP-003` | Lê Mỹ Linh | Kỹ thuật viên | Chuyên Viên Chăm Sóc Da & Thẩm Mỹ | Chăm Sóc Da Mặt Hoa Sen, Trẻ Hóa Vàng 24k | 4.9 ★ |
| 4 | `EMP-004` | Phạm Hoàng Nam | Kỹ thuật viên | Chuyên Viên Đả Thông Kinh Lạc & Bấm Huyệt | Đả Thông Kinh Lạc, Massage Phục Hồi Vận Động | 4.8 ★ |
| 5 | `EMP-005` | Đỗ Lan Anh | Kỹ thuật viên | Kỹ Thuật Viên Trị Liệu Spa & Thư Giãn | Gói Signature, Liệu Pháp Hương Thơm | 4.8 ★ |
| 6 | `EMP-006` | Trần Gia Bảo | Quản trị viên | Giám Đốc Điều Hành / Quản Lý Trưởng | Quản trị vận hành, Điều phối nhân sự, Tài chính | 5.0 ★ |

---

## 8. ĐẶC TẢ CÁC LUỒNG NGHIỆP VỤ TƯƠNG TÁC FRONTEND

### 8.1. Luồng Đặt Lịch Trực Tuyến 6 Bước (Stateful Booking Wizard)
- **Tập tin hiện thực:** `pages/customer/booking.html` kết hợp cùng engine `assets/js/booking.js`.
- **Nguyên tắc phân quyền & Auth Gate:**
  - Khách vãng lai (Guest) được phép tự do khám phá **Bước 1 (Chọn Dịch Vụ)**, **Bước 2 (Chọn Kỹ Thuật Viên)** và **Bước 3 (Chọn Ngày & Giờ)**.
  - Khi nhấn nút `"Tiếp tục"` từ Bước 3 sang **Bước 4 (Thông Tin Khách Hàng)**, hệ thống kích hoạt **Auth Gate Modal**: Yêu cầu Khách đăng nhập hoặc đăng ký tài khoản thành viên để tiếp tục. Khách hàng đã đăng nhập sẽ tự động vượt qua cổng này với form thông tin điền sẵn từ dữ liệu hồ sơ.
- **Quy tắc thời gian & Buffer:**
  - Mỗi khung giờ trị liệu tự động cộng thêm **15 phút giãn cách (Buffer Time)** để phục vụ kỹ thuật viên dọn dẹp phòng, sát khuẩn dụng cụ và chuẩn bị khăn ấm cho lượt khách kế tiếp (Ví dụ: Dịch vụ 60 phút chọn lúc 14:30 sẽ hoàn tất lúc 15:30 + 15 phút buffer = KTV sẵn sàng đón khách mới lúc 15:45).
- **Phân công kỹ thuật viên:** Khách hàng có quyền chọn đích danh 1 Kỹ thuật viên hoặc chọn option `"Để LUMIÈRE chọn giúp bạn (Tự động phân công)"`. Hệ thống chỉ cho phép chọn duy nhất 1 chuyên viên cho 1 lượt đặt hẹn.
- **Mô phỏng xung đột thời gian thực (Race Condition Simulation):** Tại Bước 5, hệ thống tích hợp công tắc mô phỏng tình huống phát sinh xung đột lịch hẹn (người khác vừa giữ chỗ cùng khung giờ) nhằm kiểm thử khả năng xử lý thông báo lỗi thân thiện và tự động hướng dẫn khách quay lại Bước 3 chọn khung giờ khác.

### 8.2. Luồng Mua Sắm & Thanh Toán Mỹ Phẩm (E-Commerce Flow)
- **Quản lý giỏ hàng:** Lưu trữ qua `localStorage['lumiere_cart']`. Hỗ trợ tăng/giảm số lượng real-time, xóa sản phẩm, tính toán tự động Tổng tiền hàng, Giảm giá Voucher và Miễn phí vận chuyển cho đơn hàng từ 500.000 đ.
- **Phương thức thanh toán:** Hỗ trợ 3 tùy chọn:
  1. `COD` (Thanh toán tiền mặt khi nhận hàng).
  2. `bank_transfer` (Chuyển khoản VietQR ngân hàng kèm mã QR động và nội dung chuyển khoản theo cấu trúc `LMR [MÃ ĐƠN HÀNG]`).
  3. `momo` (Ví điện tử MoMo).
- **Sau khi đặt hàng thành công:** Tự động làm rỗng giỏ hàng và chuyển hướng sang `order-success.html`.

### 8.3. Luồng Nghiệp Vụ Kỹ Thuật Viên (Staff Portal Workflow)
- **Phạm vi hiển thị:** Kỹ thuật viên chỉ xem và thao tác trên danh sách các lịch hẹn được gán cho chính mình (`staffId === currentStaff.id`). Tuyệt đối không xem lịch hẹn của đồng nghiệp hoặc dữ liệu tài chính của spa.
- **Máy trạng thái lịch hẹn của Staff:**
  - Trạng thái `confirmed` (Đã Xác Nhận) -> Nút bấm `"Bắt Đầu Dịch Vụ"` -> Chuyển sang `in_progress` (Đang Thực Hiện).
  - Trạng thái `in_progress` -> Nút bấm `"Hoàn Tất Dịch Vụ"` -> Chuyển sang `completed` (Hoàn Tất).
  - Các thao tác cập nhật trạng thái đồng bộ tức thì trên giao diện thẻ lịch hẹn và phát Toast thông báo thành công.

### 8.4. Luồng Nghiệp Vụ Quản Trị Viên (Admin Portal Workflow)
- **KPI Realtime Calculation:** Dashboard tự động tổng hợp Doanh thu Dịch vụ hôm nay, Doanh thu Bán hàng hôm nay, Số lịch hẹn đang Chờ duyệt (`status: 'pending'`), Số đơn hàng Chờ đóng gói, và cảnh báo Sản phẩm có tồn kho $\le 5$.
- **Bộ lọc đa tiêu chí:** Tất cả bảng dữ liệu (Đơn hàng, Lịch hẹn, Sản phẩm, Nhân sự) đều hỗ trợ tìm kiếm bằng từ khóa kết hợp Dropdown lọc theo trạng thái, ngày tháng và chuyên viên mà không cần reload trang.

---

## 9. ĐẶC TẢ BIỂU MẪU (FORMS) & HỢP ĐỒNG DỮ LIỆU API (API PAYLOAD CONTRACTS)

Dưới đây là các định dạng JSON Payload chuẩn bị cho quá trình xây dựng API Controller phía Backend PHP:

### 9.1. Tạo Lịch Hẹn Mới (`POST /api/v1/appointments`)
```json
{
  "serviceId": 1,
  "staffId": 1,
  "date": "2026-11-15",
  "timeSlot": "14:30 - 15:45",
  "customerName": "Trần Thị Mai Anh",
  "customerPhone": "0918765432",
  "customerEmail": "maianh@gmail.com",
  "healthNotes": "Đang đau mỏi nhiều vùng vai gáy, yêu cầu dùng lực nhẹ vùng lưng.",
  "paymentMethod": "COD"
}
```
**Phản hồi thành công (HTTP 201 Created):**
```json
{
  "success": true,
  "message": "Đặt lịch hẹn thành công!",
  "data": {
    "appointmentId": 128,
    "appointmentCode": "LMR-8832",
    "status": "pending",
    "createdAt": "2026-11-09T14:30:00Z"
  }
}
```

### 9.2. Tạo Đơn Hàng Mua Mỹ Phẩm (`POST /api/v1/orders`)
```json
{
  "customerName": "Lê Văn Tùng",
  "customerPhone": "0909123456",
  "customerEmail": "tung.le@gmail.com",
  "shippingAddress": "Căn hộ 12B, Tháp Ruby, Saigon Pearl, Bình Thạnh, TP.HCM",
  "paymentMethod": "bank_transfer",
  "voucherCode": "LUMIERE20",
  "notes": "Giao hàng sau 17h, gọi trước khi đến.",
  "items": [
    { "productId": 1, "quantity": 2, "price": 450000 },
    { "productId": 4, "quantity": 1, "price": 380000 }
  ]
}
```
**Phản hồi thành công (HTTP 201 Created):**
```json
{
  "success": true,
  "message": "Đơn hàng của bạn đã được tiếp nhận!",
  "data": {
    "orderId": 256,
    "orderCode": "ORD-20261109-105",
    "subtotal": 1280000,
    "discountAmount": 256000,
    "shippingFee": 0,
    "totalPrice": 1024000,
    "paymentStatus": "unpaid",
    "status": "pending"
  }
}
```

### 9.3. Cập nhật Trạng thái Lịch hẹn bởi Staff (`PATCH /api/v1/staff/appointments/{id}/status`)
```json
{
  "status": "completed",
  "staffNotes": "Khách hàng rất hài lòng, đã hướng dẫn cách dưỡng ẩm tại nhà."
}
```

---

## 10. ÁNH XẠ THỰC THỂ CƠ SỞ DỮ LIỆU MYSQL (DATABASE ENTITY MAPPING)

Dựa trên cấu trúc dữ liệu Frontend đã thống nhất, cơ sở dữ liệu MySQL ở Phase 05 sẽ bao gồm các bảng cốt lõi sau:

```mermaid
erDiagram
    USERS ||--o{ ORDERS : places
    USERS ||--o{ APPOINTMENTS : books
    USERS ||--o{ REVIEWS : writes
    CATEGORIES ||--o{ PRODUCTS : categorizes
    SERVICE_CATEGORIES ||--o{ SERVICES : categorizes
    STAFF ||--o{ APPOINTMENTS : conducts
    STAFF ||--o{ SCHEDULES : assigned
    ORDERS ||--|{ ORDER_ITEMS : contains
    PRODUCTS ||--o{ ORDER_ITEMS : ordered_in
    SERVICES ||--o{ APPOINTMENTS : booked_for
    VOUCHERS ||--o{ ORDERS : applies

    USERS {
        int id PK
        string role "customer, staff, admin"
        string full_name
        string email
        string phone
        string password_hash
        string address
        string tier "standard, silver, gold, diamond"
        datetime created_at
    }

    STAFF {
        int id PK
        int user_id FK
        string code "EMP-001"
        string title
        string specialties
        string avatar
        int experience_years
        decimal rating
        string status "active, on_leave"
    }

    SERVICES {
        int id PK
        int category_id FK
        string code "SRV-001"
        string name
        string slug
        int duration_minutes
        decimal price
        string image_url
        text description
        json steps
        text contraindications
        string status "active, inactive"
    }

    PRODUCTS {
        int id PK
        int category_id FK
        string code "PRD-001"
        string name
        string slug
        decimal price
        decimal original_price
        int stock_quantity
        string image_url
        json gallery
        text ingredients
        text usage_instructions
        string status "active, inactive"
    }

    APPOINTMENTS {
        int id PK
        string code "LMR-7721"
        int user_id FK
        int service_id FK
        int staff_id FK
        date appointment_date
        time start_time
        time end_time
        int buffer_minutes "15"
        decimal price
        string payment_method "COD, bank_transfer, momo"
        string payment_status "unpaid, paid"
        string status "pending, confirmed, in_progress, completed, cancelled"
        text health_notes
        string room
        datetime created_at
    }

    ORDERS {
        int id PK
        string code "ORD-8825"
        int user_id FK
        string recipient_name
        string recipient_phone
        text shipping_address
        decimal subtotal
        string voucher_code
        decimal discount_amount
        decimal shipping_fee
        decimal total_price
        string payment_method
        string payment_status "unpaid, paid"
        string status "pending, processing, shipping, completed, cancelled"
        datetime created_at
    }
```

---

## 11. ĐẶC TẢ BẢO MẬT & TÍCH HỢP PROXY GEMINI AI

### 11.1. Nguyên tắc Tuyệt đối về API Key & Bí mật Hệ thống
- **Không bao giờ lưu Gemini API Key trên Frontend:** Mã nguồn HTML/JS của cổng Khách hàng và Quản trị tuyệt đối không được chứa chuỗi khóa `AIza...` hoặc bất kỳ cấu hình bảo mật nào.
- Toàn bộ kết nối với Google Gemini API sẽ được thiết kế thông qua **Backend Proxy Endpoint** viết bằng PHP (`POST /api/v1/chatbot/query`).

### 11.2. Kiến trúc Luồng Xử lý Chatbot Proxy
```mermaid
sequenceDiagram
    autonumber
    actor Customer as Khách Hàng (Chatbot Widget)
    participant Front as Frontend (assets/js/customer.js)
    participant Back as PHP Backend Controller (ChatbotController.php)
    participant Env as Environment (.env Configuration)
    participant Gemini as Google Gemini 1.5 Flash API

    Customer->>Front: Nhập tin nhắn: "Tôi bị đau mỏi vai gáy..."
    Front->>Back: POST /api/v1/chatbot/query { message: "...", history: [...] }
    Note over Back: 1. Kiểm tra Rate Limiting (Tối đa 15 request/phút/IP)<br/>2. Lọc bỏ chuỗi XSS / Prompt Injection
    Back->>Env: Đọc GEMINI_API_KEY từ file .env an toàn
    Back->>Back: Gắn System Prompt chuẩn Spa & Tri thức Dịch vụ LUMIÈRE
    Back->>Gemini: HTTPS Request kèm Header x-goog-api-key
    Gemini-->>Back: Trả về câu trả lời tư vấn liệu trình
    Back->>Back: Bổ sung Tuyên bố Miễn trừ Y tế (Medical Disclaimer)
    Back-->>Front: HTTP 200 JSON { reply: "...", disclaimer: "..." }
    Front-->>Customer: Hiển thị tin nhắn tư vấn và gợi ý nút "Đặt Lịch Ngay"
```

### 11.3. Tuyên bố Miễn trừ Trách nhiệm Y tế Bắt buộc (Medical Disclaimer)
Tất cả câu trả lời của trợ lý AI và mô tả dịch vụ trên Frontend đều hiển thị rõ ràng:
> *"LUMIÈRE SPA cung cấp các liệu pháp chăm sóc sức khỏe, thư giãn và phục hồi tự nhiên. Các dịch vụ massage và trị liệu tại đây không thay thế cho việc chẩn đoán, điều trị hoặc đơn thuốc y khoa của bác sĩ chuyên khoa."*

---

## 12. HƯỚNG DẪN BÓC TÁCH TEMPLATE PARTIALS CHO PHP MVC

Khi bắt đầu Phase 05, đội ngũ Backend cần bóc tách các trang HTML tĩnh thành cấu trúc Layout / Partial Views như sau:

### 12.1. Cấu trúc Layout Views Đề xuất
```text
app/views/
├── layouts/
│   ├── customer.layout.php          # Wrapper HTML: <!DOCTYPE>, <head>, header, main content, footer
│   ├── staff.layout.php             # Wrapper Staff: Mobile-friendly layout, bottom bar / sidebar
│   └── admin.layout.php             # Wrapper Admin: Fixed sidebar, top navbar, main body container
└── partials/
    ├── customer/
    │   ├── header.php               # Bóc tách từ thẻ <header class="site-header"> trên index.html
    │   ├── footer.php               # Bóc tách từ thẻ <footer class="site-footer"> trên index.html
    │   ├── mobile-drawer.php        # Drawer điều hướng mobile
    │   └── chatbot-widget.php       # Floating Chatbot button & Chat popover
    ├── admin/
    │   ├── sidebar.php              # Bóc tách từ thẻ <aside class="admin-sidebar">
    │   ├── topbar.php               # Bóc tách từ thẻ <header class="admin-header">
    │   ├── notification-popover.php # Popover thông báo
    │   └── pagination.php           # Component phân trang dùng chung
    └── common/
        ├── toast.php                # Container thông báo Toast
        └── modal-wrapper.php        # Shell component cho các modal popup
```

### 12.2. Điểm nối dữ liệu động (Dynamic Data Hooks)
- Trong các trang Catalog (`services.php`, `products.php`): Thay thế vòng lặp client render bằng cú pháp PHP:
  ```php
  <?php foreach ($services as $service): ?>
      <?php include 'partials/customer/service-card.php'; ?>
  <?php endforeach; ?>
  ```
- Trong trang Admin Table (`admin/orders.php`, `admin/appointments.php`): Dữ liệu từ Controller được truyền vào View qua biến mảng và render trực tiếp thành các hàng `<tr>`.

---

## 13. NHỮNG LƯU Ý KỸ THUẬT CỐT LÕI KHI TRIỂN KHAI BACKEND

1. **Bảo toàn tính nhất quán của CSS Classes:**
   - Tuyệt đối giữ nguyên các class cốt lõi (`btn`, `btn-primary`, `btn-outline`, `form-control`, `badge`, `badge-pending`, `badge-confirmed`, `modal`, `card`). Tránh thay đổi tên class khiến giao diện bị vỡ style.
2. **Quản lý Session & CSRF Token:**
   - Mọi form HTML (`<form method="POST">`) cần được backend inject thêm thẻ ẩn CSRF Token:
     ```html
     <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
     ```
3. **Phân quyền Route nghiêm ngặt (RBAC Middleware):**
   - Phân hệ `/admin/*` bắt buộc phải kiểm tra `$_SESSION['user_role'] === 'admin'`, nếu không chuyển hướng về `/login` với thông báo lỗi phù hợp.
   - Phân hệ `/staff/*` chỉ cho phép `$_SESSION['user_role'] === 'staff'`.
4. **Quy tắc Hủy Lịch Hẹn:**
   - Hệ thống chỉ cho phép khách hàng hủy lịch hẹn trước ít nhất **2 giờ** so với thời điểm bắt đầu cuộc hẹn. Logic này cần được kiểm tra chặn ở cấp độ Controller PHP, không chỉ dựa vào thuộc tính `disabled` trên giao diện.

---

> **Kết luận:** Hệ sinh thái giao diện người dùng (Frontend) của **LUMIÈRE SPA** đã sẵn sàng 100% để chuyển giao sang giai đoạn thiết kế Backend và phát triển ứng dụng web động theo mô hình PHP MVC.
