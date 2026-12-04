# BÁO CÁO TRIỂN KHAI GIAI ĐOẠN 11 – QUẢN LÝ THANH TOÁN VÀ XÁC NHẬN GIAO DỊCH
**Dự án:** LUMIÈRE SPA – Luxury Wellness & E-Commerce Platform  
**Phân hệ:** Quản Lý Thanh Toán & Đối Soát Giao Dịch (Payment Management & Financial Reconciliation)  
**Kiến trúc:** PHP 8.1+ thuần theo mô hình MVC, MySQL 8+, PDO Prepared Statements, Vanilla JavaScript, CSS Variables.  
**Tài liệu tham chiếu:** `docs/01_REQUIREMENTS.md`, `docs/02_UI_UX_DESIGN.md`, `docs/03_SITEMAP_WIREFRAME.md`, `docs/05_DATABASE_DESIGN.md`, `docs/08_AUTHENTICATION_AUTHORIZATION_REPORT.md`, `docs/09_PRODUCT_CATEGORY_MANAGEMENT_REPORT.md`, `docs/10_PRODUCT_SHOPPING_ORDER_REPORT.md`.

---

## 1. TỔNG QUAN HỆ THỐNG THANH TOÁN (EXECUTIVE SUMMARY)

Giai đoạn 11 tập trung xây dựng hoàn chỉnh phân hệ thanh toán và đối soát giao dịch cho toàn bộ đơn hàng thương mại điện tử của LUMIÈRE SPA. Hệ thống hỗ trợ 2 phương thức thanh toán thực tế phù hợp với mô hình spa & salon cao cấp:
1. **Cash on Delivery (COD) – Thanh toán tiền mặt khi nhận hàng:** Khách hàng thanh toán trực tiếp cho nhân viên giao hàng sau khi kiểm tra kiện hàng. Quản trị viên chỉ xác nhận thanh toán khi shipper đã hoàn tất bàn giao tiền mặt về quầy thu ngân.
2. **Bank Transfer – Chuyển khoản ngân hàng thủ công (VietQR):** Thông tin tài khoản ngân hàng thụ hưởng của Spa được cấu hình tập trung trong `app/config/payment.php` (hoặc thông qua biến môi trường `.env`). Hệ thống tự động tạo mã cú pháp chuyển khoản duy nhất `LUMIERE ORD-YYYYMMDD-XXXXX` và render mã ảnh VietQR chuẩn Napas 247 giúp khách hàng quét mã chuyển tiền nhanh chóng trên mọi ứng dụng ngân hàng.
3. **Cổng thông tin thanh toán Khách hàng (`/account/orders/{id}/payment`):** Khách hàng theo dõi chi tiết số tiền cần thanh toán, sao chép nhanh số tài khoản/cú pháp, và có thể gửi thông báo kèm mã giao dịch ngân hàng hoặc ảnh chụp biên lai chuyển khoản. Toàn bộ thao tác của khách hàng giữ nguyên trạng thái `pending`, không được phép tự chuyển sang `completed`/`paid`.
4. **Phân hệ Quản trị viên đối soát (`/admin/payments` & `/admin/payments/{id}`):** Bảng quản lý giao dịch tập trung với bộ lọc tìm kiếm theo từ khóa, phương thức, trạng thái và khoảng thời gian. Admin thực hiện đối soát giao dịch thực tế trên sao kê ngân hàng và xác nhận giao dịch qua Database Transaction kết hợp kỹ thuật **Pessimistic Locking** (`SELECT ... FOR UPDATE`), đồng bộ tự động trạng thái đơn hàng và ngăn chặn hoàn toàn Race Condition hoặc xác nhận lặp.

---

## 2. CẤU TRÚC TỆP TIN ĐÃ TRIỂN KHAI VÀ CẬP NHẬT

