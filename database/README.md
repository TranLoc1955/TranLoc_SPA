# HƯỚNG DẪN CÀI ĐẶT & SỬ DỤNG CƠ SỞ DỮ LIỆU LUMIÈRE SPA
## DỰ ÁN: WEBSITE THƯƠNG MẠI ĐIỆN TỬ, ĐẶT LỊCH DỊCH VỤ & AI CHATBOT

---

> **Mã tài liệu:** DB-GUIDE-PHASE-06  
> **Cơ sở dữ liệu:** `lumiere_spa`  
> **Hệ quản trị CSDL tương thích:** MySQL 8.0+ hoặc MariaDB 10.4+ (Đi kèm XAMPP 8.1 / 8.2)  
> **Bộ mã ký tự (Charset):** `utf8mb4` | **Collation:** `utf8mb4_unicode_ci`  
> **Engine lưu trữ:** `InnoDB`  
> **Mật khẩu Demo chung cho tất cả tài khoản:** `Lumiere@2026`

---

## 1. CẤU TRÚC THƯ MỤC DATABASE

```text
database/
├── schema.sql      # Kịch bản DDL: Khởi tạo database lumiere_spa và cấu trúc 25 bảng quan hệ
├── seed.sql        # Kịch bản DML: Nạp dữ liệu mẫu Master đầy đủ cho toàn bộ 25 bảng
├── verify.sql      # Kịch bản kiểm tra: Tập hợp 9 truy vấn kiểm toán toàn vẹn nghiệp vụ
└── README.md       # Tài liệu hướng dẫn cài đặt và vận hành chi tiết (File này)
```

---

## 2. YÊU CẦU MÔI TRƯỜNG HỆ THỐNG

Để vận hành cơ sở dữ liệu `lumiere_spa` đạt hiệu năng tối ưu, môi trường máy chủ cục bộ cần đáp ứng:
- **XAMPP:** Phiên bản 8.1 hoặc 8.2 trở lên (chạy trên Windows, macOS hoặc Linux).
- **Hệ quản trị CSDL:** MariaDB 10.4.30+ hoặc MySQL 8.0+.
- **Giao diện quản lý:** phpMyAdmin 5.2+ đi kèm XAMPP.
- **PHP:** Phiên bản PHP 8.1+ với các extension kích hoạt sẵn:
  - `pdo_mysql` (Kết nối CSDL qua PDO).
  - `mbstring` (Hỗ trợ xử lý chuỗi Unicode tiếng Việt).
  - `json` (Đọc/ghi các trường cấu trúc `JSON` như `services.steps`, `activity_logs.old_values`).

---

## 3. THỨ TỰ & CÁCH THỨC IMPORT CƠ SỞ DỮ LIỆU

> [!IMPORTANT]
> **Quy tắc thứ tự bắt buộc:**  
> Luôn luôn import **`schema.sql`** trước để tạo khung bảng, sau đó mới import **`seed.sql`** để nạp dữ liệu.

---

### PHƯƠNG ÁN 1: IMPORT QUA GIAO DIỆN PHPMYADMIN (KHUYÊN DÙNG)

#### Bước 1: Khởi động XAMPP Control Panel
1. Mở ứng dụng **XAMPP Control Panel**.
2. Bấm nút **Start** tại dịch vụ **Apache**.
3. Bấm nút **Start** tại dịch vụ **MySQL** (Đảm bảo cả hai dịch vụ đều chuyển sang màu xanh lá).

#### Bước 2: Truy cập phpMyAdmin
1. Mở trình duyệt web (Chrome, Edge, Firefox) và truy cập đường dẫn:  
   👉 `http://localhost/phpmyadmin/`
2. Nhấp vào tab **Import** (hoặc **Nhập**) trên thanh công cụ đầu trang.

#### Bước 3: Import `database/schema.sql`
1. Tại mục **File to import** (Tệp để nhập), bấm nút **Choose File** (Chọn tệp).
2. Trỏ tới tệp tin: `l:\CS403\WebSpa\database\schema.sql`.
3. Giữ nguyên các thiết lập mặc định:
   - Character set of the file: `utf-8`.
   - Format: `SQL`.
4. Cuộn xuống cuối trang và bấm nút **Import** (hoặc **Thực hiện**).
5. Sau khi hoàn tất, hệ thống thông báo thành công và xuất hiện CSDL **`lumiere_spa`** ở cột bên trái với đầy đủ **25 bảng**.

