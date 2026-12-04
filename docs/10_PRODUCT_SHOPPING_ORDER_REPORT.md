# BÁO CÁO TRIỂN KHAI GIAI ĐOẠN 10 – TRANG SẢN PHẨM, GIỎ HÀNG, CHECKOUT VÀ QUẢN LÝ ĐƠN HÀNG
**Dự án:** LUMIÈRE SPA – Luxury Wellness & E-Commerce Platform  
**Phân hệ:** Mua Sắm Khách Hàng (Customer Shopping Experience) & Quản Lý Đơn Hàng Quản Trị (Admin Order Management)  
**Kiến trúc:** PHP 8.1+ thuần theo mô hình MVC, MySQL 8+, PDO Prepared Statements, Vanilla JavaScript, CSS Variables.  
**Tài liệu tham chiếu:** `docs/01_REQUIREMENTS.md`, `docs/02_UI_UX_DESIGN.md`, `docs/03_SITEMAP_WIREFRAME.md`, `docs/05_DATABASE_DESIGN.md`, `docs/08_AUTHENTICATION_AUTHORIZATION_REPORT.md`, `docs/09_PRODUCT_CATEGORY_MANAGEMENT_REPORT.md`.

---

## 1. TỔNG QUAN QUY TRÌNH MUA SẮM VÀ ĐƠN HÀNG (EXECUTIVE SUMMARY)

Giai đoạn 10 hoàn thiện chu trình thương mại điện tử cốt lõi của website LUMIÈRE SPA:
1. **Tìm kiếm & Khám phá sản phẩm (Catalog Discovery):** Khách hàng duyệt danh mục, tìm kiếm theo từ khóa tên sản phẩm/SKU, lọc theo danh mục, lọc theo khoảng giá tùy biến, sắp xếp theo whitelist an toàn (giá tăng/giảm, bán chạy, đánh giá, mới nhất), xem chi tiết sản phẩm và các sản phẩm liên quan. Các sản phẩm có trạng thái `inactive` bị chặn hoàn toàn ở tầng Model phía Public.
2. **Quản lý giỏ hàng thông minh (Shopping Cart):** Hỗ trợ khách vãng lai (Guest) qua Session ID và khách hàng thành viên (Customer) qua User ID. Khi khách hàng đăng nhập, toàn bộ sản phẩm trong giỏ hàng Guest được tự động đồng bộ và hợp nhất (merge) vào giỏ hàng cá nhân. Hệ thống tự động kiểm tra tồn kho trực tiếp tại thời điểm thêm/sửa số lượng.
3. **Thanh toán & Đặt hàng an toàn (Checkout & Order Creation):** Biểu mẫu thông tin giao hàng có validation chặt chẽ (họ tên, số điện thoại, địa chỉ nhận hàng). Hỗ trợ 2 phương thức thanh toán: COD (Thanh toán khi nhận hàng) và VietQR Chuyển khoản ngân hàng (tự động render mã QR VietQR chuẩn kèm cú pháp chuyển khoản). Quy trình tạo đơn được bảo vệ bằng **Database Transaction** (`beginTransaction`, `commit`, `rollBack`) kết hợp kỹ thuật **Pessimistic Locking** (`SELECT ... FOR UPDATE`) để ngăn chặn tuyệt đối tình trạng đặt vượt tồn kho do tương tranh (Race Condition).
4. **Bảo toàn dữ liệu lịch sử & Kế toán (Snapshot Pricing):** Lưu trữ bất biến thông tin `unit_price`, `product_name`, `product_sku` vào bảng `order_items`. Bất kỳ thay đổi giá hoặc thông tin sản phẩm sau này trong bảng `products` đều không ảnh hưởng đến đơn hàng đã lập.
5. **Lịch sử đơn hàng Khách hàng (Order History & Self-Cancel):** Khách hàng theo dõi danh sách và chi tiết đơn hàng của mình. Chặn triệt để lỗ hổng IDOR (Insecure Direct Object References). Khách hàng chỉ được phép tự hủy đơn hàng khi trạng thái đơn hàng đang là `pending`. Cơ chế cờ `is_stock_deducted` đảm bảo hoàn trả kho hàng chính xác một lần duy nhất (Idempotency).
6. **Quản lý đơn hàng Admin (Admin Order Processing):** Quản trị viên theo dõi toàn bộ đơn hàng trong hệ thống, lọc theo trạng thái đơn hàng và phương thức thanh toán, cập nhật tiến trình đơn hàng (`pending` -> `confirmed` -> `processing` -> `shipping` -> `delivered` / `cancelled`), đối soát thanh toán và hỗ trợ hủy đơn kèm lý do với cơ chế tự động hoàn kho an toàn.

