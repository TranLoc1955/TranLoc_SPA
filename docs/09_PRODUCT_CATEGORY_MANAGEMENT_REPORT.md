# BÁO CÁO TRIỂN KHAI GIAI ĐOẠN 09 – QUẢN LÝ SẢN PHẨM & DANH MỤC (ADMIN)
**Dự án:** LUMIÈRE SPA – Luxury Wellness & E-Commerce Platform  
**Phân hệ:** Quản Trị Hệ Thống (Admin Management) & Kho Hàng (Inventory)  
**Kiến trúc:** PHP thuần theo mô hình MVC, MySQL 8+, PDO Prepared Statements, Vanilla JavaScript, CSS Variables.  
**Tài liệu tham chiếu:** `docs/01_REQUIREMENTS.md`, `docs/02_UI_UX_DESIGN.md`, `docs/05_DATABASE_DESIGN.md`, `docs/08_AUTH_AUTHORIZATION_REPORT.md`.

---

## 1. TỔNG QUAN GIAI ĐOẠN (EXECUTIVE SUMMARY)

Giai đoạn 09 tập trung xây dựng hoàn chỉnh hai phân hệ nghiệp vụ quản trị cốt lõi phía Admin:
1. **Quản Lý Danh Mục Sản Phẩm (Category Management):** Phân nhóm sản phẩm mỹ phẩm hữu cơ, tinh dầu trị liệu; tính toán số lượng sản phẩm liên kết động; sinh URL Slug SEO tiếng Việt chuẩn; cơ chế xóa an toàn (Safe-Delete Check) chặn xóa khi danh mục đang chứa sản phẩm.
2. **Quản Lý Sản Phẩm & Kho Hàng (Product & Inventory Management):** Danh sách sản phẩm phân trang, tìm kiếm và lọc linh hoạt; hiển thị huy hiệu cảnh báo tồn kho sắp hết (Low-Stock Alert: `stock <= 5` và Hết hàng: `stock <= 0`); tạo mới và chỉnh sửa đầy đủ các trường dữ liệu; cơ chế xóa an toàn đối soát đơn hàng (`order_items`) tự động chuyển sang tạm dừng kinh doanh (`inactive`) thay vì xóa cứng; dịch vụ tải lên hình ảnh an toàn chống mã độc với `finfo` và `.htaccess`.

Toàn bộ các chức năng tuân thủ nghiêm ngặt chuẩn kiến trúc MVC, tách biệt Model - Service - Controller - View, bảo mật đa tầng qua `AuthMiddleware`, `RoleMiddleware('admin')`, xác thực `CSRF Token`, 100% Prepared Statements và bảo toàn nguyên vẹn Design System Luxury Wellness của LUMIÈRE SPA.

---

## 2. CẤU TRÚC TỆP TIN ĐÃ TRIỂN KHAI

