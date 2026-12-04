# BÁO CÁO TRIỂN KHAI PROMPT 17 – GEMINI AI CHATBOT FOUNDATION
## NỀN TẢNG TRỢ LÝ ẢO AI GOOGLE GEMINI TƯ VẤN SẮC ĐẸP & CHĂM SÓC KHÁCH HÀNG — LUMIÈRE SPA

---

## 1. TỔNG QUAN CHỨC NĂNG

Trong khuôn khổ **Prompt 17**, hệ thống **LUMIÈRE SPA** đã triển khai thành công nền tảng kết nối và tương tác với **Trợ lý ảo AI Google Gemini (LUMIÈRE AI / LUMIÈRE Concierge)** trên nền tảng PHP thuần MVC, MySQL và Vanilla JavaScript:

1. **Kết nối Google Gemini API an toàn qua Backend Proxy:** Toàn bộ cuộc gọi đến máy chủ Google Gemini được thực hiện độc quyền từ Backend PHP thông qua cURL. Phía trình duyệt (Frontend) tuyệt đối không kết nối trực tiếp đến Google và không tiếp xúc với API Key.
2. **Lớp dịch vụ chuyên biệt (`GeminiService`):** Đóng gói logic giao tiếp API, cấu hình model, tham số sinh văn bản, chuyển đổi lịch sử hội thoại (`assistant` $\rightarrow$ `model`), timeout, xử lý lỗi mạng và khử trùng nhật ký (log sanitization).
3. **Quản lý hội thoại & Lưu vết CSDL (`chatbot_conversations` & `chatbot_messages`):** Lưu trữ đầy đủ lịch sử hỏi đáp của cả Người dùng đã đăng nhập (`user_id`) lẫn Khách vãng lai (`session_token`), cho phép tiếp tục phiên trò chuyện cũ hoặc mở phiên mới bất kỳ lúc nào.
4. **Bảo mật & Chống IDOR (Insecure Direct Object Reference):** Xác minh quyền sở hữu cuộc trò chuyện ở cấp CSDL, ngăn chặn triệt để hành vi trích xuất hoặc can thiệp vào hội thoại của người khác qua thao tác đổi ID trên URL/Payload.
5. **Định hình phong cách & Ràng buộc khước từ y tế (System Prompt):** Xây dựng System Prompt chuẩn mực cho Trợ lý tư vấn Spa cao cấp: nhã nhặn, tôn trọng, hướng dẫn điều hướng website (`/booking`, `/products`, `/cart`, `/account`), đồng thời tuân thủ tuyệt đối quy tắc khước từ y tế (không chẩn đoán, không tự nhận là bác sĩ, không cam kết dứt điểm 100%, không tự bịa giá niêm yết/slot trống).
6. **Chatbot Widget Frontend hoàn chỉnh:** Nút bấm nổi cố định góc dưới bên phải màn hình với hiệu ứng nhịp thở hoàng gia, cửa sổ popover sang trọng theo bảng màu *Luxury Wellness* (Kem `#FDFBF7`, Xanh Sage `#4A6B5D`, Vàng Champagne `#D4AF37`), hỗ trợ gợi ý câu hỏi nhanh (chips), chỉ báo đang soạn tin (typing indicator), cuộn tự động và tương thích mượt mà trên Desktop, Tablet và Mobile.

> [!IMPORTANT]
> **Ranh giới kỹ thuật Prompt 17:** Giai đoạn này tập trung xây dựng nền tảng kết nối, giao diện và quản lý hội thoại. Chatbot trả lời các câu hỏi tổng quan và hướng dẫn sử dụng website. **Chưa triển khai RAG truy vấn trực tiếp cơ sở dữ liệu sản phẩm, dịch vụ, tồn kho, đơn hàng cá nhân hoặc tự động chốt lịch hẹn qua AI** (các tính năng này thuộc phạm vi **Prompt 18**).

---

## 2. KIẾN TRÚC GEMINI CHATBOT