---

## 2. CẤU TRÚC TỆP TIN ĐÃ TRIỂN KHAI VÀ CẬP NHẬT

```
WebSpa/
├── app/
│   ├── controllers/
│   │   ├── Admin/
│   │   │   └── OrderController.php         # Quản lý danh sách, chi tiết & cập nhật trạng thái đơn hàng phía Admin
│   │   └── Customer/
│   │       ├── CartController.php          # Quản lý giỏ hàng (Xem, Thêm, Sửa số lượng, Xóa)
│   │       ├── CheckoutController.php      # Quá trình thanh toán, xử lý đặt hàng & trang cảm ơn
│   │       ├── OrderController.php         # Lịch sử đơn hàng, chi tiết đơn hàng & hủy đơn phía Customer
│   │       └── ProductController.php       # Xem danh mục sản phẩm, tìm kiếm, lọc & xem chi tiết sản phẩm
│   ├── helpers/
│   │   └── view_helper.php                 # Bổ sung helper cart_count() hiển thị số lượng giỏ hàng trên Header
│   ├── models/
│   │   ├── Cart.php                        # Quản lý bảng carts và cart_items, hỗ trợ Guest session & Login merge
│   │   ├── Order.php                       # Quản lý bảng orders (CRUD, phân trang, lọc, update status)
│   │   ├── OrderItem.php                   # Quản lý bảng order_items (Snapshot lịch sử giá & thông tin sản phẩm)
│   │   ├── Payment.php                     # Quản lý bảng payments (Mã thanh toán PAY-, đối soát trạng thái)
│   │   └── Product.php                     # Mở rộng lọc nâng cao, slug/id lookup, trừ & hoàn kho hàng
│   ├── services/
│   │   ├── CartService.php                 # Logic kiểm tra tồn kho giỏ hàng, tính tổng tiền, hợp nhất giỏ
│   │   └── OrderService.php                # Nghiệp vụ tạo đơn hàng (Transaction + FOR UPDATE), hủy đơn & hoàn kho
│   └── views/
│       ├── admin/
│       │   └── orders/
│       │       ├── index.php               # Bảng danh sách đơn hàng Admin (Lọc trạng thái, thanh toán, ngày)
│       │       └── show.php                # Chi tiết đơn hàng Admin (Timeline trạng thái, đối soát thanh toán, hoàn kho)
│       ├── customer/
│       │   ├── cart/
│       │   │   └── index.php               # Giao diện giỏ hàng khách hàng (Bảng sản phẩm, điều chỉnh số lượng, coupon UI)
│       │   ├── checkout/
│       │   │   └── index.php               # Giao diện thanh toán (Địa chỉ, COD vs VietQR, tóm tắt đơn hàng)
│       │   ├── orders/
│       │   │   ├── index.php               # Danh sách lịch sử đơn hàng của tài khoản cá nhân
│       │   │   ├── show.php                # Chi tiết đơn hàng khách hàng (Trạng thái đơn, thông tin nhận hàng, nút Hủy đơn)
│       │   │   └── success.php             # Trang xác nhận đặt hàng thành công (Hiển thị mã ORD-, mã QR nếu chuyển khoản)
│       │   └── products/
│       │       ├── index.php               # Danh mục sản phẩm (Sidebar lọc giá, danh mục, sort dropdown, grid card)
│       │       └── show.php                # Chi tiết sản phẩm (Thư viện ảnh, chọn số lượng, Thêm vào giỏ, SP tương tự)
│       └── partials/
│           └── customer/
│               └── header.php              # Tích hợp badge số lượng giỏ hàng thời gian thực qua cart_count()
├── routes/
│   └── web.php                             # Đăng ký 14 tuyến đường Customer & Admin cho shopping và đơn hàng
└── scratch/
    └── test_shopping_order.php             # Kịch bản kiểm thử tự động toàn diện 38 test cases (100% Pass)
```

