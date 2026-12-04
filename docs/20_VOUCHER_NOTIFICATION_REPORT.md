# BÁO CÁO TRIỂN KHAI PROMPT 20
## QUẢN LÝ MÃ GIẢM GIÁ (VOUCHER) VÀ THÔNG BÁO KHÁCH HÀNG (CUSTOMER NOTIFICATIONS)

**Dự án:** LUMIÈRE SPA – Luxury Wellness & Beauty Care  
**Công nghệ:** PHP 8.1+ thuần (MVC), MySQL 8+ / MariaDB 10.4, PDO, HTML5, CSS3, Vanilla JavaScript, XAMPP  
**Thời gian hoàn thành:** 09/11/2026  
**Trạng thái:** ✅ **HOÀN THÀNH 100% – ĐÃ VƯỢT QUA TOÀN BỘ 32 TEST CASES VÀ 13 BỘ HỒI QUY TOÀN HỆ THỐNG**

---

## 1. TỔNG QUAN TRIỂN KHAI

Prompt 20 hoàn thiện hai trụ cột nghiệp vụ cốt lõi nâng cao trải nghiệm khách hàng và tối ưu hóa doanh số cho LUMIÈRE SPA:
1. **Module Voucher Management (Quản lý mã giảm giá):** Cung cấp công cụ quản trị chiến dịch khuyến mãi cho Quản trị viên (Admin) và trải nghiệm săn ưu đãi, áp dụng mã chiết khấu tức thì cho Khách hàng (Customer) trong quy trình Checkout mỹ phẩm và Đặt lịch Spa.
2. **Module Customer Notifications (Thông báo khách hàng nội bộ):** Xây dựng trung tâm thông báo thời gian thực trong ứng dụng (In-App Notification Center) tự động gửi tin thông báo đến khách hàng khi có biến động về vòng đời đơn hàng, trạng thái thanh toán và tiến độ lịch hẹn dịch vụ Spa.

---

## 2. CHI TIẾT MODULE VOUCHER MANAGEMENT

### 2.1. Cấu Trúc Dữ Liệu & Bảng CSDL
- Bảng `vouchers`:
  - `id`: Định danh khóa chính.
  - `code`: Mã định danh khuyến mãi (Unique, chữ hoa, từ 3-50 ký tự, ví dụ: `LUMIERE20`, `WELCOME20`, `RELAX100K`).
  - `name`: Tên chiến dịch / mô tả ngắn gọn.
  - `discount_type`: Kiểu chiết khấu (`percentage`: phần trăm, `fixed`: số tiền cố định VNĐ).
  - `discount_value`: Giá trị chiết khấu (% từ 1-100 hoặc số tiền VNĐ > 0).
  - `max_discount_amount`: Trần số tiền giảm tối đa (áp dụng cho giảm % để chặn rủi ro thâm hụt biên lợi nhuận trên đơn giá trị lớn).
  - `min_order_value`: Giá trị đơn hàng tối thiểu bắt buộc đạt để được áp dụng mã.
  - `start_date`, `end_date`: Khoảng thời gian hiệu lực của chiến dịch.
  - `usage_limit`: Tổng hạn mức số lượt áp dụng trên toàn hệ thống.
  - `used_count`: Số lượt thực tế đã được khách hàng sử dụng thành công.
  - `per_user_limit`: Số lượt tối đa mà mỗi tài khoản khách hàng được phép áp dụng.
  - `applicable_to`: Phạm vi áp dụng (`all`: toàn bộ, `product`: chỉ sản phẩm, `service`: chỉ dịch vụ Spa).
  - `is_active`: Bật (1) hoặc Tắt (0) mã khuyến mãi.
- Bảng `voucher_usages`:
  - `id`: Khóa chính.
  - `voucher_id`: Khóa ngoại trỏ đến `vouchers.id`.
  - `user_id`: Khóa ngoại trỏ đến `users.id`.
  - `order_id`: Khóa ngoại trỏ đến `orders.id` (nếu dùng cho đơn mỹ phẩm).
  - `appointment_id`: Khóa ngoại trỏ đến `appointments.id` (nếu dùng cho lịch hẹn).
  - `discount_amount`: Số tiền chiết khấu thực tế đã trừ.
  - `used_at`: Thời điểm áp dụng.

