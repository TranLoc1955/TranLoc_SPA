# HƯỚNG DẪN SỬ DỤNG DÀNH CHO KỸ THUẬT VIÊN (STAFF USER MANUAL)
## CỔNG THÔNG TIN KỸ THUẬT VIÊN TRỊ LIỆU — TranLoc SPA PORTAL

**Phân hệ:** Staff Portal (`/staff/*`)  
**Phiên bản:** 1.0.0 Production Ready  
**Đối tượng áp dụng:** Kỹ thuật viên Spa, Chuyên viên Trị liệu & Nhân viên Dịch vụ TranLoc SPA (CONG TY TNHH CNPM SPA)  

---

## MỤC LỤC
1. [Đăng nhập tài khoản Kỹ thuật viên (Staff Login)](#1-đăng-nhập-tài-khoản-kỹ-thuật-viên-staff-login)
2. [Tổng quan Bảng điều khiển Kỹ thuật viên (Staff Dashboard)](#2-tổng-quan-bảng-điều-khiển-kỹ-thuật-viên-staff-dashboard)
3. [Xem danh sách lịch hẹn được phân công](#3-xem-danh-sách-lịch-hẹn-được-phân-công)
4. [Tìm kiếm và lọc lịch hẹn phụ trách](#4-tìm-kiếm-và-lọc-lịch-hẹn-phụ-trách)
5. [Xem chi tiết buổi trị liệu và hồ sơ khách hàng](#5-xem-chi-tiết-buổi-trị-liệu-và-hồ-sơ-khách-hàng)
6. [Quy trình cập nhật trạng thái lịch hẹn theo phân quyền RBAC](#6-quy-trình-cập-nhật-trạng-thái-lịch-hẹn-theo-phân-quyền-rbac)
7. [Xem lịch làm việc và ca trực trong tuần](#7-xem-lịch-làm-việc-và-ca-trực-trong-tuần)
8. [Cập nhật hồ sơ cá nhân và đổi mật khẩu](#8-cập-nhật-hồ-sơ-cá-nhân-và-đổi-mật-khẩu)
9. [Nguyên tắc bảo mật thông tin và dữ liệu khách hàng](#9-nguyên-tắc-bảo-mật-thông-tin-và-dữ-liệu-khách-hàng)

---

### 1. Đăng nhập tài khoản Kỹ thuật viên (Staff Login)
1. Truy cập đường dẫn: `http://localhost/login` (hoặc truy cập trực tiếp `http://localhost` trên Local, `https://your-domain.com/login` trên Production).
2. Nhập Email công vụ do Quản trị viên cấp (ví dụ: `staff@lumiere.test`, `linh.nguyen@lumiere.test`) và mật khẩu của bạn.
3. Nhấn **Đăng Nhập**. Hệ thống tự động nhận diện vai trò `staff` và chuyển hướng thẳng vào **Staff Dashboard** (`/staff/dashboard`).

### 2. Tổng quan Bảng điều khiển Kỹ thuật viên (Staff Dashboard)
Giao diện Staff Dashboard tập trung cung cấp các chỉ số ca trực trong ngày:
- **Lịch hẹn hôm nay:** Tổng số ca trị liệu cần phục vụ trong ngày.
- **Đang thực hiện (In Progress):** Buổi trị liệu đang diễn ra tại phòng dịch vụ.
- **Hoàn thành hôm nay (Completed):** Số ca trị liệu đã phục vụ xong trong ca làm việc.
- **Thông báo quan trọng từ Ban Quản lý:** Lịch hẹn mới được gán hoặc thay đổi phòng trị liệu.

### 3. Xem danh sách lịch hẹn được phân công
- Truy cập menu bên trái -> chọn **Lịch Hẹn Của Tôi** (`/staff/appointments`).
- Bảng danh sách hiển thị toàn bộ các lịch hẹn mà bạn được phân công phụ trách:
  - **Mã lịch hẹn:** Mã định danh duy nhất dạng `#LMR-7717`.
  - **Khách hàng:** Họ tên và số điện thoại khách hàng.
  - **Dịch vụ:** Tên liệu trình cụ thể kèm thời lượng (ví dụ: *Massage Trị Liệu Đá Nóng - 75 phút*).
  - **Thời gian & Địa điểm:** Giờ bắt đầu, giờ kết thúc dự kiến và Phòng trị liệu (ví dụ: *Phòng Trị Liệu 01*).
  - **Trạng thái hiện tại:** Huy hiệu màu tương ứng (*Đã xác nhận*, *Đang phục vụ*, *Hoàn thành*, *Vắng mặt*).

### 4. Tìm kiếm và lọc lịch hẹn phụ trách
Kỹ thuật viên có thể sử dụng các bộ lọc tiện lợi:
- **Lọc theo Thời gian:** *Hôm nay*, *Ngày mai*, *Tuần này*, hoặc chọn một ngày cụ thể trên lịch.
- **Lọc theo Trạng thái:** *Confirmed* (Sắp tới), *In Progress* (Đang làm), *Completed* (Đã xong), *No Show* (Khách không đến).
- **Ô tìm kiếm:** Gõ mã lịch hẹn hoặc tên khách hàng để tìm nhanh ca trực.

### 5. Xem chi tiết buổi trị liệu và hồ sơ khách hàng
- Nhấn vào mã lịch hẹn hoặc nút **Chi Tiết** để xem đầy đủ hồ sơ buổi hẹn:
  - **Ghi chú sức khỏe của khách:** Xem các lưu ý đặc biệt như *da mỏng nhạy cảm*, *dị ứng tinh dầu tràm*, *đau cơ vai phải*, *yêu cầu dùng lực nhẹ*.
  - **Thời lượng và Buffer:** Thời gian dịch vụ + 15 phút thời gian chuẩn bị phòng sạch cho lượt khách kế tiếp.
  - **Lịch sử trị liệu trước đây của khách:** Nắm bắt thói quen và sở thích của khách quen để phục vụ chu đáo nhất.

### 6. Quy trình cập nhật trạng thái lịch hẹn theo phân quyền RBAC
Kỹ thuật viên tuân thủ nghiêm ngặt máy trạng thái làm việc (State Machine) đã được lập trình tự động:

```
[Confirmed] (Đã được Lễ tân duyệt) 
      |
      |---> Kỹ thuật viên bấm: [Bắt Đầu Phục Vụ]
      v
[In Progress] (Đang trị liệu trong phòng)
      |
      |---> Kỹ thuật viên bấm: [Hoàn Tất Trị Liệu]
      v
[Completed] (Kết thúc buổi hẹn, khách rời phòng)
```

- **Bước 1 (Đón khách):** Khi khách đến và bước vào phòng trị liệu, KTV nhấn nút **Bắt Đầu Phục Vụ (Start Appointment)**. Trạng thái chuyển từ `confirmed` sang `in_progress`.
- **Bước 2 (Hoàn tất):** Sau khi hoàn thành xong liệu trình và tiễn khách, KTV nhấn nút **Hoàn Tất Dịch Vụ (Complete Appointment)** kèm ghi chú kết quả buổi trị liệu (nếu có). Trạng thái chuyển sang `completed`.
- **Trường hợp Khách không đến (No-Show):** Nếu quá giờ hẹn **30 phút** mà khách không xuất hiện và không liên lạc được, nút **Đánh Dấu Vắng Mặt (Mark No-Show)** sẽ tự động kích hoạt cho phép KTV ghi nhận khách vắng mặt để giải phóng phòng.
- *Lưu ý:* KTV không được phép tự ý chuyển lịch từ `pending` sang `confirmed` (thao tác này thuộc thẩm quyền của Lễ tân/Admin).

### 7. Xem lịch làm việc và ca trực trong tuần
- Truy cập menu **Lịch Ca Làm Việc** (`/staff/schedule`).
- KTV có thể theo dõi:
  - **Lịch cố định trong tuần:** Ca làm việc từ Thứ Hai đến Chủ Nhật (Giờ bắt đầu - Giờ kết thúc).
  - **Ngày nghỉ định kỳ:** Các ngày nghỉ trong tuần (hiển thị thẻ *Nghỉ ca*).
  - **Đơn nghỉ phép đã duyệt:** Lịch nghỉ phép có lương/không lương đã được Quản trị viên phê duyệt trên hệ thống.

### 8. Cập nhật hồ sơ cá nhân và đổi mật khẩu
- Truy cập mục **Hồ Sơ Của Tôi** (`/staff/profile`).
- Xem thông tin tài khoản, tiểu sử chuyên môn (Bio) và các chứng chỉ trị liệu được cấp phép.
- **Đổi mật khẩu:** Để đảm bảo an toàn, KTV nên đổi mật khẩu định kỳ 3 tháng/lần:
  1. Nhập Mật khẩu hiện tại.
  2. Nhập Mật khẩu mới (tối thiểu 6 ký tự, gồm chữ và số).
  3. Nhập lại Mật khẩu mới và nhấn **Cập Nhật Mật Khẩu**.

### 9. Nguyên tắc bảo mật thông tin và dữ liệu khách hàng
1. **Bảo mật tuyệt đối thông tin khách hàng:** Tuyệt đối không chụp ảnh màn hình thông tin cá nhân, số điện thoại hoặc lịch sử bệnh lý của khách hàng đưa lên mạng xã hội hoặc gửi cho bên thứ ba.
2. **Không chia sẻ tài khoản:** Mỗi chuyên viên sở hữu một tài khoản riêng gắn liền với nhật ký phục vụ và đánh giá năng lực KPI; tuyệt đối không dùng chung tài khoản với nhân viên khác.
3. **Đăng xuất khi rời quầy/máy tính:** Luôn nhấn **Đăng Xuất** khi rời khỏi máy tính dùng chung tại Spa để tránh việc người khác sử dụng tài khoản của bạn thao tác sai lệch dữ liệu.