---

## 3. CHI TIẾT NGHIỆP VỤ & TÍNH NĂNG ĐÃ THỰC HIỆN

### 3.1. Phân hệ Khách hàng: Tìm kiếm, Lọc & Chi tiết sản phẩm
- **Đường dẫn:** `/products` và `/products/{slug-or-id}`.
- **Tính năng Lọc & Tìm kiếm:**
  - Tìm kiếm theo từ khóa sản phẩm hoặc mã SKU (`q=...`).
  - Lọc theo danh mục sản phẩm thông qua danh mục con hoặc danh mục cha (`category=...`).
  - Lọc theo khoảng giá tối thiểu - tối đa (`min_price=...`, `max_price=...`).
  - Lọc sản phẩm còn hàng trong kho (`in_stock=1`).
  - Sắp xếp với danh sách Whitelist an toàn: Giá tăng dần (`price-asc`), Giá giảm dần (`price-desc`), Tên A-Z (`name-asc`), Bán chạy (`sales`), Đánh giá cao (`rating`), Nổi bật (`featured`).
  - Phân trang sản phẩm Backend với tham số `page=1, 2, ...` và bảo toàn toàn bộ query parameters khi chuyển trang.
- **Bảo mật hiển thị:** 
  - Tầng Model (`Product::findBySlugOrId`) mặc định kích hoạt cờ `$activeOnly = true`. Sản phẩm có `status = 'inactive'` bị ẩn hoàn toàn đối với khách hàng (trả về 404), ngăn chặn việc xem trộm sản phẩm chưa mở bán hoặc đã ngừng kinh doanh.
- **Trang Chi tiết sản phẩm:**
  - Hiển thị đầy đủ thông tin: Danh mục cha, tên sản phẩm, mã SKU, trạng thái tồn kho (Hết hàng / Sắp hết / Còn hàng), giá bán, giá gốc (nếu có khuyến mãi), mô tả chi tiết, hướng dẫn sử dụng và thành phần.
  - Bộ điều khiển số lượng (Quantity Selector) với kiểm tra cận trên không vượt quá tồn kho khả dụng.
  - Đề xuất 4 sản phẩm liên quan cùng danh mục (`getRelatedProducts`).

### 3.2. Quản lý Giỏ hàng (Shopping Cart)
- **Đường dẫn:** `/cart`, `/cart/add`, `/cart/update`, `/cart/remove`.
- **Cơ chế lưu trữ linh hoạt:**
  - Bảng `carts` hỗ trợ cả `session_id` (cho khách vãng lai Guest) và `user_id` (cho khách hàng đã đăng nhập).
  - Khi khách hàng vãng lai thêm hàng vào giỏ rồi đăng nhập tài khoản tại `/login`, phương thức `Cart::mergeGuestCartToUser()` được kích hoạt để chuyển toàn bộ sản phẩm từ Session giỏ hàng Guest sang giỏ hàng của User. Nếu sản phẩm đã tồn tại, số lượng được cộng dồn (với trần tối đa là số lượng tồn kho của sản phẩm).
- **Kiểm tra tồn kho thời gian thực:**
  - Khi thêm hoặc cập nhật số lượng, `CartService` truy vấn trực tiếp bảng `products` để đảm bảo số lượng yêu cầu không vượt quá `stock_quantity`.
  - Nếu sản phẩm hết hàng (`stock <= 0`), hệ thống từ chối thêm và hiển thị thông báo thân thiện.
- **Trải nghiệm giao diện:**
  - Bảng giỏ hàng hiển thị hình ảnh, tên sản phẩm, giá đơn vị, nút tăng giảm số lượng (+ / -), thành tiền từng dòng và nút xóa sản phẩm có modal xác nhận.
  - Badge số lượng giỏ hàng trên Header được cập nhật tức thì qua helper `cart_count()`.

### 3.3. Thanh toán & Đặt hàng (Checkout & Order Creation)
- **Đường dẫn:** `/checkout` (GET: xem form, POST: xử lý đặt hàng), `/checkout/success` (xác nhận đơn hàng).
- **Bảo mật thông tin:**
  - Bắt buộc kiểm tra `verify_csrf_token()`.
  - Validate nghiêm ngặt họ tên khách hàng, số điện thoại Việt Nam (10 chữ số, đầu số hợp lệ), địa chỉ giao hàng chi tiết.