### 2.2. Quy Tắc Xác Thực (Validation Rules)
1. **Kiểm tra tồn tại:** Mã voucher phải có trong CSDL (tìm kiếm không phân biệt hoa thường).
2. **Kiểm tra trạng thái kích hoạt:** `is_active == 1`.
3. **Kiểm tra ngày bắt đầu:** `start_date <= NOW()`. Nếu chưa đến hạn, từ chối với mã `NOT_STARTED`.
4. **Kiểm tra ngày kết thúc:** `end_date >= NOW()`. Nếu quá hạn, từ chối với mã `EXPIRED`.
5. **Kiểm tra hạn mức toàn hệ thống:** `used_count < usage_limit`. Nếu bằng hoặc vượt, từ chối với mã `DEPLETED`.
6. **Kiểm tra hạn mức mỗi người dùng:** `COUNT(voucher_usages WHERE voucher_id = :vid AND user_id = :uid) < per_user_limit`. Nếu đạt hạn mức, từ chối với mã `PER_USER_LIMIT_EXCEEDED`.
7. **Kiểm tra phạm vi áp dụng:** `applicable_to == 'all'` hoặc khớp với loại đơn (`product` hoặc `service`).
8. **Kiểm tra đơn tối thiểu:** `subtotal >= min_order_value`. Nếu không đủ, từ chối với mã `MIN_ORDER_NOT_MET`.

### 2.3. Công Thức Tính Toán Chiết Khấu Chính Xác Tại Backend
Hệ thống **tuyệt đối không tin tưởng bất kỳ số tiền giảm giá nào do Frontend client gửi lên**. Mọi phép tính đều được thực thi tại `VoucherService::calculateDiscount`:
- **Giảm theo phần trăm (`percentage`):**
  $$\text{Raw Discount} = \text{subtotal} \times \frac{\text{discount\_value}}{100}$$
  $$\text{Discount Amount} = \min(\text{Raw Discount}, \text{max\_discount\_amount})$$
- **Giảm theo số tiền cố định (`fixed`):**
  $$\text{Discount Amount} = \min(\text{subtotal}, \text{discount\_value})$$

### 2.4. Kiểm Soát Tương Tranh (Concurrency Control) & An Toàn Giao Dịch
1. **Khóa bi quan (Pessimistic Locking):** Trong quá trình tạo đơn `OrderService::createOrder`, dòng voucher được chọn với cú pháp `SELECT * FROM vouchers WHERE UPPER(code) = :code FOR UPDATE` bên trong Transaction của CSDL.
2. **Cập nhật có điều kiện (Conditional Atomic UPDATE):**
   ```sql
   UPDATE vouchers 
   SET used_count = used_count + 1, updated_at = NOW() 
   WHERE id = :id AND used_count < usage_limit
   ```
   Nếu hai khách hàng cùng nhấn xác nhận đơn hàng tại mili-giây cuối cùng khi voucher chỉ còn 1 lượt dùng, chỉ một câu lệnh cập nhật thành công (số dòng ảnh hưởng = 1). Khách hàng thứ hai sẽ nhận thông báo voucher đã hết lượt và Transaction rollback an toàn.
3. **Hoàn trả lượt dùng khi hủy đơn (Rollback on Cancellation):** Khi khách hàng hoặc Admin hủy đơn `OrderService::cancelOrder`, nếu đơn hàng đó có áp dụng voucher:
   - Giảm số lượt đã dùng: `UPDATE vouchers SET used_count = GREATEST(0, used_count - 1) WHERE id = :id`.
   - Xóa bản ghi lịch sử `voucher_usages` tương ứng với `order_id`.
4. **Xóa an toàn (Safe Delete):** Khi Admin nhấn xóa một mã voucher:
   - Nếu mã voucher đã phát sinh bản ghi sử dụng trong `voucher_usages`, hệ thống chặn lệnh `DELETE` vật lý và tự động chuyển sang `is_active = 0` (Ngừng kích hoạt). Điều này bảo toàn vẹn toàn dữ liệu báo cáo doanh thu và đối soát kế toán.
   - Nếu mã voucher chưa từng được dùng, hệ thống xóa vật lý an toàn và ghi nhận `activity_logs`.

---