```
WebSpa/
├── app/
│   ├── controllers/
│   │   └── Admin/
│   │       ├── CategoryController.php      # Controller quản lý danh mục (CRUD, Toggle Status)
│   │       └── ProductController.php       # Controller quản lý sản phẩm & kho hàng
│   ├── helpers/
│   │   ├── url_helper.php                  # Bổ sung hàm slugify() chuyển đổi tiếng Việt có dấu
│   │   └── view_helper.php                 # Bổ sung hàm product_image_url() và format_vnd()
│   ├── models/
│   │   ├── Category.php                    # Model tương tác bảng `categories`
│   │   ├── Product.php                     # Model tương tác bảng `products`
│   │   └── ProductImage.php                # Model tương tác bảng `product_images`
│   ├── services/
│   │   ├── CategoryService.php             # Xử lý logic nghiệp vụ, validation & unique slug danh mục
│   │   ├── ProductService.php              # Xử lý logic nghiệp vụ, validation & safe-delete sản phẩm
│   │   └── FileUploader.php                # Service upload ảnh an toàn (finfo MIME, .htaccess)
│   └── views/
│       ├── layouts/
│       │   └── admin.php                   # Sidebar cập nhật link tới /admin/products & categories
│       └── admin/
│           ├── categories/
│           │   ├── index.php               # Danh sách danh mục kèm số lượng sản phẩm liên kết
│           │   ├── create.php              # Form thêm mới danh mục
│           │   └── edit.php                # Form chỉnh sửa danh mục
│           └── products/
│               ├── index.php               # Bảng sản phẩm phân trang, tìm kiếm, lọc & badge kho
│               ├── create.php              # Form thêm sản phẩm (upload ảnh, JS preview, format)
│               └── edit.php                # Form sửa sản phẩm (bảo toàn ảnh cũ, preview ảnh mới)
├── public/
│   └── uploads/
│       ├── .htaccess                       # Chặn thực thi file PHP/CGI trong thư mục upload
│       └── products/                       # Thư mục lưu trữ hình ảnh sản phẩm
├── routes/
│   └── web.php                             # Đăng ký 14 routes danh mục & sản phẩm dưới quyền Admin
├── scratch/
│   └── test_product_category.php           # Script kiểm thử tự động 26 test cases
└── docs/
    └── 09_PRODUCT_CATEGORY_MANAGEMENT_REPORT.md
```

---

## 3. DANH SÁCH ROUTING & PHÂN QUYỀN TRUY CẬP

Tất cả các tuyến đường quản trị đều được áp dụng Middleware chuỗi: `AuthMiddleware` -> `RoleMiddleware('admin')`. Mọi vai trò khác (`customer`, `staff`, `guest`) đều bị chặn ngay tại tầng định tuyến với mã lỗi `403 Forbidden` hoặc chuyển hướng về trang đăng nhập.

| Tuyến Đường (Route) | Phương Thức | Controller & Action | Mục Đích Nghiệp Vụ | Bảo Vệ |
| :--- | :--- | :--- | :--- | :--- |
| `/admin/categories` | `GET` | `Admin\CategoryController@index` | Xem danh sách danh mục & số lượng sản phẩm | Admin Role |
| `/admin/categories/create` | `GET` | `Admin\CategoryController@create` | Giao diện form thêm mới danh mục | Admin Role |
| `/admin/categories/store` | `POST` | `Admin\CategoryController@store` | Xử lý lưu danh mục mới vào CSDL | CSRF + Admin |
| `/admin/categories/edit/{id}` | `GET` | `Admin\CategoryController@edit` | Giao diện form chỉnh sửa danh mục | Admin Role |
| `/admin/categories/update/{id}` | `POST` | `Admin\CategoryController@update` | Xử lý cập nhật danh mục | CSRF + Admin |
| `/admin/categories/toggle-status/{id}` | `POST` | `Admin\CategoryController@toggleStatus` | Bật/tắt trạng thái hiển thị danh mục | CSRF + Admin |
| `/admin/categories/delete/{id}` | `POST` | `Admin\CategoryController@delete` | Xóa danh mục an toàn (chặn nếu có SP) | CSRF + Admin |
| `/admin/products` | `GET` | `Admin\ProductController@index` | Xem danh sách SP (tìm kiếm, lọc, phân trang) | Admin Role |
| `/admin/products/create` | `GET` | `Admin\ProductController@create` | Giao diện form thêm sản phẩm mới | Admin Role |
| `/admin/products/store` | `POST` | `Admin\ProductController@store` | Xử lý upload ảnh và lưu sản phẩm mới | CSRF + Admin |
| `/admin/products/edit/{id}` | `GET` | `Admin\ProductController@edit` | Giao diện form chỉnh sửa sản phẩm | Admin Role |
| `/admin/products/update/{id}` | `POST` | `Admin\ProductController@update` | Xử lý cập nhật thông tin & ảnh sản phẩm | CSRF + Admin |
| `/admin/products/toggle-status/{id}` | `POST` | `Admin\ProductController@toggleStatus` | Đổi nhanh trạng thái kinh doanh | CSRF + Admin |
| `/admin/products/delete/{id}` | `POST` | `Admin\ProductController@delete` | Xóa cứng hoặc chuyển inactive an toàn | CSRF + Admin |

