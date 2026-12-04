# HƯỚNG DẪN SỬ DỤNG DÀNH CHO KHÁCH HÀNG (CUSTOMER USER MANUAL)
## HỆ THỐNG QUẢN LÝ & KINH DOANH DỊCH VỤ TranLoc SPA

**Website:** TranLoc SPA – CONG TY TNHH CNPM SPA  
**Liên hệ:** Email `tranlocqb05@gmail.com` | Hotline `0778591167` | Địa chỉ `150/8 Nguyễn Như Hạnh, Thanh Khê, Đà Nẵng` (`08:00 - 20:30`)  
**Phiên bản:** 1.0.0 Production Ready  
**Đối tượng áp dụng:** Khách hàng đại chúng & Thành viên thân thiết của TranLoc SPA  

---

## MỤC LỤC
1. [Giới thiệu Website LUMIÈRE SPA](#1-giới-thiệu-website-lumière-spa)
2. [Truy cập Website](#2-truy-cập-website)
3. [Đăng ký tài khoản thành viên](#3-đăng-ký-tài-khoản-thành-viên)
4. [Đăng nhập hệ thống](#4-đăng-nhập-hệ-thống)
5. [Xem danh sách sản phẩm chăm sóc da & thư giãn](#5-xem-danh-sách-sản-phẩm-chăm-sóc-da--thư-giãn)
6. [Tìm kiếm và bộ lọc sản phẩm nâng cao](#6-tìm-kiếm-và-bộ-lọc-sản-phẩm-nâng-cao)
7. [Xem chi tiết sản phẩm](#7-xem-chi-tiết-sản-phẩm)
8. [Quản lý giỏ hàng mua sắm](#8-quản-lý-giỏ-hàng-mua-sắm)
9. [Quy trình đặt hàng (Checkout)](#9-quy-trình-đặt-hàng-checkout)
10. [Áp dụng mã giảm giá (Voucher Khuyến Mãi)](#10-áp-dụng-mã-giảm-giá-voucher-khuyến-mãi)
11. [Lựa chọn phương thức thanh toán (VietQR / COD)](#11-lựa-chọn-phương-thức-thanh-toán-vietqr--cod)
12. [Theo dõi trạng thái đơn hàng thời gian thực](#12-theo-dõi-trạng-thái-đơn-hàng-thời-gian-thực)
13. [Tra cứu lịch sử đơn hàng đã mua](#13-tra-cứu-lịch-sử-đơn-hàng-đã-mua)
14. [Xem danh sách & danh mục dịch vụ Spa](#14-xem-danh-sách--danh-mục-dịch-vụ-spa)
15. [Quy trình đặt lịch hẹn Spa trực tuyến 6 bước](#15-quy-trình-đặt-lịch-hẹn-spa-trực-tuyến-6-bước)
16. [Lựa chọn Kỹ thuật viên trị liệu hoặc Phân công tự động](#16-lựa-chọn-kỹ-thuật-viên-trị-liệu-hoặc-phân-công-tự-động)
17. [Sử dụng Trợ lý ảo Gemini AI Chatbot](#17-sử-dụng-trợ-lý-ảo-gemini-ai-chatbot)
18. [Sử dụng AI Booking Assistant (Tư vấn & Điền sẵn lịch hẹn)](#18-sử-dụng-ai-booking-assistant-tư-vấn--điền-sẵn-lịch-hẹn)
19. [Xem lịch sử và chi tiết lịch hẹn đã đặt](#19-xem-lịch-sử-và-chi-tiết-lịch-hẹn-đã-đặt)
20. [Chính sách và thao tác hủy lịch hẹn](#20-chính-sách-và-thao-tác-hủy-lịch-hẹn)
21. [Trung tâm thông báo (In-App Notifications)](#21-trung-tâm-thông-báo-in-app-notifications)
22. [Gửi đánh giá & chấm điểm sao (Sản phẩm & Dịch vụ)](#22-gửi-đánh-giá--chấm-điểm-sao-sản-phẩm--dịch-vụ)
23. [Cập nhật thông tin cá nhân](#23-cập-nhật-thông-tin-cá-nhân)

---

### 1. Giới thiệu Website TranLoc SPA
TranLoc SPA (`CONG TY TNHH CNPM SPA`, địa chỉ `150/8 Nguyễn Như Hạnh, Thanh Khê, Đà Nẵng`, mở cửa `08:00 - 20:30`) là không gian trực tuyến giúp quý khách dễ dàng trải nghiệm các dịch vụ trị liệu chăm sóc sức khỏe, dưỡng da cao cấp chuẩn Đông - Tây y kết hợp, cùng các dòng mỹ phẩm hữu cơ chiết xuất tự nhiên. Website tích hợp Trợ lý Trí tuệ Nhân tạo Google Gemini giúp tư vấn 24/7 và hỗ trợ đặt lịch hẹn thông minh.

### 2. Truy cập Website
- **Địa chỉ truy cập:** `http://localhost` (Môi trường Local — tự động mở trang Đăng nhập `/login` khi chưa đăng nhập) hoặc `https://your-domain.com` (Môi trường Production).
- Giao diện được thiết kế tương thích hoàn hảo trên Máy tính để bàn (Desktop), Máy tính bảng (Tablet) và Điện thoại di động (Smartphones).

### 3. Đăng ký tài khoản thành viên
1. Tại góc phải thanh điều hướng trên cùng, nhấn chọn nút **Đăng Ký** (hoặc truy cập `/register`).
2. Điền đầy đủ các trường thông tin:
   - **Họ và tên:** Họ tên đầy đủ của quý khách (ví dụ: *Nguyễn Thu Thủy*).
   - **Địa chỉ Email:** Email đang sử dụng để nhận thông báo và hóa đơn (ví dụ: *customer@lumiere.test*).
   - **Số điện thoại:** 10 chữ số hợp lệ dùng để nhận cuộc gọi giao hàng/xác nhận lịch.
   - **Mật khẩu:** Tối thiểu 6 ký tự bảo mật.
   - **Xác nhận mật khẩu:** Nhập lại chính xác mật khẩu phía trên.
   - Tích chọn đồng ý với Điều khoản dịch vụ và Chính sách bảo mật.
3. Nhấn **Hoàn Tất Đăng Ký**. Hệ thống sẽ thông báo thành công và chuyển hướng quý khách sang trang Đăng nhập.

### 4. Đăng nhập hệ thống
1. Nhấn nút **Đăng Nhập** trên thanh Header (hoặc truy cập `/login`).
2. Nhập **Địa chỉ Email** và **Mật khẩu** đã đăng ký.
3. Nhấn **Đăng Nhập**. Sau khi đăng nhập thành công, quý khách sẽ được chuyển đến trang cá nhân `/account` hoặc trang trước đó đang thao tác.

### 5. Xem danh sách sản phẩm chăm sóc da & thư giãn
- Trên menu chính, nhấn vào mục **Sản Phẩm** (hoặc truy cập `/products`).
- Hệ thống hiển thị các sản phẩm dưỡng da, tinh dầu, nến thơm cao cấp kèm hình ảnh sắc nét, giá bán niêm yết, dung tích và tình trạng kho hàng (*Còn hàng / Sắp hết hàng*).

### 6. Tìm kiếm và bộ lọc sản phẩm nâng cao
- **Thanh tìm kiếm:** Nhập tên sản phẩm, công dụng hoặc từ khóa (ví dụ: *tràm trà*, *hoa sen*, *dưỡng ẩm*).
- **Lọc theo Danh mục:** Chọn nhóm danh mục mong muốn (*Chăm sóc da mặt*, *Tinh dầu & Thư giãn*, *Chăm sóc cơ thể*).
- **Lọc theo Khoảng giá:** Chọn các mức giá từ dưới 300.000 đ đến trên 1.000.000 đ.
- **Sắp xếp:** Sắp xếp theo *Mới nhất*, *Giá tăng dần*, *Giá giảm dần*, *Đánh giá cao nhất*.

### 7. Xem chi tiết sản phẩm
- Nhấn vào hình ảnh hoặc tên của bất kỳ sản phẩm nào để mở trang chi tiết sản phẩm (`/products/{slug}`).
- Trang chi tiết cung cấp:
  - Bộ sưu tập hình ảnh chất lượng cao.
  - Bảng thành phần chi tiết (Ingredients).
  - Hướng dẫn sử dụng chuẩn Spa (Usage Instructions).
  - Tình trạng tồn kho thực tế.
  - Điểm đánh giá trung bình và các nhận xét từ khách hàng đã mua thực tế.

### 8. Quản lý giỏ hàng mua sắm
1. Tại trang chi tiết sản phẩm, chọn số lượng mong muốn và nhấn **Thêm Vào Giỏ Hàng**.
2. Biểu tượng Giỏ hàng trên thanh Header sẽ tự động cập nhật số lượng món đồ.
3. Nhấn vào biểu tượng giỏ hàng (hoặc truy cập `/cart`) để xem danh sách món hàng đã chọn:
   - Tăng/giảm số lượng từng món.
   - Xóa bỏ sản phẩm không muốn mua.
   - Xem tổng tiền tạm tính (Subtotal).

### 9. Quy trình đặt hàng (Checkout)
1. Tại trang giỏ hàng `/cart`, nhấn nút **Tiến Hành Thanh Toán** để chuyển sang trang `/checkout`.
2. Kiểm tra hoặc điền thông tin giao hàng:
   - Họ tên người nhận.
   - Số điện thoại liên hệ.
   - Địa chỉ chi tiết (Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố).
   - Ghi chú giao hàng (ví dụ: *Giao trong giờ hành chính, gọi trước 15 phút*).

### 10. Áp dụng mã giảm giá (Voucher Khuyến Mãi)
1. Tại khung **Mã Giảm Giá** ở cột tóm tắt đơn hàng, nhập mã voucher (ví dụ: `WELCOME20`, `LUMIERE20`).
2. Nhấn **Áp Dụng**.
3. Hệ thống sẽ kiểm tra hạn mức và trừ trực tiếp số tiền chiết khấu vào tổng thanh toán. Nếu đơn hàng chưa đủ điều kiện (ví dụ: chưa đạt giá trị tối thiểu), hệ thống sẽ hiển thị lý do cụ thể.

### 11. Lựa chọn phương thức thanh toán (VietQR / COD)
Quý khách lựa chọn 1 trong 2 phương thức:
- **Thanh toán khi nhận hàng (COD):** Quý khách thanh toán tiền mặt trực tiếp cho nhân viên bưu tá khi nhận kiện hàng.
- **Chuyển khoản ngân hàng (VietQR Chuyển Khoản Tự Động):**
  1. Chọn *Chuyển khoản ngân hàng*, nhấn **Hoàn Tất Đặt Hàng**.
  2. Hệ thống chuyển hướng quý khách đến trang thanh toán VietQR (`/account/orders/{id}/payment`).
  3. Mở ứng dụng Ngân hàng số trên điện thoại, quét mã QR hiển thị trên màn hình. Mã QR đã điền sẵn số tài khoản VietComBank (`1036646124` - `TRAN VAN LOC`, chi nhánh Đà Nẵng), số tiền chính xác và cú pháp chuyển khoản `Tran Loc SPA ORD-XXXX`.
  4. Sau khi chuyển tiền, quý khách tải ảnh chụp màn hình biên lai chuyển tiền lên mục **Tải Ảnh Xác Nhận Chuyển Khoản** và nhấn **Gửi Thông Báo Cho Spa**.

### 12. Theo dõi trạng thái đơn hàng thời gian thực
Đơn hàng sẽ trải qua 5 trạng thái minh bạch:
1. `pending`: Đang chờ Spa kiểm tra tồn kho và đối soát.
2. `confirmed`: Đơn hàng đã được xác nhận thành công.
3. `processing`: Đang đóng gói và niêm phong kiện hàng.
4. `shipping`: Đơn hàng đang được shipper giao tới quý khách.
5. `delivered`: Đã giao hàng thành công.

### 13. Tra cứu lịch sử đơn hàng đã mua
- Truy cập menu cá nhân -> chọn **Đơn Hàng Của Tôi** (`/account/orders`).
- Quý khách có thể xem toàn bộ danh sách đơn hàng trong quá khứ, lọc theo trạng thái và nhấn nút **Xem Chi Tiết** để xem danh sách sản phẩm snapshot, hóa đơn tài chính và biên nhận thanh toán.

### 14. Xem danh sách & danh mục dịch vụ Spa
- Nhấn chọn mục **Dịch Vụ** trên thanh menu chính (hoặc truy cập `/services`).
- Hệ thống phân nhóm rõ ràng theo các liệu trình:
  - *Chăm sóc & Điều trị da mặt chuyên sâu.*
  - *Massage body trị liệu đá nóng & bấm huyệt đả thông kinh lạc.*
  - *Liệu pháp tẩy tế bào chết & ủ dưỡng thảo mộc toàn thân.*
- Mỗi dịch vụ hiển thị rõ thời lượng (phút), giá niêm yết và quy trình thực hiện.

### 15. Quy trình đặt lịch hẹn Spa trực tuyến 6 bước
Truy cập trang **Đặt Lịch Hẹn** (`/booking`), hệ thống dẫn dắt quý khách qua Wizard 6 bước thuận tiện:
- **Bước 1: Chọn dịch vụ:** Chọn 1 hoặc nhiều liệu trình mong muốn (tổng thời lượng và tổng tiền sẽ được tự động cộng dồn).
- **Bước 2: Chọn chuyên viên trị liệu:** Chọn đích danh kỹ thuật viên yêu thích hoặc chọn *Hệ thống tự động phân công tối ưu*.
- **Bước 3: Chọn ngày trị liệu:** Chọn ngày trong vòng 30 ngày tới.
- **Bước 4: Chọn khung giờ còn trống:** Các khung giờ hiển thị xanh là khung giờ hoàn toàn khả dụng (hệ thống đã tự động tính toán thời gian liệu trình và 15 phút thời gian đệm phục hồi chuẩn).
- **Bước 5: Điền thông tin cá nhân & Ghi chú:** Họ tên, số điện thoại, tình trạng sức khỏe đặc biệt (da nhạy cảm, đang mang thai, đau mỏi vai gáy,...).
- **Bước 6: Xác nhận & Đặt chỗ:** Xem lại thông tin tóm tắt và nhấn **Xác Nhận Đặt Lịch**.

### 16. Lựa chọn Kỹ thuật viên trị liệu hoặc Phân công tự động
- Khi chọn đích danh chuyên viên (ví dụ: *Nguyễn Mai Linh*, *Trần Thu Hà*), quý khách có thể xem hồ sơ kinh nghiệm, số năm tay nghề, xếp hạng sao và các dịch vụ mà chuyên viên có chứng chỉ đảm nhận.
- Nếu chọn *Tự động phân công*, thuật toán thông minh sẽ tự động ghép nối với kỹ thuật viên xuất sắc nhất đang có lịch trống tại khung giờ quý khách chọn.

### 17. Sử dụng Trợ lý ảo Gemini AI Chatbot
1. Nhấn vào biểu tượng **Chatbot Bong Bóng Nổi (TranLoc AI)** ở góc dưới cùng bên phải màn hình.
2. Khung chat sang trọng mở ra, quý khách có thể trò chuyện tự nhiên bằng tiếng Việt:
   - *Hỏi về công dụng sản phẩm dưỡng ẩm hoa trà.*
   - *Hỏi về liệu trình massage nào phù hợp với dân văn phòng ngồi nhiều đau mỏi lưng.*
   - *So sánh dịch vụ massage đá nóng và chăm sóc da mặt hoa sen.*
   - *Tra cứu mã đơn hàng ORD-8825 hoặc mã lịch hẹn LMR-7717.*
3. Chatbot sẽ phản hồi tức thì với thông tin thực tế từ cơ sở dữ liệu Spa kèm các thẻ sản phẩm/dịch vụ trực quan.

### 18. Sử dụng AI Booking Assistant (Tư vấn & Điền sẵn lịch hẹn)
- Khi trò chuyện với Chatbot, quý khách có thể nhắn: *"Tôi muốn đặt lịch massage đá nóng chiều thứ 7"*.
- AI Booking Assistant sẽ:
  1. Nhận diện dịch vụ tương ứng và lọc kỹ thuật viên phù hợp.
  2. Kiểm tra các slot giờ còn trống trong thứ 7 tới.
  3. Hiển thị thẻ tóm tắt lịch hẹn đề xuất.
  4. Cung cấp nút bấm một chạm **Tiếp Tục Đặt Lịch Trực Tuyến**. Khi quý khách nhấn vào nút này, hệ thống sẽ mở trang `/booking` với dịch vụ, chuyên viên và ngày giờ đã được điền sẵn 100%, quý khách chỉ việc xác nhận mà không cần thao tác lại từ đầu.

### 19. Xem lịch sử và chi tiết lịch hẹn đã đặt
- Truy cập trang cá nhân -> chọn **Lịch Hẹn Của Tôi** (`/account/appointments`).
- Quý khách có thể xem chi tiết: Mã đặt chỗ (`LMR-XXXX`), danh sách dịch vụ, tên kỹ thuật viên phụ trách, phòng trị liệu được xếp, ngày giờ và tình trạng lịch hẹn (*Chờ duyệt / Đã xác nhận / Đang diễn ra / Hoàn tất / Đã hủy*).

### 20. Chính sách và thao tác hủy lịch hẹn
- **Chính sách:** Quý khách được phép hủy lịch hẹn trực tuyến miễn phí trước giờ hẹn tối thiểu **02 tiếng**.
- **Cách thực hiện:** Truy cập chi tiết lịch hẹn tại `/account/appointments/{id}`, nếu lịch hẹn đang ở trạng thái `pending` hoặc `confirmed` và cách giờ bắt đầu trên 2 tiếng, nút **Hủy Lịch Hẹn** màu đỏ sẽ khả dụng. Nhấn chọn, điền lý do và xác nhận.

### 21. Trung tâm thông báo (In-App Notifications)
- Nhấn vào biểu tượng **Chiếc Chuông Thông Báo** trên thanh Header (hoặc truy cập `/account/notifications`).
- Chuông thông báo hiển thị chấm đỏ kèm số lượng tin nhắn chưa đọc.
- Quý khách sẽ nhận được cập nhật tức thì khi:
  - Đơn hàng được xác nhận, chuyển trạng thái đóng gói hoặc bắt đầu giao.
  - Lịch hẹn được Lễ tân Spa phê duyệt hoặc đổi chuyên viên.
  - Có chương trình ưu đãi hoặc Voucher mới được cấp vào tài khoản.

### 22. Gửi đánh giá & chấm điểm sao (Sản phẩm & Dịch vụ)
- Sau khi đơn hàng chuyển sang trạng thái `delivered` hoặc buổi trị liệu Spa hoàn tất `completed`, quý khách có thể gửi cảm nhận để nhận thêm điểm thưởng tích lũy:
  1. Truy cập mục **Đánh Giá Của Tôi** (`/account/reviews`).
  2. Chọn sản phẩm hoặc buổi trị liệu muốn đánh giá.
  3. Chọn số sao từ 1 đến 5 sao và viết lời chia sẻ chân thực.
  4. Nhấn **Gửi Đánh Giá**. Nhận xét sẽ được kiểm duyệt và hiển thị công khai trên website.

### 23. Cập nhật thông tin cá nhân
- Truy cập trang **Tài Khoản** (`/account`).
- Quý khách có thể xem thông tin thành viên, đổi số điện thoại liên hệ, cập nhật địa chỉ giao hàng mặc định hoặc thay đổi mật khẩu định kỳ để nâng cao tính bảo mật.