## 3. CHI TIẾT MODULE CUSTOMER NOTIFICATIONS

### 3.1. Thiết Kế Hệ Thống Thông Báo Nội Bộ (In-App Notification)
- Bảng `notifications`:
  - `user_id`: ID người nhận (Customer).
  - `target_role`: Vai trò nhận (`customer`, `staff`, `admin`).
  - `title`: Tiêu đề thông báo cô đọng, trang nhã.
  - `message`: Nội dung chi tiết diễn giải tình trạng giao dịch.
  - `type`: Phân loại thông báo (`order`, `appointment`, `promo`, `system`).
  - `reference_type`: Loại thực thể liên kết (`order`, `appointment`).
  - `reference_id`: Khóa ngoại tham chiếu đến ID đơn hàng hoặc lịch hẹn.
  - `is_read`: Trạng thái đã đọc (0: chưa đọc, 1: đã đọc).
  - `read_at`: Dấu vết thời gian người dùng mở xem thông báo.
  - `created_at`: Thời điểm phát sinh thông báo.

### 3.2. Ma Trận Kích Hoạt Thông Báo Tự Động (Notification Triggers)
Hệ thống được móc nối (hook) trực tiếp vào các Service xử lý nghiệp vụ:

| Sự Kiện Nghiệp Vụ | Dịch Vụ Kích Hoạt | Tiêu Đề Mẫu | Loại | Liên Kết |
|---|---|---|---|---|
| Tạo đơn hàng mới | `OrderService::createOrder` | Đặt hàng thành công #ORD-... | `order` | `/orders/{id}` |
| Xác nhận đơn hàng | `OrderService::updateOrderStatusByAdmin` | Đơn hàng #ORD-... đã được xác nhận | `order` | `/orders/{id}` |
| Đang đóng gói | `OrderService::updateOrderStatusByAdmin` | Đơn hàng #ORD-... đang được đóng gói | `order` | `/orders/{id}` |
| Đang vận chuyển | `OrderService::updateOrderStatusByAdmin` | Đơn hàng #ORD-... đang được giao | `order` | `/orders/{id}` |
| Giao hàng thành công | `OrderService::updateOrderStatusByAdmin` | Đơn hàng #ORD-... giao thành công | `order` | `/orders/{id}` |
| Hủy đơn hàng | `OrderService::cancelOrder` | Đơn hàng #ORD-... đã bị hủy | `order` | `/orders/{id}` |
| Xác nhận thanh toán | `PaymentService::confirmPayment` | Thanh toán đơn hàng #ORD-... thành công | `order` | `/orders/{id}` |
| Thất bại thanh toán | `PaymentService::cancelOrRefundPayment` | Thanh toán đơn hàng #ORD-... thất bại | `order` | `/orders/{id}` |
| Đặt lịch hẹn mới | `AppointmentBookingService::createAppointment` | Đặt lịch dịch vụ thành công #APT-... | `appointment` | `/appointments/{id}` |
| Xác nhận lịch hẹn | `AppointmentWorkflowService::confirmAppointment` | Lịch hẹn Spa #APT-... đã được xác nhận | `appointment` | `/appointments/{id}` |
| Hoàn thành trị liệu | `AppointmentWorkflowService::completeAppointment` | Liệu trình Spa #APT-... đã hoàn thành | `appointment` | `/appointments/{id}` |
| Hủy lịch hẹn | `AppointmentBookingService::cancelAppointment` | Lịch hẹn Spa #APT-... đã bị hủy | `appointment` | `/appointments/{id}` |

### 3.3. Bảo Mật Chống IDOR (Insecure Direct Object References)
- Mọi thao tác đánh dấu đã đọc (`markAsRead`), đánh dấu tất cả đã đọc (`markAllAsRead`), xóa thông báo (`deleteNotification`) đều kiểm tra nghiêm ngặt `user_id` của phiên đăng nhập (`session_get('user_id')`).
- Người dùng tuyệt đối không thể xem, sửa hoặc xóa thông báo thuộc về khách hàng khác dù biết trước `id` của thông báo.

---

## 4. DANH SÁCH TỆP TRIỂN KHAI & SỬA ĐỔI

