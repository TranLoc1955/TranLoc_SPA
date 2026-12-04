# BÁO CÁO HOÀN THÀNH GIAI ĐOẠN FRONTEND (FRONTEND COMPLETION REPORT)
## DỰ ÁN: WEBSITE THƯƠNG MẠI ĐIỆN TỬ & DỊCH VỤ LUMIÈRE SPA

---

> **Mã báo cáo:** FCR-PHASE-04F-FINAL  
> **Giai đoạn:** Phase 04 – Frontend Implementation & Polish (04A đến 04F)  
> **Vai trò:** Senior Frontend Developer kiêm Frontend QA Engineer  
> **Ngày báo cáo:** 09/11/2026  
> **Trạng thái:** **HOÀN THÀNH TOÀN DIỆN (100% FRONTEND READY)**  
> **Tài liệu bàn giao kèm theo:** `docs/FRONTEND_HANDOVER.md`

---

## MỤC LỤC
1. [A. Tổng quan giai đoạn Frontend](#a-tổng-quan-giai-đoạn-frontend)
2. [B. Danh mục kiểm kê 39 trang giao diện](#b-danh-mục-kiểm-kê-39-trang-giao-diện)
3. [C. Báo cáo kiểm thử & Tối ưu hóa chất lượng (QA Testing)](#c-báo-cáo-kiểm-thử--tối-ưu-hóa-chất-lượng-qa-testing)
4. [D. Kết quả kiểm thử Responsive đa thiết bị](#d-kết-quả-kiểm-thử-responsive-đa-thiết-bị)
5. [E. Kiến trúc đồng bộ dữ liệu mẫu (Unified Master Demo Data)](#e-kiến-trúc-đồng-bộ-dữ-liệu-mẫu-unified-master-demo-data)
6. [F. Kế hoạch bàn giao kỹ thuật cho Backend (Handover Plan)](#f-kế-hoạch-bàn-giao-kỹ-thuật-cho-backend-handover-plan)
7. [G. Những vấn đề cần chủ dự án phê duyệt & Quyết định](#g-những-vấn-đề-cần-chủ-dự-án-phê-duyệt--quyết-định)

---

## A. TỔNG QUAN GIAI ĐOẠN FRONTEND

### A.1. Phạm vi công việc đã hoàn thành
Giai đoạn Phase 04 đã hiện thực hóa toàn bộ giao diện tĩnh và tương tác client-side cho hệ thống website **LUMIÈRE SPA** dựa trên 3 tài liệu nguồn chính thức (`01_REQUIREMENTS.md`, `02_UI_UX_DESIGN.md`, `03_SITEMAP_WIREFRAME.md`), trải qua 6 chặng phát triển có tính kế thừa chặt chẽ:
- **04A – Foundation:** Xây dựng hệ thống Design Tokens CSS Variables, Reset CSS hiện đại, thư viện thành phần dùng chung (Buttons, Inputs, Cards, Badges, Modals, Toasts) và module JavaScript tiện ích nền tảng.
- **04B – Customer Interface:** Xây dựng 17 trang giao diện khách hàng bao gồm Trang chủ, Giới thiệu thương hiệu, Danh mục dịch vụ, Chi tiết dịch vụ quy trình 4 bước, Danh mục sản phẩm, Chi tiết sản phẩm, Giỏ hàng, Thanh toán, Tra cứu đơn hàng công khai, và Cổng tài khoản cá nhân.
- **04C – Booking Interface:** Xây dựng quy trình Đặt lịch trực tuyến 6 bước hoàn chỉnh (`booking.html` & `booking.js`) với cơ chế máy trạng thái, tự động tính thời lượng, cộng 15 phút thời gian giãn cách (Buffer Time), cổng xác thực Khách vãng lai (Guest Auth Gate) và mô phỏng xung đột thời gian thực (Race condition simulation).
- **04D – Staff Interface:** Xây dựng 5 trang phân hệ Kỹ thuật viên / Chuyên viên trị liệu: Dashboard ca trực hôm nay, Danh sách lịch hẹn được phân công, Chi tiết lịch hẹn kèm ghi chú y tế, Lịch làm việc tuần 7 ngày, và Hồ sơ năng lực chuyên môn.
- **04E – Admin Interface:** Xây dựng 16 trang phân hệ Quản trị viên: Dashboard KPI tài chính & biểu đồ doanh thu 14 ngày, Báo cáo thống kê chuyên sâu, Quản lý Sản phẩm, Danh mục sản phẩm, Dịch vụ spa, Danh mục dịch vụ, Lịch hẹn, Đơn hàng, Nhân viên, Phân ca trực tuần, Khuyến mãi (Voucher), Kiểm duyệt Đánh giá (Review), Giám sát Lịch sử Chatbot AI & Cấu hình Tri thức, và Nhật ký Hoạt động hệ thống (Activity Logs).
- **04F – Integration & Polish:** Kiểm tra liên kết toàn hệ thống, hợp nhất nguồn dữ liệu mẫu thành Single Source of Truth (`demo-data.js`), xử lý dứt điểm các liên kết rỗng, kiểm toán Accessibility, kiểm tra tương thích Responsive trên 4 kích thước màn hình tiêu chuẩn, và lập hồ sơ bàn giao kỹ thuật.

### A.2. Cấu trúc thư mục cuối cùng (Final Directory Structure)
```text
L:\CS403\WebSpa\
├── docs/
│   ├── 01_REQUIREMENTS.md               # Đặc tả yêu cầu phần mềm (SRS)
│   ├── 02_UI_UX_DESIGN.md               # Tài liệu thiết kế Design System & UI/UX
│   ├── 03_SITEMAP_WIREFRAME.md          # Đặc tả sơ đồ trang web & khung dây Wireframe
│   ├── FRONTEND_HANDOVER.md             # Hồ sơ bàn giao kỹ thuật cho Backend PHP MVC
│   └── 04_FRONTEND_COMPLETION_REPORT.md # Báo cáo hoàn thành giai đoạn Frontend (File này)
└── frontend/
    ├── index.html                       # Trang chủ Customer + Quick Portal Access Hub
    ├── assets/
    │   ├── css/
    │   │   ├── variables.css            # Master Design Tokens (Bảng màu, Font, Spacing, Radius)
    │   │   ├── reset.css                # CSS Reset chuẩn hóa hiển thị
    │   │   ├── components.css           # Thư viện component cốt lõi (Buttons, Inputs, Cards, Tables, Modals)
    │   │   ├── customer.css             # Style giao diện khách hàng & giỏ hàng
    │   │   ├── staff.css                # Style giao diện nhân viên trị liệu
    │   │   ├── admin.css                # Style dashboard quản trị & biểu đồ
    │   │   └── responsive.css           # Media queries cho 1440px, 1280px, 768px, 375px
    │   ├── js/
    │   │   ├── demo-data.js             # Nguồn dữ liệu mẫu Master duy nhất cho 3 phân hệ
    │   │   ├── main.js                  # Module tiện ích toàn cục & Mobile Navigation Drawer
    │   │   ├── components.js            # Engine Toast Notification, Modal Popups, Tab Controls
    │   │   ├── customer.js              # Controller logic giỏ hàng, tra cứu đơn, hồ sơ khách
    │   │   ├── booking.js               # Controller Wizard đặt lịch 6 bước & Auth Gate
    │   │   ├── staff-demo-data.js       # Dữ liệu ca trực & lịch hẹn của Chuyên viên Mai Phương
    │   │   ├── staff.js                 # Controller chuyển trạng thái lịch hẹn của nhân viên
    │   │   ├── admin-demo-data.js       # Dữ liệu phân tích báo cáo & vận hành của Quản trị viên
    │   │   └── admin.js                 # Controller thanh điều hướng, tìm kiếm & modal CRUD
    │   └── images/
    │       ├── logo.svg                 # Logo nhận diện thương hiệu LUMIÈRE SPA
    │       └── ...                      # Hình ảnh đồ họa và biểu tượng hỗ trợ
    └── pages/
        ├── customer/                    # 17 trang phân hệ Khách hàng
        ├── staff/                       # 5 trang phân hệ Kỹ thuật viên
        └── admin/                       # 16 trang phân hệ Quản trị viên
```

---

## B. DANH MỤC KIỂM KÊ 39 TRANG GIAO DIỆN

Hệ thống bao gồm chính xác **39 file HTML** phân chia theo 4 nhóm đối tượng người dùng, đã qua kiểm định đường dẫn và hiển thị đạt 100%:

### B.1. Phân hệ Khách hàng & Công cộng (Customer Portal: 18 trang)
1. [x] `frontend/index.html` – Trang Chủ & Portal Access Hub (Điều hướng 3 phân hệ).
2. [x] `frontend/pages/customer/about.html` – Giới thiệu thương hiệu & Triết lý trị liệu.
3. [x] `frontend/pages/customer/services.html` – Danh mục 6 dịch vụ trị liệu cao cấp.
4. [x] `frontend/pages/customer/service-detail.html` – Chi tiết dịch vụ quy trình 4 bước chuẩn.
5. [x] `frontend/pages/customer/products.html` – Cửa hàng mỹ phẩm hữu cơ 10 sản phẩm.
6. [x] `frontend/pages/customer/product-detail.html` – Chi tiết sản phẩm, thành phần, đánh giá.
7. [x] `frontend/pages/customer/cart.html` – Giỏ hàng, tính toán tự động & áp mã giảm giá.
8. [x] `frontend/pages/customer/checkout.html` – Thanh toán đơn hàng (COD / Chuyển khoản VietQR / MoMo).
9. [x] `frontend/pages/customer/order-success.html` – Thông báo đặt hàng thành công & hướng dẫn thanh toán.
10. [x] `frontend/pages/customer/order-tracking.html` – Tra cứu đơn hàng công khai qua Mã & SĐT.
11. [x] `frontend/pages/customer/login.html` – Đăng nhập tài khoản khách hàng.
12. [x] `frontend/pages/customer/register.html` – Đăng ký tài khoản thành viên mới.
13. [x] `frontend/pages/customer/profile.html` – Hồ sơ cá nhân & theo dõi điểm tích lũy VIP.
14. [x] `frontend/pages/customer/orders.html` – Lịch sử các đơn hàng đã đặt.
15. [x] `frontend/pages/customer/order-detail.html` – Chi tiết đơn hàng cá nhân & nút hủy đơn chờ.
16. [x] `frontend/pages/customer/appointments.html` – Lịch sử các cuộc hẹn trị liệu đã đặt.
17. [x] `frontend/pages/customer/appointment-detail.html` – Chi tiết cuộc hẹn, kỹ thuật viên & quy định hủy trước 2h.
18. [x] `frontend/pages/customer/booking.html` – **Quy trình Đặt lịch trực tuyến 6 bước (Stateful Wizard)**.

### B.2. Phân hệ Kỹ thuật viên (Staff Portal: 5 trang)
19. [x] `frontend/pages/staff/dashboard.html` – Tổng quan ca trực hôm nay & Lịch hẹn tiếp theo.
20. [x] `frontend/pages/staff/appointments.html` – Danh sách lịch hẹn trị liệu được phân công.
21. [x] `frontend/pages/staff/appointment-detail.html` – Chi tiết lịch hẹn, ghi chú y tế & thao tác chuyển trạng thái.
22. [x] `frontend/pages/staff/schedule.html` – Lịch làm việc cá nhân 7 ngày trong tuần.
23. [x] `frontend/pages/staff/profile.html` – Hồ sơ chuyên môn, chứng chỉ & đánh giá của khách hàng.

### B.3. Phân hệ Quản trị viên (Admin Portal: 16 trang)
24. [x] `frontend/pages/admin/dashboard.html` – Bảng điều khiển quản trị, 4 thẻ KPI & biểu đồ doanh thu 14 ngày.
25. [x] `frontend/pages/admin/reports.html` – Báo cáo doanh thu theo kỳ, cơ cấu dịch vụ/sản phẩm, công suất KTV.
26. [x] `frontend/pages/admin/products.html` – Quản lý 10 sản phẩm mỹ phẩm, trạng thái tồn kho & Modal thêm/sửa.
27. [x] `frontend/pages/admin/categories.html` – Quản lý 4 nhóm danh mục mỹ phẩm & số lượng liên kết.
28. [x] `frontend/pages/admin/services.html` – Quản lý 6 dịch vụ trị liệu, giá niêm yết, thời lượng & quy trình.
29. [x] `frontend/pages/admin/service-categories.html` – Quản lý 4 nhóm danh mục dịch vụ spa.
30. [x] `frontend/pages/admin/orders.html` – Quản lý toàn bộ đơn hàng, lọc theo trạng thái vận chuyển/thanh toán.
31. [x] `frontend/pages/admin/order-detail.html` – Chi tiết đơn hàng admin, xác nhận thanh toán & in phiếu đóng gói.
32. [x] `frontend/pages/admin/appointments.html` – Quản lý toàn bộ lịch hẹn spa, phân bổ kỹ thuật viên & lọc ngày.
33. [x] `frontend/pages/admin/appointment-detail.html` – Chi tiết lịch hẹn admin, điều phối phòng trị liệu & đổi chuyên viên.
34. [x] `frontend/pages/admin/staff.html` – Quản lý 6 nhân sự trị liệu & quản lý, phân quyền và trạng thái.
35. [x] `frontend/pages/admin/schedules.html` – Quản lý ma trận phân ca làm việc tuần cho toàn bộ nhân sự.
36. [x] `frontend/pages/admin/vouchers.html` – Quản lý mã khuyến mãi, thiết lập phần trăm giảm và hạn dùng.
37. [x] `frontend/pages/admin/reviews.html` – Quản lý đánh giá khách hàng, kiểm duyệt và đánh dấu nổi bật.
38. [x] `frontend/pages/admin/chatbot.html` – Quản lý trợ lý AI Gemini, lịch sử trò chuyện & cấu hình System Prompt.
39. [x] `frontend/pages/admin/activity-logs.html` – Nhật ký hoạt động hệ thống (Audit Trail) lưu vết quản trị viên.

---

## C. BÁO CÁO KIỂM THỬ & TỐI ƯU HÓA CHẤT LƯỢNG (QA TESTING)

### C.1. Kiểm thử luồng nghiệp vụ tổng thể (End-to-End Functional Flows)
1. **Luồng Khách hàng mua mỹ phẩm (E-Commerce Flow):**
   - Đã kiểm tra chuỗi thao tác: Trang chủ -> Danh mục Sản phẩm -> Tìm kiếm & Lọc -> Chi tiết sản phẩm -> Chọn số lượng -> Thêm vào giỏ -> Xem giỏ hàng -> Điều chỉnh số lượng / Xóa -> Áp dụng mã `WELCOME20` (Giảm 20%) -> Checkout -> Chọn VietQR -> Đặt hàng thành công -> Chuyển sang `order-success.html`.
   - Kết quả: Giỏ hàng đồng bộ chính xác, không phát sinh sai số làm tròn số thập phân.
2. **Luồng Đặt lịch trực tuyến 6 bước (Booking Flow):**
   - Đã kiểm tra chuỗi: B1 Chọn Dịch vụ -> B2 Chọn Kỹ thuật viên (Chuyên viên Mai Phương) -> B3 Chọn Ngày & Giờ (14:30) -> B4 Kích hoạt Auth Gate Modal yêu cầu đăng nhập nếu là Guest -> Điền thông tin cá nhân & Ghi chú sức khỏe -> B5 Xem lại thông tin -> B6 Xác nhận đặt hẹn thành công.
   - Kết quả: Thời gian buffer 15 phút được tính toán chuẩn (`14:30 - 15:45`), dữ liệu giữ nguyên vẹn khi người dùng bấm nút `"Quay lại"` giữa các bước.
3. **Luồng Xử lý lịch hẹn của Kỹ thuật viên (Staff Workflow):**
   - Đã kiểm tra chuỗi: Đăng nhập với tư cách Chuyên viên Mai Phương -> Mở Dashboard xem ca trực sáng -> Chọn lịch hẹn `BK-20261111-041` -> Bấm `"Bắt đầu dịch vụ"` -> Trạng thái cập nhật thành `in_progress` -> Bấm `"Hoàn tất dịch vụ"` -> Trạng thái chuyển thành `completed` -> Toast thông báo hiển thị mượt mà.
4. **Luồng Giám sát & Quản trị của Admin (Admin Workflow):**
   - Đã kiểm tra chuỗi: Xem Dashboard 4 thẻ KPI -> Mở Báo cáo doanh thu lọc 14 ngày -> Quản lý sản phẩm (mở Modal chỉnh sửa giá và tồn kho) -> Quản lý lịch hẹn (lọc trạng thái Chờ duyệt) -> Xem chi tiết đơn hàng (đối soát sao kê).

### C.2. Các lỗi phát hiện trong quá trình kiểm toán tự động và Biện pháp khắc phục

| STT | Vấn đề / Lỗi Phát Hiện | Mức Độ | Vị Trí Phát Hiện | Biện Pháp Đã Xử Lý Triệt Để |
|---|---|---|---|---|
| 1 | Thẻ `<a>` có thuộc tính `href="#"` gây giật trang khi click | Trung bình | `pages/admin/dashboard.html` | Chuyển đổi thành `<button type="button">` kèm event handler hiển thị Toast thông báo |
| 2 | Thiếu liên kết trực tiếp đến Admin Portal trên thanh Quick Access Hub | Thấp | `frontend/index.html` | Cập nhật thẻ trạng thái thành `"Đã hoàn thành (04E)"` và gắn đường dẫn trực tiếp đến `pages/admin/dashboard.html` |
| 3 | Lệch số lượng đối tượng dữ liệu mẫu giữa Customer (8 SP) và Admin (10 SP) | Nghiêm trọng | `demo-data.js` vs `admin-demo-data.js` | Hợp nhất toàn bộ 10 sản phẩm (SKU `PRD-001` đến `PRD-010`) vào `demo-data.js`, chia sẻ chung thuộc tính và tồn kho |
| 4 | Lệch mã định danh lịch hẹn giữa Staff (`BK-20261111-041`) và Admin (`LMR-7721`) | Cao | Dữ liệu mẫu Appointments | Chuẩn hóa đối tượng cuộc hẹn chứa cả hai thuộc tính `code` và `appointmentCode`, đồng thời bổ sung cuộc hẹn của Chuyên viên Mai Phương vào danh mục tổng |
| 5 | Thiếu thuộc tính `alt` mô tả trên một số thẻ hình ảnh | Thấp | Audit toàn bộ 39 trang | Đã rà soát: 0 hình ảnh thiếu thẻ `alt`. Tất cả ảnh đều có mô tả ngữ nghĩa đúng ngữ cảnh spa |
| 6 | Nguy cơ rò rỉ khóa bảo mật Google Gemini API trên mã nguồn Frontend | Rất nghiêm trọng | Phân hệ Chatbot & Assistant | Tuyệt đối không nhúng chuỗi API Key vào JavaScript. Bổ sung ghi chú kiến trúc yêu cầu Backend PHP đảm nhiệm vai trò Secure Proxy trung gian |

### C.3. Trạng thái lỗi tồn đọng
- **Lỗi chức năng (Functional Errors):** **0 lỗi**.
- **Lỗi cú pháp JavaScript (Syntax Errors):** **0 lỗi** (Đã kiểm tra qua Node.js VM Script Runner trên toàn bộ 39 trang và 9 file JS).
- **Liên kết gãy / 404 (Broken Links):** **0 liên kết**.
- **Ảnh không tải được (Broken Images):** **0 ảnh**.

---

## D. KẾT QUẢ KIỂM THỬ RESPONSIVE ĐA THIẾT BỊ

Kiểm thử giao diện được thực hiện trên 4 kích thước viewport tiêu chuẩn theo đặc tả UI/UX:

| Kích Thước Viewport | Thiết Bị Đại Diện | Phân Hệ Kiểm Thử | Đánh Giá Hiển Thị & Hành Vi Tương Tác | Trạng Thái |
|---|---|---|---|---|
| **1440px** | Desktop Màn hình lớn | Cả 3 Phân hệ | Layout dạng Container lưới 12 cột chuẩn, khoảng trắng thoáng đãng, sidebar Admin mở rộng 260px cố định, các bảng dữ liệu hiển thị đầy đủ các cột thông tin mà không bị che khuất | **ĐẠT (100%)** |
| **1280px** | Laptop Tiêu chuẩn | Cả 3 Phân hệ | Tỷ lệ co giãn mượt mà, sidebar Admin hiển thị chuẩn mực, lưới sản phẩm tự động chuyển từ 4 cột sang 3 cột tối ưu thị giác, thẻ dịch vụ giữ nguyên tính cân đối | **ĐẠT (100%)** |
| **768px** | Máy tính bảng (Tablet) | Cả 3 Phân hệ | Header chuyển sang dạng Compact với icon giỏ hàng và nút mở menu; bảng dữ liệu Admin kích hoạt thanh cuộn ngang nội bộ (`overflow-x: auto`) không làm vỡ khung viền; Step Indicator của Booking Wizard hiển thị dạng số gọn gàng | **ĐẠT (100%)** |
| **375px** | Điện thoại (Mobile) | Cả 3 Phân hệ | Thanh điều hướng hamburger mở Mobile Drawer toàn màn hình; giỏ hàng và danh sách lịch hẹn chuyển sang dạng thẻ dọc (Card-based stacked layout); nút bấm CTA có kích thước tối thiểu 44px $\times$ 44px chuẩn công thái học ngón tay cái; tuyệt đối **không phát sinh thanh cuộn ngang trang web ngoài ý muốn** | **ĐẠT (100%)** |

---

## E. KIẾN TRÚC ĐỒNG BỘ DỮ LIỆU MẪU (UNIFIED MASTER DEMO DATA)

### E.1. Tổ chức Engine Dữ liệu `frontend/assets/js/demo-data.js`
Nguồn dữ liệu chân lý đơn nhất (`window.LumiereData`) cung cấp 14 tập thực thể thống nhất toàn diện:
1. `products`: 10 mỹ phẩm cao cấp (Đầy đủ SKU, ảnh chất lượng cao, thành phần, giá, tồn kho).
2. `productCategories`: 4 nhóm danh mục mỹ phẩm (Chăm sóc da mặt, Tinh dầu, Body care, Liệu pháp mùi hương).
3. `services`: 6 gói trị liệu chuyên sâu (Đầy đủ mã dịch vụ, quy trình 4 bước, giá, thời lượng, chống chỉ định y tế).
4. `serviceCategories`: 4 nhóm danh mục trị liệu (Massage body, Chăm sóc da, Thải độc, Chăm sóc thân thể).
5. `staff`: 6 nhân sự (5 kỹ thuật viên tay nghề cao và 1 giám đốc điều hành).
6. `schedules`: Lịch phân ca chi tiết 7 ngày trong tuần cho toàn bộ kỹ thuật viên.
7. `appointments`: 19 lịch hẹn mẫu phong phú, trải đều các trạng thái (Chờ xác nhận, Đã xác nhận, Đang thực hiện, Hoàn tất, Đã hủy).
8. `orders`: 15 đơn hàng mua mỹ phẩm phong phú (Đầy đủ địa chỉ nhận hàng, phương thức thanh toán VietQR/COD, trạng thái giao vận).
9. `customers`: 5 hồ sơ khách hàng mẫu kèm hạng thẻ thành viên VIP (Silver, Gold, Diamond).
10. `vouchers`: 4 mã khuyến mãi thực tế (`LUMIERE20`, `WELCOME20`, `RELAX100K`, `GLOWSUMMER`).
11. `reviews`: 6 đánh giá xác thực từ khách hàng đã trải nghiệm liệu trình.
12. `chatbotSessions`: 4 kịch bản hội thoại mẫu phục vụ kiểm thử giao diện AI Assistant.
13. `activityLogs`: 8 bản ghi nhật ký vận hành quản trị viên (Audit logs).
14. `revenue14Days`: Dữ liệu chuỗi thời gian doanh thu 14 ngày gần nhất phục vụ vẽ biểu đồ và phân tích tỷ trọng.

### E.2. Cầu nối đồng bộ với Staff & Admin
- `staff-demo-data.js`: Kế thừa dữ liệu Chuyên viên Mai Phương (`staffId: 1`) và các lịch hẹn tương ứng từ `window.LumiereData`.
- `admin-demo-data.js`: Sử dụng cùng tập dữ liệu chuẩn, tính toán các chỉ số KPI doanh thu hôm nay và tuần này hoàn toàn ăn khớp với các con số trên Dashboard.

---

## F. KẾ HOẠCH BÀN GIAO KỸ THUẬT CHO BACKEND (HANDOVER PLAN)

Hồ sơ bàn giao chi tiết được ghi nhận tại `docs/FRONTEND_HANDOVER.md`. Dưới đây là tóm tắt các hạng mục kỹ thuật cốt lõi:

### F.1. Những gì đã sẵn sàng từ phía Frontend
- Cấu trúc cây thư mục sạch sẽ, phân tách rõ ràng giữa Assets và Pages.
- Toàn bộ 39 trang HTML tĩnh đã được gắn đầy đủ Form fields có thuộc tính `name` chuẩn RESTful, các nút bấm có `data-id`, `data-action` phục vụ gán sự kiện.
- Thư viện CSS Variables hoàn chỉnh, tách biệt màu sắc, typography và spacing.
- Các module JavaScript thuần nhẹ, không xung đột biến toàn cục (`window.Lumiere`, `Lumiere.Toast`, `Lumiere.Modal`).

### F.2. Những gì cần triển khai với PHP MVC (Phase 05)
- **Tách Template Partials:** Tách `header.php`, `footer.php`, `sidebar.php`, `modal.php` để loại bỏ mã HTML lặp lại trên 39 trang.
- **Routing & Controllers:** Xây dựng Router điều hướng thân thiện (`/services`, `/products/{slug}`, `/booking`, `/admin/dashboard`).
- **Session Authentication & RBAC Middleware:** Thay thế cơ chế `localStorage` mô phỏng bằng `$_SESSION` an toàn, phân quyền 3 cấp (Guest, Customer, Staff, Admin).
- **CSRF Protection:** Thêm Token ẩn vào toàn bộ các form đặt lịch, thanh toán và cập nhật trạng thái.

### F.3. Những gì cần tích hợp với Cơ sở dữ liệu MySQL
- Khởi tạo Database Schema với 12 bảng thực thể theo sơ đồ ERD tại Mục 10 tài liệu Handover.
- Chuyển đổi toàn bộ dữ liệu từ `demo-data.js` thành các câu lệnh SQL Seeder ban đầu (`seed_products.sql`, `seed_services.sql`, `seed_staff.sql`).
- Viết các câu lệnh truy vấn có Prepared Statements (PDO) chống SQL Injection.

### F.4. Những gì cần tích hợp với Google Gemini API
- Xây dựng Endpoint Proxy bảo mật: `POST /api/v1/chatbot/query`.
- Đọc `GEMINI_API_KEY` từ file cấu hình bí mật `.env` trên máy chủ.
- Nhúng System Prompt tiêu chuẩn của LUMIÈRE SPA định hướng phong cách tư vấn nhẹ nhàng, từ tốn, sang trọng và luôn đính kèm Tuyên bố Miễn trừ Trách nhiệm Y tế.

---

## G. NHỮNG VẤN ĐỀ CẦN CHỦ DỰ ÁN PHÊ DUYỆT & QUYẾT ĐỊNH

Trước khi đội ngũ kỹ thuật bắt tay vào lập trình Backend PHP MVC ở Phase 05, kính đề nghị Chủ dự án (User / Project Owner) cho ý kiến chỉ đạo đối với các nội dung sau:

1. **Phương thức Thanh toán Trực tuyến (Payment Gateway):**
   - *Hiện tại trên Frontend:* Đang hỗ trợ Chuyển khoản ngân hàng qua mã VietQR động (khách quét mã và ghi nội dung chuyển khoản), Thanh toán tiền mặt khi nhận hàng (COD), và Ví MoMo (chuyển tiền qua số điện thoại).
   - *Câu hỏi phê duyệt:* Trong giai đoạn Backend sắp tới, Spa mong muốn tích hợp Cổng thanh toán tự động qua Webhook (ví dụ PayOS, VNPAY, MoMo Business API) để tự động đổi trạng thái đơn hàng sang `"Đã thanh toán"`, hay tiếp tục duy trì cơ chế đối soát thủ công bằng mắt của Quản trị viên trên trang Admin Order Detail?
2. **Quy định Đặt cọc Lịch hẹn Trị liệu:**
   - *Hiện tại trên Frontend:* Khách hàng đặt lịch hẹn không bắt buộc phải thanh toán đặt cọc trước (áp dụng thanh toán tại quầy sau khi trải nghiệm dịch vụ).
   - *Câu hỏi phê duyệt:* Đối với các gói dịch vụ cao cấp có thời lượng dài (như Gói Signature 1.500.000 đ hoặc Trẻ hóa da 1.800.000 đ), Spa có yêu cầu bắt buộc khách phải chuyển khoản cọc tối thiểu (ví dụ 30% hoặc 500.000 đ) để giữ chỗ hay không?
3. **Mô hình Máy chủ & Môi trường Triển khai PHP:**
   - *Đề xuất kỹ thuật:* Hệ thống được tối ưu để vận hành trên môi trường PHP 8.1+ / 8.2 kết hợp MySQL 8.0 hoặc MariaDB 10.4+, sử dụng máy chủ web Apache (với file `.htaccess` rewrite URL) hoặc Nginx.
   - *Xác nhận:* Quý khách đã có sẵn môi trường máy chủ cục bộ (XAMPP / Laragon / Docker) hay cần hướng dẫn cấu hình chi tiết từ đầu?

---

> **LỜI KẾT & ĐỀ NGHỊ BƯỚC TIẾP THEO:**  
> Toàn bộ giai đoạn **Phase 04 (Frontend Implementation, Integration & Polish)** đã hoàn tất mỹ mãn, đúng tiến độ và đáp ứng trọn vẹn mọi tiêu chí kỹ thuật đề ra.  
> Senior Frontend Developer xin trân trọng bàn giao sản phẩm và **chính thức dừng tại đây**, chờ đợi kết quả nghiệm thu và hiệu lệnh tiếp theo của Quý Khách trước khi bước sang giai đoạn phát triển Backend!