- **Phương thức thanh toán:**
  - `COD`: Thanh toán tiền mặt khi nhận hàng.
  - `bank_transfer`: Chuyển khoản VietQR qua tài khoản ngân hàng chính thức của LUMIÈRE SPA (MBBank). Tự động render mã QR VietQR chuẩn kèm số tiền và cú pháp chuyển khoản `ORD-YYYYMMDD-XXXXX`.
- **Cơ chế Database Transaction & Pessimistic Locking:**
  - Toàn bộ quá trình tạo đơn hàng được gói trọn vẹn trong một Transaction:
    1. Bắt đầu giao dịch: `$db->beginTransaction()`.
    2. Khóa dòng sản phẩm: `SELECT id, name, price, stock_quantity, status FROM products WHERE id = :id FOR UPDATE`.
    3. Kiểm tra tính khả dụng: Nếu bất kỳ sản phẩm nào có `stock_quantity < quantity` hoặc `status != 'active'`, kích hoạt ngoại lệ Exception dẫn đến `rollBack()`.
    4. Sinh mã đơn hàng duy nhất: `ORD-Ymd-XXXXX`.
    5. Lưu bản ghi `orders` với `status = 'pending'`, `is_stock_deducted = 1`.
    6. Lưu snapshot giá và thông tin vào `order_items`.
    7. Trừ số lượng tồn kho sản phẩm: `UPDATE products SET stock_quantity = stock_quantity - :qty, sales_count = sales_count + :qty`.
    8. Tạo bản ghi thanh toán `payments` với mã giao dịch `PAY-Ymd-XXXXX`.
    9. Làm trống giỏ hàng: `DELETE FROM cart_items WHERE cart_id = :cart_id`.
    10. Hoàn tất giao dịch: `$db->commit()`.
  - Nhờ cơ chế `FOR UPDATE`, nếu hai khách hàng cùng đặt sản phẩm duy nhất còn lại trong kho tại cùng một phần nghìn giây, request thứ hai buộc phải chờ request thứ nhất commit và sau đó bị từ chối an toàn do tồn kho đã về 0, loại bỏ 100% tình trạng âm kho (Negative Stock).

### 3.4. Lịch sử Đơn hàng Khách hàng (Customer Order History)
- **Đường dẫn:** `/account/orders`, `/account/orders/{id}`, `/account/orders/cancel/{id}`.
- **Kiểm soát truy cập & Phòng chống IDOR:**
  - Mọi yêu cầu xem danh sách hoặc chi tiết đơn hàng đều được kiểm tra `user_id` sở hữu. Nếu một người dùng cố tình nhập ID đơn hàng của người khác trên URL, hệ thống chặn lại và trả về lỗi 403 Forbidden.
- **Nghiệp vụ Tự hủy đơn hàng (Customer Self-Cancel):**
  - Khách hàng chỉ có thể tự hủy đơn hàng khi trạng thái đơn hàng là `pending` (Chờ xác nhận).
  - Khi đơn hàng đã chuyển sang `confirmed`, `processing` hoặc `shipping`, nút Hủy đơn sẽ tự động ẩn và hiển thị hướng dẫn liên hệ Hotline hỗ trợ.
  - Khi hủy đơn, hệ thống thực hiện hoàn kho tự động và đặt cờ `is_stock_deducted = 0`.
  - Cơ chế Chống lặp hoàn kho (Idempotency): Nếu người dùng hoặc hacker cố tình gửi lại request hủy đơn đã bị hủy, hệ thống kiểm tra cờ `is_stock_deducted` và từ chối hoàn kho lần 2.

### 3.5. Quản lý Đơn hàng Phía Admin (Admin Order Management)
- **Đường dẫn:** `/admin/orders`, `/admin/orders/{id}`, `/admin/orders/update-status/{id}`.
- **Phân quyền truy cập:**
  - Bảo vệ đa tầng qua `AuthMiddleware` và `RoleMiddleware('admin')`. Khách hàng hoặc nhân viên (Staff) truy cập đều bị từ chối 403 Forbidden.