```
WebSpa/
├── .env                                    # Bổ sung cấu hình tài khoản ngân hàng Demo (BANK_NAME, BANK_ACCOUNT_NUMBER,...)
├── .env.example                            # Bổ sung mẫu cấu hình ngân hàng chuẩn cho môi trường mới
├── app/
│   ├── config/
│   │   └── payment.php                     # Cấu hình tập trung thông tin tài khoản ngân hàng & phương thức COD
│   ├── controllers/
│   │   ├── Admin/
│   │   │   └── PaymentController.php       # Controller quản lý danh sách, chi tiết, xác nhận và hủy/hoàn tiền giao dịch Admin
│   │   └── Customer/
│   │       └── PaymentController.php       # Controller hiển thị trang thanh toán và tiếp nhận thông báo chuyển khoản khách hàng
│   ├── helpers/
│   │   └── view_helper.php                 # Bổ sung helper payment_status_badge() và payment_method_label()
│   ├── models/
│   │   └── Payment.php                     # Mở rộng CRUD, truy vấn chi tiết kèm Order/User, phân trang lọc Admin, đối soát
│   ├── services/
│   │   ├── OrderService.php                # Cập nhật quy tắc COD delivered không auto-paid, tự động mark failed khi hủy đơn
│   │   └── PaymentService.php              # Xử lý nghiệp vụ thanh toán (Transaction, FOR UPDATE, VietQR, IDOR, Confirm, Refund)
│   └── views/
│       ├── admin/
│       │   ├── orders/
│       │   │   └── show.php                # Tích hợp badge trạng thái thanh toán và nút liên kết sang trang đối soát
│       │   └── payments/
│       │       ├── index.php               # Bảng quản lý danh sách giao dịch phân trang, lọc đa tiêu chí
│       │       └── show.php                # Chi tiết giao dịch, đối soát ngân hàng, duyệt thanh toán & hoàn tiền
│       ├── customer/
│       │   ├── orders/
│       │   │   ├── show.php                # Bổ sung badge thanh toán và link sang trang thanh toán /payment
│       │   │   └── success.php             # Đồng bộ thông tin ngân hàng từ config và liên kết trang thanh toán
│       │   └── payments/
│       │       └── show.php                # Giao diện thanh toán chi tiết: VietQR, nút sao chép STK, form gửi xác nhận
│       └── layouts/
│           └── admin.php                   # Bổ sung mục điều hướng "Thanh Toán & Đối Soát" vào sidebar menu Admin
├── routes/
│   └── web.php                             # Đăng ký 6 tuyến đường thanh toán Customer & Admin kèm middleware bảo vệ
└── scratch/
    └── test_payment_management.php         # Bộ kịch bản kiểm thử tự động toàn diện 24 test cases (100% Pass)
```

---

## 3. CÁC PHƯƠNG THỨC THANH TOÁN & QUY TRÌNH NGHIỆP VỤ

### 3.1. Phương thức Thanh toán Tiền mặt khi nhận hàng (Cash on Delivery - COD)
- **Quy trình thực tế:**
  1. Khách hàng chọn COD tại trang Checkout `/checkout`.
  2. Hệ thống tạo bản ghi `orders` (`status = 'pending'`, `payment_status = 'unpaid'`) và `payments` (`payment_method = 'COD'`, `payment_status = 'pending'`).
  3. Spa đóng gói và bàn giao hàng cho shipper. Đơn hàng chuyển sang `shipping` rồi `delivered`.
  4. **Quy tắc quan trọng (SRS & Prompt 11):** Khi đơn hàng chuyển sang `delivered`, hệ thống **tuyệt đối KHÔNG tự động chuyển trạng thái thanh toán thành `paid`**. Trạng thái thanh toán vẫn là `pending`/`unpaid` cho đến khi Shipper nộp tiền mặt về quầy thu ngân.
  5. Quản trị viên/Kế toán truy cập chi tiết giao dịch `/admin/payments/{id}` và bấm **Xác Nhận Đã Nhận Đủ Tiền**. Hệ thống chuyển `payments.payment_status = 'completed'` và `orders.payment_status = 'paid'`, lưu lại `confirmed_by` và `confirmed_at`.

### 3.2. Phương thức Chuyển khoản ngân hàng (Bank Transfer / VietQR)
- **Cấu hình tập trung (`app/config/payment.php`):**
  - Thông tin tài khoản được tách biệt hoàn toàn khỏi Views, tải thông qua hàm `config('payment.bank_transfer')`:
    - Tên ngân hàng: `MB Bank (Ngân hàng TMCP Quân Đội)`
    - Mã ngân hàng: `MB`
    - Chi nhánh: `Chi nhánh TP.HCM`
    - Số tài khoản: `0988889999`
    - Chủ tài khoản: `CONG TY TNHH LUMIERE WELLNESS SPA`
    - Tiền tố cú pháp: `LUMIERE`
    - Cờ đánh dấu: `is_demo = true` (Minh bạch dữ liệu học tập/thử nghiệm).