### 4.1. Tệp Tạo Mới
1. `app/models/Voucher.php`: Model quản lý bảng `vouchers`, đếm theo bộ lọc, kiểm tra code tồn tại, tăng/giảm used_count an toàn.
2. `app/models/VoucherUsage.php`: Model quản lý bảng `voucher_usages`, ghi nhận lịch sử, đếm theo user, tìm theo đơn hàng/lịch hẹn.
3. `app/services/VoucherService.php`: Service thực thi toàn bộ logic nghiệp vụ voucher, tính chiết khấu, kiểm tra tương tranh, quản trị CRUD Admin.
4. `app/models/Notification.php`: Model quản lý bảng `notifications`, đếm chưa đọc, đánh dấu đã đọc, phân trang theo user.
5. `app/services/NotificationService.php`: Service điều phối thông báo, sinh thông báo theo sự kiện vòng đời đơn hàng, thanh toán, lịch hẹn.
6. `app/controllers/Admin/VoucherController.php`: Controller quản trị voucher phía Admin (`index`, `create`, `store`, `edit`, `update`, `toggle`, `delete`).
7. `app/controllers/Customer/VoucherController.php`: Controller danh mục ưu đãi công khai (`/vouchers`), API thẩm định voucher (`/api/vouchers/validate`), lịch sử voucher cá nhân (`/account/vouchers`).
8. `app/controllers/Customer/NotificationController.php`: Controller trung tâm thông báo (`/account/notifications`), APIs lấy số chưa đọc, 5 tin mới nhất, đánh dấu đã đọc, xóa.
9. `app/views/admin/vouchers/index.php`: Giao diện Admin quản lý danh sách voucher, thẻ thống kê nhanh, bộ lọc tìm kiếm, bảng dữ liệu, nút bật/tắt/sửa/xóa.
10. `app/views/admin/vouchers/create.php`: Giao diện Admin tạo voucher mới với form trực quan, hỗ trợ chọn kiểu % hoặc VNĐ linh hoạt.
11. `app/views/admin/vouchers/edit.php`: Giao diện Admin cập nhật voucher với cảnh báo toàn vẹn nếu voucher đã có lịch sử dùng.
12. `app/views/customer/vouchers/index.php`: Giao diện danh mục ưu đãi công khai phong cách Luxury Spa, hiển thị thẻ voucher và nút "Sao chép mã" với thông báo toast.
13. `app/views/customer/vouchers/history.php`: Giao diện lịch sử sử dụng voucher cá nhân trong trang tài khoản khách hàng.
14. `app/views/customer/notifications/index.php`: Giao diện Trung tâm Thông Báo với tabs phân loại (Tất cả, Chưa đọc, Đã đọc, Đơn hàng, Lịch hẹn, Khuyến mãi), nút đánh dấu tất cả đã đọc, liên kết xem chi tiết giao dịch.
15. `scratch/test_voucher_notification.php`: Kịch bản kiểm thử tự động gồm 32 test cases độc lập.

### 4.2. Tệp Sửa Đổi
1. `routes/web.php`: Đăng ký tuyến đường quản trị voucher Admin, tuyến đường ưu đãi Customer, tuyến đường trung tâm thông báo & các API AJAX.
2. `app/services/OrderService.php`: Bổ sung xử lý voucher trong quy trình `createOrder` (khóa bi quan, kiểm tra điều kiện, ghi nhận chiết khấu, trừ lượt dùng), hoàn trả voucher trong `cancelOrder`, sinh thông báo ở các sự kiện cập nhật đơn.
3. `app/services/PaymentService.php`: Bổ sung kích hoạt thông báo thanh toán `paid` hoặc `failed`.
4. `app/services/AppointmentBookingService.php`: Bổ sung kích hoạt thông báo khi đặt lịch mới và khi hủy lịch.
5. `app/services/AppointmentWorkflowService.php`: Bổ sung kích hoạt thông báo khi xác nhận và hoàn thành trị liệu.
6. `app/controllers/Customer/CheckoutController.php`: Tiếp nhận tham số `voucher_code` từ form thanh toán và chuyển giao cho `OrderService`.
7. `app/views/customer/checkout/index.php`: Tích hợp ô nhập mã voucher, nút "Áp Dụng", AJAX kiểm tra hợp lệ, hiển thị dòng tiền giảm và tự động tính lại tổng thanh toán.
8. `app/views/partials/customer/header.php`: Thêm liên kết "Ưu Đãi" vào Menu chính, tích hợp biểu tượng Chuông Thông Báo với Badge hiển thị số tin chưa đọc.
9. `app/views/partials/customer/drawer.php`: Bổ sung liên kết "Mã Giảm Giá & Ưu Đãi" và "Thông Báo Của Tôi" vào menu trượt di động.
10. `app/views/customer/account.php`: Bổ sung liên kết "Mã Ưu Đãi Của Tôi" và "Thông Báo Của Tôi" vào thanh điều hướng bên trái.
11. `app/helpers/auth_helper.php`: Bổ sung hàm tiện ích `current_user_id()`.
12. `scratch/run_all_tests.php`: Tích hợp `test_voucher_notification.php` vào bộ chạy tổng kiểm thử hồi quy.