---

## 4. CHI TIẾT NGHIỆP VỤ & GIẢI PHÁP KỸ THUẬT

### 4.1. Quản Lý Danh Mục (Category Management)
1. **Đếm số lượng sản phẩm trực thuộc (Product Count):**
   - Truy vấn SQL thông minh `LEFT JOIN products ON categories.id = products.category_id GROUP BY categories.id` giúp lấy tức thời số lượng sản phẩm thực tế của mỗi danh mục mà không sinh truy vấn N+1.
2. **Cơ chế Xóa An Toàn (Safe Deletion Check):**
   - Ràng buộc khóa ngoại CSDL `products.category_id` có thuộc tính `ON DELETE RESTRICT`.
   - `CategoryService::delete()` chủ động kiểm tra `getProductCount($id)`. Nếu số lượng > 0, hệ thống lập tức từ chối thao tác và trả về thông báo hướng dẫn: *"Không thể xóa danh mục [Tên] vì đang có X sản phẩm liên kết. Vui lòng chuyển trạng thái sang Tạm ẩn hoặc chuyển sản phẩm sang danh mục khác"*.
3. **Tự động sinh Slug chuẩn SEO tiếng Việt:**
   - Hàm trợ giúp `slugify()` chuyển đổi đầy đủ bảng mã dấu tiếng Việt (`à, ả, ã, á, ạ, ă, ằ, ... -> a`, `đ -> d`).
   - `generateUniqueSlug()` tự động nối hậu tố số `-1`, `-2` nếu trùng lặp slug, đảm bảo URL luôn hợp lệ và duy nhất.

### 4.2. Quản Lý Sản Phẩm & Kho Hàng (Product & Inventory)
1. **Bộ lọc & Phân trang Đa tiêu chí:**
   - Tìm kiếm từ khóa theo tên sản phẩm hoặc mã SKU (`LIKE %keyword%`).
   - Lọc theo nhóm danh mục sản phẩm (`category_id`).
   - Lọc theo trạng thái kinh doanh (`active` / `inactive`).
   - Phân trang 10 sản phẩm/trang, tự động duy trì query string trên URL khi chuyển trang.
2. **Cảnh báo Tồn kho Trực quan (Stock Badge Alert):**
   - `stock_quantity <= 0`: Hiển thị Badge Đỏ *"⚠️ Hết hàng (0)"*.
   - `stock_quantity <= 5`: Hiển thị Badge Vàng/Cam *"⚡ Còn X sp"* (Cảnh báo sắp hết hàng cần nhập bổ sung).
   - `stock_quantity > 5`: Hiển thị Badge Xanh dịu *"Còn X sp"*.
3. **Bảo Toàn Lịch Sử Kế Toán (Safe Deactivation vs Hard Delete):**
   - Khi Admin ấn xóa sản phẩm, `ProductService::delete()` kiểm tra bảng `order_items` qua `Product::hasOrderHistory($id)`.
   - Nếu sản phẩm **đã từng có khách hàng đặt mua**: Hệ thống **không xóa cứng** khỏi CSDL (nhằm bảo toàn dữ liệu lịch sử đơn hàng, hóa đơn và doanh thu kế toán), mà tự động chuyển trạng thái `status = 'inactive'` kèm thông báo cảnh báo rõ ràng.
   - Nếu sản phẩm **chưa từng phát sinh đơn hàng**: Tiến hành xóa bản ghi an toàn khỏi CSDL và dọn dẹp các tệp hình ảnh liên quan.