- **Cú pháp chuyển khoản định danh:**
  - Mỗi đơn hàng sinh một cú pháp duy nhất: `LUMIERE {order_code}` (Ví dụ: `LUMIERE ORD-20261109-A1B2C`). Cú pháp ngắn gọn, dễ nhớ, loại bỏ phụ thuộc vào tên người chuyển tiền.
- **Render mã VietQR tiêu chuẩn:**
  - Tích hợp chuẩn VietQR QuickLink tĩnh:  
    `https://img.vietqr.io/image/{bank_code}-{account_number}-compact2.png?amount={amount}&addInfo={syntax}&accountName={holder}`.
  - Khách hàng chỉ cần mở ứng dụng ngân hàng quét mã, toàn bộ số tiền, STK và nội dung chuyển khoản được điền tự động chính xác 100%.

### 3.3. Cổng thông tin thanh toán Khách hàng (`/account/orders/{id}/payment`)
- **Bảo mật phân quyền sở hữu (Chống IDOR):** Chỉ tài khoản khách hàng sở hữu đơn hàng mới có quyền xem thông tin thanh toán. Mọi truy cập trái phép bị từ chối với mã phản hồi 403 Forbidden.
- **Trải nghiệm giao diện cao cấp:**
  - Tích hợp các nút **Sao chép** (Copy) tức thì cho Số tài khoản, Số tiền và Cú pháp chuyển khoản có hiệu ứng thông báo.
  - **Biểu mẫu gửi thông báo chuyển khoản:** Cho phép khách hàng nhập mã giao dịch ngân hàng / 4 số cuối tài khoản gửi tiền (`bank_reference`), ghi chú và tải lên ảnh chụp biên lai chuyển tiền (`proof_image`).
  - **Quy tắc an toàn dữ liệu:** Việc gửi thông báo của khách hàng **không làm thay đổi trạng thái sang `paid`**, mà chỉ lưu trữ chứng từ và giữ trạng thái `pending` để chờ nhân viên kế toán đối soát thực tế.

---

## 4. QUẢN LÝ THANH TOÁN ADMIN & ĐỐI SOÁT TÀI CHÍNH

### 4.1. Danh sách giao dịch Admin (`/admin/payments`)
- Truy cập độc quyền bởi quản trị viên qua `RoleMiddleware('admin')` và `AuthMiddleware`.
- Hỗ trợ phân trang phía Backend (`perPage = 15`).
- Bộ lọc nâng cao:
  - Tìm kiếm theo từ khóa: mã giao dịch (`PAY-...`), mã đơn hàng (`ORD-...`), tên khách hàng, số điện thoại, mã tham chiếu ngân hàng.
  - Lọc theo phương thức thanh toán: Chuyển khoản VietQR (`bank_transfer`) hoặc Tiền mặt COD (`COD`).
  - Lọc theo trạng thái thanh toán: `pending`, `completed`, `failed`, `refunded`.
  - Lọc theo khoảng ngày phát sinh giao dịch (`date_from`, `date_to`).

### 4.2. Quy trình Duyệt thanh toán & Đối soát (`/admin/payments/{id}`)
- Kế toán viên mở chi tiết giao dịch, kiểm tra thông tin khách hàng, số tiền, và mã đối soát / ảnh biên nhận mà khách đã gửi.
- Đối chiếu với bảng sao kê tài khoản ngân hàng hoặc phiếu nộp tiền mặt của shipper.
- **Quy trình xác nhận:**
  1. Mở giao diện và kiểm tra số tiền khớp 100%.
  2. Bấm nút **Xác Nhận Đã Nhận Đủ Tiền**.
  3. Hệ thống mở Database Transaction, khóa dòng dữ liệu bằng `SELECT ... FOR UPDATE` trên cả 2 bảng `payments` và `orders`.
  4. Cập nhật `payments`: `payment_status = 'completed'`, `confirmed_by = {admin_id}`, `confirmed_at = NOW()`, bổ sung ghi chú kế toán.
  5. Đồng bộ `orders`: `payment_status = 'paid'`. Nếu đơn hàng chuyển khoản đang ở trạng thái `pending`, hệ thống tự động đẩy tiến trình đơn sang `confirmed` (Đã xác nhận, sẵn sàng chuẩn bị hàng).
  6. Commit transaction an toàn.