---

## 5. DANH SÁCH TUYẾN ĐƯỜNG (ROUTES)

### 5.1. Phía Admin (Role: Admin)
- `GET  /admin/vouchers`: Danh sách mã voucher, bộ lọc tìm kiếm và thống kê.
- `GET  /admin/vouchers/create`: Màn hình tạo voucher mới.
- `POST /admin/vouchers/store`: Lưu voucher mới (CSRF).
- `GET  /admin/vouchers/{id}/edit`: Màn hình chỉnh sửa voucher.
- `POST /admin/vouchers/{id}/update`: Lưu cập nhật voucher (CSRF).
- `POST /admin/vouchers/{id}/toggle`: Bật/tắt trạng thái kích hoạt (CSRF).
- `POST /admin/vouchers/{id}/delete`: Xóa an toàn voucher (CSRF).

### 5.2. Phía Khách Hàng (Customer)
- `GET  /vouchers`: Danh mục các mã ưu đãi đang phát hành công khai.
- `POST /api/vouchers/validate`: API JSON kiểm tra tính hợp lệ và số tiền chiết khấu của voucher.
- `GET  /account/vouchers`: Lịch sử các mã giảm giá khách hàng đã sử dụng (Yêu cầu đăng nhập).
- `GET  /account/notifications`: Trung tâm thông báo cá nhân (Yêu cầu đăng nhập).
- `GET  /api/notifications/unread-count`: API JSON lấy số lượng thông báo chưa đọc.
- `GET  /api/notifications/latest`: API JSON lấy 5 thông báo mới nhất.
- `POST /api/notifications/{id}/read`: Đánh dấu 1 thông báo là đã đọc (CSRF, chống IDOR).
- `POST /api/notifications/read-all`: Đánh dấu toàn bộ thông báo là đã đọc (CSRF).
- `POST /api/notifications/{id}/delete`: Xóa 1 thông báo (CSRF, chống IDOR).

---

## 6. KẾT QUẢ KIỂM THỬ TỰ ĐỘNG

### 6.1. Chi Tiết 32 Test Cases của Module Voucher & Notifications (`scratch/test_voucher_notification.php`)