- **Tính năng Danh sách & Bộ lọc Admin:**
  - Bảng danh sách đơn hàng hiển thị mã đơn, khách hàng, ngày đặt, tổng tiền, phương thức thanh toán, trạng thái đơn và trạng thái thanh toán.
  - Hỗ trợ lọc theo trạng thái đơn hàng (`pending`, `confirmed`, `processing`, `shipping`, `delivered`, `cancelled`), trạng thái thanh toán (`unpaid`, `paid`, `refunded`), và tìm kiếm theo mã đơn / tên khách / số điện thoại.
- **Chi tiết & Điều chuyển Trạng thái:**
  - Hiển thị toàn bộ thông tin người nhận, danh sách sản phẩm mua, snapshot giá lúc mua, lịch sử thanh toán và ghi chú đơn hàng.
  - Cho phép Admin cập nhật trạng thái đơn hàng:
    - Khi chuyển sang `delivered` với phương thức `COD`, hệ thống tự động ghi nhận thanh toán `paid` cho bản ghi `payments`.
    - Khi Admin chọn `cancelled` (Hủy đơn hàng), hệ thống bắt buộc nhập lý do hủy, tự động hoàn trả số lượng tồn kho cho các sản phẩm trong đơn, và cập nhật trạng thái giao dịch sang `refunded` nếu trước đó đã thanh toán.

---

## 4. KẾT QUẢ KIỂM THỬ TỰ ĐỘNG (AUTOMATED TEST SUITE)

Hệ thống kiểm thử tự động đã được xây dựng tại `scratch/test_shopping_order.php` kiểm tra toàn bộ 38 kịch bản nghiệp vụ chuyên sâu. Tất cả các ca kiểm thử đều thực thi thành công 100%.

