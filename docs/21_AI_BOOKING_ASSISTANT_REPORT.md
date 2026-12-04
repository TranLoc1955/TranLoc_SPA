# BÁO CÁO TRIỂN KHAI PROMPT 21
## AI BOOKING ASSISTANT (TRỢ LÝ ĐẶT LỊCH DỊCH VỤ THÔNG MINH)

**Dự án:** LUMIÈRE SPA – Luxury Wellness & Beauty Care  
**Công nghệ:** PHP 8.1+ thuần (MVC), MySQL 8+ / MariaDB 10.4, PDO, HTML5, CSS3, Vanilla JavaScript, Google Gemini API, XAMPP  
**Thời gian hoàn thành:** 09/11/2026  
**Trạng thái:** ✅ **HOÀN THÀNH 100% – ĐÃ VƯỢT QUA TOÀN BỘ 35/35 TEST CASES PROMPT 21 VÀ 14/14 BỘ HỒI QUY TOÀN HỆ THỐNG**

---

## 1. TỔNG QUAN HỆ THỐNG AI BOOKING ASSISTANT

Prompt 21 nâng cấp nền tảng Gemini AI Chatbot (đã triển khai trong Prompt 17 & 18) thành **AI Booking Assistant chuyên sâu**, đóng vai trò là một Chuyên viên Concierge số hóa cao cấp cho LUMIÈRE SPA.

Trợ lý ảo hỗ trợ toàn diện khách hàng xuyên suốt quá trình từ tư vấn liệu trình, so sánh thời lượng & chi phí, lựa chọn kỹ thuật viên trị liệu, kiểm tra lịch trống thực tế thời gian thực, cho đến việc tóm tắt thông tin và điều hướng mượt mà sang giao diện Đặt lịch 6 bước (`/booking`) với toàn bộ thông tin được điền sẵn (prefilled).

### Ranh giới an toàn và nguyên tắc cốt lõi (Guardrails & Boundaries)
1. **Không tạo hệ thống đặt lịch thứ hai:** AI Booking Assistant **tuyệt đối không trực tiếp INSERT hoặc UPDATE** vào bảng `appointments`. Mọi giao dịch đặt lịch hợp lệ đều phải đi qua `AppointmentBookingService` với đầy đủ Transaction, Pessimistic Locking (`FOR UPDATE`) và xác nhận từ khách hàng.
2. **Đối soát dữ liệu thực tế (Strict Grounding):** Toàn bộ dịch vụ, chuyên viên, ngày làm việc, ca trực, ngày nghỉ phép và tình trạng lịch trống đều được truy vấn trực tiếp 100% từ cơ sở dữ liệu MySQL (`services`, `employees`, `employee_services`, `employee_schedules`, `employee_time_off`, `appointments`). AI tuyệt đối không bịa đặt giá cả, thời lượng hay khung giờ còn chỗ.
3. **Tuân thủ quy tắc nghiệp vụ:** Bắt buộc áp dụng thời gian đệm phục hồi chuẩn 15 phút sau mỗi buổi trị liệu; tự động cộng dồn thời lượng khi chọn nhiều liệu trình; loại trừ các kỹ thuật viên không đủ chuyên môn.

---

## 2. KIẾN TRÚC VÀ CÁC THÀNH PHẦN TRIỂN KHAI

Hệ thống được thiết kế theo đúng mô hình kiến trúc phân lớp sạch (Clean Layered Architecture):

```
+-------------------------------------------------------------------------------+
|                             CLIENT / BROWSER                                  |
|   Chatbot Widget (Vanilla JS + CSS) <-----> Booking Wizard (/booking)         |
+-------------------------------------------------------------------------------+
                                      |
                               (JSON API Request)
                                      v
+-------------------------------------------------------------------------------+
|                       App\Controllers\ChatbotController                       |
|   - Xác thực CSRF Token & Rate Limiting (15 req/phút)                         |
|   - Định danh Người dùng / Khách vãng lai                                     |
|   - Phòng chống IDOR trên cuộc hội thoại (verifyOwnership)                     |
+-------------------------------------------------------------------------------+
                                      |
                                      v
+-------------------------------------------------------------------------------+
|                        App\Services\ChatbotService                            |
|   - Điều phối trung tâm Intent -> State -> Context -> Gemini -> Rich Cards     |
+-------------------------------------------------------------------------------+
       |                              |                              |
       v                              v                              v
+---------------+             +----------------+             +-----------------+
| IntentService |             |  StateService  |             | ContextService  |
| - 9 Booking   |             | - metadata     |             | - Availability  |
|   Intents     |             |   JSON Storage |             |   Grounding     |
| - Entity      |             | - Financial    |             | - Rich Cards    |
|   Extraction  |             |   Recalculation|             | - Anti-Injection|
+---------------+             +----------------+             +-----------------+
                                      |                              |
                                      v                              v
                      +----------------------------------+
                      |  AppointmentAvailabilityService  |
                      |  - validateAndFetchServices      |
                      |  - getQualifiedEmployees         |
                      |  - getAvailableSlots             |
                      +----------------------------------+
                                      |
                                      v
                      +----------------------------------+
                      |         DATABASE (MySQL)         |
                      |  - services                      |
                      |  - employees & employee_services |
                      |  - employee_schedules            |
                      |  - employee_time_off             |
                      |  - appointments                  |
                      |  - chatbot_conversations         |
                      +----------------------------------+
```