```text
======================================================================
 KIỂM THỬ TỰ ĐỘNG VOUCHER & NOTIFICATION MANAGEMENT (PROMPT 20)
======================================================================

--- [PHẦN A: VOUCHER CREATION & VALIDATION LOGIC] ---
 [PASS] TC-01: Admin tạo thành công Voucher giảm theo %
        -> Voucher ID: 42
 [PASS] TC-02: Admin tạo thành công Voucher số tiền cố định
        -> Voucher ID: 43
 [PASS] TC-03: Từ chối tạo voucher trùng lặp mã code
        -> Mã voucher này đã tồn tại trên hệ thống. Vui lòng chọn mã khác.
 [PASS] TC-04: Từ chối tạo voucher với % giảm > 100%
        -> Mức giảm giá theo phần trăm không được vượt quá 100%.
 [PASS] TC-05: Voucher chưa đến ngày bắt đầu bị từ chối áp dụng
        -> Chương trình ưu đãi này chưa bắt đầu (Hiệu lực từ: 14/11/2026 15:33).
 [PASS] TC-06: Voucher đã hết hạn bị từ chối áp dụng
        -> Mã giảm giá này đã hết hạn sử dụng vào ngày 08/11/2026.
 [PASS] TC-07: Voucher tạm khóa/tắt (is_active=0) bị từ chối áp dụng
        -> Mã giảm giá này hiện đang tạm dừng áp dụng.
 [PASS] TC-08: Từ chối voucher khi giá trị đơn hàng chưa đạt mức tối thiểu
        -> Đơn hàng chưa đạt giá trị tối thiểu 200.000 đ để áp dụng mã giảm giá này.
 [PASS] TC-09: Tính toán đúng mức trần tối đa (Max Discount Cap)
        -> Giảm giá: 50000 đ (kỳ vọng 50.000 đ)
 [PASS] TC-10: Tính toán đúng mức giảm % khi chưa chạm trần
        -> Giảm giá: 40000 đ (kỳ vọng 40.000 đ)
 [PASS] TC-11: Tính toán đúng mức giảm số tiền cố định
        -> Giảm giá: 100000 đ (kỳ vọng 100.000 đ)
 [PASS] TC-12: Voucher chỉ cho Sản phẩm bị từ chối khi đặt Dịch vụ Spa
        -> Mã giảm giá này chỉ áp dụng cho đơn mua mỹ phẩm.
 [PASS] TC-13: Voucher phạm vi "all" áp dụng thành công cho cả Dịch vụ
        -> Giảm: 50000 đ

--- [PHẦN B: CONCURRENCY, LIMITS & ORDER INTEGRATION] ---
 [PASS] TC-14: Chặn sử dụng khi khách hàng đã hết lượt cho phép (per_user_limit)
        -> Bạn đã sử dụng hết giới hạn (1 lần) cho mã giảm giá này.
 [PASS] TC-15: Khách hàng khác chưa sử dụng vẫn áp dụng voucher bình thường
        -> Khách hàng 2 dùng thành công
 [PASS] TC-16: Voucher chạm hạn mức tối đa (used_count >= usage_limit) bị từ chối
        -> Mã giảm giá này đã hết lượt sử dụng.
 [PASS] TC-17: Kiểm soát tương tranh: Conditional UPDATE chặn tăng used_count quá usage_limit
        -> Chặn race condition thành công
 [PASS] TC-18: Tạo đơn hàng áp dụng Voucher thành công & lưu discount_amount
        -> Đơn #ORD-20261109-0128F, Giảm: 50000.00 đ
 [PASS] TC-19: Hệ thống ghi nhận bản ghi sử dụng vào bảng voucher_usages
        -> Voucher ID: 42
 [PASS] TC-20: Hủy đơn hàng hoàn trả lượt dùng (used_count - 1) & xóa lịch sử voucher_usages
        -> Lượt dùng trước: 1, sau khi hủy: 0
 [PASS] TC-21: Xóa an toàn voucher có lịch sử dùng: Chuyển is_active=0 thay vì xóa vật lý
        -> Mã voucher 'TEST_ONCE' đã có lịch sử giao dịch nên đã được chuyển sang trạng thái Ngừng hoạt động (Inactive) để bảo toàn dữ liệu đối soát.
 [PASS] TC-22: Bật / tắt trạng thái kích hoạt Voucher (toggle active)
        -> Trạng thái mới: Bật

--- [PHẦN C: CUSTOMER NOTIFICATION SYSTEM] ---
 [PASS] TC-23: Tạo thông báo nội bộ cho khách hàng thành công
        -> Notification ID: 18
 [PASS] TC-24: Sự kiện Đơn hàng kích hoạt thông báo tự động (Order confirmed)
        -> Notif ID: 19
 [PASS] TC-25: Sự kiện Thanh toán kích hoạt thông báo tự động (Payment paid)
        -> Notif ID: 20
 [PASS] TC-26: Sự kiện Lịch hẹn Spa kích hoạt thông báo tự động (Appointment completed)
        -> Notif ID: 21
 [PASS] TC-27: Tính toán chính xác số lượng thông báo chưa đọc (Unread Count)
        -> Số thông báo chưa đọc: 12
 [PASS] TC-28: Khách hàng đánh dấu thông báo là đã đọc thành công (is_read=1, read_at)
        -> Đã đọc lúc: 2026-11-09 21:33:01
 [PASS] TC-29: Bảo mật IDOR: Chặn người dùng khác đánh dấu thông báo không thuộc về mình
        -> Thông báo không tồn tại hoặc bạn không có quyền thao tác.
 [PASS] TC-30: Bảo mật IDOR: Chặn người dùng khác xóa thông báo không thuộc về mình
        -> Thông báo không tồn tại hoặc bạn không có quyền xóa.
 [PASS] TC-31: Đánh dấu tất cả thông báo của người dùng là đã đọc (markAllAsRead)
        -> Số chưa đọc sau khi mark all: 0
 [PASS] TC-32: Khách hàng xóa thành công thông báo của chính mình
        -> Xóa thông báo thành công.

======================================================================
 KẾT QUẢ KIỂM THỬ: 32 PASSED / 32 TESTS
 🎉 CHÚC MỪNG! TẤT CẢ TEST CASES PROMPT 20 ĐÃ VƯỢT QUA 100%!
======================================================================
```