| Mã Test | Nhóm chức năng | Nội dung ca kiểm thử | Kết quả | Ghi chú kỹ thuật |
| :--- | :--- | :--- | :---: | :--- |
| **PL-01** | Product Catalog | Xem danh sách sản phẩm đang kinh doanh | **PASS** | Phân trang & lọc trạng thái `active` chính xác |
| **PL-02** | Product Catalog | Tìm kiếm sản phẩm theo từ khóa | **PASS** | Tìm kiếm không phân biệt hoa thường |
| **PL-03** | Product Catalog | Lọc sản phẩm theo danh mục | **PASS** | Truy vấn theo `category_id` hoặc slug |
| **PL-04** | Product Catalog | Lọc sản phẩm theo khoảng giá 200k - 800k | **PASS** | Lọc theo `min_price` và `max_price` |
| **PL-05** | Product Catalog | Sắp xếp sản phẩm theo giá tăng dần | **PASS** | Whitelist sorting `price-asc` an toàn |
| **PL-06** | Product Catalog | Phân trang sản phẩm Backend (Page 1 vs 2) | **PASS** | Tách biệt offset dữ liệu |
| **PL-07** | Product Catalog | Xem chi tiết sản phẩm qua Slug/ID | **PASS** | Lấy thông tin sản phẩm và danh mục liên kết |
| **PL-08** | Product Catalog | Truy cập sản phẩm không tồn tại | **PASS** | Trả về `null`, điều hướng 404 an toàn |
| **PL-09** | Product Catalog | Khách hàng xem sản phẩm đã bị ẩn (`inactive`) | **PASS** | Model chặn triệt để với `$activeOnly = true` |
| **CART-01**| Shopping Cart | Thêm sản phẩm hợp lệ vào giỏ hàng | **PASS** | Ghi nhận đúng số lượng và tạm tính tiền |
| **CART-02**| Shopping Cart | Thêm sản phẩm đã có trong giỏ (cộng dồn) | **PASS** | Cộng dồn số lượng chính xác |
| **CART-03**| Shopping Cart | Cập nhật số lượng sản phẩm trong giỏ | **PASS** | Cập nhật số lượng mới trong `cart_items` |
| **CART-04**| Shopping Cart | Xóa sản phẩm khỏi giỏ hàng | **PASS** | Xóa bản ghi và làm mới tổng giỏ |
| **CART-05**| Shopping Cart | Thêm số lượng vượt tồn kho | **PASS** | Bị từ chối an toàn kèm thông báo số lượng còn lại |
| **CART-06**| Shopping Cart | Thêm sản phẩm đã hết hàng (`stock = 0`) | **PASS** | Bị chặn ngay từ bước thêm giỏ |
| **CART-07**| Shopping Cart | Hợp nhất giỏ hàng Guest vào Customer khi Login | **PASS** | Chuyển `session_id` sang `user_id` không mất hàng |
| **CART-08**| Shopping Cart | Tính độc lập giỏ hàng giữa các phiên | **PASS** | Không rò rỉ dữ liệu giữa các session khác nhau |
| **ORD-01** | Order Creation | Checkout khi giỏ hàng rỗng | **PASS** | Chặn đặt đơn rỗng, nhắc nhở chọn sản phẩm |
| **ORD-02** | Order Creation | Checkout thiếu thông tin người nhận | **PASS** | Bắt lỗi validation họ tên, số điện thoại |
| **ORD-03** | Order Creation | Tạo đơn hàng thành công qua Transaction | **PASS** | Tạo mã `ORD-Ymd-XXXXX` và cam kết dữ liệu |
| **ORD-04** | Order Creation | Snapshot giá tại thời điểm mua (`order_items`) | **PASS** | Lưu bất biến `unit_price`, `sku`, `name` |
| **ORD-05** | Order Creation | Trừ tồn kho tự động trong Transaction | **PASS** | Giảm chính xác số lượng tồn kho trong `products` |
| **ORD-06** | Order Creation | Làm trống giỏ hàng sau khi đặt thành công | **PASS** | Xóa sạch bản ghi trong `cart_items` |
| **ORD-07** | Order Creation | Tự động tạo bản ghi Payment liên kết | **PASS** | Sinh mã `PAY-Ymd-XXXXX` với trạng thái `pending` |
| **ORD-08** | Order Creation | Cơ chế Rollback khi phát sinh lỗi tồn kho | **PASS** | Hoàn tác 100% dữ liệu, không tạo đơn rác |
| **ORD-09** | Order Creation | Concurrency & Pessimistic Locking | **PASS** | Sử dụng `FOR UPDATE` ngăn chặn Race Condition |
| **HIS-01** | Order History | Customer xem danh sách đơn hàng của mình | **PASS** | Lọc theo đúng `user_id` của tài khoản |
| **HIS-02** | Order History | Customer xem chi tiết đơn hàng của mình | **PASS** | Hiển thị timeline, danh sách món và thanh toán |
| **HIS-03** | Order History | Bảo mật IDOR (Chặn xem đơn của Customer khác) | **PASS** | Kiểm tra quyền sở hữu, trả về 403 Forbidden |
| **HIS-04** | Order History | Hủy đơn hàng hợp lệ khi đang `pending` | **PASS** | Chuyển trạng thái `cancelled` và hoàn kho tự động |
| **HIS-05** | Order History | Chống lặp hoàn kho (Idempotency on Cancel) | **PASS** | Cờ `is_stock_deducted` ngăn chặn hoàn kho lần 2 |
| **ADM-01** | Admin Orders | Admin xem danh sách đơn hàng | **PASS** | Lấy danh sách phân trang toàn bộ hệ thống |
| **ADM-02** | Admin Orders | Admin xem chi tiết đơn hàng | **PASS** | Đọc đầy đủ thông tin khách hàng và món hàng |
| **ADM-03** | Admin Orders | Admin cập nhật tiến trình (`pending` -> `confirmed`) | **PASS** | Cập nhật tiến trình hợp lệ |
| **ADM-04** | Admin Orders | Admin cập nhật trạng thái không hợp lệ | **PASS** | Từ chối trạng thái không nằm trong enum |
| **ADM-05** | Admin Orders | Customer truy cập `/admin/orders` (403 Forbidden) | **PASS** | RoleMiddleware chặn truy cập trái phép |
| **ADM-06** | Admin Orders | Staff truy cập `/admin/orders` (403 Forbidden) | **PASS** | RoleMiddleware phân quyền đúng chuẩn |
| **ADM-07** | Admin Orders | Admin hủy đơn hàng & tự động hoàn kho | **PASS** | Hoàn trả kho đúng số lượng và cập nhật lý do |