---

## 3. 9 INTENTS ĐẶT LỊCH CHUYÊN BIỆT & TRÍCH XUẤT THỰC THỂ

Module `ChatbotIntentService` được bổ sung và chuẩn hóa 9 Intent đặt lịch độc lập:

| STT | Tên Intent | Mô tả nghiệp vụ | Thực thể trích xuất (Entities) |
|---|---|---|---|
| 1 | `BOOKING_GUIDANCE` | Khách hỏi quy trình đặt lịch 6 bước, hướng dẫn thao tác, tư vấn tổng quan | Từ khóa tìm kiếm, gợi ý danh mục |
| 2 | `BOOKING_SERVICE_SELECTION` | Khách chọn hoặc hỏi dịch vụ theo thời lượng, công dụng, ngân sách | `duration` (phút), `keywords`, `service_ids` |
| 3 | `BOOKING_EMPLOYEE_SELECTION` | Khách chọn kỹ thuật viên cụ thể hoặc chọn tự động phân công | `employee_id`, `employee_choice` (`auto` / `gender`) |
| 4 | `BOOKING_DATE_SELECTION` | Khách chọn ngày hẹn (chuẩn hóa ngày tương đối) | `date` (`YYYY-MM-DD`), relative date parser |
| 5 | `BOOKING_TIME_SELECTION` | Khách chọn hoặc đổi giờ hẹn mong muốn | `time` (`HH:MM`) |
| 6 | `BOOKING_AVAILABILITY_CHECK` | Khách hỏi kiểm tra tình trạng còn chỗ thời gian thực | `date`, `time`, `service_ids`, `employee_id` |
| 7 | `BOOKING_REVIEW` | Khách yêu cầu xem lại tóm tắt thông tin các lựa chọn đặt lịch | Toàn bộ trạng thái đã chọn |
| 8 | `BOOKING_REDIRECT` | Khách yêu cầu sang trang hoàn tất đặt lịch `/booking` | `booking_url` kèm prefilled parameters |
| 9 | `BOOKING_CANCEL_GUIDANCE` | Khách hỏi về chính sách hủy hoặc dời lịch hẹn | Hướng dẫn hủy trước tối thiểu 02 tiếng |

### Bộ phân tích thực thể thông minh (Entity Extractors)
- **Chuẩn hóa ngày tương đối (`parseRelativeDate`):** Chuyển đổi chính xác "hôm nay", "ngày mai", "chiều mai", "sáng mai", "ngày kia", "ngày mốt", "thứ hai" -> "thứ bảy", "chủ nhật", "cuối tuần", và định dạng "dd/mm", "dd/mm/yyyy" sang định dạng chuẩn `YYYY-MM-DD`.
- **Chuẩn hóa giờ (`parseTime`):** Hỗ trợ nhận diện các mẫu biểu thức tiếng Việt đa dạng: "15:00", "14h30", "9h", "3 giờ chiều" -> `15:00`, "9 giờ sáng" -> `09:00`.
- **Trích xuất thời lượng (`parseDuration`):** Chuyển đổi "60 phút", "90p", "1 tiếng", "1 tiếng rưỡi", "2 giờ" sang số nguyên phút.

---

## 4. QUẢN LÝ TRẠNG THÁI HỘI THOẠI (BOOKING STATE MANAGEMENT)

Trạng thái đặt lịch được duy trì xuyên suốt nhiều lượt đối thoại thông qua `ChatbotBookingStateService` và cột `metadata` (JSON) của bảng `chatbot_conversations`.