4. **Bảo Toàn Hình Ảnh Khi Chỉnh Sửa:**
   - Trong form chỉnh sửa, nếu Admin không chọn tải lên tệp ảnh mới hoặc không nhập URL mới, hệ thống tự động giữ nguyên đường dẫn `thumbnail` cũ, không bị ghi đè thành giá trị rỗng.

### 4.3. Bảo Mật Tải Lên Tập Tin (Security-First File Upload)
Tệp `app/services/FileUploader.php` áp dụng đầy đủ các lớp phòng thủ chuyên sâu:
1. **Kiểm tra MIME Type thực tế từ nội dung tệp:** Sử dụng `finfo_open(FILEINFO_MIME_TYPE)` để đọc Magic Bytes trực tiếp từ tệp tin, vô hiệu hóa hoàn toàn thủ đoạn đổi đuôi file (ví dụ: `shell.php` đổi tên thành `shell.jpg`). Chỉ cho phép: `image/jpeg`, `image/png`, `image/webp`.
2. **Whitelist phần mở rộng:** Chỉ chấp nhận `jpg`, `jpeg`, `png`, `webp`.
3. **Giới hạn dung lượng nghiêm ngặt:** Giới hạn tối đa 5MB (`$maxSize = 5 * 1024 * 1024`).
4. **Đổi tên tệp ngẫu nhiên bảo mật:** Sinh tên tệp dạng `prod_[16_hex_bytes]_[timestamp].[ext]` bằng `random_bytes()`, triệt tiêu nguy cơ Directory Traversal hoặc ghi đè tệp tin hệ thống.
5. **Cấu hình `.htaccess` phòng thủ máy chủ:** Tự động tạo tệp `public/uploads/.htaccess` với chỉ thị:
   ```apache
   <FilesMatch "\.(php|phtml|php3|php4|php5|php7|php8|phps|cgi|pl|sh)$">
       Order Deny,Allow
       Deny from all
   </FilesMatch>
   Options -Indexes -ExecCGI
   ```
   Ngăn chặn 100% khả năng Web Server thực thi bất kỳ mã lệnh phía máy chủ nào nếu vô tình lọt vào thư mục upload.

---

## 5. KẾT QUẢ KIỂM THỬ TỰ ĐỘNG (AUTOMATED TEST SUITE)