### 4.3. Từ chối thanh toán & Hoàn tiền (Refund)
- **Đánh dấu Thất Bại (`failed`):** Áp dụng cho các giao dịch đang ở trạng thái `pending` nhưng khách hàng không chuyển khoản sau 24h hoặc nhập sai thông tin.
- **Ghi nhận Hoàn Tiền (`refunded`):** Áp dụng cho các giao dịch đã thanh toán thành công (`completed`) nhưng khách yêu cầu hủy đơn hoặc trả hàng. Cập nhật đồng bộ `payments.payment_status = 'refunded'` và `orders.payment_status = 'refunded'` kèm lý do cụ thể.

---

## 5. BẢNG ĐỒNG BỘ TRẠNG THÁI VÀ XỬ LÝ ĐỒNG THỜI

### 5.1. Ma trận quan hệ Trạng thái Đơn hàng & Thanh toán

| Tình huống nghiệp vụ | Trạng thái Đơn hàng (`orders.status`) | Thanh toán Đơn hàng (`orders.payment_status`) | Giao dịch Thanh toán (`payments.payment_status`) |
| :--- | :---: | :---: | :---: |
| Vừa tạo đơn COD | `pending` | `unpaid` | `pending` |
| Vừa tạo đơn VietQR | `pending` | `unpaid` | `pending` |
| Khách gửi báo đã chuyển khoản | `pending` | `unpaid` | `pending` (Lưu `bank_reference`) |
| Admin duyệt thanh toán VietQR | `confirmed` | `paid` | `completed` (Lưu `confirmed_by`, `confirmed_at`) |
| Đơn COD đã giao tới khách | `delivered` | `unpaid` | `pending` (Chờ shipper nộp tiền) |
| Admin duyệt thu tiền mặt COD | `delivered` | `paid` | `completed` |
| Hủy đơn hàng khi chưa thanh toán | `cancelled` | `unpaid` | `failed` (Hoàn kho tự động) |
| Hủy đơn/Hoàn tiền đơn đã thanh toán | `cancelled` | `refunded` | `refunded` (Hoàn kho tự động) |

### 5.2. Kỹ thuật Pessimistic Locking & Chống xác nhận trùng lặp
- Mọi thao tác thay đổi trạng thái thanh toán đều sử dụng `SELECT ... FOR UPDATE`.
- Nếu có 2 Admin cùng mở một giao dịch và bấm xác nhận đồng thời, câu lệnh khóa buộc request thứ 2 phải xếp hàng. Khi request thứ nhất commit, trạng thái đã là `completed`, request thứ 2 sẽ đọc được trạng thái mới và bị từ chối với thông báo thân thiện: *"Giao dịch này đã được xác nhận thanh toán trước đó."*
- Ngăn chặn hoàn toàn tình trạng duplicate record hoặc cộng dồn doanh thu sai lệch.

---

## 6. KẾT QUẢ KIỂM THỬ TỰ ĐỘNG (AUTOMATED TEST SUITE)

Kịch bản kiểm thử tự động tại `scratch/test_payment_management.php` đã chạy qua toàn bộ 24 ca kiểm thử chi tiết. **Tất cả 24/24 ca kiểm thử đều đạt kết quả PASS 100%.**