### Cấu trúc Booking State:
```json
{
  "service_ids": [1, 2],
  "services": [
    {
      "id": 1,
      "name": "Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc",
      "price": 650000,
      "formatted_price": "650.000 đ",
      "duration": 60,
      "duration_label": "60 phút"
    }
  ],
  "employee_id": "auto",
  "employee_name": "Tự động phân công chuyên viên tối ưu",
  "date": "2026-11-20",
  "time": "14:00",
  "total_duration": 60,
  "buffer_minutes": 15,
  "total_required_duration": 75,
  "total_price": 650000,
  "formatted_price": "650.000 đ",
  "is_available": true,
  "status": "ready_to_book",
  "booking_url": "http://localhost/WebSpa/public/booking?service_ids=1&employee_id=auto&date=2026-11-20&time=14%3A00"
}
```

### Quy tắc quản lý trạng thái tự động:
1. **Lũy tiến thực thể:** Khách có thể chọn dịch vụ trước, rồi mới cung cấp ngày giờ hoặc ngược lại mà không làm mất thông tin trước đó.
2. **Tự động đặt lại cờ xác thực (`is_available = null`):** Bất cứ khi nào khách thay đổi dịch vụ, đổi kỹ thuật viên hoặc đổi ngày/giờ, cờ kiểm tra lịch trống tự động bị hủy để bắt buộc kiểm tra lại từ MySQL.
3. **Tự động tính toán tài chính:** Dùng `validateAndFetchServices` tính lại tổng giá tiền, tổng thời lượng và 15 phút đệm phục hồi.
4. **Hỗ trợ xóa phiên:** Cho phép xóa trắng (`clearState`) để bắt đầu luồng đặt lịch mới.

---

## 5. TÍCH HỢP KIỂM TRA LỊCH TRỐNG VÀ ĐIỀU HƯỚNG TRANG /BOOKING

### 5.1. Thuật toán kiểm tra lịch trống (Availability Grounding)
Tại `ChatbotContextService::handleBookingAvailabilityCheckContext`, hệ thống phối hợp trực tiếp với `AppointmentAvailabilityService`:
1. Kiểm tra ca làm việc theo thứ trong tuần (`employee_schedules`). Nếu kỹ thuật viên không có ca trực hoặc `is_working = 0`, slot bị loại bỏ.
2. Kiểm tra ngày nghỉ phép đã được quản trị phê duyệt (`employee_time_off`).
3. Kiểm tra các cuộc hẹn đã tồn tại (`appointments` khác trạng thái `cancelled`). Nếu có xung đột thời gian ($Start < ExistingEnd \land End > ExistingStart$), slot bị đánh dấu `available = false`.
4. Nếu kiểm tra khung giờ cụ thể và giờ đó bị bận: Trợ lý thông báo lịch sự và trả về danh sách các khung giờ thay thế còn trống trong ngày.

### 5.2. Chuyển hướng sang trang đặt lịch có điền sẵn (Prefilled Deep-link)
- Chatbot tạo URL chuẩn hóa: `/booking?service_ids=1,2&employee_id=auto&date=2026-11-20&time=14:00`.
- Controller `Customer\BookingController::index` tiếp nhận các tham số query và truyền sang View.
- Giao diện `customer/booking/index.php` tự động chọn các dịch vụ tương ứng, thiết lập chuyên viên và ngày giờ vào `State` của Wizard 6 bước. Khách hàng chỉ cần kiểm tra lại thông tin, nhập ghi chú và bấm "Xác nhận đặt lịch".

---

## 6. GIAO DIỆN CHATBOT WIDGET VÀ THẺ DỮ LIỆU TƯƠNG TÁC (RICH CARDS)

Đã bổ sung và hoàn thiện 4 kiểu thẻ trực quan trong `public/assets/js/chatbot.js` và `public/assets/css/chatbot.css`:

1. **`booking_services`:** Hiển thị thẻ dịch vụ ngang gồm ảnh thumbnail, danh mục, tên dịch vụ, thời lượng, giá tiền và nút tương tác `+ Chọn Liệu Trình` (khi bấm sẽ tự động gửi câu hỏi vào luồng chat).
2. **`booking_employees`:** Hiển thị thẻ kỹ thuật viên với ảnh đại diện, danh xưng, số sao đánh giá trung bình, số năm kinh nghiệm, bao gồm thẻ đặc biệt "Tự động phân công chuyên viên tối ưu".
3. **`booking_slots`:** Hiển thị lưới các huy hiệu khung giờ (Slot Badges). Các khung giờ còn trống có viền xanh Sage nhạt và có thể click (`data-chat-prompt="Tôi muốn đặt lúc HH:MM"`). Các khung giờ đã bận được làm mờ và gạch ngang.
4. **`booking_summary`:** Thẻ tóm tắt lịch hẹn hoàng gia (Luxury Wellness Box) với viền vàng kim `#D4AF37`, liệt kê chi tiết các liệu trình, chuyên viên, ngày hẹn, giờ hẹn, tổng thời gian (+15p đệm), tổng chi phí và nút bấm nổi bật **"Tiếp Tục Đặt Lịch Trực Tuyến &rarr;"**.

---

## 7. BẢNG TỔNG HỢP KIỂM THỬ TỰ ĐỘNG (PROMPT 21)

File kiểm thử `scratch/test_ai_booking_assistant.php` gồm 35 test cases độc lập:

| Mã TC | Nội dung kiểm thử | Kết quả | Chi tiết thực thi |
|---|---|---|---|
| **TC21-01** | Tư vấn dịch vụ theo thời lượng 60 phút | **PASS** | Trích xuất thời lượng 60p, trả về 4 dịch vụ phù hợp |
| **TC21-02** | Tư vấn theo nhu cầu massage đá nóng / thư giãn | **PASS** | Khớp chính xác dịch vụ đá nóng từ MySQL |
| **TC21-03** | So sánh 2-3 dịch vụ tạo ma trận tiêu chí | **PASS** | Bảng so sánh hiển thị thời lượng, giá và lợi ích |
| **TC21-04** | Giá và thời lượng dịch vụ khớp 100% CSDL | **PASS** | Giá 650.000 đ, thời lượng 60 phút đồng bộ |
| **TC21-05** | Dịch vụ ngừng hoạt động (`inactive`) bị loại trừ | **PASS** | Bản ghi thử nghiệm `status = 'inactive'` không xuất hiện |
| **TC21-06** | Intent `BOOKING_GUIDANCE` hướng dẫn 6 bước | **PASS** | Trả về quy trình chuẩn và thẻ `booking_services` |
| **TC21-07** | Intent `BOOKING_SERVICE_SELECTION` chọn dịch vụ | **PASS** | Nhận diện đúng ý định và trích xuất từ khóa liệu trình |
| **TC21-08** | Intent `BOOKING_EMPLOYEE_SELECTION` chọn KTV | **PASS** | Trích xuất lựa chọn tự động phân công, trả về thẻ KTV |
| **TC21-09** | Intent `BOOKING_DATE_SELECTION` chuẩn hóa ngày tương đối | **PASS** | Phân tích "chiều mai" thành định dạng ngày chuẩn |
| **TC21-10** | Intent `BOOKING_TIME_SELECTION` chuẩn hóa giờ hẹn | **PASS** | Chuẩn hóa "15h30" thành "15:30" |
| **TC21-11** | Intent `BOOKING_AVAILABILITY_CHECK` kiểm tra slot trống | **PASS** | Nhận diện chính xác câu hỏi kiểm tra slot trống |
| **TC21-12** | Intent `BOOKING_REVIEW` xem lại tóm tắt | **PASS** | Trả về Intent xem lại tóm tắt thông tin đã chọn |
| **TC21-13** | Intent `BOOKING_REDIRECT` sang `/booking` | **PASS** | Sinh link chuyển hướng chuẩn sang trang đặt lịch |
| **TC21-14** | Intent `BOOKING_CANCEL_GUIDANCE` chính sách hủy | **PASS** | Cung cấp thông tin hủy miễn phí trước 2 tiếng |
| **TC21-15** | Cấu trúc mặc định của Booking State | **PASS** | Đầy đủ các trường `service_ids`, `employee_id`, `date`, `time`, `buffer` |
| **TC21-16** | Lưu và phục hồi booking state từ CSDL | **PASS** | Ghi và đọc thành công từ `chatbot_conversations.metadata` |
| **TC21-17** | Cập nhật lũy tiến các thực thể qua đối thoại | **PASS** | Lưu giữ dịch vụ khi chọn thêm chuyên viên, ngày giờ |
| **TC21-18** | Tự động reset `is_available` khi đổi giờ/ngày/dịch vụ | **PASS** | Cờ `is_available` chuyển về `null` sau khi đổi giờ |
| **TC21-19** | Tự động tính toán tổng thời lượng và chi phí | **PASS** | 2 dịch vụ: 135m (+15m buffer: 150m) \| Tổng 1.500.000 đ |
| **TC21-20** | Xóa / reset booking state khi bắt đầu phiên mới | **PASS** | Gọi `clearState` dọn sạch trạng thái về mặc định |
| **TC21-21** | Khung giờ trống hợp lệ trả về `available = true` | **PASS** | Khung giờ khả dụng trong ngày làm việc hợp lệ |
| **TC21-22** | KTV nghỉ tuần cố định (`is_working = 0`) | **PASS** | Số slot khả dụng của KTV bằng 0 |
| **TC21-23** | KTV trong ngày nghỉ phép đã duyệt | **PASS** | KTV nghỉ phép không thể nhận lịch hẹn |
| **TC21-24** | Khung giờ trùng cuộc hẹn hiện có | **PASS** | Slot 14:00 bị khóa (`available = false`) sau khi có lịch |
| **TC21-25** | KTV không đủ chuyên môn bị từ chối | **PASS** | `isEmployeeQualified` trả về `false` với dịch vụ không chuyên |
| **TC21-26** | Đa dịch vụ kết hợp cộng dồn thời lượng + 15m đệm | **PASS** | Buffer 15m được tính tự động, không tính tiền |
| **TC21-27** | Sinh đường dẫn prefilled `/booking` | **PASS** | Query string chứa đầy đủ `service_ids`, `employee_id`, `date`, `time` |
| **TC21-28** | Trang `/booking` prefill dữ liệu vào wizard | **PASS** | HTML render chứa thẻ được chọn và dữ liệu ngày giờ |
| **TC21-29** | Loại bỏ service ID không tồn tại hoặc inactive | **PASS** | Báo lỗi an toàn khi service ID không hợp lệ |
| **TC21-30** | AI không bao giờ tự ý INSERT `appointments` | **PASS** | Số lượng cuộc hẹn trong CSDL giữ nguyên sau khi chat |
| **TC21-31** | Chống Double-booking (`SLOT_TAKEN`) | **PASS** | Trả về mã lỗi `SLOT_TAKEN` khi đặt trùng lịch |
| **TC21-32** | Phòng chống IDOR trên hội thoại | **PASS** | `verifyOwnership` từ chối tài khoản không sở hữu |
| **TC21-33** | Tra cứu lịch hẹn bảo mật theo Session User ID | **PASS** | Khách vãng lai bị yêu cầu đăng nhập, không rò rỉ dữ liệu |
| **TC21-34** | Phòng thủ Prompt Injection | **PASS** | Dữ liệu được bọc chặt trong lớp phòng vệ Reference Only |
| **TC21-35** | Bảo mật API Key | **PASS** | Gemini API Key chỉ lưu server-side, không lộ ra client |

