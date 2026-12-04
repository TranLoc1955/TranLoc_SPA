# LUMIÈRE SPA — FRONTEND PROTOTYPE & FOUNDATION ARCHITECTURE

## 1. Giới thiệu dự án
Thư mục `frontend/` chứa toàn bộ mã nguồn giao diện (Frontend Prototype) cho dự án **LUMIÈRE SPA**, được triển khai bằng **HTML5, CSS3 và Vanilla JavaScript thuần**, không sử dụng bất kỳ framework giao diện nào (No React, Vue, Bootstrap, Tailwind, jQuery).

## 2. Cấu trúc thư mục

```text
frontend/
├── index.html                   # Trang Foundation Showcase & Hub kiểm thử giao diện
├── pages/                       # Các trang theo phân hệ (Triển khai ở 04B, 04C, 04D, 04E)
│   ├── customer/                # Customer Website (Shop, Service, Cart, Booking, Account)
│   ├── staff/                   # Staff Portal (Dashboard, Schedule, Appointments)
│   └── admin/                   # Admin Portal (Dashboard, Orders, Bookings, Reports...)
├── assets/
│   ├── css/
│   │   ├── variables.css        # Hệ thống Design Tokens (Màu, font, spacing, shadows)
│   │   ├── reset.css            # CSS Reset, chuẩn hóa typography & box-sizing
│   │   ├── components.css       # Thư viện component dùng chung (Buttons, Cards, Badges, Forms, Modals, Toasts)
│   │   ├── customer.css         # Header, Nav, Drawer, Footer, Section layouts
│   │   ├── staff.css            # Staff portal layout, focal card, shift banner, action buttons
│   │   ├── admin.css            # Admin sidebar 260px/72px, topbar, KPI cards, table toolbars
│   │   └── responsive.css       # Breakpoints: Desktop (>=1200px), Tablet (768-1199px), Mobile (<768px)
│   ├── js/
│   │   ├── main.js              # Toast Manager, Modal Focus Trapper, Drawer & Sidebar toggles
│   │   └── components.js        # Tab switcher, Accordion, Dropdown, Stepper, Formatters
│   └── images/                  # Thư mục lưu trữ hình ảnh minh họa tĩnh
└── README.md                    # Tài liệu hướng dẫn
```

## 3. Cách chạy và Kiểm thử
1. **Sử dụng VS Code Live Server**:
   - Nhấp chuột phải vào `frontend/index.html` -> Chọn **Open with Live Server**.
2. **Sử dụng XAMPP / Apache**:
   - Truy cập URL cục bộ: `http://localhost/WebSpa/frontend/index.html`.
3. **Mở trực tiếp trên Trình duyệt**:
   - Nhấp đúp chuột vào file `frontend/index.html`.

## 4. Kiểm tra Chuẩn Accessibility (WCAG 2.1 AA)
- Tương phản màu chữ chính Charcoal (`#242625`) trên nền Cream (`#FDFBF7`) đạt **13.8:1** (Chuẩn AAA).
- Nút bấm Champagne Gold (`#C4A470`) sử dụng chữ Charcoal đạt **6.3:1** (Chuẩn AA).
- Modal Dialog tích hợp sẵn **Focus Trapping** (phím `Tab` không lọt ra ngoài, phím `Escape` đóng modal ngay lập tức).
- Nút bấm và vùng chạm trên Mobile có diện tích tối thiểu **44 x 44 pixel**.