| Mã Test | Phân nhóm | Mô tả ca kiểm thử | Kết quả | Ghi chú kỹ thuật |
| :--- | :--- | :--- | :---: | :--- |
| **COD-01** | COD Flow | Tạo đơn hàng COD & tạo bản ghi Payment | **PASS** | Ghi nhận đúng `payment_method = 'COD'` |
| **COD-02** | COD Flow | Trạng thái ban đầu của đơn COD | **PASS** | `order = unpaid`, `payment = pending` |
| **COD-03** | COD Flow | Không auto-paid khi đơn COD sang 'delivered' | **PASS** | Tuân thủ nghiêm ngặt quy định Prompt 11 |
| **COD-04** | COD Flow | Admin xác nhận đã thu đủ tiền mặt COD | **PASS** | Chuyển `completed`, `paid`, lưu `confirmed_by` |
| **COD-05** | COD Flow | Chống xác nhận trùng lặp giao dịch COD | **PASS** | Cơ chế Idempotency từ chối giao dịch đã duyệt |
| **BNK-01** | Bank Transfer| Tạo đơn hàng Chuyển khoản ngân hàng | **PASS** | Khởi tạo giao dịch với mã duy nhất `PAY-...` |
| **BNK-02** | Bank Transfer| Cấu hình ngân hàng tập trung | **PASS** | Đọc từ `config/payment.php`, không hardcode view |
| **BNK-03** | Bank Transfer| Sinh cú pháp và link ảnh VietQR | **PASS** | Chuẩn định dạng `LUMIERE ORD-...` và img.vietqr.io |
| **BNK-04** | Bank Transfer| Khách hàng gửi thông báo đã chuyển tiền | **PASS** | Lưu thành công `bank_reference` và ghi chú |
| **BNK-05** | Bank Transfer| Thông báo của khách không auto-paid | **PASS** | Trạng thái bảo toàn là `pending` chờ đối soát |
| **BNK-06** | Bank Transfer| Bảo mật IDOR khi gửi thông báo | **PASS** | Chặn khách hàng thao tác trên đơn hàng người khác |
| **ADM-PAY-01**| Admin Payment| Admin xem danh sách thanh toán | **PASS** | Phân trang Backend và truy vấn đủ trường |
| **ADM-PAY-02**| Admin Payment| Lọc giao dịch theo chuyển khoản | **PASS** | Lọc theo `payment_method = 'bank_transfer'` |
| **ADM-PAY-03**| Admin Payment| Lọc giao dịch chờ thanh toán | **PASS** | Lọc theo `payment_status = 'pending'` |
| **ADM-PAY-04**| Admin Payment| Admin xem chi tiết giao dịch | **PASS** | Lấy đủ thông tin người nhận, đơn hàng, thanh toán |
| **ADM-PAY-05**| Admin Payment| Bắt lỗi số tiền xác nhận không khớp | **PASS** | Từ chối xác nhận nếu lệch số tiền đơn hàng |
| **ADM-PAY-06**| Admin Payment| Admin xác nhận chuyển khoản hợp lệ | **PASS** | Transaction commit, Order auto sang `confirmed` |
| **ADM-PAY-07**| Admin Payment| Admin ghi nhận Hoàn tiền (Refund) | **PASS** | Chuyển `refunded` đồng bộ cả Payment và Order |
| **SEC-01** | Security | Tự động mark 'failed' khi hủy đơn pending | **PASS** | Bảo toàn tính toàn vẹn khi hủy đơn |
| **SEC-02** | Security | Từ chối xác nhận đơn hàng đã bị hủy | **PASS** | Chặn 2 tầng bảo vệ: không pending & đơn cancelled |
| **SEC-03** | Security | Customer truy cập `/admin/payments` | **PASS** | RoleMiddleware chặn 403 Forbidden |
| **SEC-04** | Security | Staff truy cập `/admin/payments` | **PASS** | RoleMiddleware chặn 403 Forbidden |
| **SEC-05** | Security | Bảo vệ CSRF Token trên POST thanh toán | **PASS** | `verify_csrf_token()` từ chối token giả mạo |
| **SEC-06** | Security | Pessimistic Locking (`FOR UPDATE`) | **PASS** | Khóa dòng ngăn chặn Race Condition |

### Kết quả kiểm tra hồi quy các phân hệ trước (Regression Tests):
- **Prompt 07 (Nền tảng PHP MVC Foundation):** 4/4 PASS (100%).
- **Prompt 08 (Xác thực & Phân quyền User):** 15/15 PASS (100%).
- **Prompt 09 (Quản lý Danh mục & Sản phẩm Admin):** 26/26 PASS (100%).
- **Prompt 10 (Mua sắm, Giỏ hàng & Đơn hàng):** 38/38 PASS (100%).