#### Bước 4: Import `database/seed.sql`
1. Tại danh sách cơ sở dữ liệu ở cột bên trái phpMyAdmin, nhấp chọn đúng CSDL **`lumiere_spa`**.
2. Nhấp lại vào tab **Import** trên thanh menu trên cùng.
3. Bấm **Choose File** và chọn tệp tin: `l:\CS403\WebSpa\database\seed.sql`.
4. Bấm nút **Import** ở cuối trang để nạp toàn bộ dữ liệu mẫu Master.

---

### PHƯƠNG ÁN 2: IMPORT NHANH QUA DÒNG LỆNH (COMMAND LINE / POWERSHELL)

Nếu bạn quen dùng dòng lệnh trên Windows, hãy mở PowerShell và thực thi 2 lệnh sau:

```powershell
# 1. Tạo database và 25 bảng cấu trúc
Get-Content database\schema.sql | & "C:\xampp\mysql\bin\mysql.exe" -u root

# 2. Nạp dữ liệu mẫu Master
Get-Content database\seed.sql | & "C:\xampp\mysql\bin\mysql.exe" -u root lumiere_spa
```

---

## 4. DANH SÁCH TÀI KHOẢN DEMO ĐĂNG NHẬP

Tất cả các tài khoản dưới đây đều được mã hóa bằng thuật toán `password_hash()` chuẩn **BCRYPT** của PHP (`$2y$10$...`), đảm bảo an toàn tuyệt đối và có thể xác thực ngay bằng hàm `password_verify()` phía Backend PHP MVC:

> 🔑 **MẬT KHẨU ĐĂNG NHẬP CHUNG CHO MỌI TÀI KHOẢN:**  
> `Lumiere@2026`

| Vai Trò (Role) | Email Đăng Nhập | Họ và Tên | Mã Nhân Viên | Ghi Chú & Mục Đích Sử Dụng |
|---|---|---|:---:|---|
| **Quản trị viên (Admin)** | `admin@lumiere.test` | Trần Gia Bảo | `EMP-006` | Tài khoản Admin chính: Toàn quyền Dashboard, Báo cáo, Quản lý kho, Duyệt đơn, Điều phối ca trực. |
| **Quản trị viên (Backup)**| `giabao@lumiere.vn` | Trần Gia Bảo | N/A | Tài khoản Admin phụ khớp dữ liệu Master Demo Data. |
| **Kỹ thuật viên (Staff)** | `staff@lumiere.test` | Nguyễn Mai Phương | `EMP-001` | Chuyên viên trị liệu cấp cao: Xem ca trực cá nhân, tiếp nhận lịch hẹn, chuyển trạng thái dịch vụ. |
| **Kỹ thuật viên 2** | `thuhala@lumiere.test` | Trần Thu Hà | `EMP-002` | Kỹ thuật viên Massage Body & Thải độc Detox. |
| **Kỹ thuật viên 3** | `mylinhle@lumiere.test` | Lê Mỹ Linh | `EMP-003` | Chuyên viên Chăm sóc da mặt & Trẻ hóa công nghệ cao. |
| **Kỹ thuật viên 4** | `hoangnam@lumiere.test` | Phạm Hoàng Nam | `EMP-004` | Chuyên viên Đả thông kinh lạc & Bấm huyệt cổ vai gáy. |
| **Kỹ thuật viên 5** | `lananh@lumiere.test` | Đỗ Lan Anh | `EMP-005` | Kỹ thuật viên Trị liệu Spa & Thư giãn toàn thân. |
| **Khách hàng VIP (Gold)**| `customer@lumiere.test` | Nguyễn Thu Thủy | N/A | Khách hàng thân thiết: Đã có lịch hẹn completed, đơn hàng đã nhận, có đánh giá xác thực. |
| **Khách hàng (Diamond)**| `hoangyen@gmail.com` | Trần Hoàng Yến | N/A | Khách hàng VIP Diamond: Chủ lịch hẹn `#BK-20261111-041` và đơn `#ORD-20261109-082`. |
| **Khách hàng (Gold)** | `minhkhang@gmail.com` | Vũ Minh Khang | N/A | Khách hàng quen: Đặt lịch đả thông kinh lạc và mua mỹ phẩm. |
| **Khách hàng (Silver)** | `thanhhuong@gmail.com` | Phạm Thanh Hương | N/A | Khách hàng thân thiết: Đã sử dụng mã voucher `LUMIERE20`. |
| **Khách hàng (Standard)**| `mailinh@gmail.com` | Đặng Mai Linh | N/A | Khách hàng mới: Đã mua nến thơm và để lại đánh giá 5 sao. |