## 5. Trạng thái hiện tại
- **Đã hoàn thành 100%**: Giai đoạn **04A – Foundation Architecture & Design Tokens**.
- **Đã hoàn thành 100%**: Giai đoạn **04B – Customer Interface & E-Commerce Flow**:
  - `index.html`: Trang chủ Luxury Wellness, Hero, Brand Intro, Dịch vụ nổi bật, Mỹ phẩm nổi bật, Đánh giá, Hub điều hướng.
  - `pages/customer/about.html`: Giới thiệu triết lý, không gian thiền định, đội ngũ Master Therapists.
  - `pages/customer/services.html`: Menu dịch vụ trị liệu, bộ lọc theo danh mục, tìm kiếm trực tiếp.
  - `pages/customer/service-detail.html`: Chi tiết liệu trình 4 bước, lưu ý y khoa & chống chỉ định, KTV phụ trách.
  - `pages/customer/products.html`: Cửa hàng mỹ phẩm hữu cơ, bộ lọc danh mục, tìm kiếm, sắp xếp theo giá & đánh giá.
  - `pages/customer/product-detail.html`: Thư viện ảnh thumbnail tương tác, bộ đếm số lượng, tab thành phần & hướng dẫn, thêm vào giỏ / mua ngay.
  - `pages/customer/cart.html`: Giỏ hàng tương tác LocalStorage, tăng giảm số lượng, xóa món, mã ưu đãi `WELCOME20` (giảm 20%), tính tổng tự động, empty state.
  - `pages/customer/checkout.html`: Biểu mẫu giao hàng, phương thức thanh toán COD hoặc Chuyển khoản VietQR, tóm tắt đơn hàng cố định.
  - `pages/customer/order-success.html`: Trang hoàn tất đơn hàng, tạo mã đơn tự động, hiển thị mã VietQR chuyển khoản với cú pháp chuẩn.
  - `pages/customer/order-tracking.html`: Tiến trình 5 chặng (Tiếp nhận -> Xác nhận -> Đóng gói -> Đang giao -> Đã giao), tra cứu theo mã đơn hàng.
  - `pages/customer/login.html`: Đăng nhập khách hàng, hiển thị/ẩn mật khẩu, ghi nhớ đăng nhập, tài khoản mẫu.
  - `pages/customer/register.html`: Đăng ký thành viên, xác thực mật khẩu trùng khớp, điều khoản dịch vụ.
  - `pages/customer/profile.html`: Trung tâm khách hàng, cập nhật thông tin cá nhân, đổi mật khẩu.
  - `pages/customer/orders.html`: Danh sách lịch sử đơn hàng, lọc theo trạng thái (`all/pending/shipping/delivered`), nút xem chi tiết và theo dõi.
  - `pages/customer/order-detail.html`: Chi tiết đơn hàng, bảng sản phẩm, tính toán giá trị, nút hủy đơn khi đơn ở trạng thái Chờ xử lý.
  - `pages/customer/appointments.html`: Lịch hẹn Spa của tôi, lọc trạng thái (`all/upcoming/completed/cancelled`), quy định hủy lịch trước 2 giờ, nút đánh giá dịch vụ hoàn tất.
  - `pages/customer/appointment-detail.html`: Chi tiết lịch hẹn, thông tin KTV phụ trách, dịch vụ kèm thời gian đệm 15 phút, lưu ý sức khỏe, popup đánh giá sao & nhận xét.
- **Đã hoàn thành 100%**: Giai đoạn **04C – Booking Interface (Quy trình Đặt lịch 6 bước)**:
  - `pages/customer/booking.html`: Giao diện Booking Wizard 6 bước chuẩn phong cách Luxury Wellness & Minimalist.
  - `assets/js/booking.js`: Module quản lý trạng thái (`BookingState`) độc lập, tính toán thời gian đệm 15 phút, tương tác lịch chọn ngày/giờ, bộ lọc nhân viên theo chuyên môn, chốt chặn xác thực Guest Auth Gate tại Bước 3->4, form thông tin khách hàng kèm inline validation, xem lại & xác nhận tại Bước 5 kèm mô phỏng xung đột khung giờ (Race condition), và xuất biên nhận đặt lịch tại Bước 6.