---

## 7. CÁC TÍNH NĂNG NGOÀI PHẠM VI (FUTURE ENHANCEMENTS)

Đúng theo chỉ dẫn tại Section 12 & 14 của Prompt 11, các chức năng sau được xác định là tính năng mở rộng trong tương lai và **không triển khai** trong giai đoạn này:
1. **Cổng thanh toán tự động bên thứ ba:** VNPay, MoMo, ZaloPay, PayPal, Stripe.
2. **Hệ thống tự động lắng nghe Webhook ngân hàng / Scraping sao kê:** Không tích hợp API ngân hàng trực tiếp để tránh phụ thuộc dịch vụ trả phí; sử dụng cơ chế đối soát bán tự động qua mã tham chiếu và xác nhận của kế toán.
3. **Hoàn tiền tự động qua thẻ/ngân hàng:** Chưa tích hợp cổng thanh toán trực tiếp nên việc hoàn tiền thực hiện bằng chuyển khoản ngoài hệ thống và Admin ghi nhận trạng thái `refunded` trên phần mềm.
4. **Tích hợp tự động với các hãng chuyển phát (GHN, GHTK, ViettelPost):** Quản lý đối soát nội bộ trên hệ thống Spa.

---

## 8. HƯỚNG DẪN TRẢI NGHIỆM TRÊN TRÌNH DUYỆT (BROWSER WALKTHROUGH)

Quản trị viên và người kiểm thử có thể thực hiện kiểm nghiệm thực tế theo các bước sau:

### Tài khoản thử nghiệm:
- **Khách hàng (Customer):** `customer@lumiere.test` / Mật khẩu: `MatKhau@123`
- **Quản trị viên (Admin):** `admin@lumiere.test` / Mật khẩu: `Lumiere@2026`

### Kịch bản 1: Khách hàng thanh toán Chuyển khoản VietQR
1. Đăng nhập tài khoản Customer.
2. Vào giỏ hàng, tiến hành Checkout và chọn hình thức **Chuyển khoản ngân hàng (VietQR)**.
3. Sau khi đặt hàng thành công, bấm nút **Xem Trang Chi Tiết & Gửi Xác Nhận Chuyển Khoản** (hoặc truy cập `/account/orders/{id}/payment`).
4. Xem thông tin tài khoản MBBank và mã QR chuyển khoản. Thử bấm các nút **Sao chép** số tài khoản và cú pháp.
5. Tại biểu mẫu bên dưới, nhập mã giao dịch ngân hàng (ví dụ: `FT2411096868`), chọn ảnh biên nhận và bấm **Gửi Xác Nhận Đã Chuyển Tiền**.
6. Kiểm tra giao diện hiển thị thông báo đã gửi thông tin và trạng thái thanh toán vẫn là `Chờ thanh toán` (Chờ Spa đối soát).

### Kịch bản 2: Quản trị viên đối soát & xác nhận giao dịch
1. Đăng nhập tài khoản Admin và vào sidebar chọn **Thanh Toán & Đối Soát** (`/admin/payments`).
2. Tìm kiếm theo mã đơn hoặc lọc trạng thái `Chờ thanh toán`.
3. Nhấp vào mã giao dịch để mở chi tiết `/admin/payments/{id}`.
4. Xem mã đối soát và ảnh biên nhận do khách hàng cung cấp.
5. Tại khung thao tác bên phải, nhập ghi chú đối soát và bấm **Xác Nhận Đã Nhận Đủ Tiền**.
6. Kiểm tra giao dịch chuyển sang `Đã thanh toán (Completed)`, đồng thời đơn hàng liên kết tự động chuyển sang `Đã xác nhận (Confirmed)`.

---

## 9. KẾT LUẬN & TRẠNG THÁI SẴN SÀNG

Giai đoạn 11 (**PROMPT 11 – PAYMENT MANAGEMENT**) đã được triển khai hoàn chỉnh, đạt 100% yêu cầu về mặt nghiệp vụ, bảo mật, tính toàn vẹn dữ liệu kế toán và thẩm mỹ giao diện Luxury Wellness của LUMIÈRE SPA. Hệ thống đã sẵn sàng để tiếp tục giai đoạn tiếp theo theo lộ trình dự án.