```mermaid
sequenceDiagram
    autonumber
    actor Customer as Khách Hàng / Khách Vãng Lai
    participant Widget as Chatbot Widget (Vanilla JS)
    participant Controller as ChatbotController (PHP MVC)
    participant Model as Chatbot Models (MySQL PDO)
    participant Service as GeminiService (PHP cURL)
    participant Gemini as Google Gemini 1.5 Flash API

    Customer->>Widget: Mở widget và nhập câu hỏi ("Tôi muốn hỏi về Spa")
    Widget->>Controller: POST /api/chatbot/send { message, conversation_id, csrf_token }
    Note over Controller: 1. Kiểm tra CSRF & Rate Limit (15 req/phút)<br/>2. Validate độ dài tin nhắn (<= 1000 ký tự)<br/>3. Kiểm tra quyền sở hữu hội thoại (Chống IDOR)
    Controller->>Model: Lưu tin nhắn người dùng (sender_role: 'user')
    Controller->>Model: Lấy 10 tin nhắn gần nhất làm ngữ cảnh
    Controller->>Service: sendMessage(userMessage, history)
    Note over Service: 1. Ánh xạ vai trò: 'assistant' -> 'model'<br/>2. Gắn System Prompt chuẩn Spa Concierge<br/>3. Gắn Header x-goog-api-key từ .env
    Service->>Gemini: POST https://generativelanguage.googleapis.com/...
    Gemini-->>Service: HTTP 200 OK (JSON phản hồi kèm text tư vấn)
    Service-->>Controller: Trả về câu trả lời đã làm sạch
    Controller->>Model: Lưu câu trả lời của AI (sender_role: 'assistant')
    Controller->>Model: Cập nhật tiêu đề & thời điểm tương tác hội thoại
    Controller-->>Widget: Response JSON { success: true, conversation_id, reply }
    Widget-->>Customer: Hiển thị bong bóng phản hồi & hỗ trợ Markdown
```

---

## 3. DANH SÁCH FILE ĐÃ TẠO HOẶC CHỈNH SỬA

| STT | Tệp tin | Thao tác | Mô tả trách nhiệm |
| :---: | :--- | :---: | :--- |
| 1 | `app/config/gemini.php` | **Tạo mới** | Tệp cấu hình tập trung: API Key, model (`gemini-1.5-flash`), URL endpoint, timeout, max tokens, temperature, rate limit và System Prompt. |
| 2 | `app/models/ChatbotConversation.php` | **Tạo mới** | Model quản lý bảng `chatbot_conversations`: tạo hội thoại, truy vấn theo user/guest, cập nhật tiêu đề, và phương thức `verifyOwnership` chống IDOR. |
| 3 | `app/models/ChatbotMessage.php` | **Tạo mới** | Model quản lý bảng `chatbot_messages`: lưu trữ tin nhắn theo vai trò (`user`, `assistant`), truy vấn lịch sử ngữ cảnh theo thứ tự thời gian. |
| 4 | `app/services/GeminiService.php` | **Tạo mới** | Service giao tiếp với Google Gemini API qua cURL: đóng gói payload, ánh xạ role `assistant` $\rightarrow$ `model`, xử lý timeout/mã lỗi HTTP, và khử trùng log bí mật. |
| 5 | `app/controllers/ChatbotController.php` | **Tạo mới** | Controller điều phối 5 endpoint API: gửi tin nhắn, lấy danh sách hội thoại, xem chi tiết, tạo mới và xóa hội thoại. |
| 6 | `app/views/partials/customer/chatbot-widget.php` | **Tạo mới** | Giao diện thành phần Chatbot Widget: nút nổi, cửa sổ popover, danh sách tin nhắn, gợi ý nhanh (chips), và hộp nhập tin. |
| 7 | `public/assets/css/chatbot.css` | **Tạo mới** | Bảng mã định kiểu chuẩn Luxury Wellness: hiệu ứng nhịp thở, hoạt ảnh mở cửa sổ, bong bóng chat, chỉ báo gõ tin nhắn và responsive di động. |
| 8 | `public/assets/js/chatbot.js` | **Tạo mới** | Mã nguồn Vanilla JavaScript xử lý sự kiện: gửi/nhận tin qua AJAX, tự động cuộn, lưu session, nạp lịch sử, xử lý lỗi và parser Markdown an toàn. |
| 9 | `app/core/Router.php` | **Chỉnh sửa** | Bổ sung phương thức `$router->delete()` và `$router->put()` cùng cơ chế hỗ trợ `_method` override trong `dispatch()`. |
| 10 | `routes/web.php` | **Chỉnh sửa** | Đăng ký các tuyến đường API Chatbot (`/api/chatbot/send`, `/api/chatbot/conversations`,...). |
| 11 | `app/views/layouts/main.php` | **Chỉnh sửa** | Nhúng thẻ `<meta name="base-url">`, `<meta name="csrf-token">`, nạp `chatbot.css`, nhúng `chatbot-widget` partial và `chatbot.js`. |
| 12 | `.env` & `.env.example` | **Chỉnh sửa** | Bổ sung các biến môi trường: `GEMINI_API_URL` và `GEMINI_TIMEOUT`. |
| 13 | `scratch/test_gemini_chatbot.php` | **Tạo mới** | Bộ kịch bản kiểm thử tự động toàn diện gồm 26 ca kiểm thử độc lập. |
| 14 | `docs/17_GEMINI_CHATBOT_FOUNDATION_REPORT.md` | **Tạo mới** | Báo cáo hoàn thành và bàn giao kỹ thuật Prompt 17. |