- **Đã hoàn thành 100%**: Giai đoạn **04D – Staff Interface (Dashboard & Lịch làm việc cho Kỹ thuật viên)**:
  - `pages/staff/dashboard.html`: Tổng quan ca trực, thẻ thông tin ca làm việc, 4 chỉ số KPI ca trực, Thẻ khách hàng tiếp theo trọng tâm (Focal Next Client Card) kèm nút hành động 1 chạm, bảng lịch phục vụ trong ngày, danh sách lịch hẹn sắp tới.
  - `pages/staff/appointments.html`: Bảng danh sách toàn bộ lịch hẹn của riêng KTV, tìm kiếm theo mã/tên/SĐT, lọc theo ngày và trạng thái, phân trang, nút thao tác cập nhật trạng thái.
  - `pages/staff/appointment-detail.html`: Chi tiết ca trị liệu, thông tin khách hàng, phòng thực hiện, bảng dịch vụ kèm thời gian đệm, ghi chú thể trạng, khối thao tác cập nhật trạng thái tuân thủ RBAC.
  - `pages/staff/schedule.html`: Lịch làm việc cá nhân 7 ngày trong tuần và dòng thời gian trong ngày (Daily Timeline), hiển thị ca trực và ngày nghỉ phép đã duyệt.
  - `pages/staff/profile.html`: Hồ sơ cá nhân của KTV Nguyễn Mai Phương, danh mục chuyên môn được phân công, biểu mẫu cập nhật số điện thoại/tiểu sử và đổi mật khẩu.
  - `assets/js/staff-demo-data.js`: Bộ dữ liệu chuẩn mực gồm thông tin KTV, ca trực hôm nay, lịch làm việc tuần, 13 lịch hẹn đa trạng thái, 4 thông báo nội bộ.
  - `assets/js/staff.js`: Controller quản lý dữ liệu LocalStorage, tính toán KPI, chuyển đổi trạng thái phục vụ (`confirmed` -> `in_progress` -> `completed`), thông báo toast và modal xác nhận.
