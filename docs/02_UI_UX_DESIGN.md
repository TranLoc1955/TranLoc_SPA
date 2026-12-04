# TÀI LIỆU QUY CHUẨN THIẾT KẾ GIAO DIỆN & TRẢI NGHIỆM NGƯỜI DÙNG (UI/UX DESIGN & DESIGN SYSTEM)
## HỆ THỐNG QUẢN LÝ DỊCH VỤ SPA & THƯƠNG MẠI ĐIỆN TỬ — LUMIÈRE SPA

---

### BẢNG THEO DÕI LỊCH SỬ THAY ĐỔI TÀI LIỆU

| Phiên bản | Ngày cập nhật | Người thực hiện | Mô tả nội dung thay đổi |
| :--- | :--- | :--- | :--- |
| **1.0.0** | 09/11/2026 | Senior UI/UX Designer / Design System Architect | Khởi tạo hệ thống Design System và thiết kế chi tiết cho LUMIÈRE SPA |
| **1.1.0** | 09/11/2026 | Senior UI/UX Designer / Design System Architect | **Rà soát & Tinh chỉnh (Prompt 02.1)**:<br>- Thống nhất quy trình Đặt lịch 6 bước xuyên suốt toàn bộ tài liệu và thiết bị.<br>- Nâng cấp chuẩn Accessibility WCAG 2.1 AA (Tương phản nút Gold, focus trap cho Modal/Dropdown).<br>- Quy định bảo mật thông tin thể trạng/ghi chú khách hàng (Optional, nội bộ, không chẩn đoán y khoa).<br>- Đánh dấu rõ ràng Dữ liệu minh họa (Mock Data Disclaimer).<br>- Phân loại phạm vi triển khai: Core (v1.0), Optional và Future Enhancement.<br>- Chuẩn hóa trạng thái Đơn hàng và Lịch hẹn 100% đồng bộ với SRS. |

---

## MỤC LỤC