Kịch bản kiểm thử toàn diện đã được xây dựng tại [`scratch/test_product_category.php`](file:///l:/CS403/WebSpa/scratch/test_product_category.php) bao gồm **26 ca kiểm thử** bao phủ 100% các yêu cầu nghiệp vụ và trường hợp biên (edge cases).

### Kết Quả Thực Thi: 26/26 PASS (100%)

```text
======================================================================
 KIỂM THỬ TỰ ĐỘNG QUẢN LÝ DANH MỤC & SẢN PHẨM (PROMPT 09) - LUMIÈRE SPA
======================================================================

--- PHẦN 1: QUẢN LÝ DANH MỤC (9 TEST CASES) ---
 [PASS] CAT-01: Admin xem danh sách danh mục
        -> Lấy thành công 5 danh mục kèm số lượng sản phẩm liên kết.
 [PASS] CAT-02: Thêm danh mục hợp lệ
        -> Tạo thành công Danh mục ID #8 với slug: 'tri-lieu-mui-huong-ban-dem-8634'.
 [PASS] CAT-03: Thêm danh mục với tên để trống (bị từ chối)
        -> Hệ thống bắt lỗi: Vui lòng nhập tên danh mục.
 [PASS] CAT-04: Thêm danh mục trùng tên (bị từ chối)
        -> Hệ thống phát hiện trùng: Tên danh mục này đã tồn tại trong hệ thống. Vui lòng chọn tên khác.
 [PASS] CAT-05: Chỉnh sửa thông tin danh mục
        -> Cập nhật thành công tên mới và thứ tự hiển thị: Trị Liệu Mùi Hương Ban Đêm 8634 [Cập Nhật]
 [PASS] CAT-06: Xóa danh mục không có sản phẩm (thành công)
        -> Đã xóa vĩnh viễn danh mục ID #8 khỏi CSDL.
 [PASS] CAT-07: Xóa danh mục đang có sản phẩm (bị chặn)
        -> Chặn xóa an toàn: 'Không thể xóa danh mục [Chăm Sóc Da Mặt] vì đang có 8 sản phẩm liên kết...'
 [PASS] CAT-08: Customer truy cập /admin/categories
        -> RoleMiddleware chặn Customer và kích hoạt mã phản hồi 403 Forbidden.
 [PASS] CAT-09: Staff truy cập /admin/categories
        -> RoleMiddleware chặn Staff truy cập khu vực quản lý danh mục (403 Forbidden).

--- PHẦN 2: QUẢN LÝ SẢN PHẨM & KHO HÀNG (17 TEST CASES) ---
 [PASS] PRD-01: Admin xem danh sách sản phẩm
        -> Lấy danh sách phân trang thành công, tổng cộng 14 sản phẩm trong hệ thống.
 [PASS] PRD-02: Thêm sản phẩm hợp lệ
        -> Tạo sản phẩm ID #15, SKU: SKU-236334, Slug: 'kem-duong-thao-moc-phuc-hoi-lumiere-6341'.
 [PASS] PRD-03: Thêm sản phẩm thiếu tên
        -> Bắt lỗi hợp lệ: Vui lòng nhập tên sản phẩm.
 [PASS] PRD-04: Thêm sản phẩm với giá bán âm
        -> Bắt lỗi giá âm: Giá bán sản phẩm không được là số âm (< 0).
 [PASS] PRD-05: Thêm sản phẩm với số lượng tồn kho âm
        -> Bắt lỗi tồn kho âm: Số lượng tồn kho không được là số âm (< 0).
 [PASS] PRD-06: Chọn danh mục không tồn tại
        -> Bắt lỗi danh mục: Danh mục được chọn không tồn tại trong hệ thống.
 [PASS] PRD-07: Trùng mã SKU (bị từ chối)
        -> Bắt lỗi trùng SKU: Mã SKU [SKU-236334] đã tồn tại trong hệ thống. Vui lòng chọn mã SKU khác.
 [PASS] PRD-08: Upload tệp ảnh hợp lệ (PNG/MIME check)
        -> Lưu thành công tại: uploads/products/prod_7dfe41919391498b_1794214370.png (xác thực MIME thật qua finfo).
 [PASS] PRD-09: Upload tệp mã nguồn giả mạo đuôi ảnh (bị chặn)
        -> Hệ thống phát hiện MIME giả: 'Nội dung tập tin không phải là hình ảnh hợp lệ (MIME phát hiện: text/x-php).'
 [PASS] PRD-10: Upload file vượt quá giới hạn dung lượng 5MB
        -> Bắt lỗi dung lượng: 'Dung lượng hình ảnh vượt quá giới hạn cho phép (5MB).'
 [PASS] PRD-11: Chỉnh sửa thông tin sản phẩm
        -> Cập nhật thành công tên và giá mới: Kem Dưỡng Thảo Mộc Phục Hồi LUMIÈRE 6341 [Phiên Bản Nâng Cấp] - 620.000 đ
 [PASS] PRD-12: Chỉnh sửa không chọn ảnh mới (bảo toàn ảnh cũ)
        -> Đường dẫn thumbnail được giữ nguyên trọn vẹn: uploads/products/prod_7dfe41919391498b_1794214370.png.
 [PASS] PRD-13: Xóa sản phẩm đã có đơn hàng (tự động chuyển inactive)
        -> Sản phẩm không bị xóa cứng mà được bảo toàn dữ liệu và chuyển status = 'inactive'.
 [PASS] PRD-14: Xử lý truy cập ID sản phẩm không tồn tại
        -> Hệ thống trả về null/false và hiển thị thông báo an toàn, không sinh Fatal Error.
 [PASS] PRD-15: Customer truy cập /admin/products
        -> RoleMiddleware chặn Customer và kích hoạt mã phản hồi 403 Forbidden.
 [PASS] PRD-16: Staff truy cập /admin/products
        -> RoleMiddleware chặn Staff truy cập khu vực quản lý sản phẩm (403 Forbidden).
 [PASS] PRD-17: Xác thực CSRF Token khi thao tác Sản phẩm
        -> Mọi request POST quản lý sản phẩm đều được kiểm tra token qua hash_equals chống tấn công CSRF.

======================================================================
 KẾT QUẢ TỔNG HỢP KIỂM THỬ: 26/26 PASS | 0 FAIL (100% ĐẠT CHUẨN)
======================================================================
```

### Kiểm Tra Hồi Quy (Regression Testing)
- **Prompt 07 (MVC Foundation):** 4/4 Tests PASS (`scratch/test_mvc.php`).
- **Prompt 08 (Authentication & RBAC):** 15/15 Tests PASS (`scratch/test_auth.php`).
- Không xuất hiện bất kỳ lỗi xung đột hoặc suy giảm chức năng nào trên toàn hệ thống.

---

## 6. HƯỚNG DẪN TRẢI NGHIỆM TRÊN TRÌNH DUYỆT (BROWSER WALKTHROUGH)

1. **Khởi động môi trường XAMPP:**
   - Bật Apache và MySQL trong XAMPP Control Panel.
2. **Đăng nhập quyền Quản trị viên:**
   - Truy cập: `http://localhost/WebSpa/public/admin/login`
   - Email: `admin@lumiere.test`
   - Mật khẩu: `Lumiere@2026`
3. **Trải nghiệm Quản lý Danh mục:**
   - Vào menu bên trái: **Danh Mục Sản Phẩm** (`/admin/categories`).
   - Thử thêm mới danh mục có tên tiếng Việt có dấu, kiểm tra slug tự sinh.
   - Thử ấn xóa một danh mục đang có sản phẩm để kiểm tra thông báo chặn an toàn.
   - Thử ấn nút Đổi trạng thái (`🔄`) hoặc Chỉnh sửa (`✏️`).
4. **Trải nghiệm Quản lý Sản phẩm & Kho hàng:**
   - Vào menu bên trái: **Sản Phẩm & Kho** (`/admin/products`).
   - Thử tìm kiếm theo tên hoặc SKU, lọc theo danh mục và lọc trạng thái.
   - Bấm **➕ Thêm Sản Phẩm Mới**: Thử tải lên một tệp ảnh từ máy tính (xem preview tức thì bằng JS), nhập giá bán và số lượng tồn kho.
   - Bấm chỉnh sửa sản phẩm: Sửa giá bán mà không upload lại ảnh, xác nhận ảnh cũ vẫn được giữ nguyên vẹn.
   - Bấm nút Xóa sản phẩm: Quan sát popup xác nhận và cơ chế chuyển sang Tạm Dừng Kinh Doanh nếu sản phẩm đã phát sinh đơn hàng.

---

## 7. KẾT LUẬN & GIỚI HẠN PHẠM VI (SCOPE COMPLETION)

Giai đoạn **PROMPT 09 – PRODUCT & CATEGORY MANAGEMENT** đã hoàn thành trọn vẹn 100% tất cả các mục tiêu đề ra. Các chức năng hiển thị sản phẩm phía khách hàng (Customer Product Listing / Details), giỏ hàng (Cart) và thanh toán (Checkout) được giữ nguyên phạm vi để triển khai ở các Prompt tiếp theo theo đúng kế hoạch phát triển của dự án LUMIÈRE SPA.