- **Đã hoàn thành 100%**: Giai đoạn **04E – Admin Interface (Hệ thống Quản trị & Điều hành Toàn diện)**:
  - `pages/admin/dashboard.html`: Trung tâm chỉ huy vận hành tức thời (FR-DASH-001) với 4 KPI (Doanh thu hôm nay tách Dịch vụ & Sản phẩm, Lịch hẹn chờ duyệt, Đơn hàng chờ xử lý, Tồn kho cảnh báo), Biểu đồ doanh thu 14 ngày thuần CSS/SVG, Bảng 5 lịch hẹn sắp tới & 5 đơn hàng mới nhất kèm nút duyệt nhanh.
  - `pages/admin/reports.html`: Báo cáo & thống kê doanh thu chiến lược (FR-DASH-002) với bộ lọc khoảng ngày linh hoạt (Hôm nay, 14 ngày qua, Tháng này, Quý này), cơ cấu doanh thu theo tỷ trọng, Top 5 mỹ phẩm bán chạy nhất, Top 5 dịch vụ spa được đặt nhiều nhất, bảng báo cáo hiệu suất kỹ thuật viên (ca phân công, tỷ lệ hoàn thành, đánh giá sao, doanh thu đóng góp), nút xuất tệp CSV/Excel.
  - `pages/admin/products.html`: Quản lý danh mục sản phẩm & tồn kho kho hàng (FR-PROD-002), tìm kiếm theo tên/SKU, lọc theo danh mục & tồn kho cảnh báo (<= 5), modal thêm/sửa sản phẩm kèm validation, xem trước ảnh upload, điều chỉnh số lượng tồn kho và xóa sản phẩm có xác nhận.
  - `pages/admin/categories.html`: Quản lý cây phân loại danh mục (FR-CAT-001) với tab chuyển đổi giữa Danh mục Sản phẩm (Mỹ phẩm hữu cơ) và Danh mục Dịch vụ Spa, modal thêm/sửa/xóa danh mục.
  - `pages/admin/orders.html`: Quản lý danh sách đơn hàng toàn hệ thống (FR-ORD-002), tìm kiếm theo mã đơn/tên/SĐT, lọc trạng thái đơn & phương thức/trạng thái thanh toán, nút đối soát & duyệt chuyển khoản VietQR nhanh, modal cập nhật trạng thái đơn hàng.
  - `pages/admin/order-detail.html`: Chi tiết đơn hàng chi tiết, thông tin người nhận, địa chỉ giao hàng, danh sách sản phẩm với giá tại thời điểm đặt, tóm tắt thanh toán, nút xác nhận nhận chuyển khoản VietQR và chuyển đổi trạng thái giao hàng.
  - `pages/admin/services.html`: Quản lý menu dịch vụ spa (FR-SRV-002, UC-06), danh sách liệu trình kèm thời lượng, giá bán, lượt đặt, modal thêm/sửa dịch vụ kèm chống chỉ định y tế & quy trình thực hiện, chuyển trạng thái phục vụ/tạm ngưng.
  - `pages/admin/service-categories.html`: Quản lý chuyên sâu các nhóm liệu trình spa (Massage trị liệu, Chăm sóc da mặt, Dưỡng sinh, Toàn thân).
  - `pages/admin/appointments.html`: Quản lý lịch hẹn & điều phối (FR-BOK-005) với chế độ xem kép (Dạng bảng & Sơ đồ Timeline phân bổ trong ngày), tìm kiếm & lọc theo ngày/trạng thái/KTV, nút phê duyệt lịch, modal điều phối/thay đổi KTV (Reassign Therapist), và **thao tác độc quyền của Admin: Đánh dấu Khách Vắng Mặt (No-Show) sau 30 phút gia hạn** theo quy định SRS & Prompt 03.1.
  - `pages/admin/appointment-detail.html`: Chi tiết ca trị liệu, hồ sơ khách hàng & ghi chú thể trạng tùy chọn (bảo mật nội bộ), thông tin liệu trình, thẻ KTV phụ trách kèm nút đổi chuyên viên, thanh điều khiển trạng thái theo quy chuẩn.
  - `pages/admin/staff.html`: Quản lý hồ sơ nhân sự kỹ thuật viên (FR-EMP-001, UC-07), danh sách KTV, chuyên môn phục vụ Bước 2 Booking, modal thêm/sửa nhân viên, tính năng khóa/mở khóa tài khoản Staff.
  - `pages/admin/schedules.html`: Ma trận phân ca làm việc hàng tuần cho 5 KTV (FR-SCH-001), phân loại ca sáng, ca chiều, cả ngày, ngày nghỉ phép tuần, modal đổi ca trực và chức năng khóa ngày Spa đóng cửa/nghỉ lễ.
  - `pages/admin/vouchers.html`: Quản lý mã ưu đãi & voucher (FR-VOU-001), cấu hình loại giảm (% hoặc tiền cố định), giá trị tối đa, đơn tối thiểu, thời gian hiệu lực, tổng lượt dùng tối đa, modal thêm/sửa voucher.
  - `pages/admin/reviews.html`: Kiểm duyệt đánh giá khách hàng (FR-REV-002), rà soát bình luận, lọc theo số sao & trạng thái, nút ẩn/duyệt hiển thị công khai (tuân thủ nguyên tắc không can thiệp sửa nội dung của khách).
  - `pages/admin/chatbot.html`: Quản lý & nhật ký hội thoại AI Concierge (FR-BOT-005), 3 chỉ số tổng quan, giao diện 2 cột tra cứu phiên hỏi đáp & bong bóng tin nhắn khách vs bot (kèm thẻ điều hướng đặt lịch), thông báo bảo mật API Key (tuyệt đối không hiển thị trên Frontend) và quy tắc khước từ y khoa.
  - `pages/admin/activity-logs.html`: Vết kiểm toán hệ thống (FR-LOG-001) ghi nhận thời gian thực mọi thao tác nhạy cảm (duyệt chuyển khoản, đánh dấu no-show, đổi KTV, chỉnh tồn kho, khóa tài khoản...).
  - `assets/js/admin-demo-data.js`: Kho dữ liệu Mock Data thống nhất 100% tiếng Việt với 10 sản phẩm, 4 danh mục SP, 6 dịch vụ, 4 danh mục DV, 6 nhân sự, 16 lịch hẹn đa trạng thái, 12 đơn hàng e-commerce, 4 voucher, 6 đánh giá, 4 phiên chatbot, 8 nhật ký kiểm toán, dữ liệu doanh thu 14 ngày.
  - `assets/js/admin.js`: Controller điều khiển sidebar thu gọn (lưu LocalStorage), popover thông báo, popover profile, modal engine, dialog xác nhận, toast notification và hỗ trợ tải ảnh xem trước.
  - `assets/css/admin.css`: Bộ stylesheet chuyên biệt cho Admin Portal (Sidebar sang trọng 260px/70px `#1F2621`, Topbar 64px, KPI stat cards, Custom CSS/SVG Bar charts, bảng dữ liệu responsive, ma trận phân ca, giao diện chatbot inspector).
- **Kiểm thử tự động**: Chạy thành công bộ kiểm tra `scratch/validate.js` xác minh toàn bộ **39 tệp HTML** và tất cả các script trong dự án: **0 liên kết hỏng, 0 lỗi cú pháp JavaScript**.
- **Kế hoạch tiếp theo**: Báo cáo kết quả Giai đoạn 04E cho người dùng kiểm tra trước khi chuyển sang **Giai đoạn 04F – Integration & Polish**.