### 6.2. Kết Quả Kiểm Thử Hồi Quy Toàn Hệ Thống (`scratch/run_all_tests.php`)

```text
======================================================================
 TỔNG HỢP KIỂM THỬ HỆ THỐNG LUMIÈRE SPA (PROMPTS 08 - 20)
======================================================================
test_auth.php                        | PASS   |  15 PASS |  0 FAIL
test_product_category.php            | PASS   |  26 PASS |  0 FAIL
test_shopping_order.php              | PASS   |  38 PASS |  0 FAIL
test_payment_management.php          | PASS   |  24 PASS |  0 FAIL
test_service_management.php          | PASS   |  25 PASS |  0 FAIL
test_employee_schedule.php           | PASS   |  26 PASS |  0 FAIL
test_appointment_booking.php         | PASS   |  27 PASS |  0 FAIL
test_staff_dashboard_workflow.php    | PASS   |  22 PASS |  0 FAIL
test_admin_dashboard_reports.php     | PASS   |  26 PASS |  0 FAIL
test_gemini_chatbot.php              | PASS   |  26 PASS |  0 FAIL
test_ai_database_integration.php     | PASS   |  22 PASS |  0 FAIL
test_review_management.php           | PASS   |  30 PASS |  0 FAIL
test_voucher_notification.php        | PASS   |  32 PASS |  0 FAIL
======================================================================
 -> 100% TẤT CẢ MODULES ĐÃ VƯỢT QUA KIỂM THỬ HỆ THỐNG!
```

---

## 7. HƯỚNG DẪN NGHIỆM THU NGƯỜI DÙNG

1. **Khám phá và nhận mã ưu đãi:**
   - Truy cập `http://localhost/WebSpa/vouchers` để xem các mã voucher công khai (ví dụ: `LUMIERE20`, `WELCOME20`).
   - Nhấn "Sao chép" để chép mã vào bộ nhớ tạm.
2. **Áp dụng tại màn hình Thanh toán:**
   - Thêm sản phẩm vào giỏ hàng và chuyển đến `http://localhost/WebSpa/checkout`.
   - Dán mã `LUMIERE20` vào ô "Mã Giảm Giá / Voucher Ưu Đãi" và nhấn "Áp Dụng".
   - Hệ thống gọi AJAX xác thực và hiển thị dòng giảm giá màu xanh cùng tổng tiền được tính lại tức thì.
3. **Theo dõi thông báo thời gian thực:**
   - Sau khi đặt hàng, chuông thông báo trên Header sẽ hiển thị huy hiệu đỏ đếm số tin mới.
   - Nhấp vào biểu tượng chuông hoặc truy cập `http://localhost/WebSpa/account/notifications` để xem thông báo đơn hàng và bấm "Xem chi tiết giao dịch".
4. **Kiểm tra lịch sử ưu đãi cá nhân:**
   - Truy cập `http://localhost/WebSpa/account/vouchers` để xem danh sách các mã đã áp dụng và số tiền đã tiết kiệm.
5. **Quản trị phía Admin:**
   - Đăng nhập tài khoản `admin@lumiere.test` / `Password@123`.
   - Truy cập menu "Mã Giảm Giá" tại `http://localhost/WebSpa/admin/vouchers`.
   - Tạo mã mới, bật/tắt kích hoạt, thử nghiệm xóa mã đã có lịch sử đơn hàng để kiểm tra tính năng chuyển an toàn sang Inactive.