1. [Design Overview](#1-design-overview)
   - 1.1. [Triết lý thiết kế (Design Philosophy)](#11-triết-lý-thiết-kế-design-philosophy)
   - 1.2. [Những nguyên tắc kiên quyết loại trừ (Anti-Patterns)](#12-những-nguyên-tắc-kiên-quyết-loại-trừ-anti-patterns)
   - 1.3. [Phân cấp phạm vi tính năng giao diện (UI Scope & Feasibility)](#13-phân-cấp-phạm-vi-tính-năng-giao-diện-ui-scope--feasibility)
   - 1.4. [Quy định về dữ liệu minh họa (Mock Data Disclaimer)](#14-quy-định-về-dữ-liệu-minh-họa-mock-data-disclaimer)
2. [Brand Identity](#2-brand-identity)
3. [Color System](#3-color-system)
4. [Typography System](#4-typography-system)
5. [Spacing & Layout System](#5-spacing--layout-system)
6. [UI Component Library](#6-ui-component-library)
7. [Customer Website Design](#7-customer-website-design)
8. [Product & E-commerce Design](#8-product--e-commerce-design)
9. [Spa Service & Booking Experience Design (Quy trình 6 bước chuẩn)](#9-spa-service--booking-experience-design-quy-trình-6-bước-chuẩn)
10. [Customer Account Design](#10-customer-account-design)
11. [AI Chatbot UI Design (Luxury Concierge)](#11-ai-chatbot-ui-design-luxury-concierge)
12. [Admin Dashboard Design](#12-admin-dashboard-design)
13. [Staff Dashboard Design](#13-staff-dashboard-design)
14. [Responsive Design Specifications](#14-responsive-design-specifications)
15. [Accessibility & Usability (WCAG 2.1 AA)](#15-accessibility--usability-wcag-21-aa)
16. [Bảo mật thông tin cá nhân & Ghi chú sức khỏe khách hàng](#16-bảo-mật-thông-tin-cá-nhân--ghi-chú-sức-khỏe-khách-hàng)
17. [Image Guidelines & Photography Art Direction](#17-image-guidelines--photography-art-direction)
18. [Design Consistency Rules (DOs & DONTs)](#18-design-consistency-rules-dos--donts)
19. [Câu hỏi mở & Điểm cần làm rõ (Open Questions)](#19-câu-hỏi-mở--điểm-cần-làm-rõ-open-questions)

---

## 1. DESIGN OVERVIEW

### 1.1. Triết lý thiết kế (Design Philosophy)
Hệ thống giao diện **LUMIÈRE SPA** được định hình dựa trên sự hòa quyện giữa ba trường phái mỹ thuật:
1. **Luxury Wellness (Sức khỏe & Thư thái thượng lưu)**: Tạo ra không gian thị giác êm dịu, khơi gợi cảm giác an yên, phục hồi năng lượng và chữa lành ngay từ những tương tác đầu tiên trên màn hình.
2. **Minimalist (Tối giản tinh tế)**: Loại bỏ triệt để các chi tiết trang trí dư thừa, đường viền rối rắm hoặc màu sắc chói lọi; tập trung tuyệt đối vào khoảng trắng (whitespace) và tính rõ ràng của thông tin.
3. **Editorial & Elegant (Tính thẩm mỹ tạp chí thời trang)**: Tỷ lệ bố cục hình ảnh và nghệ thuật sắp chữ (Typography) được trau chuốt như một ấn phẩm phong cách sống cao cấp, tôn vinh đẳng cấp của thương hiệu.

### 1.2. Những nguyên tắc kiên quyết loại trừ (Anti-Patterns)
Để bảo tồn tính thẩm mỹ cao cấp và trải nghiệm tĩnh lặng của thương hiệu Spa:
- **KHÔNG sử dụng Dark Theme làm mặc định**: Nền tảng Spa hướng tới sự tinh khiết, thư thái và ngập tràn ánh sáng tự nhiên.
- **KHÔNG thiết kế Dashboard sặc sỡ**: Tránh bảng điều khiển nhiều màu neon, biểu đồ rối mắt. Admin và Staff Dashboard sử dụng bảng màu nhã nhặn, ưu tiên độ tương phản cao và hiệu quả xử lý dữ liệu.
- **KHÔNG mang dáng dấp E-commerce giá rẻ / đại trà**: Tuyệt đối không dùng badge giảm giá đỏ chót, đồng hồ đếm ngược nhấp nháy (countdown flash-sale) gây áp lực tâm lý mua sắm vội vã.
- **KHÔNG sử dụng hiệu ứng chuyển động phức tạp**: Các hiệu ứng hover, chuyển trang và mở modal chỉ dùng transition dịu nhẹ (từ 200ms đến 300ms với đường cong `ease-out`), tuyệt đối không dùng hiệu ứng nảy bật (bounce), xoay tròn làm gián đoạn trải nghiệm thư giãn.

### 1.3. Phân cấp phạm vi tính năng giao diện (UI Scope & Feasibility)

Để đảm bảo tiến độ triển khai thực tế bằng HTML, CSS, JavaScript thuần và không làm phình to dự án, toàn bộ thành phần giao diện được phân loại rõ ràng:

| Phân loại | Định nghĩa | Danh sách các thành phần áp dụng |
| :--- | :--- | :--- |
| **Core (Bắt buộc v1.0)** | Các thành phần cốt lõi bắt buộc phải có để vận hành đầy đủ nghiệp vụ theo SRS. | - Layout chuẩn: Header, Navigation, Footer, Drawer Menu Mobile.<br>- Lưới sản phẩm & dịch vụ tĩnh tỷ lệ chuẩn, phân trang chuẩn.<br>- **Quy trình đặt lịch 6 bước** đầy đủ trạng thái slot.<br>- Giỏ hàng, Form Checkout (COD & VietQR thủ công), Chi tiết đơn hàng.<br>- Bảng dữ liệu Admin (Data Table), Tìm kiếm/Lọc cơ bản, Modal xác nhận xóa, Phân trang.<br>- Staff Dashboard: Thẻ ca trực, Danh sách lịch hẹn, 2 nút hành động lớn.<br>- Chatbot Widget nổi chuẩn: Tin nhắn text/markdown, thẻ card gợi ý đặt lịch.<br>- Hệ thống thẻ trạng thái (Status Badges) đồng bộ 100% với SRS.<br>- Hình ảnh tĩnh chụp studio chuẩn Luxury Wellness (Hero Banner ảnh tĩnh). |
| **Optional (v1.0 nếu kịp)** | Có thể triển khai nếu còn thời gian, nếu không sẽ dùng giải pháp đơn giản thay thế. | - Mini Slide Cart Drawer (Giải pháp thay thế: Chuyển hướng trực tiếp tới trang `/cart`).<br>- Thanh trượt khoảng giá trực quan (Price Slider - Giải pháp thay thế: Dropdown chọn khoảng giá).<br>- Gợi ý câu hỏi nhanh (Quick Question Chips) dạng Carousel trượt ngang trên Mobile. |
| **Future Enhancement (v2.0)**| Tạm hoãn sang phiên bản sau, không đưa vào v1.0 để tránh phức tạp hóa mã nguồn. | - Video Hero Background tự động phát.<br>- Hiệu ứng kính mờ nặng (Heavy Glassmorphism backdrop-blur nhiều lớp).<br>- Kính lúp phóng to ảnh sản phẩm (Zoom Lens plugin).<br>- Biểu đồ tương tác đa chiều thời gian thực phức tạp trên Admin.<br>- Hiệu ứng Parallax cuộn trang sâu. |

### 1.4. Quy định về dữ liệu minh họa (Mock Data Disclaimer)

> [!NOTE]
> **QUY ĐỊNH BẮT BUỘC VỀ DỮ LIỆU MINH HỌA (MOCK DATA)**:
> Mọi thông tin xuất hiện trong các ví dụ giao diện, wireframe và kịch bản dưới đây (bao gồm: mức giá như `650.000 đ`, `1.200.000 đ`; tên nhân viên như *Mai Phương*, *Thu Hà*; tên khách hàng như *Hoàng Yến*, *Lan Anh*; mã đơn hàng như `ORD-20261109-082`; mã lịch hẹn như `BK-20261109-041`; mã voucher như `WELCOME20`; khung giờ mở cửa `08:30 - 20:30` và thông tin tài khoản ngân hàng) **hoàn toàn là DỮ LIỆU MINH HỌA** nhằm trực quan hóa bố cục thiết kế.
> 
> Trong hệ thống thực tế khi kết nối Backend:
> 1. Toàn bộ giá, tên liệu trình, thông tin KTV, tồn kho và voucher phải được truy xuất động từ cơ sở dữ liệu MySQL.
> 2. Lập trình viên và người vận hành tuyệt đối không hardcode các giá trị này vào mã nguồn giao diện.

---

## 2. BRAND IDENTITY

- **Tên thương hiệu**: LUMIÈRE SPA (Lấy cảm hứng từ ánh sáng và sự tái sinh tinh khôi).
- **Đặc trưng tính cách thương hiệu**: Tinh tế (Sophisticated), Tĩnh lặng (Serene), Chân thực (Authentic), Độc bản (Exclusive).
- **Logo Spec**:
  - Dạng Wordmark: Chữ hoa thanh mảnh, khoảng cách chữ rộng (`letter-spacing: 0.18em`), sử dụng font serif cao cấp `Cormorant Garamond` hoặc `Playfair Display`.
  - Biểu tượng phụ (Monogram/Submark): Chữ **L** cách điệu kết hợp cánh hoa sen hoặc giọt tinh dầu thảo mộc tối giản.
- **Tone of Voice (Ngữ điệu thương hiệu)**: Nhã nhặn, ân cần, tôn trọng, giàu tính chuyên môn chăm sóc da và trị liệu thể chất.

---

## 3. COLOR SYSTEM

Bảng màu của LUMIÈRE SPA lấy cảm hứng từ các nguyên tố thiên nhiên tại Spa: Đá muối khoáng, thảo mộc xô thơm (Sage), gỗ tếch và ánh kim Champagne quý phái.

```mermaid
flowchart LR
    Cream["Cream / Ivory\n#FDFBF7\nNền chính"] --- Sage["Sage Green\n#6A8D73\nThương hiệu chính"]
    Sage --- Olive["Deep Olive\n#344336\nTiêu đề & Nhấn tối"]
    Olive --- Beige["Warm Beige\n#F5EFE6\nBề mặt phụ"]
    Beige --- Gold["Champagne Gold\n#C4A470\nĐiểm nhấn cao cấp"]
    Gold --- Charcoal["Charcoal\n#242625\nChữ chính"]
```

### 3.1. Bảng màu thương hiệu và Bề mặt (Core & Surface Colors)

| Nhóm màu | Tên mã Token | Mã HEX | RGB | Mục đích sử dụng |
| :--- | :--- | :--- | :--- | :--- |
| **Primary Background** | `--color-bg-primary` | `#FDFBF7` | `rgb(253, 251, 247)` | Màu nền chính toàn trang (Cream/Ivory dịu mắt). |
| **Secondary Background**| `--color-bg-secondary`| `#F5EFE6` | `rgb(245, 239, 230)` | Màu nền phân tách section, footer, dải thông điệp. |
| **Surface / Card** | `--color-surface` | `#FFFFFF` | `rgb(255, 255, 255)` | Bề mặt nổi: Card sản phẩm, thẻ dịch vụ, modal. |
| **Surface Accent** | `--color-surface-soft` | `#EFE8DE` | `rgb(239, 232, 222)` | Bề mặt phụ: Thẻ tóm tắt đơn hàng, input background. |
| **Primary Brand** | `--color-primary` | `#6A8D73` | `rgb(106, 141, 115)` | Màu Sage Green: Nút bấm phụ, icon điểm nhấn, badge. |
| **Primary Dark / Olive** | `--color-primary-dark` | `#344336` | `rgb(52, 67, 54)` | Màu Deep Olive: Tiêu đề H1/H2, nút bấm chính (CTA), sidebar admin. |
| **Champagne Gold** | `--color-accent-gold` | `#C4A470` | `rgb(196, 164, 112)` | Điểm xuyết viền thẻ, đánh giá sao, icon voucher, nền nút Gold. |

### 3.2. Màu chữ và Phân cấp nội dung (Typography Colors)

| Tên mã Token | Mã HEX | Tỷ lệ tương phản trên `#FDFBF7` | Đạt chuẩn WCAG 2.1 | Ứng dụng |
| :--- | :--- | :--- | :--- | :--- |
| `--color-text-main` | `#242625` | **13.8:1** | **AAA** (> 7:1) | Văn bản chính, tiêu đề sản phẩm, giá niêm yết, nội dung bài viết. |
| `--color-text-muted` | `#595C5A` | **5.8:1** | **AA** (> 4.5:1) | Mô tả phụ, nhãn phụ, ngày tháng, breadcrumb (Đã tinh chỉnh tối hơn để bảo đảm tương phản). |
| `--color-text-light` | `#767A77` | **4.5:1** | **AA** (Vừa đủ 4.5:1)| Placeholder ô nhập (Đã nâng sắc độ để đạt đúng 4.5:1). |
| `--color-text-inverse` | `#FFFFFF` | N/A (Trên nền Deep Olive) | **AAA** (11.2:1) | Chữ trắng trên nền button Deep Olive `#344336`. |
| `--color-text-gold-btn`| `#242625` | N/A (Trên nền Gold `#C4A470`) | **AA** (6.3:1) | **Bắt buộc dùng chữ Charcoal trên nền nút Champagne Gold** (Tuyệt đối không dùng chữ trắng trên nền Gold vì tương phản chỉ đạt 2.2:1 - Vi phạm WCAG). |

### 3.3. Đường viền và Phân cách (Borders & Dividers)

| Tên mã Token | Mã HEX | Ứng dụng |
| :--- | :--- | :--- |
| `--color-border-subtle` | `#EBE4D8` | Đường kẻ mờ phân tách giữa các mục danh sách, divider thanh mảnh. |
| `--color-border-default` | `#DDD4C5` | Viền mặc định của Card, Input, Table header. |
| `--color-border-focus` | `#6A8D73` | Viền khi Input/Button nhận focus hoặc trạng thái đang chọn (Active). |

### 3.4. Màu sắc chức năng (Semantic Colors)
Màu thông báo được điều chỉnh sắc độ nhẹ nhàng (Desaturated) để không phá vỡ không gian thư giãn của Spa, luôn đi kèm **Icon** và **Chữ mô tả rõ nghĩa**:

| Trạng thái | Mã Token | Mã HEX | Mô tả & Ứng dụng |
| :--- | :--- | :--- | :--- |
| **Success** | `--color-success` | `#3E694D` | Thành công: Đặt lịch thành công, đơn hàng đã giao (`delivered`). (Tương phản 5.2:1) |
| **Warning** | `--color-warning` | `#965F22` | Cảnh báo: Sắp hết lịch trống, tồn kho dưới 5 sản phẩm. (Tương phản 4.8:1) |
| **Danger / Error**| `--color-danger` | `#8F3535` | Lỗi / Hủy: Đơn bị hủy, xung đột giờ hẹn, hết hàng. (Tương phản 5.6:1) |
| **Info** | `--color-info` | `#3D5B6A` | Thông tin: Trạng thái đang xử lý (`processing`), hướng dẫn thanh toán. (Tương phản 5.5:1) |

---

## 4. TYPOGRAPHY SYSTEM

### 4.1. Phân bổ Font chữ (Font Pairing)
- **Display & Headings (Tiêu đề)**: `Cormorant Garamond` (Ưu tiên) kết hợp `Playfair Display` (Fallback). Mang lại vẻ đẹp cổ điển, đẳng cấp, thanh lịch và giàu tính nghệ thuật.
- **Body & Functional UI (Nội dung & Giao diện)**: `Inter` (Google Fonts). Đem lại khả năng đọc hoàn hảo trên mọi kích thước màn hình, độ cao x-height lớn, hỗ trợ tiếng Việt có dấu đầy đủ và sắc nét.

### 4.2. Thang kích thước chữ (Type Scale)

| Token Tên gọi | Font Family | Kích cỡ (Desktop) | Kích cỡ (Mobile) | Line Height | Font Weight | Letter Spacing | Phạm vi áp dụng |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `display-1` | Cormorant Garamond | 56px (3.5rem) | 38px (2.375rem) | 1.15 | 500 (Medium) | -0.02em | Hero Heading trang chủ, đại tiệc thương hiệu |
| `h1` | Cormorant Garamond | 42px (2.625rem) | 30px (1.875rem) | 1.25 | 600 (SemiBold)| -0.01em | Tiêu đề trang chính (Dịch vụ, Cửa hàng, Giới thiệu) |
| `h2` | Cormorant Garamond | 32px (2.0rem) | 24px (1.5rem) | 1.3 | 600 (SemiBold)| 0.0em | Tiêu đề Section, Tên sản phẩm chi tiết |
| `h3` | Cormorant Garamond | 24px (1.5rem) | 20px (1.25rem) | 1.35 | 600 (SemiBold)| 0.0em | Tên thẻ dịch vụ, tiêu đề card, tiêu đề widget |
| `h4` | Inter | 18px (1.125rem) | 16px (1.0rem) | 1.4 | 600 (SemiBold)| 0.0em | Tiêu đề bảng biểu, tiêu đề nhóm thông tin nhỏ |
| `body-large` | Inter | 18px (1.125rem) | 16px (1.0rem) | 1.6 | 400 (Regular) | 0.0em | Lời dẫn đầu trang, mô tả ngắn nổi bật |
| `body-regular`| Inter | 15px (0.9375rem)| 15px (0.9375rem)| 1.6 | 400 (Regular) | 0.0em | Văn bản đọc chính, mô tả sản phẩm, nội dung chat |
| `body-small` | Inter | 13px (0.8125rem)| 13px (0.8125rem)| 1.5 | 400 (Regular) | 0.01em | Ghi chú, chú thích ảnh, thời lượng dịch vụ |
| `caption` | Inter | 12px (0.75rem) | 11px (0.6875rem)| 1.4 | 500 (Medium) | 0.03em | Meta tag, trạng thái đơn hàng, ngày đăng đánh giá |
| `button` | Inter | 13px (0.8125rem)| 13px (0.8125rem)| 1.0 | 600 (SemiBold)| 0.08em (Uppercase)| Chữ trong nút bấm chính/phụ |
| `nav-link` | Inter | 14px (0.875rem) | 15px (0.9375rem)| 1.0 | 500 (Medium) | 0.04em | Menu chính trên thanh điều hướng |

---

## 5. SPACING & LAYOUT SYSTEM

### 5.1. Thang khoảng cách 8-Point Grid (Spacing Scale)
Dựa trên hệ thống lưới 8px tiêu chuẩn, đảm bảo nhịp điệu thị giác (Vertical Rhythm) hài hòa:

```text
4px (xxs)  -> Padding badge, icon gap nhỏ
8px (xs)   -> Khoảng cách icon và chữ, padding nút nhỏ
12px (sm)  -> Padding ô input, khoảng cách giữa các trường nhỏ
16px (md)  -> Padding mặc định card, khoảng cách giữa các phần tử form
24px (lg)  -> Khoảng cách giữa các cột, padding modal vừa
32px (xl)  -> Padding thẻ lớn, khoảng cách giữa các nhóm component
48px (2xl) -> Khoảng cách giữa các khối nội dung bên trong section
64px (3xl) -> Khoảng cách section trên thiết bị Mobile/Tablet
96px (4xl) -> Khoảng cách section chuẩn trên màn hình Desktop (Thoáng đãng)
128px (5xl)-> Khoảng cách giữa các khối Hero thương hiệu cao cấp
```

### 5.2. Kích thước khung chứa (Container Widths)
- **Container Max-Width (Desktop)**: `1200px` (Tối ưu để mắt người đọc không bị mỏi khi quét nội dung).
- **Container Narrow (Đọc bài / Đặt lịch / Checkout)**: `860px` (Tạo sự tập trung cao độ, tránh xao nhãng).
- **Padding an toàn hai bên (Gutter Padding)**:
  - Desktop (>1200px): `40px`
  - Tablet (768px - 1199px): `32px`
  - Mobile (<768px): `20px`

### 5.3. Độ cong góc (Border Radius Scale)
Định hướng Minimalist sang trọng không sử dụng góc bo tròn quá tròn như ứng dụng trẻ em (tránh bo tròn dạng bubble), mà dùng góc bo nhẹ thanh tao:
- `radius-none`: `0px` (Dùng cho ảnh nghệ thuật dạng khung tranh cổ điển).
- `radius-sm`: `4px` (Dùng cho Badge nhỏ, Tag danh mục, Checkbox).
- `radius-md`: `8px` (Dùng cho Button, Input, Dropdown menu, Card viền mỏng).
- `radius-lg`: `14px` (Dùng cho Modal, Box chat widget, Floating panel).
- `radius-full`: `9999px` (Dùng cho Avatar tròn, Nút tròn icon bấm nhanh).

### 5.4. Đổ bóng mềm mại (Elevation & Shadows)
Sử dụng bóng mờ khuếch tán diện rộng với độ trong suốt thấp, pha sắc tố Deep Olive thay vì màu đen nguyên chất:
- **Level 1 (Subtle / Card nghỉ)**: `0 2px 10px rgba(52, 67, 54, 0.04)`
- **Level 2 (Hover Card / Dropdown)**: `0 8px 24px rgba(52, 67, 54, 0.08)`
- **Level 3 (Modal / Floating Chat Widget)**: `0 16px 48px rgba(52, 67, 54, 0.12)`

---

## 6. UI COMPONENT LIBRARY

Dưới đây là đặc tả quy chuẩn cho các thành phần dùng chung trên toàn hệ thống:

### 6.1. Nhóm Điều hướng (Header, Navigation, Footer, Breadcrumb, Tabs, Pagination)
1. **Header & Navigation**:
   - *Cấu trúc*: Chiều cao cố định `80px` trên Desktop (co lại `64px` khi cuộn trang - Sticky Background `#FDFBF7` kèm đường viền mảnh 1px `#DDD4C5`).
   - *Thành phần*: Logo căn trái/giữa, Menu chính căn giữa, Khối tiện ích bên phải (Icon tìm kiếm, Giỏ hàng có Badge số lượng, Nút tài khoản/Đăng nhập).
   - *Trạng thái Nav*: Link thường có màu `#242625`, khi Hover hoặc Active đổi sang `#6A8D73` kèm gạch chân siêu mảnh (1px) cách chữ 6px.
2. **Breadcrumb**:
   - *Cấu trúc*: `Trang chủ / Sản phẩm / [Tên sản phẩm]`, ngăn cách bởi dấu gạch chéo `/` màu `#767A77`. Font `caption`, màu chữ phụ, không gây xao nhãng nội dung chính.
3. **Tabs Component**:
   - *Cấu trúc*: Đường line tối giản. Tab đang kích hoạt có chữ in đậm nhẹ, màu `#344336`, bên dưới có thanh gạch chân màu `#C4A470` (Champagne Gold) cao 2px.
4. **Pagination (Phân trang)**:
   - *Cấu trúc*: Nút số trang hình vuông bo góc nhẹ (36x36px). Nút kích hoạt có nền `#344336` chữ trắng. Nút thường nền trong suốt viền `#DDD4C5`. Nút Trước/Sau sử dụng icon mũi tên thanh mảnh.

### 6.2. Nhóm Tương tác (Buttons)

| Loại Button | Cấu trúc & Kiểu dáng | Trạng thái (Default / Hover / Disabled) | Ứng dụng |
| :--- | :--- | :--- | :--- |
| **Primary Button** | Nền `#344336` (Deep Olive), chữ trắng, chữ in hoa, `letter-spacing: 0.08em`, padding `14px 28px`, bo góc `8px`. | - Default: Nền `#344336`, chữ trắng<br>- Hover: Nền `#6A8D73` (Sage Green), nhẹ nhàng nâng lên 1px<br>- Disabled: Nền `#DDD4C5`, chữ `#767A77`, chuột `not-allowed`. | CTA Đặt lịch ngay, Xác nhận đặt hàng, Hoàn thành liệu trình. |
| **Secondary Button** | Nền trong suốt, viền 1.5px `#344336`, chữ `#344336`. | - Default: Viền & chữ `#344336`<br>- Hover: Nền `#344336`, chữ trắng<br>- Disabled: Viền `#DDD4C5`, chữ `#767A77`. | Xem chi tiết, Tiếp tục mua sắm, Hủy bỏ. |
| **Gold Accent Button**| Nền `#C4A470` (Gold), **chữ Charcoal `#242625` (Đạt chuẩn WCAG 6.3:1)**, SemiBold. | - Default: Nền `#C4A470`, chữ `#242625`<br>- Hover: Nền `#B3925F`, chữ `#242625`<br>- Disabled: Nền `#EFE8DE`, chữ `#767A77`. | Áp dụng ưu đãi đặc biệt, Đăng ký dịch vụ VIP. |
| **Text Button** | Không viền, không nền, chữ `#344336` gạch chân mảnh khi hover. | - Hover: Màu `#6A8D73`. | Link đọc thêm mô tả, quay lại bước trước. |

### 6.3. Nhóm Biểu mẫu (Forms & Inputs)
- **Input Text / Select / Textarea**:
  - Chiều cao: `48px` (Chuẩn công thái học ngón tay trên mobile).
  - Nền: `#FFFFFF`, viền: 1px `#DDD4C5`, bo góc `8px`, padding `0 16px`.
  - **Quy tắc Accessibility Form**: Mọi ô nhập bắt buộc phải có thẻ `<label>` hiển thị rõ ràng bên trên (màu `#242625`, font `caption`), có dấu sao `*` màu `#8F3535` cho trường bắt buộc. Tuyệt đối không dùng placeholder để thay thế nhãn trường.
  - Trạng thái Focus: Viền đổi sang `#6A8D73`, bóng hào quang nhẹ `0 0 0 3px rgba(106, 141, 115, 0.20)`.
  - Trạng thái Lỗi: Viền đổi sang `#8F3535`, hiển thị câu báo lỗi màu đỏ trầm ngay dưới ô nhập kèm icon chấm than nhỏ.
- **Checkbox & Radio**:
  - Thiết kế tối giản, kích thước 20x20px. Khi chọn, Radio có tâm điểm màu `#6A8D73`, Checkbox hiển thị dấu tích thanh mảnh màu trắng trên nền Sage Green.

### 6.4. Nhóm Thẻ hiển thị (Cards)
1. **Product Card**:
   - Tỷ lệ ảnh: `1:1` (Vuông vắn).
   - Hiệu ứng: Khi rê chuột (Hover), ảnh hơi zoom nhẹ 2% trong 300ms, nút "Thêm vào giỏ" trượt nhẹ từ dưới lên.
   - Thể hiện rõ Giá niêm yết (gạch ngang màu xám nếu có khuyến mãi) và Giá bán thực tế (Font đậm màu `#344336`).
2. **Service Card**:
   - Tỷ lệ ảnh: `16:9` hoặc `4:3` (Thể hiện không gian phòng trị liệu, ánh nến, tinh dầu thư giãn).
   - Hiển thị nổi bật: Thời lượng (ví dụ: *⏱ 60 Phút* hoặc *⏱ 90 Phút*) ngay góc ảnh.
   - Nút hành động: "Đặt lịch liệu trình".
3. **Review Card**:
   - Tên khách hàng (Họ + Tên viết tắt họ để bảo mật, ví dụ: *Lan Anh N.*), 5 ngôi sao màu Champagne Gold `#C4A470`, ngày đánh giá, tag dịch vụ đã dùng, đoạn bình luận chân thực.
4. **Appointment Card (Dành cho Khách & Staff)**:
   - Thẻ hiển thị Giờ hẹn to rõ (Ví dụ: `14:30 - 15:45`), Tên dịch vụ, Tên Kỹ thuật viên phụ trách, Badge trạng thái màu sắc quy chuẩn, nút Hủy (nếu đủ điều kiện) hoặc nút Bắt đầu (cho Staff).
5. **Order Card**:
   - Mã đơn hàng (VD: `#ORD-20261109-082`), ngày đặt, thumbnail thu nhỏ của các sản phẩm, tổng tiền thanh toán, badge trạng thái giao hàng.

### 6.5. Nhóm Phản hồi & Trạng thái (Feedback & States)
1. **Modal Dialog (Bổ sung Focus Trap & Phím tắt Esc)**:
   - Lớp phủ nền (Backdrop): Màu `#242625` với độ trong suốt `50%`.
   - Hộp thoại: Nền trắng, bo góc `14px`, bóng đổ Level 3, có nút đóng `x` thanh lịch ở góc phải trên.
   - **Quy tắc Accessibility Modal**: Khi Modal mở ra, tiêu điểm bàn phím (Focus) tự động chuyển vào bên trong modal (Focus Trap), phím `Tab` chỉ tuần hoàn trong các phần tử của Modal; nhấn phím `Escape` sẽ đóng modal ngay lập tức; khi đóng, focus trả lại đúng nút kích hoạt ban đầu.
2. **Dropdown Menu**:
   - Đóng khi người dùng bấm phím `Escape` hoặc click ra ngoài (Click Outside).
3. **Toast Notification**:
   - Xuất hiện ở góc trên bên phải màn hình (Desktop) hoặc nổi phía trên cùng (Mobile).
   - Thiết kế dạng thẻ bo góc nhỏ, có dải màu nhỏ đại diện cho trạng thái (Xanh Sage cho Thành công, Đỏ trầm cho Lỗi) kèm câu thông điệp súc tích, tự ẩn sau 4 giây.
4. **Hệ thống Badge Trạng thái (Đồng bộ 100% với SRS)**:
   - Thiết kế: Chữ nhỏ (11px), padding `4px 10px`, bo tròn góc `4px`, chữ hoa nhẹ. **Luôn đi kèm Icon trạng thái + Chữ mô tả rõ nghĩa**, không chỉ biểu đạt bằng màu:

   *Trạng thái Lịch hẹn (Appointments):*
   - `Pending`: Icon đồng hồ cát, Nền vàng nhạt `#FDF6E2`, Chữ vàng nâu `#805411`.
   - `Confirmed`: Icon dấu kiểm, Nền xanh lam nhạt `#EBF3F7`, Chữ xanh `#265267`.
   - `In Progress`: Icon bánh răng quay nhẹ, Nền tím nhạt `#F3EEF8`, Chữ `#55326D`.
   - `Completed`: Icon ngôi sao, Nền xanh lá xô thơm `#EEF5F0`, Chữ `#2E5739`.
   - `Cancelled`: Icon dấu x, Nền hồng đất nhạt `#F9EBEB`, Chữ `#752B2B`.
   - `No-show`: Icon cấm, Nền xám nhạt `#F0EDED`, Chữ `#595C5A`.

   *Trạng thái Đơn hàng (Orders):*
   - `Pending`: Icon đồng hồ, Nền vàng nhạt `#FDF6E2`, Chữ `#805411`.
   - `Confirmed`: Icon kiểm duyệt, Nền xanh lam nhạt `#EBF3F7`, Chữ `#265267`.
   - `Processing`: Icon hộp hàng, Nền tím nhạt `#F3EEF8`, Chữ `#55326D`.
   - `Shipping`: Icon xe tải, Nền xanh biển nhạt `#E8F4F8`, Chữ `#1E5A73`.
   - `Delivered`: Icon hoàn tất giao, Nền xanh xô thơm `#EEF5F0`, Chữ `#2E5739`.
   - `Cancelled`: Icon hủy đơn, Nền hồng đất nhạt `#F9EBEB`, Chữ `#752B2B`.

---

## 7. CUSTOMER WEBSITE DESIGN

### 7.1. Bố cục Header & Thanh điều hướng (Desktop & Mobile)
- **Desktop (Chiều cao 80px)**:
  - Cột 1 (Trái): Logo chữ hoa `LUMIÈRE SPA` (Font Cormorant, 24px, Tracking rộng).
  - Cột 2 (Giữa): Menu điều hướng chính: *Trang chủ*, *Dịch vụ Spa*, *Sản phẩm*, *Đặt lịch hẹn*, *Về chúng tôi*.
  - Cột 3 (Phải): Icon Kính lúp (Mở ô tìm kiếm nhanh), Icon Giỏ hàng (Có số lượng tròn nhỏ), Icon Tài khoản (Chưa đăng nhập -> Chữ "Đăng nhập"; Đã đăng nhập -> Dropdown hiển thị Tên khách + Link Đơn hàng / Lịch hẹn / Đăng xuất).
- **Mobile (Chiều cao 64px)**:
  - Nút Menu Hamburger bên trái -> Khi bấm, mở thanh trượt bên (Drawer Navigation) chiếm 85% chiều rộng.
  - Logo LUMIÈRE SPA căn giữa.
  - Icon Giỏ hàng kèm badge số lượng bên phải.

### 7.2. Cấu trúc trang chủ (Homepage Flow - Core Scope)
1. **Hero Section (Ảnh tĩnh chất lượng cao)**: Bức ảnh chụp không gian Spa tĩnh lặng tràn ngập ánh sáng tự nhiên; Tiêu đề Cormorant *"Nơi Thân - Tâm - Trí Tìm Về Miền Tĩnh Lặng"*; 2 nút CTA: `[ ĐẶT LỊCH HẸN ]` và `[ KHÁM PHÁ DỊCH VỤ ]`.
2. **Brand Introduction**: Câu chuyện thảo dược thiên nhiên, triết lý phục hồi sức khỏe tự nhiên.
3. **Featured Services**: Trưng bày 3 liệu trình chữ ký (Massage đá nóng, Thải độc ngọc trai, Chăm sóc da chuyên sâu).
4. **Editorial Wellness**: Bố cục tạp chí tôn vinh không gian trị liệu chuẩn mực.
5. **Featured Products**: Bộ sưu tập tinh dầu và mỹ phẩm hữu cơ chọn lọc.
6. **Customer Testimonials**: Trích dẫn cảm nhận từ khách hàng đã trải nghiệm thực tế.
7. **Promotion Banner**: Giới thiệu chương trình ưu đãi dành cho khách hàng mới.
8. **Footer**: Giờ mở cửa, Địa chỉ, Hotline liên hệ, Mạng xã hội.

---

## 8. PRODUCT & E-COMMERCE DESIGN

### 8.1. Trang danh sách sản phẩm (Shop / Product Listing)
- Toolbar hiển thị tổng số sản phẩm và bộ lọc nhanh theo Danh mục dạng viên thuốc (Filter Pills).
- Dropdown sắp xếp: *Mới nhất*, *Giá từ thấp đến cao*, *Giá từ cao đến thấp*, *Đánh giá cao nhất*.
- Lưới sản phẩm: 4 cột trên Desktop, 2 cột trên Tablet & Mobile.

### 8.2. Trang chi tiết sản phẩm (Product Detail Page)
- Cột trái: Bộ ảnh sản phẩm (1 ảnh chính tỷ lệ 1:1 sắc nét + dải 4 thumbnail bên dưới).
- Cột phải: Danh mục, Tên sản phẩm H2, Đánh giá sao, Giá niêm yết, Tình trạng tồn kho, Bộ chọn số lượng, Nút CTA **[ THÊM VÀO GIỎ HÀNG ]**, Accordion thành phần và hướng dẫn sử dụng.
- Dưới trang: Đánh giá thực tế từ khách hàng (chỉ khách đã mua đơn `delivered` mới có quyền gửi).

### 8.3. Giỏ hàng & Thanh toán (Cart & Checkout Flow)
- **Giỏ hàng (`/cart`)**: Danh sách sản phẩm, số lượng, tạm tính, ô nhập Voucher ưu đãi và nút Tiến hành thanh toán.
- **Thanh toán (`/checkout`)**:
  - Cột trái: Thông tin giao hàng (Họ tên, SĐT, Địa chỉ) và Lựa chọn phương thức thanh toán: **COD** hoặc **Chuyển khoản ngân hàng**.
  - Cột phải: Sticky tóm tắt đơn hàng.
- **Trang Đặt hàng thành công (`/order/success/{code}`)**:
  - Hiển thị mã đơn hàng, thông tin giao hàng.
  - Nếu chọn Chuyển khoản: Hiển thị thông tin STK và **Mã QR VietQR** tự động tạo sẵn số tiền và nội dung chuyển khoản là mã đơn hàng.

---

## 9. SPA SERVICE & BOOKING EXPERIENCE DESIGN (QUY TRÌNH 6 BƯỚC CHUẨN)

Hệ thống đặt lịch tuân thủ nghiêm ngặt **quy trình nghiệp vụ 6 bước** trên mọi thiết bị (Desktop, Tablet, Mobile):

```mermaid
flowchart LR
    S1["Bước 1:\nChọn Dịch vụ"] --> S2["Bước 2:\nChọn Kỹ thuật viên"]
    S2 --> S3["Bước 3:\nChọn Ngày & Giờ"]
    S3 --> S4["Bước 4:\nNhập Thông tin"]
    S4 --> S5["Bước 5:\nXem lại & Xác nhận"]
    S5 --> S6["Bước 6:\nHoàn tất Đặt lịch"]
```

### 9.1. Thanh chỉ báo tiến trình (Step Indicator)
- **Trên Desktop & Tablet**: Dàn ngang 6 bước rõ ràng với số thứ tự và tên bước:
  `(1) Chọn dịch vụ` > `(2) Chuyên viên` > `[3] Ngày & Giờ (Đang chọn)` > `(4) Thông tin` > `(5) Xác nhận` > `(6) Hoàn tất`.
- **Trên Mobile**: Thu gọn thanh tiến trình tinh tế dạng chỉ báo số bước:
  `BƯỚC 3 / 6: CHỌN NGÀY VÀ KHUNG GIỜ` kèm thanh trượt tiến độ (Progress bar mỏng 3px màu Sage Green).

### 9.2. Wireframe và Đặc tả chi tiết từng bước

```text
+-------------------------------------------------------------------------+
|                  ĐẶT LỊCH TRẢI NGHIỆM LUMIÈRE SPA                       |
| (1) Dịch vụ - (2) Chuyên viên - [3] Ngày & Giờ - (4) Info - (5) Xác nhận |
+-------------------------------------------------------------------------+
|                                                                         |
|  BƯỚC 3/6: CHỌN NGÀY VÀ KHUNG GIỜ CÒN TRỐNG                             |
|                                                                         |
|  [ Tháng 11, 2026 ]  <  Hôm nay  >                                      |
|  +-----+-----+-----+-----+-----+-----+-----+                            |
|  | T2  | T3  | T4  | T5  | T6  | T7  | CN  |   CHUYÊN VIÊN:               |
|  | 09  | 10  | 11* | 12  | 13  | 14  | 15  |   Mai Phương (Dữ liệu mẫu)   |
|  +-----+-----+-----+-----+-----+-----+-----+   TỔNG THỜI LƯỢNG:           |
|                                                75 Phút (Bao gồm 15p đệm)  |
|  KHUNG GIỜ KHẢ DỤNG CHO NGÀY 11/11:                                     |
|                                                                         |
|  Buổi sáng:                                                             |
|  [ 09:00 ]   [ 09:30 ]   [ 10:45 ]   [ 11:15 ]                          |
|                                                                         |
|  Buổi chiều & tối:                                                      |
|  [ 14:00 ]   [ 15:30 (Đang chọn) ]   [ 17:00 ]   [ 19:15 ]              |
|                                                                         |
|  [-- 13:00 Đã kín --]   [-- 18:00 Đã kín --]  (Nút xám mờ không bấm được)|
|                                                                         |
|  +---------------------------+       +-------------------------------+  |
|  |     < QUAY LẠI BƯỚC 2     |       |       TIẾP TỤC BƯỚC 4 >       |  |
|  +---------------------------+       +-------------------------------+  |
+-------------------------------------------------------------------------+
```

- **Bước 1: Chọn dịch vụ**:
  - Danh sách dịch vụ dạng thẻ có Checkbox.
  - Cho phép chọn nhiều dịch vụ cùng lúc.
  - Thanh tóm tắt tự động tính: $\sum \text{Thời lượng}$ + $15 \text{ phút Buffer Time}$ và $\sum \text{Giá tiền}$.
- **Bước 2: Chọn Kỹ thuật viên (Staff)**:
  - Tùy chọn 1: Thẻ *"Để hệ thống tự động phân công KTV phù hợp nhất"*.
  - Tùy chọn 2: Danh sách KTV kèm ảnh đại diện, chức danh và số sao đánh giá.
- **Bước 3: Chọn Ngày và Giờ (Slot Grid)**:
  - Thanh chọn ngày trượt ngang.
  - Lưới hiển thị các khung giờ hợp lệ tính theo ca trực của KTV, loại trừ các khoảng thời gian đã bận và cộng 15 phút đệm dọn phòng.
  - Các slot không khả dụng bị vô hiệu hóa (`disabled`), đổi màu xám nhạt kèm icon gạch chéo.
- **Bước 4: Nhập thông tin khách hàng**:
  - Thông tin liên hệ bắt buộc: Họ tên, Số điện thoại, Email.
  - **Thông tin sức khỏe / thể trạng (TÙY CHỌN - OPTIONAL)**: Nhập tình trạng da, vùng cơ cần tập trung chăm sóc, mức độ áp lực massage mong muốn (Nhẹ / Vừa / Mạnh). Có dòng ghi chú rõ: *"Thông tin này hoàn toàn tự nguyện và chỉ phục vụ riêng cho buổi trị liệu của quý khách"*.
- **Bước 5: Xem lại và Xác nhận (Review & Confirmation)**:
  - Hiển thị toàn bộ tóm tắt: Dịch vụ đã chọn, KTV phụ trách, Thời gian bắt đầu & kết thúc dự kiến, Tổng tiền, Ghi chú thể trạng, Chính sách hủy lịch trước 2 tiếng.
  - Nút bấm xác nhận cuối cùng: **[ XÁC NHẬN ĐẶT LỊCH ]**.
- **Bước 6: Hoàn tất đặt lịch (Booking Receipt)**:
  - Hiển thị thông báo thành công trang trọng, mã lịch hẹn duy nhất (VD: `BK-20261109-041`), nút in phiếu hẹn hoặc trở về trang quản lý lịch hẹn cá nhân.

---

## 10. CUSTOMER ACCOUNT DESIGN

Khu vực quản lý cá nhân của khách hàng được thiết kế dạng trang tổng hợp tinh tế:
- **Menu Tab chuyển đổi**: *Tổng quan hồ sơ*, *Lịch hẹn của tôi*, *Đơn hàng của tôi*, *Đổi mật khẩu*.
- **Tab Lịch hẹn của tôi**:
  - Phân chia: *Lịch hẹn sắp tới* và *Lịch sử lịch hẹn*.
  - Thẻ lịch hẹn hiển thị đồng hồ đếm ngược: *"Còn 2 ngày nữa"*, nút **[ Xem hướng dẫn ]** và nút **[ Hủy lịch hẹn ]** (Chỉ hiển thị khi trước giờ hẹn $\ge 2$ tiếng theo quy định `BR-007`).
- **Tab Đơn hàng của tôi**:
  - Danh sách đơn hàng theo trạng thái, nút xem chi tiết đơn hàng và nút **[ Đánh giá sản phẩm ]** (Chỉ hiện khi đơn hàng đã ở trạng thái `delivered`).

---

## 11. AI CHATBOT UI DESIGN (LUXURY CONCIERGE)

Giao diện Chatbot đóng vai trò như một **Trợ lý lễ tân trực tuyến (Online Spa Concierge)** với phong cách nhẹ nhàng, tinh tế và không làm phiền trải nghiệm lướt web.

```text
+------------------------------------------------------+
|  LUMIÈRE CONCIERGE               [ _ ]  [ x ]        |
|  Trợ lý chăm sóc sắc đẹp trực tuyến                   |
+------------------------------------------------------+
|  (Hôm nay, 14:02)                                    |
|                                                      |
|  [Avatar] Chào chị Lan Anh, em là trợ lý LUMIÈRE.     |
|           Em có thể hỗ trợ chị tìm hiểu liệu trình   |
|           chăm sóc da hay hướng dẫn đặt lịch ạ?      |
|                                                      |
|  +------------------------------------------------+  |
|  | Gợi ý: [ Dịch vụ Massage ]  [ Sản phẩm Organic ]| |
|  +------------------------------------------------+  |
|                                                      |
|                                 Mình muốn tìm gói    |
|                                 massage thư giãn body|
|                                 vào chiều mai [Bạn]  |
|                                                      |
|  [Avatar] Dạ bên em có gói "Massage Trị Liệu Thảo     |
|           Dược Toàn Thân 60 phút" rất phù hợp để      |
|           thư giãn cơ bắp ạ.                         |
|                                                      |
|           +---------------------------------------+  |
|           | [Ảnh] Massage Thảo Dược - 60 Phút     |  |
|           | Giá niêm yết: 650.000 đ               |  |
|           | [ ĐẶT LỊCH GÓI NÀY NGAY ]             |  |
|           +---------------------------------------+  |
+------------------------------------------------------+
|  Nhập tin nhắn của bạn...                   [ GỬI ]  |
+------------------------------------------------------+
```

### 11.1. Vị trí và Nút kích hoạt (Trigger Button)
- Nằm cố định ở góc dưới cùng bên phải màn hình: `bottom: 28px; right: 28px; z-index: 999`.
- Nút tròn đường kính `56px`, nền màu `#344336` (Deep Olive), bên trong là icon vương miện/cánh hoa vàng Champagne `#C4A470`.
- **Tối ưu Mobile**: Tự động dạt sát mép hoặc tạm ẩn khi người dùng cuộn đến Bước 3 (chọn giờ) trong luồng Đặt lịch để không che các nút chọn giờ.

### 11.2. Khung cửa sổ chat (Chat Window Specs)
- Kích thước: Rộng `380px`, Cao `540px`, bo góc lớn `14px`, bóng đổ Level 3.
- Hỗ trợ hiển thị Rich Card thu nhỏ: Thẻ dịch vụ kèm nút bấm điều hướng trực tiếp sang trang đặt lịch có gắn sẵn tham số `service_id`.
- **Quy tắc Y tế & Giới hạn hành vi của AI**:
  > [!IMPORTANT]
  > **QUY TẮC Y TẾ BẮT BUỘC (MEDICAL DISCLAIMER)**:
  > AI Chatbot tuyệt đối **KHÔNG** chẩn đoán bệnh lý da liễu, không kê đơn thuốc hoặc đưa ra các kết luận y khoa. Khi khách hàng mô tả các bệnh lý da liễu nặng (viêm da tiếp xúc, nhiễm trùng, mụn mủ nặng), Chatbot bắt buộc phải đưa ra khuyến cáo: *"Dạ tình trạng của chị cần được thăm khám trực tiếp bởi bác sĩ chuyên khoa da liễu. Các liệu trình tại Spa chỉ mang tính chất thư giãn và hỗ trợ chăm sóc bên ngoài ạ"*.

---

## 12. ADMIN DASHBOARD DESIGN

Giao diện Quản trị viên được thiết kế theo triết lý **Modern Light Minimalist**: Nền kem sáng nhạt (`#F8F9F8`), tập trung tối đa vào cấu trúc dữ liệu, tốc độ tương tác và tính trực quan.

### 12.1. Cấu trúc Layout Admin
1. **Sidebar cố định bên trái (Chiều rộng 260px)**:
   - Nền màu trầm quý phái `#1F2621` với logo LUMIÈRE màu vàng gold mờ.
   - Menu phân nhóm khoa học theo 15 chức năng chuẩn SRS:
     - **TỔNG QUAN**: Dashboard tổng quan.
     - **DỊCH VỤ & LỊCH HẸN**: Quản lý lịch hẹn, Danh mục dịch vụ, Dịch vụ Spa, Lịch làm việc & Ca trực, Ngày nghỉ Spa.
     - **BÁN HÀNG & KHO**: Quản lý đơn hàng, Danh mục sản phẩm, Sản phẩm & Tồn kho.
     - **MARKETING & CHĂM SÓC**: Quản lý Voucher, Đánh giá của khách, Nhật ký AI Chatbot.
     - **HỆ THỐNG**: Quản lý nhân viên, Quản lý khách hàng, Nhật ký hoạt động (Logs), Báo cáo thống kê, Cài đặt chung.
2. **Topbar trên cùng (Chiều cao 64px)**:
   - Nền trắng, viền dưới 1px `#DDD4C5`.
   - Hiển thị Breadcrumb trang hiện tại, chuông thông báo đơn/lịch mới và menu hồ sơ Admin.
3. **Khu vực nội dung chính (Main Content Area)**:
   - Nền `#FDFBF7`, padding `32px`.

### 12.2. Bố cục Dashboard tổng quan (Admin Overview Wireframe)
- **Hàng 1: Thẻ chỉ số trọng yếu (4 KPI Stat Cards)**:
  1. *Doanh thu hôm nay* (Tách doanh thu dịch vụ và bán hàng).
  2. *Lịch hẹn mới chờ duyệt* (`pending` - có badge cảnh báo vàng).
  3. *Đơn hàng mới chờ xử lý* (`pending` - có badge xanh).
  4. *Sản phẩm sắp hết hàng* (`stock <= 5` - có badge đỏ).
- **Hàng 2: Biểu đồ doanh thu tối giản**: Biểu đồ doanh thu 14 ngày gần nhất dạng cột/đường thanh mảnh (Sử dụng Canvas/SVG thuần nhẹ nhàng, không dùng thư viện ngoài nặng nề).
- **Hàng 3: Bảng tác vụ khẩn cấp**: Bảng 5 lịch hẹn sắp diễn ra trong ngày và Bảng 5 đơn hàng mới nhất cần đóng gói.

---

## 13. STAFF DASHBOARD DESIGN

Giao diện dành riêng cho Kỹ thuật viên Spa, được thiết kế tối ưu trên **Máy tính bảng (Tablet) và Điện thoại di động (Mobile)**:

```text
+---------------------------------------------------------+
|  LUMIÈRE STAFF  |  Xin chào, Mai Phương  |  [ Đăng xuất] |
+---------------------------------------------------------+
|  HÔM NAY: Thứ Tư, 11/11/2026                            |
|  Ca làm việc: 08:30 - 17:30 (Đang trong ca)            |
|  Tổng số khách được phân công hôm nay: 5 khách          |
+---------------------------------------------------------+
|                                                         |
|  >>> LỊCH HẸN TIẾP THEO (CHUẨN BỊ PHỤC VỤ) <<<         |
|  +---------------------------------------------------+  |
|  |  GIỜ HẸN: 14:30 - 15:45 (Bắt đầu sau 15 phút)     |  |
|  |  Khách hàng: Chị Hoàng Yến - SĐT: 0912.***.889    |  |
|  |  Dịch vụ: Massage Đá Nóng Thảo Dược (60 phút)     |  |
|  |  Ghi chú: Khách bị mỏi nhiều ở vùng thắt lưng     |  |
|  |                                                   |  |
|  |  [ >>> BẮT ĐẦU LIỆU TRÌNH CHO KHÁCH <<< ]         |  |
|  +---------------------------------------------------+  |
|                                                         |
|  DANH SÁCH KHÁCH TRONG NGÀY:                            |
|  - 09:00 - 10:00: Chị Thu Hà (Đã hoàn thành)  [Chi tiết] |
|  - 10:45 - 12:15: Chị Mỹ Linh (Đã hoàn thành) [Chi tiết] |
|  - 14:30 - 15:45: Chị Hoàng Yến (Đang chờ)              |
|  - 16:15 - 17:15: Chị Bảo Trâm (Đã xác nhận)  [Chi tiết] |
+---------------------------------------------------------+
```

### Điểm nhấn trải nghiệm cho Staff:
- Hai nút hành động to rõ (Chiều cao `52px`): **[ BẮT ĐẦU LIỆU TRÌNH ]** (Chuyển sang `in_progress`) và **[ HOÀN THÀNH LIỆU TRÌNH ]** (Chuyển sang `completed`).
- Staff chỉ được quyền xem các lịch hẹn được gán cho chính mình, tuyệt đối không truy cập được dữ liệu doanh thu toàn Spa hay lịch của KTV khác.

---

## 14. RESPONSIVE DESIGN SPECIFICATIONS

Hệ thống được thiết kế đáp ứng hoàn hảo trên 3 mốc màn hình chủ đạo:

```mermaid
flowchart TD
    Desktop["Desktop (>= 1200px)\nBố cục 12 cột, Menu ngang,\nSidebar Admin cố định"]
    Tablet["Tablet (768px - 1199px)\nBố cục 8 cột, Grid 2-3 cột,\nSidebar Admin thu gọn dạng icon"]
    Mobile["Mobile (< 768px)\nBố cục 4 cột, Drawer menu,\nThẻ dọc đơn cột, Thanh CTA cố định đáy"]
```

| Thành phần giao diện | Màn hình Desktop (>= 1200px) | Màn hình Tablet (768px - 1199px) | Màn hình Mobile (< 768px) |
| :--- | :--- | :--- | :--- |
| **Main Header** | Menu ngang dàn trải, đầy đủ icon tiện ích | Menu ngang rút gọn, icon hiển thị | Menu biến thành Drawer vuốt từ cạnh trái, logo căn giữa |
| **Product Grid** | 4 cột đều nhau | 2 hoặc 3 cột | 2 cột tối ưu xem sản phẩm |
| **Service Grid** | 3 cột thẻ ngang phong cách tạp chí | 2 cột | 1 cột đơn, ảnh tỷ lệ 16:9 full chiều rộng |
| **Booking Flow (6 bước)**| **6 bước dàn ngang trực quan**, lịch tháng to | **6 bước ngang thu gọn padding** | **Thanh tiến trình `BƯỚC [3/6]`**, ngày trượt ngang |
| **Admin Layout** | Sidebar rộng 260px mở sẵn | Sidebar co lại dạng biểu tượng (70px) | Sidebar ẩn hoàn toàn, mở qua nút Hamburger |
| **Data Tables** | Hiển thị đầy đủ mọi cột dữ liệu | Cho phép cuộn ngang (Scrollable table) | Biến đổi thành dạng Thẻ danh sách (Card list view) |
| **Chatbot Widget** | Cửa sổ nổi 380x540px góc phải dưới | Cửa sổ nổi 360x500px | Mở rộng dạng Bottom Sheet để dễ gõ phím |
| **Thanh CTA Mua/Đặt**| Nằm tĩnh trong luồng trang | Nằm tĩnh trong luồng | Thanh cố định đáy màn hình (Sticky Bottom Bar 60px) |

---

## 15. ACCESSIBILITY & USABILITY (WCAG 2.1 AA)

Để đảm bảo mọi khách hàng đều có trải nghiệm mượt mà, văn minh và bình đẳng:
1. **Độ tương phản màu sắc (Color Contrast)**:
   - Toàn bộ văn bản thông thường đạt tỷ lệ tương phản tối thiểu **4.5:1** so với màu nền.
   - Nút bấm có nền Champagne Gold `#C4A470` bắt buộc sử dụng chữ Charcoal `#242625` (Tương phản **6.3:1**, khắc phục hoàn toàn lỗi chữ trắng chỉ đạt 2.2:1).
   - Màu chữ chính `#242625` trên nền `#FDFBF7` đạt tỷ lệ vượt trội **13.8:1**.
2. **Điều hướng bằng bàn phím & Quản lý Focus (Keyboard & Focus Trapping)**:
   - Toàn bộ liên kết, nút bấm, ô nhập có thể duyệt bằng phím `Tab` và kích hoạt bằng `Enter` hoặc `Space`.
   - Vòng hào quang tiêu điểm (Focus Ring): Viền màu Sage Green `#6A8D73` rộng 2px với khoảng hở 2px (`outline: 2px solid #6A8D73; outline-offset: 2px;`).
   - Modal và Dropdown có cơ chế **Focus Trap**: Bấm `Escape` đóng ngay lập tức, phím `Tab` không lọt ra ngoài nền trang.
3. **Kích thước vùng bấm cảm ứng (Touch Target)**:
   - Toàn bộ các nút bấm và icon trên Mobile có diện tích tiếp xúc tối thiểu **44 x 44 pixel**.
4. **Không truyền đạt thông tin đơn độc bằng màu sắc**:
   - Mọi trạng thái cảnh báo, thành công hoặc hủy bỏ luôn đi kèm **Icon đại diện** và **Văn bản mô tả rõ nghĩa**.
5. **Khả năng tiếp cận hình ảnh**:
   - 100% hình ảnh trên hệ thống đều có thuộc tính `alt` mô tả súc tích ngữ cảnh cho trình đọc màn hình (Screen Readers).

---

## 16. BẢO MẬT THÔNG TIN CÁ NHÂN & GHI CHÚ SỨC KHỎE KHÁCH HÀNG

Nhằm bảo vệ tuyệt đối quyền riêng tư và dữ liệu nhạy cảm của khách hàng Spa:
1. **Tính chất tự nguyện của ghi chú**:
   - Các trường thông tin về tình trạng da, vùng đau nhức, áp lực massage là **hoàn toàn tùy chọn (Optional)**, không bắt buộc khi đặt lịch.
   - Khách hàng có thể bỏ qua bước này mà vẫn hoàn tất đặt lịch hẹn bình thường.
2. **Nguyên tắc tối thiểu dữ liệu (Data Minimization)**:
   - Chỉ thu thập những thông tin cần thiết phục vụ cho việc điều chỉnh liệu trình trong buổi hẹn đó.
3. **Bảo mật hiển thị**:
   - Ghi chú thể trạng của khách hàng **tuyệt đối không bao giờ hiển thị công khai** trên website hoặc trong phần đánh giá.
   - Chỉ có Kỹ thuật viên (Staff) được phân công phục vụ lịch hẹn đó và Quản trị viên (Admin) mới có quyền xem thông tin ghi chú trên dashboard nội bộ.
4. **Giới hạn trách nhiệm y khoa**:
   - Ghi chú này chỉ mang tính chất định hướng dịch vụ chăm sóc thể chất/thư giãn, không có giá trị như hồ sơ bệnh án y khoa.

---

## 17. IMAGE GUIDELINES & PHOTOGRAPHY ART DIRECTION

### 17.1. Định hướng phong cách nhiếp ảnh (Art Direction)
- **Ánh sáng**: Ánh sáng tự nhiên ấm áp, dịu nhẹ (Warm Natural Light), không gian ngập tràn nắng mai hoặc ánh nến lung linh mờ ảo.
- **Màu sắc ảnh**: Tông màu tự nhiên, hữu cơ (Organic earthy tones): Sắc xanh của lá tràm, màu nâu ấm của gỗ thông, màu trắng ngà của khăn bông cotton cao cấp, đá khoáng đen và làn nước trong vắt.
- **Nhân vật**: Kỹ thuật viên chỉnh chu trong trang phục vải đũi/linen trắng thanh thoát; Khách hàng với nét mặt thư thái, nhắm mắt an yên khi tận hưởng liệu trình.
- **Nguồn ảnh minh họa demo**: Khai thác kho ảnh bản quyền miễn phí chất lượng cao từ **Unsplash** và **Pexels** với các từ khóa tìm kiếm chuẩn: `luxury spa`, `wellness massage`, `skincare organic cream`, `essential oil dropper`, `aromatherapy candles`.

### 17.2. Quy chuẩn tỷ lệ khung hình (Aspect Ratios & Dimensions)

| Vị trí hiển thị | Tỷ lệ khung hình | Kích thước xuất bản đề xuất | Định dạng tối ưu |
| :--- | :--- | :--- | :--- |
| **Hero Banner Trang chủ** | `16:9` hoặc `21:9` | 1920 x 1080 px (hoặc 1920 x 820 px) | WebP / Progressive JPEG (< 350KB) |
| **Ảnh đại diện Dịch vụ** | `16:9` | 1200 x 675 px (Thẻ dịch vụ: 600 x 338 px)| WebP (< 180KB) |
| **Ảnh Sản phẩm (E-commerce)**| `1:1` (Vuông) | 800 x 800 px (Nền trắng ngà sạch sẽ) | WebP / PNG trong suốt (< 150KB) |
| **Ảnh Chân dung KTV / Avatar**| `1:1` (Vuông) | 400 x 400 px | WebP (< 80KB) |
| **Ảnh Blog / Bài viết biên tập**| `3:2` | 900 x 600 px | WebP (< 200KB) |

### 17.3. Trạng thái giữ chỗ khi ảnh chưa tải (Image Placeholders)
- Khung giữ chỗ (Placeholder) có màu nền `#F5EFE6`, ở giữa có icon cánh hoa sen tối giản chìm và logo LUMIÈRE dập chìm, bảo đảm không làm vỡ hoặc giật bố cục trang (Layout Shift - CLS = 0).

---

## 18. DESIGN CONSISTENCY RULES (DOS & DONTS)

```mermaid
flowchart TD
    subgraph DOs ["NÊN LÀM (DOs)"]
        D1["Giữ khoảng trắng thoáng đãng quanh các khối nội dung"]
        D2["Dùng font Cormorant cho tiêu đề và Inter cho nội dung"]
        D3["Sử dụng màu Sage Green và Deep Olive làm điểm nhấn nhã nhặn"]
        D4["Hiển thị giá rõ ràng, minh bạch, có định dạng VNĐ chuẩn xác"]
        D5["Đảm bảo quy trình đặt lịch luôn đủ 6 bước thống nhất"]
    end

    subgraph DONTs ["TUYỆT ĐỐI KHÔNG (DONTs)"]
        X1["Không dùng hiệu ứng nhấp nháy, countdown flash-sale rẻ tiền"]
        X2["Không dùng chữ trắng trên nền nút Champagne Gold (Lỗi tương phản)"]
        X3["Không để Chatbot tự đưa ra chẩn đoán bệnh lý y khoa"]
        X4["Không hiển thị công khai ghi chú sức khỏe cá nhân của khách"]
    end
```

- **Quy tắc 1**: Bất kỳ nút bấm nào trên giao diện khi được kích hoạt phải có trạng thái phản hồi tức thì (State Feedback) trong vòng 100ms.
- **Quy tắc 2**: Toàn bộ giá tiền trên website phải được định dạng chuẩn mực Việt Nam: Có dấu chấm phân cách hàng nghìn và ký hiệu `đ` ở sau cùng (Ví dụ: `1.250.000 đ`).
- **Quy tắc 3**: Quy trình đặt lịch dịch vụ phải tuân thủ nghiêm ngặt 6 bước đã định nghĩa, không cắt xén bước xác nhận thông tin.

---

## 19. CÂU HỎI MỞ & ĐIỂM CẦN LÀM RÕ (OPEN QUESTIONS)

1. **Thu nhỏ Chatbot trên màn hình chọn giờ hẹn (Mobile)**: Nhóm thiết kế đã đưa quy tắc: *Tự động thu nhỏ nút Chatbot thành icon mini dạt sát mép hoặc tạm ẩn khi khách đang tương tác tại Bước 3 trong màn hình Đặt lịch*. Bạn có phê duyệt giải pháp này không?
2. **Ảnh đại diện Kỹ thuật viên (Staff Avatar)**: Đối với nhân viên mới chưa có ảnh chụp studio chuẩn, hệ thống sẽ sử dụng Avatar vẽ nét tối giản (Minimalist Monogram) với 2 chữ cái đầu trên nền Champagne Gold `#C4A470` làm ảnh mặc định. Bạn có đồng ý phương án này không?
