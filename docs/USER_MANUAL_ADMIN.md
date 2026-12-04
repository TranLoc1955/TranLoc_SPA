# HƯỚNG DẪN SỬ DỤNG DÀNH CHO QUẢN TRỊ VIÊN (ADMIN USER MANUAL)
## HỆ THỐNG QUẢN TRỊ TRUNG TÂM — TranLoc SPA ADMIN PORTAL

**Phân hệ:** Quản trị cấp cao (`/admin/*`)  
**Phiên bản:** 1.0.0 Production Ready  
**Đối tượng áp dụng:** Ban Giám đốc Spa, Quản lý Vận hành, Trưởng bộ phận Kế toán & Quản trị viên Hệ thống  

---

## MỤC LỤC
1. [Đăng nhập Quản trị viên (Admin Login)](#1-đăng-nhập-quản-trị-viên-admin-login)
2. [Tổng quan Bảng điều khiển Quản trị (Admin Dashboard & KPIs)](#2-tổng-quan-bảng-điều-khiển-quản-trị-admin-dashboard--kpis)
3. [Quản lý Sản phẩm chăm sóc da & Mỹ phẩm](#3-quản-lý-sản-phẩm-chăm-sóc-da--mỹ-phẩm)
4. [Quản lý Danh mục sản phẩm](#4-quản-lý-danh-mục-sản-phẩm)
5. [Quản lý Dịch vụ Spa & Liệu trình trị liệu](#5-quản-lý-dịch-vụ-spa--liệu-trình-trị-liệu)
6. [Quản lý Danh mục dịch vụ](#6-quản-lý-danh-mục-dịch-vụ)
7. [Quản lý Nhân sự & Kỹ thuật viên (Employees)](#7-quản-lý-nhân-sự--kỹ-thuật-viên-employees)
8. [Quản lý Ca trực, Lịch làm việc & Phê duyệt nghỉ phép](#8-quản-lý-ca-trực-lịch-làm-việc--phê-duyệt-nghỉ-phép)
9. [Quản lý Đơn hàng & Xử lý vận chuyển](#9-quản-lý-đơn-hàng--xử-lý-vận-chuyển)
10. [Quản lý Giao dịch thanh toán & Đối soát VietQR](#10-quản-lý-giao-dịch-thanh-toán--đối-soát-vietqr)
11. [Quản lý Lịch hẹn & Điều phối Chuyên viên (Reassignment)](#11-quản-lý-lịch-hẹn--điều-phối-chuyên-viên-reassignment)
12. [Quản lý Mã giảm giá (Voucher Engine & Campaigns)](#12-quản-lý-mã-giảm-giá-voucher-engine--campaigns)
13. [Quản lý và Kiểm duyệt Đánh giá (Review Moderation)](#13-quản-lý-và-kiểm-duyệt-đánh-giá-review-moderation)
14. [Quản lý và Gửi thông báo hệ thống (Notifications)](#14-quản-lý-và-gửi-thông-báo-hệ-thống-notifications)
15. [Hệ thống Báo cáo Doanh thu & Hiệu suất kinh doanh (Reports & Analytics)](#15-hệ-thống-báo-cáo-doanh-thu--hiệu-suất-kinh-doanh-reports--analytics)
16. [Theo dõi Hoạt động Hệ thống (Activity Logs & Audit Trail)](#16-theo-dõi-hoạt-động-hệ-thống-activity-logs--audit-trail)
17. [Quy tắc bảo mật vận hành dành cho Quản trị viên](#17-quy-tắc-bảo-mật-vận-hành-dành-cho-quản-trị-viên)

---

### 1. Đăng nhập Quản trị viên (Admin Login)
1. Truy cập: `http://localhost/login` (hoặc `http://localhost` trên Local, `https://your-domain.com/login` trên Production).
2. Nhập thông tin tài khoản Quản trị viên (ví dụ: `admin@lumiere.test` / mật khẩu quản trị).
3. Sau khi xác thực, hệ thống kiểm tra vai trò `admin` và tự động điều hướng vào **Admin Dashboard** (`/admin/dashboard`).
- *Lưu ý:* Phiên đăng nhập Admin được cấu hình giới hạn thời gian hoạt động để ngăn ngừa truy cập trái phép khi rời máy tính.

### 2. Tổng quan Bảng điều khiển Quản trị (Admin Dashboard & KPIs)
Dashboard là trung tâm chỉ huy hoạt động hàng ngày của Spa, cập nhật theo thời gian thực:
- **Doanh thu hôm nay & Doanh thu tháng:** Tổng thu từ cả 2 kênh Bán sản phẩm và Dịch vụ trị liệu.
- **Đơn hàng chờ xử lý:** Cảnh báo các đơn hàng mới cần đóng gói hoặc xác nhận chuyển khoản.
- **Lịch hẹn trong ngày:** Số lượng lịch hẹn cần phục vụ, tỷ lệ lấp đầy phòng trị liệu (Occupancy Rate).
- **Biểu đồ doanh thu 14 ngày gần nhất:** Biểu đồ trực quan so sánh doanh số bán lẻ mỹ phẩm và dịch vụ Spa.
- **Cảnh báo tồn kho thấp (Low Stock Alert):** Danh sách các mặt hàng dưới mức an toàn (< 5 đơn vị) để lên kế hoạch nhập hàng.

### 3. Quản lý Sản phẩm chăm sóc da & Mỹ phẩm
Truy cập: `/admin/products`
- **Thêm sản phẩm mới (`/admin/products/create`):**
  - Điền tên sản phẩm, mã SKU duy nhất (ví dụ: `PRD-013`).
  - Chọn danh mục, nhập giá niêm yết, giá khuyến mãi (nếu có), số lượng tồn kho ban đầu.
  - Tải lên hình ảnh đại diện (hệ thống tự động kiểm tra định dạng JPG/PNG/WEBP, giới hạn 5MB và lưu trữ an toàn).
  - Nhập thành phần chi tiết và hướng dẫn sử dụng.
- **Sửa sản phẩm (`/admin/products/edit/{id}`):** Cập nhật giá bán, bổ sung tồn kho, thay đổi trạng thái (*Kinh doanh / Tạm dừng*).
- **Xóa an toàn (Soft-Delete Guard):** Nếu sản phẩm đã từng phát sinh đơn hàng trong quá khứ, hệ thống sẽ tự động chuyển sang trạng thái *Tạm Dừng Kinh Doanh (inactive)* thay vì xóa cứng, nhằm bảo toàn dữ liệu kế toán và lịch sử giao dịch.

### 4. Quản lý Danh mục sản phẩm
Truy cập: `/admin/categories`
- Thiết lập cây danh mục sản phẩm (ví dụ: *Tinh Dầu Thảo Mộc*, *Kem Dưỡng Chuyên Sâu*, *Mặt Nạ Đất Sét Khoáng*).
- Điều chỉnh thứ tự hiển thị (Display Order) để đưa các danh mục chủ đạo lên vị trí đầu trang.
- Cơ chế bảo vệ: Không cho phép xóa danh mục nếu đang có sản phẩm liên kết bên trong.

### 5. Quản lý Dịch vụ Spa & Liệu trình trị liệu
Truy cập: `/admin/services`
- Quản lý toàn bộ danh mục liệu trình của Spa:
  - Tên liệu trình, danh mục dịch vụ.
  - **Thời lượng (Duration):** Số phút thực hiện (ví dụ: 60p, 75p, 90p).
  - **Giá dịch vụ:** Đơn giá niêm yết tính theo buổi trị liệu.
  - **Thời gian đệm chuẩn (Buffer Time):** Mặc định 15 phút, dùng để dọn dẹp, thay drap, xông tinh dầu và khử trùng phòng.
  - Trạng thái áp dụng (*Hoạt động / Tạm dừng*).

### 6. Quản lý Danh mục dịch vụ
Truy cập: `/admin/service-categories`
- Phân nhóm dịch vụ theo chuyên môn: *Liệu Trình Chăm Sóc Da Mặt*, *Massage Body & Bấm Huyệt Trị Liệu*, *Chăm Sóc Toàn Thân*.
- Quản lý ảnh đại diện và mô tả công dụng của từng nhóm liệu trình.

### 7. Quản lý Nhân sự & Kỹ thuật viên (Employees)
Truy cập: `/admin/employees`
- **Hồ sơ nhân viên:** Họ tên, mã nhân viên (ví dụ: `EMP-001`), email, số điện thoại, chức danh (Chuyên viên da liễu, Kỹ thuật viên massage trị liệu,...).
- **Gán chuyên môn dịch vụ (Skill Matrix):** Tích chọn các dịch vụ cụ thể mà nhân viên đó đã qua đào tạo và có chứng chỉ thực hiện. Thuật toán đặt lịch chỉ cho phép khách hàng đặt chuyên viên có chuyên môn tương ứng.
- **Trạng thái làm việc:** *Đang làm việc (active)*, *Tạm nghỉ việc/Đình chỉ (inactive)*.

### 8. Quản lý Ca trực, Lịch làm việc & Phê duyệt nghỉ phép
Truy cập: `/admin/employees/{id}/schedule` và `/admin/employees/time-off`
- **Thiết lập ca trực tuần (Weekly Roster):** Cài đặt giờ vào ca (Start Time) và giờ tan ca (End Time) từ Thứ Hai đến Chủ Nhật cho từng kỹ thuật viên. Đánh dấu ngày nghỉ cố định trong tuần (`is_working = 0`).
- **Phê duyệt đơn nghỉ phép (Time-Off Approval):** Xem danh sách đơn xin nghỉ phép của nhân viên; thực hiện *Chấp thuận (Approve)* hoặc *Từ chối (Reject)*. Khi đã duyệt nghỉ phép, hệ thống tự động khóa toàn bộ slot giờ của nhân viên đó trong ngày tương ứng, ngăn ngừa khách đặt trùng.

### 9. Quản lý Đơn hàng & Xử lý vận chuyển
Truy cập: `/admin/orders`
- Theo dõi toàn bộ đơn mua mỹ phẩm của khách hàng.
- **Quy trình chuyển trạng thái đơn hàng của Admin:**
  1. `pending`: Đơn mới tạo -> Kiểm tra tồn kho và chuyển sang `confirmed`.
  2. `confirmed` -> `processing`: Chuyển xuống bộ phận kho đóng gói và niêm phong hàng.
  3. `processing` -> `shipping`: Giao kiện hàng cho shipper kèm mã vận đơn.
  4. `shipping` -> `delivered`: Khách hàng đã nhận hàng và thu tiền COD (nếu có).
- **Hủy đơn hàng:** Điền lý do hủy đơn; hệ thống tự động hoàn trả số lượng sản phẩm về kho hàng.

### 10. Quản lý Giao dịch thanh toán & Đối soát VietQR
Truy cập: `/admin/payments`
- Danh sách toàn bộ các giao dịch thanh toán trực tuyến và COD.
- **Đối soát thanh toán Chuyển khoản (VietQR Reconciliation):**
  1. Nhấn xem chi tiết giao dịch VietQR đang ở trạng thái `pending`.
  2. Xem ảnh chụp màn hình biên lai do khách hàng tải lên và mã tham chiếu ngân hàng (Bank Reference).
  3. Đối chiếu số dư tài khoản ngân hàng của Spa.
  4. Nhấn nút **Xác Nhận Thanh Toán (Confirm Payment)** để chuyển trạng thái thanh toán sang `completed` và tự động chuyển đơn hàng sang trạng thái `confirmed`.

### 11. Quản lý Lịch hẹn & Điều phối Chuyên viên (Reassignment)
Truy cập: `/admin/appointments`
- Giao diện cung cấp 2 chế độ xem: **Dạng Bảng (Table View)** và **Dạng Lịch Biểu Trực Quan (Calendar View)**.
- **Xác nhận lịch hẹn mới:** Admin/Lễ tân xem lịch hẹn ở trạng thái `pending`, gọi điện cho khách xác nhận và nhấn **Xác Nhận Lịch Hẹn (Confirm)**.
- **Điều phối / Đổi Chuyên viên (Reassign Therapist):**
  - Trong trường hợp kỹ thuật viên bận đột xuất hoặc có ca nghỉ đột xuất, Admin có thể gán lại lịch hẹn sang cho kỹ thuật viên khác.
  - Hệ thống tự động kiểm tra nghiêm ngặt: Kỹ thuật viên mới phải **đủ chuyên môn** phụ trách toàn bộ dịch vụ trong lịch hẹn và **không bị trùng lịch** trong khung giờ đó.

### 12. Quản lý Mã giảm giá (Voucher Engine & Campaigns)
Truy cập: `/admin/vouchers`
- **Tạo Voucher mới:**
  - Nhập mã Code (ví dụ: `LUMIERE20`, `RELAX100K`).
  - Chọn loại chiết khấu: *Phần trăm (%)* hoặc *Số tiền cố định (VNĐ)*.
  - Giới hạn giảm tối đa (Max Discount Amount) và Giá trị đơn hàng tối thiểu (Min Order Value).
  - Phạm vi áp dụng: *Tất cả (all)*, *Chỉ mỹ phẩm (product)*, *Chỉ dịch vụ Spa (service)*.
  - Ngày bắt đầu, ngày kết thúc và Hạn mức số lượt sử dụng tối đa.
- **Bật/Tắt Voucher:** Nhấn nút Bật/Tắt để tạm dừng chương trình ưu đãi ngay lập tức khi cần thiết.

### 13. Quản lý và Kiểm duyệt Đánh giá (Review Moderation)
Truy cập: `/admin/reviews`
- Xem toàn bộ các đánh giá từ khách hàng gửi về cho sản phẩm và dịch vụ.
- **Kiểm duyệt nội dung:**
  - Nhấn **Phê Duyệt (Approve)** để cho phép đánh giá hiển thị công khai trên website.
  - Nhấn **Từ Chối / Ẩn (Hide/Reject)** đối với các bình luận chứa từ ngữ phản cảm, vi phạm thuần phong mỹ tục hoặc spam quảng cáo.
- **Phản hồi từ Ban Quản lý (Admin Reply):** Quản trị viên nhập lời cảm ơn hoặc phản hồi giải quyết thắc mắc của khách hàng; câu trả lời sẽ hiển thị ngay bên dưới nhận xét của khách.

### 14. Quản lý và Gửi thông báo hệ thống (Notifications)
Truy cập: `/admin/notifications`
- Xem danh sách thông báo gửi cho khách hàng và nhân viên.
- Gửi thông báo broadcast chương trình khuyến mãi hoặc thông báo bảo trì hệ thống trực tiếp đến tài khoản khách hàng.

### 15. Hệ thống Báo cáo Doanh thu & Hiệu suất kinh doanh (Reports & Analytics)
Truy cập: `/admin/reports`
- **Báo cáo Doanh thu (Revenue Report):** Lọc theo khoảng ngày tùy chọn, xuất số liệu tổng thu từ sản phẩm, tổng thu từ dịch vụ, số tiền chiết khấu voucher đã tài trợ và doanh thu ròng.
- **Báo cáo Dịch vụ Hàng đầu (Top Services):** Top các liệu trình được đặt nhiều nhất và mang lại doanh số cao nhất.
- **Báo cáo Hiệu suất Chuyên viên (Staff Performance):** Số lượt phục vụ, tỷ lệ hoàn thành ca trực và điểm đánh giá sao trung bình của từng kỹ thuật viên.

### 16. Theo dõi Hoạt động Hệ thống (Activity Logs & Audit Trail)
Truy cập: `/admin/activity-logs`
- Ghi vết mọi thao tác quan trọng: Đăng nhập Admin, đổi trạng thái đơn hàng, xác nhận thanh toán, điều phối nhân sự, đổi mật khẩu.
- Giúp người quản trị truy vết chính xác ai đã thực hiện thao tác nào vào thời điểm nào (Audit Trail).

### 17. Quy tắc bảo mật vận hành dành cho Quản trị viên
1. **Bảo vệ mật khẩu quản trị:** Mật khẩu Admin phải dài tối thiểu 8 ký tự bao gồm chữ hoa, chữ thường, chữ số và ký tự đặc biệt. Tuyệt đối không đặt mật khẩu dễ đoán (`admin123`, `123456`).
2. **Khóa máy khi rời khỏi vị trí làm việc:** Luôn nhấn **Đăng Xuất** hoặc khóa màn hình máy tính (`Win + L`) khi không có mặt tại bàn làm việc.
3. **Phân định trách nhiệm:** Không chia sẻ tài khoản quản trị cho nhân viên cấp dưới; tạo tài khoản với đúng vai trò `staff` để giới hạn quyền hạn phù hợp.