---

## 5. THỐNG KÊ DỮ LIỆU MẪU ĐÃ NẠP (25 BẢNG)

Dữ liệu trong `seed.sql` hoàn toàn đồng bộ 100% với tệp dữ liệu Master Frontend `frontend/assets/js/demo-data.js`:

| Nhóm Chức Năng | Tên Bảng | Số Dòng (Rows) | Nội Dung Chi Tiết Bản Ghi Mẫu |
|---|---|:---:|---|
| **1. Tài khoản & Nhân sự** | `roles` | 3 | 3 vai trò: `customer`, `staff`, `admin`. |
| | `users` | 12 | 2 Admin, 5 Kỹ thuật viên, 5 Khách hàng VIP (Đều dùng pass `Lumiere@2026`). |
| | `employees` | 6 | 6 hồ sơ nhân sự kèm mã KTV (`EMP-001` đến `EMP-006`), số năm kinh nghiệm và rating sao. |
| **2. Sản phẩm & Đơn hàng** | `categories` | 4 | 4 danh mục: Chăm sóc da mặt, Tinh dầu thiên nhiên, Chăm sóc cơ thể, Liệu pháp mùi hương. |
| | `products` | 12 | 10 sản phẩm Master (`PRD-001` đến `PRD-010`) + 2 sản phẩm mở rộng (`PRD-011`, `PRD-012`). |
| | `product_images` | 14 | Thư viện hình ảnh gallery chất lượng cao cho các sản phẩm tiêu biểu. |
| | `carts` | 2 | 1 giỏ hàng thành viên đăng nhập + 1 giỏ hàng khách vãng lai (Session). |
| | `cart_items` | 3 | Chi tiết 3 mặt hàng đang nằm trong giỏ. |
| | `orders` | 8 | 8 đơn hàng trải đều các trạng thái (`pending`, `confirmed`, `processing`, `shipping`, `delivered`, `cancelled`). |
| | `order_items` | 12 | Chi tiết 12 món hàng lưu cứng **Snapshot giá bán** tại thời điểm mua. |
| | `payments` | 8 | Giao dịch thanh toán COD và Chuyển khoản VietQR kèm mã đối soát ngân hàng. |
| **3. Dịch vụ & Đặt lịch** | `service_categories` | 4 | 4 danh mục: Massage Trị Liệu, Chăm Sóc Da Mặt, Thải Độc & Trẻ Hóa, Thư Giãn Toàn Diện. |
| | `services` | 8 | 6 liệu trình Master (`SRV-001` - `SRV-006` có quy trình 4 bước JSON) + 2 dịch vụ mở rộng. |
| | `employee_schedules` | 42 | Ma trận phân ca tuần chi tiết 7 ngày $\times$ 6 nhân viên = 42 bản ghi. |
| | `employee_services` | 21 | Phân bổ chứng chỉ chuyên môn của KTV cho từng liệu trình tương ứng. |
| | `employee_time_off` | 2 | 1 đơn nghỉ phép đã duyệt của KTV Mai Phương + 1 đơn đang chờ duyệt của KTV Hoàng Nam. |
| | `appointments` | 12 | 12 cuộc hẹn spa thực tế: Quá khứ, hôm nay (2026-11-09) và tương lai (10, 11, 12/11/2026). |
| | `appointment_services` | 13 | Chi tiết dịch vụ kèm Snapshot đơn giá và thời lượng; có cuộc hẹn gộp 2 dịch vụ. |
| **4. Voucher & Đánh giá** | `vouchers` | 4 | 4 mã khuyến mãi thực tế: `LUMIERE20`, `WELCOME20`, `RELAX100K`, `GLOWSUMMER`. |
| | `voucher_usages` | 4 | 4 lượt sử dụng thực tế ghi nhận cho đơn hàng và lịch hẹn. |
| | `reviews` | 8 | Đánh giá xác thực (Verified Reviews) gắn liền với `order_item_id` và `appointment_id`. |
| **5. Chatbot & Hệ thống** | `chatbot_conversations` | 4 | 4 phiên hội thoại tư vấn đau mỏi vai gáy, da mụn, giờ mở cửa và quà tặng. |
| | `chatbot_messages` | 10 | 10 tin nhắn đàm thoại mẫu kèm ID dịch vụ gợi ý và cờ miễn trừ y tế. |
| | `notifications` | 8 | 8 thông báo đẩy nội bộ cho khách hàng, nhân viên và quản trị viên. |
| | `activity_logs` | 10 | 10 nhật ký kiểm toán quản trị viên (Audit Trail) lưu vết JSON diff. |
| **TỔNG CỘNG** | **25 BẢNG** | **282 DÒNG** | **Đầy đủ dữ liệu vận hành sẵn sàng cho Phase 07 (Backend MVC)** |