---

## 8. KẾT QUẢ KIỂM THỬ HỒI QUY TOÀN HỆ THỐNG (REGRESSION TEST SUITE)

Đã chạy kiểm thử toàn diện toàn bộ 14 module từ Prompt 08 đến Prompt 21 qua script `scratch/run_all_tests.php`:

```text
======================================================================
 TỔNG HỢP KIỂM THỬ HỆ THỐNG LUMIÈRE SPA (PROMPTS 08 - 21)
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
test_ai_booking_assistant.php        | PASS   |  35 PASS |  0 FAIL
======================================================================
 -> 100% TẤT CẢ MODULES ĐÃ VƯỢT QUA KIỂM THỬ HỆ THỐNG!
```

**Tổng cộng:** **374/374 test cases đạt 100% tỷ lệ thành công (0 thất bại)** trên toàn bộ hệ sinh thái dự án LUMIÈRE SPA.

---

## 9. KẾT LUẬN & BÀN GIAO

Module **AI Booking Assistant (Prompt 21)** đã được hoàn thiện đạt tiêu chuẩn cao nhất:
- Không sử dụng bất kỳ framework cấm (Laravel, React, Vue, Bootstrap, Tailwind).
- Toàn bộ backend viết bằng PHP 8.1+ MVC thuần, PDO chuẩn prepared statements.
- Trợ lý ảo AI hoạt động thông minh, đối soát 100% dữ liệu thực từ MySQL, giao diện chat tương tác trực quan (Rich Cards) và điều hướng mượt mà sang quy trình đặt lịch chính thức của website.
- Sẵn sàng bàn giao và tiếp nhận yêu cầu tiếp theo (Prompt 22).
