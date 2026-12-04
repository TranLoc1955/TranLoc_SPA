-- ============================================================================
-- DỰ ÁN: LUMIÈRE SPA - WEBSITE THƯƠNG MẠI ĐIỆN TỬ, ĐẶT LỊCH & TRỢ LÝ AI GEMINI
-- TỆP TIN: database/seed.sql
-- MỤC ĐÍCH: Dữ liệu mẫu khởi tạo (Master Demo Data) cho toàn bộ 25 bảng
-- CHÚ Ý BẢO MẬT: Mật khẩu demo được hash bằng PHP BCRYPT (password_hash).
--                 MẬT KHẨU CHUNG CHO TẤT CẢ TÀI KHOẢN DEMO: Lumiere@2026
-- ============================================================================

USE `lumiere_spa`;

SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================================
-- 1. BẢNG roles (3 vai trò)
-- ============================================================================
TRUNCATE TABLE `roles`;
INSERT INTO `roles` (`id`, `code`, `name`, `description`, `created_at`) VALUES
(1, 'customer', 'Khách hàng', 'Khách hàng đăng ký tài khoản trải nghiệm dịch vụ và mua mỹ phẩm', '2026-01-01 00:00:00'),
(2, 'staff', 'Kỹ thuật viên', 'Chuyên viên trị liệu và nhân viên vận hành phục vụ spa', '2026-01-01 00:00:00'),
(3, 'admin', 'Quản trị viên', 'Ban quản lý và quản trị viên toàn quyền hệ thống', '2026-01-01 00:00:00');