---

## 6. HƯỚNG DẪN CHẠY KIỂM TRA TOÀN VẸN (VERIFY.SQL)

Sau khi import thành công, bạn có thể chạy tệp **`database/verify.sql`** để kiểm tra tính toàn vẹn của hệ thống:

### Cách chạy trong phpMyAdmin:
1. Nhấp chọn CSDL **`lumiere_spa`**.
2. Nhấp vào tab **SQL** trên thanh menu.
3. Mở file `database/verify.sql`, copy toàn bộ nội dung và dán vào ô nhập lệnh.
4. Bấm nút **Go** (hoặc **Thực hiện**).

### Cách chạy bằng dòng lệnh PowerShell:
```powershell
Get-Content database\verify.sql | & "C:\xampp\mysql\bin\mysql.exe" -u root lumiere_spa
```

### Các nghiệp vụ đã được kiểm chứng tự động:
1. **Kiểm tra Snapshot Giá:** Giá trong `order_items.unit_price` và `appointment_services.price` không bị biến động khi sửa giá niêm yết trong danh mục.
2. **Kiểm tra Buffer 15 Phút:** Cuộc hẹn 60 phút bắt đầu lúc `14:30` có `end_time = 15:45` chuẩn xác.
3. **Kiểm tra Chống Trùng Lịch:** Câu truy vấn giao cắt thời gian `(start_time < new_end AND end_time > new_start)` chặn đứng chính xác các khung giờ va chạm của cùng 1 KTV.
4. **Kiểm tra Cảnh báo Tồn Kho:** Tự động lọc ra 2 sản phẩm có tồn kho $\le 5$ (`PRD-008` = 3, `PRD-010` = 2).
5. **Kiểm tra Đánh giá Xác thực:** Chỉ cho phép review khi có liên kết đơn hàng đã giao (`order_item_id`) hoặc lịch hẹn hoàn tất (`appointment_id`).

---

## 7. CẤU HÌNH KẾT NỐI PHP PDO CHO PHASE 07

Đoạn mã mẫu kết nối PDO chuẩn sẽ được sử dụng trong `app/core/Database.php`:

```php
<?php
// app/core/Database.php

class Database {
    private static ?PDO $instance = null;

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $host     = '127.0.0.1';
            $port     = '3306';
            $dbname   = 'lumiere_spa';
            $username = 'root';
            $password = ''; // Mặc định trên XAMPP không có mật khẩu

            $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
            
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
            ];

            self::$instance = new PDO($dsn, $username, $password, $options);
        }
        return self::$instance;
    }
}
```

---

## 8. LƯU Ý KỸ THUẬT QUAN TRỌNG KHI TRIỂN KHAI BACKEND

1. **Tuần tự hóa đặt lịch tránh Race Condition:**
   - Khi khách hàng bấm xác nhận đặt lịch, Backend PHP bắt buộc mở Transaction và thực hiện câu lệnh:
     `SELECT id FROM employees WHERE id = :employee_id FOR UPDATE;`
     nhằm tuần tự hóa mọi yêu cầu đặt lịch nhắm vào nhân viên này, ngăn chặn triệt để tình trạng hai khách đặt trùng một khung giờ.
2. **Trừ và Hoàn Tồn Kho An Toàn:**
   - Trừ kho khi đơn tạo: `UPDATE products SET stock_quantity = stock_quantity - :qty WHERE id = :id AND stock_quantity >= :qty;`
   - Hoàn kho khi hủy đơn: Kiểm tra `is_stock_deducted = TRUE` trước khi hoàn, sau đó gán `is_stock_deducted = FALSE` để chống hoàn kho lặp lại.
3. **Bảo vệ Gemini API Key:**
   - Không nhúng API Key vào Database. Khóa bí mật được lưu tại file `.env` ngoài thư mục public của máy chủ web:
     `GEMINI_API_KEY=AIzaSy...`

---

> **LỜI KẾT:**  
> Cơ sở dữ liệu **`lumiere_spa`** đã sẵn sàng 100% để đội ngũ kỹ thuật Backend tiến hành kết nối PDO, xây dựng Models và Controllers ở giai đoạn tiếp theo!