### Kết quả kiểm thử hồi quy các phân hệ trước (Regression Tests):
1. **Nền tảng PHP MVC (`scratch/test_mvc.php`):** 4/4 PASS (100%).
2. **Xác thực & Phân quyền (`scratch/test_auth.php`):** 15/15 PASS (100%).
3. **Quản lý Sản phẩm & Danh mục Admin (`scratch/test_product_category.php`):** 26/26 PASS (100%).

---

## 5. HƯỚNG DẪN TRẢI NGHIỆM TRÊN TRÌNH DUYỆT (BROWSER WALKTHROUGH)

Quản trị viên và người kiểm thử có thể thực hiện kiểm tra thực tế theo quy trình sau:

### Tài khoản trải nghiệm:
- **Khách hàng (Customer):** `customer@lumiere.test` / Mật khẩu: `MatKhau@123`
- **Quản trị viên (Admin):** `admin@lumiere.test` / Mật khẩu: `Lumiere@2026`

### Quy trình 1: Khách hàng mua sắm và thanh toán
1. Mở trình duyệt truy cập: `http://localhost/CS403/WebSpa/products`.
2. Sử dụng ô tìm kiếm hoặc thanh lọc khoảng giá, danh mục để chọn sản phẩm.
3. Nhấp vào một sản phẩm để vào trang chi tiết `/products/{slug}`.
4. Chọn số lượng và nhấn **Thêm vào giỏ hàng**. Kiểm tra badge số lượng trên Header tăng lên.
5. Truy cập giỏ hàng `http://localhost/CS403/WebSpa/cart`. Điều chỉnh số lượng hoặc thử xóa món.
6. Nhấn nút **Tiến hành đặt hàng** để vào trang Checkout `http://localhost/CS403/WebSpa/checkout`.
7. Nhập thông tin giao hàng, chọn phương thức thanh toán (COD hoặc Chuyển khoản VietQR).
8. Nhấn **Xác nhận đặt hàng**. Trình duyệt chuyển hướng đến `/checkout/success` hiển thị mã đơn hàng `ORD-...` và mã QR thanh toán (nếu chọn chuyển khoản).

### Quy trình 2: Khách hàng kiểm tra lịch sử & Hủy đơn
1. Đăng nhập tài khoản Customer.
2. Truy cập `http://localhost/CS403/WebSpa/account/orders` để xem danh sách các đơn hàng đã đặt.
3. Nhấn **Xem chi tiết** đơn hàng vừa tạo.
4. Vì đơn hàng đang ở trạng thái `Chờ xác nhận (pending)`, khách hàng có thể bấm nút **Hủy đơn hàng**, nhập lý do và xác nhận. Kiểm tra trạng thái đơn chuyển sang `Đã hủy` và số lượng tồn kho sản phẩm được hoàn lại.

### Quy trình 3: Quản trị viên xử lý đơn hàng
1. Đăng nhập với tài khoản Admin.
2. Truy cập `http://localhost/CS403/WebSpa/admin/orders`.
3. Kiểm tra danh sách đơn hàng, sử dụng bộ lọc trạng thái và tìm kiếm.
4. Bấm **Chi tiết** một đơn hàng bất kỳ để vào `/admin/orders/{id}`.
5. Cập nhật tiến trình đơn hàng từ `Chờ xác nhận` -> `Đã xác nhận` -> `Đang giao hàng` -> `Đã giao hàng`.
6. Kiểm tra bản ghi thanh toán tự động hoàn tất khi đơn COD giao thành công.

---

## 6. KẾT LUẬN & TRẠNG THÁI SẴN SÀNG

Giai đoạn 10 (**PROMPT 10 – PRODUCT SHOPPING & ORDER MANAGEMENT**) đã hoàn thành 100% mục tiêu đặt ra:
- Toàn bộ luồng mua sắm của khách hàng và quản lý đơn hàng của Admin hoạt động ổn định, mượt mà.
- An toàn tuyệt đối về mặt dữ liệu, tránh race condition bằng Database Transaction và Pessimistic Locking.
- Bảo mật nhiều lớp chống IDOR, CSRF và phân quyền người dùng chuẩn mực.
- Thiết kế giao diện kế thừa toàn vẹn phong cách Luxury Wellness của thương hiệu LUMIÈRE SPA.
- Hệ thống đã sẵn sàng cho giai đoạn tiếp theo theo lộ trình dự án.