---

## 4. CẤU HÌNH GOOGLE GEMINI API KEY

### 4.1. Khởi tạo khóa API từ Google AI Studio
1. Truy cập [Google AI Studio](https://aistudio.google.com/) và đăng nhập tài khoản Google.
2. Chọn **Get API key** $\rightarrow$ **Create API key**.
3. Sao chép chuỗi khóa API có dạng: `AIzaSy...`.

### 4.2. Thiết lập trong tệp `.env`
Mở tệp `.env` tại thư mục gốc của dự án và dán khóa API:

```env
# Trợ lý AI Google Gemini (Backend Proxy Endpoint)
# Khóa bí mật máy chủ - Tuyệt đối không đưa vào Frontend hoặc commit lên Git công khai
GEMINI_API_KEY=AIzaSyYourActualApiKeyHere
GEMINI_MODEL=gemini-1.5-flash
GEMINI_API_URL=https://generativelanguage.googleapis.com/v1beta/models/{model}:generateContent
GEMINI_TIMEOUT=30
```

> [!CAUTION]
> - Tệp `.env` đã được cấu hình trong `.gitignore` để không bao giờ bị đẩy lên GitHub công khai.
> - Nếu `GEMINI_API_KEY` để trống, hệ thống sẽ tự động phát hiện và trả về thông báo lỗi thân thiện mà không gây sập ứng dụng hay sinh ngoại lệ PHP.

---

## 5. HƯỚNG DẪN CHẠY VÀ KIỂM THỬ TRÊN XAMPP

1. **Khởi động môi trường:**
   - Mở **XAMPP Control Panel**, bật **Apache** và **MySQL**.
   - Đảm bảo cơ sở dữ liệu `lumiere_spa` đang chạy trên cổng mặc định `3306`.
2. **Truy cập website:**
   - Mở trình duyệt web và truy cập: `http://localhost/CS403/WebSpa/`
   - Quan sát góc dưới bên phải màn hình: Xuất hiện nút tròn nổi mang biểu tượng Trợ lý AI màu xanh Sage với vòng nhịp thở ánh kim vàng.
3. **Thao tác tương tác:**
   - Nhấp vào nút để mở khung chat.
   - Bấm vào một trong các gợi ý nhanh (ví dụ: *"🌿 Về LUMIÈRE SPA"* hoặc *"⏰ Giờ mở cửa & Địa chỉ"*).
   - Nhập một câu hỏi bất kỳ bằng tiếng Việt (ví dụ: *"Cho em hỏi cách đặt lịch hẹn trên web?"*) và nhấn phím **Enter** hoặc nhấp nút gửi.
   - Quan sát chỉ báo 3 chấm động (*Typing indicator*) trong lúc hệ thống xử lý.
   - Bấm vào biểu tượng dấu cộng `+` trên thanh tiêu đề để bắt đầu một cuộc hội thoại mới.
   - Bấm vào biểu tượng đồng hồ `🕒` để xem lại các cuộc trò chuyện trước đó hoặc xóa một cuộc hội thoại.

---

## 6. DANH SÁCH API ENDPOINTS

Tất cả các API đều trả về định dạng chuẩn `application/json; charset=utf-8`:

| HTTP Method | Endpoint URI | Tham số đầu vào | Mô tả chức năng | Mã phản hồi HTTP |
| :---: | :--- | :--- | :--- | :---: |
| `POST` | `/api/chatbot/send` | `message` (bắt buộc, $\le 1000$ ký tự)<br>`conversation_id` (tùy chọn)<br>`csrf_token` (bắt buộc) | Gửi câu hỏi, lưu trữ vào CSDL và nhận phản hồi từ Gemini AI | `200 OK`<br>`403 Forbidden` (CSRF/IDOR)<br>`422 Unprocessable`<br>`429 Rate Limit`<br>`502 Bad Gateway` |
| `GET` | `/api/chatbot/conversations` | Không có (xác thực qua Session) | Lấy danh sách tối đa 20 cuộc hội thoại của người dùng/khách hiện tại | `200 OK` |
| `GET` | `/api/chatbot/conversations/{id}` | `id` (ID cuộc hội thoại trên URI) | Xem chi tiết cuộc hội thoại và toàn bộ lịch sử tin nhắn | `200 OK`<br>`404 Not Found` (hoặc không có quyền) |
| `POST` | `/api/chatbot/conversations` | `csrf_token` (bắt buộc) | Khởi tạo một phiên hội thoại trắng mới | `200 OK`<br>`403 Forbidden` |
| `DELETE` | `/api/chatbot/conversations/{id}` | `id` (ID cuộc hội thoại trên URI)<br>`csrf_token` | Xóa vĩnh viễn cuộc hội thoại và tin nhắn thuộc quyền sở hữu | `200 OK`<br>`403 Forbidden` |
| `POST` | `/api/chatbot/conversations/{id}/delete` | `id` (ID cuộc hội thoại trên URI)<br>`csrf_token` | Hỗ trợ xóa qua phương thức POST thay thế cho client cũ | `200 OK`<br>`403 Forbidden` |

---

## 7. CẤU TRÚC DATABASE SỬ DỤNG

### 7.1. Bảng `chatbot_conversations` (Phiên hội thoại)
```sql
CREATE TABLE `chatbot_conversations` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `session_token` VARCHAR(100) NOT NULL,
    `user_id` INT UNSIGNED NULL,
    `title` VARCHAR(200) NULL,
    `metadata` JSON NULL,
    `status` ENUM('active', 'ended') NOT NULL DEFAULT 'active',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_conversations_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX `idx_conversations_session_token` (`session_token`),
    INDEX `idx_conversations_user_id` (`user_id`),
    INDEX `idx_conversations_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 7.2. Bảng `chatbot_messages` (Chi tiết tin nhắn)
```sql
CREATE TABLE `chatbot_messages` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `conversation_id` INT UNSIGNED NOT NULL,
    `sender_role` ENUM('user', 'assistant', 'system') NOT NULL,
    `message` TEXT NOT NULL,
    `referenced_service_ids` JSON NULL,
    `referenced_product_ids` JSON NULL,
    `disclaimer_included` BOOLEAN NOT NULL DEFAULT FALSE,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_chatbot_messages_conv_id` FOREIGN KEY (`conversation_id`) REFERENCES `chatbot_conversations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX `idx_chatbot_messages_conv_id` (`conversation_id`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 8. CÁC BIỆN PHÁP BẢO MẬT ĐÃ THỰC THI

1. **Bảo vệ API Key ở tầng cao nhất:**
   - Khóa `GEMINI_API_KEY` chỉ tồn tại trong `.env` trên máy chủ.
   - Header `x-goog-api-key` được truyền kín trong request cURL Backend $\rightarrow$ Google.
   - Frontend không có quyền truy cập, không có API Key trong JavaScript, mã nguồn HTML hay Cookie.
2. **Chống tấn công IDOR (Insecure Direct Object Reference):**
   - Phương thức `verifyOwnership($conversationId, $userId, $sessionToken)` kiểm tra chéo hai chiều:
     - Với User đã đăng nhập: Bắt buộc `user_id` phải trùng khớp với session hiện tại.
     - Với Khách vãng lai: Bắt buộc `user_id IS NULL` và `session_token` phải trùng khớp.
   - Khách vãng lai hoặc User khác cố ý can thiệp vào ID của người khác sẽ nhận ngay phản hồi `403 Forbidden` hoặc `404 Not Found`.
3. **Kiểm soát tần suất gửi tin (Rate Limiting):**
   - Giới hạn tối đa **15 yêu cầu / phút / phiên**.
   - Nếu gửi dồn dập vượt quá ngưỡng, hệ thống lập tức ngắt với mã lỗi **HTTP 429 Too Many Requests**.
4. **Bảo vệ chống CSRF (Cross-Site Request Forgery):**
   - Tất cả các endpoint POST và DELETE đều yêu cầu mã xác thực `csrf_token` thông qua hàm `verify_csrf_token()`.
5. **Chống tấn công XSS (Cross-Site Scripting):**
   - Nội dung tin nhắn người dùng và phản hồi AI đều được làm sạch bằng `htmlspecialchars` qua hàm helper `e()`.
   - Parser Markdown phía Frontend chỉ hỗ trợ các thẻ an toàn (`<strong>`, `<em>`, `<a>` với thuộc tính `target="_blank" rel="noopener noreferrer"`), loại bỏ hoàn toàn các thẻ `<script>`, `<iframe>` hoặc thuộc tính sự kiện `onload`, `onerror`.
6. **Khử trùng tệp Log (Log Sanitization):**
   - Cơ chế ghi nhật ký lỗi kỹ thuật tại `GeminiService::logError()` tự động phát hiện và thay thế mọi chuỗi giống API Key bằng `***GEMINI_API_KEY***`.

---

## 9. KẾT QUẢ KIỂM THỬ TOÀN DIỆN

### 9.1. Kiểm thử tự động Module Prompt 17 (`scratch/test_gemini_chatbot.php`)

Kịch bản kiểm thử bao gồm **26 ca kiểm thử độc lập**:

| Mã kiểm thử | Tên trường hợp kiểm thử | Kết quả | Chi tiết thực tế |
| :--- | :--- | :---: | :--- |
| `TC01_CONFIG_READING` | Đọc cấu hình Gemini từ config / env | **PASS** | Model: `gemini-1.5-flash`, Timeout: `30s` |
| `TC02_EMPTY_API_KEY_HANDLING` | Xử lý khi API Key để trống | **PASS** | Bắt lỗi an toàn, trả về mã `MISSING_API_KEY` và số Hotline |
| `TC03_EMPTY_MESSAGE_HANDLING` | Xử lý khi tin nhắn gửi rỗng | **PASS** | Từ chối an toàn với mã `EMPTY_MESSAGE` |
| `TC04_SYSTEM_PROMPT_INTEGRITY` | Tính toàn vẹn của System Prompt | **PASS** | Đủ 4 tiêu chí: Spa Concierge, Điều hướng web, Khước từ y tế, Chống Jailbreak |
| `TC05_ROLE_MAPPING_ASSISTANT_TO_MODEL` | Ánh xạ vai trò sang chuẩn Gemini API | **PASS** | `user` $\rightarrow$ `user`, `assistant` $\rightarrow$ `model` |
| `TC06_API_KEY_NEVER_IN_PAYLOAD` | Bảo vệ API Key trong Payload | **PASS** | Payload JSON không chứa API Key |
| `TC07_LOG_SANITIZATION_NO_KEY` | Khử trùng khóa bí mật trong tệp Log | **PASS** | Log tự động thay thế bằng `***GEMINI_API_KEY***` |
| `TC08_GUEST_CONVERSATION_CREATION` | Tạo hội thoại cho Khách vãng lai (Guest) | **PASS** | Gán `session_token` hợp lệ và `user_id = NULL` |
| `TC09_USER_CONVERSATION_CREATION` | Tạo hội thoại cho Customer đăng nhập | **PASS** | Gán đúng `user_id` liên kết |
| `TC10_MESSAGE_STORAGE_INTEGRITY` | Lưu trữ tin nhắn vào `chatbot_messages` | **PASS** | Lưu thành công cả User Msg và Assistant Msg |
| `TC11_RECENT_HISTORY_ORDERING` | Truy vấn ngữ cảnh lịch sử hội thoại | **PASS** | Tin nhắn trả về theo thứ tự thời gian tăng dần (ASC) |
| `TC12_IDOR_PROTECTION_USER_A_VS_USER_B` | Chống IDOR: User A vs User B | **PASS** | User 99 bị từ chối truy cập hội thoại của User 3 |
| `TC13_IDOR_PROTECTION_GUEST_VS_USER` | Chống IDOR: Guest vs User | **PASS** | Khách vãng lai bị chặn truy cập hội thoại của User |
| `TC14_IDOR_PROTECTION_GUEST_A_VS_GUEST_B` | Chống IDOR: Guest A vs Guest B | **PASS** | Khách sai session_token bị chặn truy cập |
| `TC15_OWNER_ACCESS_ALLOWED` | Cấp quyền cho chủ sở hữu hợp lệ | **PASS** | Xác thực thành công cho cả User chính chủ và Guest đúng token |
| `TC16_CONTROLLER_MESSAGE_LENGTH_VALIDATION` | Kiểm tra giới hạn độ dài tin nhắn | **PASS** | Tin nhắn $> 1000$ ký tự bị từ chối (`MESSAGE_TOO_LONG`) |
| `TC17_CONTROLLER_RATE_LIMITING` | Cơ chế Rate Limiting (15 req/phút) | **PASS** | Chặn yêu cầu thứ 16 trong vòng 60 giây (`RATE_LIMIT`) |
| `TC18_CONTROLLER_CONVERSATIONS_LIST` | Danh sách hội thoại theo quyền sở hữu | **PASS** | Chỉ trả về các phiên thuộc caller |
| `TC19_CONTROLLER_SHOW_CONVERSATION` | Chi tiết cuộc trò chuyện và tin nhắn | **PASS** | Trả về thông tin hội thoại và toàn bộ tin nhắn liên kết |
| `TC20_CONTROLLER_NEW_CONVERSATION` | Tạo mới cuộc hội thoại | **PASS** | Tạo thành công phiên hội thoại ở trạng thái `active` |
| `TC21_CONVERSATION_TITLE_UPDATE` | Cập nhật tiêu đề hội thoại tự động | **PASS** | Tiêu đề được gán theo trích đoạn câu hỏi đầu tiên |
| `TC22_CONTROLLER_DELETE_CONVERSATION` | Xóa cuộc hội thoại hợp lệ | **PASS** | Bản ghi bị xóa sạch khỏi CSDL |
| `TC23_UNAUTHORIZED_DELETE_REJECTED` | Từ chối xóa khi không có quyền | **PASS** | Chặn hành vi xóa trái phép (403 Forbidden) |
| `TC24_XSS_PREVENTION_ESCAPING` | Chống tấn công XSS trong tin nhắn | **PASS** | Các thẻ độc hại được escape thành thực thể HTML an toàn |
| `TC25_LAYOUT_WIDGET_INTEGRATION` | Nhúng Widget vào Layout khách hàng | **PASS** | Tích hợp đầy đủ `chatbot-widget`, `chatbot.css`, `chatbot.js` |
| `TC26_ROUTER_CHATBOT_ENDPOINTS` | Đăng ký Router đầy đủ | **PASS** | 5 endpoints API đăng ký chuẩn trong `routes/web.php` |

**Kết quả:** **26 / 26 PASS (100%)**.

---

### 9.2. Kiểm thử hồi quy toàn bộ hệ thống (Prompts 07 – 17)

Chạy toàn bộ 11 file kịch bản kiểm thử tự động của dự án:

| STT | File kịch bản kiểm thử | Module kiểm thử | Số ca test | Kết quả |
| :---: | :--- | :--- | :---: | :---: |
| 1 | `scratch/test_mvc.php` | Prompt 07 – PHP MVC Foundation | 4 | **4 / 4 PASS** |
| 2 | `scratch/test_auth.php` | Prompt 08 – Authentication & RBAC | 15 | **15 / 15 PASS** |
| 3 | `scratch/test_product_category.php` | Prompt 09 – Product & Category Management | 26 | **26 / 26 PASS** |
| 4 | `scratch/test_shopping_order.php` | Prompt 10 – Cart & Order Management | 38 | **38 / 38 PASS** |
| 5 | `scratch/test_payment_management.php` | Prompt 11 – Payment Management & VietQR | 24 | **24 / 24 PASS** |
| 6 | `scratch/test_service_management.php` | Prompt 12 – Service Management | 25 | **25 / 25 PASS** |
| 7 | `scratch/test_employee_schedule.php` | Prompt 13 – Employee & Schedule Management | 26 | **26 / 26 PASS** |
| 8 | `scratch/test_appointment_booking.php` | Prompt 14 – Appointment Booking System | 27 | **27 / 27 PASS** |
| 9 | `scratch/test_staff_dashboard_workflow.php` | Prompt 15 – Staff Dashboard & Workflow | 22 | **22 / 22 PASS** |
| 10 | `scratch/test_admin_dashboard_reports.php` | Prompt 16 – Admin Dashboard & Reports | 26 | **26 / 26 PASS** |
| 11 | `scratch/test_gemini_chatbot.php` | Prompt 17 – Gemini AI Chatbot Foundation | 26 | **26 / 26 PASS** |
| **TỔNG** | **11 File kiểm thử tự động** | **Toàn bộ hệ thống LUMIÈRE SPA** | **259** | **259 / 259 PASS (100%)** |

---

## 10. NHỮNG VẤN ĐỀ CÒN TỒN TẠI & NỘI DUNG TRIỂN KHAI Ở PROMPT 18

### 10.1. Những điểm đã hoàn thành ở Prompt 17
- Hoàn thành trọn vẹn kết nối Google Gemini API từ PHP MVC Backend.
- Hoàn thành giao diện Chatbot Widget chuẩn Design System, thân thiện và sang trọng.
- Hoàn thành lưu trữ lịch sử hội thoại trên MySQL cho cả Guest và Customer.
- Hoàn thành toàn diện các biện pháp bảo mật: IDOR, CSRF, XSS, Rate Limit, che giấu API Key.

### 10.2. Nội dung cần triển khai tiếp ở Prompt 18 (AI Knowledge Grounding & Advanced Features)
1. **RAG / Grounding dữ liệu Dịch vụ & Sản phẩm thực tế:** Trích xuất thông tin giá, thời lượng, công dụng thực tế từ bảng `services` và `products` để đưa vào Context cho Gemini, đảm bảo AI tư vấn chuẩn xác 100% theo dữ liệu Spa hiện hành.
2. **Điều hướng Đặt lịch thông minh:** Tự động tạo liên kết kèm tham số (ví dụ: `/booking?service_id=X`) để khi khách nhấn vào, giao diện Đặt lịch sẽ tự động tick chọn sẵn dịch vụ được AI gợi ý.
3. **Tra cứu Trạng thái Đơn hàng cá nhân:** Đối với khách hàng đã đăng nhập, cho phép hỏi thăm tình trạng đơn hàng mới nhất và AI tra cứu dữ liệu thực tế từ bảng `orders`.
4. **Giao diện Quản trị Giám sát Chatbot (Admin Log Viewer):** Trang `/admin/chatbot` cho phép Admin xem lại nhật ký các phiên chat để cải thiện chất lượng phục vụ và tinh chỉnh System Prompt.

---

> [!NOTE]
> Hệ thống đã dừng lại đúng phạm vi của **Prompt 17**, tuân thủ nghiêm ngặt các cam kết kiến trúc và sẵn sàng chờ chỉ thị tiếp theo để bắt đầu **Prompt 18**.