-- ============================================================================
-- 2. BẢNG users (12 tài khoản demo)
-- Hash BCRYPT cho 'Lumiere@2026': $2y$10$.2xOLuhJPhbF6k3lqayy0ODYKM9aB4DyoXhSELwkv4v89JEEYBhwa
-- ============================================================================
TRUNCATE TABLE `users`;
INSERT INTO `users` (`id`, `role_id`, `full_name`, `email`, `phone`, `password_hash`, `avatar`, `address`, `tier`, `status`, `last_login_at`, `created_at`) VALUES
-- 3 Tài khoản demo bắt buộc theo yêu cầu:
(1, 3, 'Trần Văn Lộc (Admin Trưởng)', 'admin@lumiere.test', '0901888999', '$2y$10$.2xOLuhJPhbF6k3lqayy0ODYKM9aB4DyoXhSELwkv4v89JEEYBhwa', 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&auto=format&fit=crop&q=80', 'Toà nhà Lumiere Tower, Quận 1, TP. Hồ Chí Minh', 'diamond', 'active', '2026-11-09 08:00:00', '2026-01-01 08:00:00'),
(2, 2, 'Nguyễn Mai Phương (KTV Cấp Cao)', 'staff@lumiere.test', '0903123456', '$2y$10$.2xOLuhJPhbF6k3lqayy0ODYKM9aB4DyoXhSELwkv4v89JEEYBhwa', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&auto=format&fit=crop&q=80', 'Số 12 Nguyễn Huệ, Phường Bến Nghé, Quận 1, TP.HCM', 'standard', 'active', '2026-11-09 08:15:00', '2026-01-10 09:00:00'),
(3, 1, 'Nguyễn Thu Thủy (Khách Hàng)', 'customer@lumiere.test', '0912345678', '$2y$10$.2xOLuhJPhbF6k3lqayy0ODYKM9aB4DyoXhSELwkv4v89JEEYBhwa', 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&auto=format&fit=crop&q=80', 'Số 45 Lê Duẩn, Phường Bến Nghé, Quận 1, TP.HCM', 'gold', 'active', '2026-11-09 09:00:00', '2026-02-15 10:30:00'),

-- Kỹ thuật viên bổ sung khớp Master Demo Data:
(4, 2, 'Trần Thu Hà', 'thuhala@lumiere.test', '0904234567', '$2y$10$.2xOLuhJPhbF6k3lqayy0ODYKM9aB4DyoXhSELwkv4v89JEEYBhwa', 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&auto=format&fit=crop&q=80', 'Quận 3, TP. Hồ Chí Minh', 'standard', 'active', '2026-11-08 17:30:00', '2026-02-01 09:00:00'),
(5, 2, 'Lê Mỹ Linh', 'mylinhle@lumiere.test', '0905345678', '$2y$10$.2xOLuhJPhbF6k3lqayy0ODYKM9aB4DyoXhSELwkv4v89JEEYBhwa', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&auto=format&fit=crop&q=80', 'Bình Thạnh, TP. Hồ Chí Minh', 'standard', 'active', '2026-11-09 07:45:00', '2026-02-10 09:00:00'),
(6, 2, 'Phạm Hoàng Nam', 'hoangnam@lumiere.test', '0906456789', '$2y$10$.2xOLuhJPhbF6k3lqayy0ODYKM9aB4DyoXhSELwkv4v89JEEYBhwa', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&auto=format&fit=crop&q=80', 'Phú Nhuận, TP. Hồ Chí Minh', 'standard', 'active', '2026-11-07 18:00:00', '2026-03-01 09:00:00'),
(7, 2, 'Đỗ Lan Anh', 'lananh@lumiere.test', '0907567890', '$2y$10$.2xOLuhJPhbF6k3lqayy0ODYKM9aB4DyoXhSELwkv4v89JEEYBhwa', 'https://images.unsplash.com/photo-1567532939604-b6b5b0db2604?w=400&auto=format&fit=crop&q=80', 'Quận 2, TP. Thủ Đức', 'standard', 'active', '2026-11-08 19:15:00', '2026-03-15 09:00:00'),
(8, 3, 'Trần Gia Bảo (Admin Backup)', 'giabao@lumiere.vn', '0908678901', '$2y$10$.2xOLuhJPhbF6k3lqayy0ODYKM9aB4DyoXhSELwkv4v89JEEYBhwa', 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&auto=format&fit=crop&q=80', 'Quận 1, TP. Hồ Chí Minh', 'diamond', 'active', '2026-11-09 08:30:00', '2026-01-01 08:00:00'),

-- Khách hàng VIP bổ sung khớp Master Demo Data:
(9, 1, 'Trần Hoàng Yến', 'hoangyen@gmail.com', '0987654321', '$2y$10$.2xOLuhJPhbF6k3lqayy0ODYKM9aB4DyoXhSELwkv4v89JEEYBhwa', 'https://images.unsplash.com/photo-1517841905240-472988babdf9?w=400&auto=format&fit=crop&q=80', 'Số 18 Phố Huế, Hoàn Kiếm, Hà Nội', 'diamond', 'active', '2026-11-09 10:20:00', '2026-03-10 14:00:00'),
(10, 1, 'Vũ Minh Khang', 'minhkhang@gmail.com', '0913222333', '$2y$10$.2xOLuhJPhbF6k3lqayy0ODYKM9aB4DyoXhSELwkv4v89JEEYBhwa', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&auto=format&fit=crop&q=80', 'Quận 7, TP. Hồ Chí Minh', 'gold', 'active', '2026-11-08 16:40:00', '2026-04-05 11:15:00'),
(11, 1, 'Phạm Thanh Hương', 'thanhhuong@gmail.com', '0914333444', '$2y$10$.2xOLuhJPhbF6k3lqayy0ODYKM9aB4DyoXhSELwkv4v89JEEYBhwa', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&auto=format&fit=crop&q=80', 'Đống Đa, Hà Nội', 'silver', 'active', '2026-11-06 20:10:00', '2026-04-20 09:30:00'),
(12, 1, 'Đặng Mai Linh', 'mailinh@gmail.com', '0915444555', '$2y$10$.2xOLuhJPhbF6k3lqayy0ODYKM9aB4DyoXhSELwkv4v89JEEYBhwa', 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400&auto=format&fit=crop&q=80', 'Quận Tây Hồ, Hà Nội', 'standard', 'active', '2026-11-05 13:25:00', '2026-05-12 15:45:00');

-- ============================================================================
-- 3. BẢNG employees (6 nhân viên trị liệu & quản lý)
-- ============================================================================
TRUNCATE TABLE `employees`;
INSERT INTO `employees` (`id`, `user_id`, `employee_code`, `title`, `bio`, `experience_years`, `rating`, `review_count`, `status`, `created_at`) VALUES
(1, 2, 'EMP-001', 'Chuyên Viên Trị Liệu Cấp Cao', 'Chuyên gia về trị liệu đau mỏi cơ sâu, kỹ thuật bấm huyệt Đông y chuẩn xác kết hợp năng lượng chữa lành nhẹ nhàng.', 7, 5.00, 142, 'active', '2026-01-10 09:00:00'),
(2, 4, 'EMP-002', 'Kỹ Thuật Viên Massage & Body Care', 'Tay nghề vững vàng trong các liệu trình phục hồi thể chất, quấn nóng thải độc và massage thư giãn toàn thân.', 5, 4.90, 98, 'active', '2026-02-01 09:00:00'),
(3, 5, 'EMP-003', 'Chuyên Viên Chăm Sóc Da & Thẩm Mỹ', 'Kinh nghiệm chuyên sâu về điện di tinh chất tế bào gốc, trẻ hóa da sinh học và phân tích cơ địa da mặt.', 6, 4.95, 115, 'active', '2026-02-10 09:00:00'),
(4, 6, 'EMP-004', 'Chuyên Viên Đả Thông Kinh Lạc & Bấm Huyệt', 'Chuyên sâu giải tỏa áp lực cơ cổ vai gáy, nắn chỉnh cân bằng cơ bắp cho dân văn phòng và vận động viên.', 8, 4.85, 86, 'active', '2026-03-01 09:00:00'),
(5, 7, 'EMP-005', 'Kỹ Thuật Viên Trị Liệu Spa & Thư Giãn', 'Kỹ thuật viên tận tâm, am hiểu các liệu pháp hương thơm (Aromatherapy) và gói nghỉ dưỡng toàn thân.', 4, 4.80, 74, 'active', '2026-03-15 09:00:00'),
(6, 1, 'EMP-006', 'Giám Đốc Điều Hành / Quản Lý Trưởng', 'Quản lý vận hành toàn cơ sở, giám sát quy trình dịch vụ và đảm bảo tiêu chuẩn Luxury Wellness.', 10, 5.00, 32, 'active', '2026-01-01 08:00:00');

-- ============================================================================
-- 4. BẢNG categories (4 danh mục mỹ phẩm)
-- ============================================================================
TRUNCATE TABLE `categories`;
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `display_order`, `status`, `created_at`) VALUES
(1, 'Chăm Sóc Da Mặt', 'cham-soc-da-mat', 'Các dòng serum, kem dưỡng ẩm và tinh chất tế bào gốc tái tạo làn da rạng rỡ tự nhiên.', 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=800&auto=format&fit=crop&q=80', 1, 'active', '2026-01-01 00:00:00'),
(2, 'Tinh Dầu Thiên Nhiên', 'tinh-dau-thien-nhien', 'Tinh dầu nguyên chất chiết xuất 100% thảo mộc hữu cơ giúp giải tỏa căng thẳng và phục hồi năng lượng.', 'https://images.unsplash.com/photo-1608248597359-598031d27f71?w=800&auto=format&fit=crop&q=80', 2, 'active', '2026-01-01 00:00:00'),
(3, 'Chăm Sóc Cơ Thể', 'cham-soc-co-the', 'Muối tắm tẩy tế bào chết và sữa dưỡng thể cấp ẩm sâu từ bơ hạt mỡ tự nhiên.', 'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=800&auto=format&fit=crop&q=80', 3, 'active', '2026-01-01 00:00:00'),
(4, 'Liệu Pháp Mùi Hương', 'lieu-phap-mui-huong', 'Nến thơm trị liệu sáp đậu nành và dầu massage hương hoa thư thái không gian sống.', 'https://images.unsplash.com/photo-1506003094589-53954a29281f?w=800&auto=format&fit=crop&q=80', 4, 'active', '2026-01-01 00:00:00');

-- ============================================================================
-- 5. BẢNG products (12 sản phẩm mỹ phẩm)
-- Bao gồm 10 sản phẩm từ Master Demo Data + 2 sản phẩm bổ sung
-- ============================================================================
TRUNCATE TABLE `products`;
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `slug`, `price`, `original_price`, `stock_quantity`, `thumbnail`, `description`, `ingredients`, `usage_instructions`, `rating`, `review_count`, `sales_count`, `is_featured`, `status`, `created_at`) VALUES
(1, 1, 'PRD-001', 'Tinh Dầu Thảo Mộc Phục Hồi Da Tràm Trà', 'tinh-dau-thao-moc-phuc-hoi-da-tram-tra', 450000.00, 550000.00, 45, 'https://images.unsplash.com/photo-1608248597359-598031d27f71?w=800&auto=format&fit=crop&q=80', 'Chiết xuất từ lá tràm trà hữu cơ vùng cao nguyên, giúp kháng viêm, làm dịu da mụn và cân bằng lượng dầu tự nhiên trên bề mặt da.', 'Melaleuca Alternifolia (Tea Tree) Leaf Oil 100%, Simmondsia Chinensis (Jojoba) Seed Oil, Tocopherol (Vitamin E).', 'Nhỏ 2-3 giọt lên lòng bàn tay, xoa nhẹ để làm ấm rồi vỗ đều lên vùng da cần phục hồi vào buổi tối.', 4.90, 48, 128, TRUE, 'active', '2026-01-15 10:00:00'),
(2, 1, 'PRD-002', 'Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen', 'serum-tai-tao-da-chuyen-sau-te-bao-goc-hoa-sen', 890000.00, 1100000.00, 28, 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80', 'Công thức đột phá kết hợp tế bào gốc hoa sen và Hyaluronic Acid đa phân tử giúp cấp ẩm sâu và làm mờ các nếp nhăn li ti.', 'Nelumbo Nucifera Callus Culture Extract, Sodium Hyaluronate, Niacinamide 5%, Peptide Complex.', 'Thoa 3-4 giọt serum lên da mặt sau bước toner, massage nhẹ nhàng theo chiều nâng cơ.', 4.95, 36, 94, TRUE, 'active', '2026-01-15 10:30:00'),
(3, 1, 'PRD-003', 'Kem Dưỡng Ẩm Chuyên Sâu Hoa Trà & Vitamin E', 'kem-duong-am-chuyen-sau-hoa-tra-vitamin-e', 620000.00, 750000.00, 35, 'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=800&auto=format&fit=crop&q=80', 'Kem dưỡng thể chất mỏng nhẹ như sương, khóa ẩm suốt 24 giờ và bảo vệ hàng rào sinh học của làn da.', 'Camellia Japonica Seed Oil, Butyrospermum Parkii (Shea) Butter, Ceramide NP, Squalane.', 'Lấy lượng kem cỡ hạt ngọc trai thoa đều lên mặt và cổ mỗi sáng và tối.', 4.85, 29, 82, TRUE, 'active', '2026-01-18 11:00:00'),
(4, 2, 'PRD-004', 'Tinh Dầu Oải Hương Nguyên Chất Lavender Provence', 'tinh-dau-oai-huong-nguyen-chat-lavender-provence', 380000.00, 450000.00, 50, 'https://images.unsplash.com/photo-1547887537-6158d64c35b3?w=800&auto=format&fit=crop&q=80', 'Hương thơm ngọt dịu đặc trưng từ hoa oải hương nước Pháp, giúp thư giãn tâm trí, giảm stress và hỗ trợ giấc ngủ sâu.', 'Lavandula Angustifolia (Lavender) Oil 100% nguyên chất chưng cất hơi nước.', 'Nhỏ 3-5 giọt vào máy khuếch tán tinh dầu hoặc hòa cùng dầu nền để massage body.', 4.90, 54, 150, TRUE, 'active', '2026-01-20 09:00:00'),
(5, 2, 'PRD-005', 'Tinh Dầu Cam Ngọt Thư Giãn Ylang & Sweet Orange', 'tinh-dau-cam-ngot-thu-gian-ylang-sweet-orange', 320000.00, 400000.00, 40, 'https://images.unsplash.com/photo-1608248597359-598031d27f71?w=800&auto=format&fit=crop&q=80', 'Sự pha trộn sảng khoái giữa tinh dầu vỏ cam ngọt và hoa ngọc lan tây, khơi dậy tinh thần lạc quan và tích cực.', 'Citrus Aurantium Dulcis (Orange) Peel Oil, Cananga Odorata (Ylang Ylang) Flower Oil.', 'Khuếch tán trong không gian làm việc hoặc phòng khách để tạo sinh khí thư thái.', 4.80, 22, 70, FALSE, 'active', '2026-02-01 10:00:00'),
(6, 3, 'PRD-006', 'Muối Tẩy Tế Bào Chết Toàn Thân Thảo Dược & Muối Hồng', 'muoi-tay-te-bao-chet-toan-than-thao-duoc-muoi-hong', 350000.00, 420000.00, 60, 'https://images.unsplash.com/photo-1506003094589-53954a29281f?w=800&auto=format&fit=crop&q=80', 'Hạt muối khoáng Himalaya kết hợp tinh dầu sả chanh nhẹ nhàng loại bỏ lớp sừng già cỗi, cho làn da mềm mịn.', 'Mineral Himalayan Pink Salt, Cymbopogon Citratus (Lemongrass) Leaf Oil, Prunus Amygdalus Dulcis (Sweet Almond) Oil.', 'Lấy lượng muối vừa đủ thoa lên da ẩm, massage nhẹ nhàng theo hình xoắn ốc rồi xả sạch.', 4.88, 41, 110, FALSE, 'active', '2026-02-05 14:00:00'),
(7, 3, 'PRD-007', 'Sữa Dưỡng Thể Cấp Ẩm Chuyên Sâu Bơ Hạt Mỡ & Yến Mạch', 'sua-duong-the-cap-am-chuyen-sau-bo-hat-mo-yen-mach', 480000.00, 580000.00, 30, 'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=800&auto=format&fit=crop&q=80', 'Chiết xuất yến mạch keo và bơ hạt mỡ hữu cơ thẩm thấu tức thì, không gây bết dính, nuôi dưỡng da căng bóng.', 'Avena Sativa (Oat) Kernel Extract, Butyrospermum Parkii (Shea) Butter, Glycerin, Panthenol (Pro-Vitamin B5).', 'Thoa đều lên toàn cơ thể ngay sau khi tắm khi da còn ẩm để đạt hiệu quả dưỡng ẩm tốt nhất.', 4.92, 33, 85, FALSE, 'active', '2026-02-10 15:30:00'),
(8, 4, 'PRD-008', 'Nến Thơm Trị Liệu Gỗ Đàn Hương & Bạch Đậu Khấu', 'nen-thom-tri-lieu-go-dan-huong-bach-dau-khau', 550000.00, 680000.00, 3, 'https://images.unsplash.com/photo-1506003094589-53954a29281f?w=800&auto=format&fit=crop&q=80', 'Sáp đậu nành tự nhiên kết hợp tinh dầu gỗ đàn hương ấm áp, mang lại cảm giác tĩnh tại và sang trọng cho căn phòng.', '100% Natural Soy Wax, Santalum Album (Sandalwood) Oil, Elettaria Cardamomum Seed Oil, Cotton Wick.', 'Thắp nến từ 1-2 giờ mỗi lần để bề mặt sáp tan đều. Cắt bấc còn 0.5cm trước mỗi lần đốt.', 4.96, 62, 140, FALSE, 'active', '2026-02-15 16:00:00'),
(9, 1, 'PRD-009', 'Nước Cân Bằng Da Hoa Cúc La Mã & Rau Má Hữu Cơ', 'nuoc-can-bang-da-hoa-cuc-la-ma-rau-ma-huu-co', 360000.00, 450000.00, 52, 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=800&auto=format&fit=crop&q=80', 'Nước hoa cúc chưng cất dịu nhẹ kết hợp chiết xuất rau má giúp cân bằng độ pH và làm dịu ngay các vết ửng đỏ.', 'Chamomilla Recutita (Matricaria) Flower Water, Centella Asiatica Extract, Allantoin, Glycerin.', 'Thấm ướt bông tẩy trang và lau nhẹ trên mặt sau khi rửa mặt, hoặc vỗ trực tiếp bằng tay.', 4.82, 19, 58, FALSE, 'active', '2026-02-20 10:00:00'),
(10, 4, 'PRD-010', 'Dầu Massage Toàn Thân Hạnh Nhân & Ngọc Lan Tây', 'dau-massage-toan-than-hanh-nhan-ngoc-lan-tay', 420000.00, 520000.00, 2, 'https://images.unsplash.com/photo-1608248597359-598031d27f71?w=800&auto=format&fit=crop&q=80', 'Dầu hạnh nhân ép lạnh giàu acid béo tự nhiên, độ trơn láng hoàn hảo cho các động tác xoa bóp trị liệu thư giãn.', 'Prunus Amygdalus Dulcis (Sweet Almond) Oil, Cananga Odorata Flower Oil, Tocopheryl Acetate.', 'Đổ một lượng dầu vừa phải ra lòng bàn tay, làm ấm rồi massage nhẹ nhàng lên các vùng cơ căng cứng.', 4.90, 27, 76, FALSE, 'active', '2026-02-25 11:00:00'),
-- 2 Sản phẩm bổ sung:
(11, 1, 'PRD-011', 'Xịt Khoáng Tươi Hoa Hồng Damask Hữu Cơ', 'xit-khoang-tuoi-hoa-hong-damask-huu-co', 310000.00, 390000.00, 48, 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=800&auto=format&fit=crop&q=80', 'Chiết xuất từ hoa hồng Damask thu hái thủ công buổi sớm mai, cấp ẩm tức thì và khóa lớp trang điểm mỏng nhẹ.', 'Rosa Damascena Flower Water 100%, Aloe Barbadensis Leaf Juice.', 'Để chai cách mặt 20cm, nhắm mắt và xịt đều khắp mặt bất cứ khi nào thấy da khô ráp.', 4.87, 15, 45, FALSE, 'active', '2026-03-01 10:00:00'),
(12, 1, 'PRD-012', 'Mặt Nạ Đất Sét Khoáng Núi Lửa & Tràm Trà', 'mat-na-dat-set-khoang-nui-lua-tram-tra', 420000.00, 500000.00, 36, 'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=800&auto=format&fit=crop&q=80', 'Đất sét Bentonite giàu khoáng chất hút sạch bã nhờn sâu trong lỗ chân lông mà không làm khô căng da.', 'Bentonite Clay, Kaolin, Melaleuca Alternifolia Leaf Oil, Charcoal Powder.', 'Đắp lớp mỏng lên da sạch trong 10-15 phút rồi rửa sạch lại bằng nước ấm.', 4.89, 21, 60, FALSE, 'active', '2026-03-05 14:00:00');

-- ============================================================================
-- 6. BẢNG product_images (Thư viện Gallery ảnh sản phẩm)
-- ============================================================================
TRUNCATE TABLE `product_images`;
INSERT INTO `product_images` (`id`, `product_id`, `image_url`, `display_order`, `is_primary`, `created_at`) VALUES
(1, 1, 'https://images.unsplash.com/photo-1608248597359-598031d27f71?w=800&auto=format&fit=crop&q=80', 1, TRUE, '2026-01-15 10:00:00'),
(2, 1, 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80', 2, FALSE, '2026-01-15 10:00:00'),
(3, 2, 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80', 1, TRUE, '2026-01-15 10:30:00'),
(4, 2, 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=800&auto=format&fit=crop&q=80', 2, FALSE, '2026-01-15 10:30:00'),
(5, 3, 'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=800&auto=format&fit=crop&q=80', 1, TRUE, '2026-01-18 11:00:00'),
(6, 4, 'https://images.unsplash.com/photo-1547887537-6158d64c35b3?w=800&auto=format&fit=crop&q=80', 1, TRUE, '2026-01-20 09:00:00'),
(7, 5, 'https://images.unsplash.com/photo-1608248597359-598031d27f71?w=800&auto=format&fit=crop&q=80', 1, TRUE, '2026-02-01 10:00:00'),
(8, 6, 'https://images.unsplash.com/photo-1506003094589-53954a29281f?w=800&auto=format&fit=crop&q=80', 1, TRUE, '2026-02-05 14:00:00'),
(9, 7, 'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=800&auto=format&fit=crop&q=80', 1, TRUE, '2026-02-10 15:30:00'),
(10, 8, 'https://images.unsplash.com/photo-1506003094589-53954a29281f?w=800&auto=format&fit=crop&q=80', 1, TRUE, '2026-02-15 16:00:00'),
(11, 9, 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=800&auto=format&fit=crop&q=80', 1, TRUE, '2026-02-20 10:00:00'),
(12, 10, 'https://images.unsplash.com/photo-1608248597359-598031d27f71?w=800&auto=format&fit=crop&q=80', 1, TRUE, '2026-02-25 11:00:00'),
(13, 11, 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=800&auto=format&fit=crop&q=80', 1, TRUE, '2026-03-01 10:00:00'),
(14, 12, 'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=800&auto=format&fit=crop&q=80', 1, TRUE, '2026-03-05 14:00:00');

-- ============================================================================
-- 7. BẢNG service_categories (4 danh mục dịch vụ Spa)
-- ============================================================================
TRUNCATE TABLE `service_categories`;
INSERT INTO `service_categories` (`id`, `name`, `slug`, `description`, `image`, `display_order`, `status`, `created_at`) VALUES
(1, 'Massage Trị Liệu', 'massage-tri-lieu', 'Các bài trị liệu đả thông kinh lạc, massage đá nóng và giải tỏa nhức mỏi cơ xương khớp.', 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=800&auto=format&fit=crop&q=80', 1, 'active', '2026-01-01 00:00:00'),
(2, 'Chăm Sóc Da Mặt', 'cham-soc-da-mat', 'Liệu trình trẻ hóa chuyên sâu, điện di tinh chất và thanh lọc độc tố cho làn da thanh xuân.', 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=800&auto=format&fit=crop&q=80', 2, 'active', '2026-01-01 00:00:00'),
(3, 'Thải Độc & Trẻ Hóa', 'thai-doc-tre-hoa', 'Quy trình quấn nóng thảo mộc hữu cơ kết hợp tẩy da chết muối hồng Himalaya đào thải độc tố.', 'https://images.unsplash.com/photo-1515377905703-c4788e51af15?w=800&auto=format&fit=crop&q=80', 3, 'active', '2026-01-01 00:00:00'),
(4, 'Thư Giãn Toàn Diện', 'thu-gian-toan-dien', 'Các gói Day Spa nghỉ dưỡng kết hợp ngâm chân thảo dược, xông hơi đá muối và xoa bóp toàn thân.', 'https://images.unsplash.com/photo-1519823551278-64ac92734fb1?w=800&auto=format&fit=crop&q=80', 4, 'active', '2026-01-01 00:00:00');

-- ============================================================================
-- 8. BẢNG services (8 dịch vụ Spa - gồm 6 dịch vụ chính + 2 bổ sung)
-- ============================================================================
TRUNCATE TABLE `services`;
INSERT INTO `services` (`id`, `category_id`, `service_code`, `name`, `slug`, `duration_minutes`, `price`, `thumbnail`, `description`, `steps`, `benefits`, `contraindications`, `rating`, `review_count`, `bookings_count`, `is_featured`, `status`, `created_at`) VALUES
(1, 1, 'SRV-001', 'Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc', 'massage-tri-lieu-toan-than-da-nong-tinh-dau-thao-moc', 60, 650000.00, 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=800&auto=format&fit=crop&q=80', 'Liệu trình kết hợp nhiệt năng từ đá bazan núi lửa tự nhiên và tinh dầu thảo mộc hữu cơ giúp giải tỏa căng cơ sâu, kích hoạt tuần hoàn máu và đem lại cảm giác nhẹ nhõm toàn thân.', 
'[{"step":1,"title":"Thăm khám & Khởi động","desc":"Kỹ thuật viên lắng nghe vùng đau mỏi và khởi động ấn huyệt lưng."},{"step":2,"title":"Trị liệu đá nóng","desc":"Chườm và miết đá bazan núi lửa ấm dọc sống lưng và bả vai."},{"step":3,"title":"Xoa bóp tinh dầu thảo mộc","desc":"Vuốt miết cơ sâu giải tỏa ứ trệ kinh lạc toàn thân."},{"step":4,"title":"Đắp khăn ấm thư giãn","desc":"Lau sạch dầu thừa bằng khăn thảo mộc ấm và thả lỏng đầu cổ."}]',
'Giải tỏa căng cơ và đau mỏi vai gáy; Kích hoạt lưu thông khí huyết và đào thải độc tố; Giúp ngủ ngon và sâu giấc hơn.',
'Không áp dụng cho người đang sốt cao, có vết thương hở, gãy xương hoặc phụ nữ mang thai 3 tháng đầu.',
5.00, 48, 142, TRUE, 'active', '2026-01-10 10:00:00'),

(2, 2, 'SRV-002', 'Chăm Sóc Da Mặt Chuyên Sâu Tế Bào Gốc Hoa Sen', 'cham-soc-da-mat-chuyen-sau-te-bao-goc-hoa-sen', 75, 850000.00, 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=800&auto=format&fit=crop&q=80', 'Liệu pháp phục hồi và đánh thức sức sống làn da bằng tinh chất tế bào gốc hoa sen quý giá kết hợp điện di ion lạnh đa tầng.',
'[{"step":1,"title":"Làm sạch kép","desc":"Tẩy trang dịu nhẹ và xông hơi hút bã nhờn sâu."},{"step":2,"title":"Thanh tẩy tế bào chết","desc":"Dùng enzym sinh học lấy đi lớp sừng già cỗi."},{"step":3,"title":"Điện di tế bào gốc","desc":"Đưa tinh chất hoa sen thẩm thấu sâu bằng công nghệ ion."},{"step":4,"title":"Đắp mặt nạ lụa khóa ẩm","desc":"Cấp ẩm sâu và massage bấm huyệt thư giãn vùng đầu cổ."}]',
'Cấp ẩm đa tầng cho da ngậm nước; Phục hồi làn da mệt mỏi xỉn màu; Tăng cường độ đàn hồi và làm sáng da tự nhiên.',
'Người có mụn bọc viêm diện rộng hoặc vừa can thiệp laser xâm lấn dưới 7 ngày cần tư vấn riêng.',
4.95, 36, 110, TRUE, 'active', '2026-01-10 11:00:00'),

(3, 3, 'SRV-003', 'Trị Liệu Thải Độc & Trẻ Hóa Da Toàn Thân Body Detox', 'tri-lieu-thai-doc-tre-hoa-da-toan-than-body-detox', 90, 1200000.00, 'https://images.unsplash.com/photo-1515377905703-c4788e51af15?w=800&auto=format&fit=crop&q=80', 'Sự hòa quyện giữa tẩy tế bào chết bằng muối khoáng hồng Himalaya và ủ quấn nóng thảo dược cung đình giúp thanh lọc độc tố qua lỗ chân lông.',
'[{"step":1,"title":"Tẩy da chết muối hồng","desc":"Làm sạch tế bào sừng toàn thân bằng muối khoáng tự nhiên."},{"step":2,"title":"Ủ nóng thảo mộc thải độc","desc":"Thoa cao thảo mộc và quấn nhiệt kích hoạt tuyến mồ hôi."},{"step":3,"title":"Tắm tráng thảo dược","desc":"Làm sạch cơ thể bằng nước thảo dược thơm ấm."},{"step":4,"title":"Thoa dưỡng thể lụa","desc":"Khóa ẩm và nuôi dưỡng làn da mịn màng như nhung."}]',
'Đào thải kim loại nặng và độc tố qua da; Giảm giữ nước và hỗ trợ săn chắc đường cong; Làn da sáng mịn đều màu.',
'Không dùng cho người có tiền sử tim mạch nặng, huyết áp cao không ổn định hoặc phụ nữ mang thai.',
4.90, 24, 78, TRUE, 'active', '2026-01-15 14:00:00'),

(4, 1, 'SRV-004', 'Massage Cổ Vai Gáy Chuyên Sâu Đả Thông Kinh Lạc', 'massage-co-vai-gay-chuyen-sau-da-thong-kinh-lac', 45, 950000.00, 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=800&auto=format&fit=crop&q=80', 'Liệu trình tập trung giải quyết dứt điểm các cơn đau nhức cổ vai gáy mạn tính ở người làm việc văn phòng bằng kỹ thuật day ấn huyệt đạo cổ phương.',
'[{"step":1,"title":"Thăm khám điểm co thắt","desc":"Xác định các điểm xơ hóa vùng cơ thang và cơ trám."},{"step":2,"title":"Day ấn huyệt Phong Trì - Kiên Tỉnh","desc":"Giải phóng tắc nghẽn dòng máu nuôi dưỡng não bộ."},{"step":3,"title":"Chườm túi thảo mộc ngải cứu","desc":"Dẫn nhiệt thảo dược làm mềm bó cơ căng cứng."},{"step":4,"title":"Kéo giãn cơ thụ động","desc":"Mở rộng biên độ vận động khớp cổ và vai."}]',
'Chấm dứt cảm giác nặng đầu và tê bì cánh tay; Tăng tuần hoàn máu não, giảm chóng mặt; Phục hồi tư thế chuẩn cho cột sống cổ.',
'Người vừa tiêm thuốc giãn cơ trong 48h hoặc có thoái hóa đốt sống cổ độ nặng chèn ép tủy cần thông báo trước.',
4.88, 52, 135, FALSE, 'active', '2026-01-20 09:30:00'),

(5, 4, 'SRV-005', 'Gói Nghỉ Dưỡng Toàn Diện TranLoc Signature Day Spa', 'goi-nghi-duong-toan-dien-tranloc-signature-day-spa', 120, 1500000.00, 'https://images.unsplash.com/photo-1519823551278-64ac92734fb1?w=800&auto=format&fit=crop&q=80', 'Hành trình 120 phút nghỉ dưỡng thượng lưu trọn vẹn: bắt đầu từ ngâm chân thảo mộc, xông hơi đá muối, massage body đá nóng đến chăm sóc da mặt thanh xuân.',
'[{"step":1,"title":"Ngâm chân & Xông hơi đá muối","desc":"Thải độc sơ khởi trong phòng xông hơi ion âm Himalaya."},{"step":2,"title":"Massage Body Signature","desc":"Liệu pháp phối hợp tay nghề KTV cao cấp và đá ấm 60 phút."},{"step":3,"title":"Chăm sóc da mặt thư thái","desc":"Rửa mặt làm sạch và đắp mặt nạ ngọc trai 30 phút."},{"step":4,"title":"Thưởng trà yến dưỡng nhan","desc":"Dùng trà thảo mộc thanh nhiệt và bánh hạt organic tại sảnh chờ."}]',
'Tái tạo trọn vẹn năng lượng tinh thần và thể chất; Xua tan hoàn toàn mệt mỏi tích tụ sau những ngày làm việc bận rộn.',
'Khách hàng nên ăn nhẹ trước liệu trình 45 phút, không sử dụng rượu bia trước khi đến spa.',
4.98, 41, 95, TRUE, 'active', '2026-02-01 13:00:00'),

(6, 2, 'SRV-006', 'Trị Liệu Trẻ Hóa Da Công Nghệ Sinh Học Tinh Chất Vàng', 'tri-lieu-tre-hoa-da-cong-nghe-sinh-hoc-tinh-chat-vang', 90, 1800000.00, 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=800&auto=format&fit=crop&q=80', 'Liệu trình vương giả sử dụng lá vàng 24K nguyên chất kết hợp điện di peptide giúp làm căng đầy rãnh nhăn, nâng cơ mặt và chống lão hóa tối ưu.',
'[{"step":1,"title":"Thải độc da chuyên sâu","desc":"Tẩy da chết vi hạt ngọc trai và xông hơi thảo dược."},{"step":2,"title":"Chiếu ánh sáng sinh học","desc":"Kích thích sản sinh sợi collagen và elastin tự thân."},{"step":3,"title":"Điện di vàng 24K nano","desc":"Đưa tinh thể vàng nano thẩm thấu trực tiếp qua màng tế bào."},{"step":4,"title":"Khóa ẩm mặt nạ collagen tươi","desc":"Cố định dưỡng chất và làm dịu toàn bộ da mặt."}]',
'Làm mờ nếp nhăn và vết chân chim trông thấy sau 1 buổi; Nâng cơ thon gọn gương mặt; Da căng bóng chuẩn Glass Skin.',
'Không áp dụng cho người dị ứng với kim loại vàng hoặc da đang có vết thương hở.',
4.94, 18, 45, TRUE, 'active', '2026-02-10 15:00:00'),

(7, 1, 'SRV-007', 'Gội Đầu Dưỡng Sinh Thảo Dược & Bấm Huyệt Đầu', 'goi-dau-duong-sinh-thao-duoc-bam-huyet-dau', 60, 450000.00, 'https://images.unsplash.com/photo-1519823551278-64ac92734fb1?w=800&auto=format&fit=crop&q=80', 'Nấu nước gội từ 12 vị thảo dược truyền thống (bồ kết, hương nhu, cỏ mần trầu) kết hợp massage bấm huyệt đầu cổ vai giảm nhức đầu và rụng tóc.',
'[{"step":1,"title":"Khai thông huyệt đạo đầu","desc":"Dùng lược sừng bấm các huyệt Bách Hội, Thái Dương."},{"step":2,"title":"Gội thảo mộc 2 lần","desc":"Làm sạch da đầu dịu nhẹ bằng nước nấu thảo dược tươi ấm."},{"step":3,"title":"Ủ dưỡng thảo dược & xông đầu","desc":"Hấp dưỡng tóc bằng tinh dầu bưởi và vỏ cam thiên nhiên."},{"step":4,"title":"Sấy tóc & Thoa tinh dầu","desc":"Sấy khô chân tóc và bôi tinh chất dưỡng tóc suôn mượt."}]',
'Làm sạch sâu da đầu, sạch gàu ngứa; Giảm chứng đau nửa đầu và mất ngủ; Tóc chắc khỏe mềm mượt.',
'Không có chống chỉ định đặc biệt.',
4.89, 32, 88, FALSE, 'active', '2026-02-15 09:00:00'),

(8, 3, 'SRV-008', 'Liệu Trình Trắng Da Body Bột Ngọc Trai & Sữa Dê', 'lieu-trinh-trang-da-body-bot-ngoc-trai-sua-de', 75, 1100000.00, 'https://images.unsplash.com/photo-1515377905703-c4788e51af15?w=800&auto=format&fit=crop&q=80', 'Ủ trắng toàn thân từ sữa dê tươi tiệt trùng và bột ngọc trai thiên nhiên giàu acid amin giúp cải thiện sắc tố da sạm màu do ánh nắng.',
'[{"step":1,"title":"Tẩy tế bào chết cám gạo","desc":"Làm mịn da bằng cám gạo ngọc trai dịu mát."},{"step":2,"title":"Ủ dưỡng trắng sữa dê","desc":"Thoa hỗn hợp sữa dê bột ngọc trai và ủ phi thuyền hồng ngoại."},{"step":3,"title":"Tắm sạch nước ấm","desc":"Tắm tráng loại bỏ hỗn hợp ủ và cân bằng da."},{"step":4,"title":"Thoa lotion chống nắng","desc":"Bảo vệ làn da mới sau liệu trình dưỡng sáng."}]',
'Làn da sáng hồng tự nhiên sau liệu trình; Không bào mòn da, không bắt nắng.',
'Phụ nữ đang mang thai cần trao đổi kỹ trước khi dùng liệu trình ủ nhiệt.',
4.80, 12, 28, FALSE, 'inactive', '2026-02-20 10:00:00');

-- ============================================================================
-- 9. BẢNG employee_schedules (Ca làm việc 7 ngày/tuần cho 6 nhân viên = 42 bản ghi)
-- ============================================================================
TRUNCATE TABLE `employee_schedules`;
INSERT INTO `employee_schedules` (`employee_id`, `day_of_week`, `start_time`, `end_time`, `is_working`, `created_at`) VALUES
-- EMP-001 (Nguyễn Mai Phương): Ca Sáng (08:30 - 17:30) từ Thứ Hai đến Thứ Sáu, Thứ Bảy làm nửa ngày, Chủ Nhật nghỉ
(1, 1, '08:30:00', '17:30:00', TRUE, '2026-01-10 09:00:00'),
(1, 2, '08:30:00', '17:30:00', TRUE, '2026-01-10 09:00:00'),
(1, 3, '08:30:00', '17:30:00', TRUE, '2026-01-10 09:00:00'),
(1, 4, '08:30:00', '17:30:00', TRUE, '2026-01-10 09:00:00'),
(1, 5, '08:30:00', '17:30:00', TRUE, '2026-01-10 09:00:00'),
(1, 6, '08:30:00', '14:30:00', TRUE, '2026-01-10 09:00:00'),
(1, 7, '08:30:00', '17:30:00', FALSE, '2026-01-10 09:00:00'),

-- EMP-002 (Trần Thu Hà): Làm Thứ Hai, Tư, Sáu, Bảy, Chủ Nhật; Nghỉ Thứ Ba, Năm
(2, 1, '09:00:00', '18:00:00', TRUE, '2026-02-01 09:00:00'),
(2, 2, '09:00:00', '18:00:00', FALSE, '2026-02-01 09:00:00'),
(2, 3, '09:00:00', '18:00:00', TRUE, '2026-02-01 09:00:00'),
(2, 4, '09:00:00', '18:00:00', FALSE, '2026-02-01 09:00:00'),
(2, 5, '09:00:00', '18:00:00', TRUE, '2026-02-01 09:00:00'),
(2, 6, '09:00:00', '18:00:00', TRUE, '2026-02-01 09:00:00'),
(2, 7, '09:00:00', '18:00:00', TRUE, '2026-02-01 09:00:00'),

-- EMP-003 (Lê Mỹ Linh): Chuyên viên Da mặt - Làm Thứ Ba đến Chủ Nhật, Nghỉ Thứ Hai
(3, 1, '09:00:00', '18:00:00', FALSE, '2026-02-10 09:00:00'),
(3, 2, '09:00:00', '18:00:00', TRUE, '2026-02-10 09:00:00'),
(3, 3, '09:00:00', '18:00:00', TRUE, '2026-02-10 09:00:00'),
(3, 4, '09:00:00', '18:00:00', TRUE, '2026-02-10 09:00:00'),
(3, 5, '09:00:00', '18:00:00', TRUE, '2026-02-10 09:00:00'),
(3, 6, '09:00:00', '18:00:00', TRUE, '2026-02-10 09:00:00'),
(3, 7, '09:00:00', '18:00:00', TRUE, '2026-02-10 09:00:00'),

-- EMP-004 (Phạm Hoàng Nam): Ca Chiều Tối (12:00 - 20:30) từ Thứ Hai đến Thứ Bảy, Nghỉ Chủ Nhật
(4, 1, '12:00:00', '20:30:00', TRUE, '2026-03-01 09:00:00'),
(4, 2, '12:00:00', '20:30:00', TRUE, '2026-03-01 09:00:00'),
(4, 3, '12:00:00', '20:30:00', TRUE, '2026-03-01 09:00:00'),
(4, 4, '12:00:00', '20:30:00', TRUE, '2026-03-01 09:00:00'),
(4, 5, '12:00:00', '20:30:00', TRUE, '2026-03-01 09:00:00'),
(4, 6, '12:00:00', '20:30:00', TRUE, '2026-03-01 09:00:00'),
(4, 7, '12:00:00', '20:30:00', FALSE, '2026-03-01 09:00:00'),

-- EMP-005 (Đỗ Lan Anh): Làm Thứ Hai, Ba, Năm, Sáu, Chủ Nhật; Nghỉ Thứ Tư, Bảy
(5, 1, '10:00:00', '19:00:00', TRUE, '2026-03-15 09:00:00'),
(5, 2, '10:00:00', '19:00:00', TRUE, '2026-03-15 09:00:00'),
(5, 3, '10:00:00', '19:00:00', FALSE, '2026-03-15 09:00:00'),
(5, 4, '10:00:00', '19:00:00', TRUE, '2026-03-15 09:00:00'),
(5, 5, '10:00:00', '19:00:00', TRUE, '2026-03-15 09:00:00'),
(5, 6, '10:00:00', '19:00:00', FALSE, '2026-03-15 09:00:00'),
(5, 7, '10:00:00', '19:00:00', TRUE, '2026-03-15 09:00:00'),

-- EMP-006 (Trần Gia Bảo - Admin): Ca Hành chính Quản lý (08:30 - 17:30) Thứ Hai đến Thứ Sáu
(6, 1, '08:30:00', '17:30:00', TRUE, '2026-01-01 08:00:00'),
(6, 2, '08:30:00', '17:30:00', TRUE, '2026-01-01 08:00:00'),
(6, 3, '08:30:00', '17:30:00', TRUE, '2026-01-01 08:00:00'),
(6, 4, '08:30:00', '17:30:00', TRUE, '2026-01-01 08:00:00'),
(6, 5, '08:30:00', '17:30:00', TRUE, '2026-01-01 08:00:00'),
(6, 6, '08:30:00', '17:30:00', FALSE, '2026-01-01 08:00:00'),
(6, 7, '08:30:00', '17:30:00', FALSE, '2026-01-01 08:00:00');

-- ============================================================================
-- 10. BẢNG employee_services (Phân bổ kỹ năng chuyên môn cho KTV)
-- ============================================================================
TRUNCATE TABLE `employee_services`;
INSERT INTO `employee_services` (`employee_id`, `service_id`, `created_at`) VALUES
-- EMP-001 (Mai Phương): Chuyên Massage Đá nóng, Cổ vai gáy, Signature, Gội đầu
(1, 1, '2026-01-10 09:00:00'),
(1, 4, '2026-01-10 09:00:00'),
(1, 5, '2026-01-10 09:00:00'),
(1, 7, '2026-01-10 09:00:00'),

-- EMP-002 (Thu Hà): Massage body, Thải độc Detox, Gội đầu
(2, 1, '2026-02-01 09:00:00'),
(2, 3, '2026-02-01 09:00:00'),
(2, 7, '2026-02-01 09:00:00'),

-- EMP-003 (Mỹ Linh): Chăm sóc da mặt hoa sen, Trẻ hóa vàng 24K, Gói Signature
(3, 2, '2026-02-10 09:00:00'),
(3, 5, '2026-02-10 09:00:00'),
(3, 6, '2026-02-10 09:00:00'),

-- EMP-004 (Hoàng Nam): Cổ vai gáy đả thông kinh lạc, Massage đá nóng
(4, 1, '2026-03-01 09:00:00'),
(4, 4, '2026-03-01 09:00:00'),

-- EMP-005 (Lan Anh): Body Detox, Chăm sóc da mặt hoa sen, Gói Signature
(5, 2, '2026-03-15 09:00:00'),
(5, 3, '2026-03-15 09:00:00'),
(5, 5, '2026-03-15 09:00:00'),

-- EMP-006 (Gia Bảo): Đủ tiêu chuẩn thực hiện tất cả dịch vụ
(6, 1, '2026-01-01 08:00:00'),
(6, 2, '2026-01-01 08:00:00'),
(6, 3, '2026-01-01 08:00:00'),
(6, 4, '2026-01-01 08:00:00'),
(6, 5, '2026-01-01 08:00:00'),
(6, 6, '2026-01-01 08:00:00');

-- ============================================================================
-- 11. BẢNG employee_time_off (Ngày nghỉ phép của KTV)
-- ============================================================================
TRUNCATE TABLE `employee_time_off`;
INSERT INTO `employee_time_off` (`id`, `employee_id`, `start_date`, `end_date`, `reason`, `status`, `approved_by`, `created_at`) VALUES
(1, 1, '2026-11-20', '2026-11-21', 'Nghỉ phép gia đình thường niên', 'approved', 1, '2026-11-01 10:00:00'),
(2, 4, '2026-11-25', '2026-11-25', 'Khám sức khỏe định kỳ', 'pending', NULL, '2026-11-08 14:30:00');

-- ============================================================================
-- 12. BẢNG vouchers (4 chương trình khuyến mãi)
-- ============================================================================
TRUNCATE TABLE `vouchers`;
INSERT INTO `vouchers` (`id`, `code`, `name`, `discount_type`, `discount_value`, `max_discount_amount`, `min_order_value`, `start_date`, `end_date`, `usage_limit`, `used_count`, `per_user_limit`, `applicable_to`, `is_active`, `created_at`) VALUES
(1, 'LUMIERE20', 'Ưu đãi Khai xuân Giảm 20%', 'percentage', 20.00, 300000.00, 500000.00, '2026-10-01 00:00:00', '2026-12-31 23:59:59', 200, 24, 1, 'all', TRUE, '2026-10-01 00:00:00'),
(2, 'WELCOME20', 'Chào mừng thành viên mới Giảm 20%', 'percentage', 20.00, 200000.00, 0.00, '2026-01-01 00:00:00', '2026-12-31 23:59:59', 500, 150, 1, 'product', TRUE, '2026-01-01 00:00:00'),
(3, 'RELAX100K', 'Giảm 100K cho Lịch hẹn trên 800K', 'fixed', 100000.00, NULL, 800000.00, '2026-10-15 00:00:00', '2026-11-30 23:59:59', 100, 18, 2, 'service', TRUE, '2026-10-15 00:00:00'),
(4, 'GLOWSUMMER', 'Gói Trẻ Hóa Giảm 15%', 'percentage', 15.00, 250000.00, 600000.00, '2026-11-01 00:00:00', '2026-11-30 23:59:59', 50, 5, 1, 'all', TRUE, '2026-11-01 00:00:00');

-- ============================================================================
-- 13. BẢNG orders (8 đơn hàng mẫu)
-- ============================================================================
TRUNCATE TABLE `orders`;
INSERT INTO `orders` (`id`, `order_code`, `user_id`, `customer_name`, `customer_phone`, `customer_email`, `shipping_address`, `subtotal`, `voucher_id`, `voucher_code`, `discount_amount`, `shipping_fee`, `total_price`, `payment_method`, `payment_status`, `status`, `is_stock_deducted`, `notes`, `created_at`) VALUES
(1, 'ORD-20261109-082', 9, 'Trần Hoàng Yến', '0987654321', 'hoangyen@gmail.com', 'Số 18 Phố Huế, Hoàn Kiếm, Hà Nội', 900000.00, 2, 'WELCOME20', 180000.00, 0.00, 720000.00, 'bank_transfer', 'unpaid', 'pending', TRUE, 'Giao giờ hành chính, gọi trước 15 phút.', '2026-11-09 10:25:00'),
(2, 'ORD-8825', 3, 'Nguyễn Thu Thủy', '0912345678', 'customer@lumiere.test', 'Số 45 Lê Duẩn, Phường Bến Nghé, Quận 1, TP.HCM', 1340000.00, 1, 'LUMIERE20', 268000.00, 0.00, 1072000.00, 'bank_transfer', 'paid', 'confirmed', TRUE, 'Đóng gói quà tặng giúp mình nhé.', '2026-11-09 09:15:00'),
(3, 'ORD-8824', 10, 'Vũ Minh Khang', '0913222333', 'minhkhang@gmail.com', 'Căn hộ Riverpark Premier, Phú Mỹ Hưng, Quận 7, TP.HCM', 890000.00, NULL, NULL, 0.00, 30000.00, 920000.00, 'COD', 'unpaid', 'processing', TRUE, 'Để lễ tân tòa nhà nếu vắng mặt.', '2026-11-08 14:10:00'),
(4, 'ORD-8823', 11, 'Phạm Thanh Hương', '0914333444', 'thanhhuong@gmail.com', 'Số 72 Nguyễn Chí Thanh, Đống Đa, Hà Nội', 1250000.00, 1, 'LUMIERE20', 250000.00, 0.00, 1000000.00, 'bank_transfer', 'paid', 'shipping', TRUE, 'Giao nhanh trước Thứ 6.', '2026-11-07 11:20:00'),
(5, 'ORD-8822', 12, 'Đặng Mai Linh', '0915444555', 'mailinh@gmail.com', 'Biệt thự Vườn Đào, Tây Hồ, Hà Nội', 1170000.00, NULL, NULL, 0.00, 0.00, 1170000.00, 'COD', 'paid', 'delivered', TRUE, 'Đã nhận hàng nguyên vẹn, rất hài lòng.', '2026-11-05 15:45:00'),
(6, 'ORD-8821', 9, 'Trần Hoàng Yến', '0987654321', 'hoangyen@gmail.com', 'Số 18 Phố Huế, Hoàn Kiếm, Hà Nội', 620000.00, NULL, NULL, 0.00, 30000.00, 650000.00, 'COD', 'paid', 'delivered', TRUE, 'Giao hàng tốt.', '2026-10-28 09:20:00'),
(7, 'ORD-8820', 10, 'Vũ Minh Khang', '0913222333', 'minhkhang@gmail.com', 'Quận 7, TP. Hồ Chí Minh', 350000.00, NULL, NULL, 0.00, 30000.00, 380000.00, 'COD', 'unpaid', 'cancelled', FALSE, 'Khách đổi ý muốn mua combo lớn hơn.', '2026-11-06 16:00:00'),
(8, 'ORD-8819', NULL, 'Khách Vãng Lai (Chị Lan)', '0909999888', 'lan.nguyen@example.com', 'Toà Landmark 81, Bình Thạnh, TP.HCM', 450000.00, NULL, NULL, 0.00, 30000.00, 480000.00, 'COD', 'unpaid', 'confirmed', TRUE, 'Đặt hàng không cần tài khoản.', '2026-11-09 11:00:00');

-- Cập nhật thông tin hủy cho đơn 7
UPDATE `orders` SET `cancelled_at` = '2026-11-06 17:30:00', `cancelled_reason` = 'Khách hàng liên hệ tổng đài yêu cầu hủy để gộp đơn khác.' WHERE `id` = 7;

-- ============================================================================
-- 14. BẢNG order_items (15 mặt hàng chi tiết trong 8 đơn hàng)
-- ============================================================================
TRUNCATE TABLE `order_items`;
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_sku`, `unit_price`, `quantity`, `subtotal`, `created_at`) VALUES
-- Đơn 1
(1, 1, 1, 'Tinh Dầu Thảo Mộc Phục Hồi Da Tràm Trà', 'PRD-001', 450000.00, 2, 900000.00, '2026-11-09 10:25:00'),

-- Đơn 2
(2, 2, 1, 'Tinh Dầu Thảo Mộc Phục Hồi Da Tràm Trà', 'PRD-001', 450000.00, 1, 450000.00, '2026-11-09 09:15:00'),
(3, 2, 2, 'Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen', 'PRD-002', 890000.00, 1, 890000.00, '2026-11-09 09:15:00'),

-- Đơn 3
(4, 3, 2, 'Serum Tái Tạo Da Chuyên Sâu Tế Bào Gốc Hoa Sen', 'PRD-002', 890000.00, 1, 890000.00, '2026-11-08 14:10:00'),

-- Đơn 4
(5, 4, 3, 'Kem Dưỡng Ẩm Chuyên Sâu Hoa Trà & Vitamin E', 'PRD-003', 620000.00, 1, 620000.00, '2026-11-07 11:20:00'),
(6, 4, 11, 'Xịt Khoáng Tươi Hoa Hồng Damask Hữu Cơ', 'PRD-011', 310000.00, 1, 310000.00, '2026-11-07 11:20:00'),
(7, 4, 5, 'Tinh Dầu Cam Ngọt Thư Giãn Ylang & Sweet Orange', 'PRD-005', 320000.00, 1, 320000.00, '2026-11-07 11:20:00'),

-- Đơn 5
(8, 5, 8, 'Nến Thơm Trị Liệu Gỗ Đàn Hương & Bạch Đậu Khấu', 'PRD-008', 550000.00, 1, 550000.00, '2026-11-05 15:45:00'),
(9, 5, 3, 'Kem Dưỡng Ẩm Chuyên Sâu Hoa Trà & Vitamin E', 'PRD-003', 620000.00, 1, 620000.00, '2026-11-05 15:45:00'),

-- Đơn 6
(10, 6, 3, 'Kem Dưỡng Ẩm Chuyên Sâu Hoa Trà & Vitamin E', 'PRD-003', 620000.00, 1, 620000.00, '2026-10-28 09:20:00'),

-- Đơn 7 (Bị hủy)
(11, 7, 6, 'Muối Tẩy Tế Bào Chết Toàn Thân Thảo Dược & Muối Hồng', 'PRD-006', 350000.00, 1, 350000.00, '2026-11-06 16:00:00'),

-- Đơn 8
(12, 8, 1, 'Tinh Dầu Thảo Mộc Phục Hồi Da Tràm Trà', 'PRD-001', 450000.00, 1, 450000.00, '2026-11-09 11:00:00');

-- ============================================================================
-- 15. BẢNG payments (8 giao dịch thanh toán)
-- ============================================================================
TRUNCATE TABLE `payments`;
INSERT INTO `payments` (`id`, `order_id`, `payment_code`, `payment_method`, `amount`, `payment_status`, `bank_reference`, `proof_image`, `confirmed_by`, `confirmed_at`, `notes`, `created_at`) VALUES
(1, 1, 'PAY-20261109-082', 'bank_transfer', 720000.00, 'pending', NULL, NULL, NULL, NULL, 'Khách chọn chuyển khoản VietQR, đang chờ khách quét mã thanh toán.', '2026-11-09 10:25:00'),
(2, 2, 'PAY-8825-01', 'bank_transfer', 1072000.00, 'completed', 'FT2631398825', 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=400&auto=format&fit=crop&q=80', 1, '2026-11-09 09:40:00', 'Đã đối soát khớp tiền vào tài khoản VietComBank TranLoc SPA.', '2026-11-09 09:15:00'),
(3, 3, 'PAY-8824-01', 'COD', 920000.00, 'pending', NULL, NULL, NULL, NULL, 'Thu tiền mặt tận nơi khi giao hàng.', '2026-11-08 14:10:00'),
(4, 4, 'PAY-8823-01', 'bank_transfer', 1000000.00, 'completed', 'MB2631182390', 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=400&auto=format&fit=crop&q=80', 1, '2026-11-07 11:50:00', 'Xác nhận chuyển khoản thành công.', '2026-11-07 11:20:00'),
(5, 5, 'PAY-8822-01', 'COD', 1170000.00, 'completed', 'COD-DELIVERED-05', NULL, 1, '2026-11-06 14:30:00', 'Shipper đã nộp tiền mặt về quầy thu ngân.', '2026-11-05 15:45:00'),
(6, 6, 'PAY-8821-01', 'COD', 650000.00, 'completed', 'COD-DELIVERED-06', NULL, 1, '2026-10-29 10:00:00', 'Khách đã thanh toán khi nhận hàng.', '2026-10-28 09:20:00'),
(7, 7, 'PAY-8820-01', 'COD', 380000.00, 'failed', NULL, NULL, NULL, NULL, 'Đơn hàng bị hủy trước khi giao.', '2026-11-06 16:00:00'),
(8, 8, 'PAY-8819-01', 'COD', 480000.00, 'pending', NULL, NULL, NULL, NULL, 'Giao hàng thu tiền COD.', '2026-11-09 11:00:00');

-- ============================================================================
-- 16. BẢNG appointments (12 cuộc hẹn Spa không trùng giờ)
-- ============================================================================
TRUNCATE TABLE `appointments`;
INSERT INTO `appointments` (`id`, `appointment_code`, `user_id`, `employee_id`, `customer_name`, `customer_phone`, `customer_email`, `appointment_date`, `start_time`, `end_time`, `total_duration`, `buffer_minutes`, `subtotal`, `voucher_id`, `voucher_code`, `discount_amount`, `total_price`, `payment_method`, `payment_status`, `status`, `health_notes`, `room`, `staff_notes`, `created_at`) VALUES
-- Cuộc hẹn chính của Chuyên viên Mai Phương (EMP-001) khớp Master Demo Data
(1, 'BK-20261111-041', 9, 1, 'Trần Hoàng Yến', '0987654321', 'hoangyen@gmail.com', '2026-11-11', '14:30:00', '15:45:00', 60, 15, 650000.00, NULL, NULL, 0.00, 650000.00, 'COD', 'unpaid', 'confirmed', 'Khách hay bị mỏi nhiều ở thắt lưng và bả vai. Mong muốn lực massage vừa phải.', 'Phòng VIP 02', NULL, '2026-11-08 10:15:00'),

-- Lịch hẹn hôm nay 2026-11-09 của EMP-001 (Mai Phương)
(2, 'LMR-7721', 3, 1, 'Nguyễn Thu Thủy', '0912345678', 'customer@lumiere.test', '2026-11-09', '10:00:00', '11:15:00', 60, 15, 650000.00, NULL, NULL, 0.00, 650000.00, 'bank_transfer', 'paid', 'completed', 'Vùng vai gáy căng cứng sau chuyến bay dài. Áp lực massage: Trung bình khá.', 'Phòng VIP 02', 'Khách phản hồi cơ thể nhẹ nhõm, đã uống trà ấm sau trị liệu.', '2026-11-07 14:00:00'),
(3, 'LMR-7720', 10, 1, 'Vũ Minh Khang', '0913222333', 'minhkhang@gmail.com', '2026-11-09', '14:00:00', '15:00:00', 45, 15, 950000.00, 3, 'RELAX100K', 100000.00, 850000.00, 'COD', 'unpaid', 'confirmed', 'Đau nhức thắt lưng do ngồi văn phòng nhiều.', 'Phòng Trị Liệu 01', NULL, '2026-11-08 09:30:00'),

-- Lịch hẹn của EMP-002 (Thu Hà)
(4, 'LMR-7719', 11, 2, 'Phạm Thanh Hương', '0914333444', 'thanhhuong@gmail.com', '2026-11-09', '09:30:00', '11:15:00', 90, 15, 1200000.00, NULL, NULL, 0.00, 1200000.00, 'bank_transfer', 'paid', 'completed', 'Khách muốn thanh lọc cơ thể và thư giãn sâu.', 'Phòng Detox 03', 'Hoàn thành liệu trình đúng quy trình quấn nóng.', '2026-11-06 11:20:00'),
(5, 'LMR-7718', 12, 2, 'Đặng Mai Linh', '0915444555', 'mailinh@gmail.com', '2026-11-11', '10:00:00', '11:15:00', 60, 15, 650000.00, NULL, NULL, 0.00, 650000.00, 'COD', 'unpaid', 'pending', 'Khách thích tinh dầu lavender thư thái.', 'Phòng Trị Liệu 02', NULL, '2026-11-09 08:30:00'),

-- Lịch hẹn của EMP-003 (Mỹ Linh - Chuyên viên da mặt)
(6, 'LMR-7717', 9, 3, 'Trần Hoàng Yến', '0987654321', 'hoangyen@gmail.com', '2026-11-10', '14:30:00', '16:00:00', 75, 15, 850000.00, NULL, NULL, 0.00, 850000.00, 'COD', 'unpaid', 'confirmed', 'Da khô mất nước sau chuyến công tác.', 'Phòng Thẩm Mỹ 01', NULL, '2026-11-08 16:40:00'),
(7, 'LMR-7716', 3, 3, 'Nguyễn Thu Thủy', '0912345678', 'customer@lumiere.test', '2026-11-12', '10:00:00', '11:45:00', 90, 15, 1800000.00, 1, 'LUMIERE20', 250000.00, 1550000.00, 'bank_transfer', 'paid', 'confirmed', 'Trẻ hóa da đón tiệc cuối tuần.', 'Phòng Thẩm Mỹ 01', NULL, '2026-11-09 09:15:00'),

-- Lịch hẹn của EMP-004 (Hoàng Nam - Đả thông kinh lạc)
(8, 'LMR-7715', 10, 4, 'Vũ Minh Khang', '0913222333', 'minhkhang@gmail.com', '2026-11-10', '16:00:00', '17:00:00', 45, 15, 950000.00, NULL, NULL, 0.00, 950000.00, 'COD', 'unpaid', 'confirmed', 'Yêu cầu lực massage mạnh.', 'Phòng Kinh Lạc 02', NULL, '2026-11-08 15:00:00'),

-- Lịch hẹn của EMP-005 (Lan Anh) - Cuộc hẹn gộp 2 dịch vụ
(9, 'LMR-7714', 11, 5, 'Phạm Thanh Hương', '0914333444', 'thanhhuong@gmail.com', '2026-11-12', '14:00:00', '16:45:00', 150, 15, 2050000.00, NULL, NULL, 0.00, 2050000.00, 'bank_transfer', 'paid', 'confirmed', 'Gộp 2 dịch vụ: Chăm sóc da mặt hoa sen (75p) + Massage Đá nóng (60p) + 15m đệm.', 'Phòng VIP 01', NULL, '2026-11-08 17:30:00'),

-- Lịch hẹn quá khứ đã hoàn thành (EMP-001 Mai Phương)
(10, 'BK-20261025-014', 9, 1, 'Trần Hoàng Yến', '0987654321', 'hoangyen@gmail.com', '2026-10-25', '15:00:00', '16:15:00', 60, 15, 650000.00, NULL, NULL, 0.00, 650000.00, 'bank_transfer', 'paid', 'completed', 'Khách quen, dùng tinh dầu tràm trà.', 'Phòng VIP 02', 'Dịch vụ hoàn tất hoàn hảo, khách rất hài lòng.', '2026-10-20 14:00:00'),

-- Lịch hẹn bị hủy
(11, 'LMR-7713', 12, 1, 'Đặng Mai Linh', '0915444555', 'mailinh@gmail.com', '2026-11-08', '11:00:00', '12:15:00', 60, 15, 650000.00, NULL, NULL, 0.00, 650000.00, 'COD', 'unpaid', 'cancelled', 'Khách bận việc đột xuất.', 'Phòng Trị Liệu 01', NULL, '2026-11-07 10:00:00'),

-- Lịch hẹn vắng mặt (No-show)
(12, 'LMR-7712', 3, 2, 'Nguyễn Thu Thủy', '0912345678', 'customer@lumiere.test', '2026-11-06', '15:00:00', '16:15:00', 60, 15, 650000.00, NULL, NULL, 0.00, 650000.00, 'COD', 'unpaid', 'no_show', 'Quá giờ hẹn 45 phút khách không đến, gọi không nghe máy.', 'Phòng VIP 01', 'KTV đã giải phóng phòng sau 30 phút chờ đợi.', '2026-11-05 09:00:00');

UPDATE `appointments` SET `cancelled_at` = '2026-11-08 08:30:00', `cancelled_reason` = 'Khách gọi điện thông báo hủy trước 2.5 tiếng do bận công tác đột xuất.' WHERE `id` = 11;

-- ============================================================================
-- 17. BẢNG appointment_services (Chi tiết dịch vụ trong 12 cuộc hẹn)
-- ============================================================================
TRUNCATE TABLE `appointment_services`;
INSERT INTO `appointment_services` (`id`, `appointment_id`, `service_id`, `service_name`, `duration_minutes`, `price`, `execution_order`, `created_at`) VALUES
-- Cuộc hẹn 1 (Đơn dịch vụ)
(1, 1, 1, 'Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc', 60, 650000.00, 1, '2026-11-08 10:15:00'),

-- Cuộc hẹn 2
(2, 2, 1, 'Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc', 60, 650000.00, 1, '2026-11-07 14:00:00'),

-- Cuộc hẹn 3
(3, 3, 4, 'Massage Cổ Vai Gáy Chuyên Sâu Đả Thông Kinh Lạc', 45, 950000.00, 1, '2026-11-08 09:30:00'),

-- Cuộc hẹn 4
(4, 4, 3, 'Trị Liệu Thải Độc & Trẻ Hóa Da Toàn Thân Body Detox', 90, 1200000.00, 1, '2026-11-06 11:20:00'),

-- Cuộc hẹn 5
(5, 5, 1, 'Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc', 60, 650000.00, 1, '2026-11-09 08:30:00'),

-- Cuộc hẹn 6
(6, 6, 2, 'Chăm Sóc Da Mặt Chuyên Sâu Tế Bào Gốc Hoa Sen', 75, 850000.00, 1, '2026-11-08 16:40:00'),

-- Cuộc hẹn 7
(7, 7, 6, 'Trị Liệu Trẻ Hóa Da Công Nghệ Sinh Học Tinh Chất Vàng', 90, 1800000.00, 1, '2026-11-09 09:15:00'),

-- Cuộc hẹn 8
(8, 8, 4, 'Massage Cổ Vai Gáy Chuyên Sâu Đả Thông Kinh Lạc', 45, 950000.00, 1, '2026-11-08 15:00:00'),

-- Cuộc hẹn 9 (GỘP 2 DỊCH VỤ trong 1 cuộc hẹn: Da mặt hoa sen 75p + Massage đá nóng 60p)
(9, 9, 2, 'Chăm Sóc Da Mặt Chuyên Sâu Tế Bào Gốc Hoa Sen', 75, 850000.00, 1, '2026-11-08 17:30:00'),
(10, 9, 1, 'Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc', 60, 650000.00, 2, '2026-11-08 17:30:00'),

-- Cuộc hẹn 10
(11, 10, 1, 'Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc', 60, 650000.00, 1, '2026-10-20 14:00:00'),

-- Cuộc hẹn 11
(12, 11, 1, 'Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc', 60, 650000.00, 1, '2026-11-07 10:00:00'),

-- Cuộc hẹn 12
(13, 12, 1, 'Massage Trị Liệu Toàn Thân Đá Nóng & Tinh Dầu Thảo Mộc', 60, 650000.00, 1, '2026-11-05 09:00:00');

-- ============================================================================
-- 18. BẢNG voucher_usages (4 lượt sử dụng thực tế)
-- ============================================================================
TRUNCATE TABLE `voucher_usages`;
INSERT INTO `voucher_usages` (`id`, `voucher_id`, `user_id`, `order_id`, `appointment_id`, `discount_amount`, `used_at`) VALUES
(1, 2, 9, 1, NULL, 180000.00, '2026-11-09 10:25:00'),
(2, 1, 3, 2, NULL, 268000.00, '2026-11-09 09:15:00'),
(3, 3, 10, NULL, 3, 100000.00, '2026-11-08 09:30:00'),
(4, 1, 3, NULL, 7, 250000.00, '2026-11-09 09:15:00');

-- ============================================================================
-- 19. BẢNG reviews (8 đánh giá xác thực)
-- ============================================================================
TRUNCATE TABLE `reviews`;
INSERT INTO `reviews` (`id`, `user_id`, `reviewable_type`, `product_id`, `service_id`, `order_item_id`, `appointment_id`, `rating`, `comment`, `status`, `is_featured`, `admin_reply`, `replied_at`, `created_at`) VALUES
-- Đánh giá sản phẩm từ đơn hàng đã giao (Đơn 5 và Đơn 6)
(1, 12, 'product', 8, NULL, 8, NULL, 5, 'Mùi nến thơm gỗ đàn hương cực kỳ sang trọng, thư giãn sau giờ làm việc. Sáp đậu nành cháy sạch, không khói.', 'approved', TRUE, 'TranLoc SPA cảm ơn Chị Mai Linh đã yêu thích mùi hương nến gỗ đàn hương!', '2026-11-06 10:00:00', '2026-11-06 09:15:00'),
(2, 12, 'product', 3, NULL, 9, NULL, 5, 'Chất kem hoa trà mỏng nhẹ, cấp ẩm tốt mà không bí da một chút nào.', 'approved', TRUE, NULL, NULL, '2026-11-06 09:30:00'),
(3, 9, 'product', 3, NULL, 10, NULL, 5, 'Đã dùng sang hũ thứ 2, da mềm mọng rõ rệt vào buổi sáng.', 'approved', FALSE, NULL, NULL, '2026-10-30 14:20:00'),

-- Đánh giá dịch vụ từ lịch hẹn đã hoàn thành (Lịch hẹn 2, 4, 10)
(4, 3, 'service', NULL, 1, NULL, 2, 5, 'Chuyên viên Mai Phương tay nghề điêu luyện, lực ấn rất đầm và êm. Đá nóng giúp lưng mình hết đau mỏi hẳn.', 'approved', TRUE, 'Dạ TranLoc SPA cảm ơn Chị Thủy. Chúc Chị luôn tràn đầy năng lượng tích cực!', '2026-11-09 13:00:00', '2026-11-09 11:30:00'),
(5, 11, 'service', NULL, 3, NULL, 4, 5, 'Liệu trình detox rất thư giãn, mồ hôi toát ra nhẹ nhõm vô cùng. Không gian spa thơm mùi thảo mộc thiên nhiên.', 'approved', TRUE, NULL, NULL, '2026-11-09 12:00:00'),
(6, 9, 'service', NULL, 1, NULL, 10, 5, 'Không gian phòng VIP yên tĩnh tuyệt đối, tiếng nhạc du dương, dịch vụ chu đáo từ ly trà chào mừng.', 'approved', TRUE, NULL, NULL, '2026-10-25 17:00:00'),

-- Đánh giá đang chờ duyệt (Pending)
(7, 10, 'product', 2, NULL, 4, NULL, 4, 'Serum dùng êm, cấp ẩm tốt, chai thủy tinh cầm chắc tay.', 'pending', FALSE, NULL, NULL, '2026-11-09 08:00:00'),

-- Đánh giá bị ẩn (Hidden do từ ngữ chưa phù hợp)
(8, 11, 'product', 1, NULL, 1, NULL, 2, 'Giao hàng hơi lâu hơn dự kiến 1 ngày.', 'hidden', FALSE, 'Bộ phận CSKH đã liên hệ hỗ trợ gửi quà tặng xin lỗi Chị Hương.', '2026-11-08 10:00:00', '2026-11-07 19:00:00');

-- ============================================================================
-- 20. BẢNG chatbot_conversations (4 phiên hội thoại mẫu)
-- ============================================================================
TRUNCATE TABLE `chatbot_conversations`;
INSERT INTO `chatbot_conversations` (`id`, `session_token`, `user_id`, `title`, `metadata`, `status`, `created_at`) VALUES
(1, 'sess_abc123xyz_01', 9, 'Tư vấn liệu trình đau mỏi vai gáy', '{"device":"iPhone 15 Pro","browser":"Safari Mobile","page":"/pages/customer/services.html"}', 'active', '2026-11-09 09:30:00'),
(2, 'sess_def456uvw_02', 3, 'Hỏi về thành phần Serum Tế bào gốc hoa sen', '{"device":"MacBook Pro","browser":"Chrome 122","page":"/pages/customer/product-detail.html?id=2"}', 'active', '2026-11-09 10:00:00'),
(3, 'sess_guest789_03', NULL, 'Khách vãng lai hỏi giờ mở cửa và địa chỉ Spa', '{"device":"Windows 11 PC","browser":"Edge","page":"/pages/customer/about.html"}', 'ended', '2026-11-08 15:00:00'),
(4, 'sess_guest999_04', NULL, 'Tư vấn quà tặng nến thơm và tinh dầu', '{"device":"iPad Air","browser":"Safari","page":"/pages/customer/products.html"}', 'active', '2026-11-09 11:15:00');

-- ============================================================================
-- 21. BẢNG chatbot_messages (14 tin nhắn hội thoại)
-- ============================================================================
TRUNCATE TABLE `chatbot_messages`;
INSERT INTO `chatbot_messages` (`id`, `conversation_id`, `sender_role`, `message`, `referenced_service_ids`, `referenced_product_ids`, `disclaimer_included`, `created_at`) VALUES
-- Hội thoại 1: Tư vấn đau mỏi vai gáy
(1, 1, 'user', 'Chào em, chị ngồi làm việc máy tính nhiều nên vùng cổ vai gáy hay bị căng cứng và đau nhức. Bên em có gói nào phù hợp không?', NULL, NULL, FALSE, '2026-11-09 09:30:05'),
(2, 1, 'assistant', 'Dạ em chào Chị Yến ạ! Dạ với tình trạng mỏi cơ cổ vai gáy do làm việc văn phòng, TranLoc SPA xin phép gợi ý Chị trải nghiệm liệu trình **Massage Cổ Vai Gáy Chuyên Sâu Đả Thông Kinh Lạc (45 phút - 950.000 đ)** hoặc gói **Massage Trị Liệu Đá Nóng Toàn Thân (60 phút - 650.000 đ)** ạ. Kỹ thuật viên sẽ tập trung day ấn các điểm co thắt và chườm túi ngải cứu ấm giúp giải phóng ứ trệ kinh lạc tức thì ạ.', '[1, 4]', NULL, TRUE, '2026-11-09 09:30:25'),
(3, 1, 'user', 'Liệu trình đá nóng có nóng rát không em? Chị da hơi nhạy cảm.', NULL, NULL, FALSE, '2026-11-09 09:31:10'),
(4, 1, 'assistant', 'Dạ Chị hoàn toàn yên tâm ạ! Đá bazan núi lửa tự nhiên được giữ ở nhiệt độ êm dịu từ 45-50°C và kỹ thuật viên luôn kiểm tra độ ấm trên lòng bàn tay trước khi tiếp xúc với da Chị. Kết hợp tinh dầu tràm trà hữu cơ sẽ làm dịu và nuôi dưỡng làn da nhạy cảm rất an toàn ạ.', '[1]', '[1]', TRUE, '2026-11-09 09:31:30'),

-- Hội thoại 2: Hỏi thành phần Serum
(5, 2, 'user', 'Cho mình hỏi Serum tế bào gốc hoa sen này da dầu mụn dùng được không bạn?', NULL, NULL, FALSE, '2026-11-09 10:00:15'),
(6, 2, 'assistant', 'Dạ em chào Chị Thủy ạ! Dạ Serum Tế Bào Gốc Hoa Sen bên em có kết cấu lỏng nhẹ gốc nước (Water-based) kết hợp Niacinamide 5% và chiết xuất hoa sen, hoàn toàn không chứa dầu khoáng hay hương liệu tổng hợp nên rất thoáng nhẹ, hỗ trợ kiềm dầu và phục hồi da dầu mụn rất tốt ạ.', NULL, '[2]', FALSE, '2026-11-09 10:00:40'),

-- Hội thoại 3: Giờ mở cửa
(7, 3, 'user', 'Spa mở cửa đến mấy giờ vậy bạn? Có chỗ đỗ xe ô tô không?', NULL, NULL, FALSE, '2026-11-08 15:00:10'),
(8, 3, 'assistant', 'Dạ TranLoc SPA hân hạnh đón tiếp Quý Khách từ **08:00 đến 20:30** tất cả các ngày trong tuần (kể cả Thứ Bảy và Chủ Nhật) ạ. Cơ sở tại 150/8 Nguyễn Như Hạnh, Thanh Khê, Đà Nẵng của bên em rất thuận tiện đón tiếp ạ!', NULL, NULL, FALSE, '2026-11-08 15:00:25'),

-- Hội thoại 4: Tư vấn quà tặng
(9, 4, 'user', 'Mình muốn mua một món quà tặng sinh nhật bạn gái thích mùi gỗ ấm thì nên chọn sản phẩm nào?', NULL, NULL, FALSE, '2026-11-09 11:15:05'),
(10, 4, 'assistant', 'Dạ TranLoc SPA gợi ý Bạn chọn **Nến Thơm Trị Liệu Gỗ Đàn Hương & Bạch Đậu Khấu (550.000 đ)** ạ. Mùi hương gỗ đàn hương tự nhiên tạo cảm giác ấm cúng, sang trọng và thư thái. Bên em có hỗ trợ hộp quà thắt nơ lụa cao cấp miễn phí kèm thiệp chúc mừng nữa ạ!', NULL, '[8]', FALSE, '2026-11-09 11:15:35');

-- ============================================================================
-- 22. BẢNG notifications (8 thông báo mẫu)
-- ============================================================================
TRUNCATE TABLE `notifications`;
INSERT INTO `notifications` (`id`, `user_id`, `target_role`, `title`, `message`, `type`, `reference_type`, `reference_id`, `is_read`, `read_at`, `created_at`) VALUES
-- Thông báo cho Customer (user_id = 9)
(1, 9, 'customer', 'Lịch hẹn đã được xác nhận', 'Lịch hẹn #BK-20261111-041 lúc 14:30 ngày 11/11/2026 với Chuyên viên Mai Phương đã được xác nhận.', 'appointment', 'appointments', 1, FALSE, NULL, '2026-11-09 09:00:00'),
(2, 9, 'customer', 'Đơn hàng mới được tiếp nhận', 'Đơn hàng #ORD-20261109-082 của bạn đã được ghi nhận vào hệ thống.', 'order', 'orders', 1, TRUE, '2026-11-09 10:30:00', '2026-11-09 10:25:00'),

-- Thông báo cho Staff (user_id = 2 - Mai Phương)
(3, 2, 'staff', 'Lịch hẹn mới được gán', 'Bạn được phân công phục vụ Khách hàng Trần Hoàng Yến vào lúc 14:30 Thứ Tư (11/11).', 'appointment', 'appointments', 1, FALSE, NULL, '2026-11-09 09:00:00'),
(4, 2, 'staff', 'Lịch hẹn sắp diễn ra', 'Bạn có lịch hẹn #LMR-7720 lúc 14:00 hôm nay tại Phòng Trị Liệu 01.', 'appointment', 'appointments', 3, FALSE, NULL, '2026-11-09 13:00:00'),

-- Thông báo cho Admin (target_role = 'admin')
(5, NULL, 'admin', 'Cảnh báo tồn kho thấp', 'Sản phẩm "Dầu Massage Toàn Thân Hạnh Nhân" chỉ còn 2 chai trong kho.', 'inventory', 'products', 10, FALSE, NULL, '2026-11-09 08:30:00'),
(6, NULL, 'admin', 'Cảnh báo tồn kho thấp', 'Sản phẩm "Nến Thơm Trị Liệu Gỗ Đàn Hương" chỉ còn 3 hộp trong kho.', 'inventory', 'products', 8, FALSE, NULL, '2026-11-09 08:30:00'),
(7, NULL, 'admin', 'Đơn hàng mới cần đối soát', 'Đơn hàng #ORD-20261109-082 (720.000 đ) thanh toán VietQR cần kiểm tra sao kê.', 'order', 'orders', 1, FALSE, NULL, '2026-11-09 10:25:00'),
(8, NULL, 'admin', 'Lịch hẹn mới đang chờ duyệt', 'Lịch hẹn mới #LMR-7718 của Khách Đặng Mai Linh đang chờ duyệt.', 'appointment', 'appointments', 5, FALSE, NULL, '2026-11-09 08:30:00');

-- ============================================================================
-- 23. BẢNG activity_logs (10 nhật ký kiểm toán quản trị)
-- ============================================================================
TRUNCATE TABLE `activity_logs`;
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `module`, `record_id`, `old_values`, `new_values`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'UPDATE_ORDER_STATUS', 'orders', 2, '{"status":"pending","payment_status":"unpaid"}', '{"status":"confirmed","payment_status":"paid"}', 'Admin xác nhận thanh toán thành công đơn hàng #ORD-8825 qua chuyển khoản Vietcombank.', '192.168.1.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/122.0.0.0', '2026-11-09 09:40:00'),
(2, 1, 'UPDATE_APPT_STATUS', 'appointments', 1, '{"status":"pending"}', '{"status":"confirmed","room":"Phòng VIP 02"}', 'Admin duyệt lịch hẹn #BK-20261111-041 và phân bổ Phòng VIP 02 cho Chuyên viên Mai Phương.', '192.168.1.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/122.0.0.0', '2026-11-09 09:00:00'),
(3, 2, 'START_APPOINTMENT', 'appointments', 2, '{"status":"confirmed"}', '{"status":"in_progress"}', 'KTV Mai Phương bấm bắt đầu liệu trình #LMR-7721 tại Phòng VIP 02.', '192.168.1.45', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_3 like Mac OS X) Mobile/15E148', '2026-11-09 10:00:00'),
(4, 2, 'COMPLETE_APPOINTMENT', 'appointments', 2, '{"status":"in_progress"}', '{"status":"completed"}', 'KTV Mai Phương hoàn tất liệu trình #LMR-7721 đúng thời lượng.', '192.168.1.45', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_3 like Mac OS X) Mobile/15E148', '2026-11-09 11:15:00'),
(5, 1, 'APPROVE_TIME_OFF', 'employee_time_off', 1, '{"status":"pending"}', '{"status":"approved"}', 'Admin duyệt đơn nghỉ phép thường niên cho KTV Mai Phương ngày 20-21/11/2026.', '192.168.1.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/122.0.0.0', '2026-11-01 10:15:00'),
(6, 1, 'CANCEL_ORDER', 'orders', 7, '{"status":"pending","is_stock_deducted":true}', '{"status":"cancelled","is_stock_deducted":false}', 'Admin hủy đơn #ORD-8820 theo yêu cầu của khách và hoàn trả 1 sản phẩm PRD-006 vào kho.', '192.168.1.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/122.0.0.0', '2026-11-06 17:30:00'),
(7, 1, 'CREATE_VOUCHER', 'vouchers', 3, NULL, '{"code":"RELAX100K","discount_type":"fixed","discount_value":100000}', 'Admin tạo mã khuyến mãi mới RELAX100K giảm 100K cho đơn dịch vụ.', '192.168.1.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/122.0.0.0', '2026-10-15 09:00:00'),
(8, 1, 'APPROVE_REVIEW', 'reviews', 1, '{"status":"pending"}', '{"status":"approved","is_featured":true}', 'Admin duyệt đánh giá 5 sao của Chị Mai Linh và đánh dấu ghim lên trang chủ.', '192.168.1.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/122.0.0.0', '2026-11-06 10:00:00'),
(9, 1, 'HIDE_REVIEW', 'reviews', 8, '{"status":"pending"}', '{"status":"hidden"}', 'Admin ẩn đánh giá có ngôn từ giao vận chưa phù hợp và chuyển bộ phận CSKH.', '192.168.1.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/122.0.0.0', '2026-11-08 10:00:00'),
(10, 1, 'UPDATE_PRODUCT_STOCK', 'products', 1, '{"stock_quantity":47}', '{"stock_quantity":45}', 'Hệ thống tự động trừ tồn kho 2 chai PRD-001 sau khi đơn #ORD-20261109-082 khởi tạo.', '127.0.0.1', 'LumiereBackend/PHP-PDO', '2026-11-09 10:25:01');

-- ============================================================================
-- 24. BẢNG carts (2 giỏ hàng mẫu: 1 tài khoản đăng nhập + 1 khách vãng lai)
-- ============================================================================
TRUNCATE TABLE `carts`;
INSERT INTO `carts` (`id`, `user_id`, `session_id`, `created_at`) VALUES
(1, 9, NULL, '2026-11-09 08:00:00'),
(2, NULL, 'sess_guest_cart_9988', '2026-11-09 11:30:00');

-- ============================================================================
-- 25. BẢNG cart_items (3 món hàng trong 2 giỏ hàng)
-- ============================================================================
TRUNCATE TABLE `cart_items`;
INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `quantity`, `created_at`) VALUES
-- Giỏ của user_id = 9 (Trần Hoàng Yến)
(1, 1, 2, 1, '2026-11-09 08:05:00'),
(2, 1, 4, 2, '2026-11-09 08:10:00'),

-- Giỏ của khách vãng lai
(3, 2, 1, 1, '2026-11-09 11:32:00');

-- Bật lại kiểm tra khóa ngoại sau khi nạp xong dữ liệu
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- HOÀN TẤT SEED DỮ LIỆU MẪU MASTER (25 BẢNG ĐÃ ĐƯỢC NẠP DỮ LIỆU NHẤT QUÁN)
-- ============================================================================
