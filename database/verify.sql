-- ============================================================================
-- DỰ ÁN: LUMIÈRE SPA - WEBSITE THƯƠNG MẠI ĐIỆN TỬ, ĐẶT LỊCH & TRỢ LÝ AI GEMINI
-- TỆP TIN: database/verify.sql
-- MỤC ĐÍCH: Tập hợp các truy vấn kiểm tra toàn vẹn CSDL, quan hệ và nghiệp vụ
-- HƯỚNG DẪN: Chạy file này trên phpMyAdmin hoặc MySQL CLI sau khi import seed.sql
-- ============================================================================

USE `lumiere_spa`;

-- ----------------------------------------------------------------------------
-- 1. KIỂM TRA TỔNG SỐ LƯỢNG BẢNG VÀ DÒNG DỮ LIỆU
-- ----------------------------------------------------------------------------
SELECT '1. KIỂM TRA SỐ LƯỢNG BẢNG VÀ BẢN GHI' AS test_name;

SELECT 'roles' AS table_name, COUNT(*) AS total_rows FROM roles
UNION ALL SELECT 'users', COUNT(*) FROM users
UNION ALL SELECT 'employees', COUNT(*) FROM employees
UNION ALL SELECT 'categories', COUNT(*) FROM categories
UNION ALL SELECT 'products', COUNT(*) FROM products
UNION ALL SELECT 'product_images', COUNT(*) FROM product_images
UNION ALL SELECT 'carts', COUNT(*) FROM carts
UNION ALL SELECT 'cart_items', COUNT(*) FROM cart_items
UNION ALL SELECT 'orders', COUNT(*) FROM orders
UNION ALL SELECT 'order_items', COUNT(*) FROM order_items
UNION ALL SELECT 'payments', COUNT(*) FROM payments
UNION ALL SELECT 'service_categories', COUNT(*) FROM service_categories
UNION ALL SELECT 'services', COUNT(*) FROM services
UNION ALL SELECT 'employee_schedules', COUNT(*) FROM employee_schedules
UNION ALL SELECT 'employee_services', COUNT(*) FROM employee_services
UNION ALL SELECT 'employee_time_off', COUNT(*) FROM employee_time_off
UNION ALL SELECT 'appointments', COUNT(*) FROM appointments
UNION ALL SELECT 'appointment_services', COUNT(*) FROM appointment_services
UNION ALL SELECT 'vouchers', COUNT(*) FROM vouchers
UNION ALL SELECT 'voucher_usages', COUNT(*) FROM voucher_usages
UNION ALL SELECT 'reviews', COUNT(*) FROM reviews
UNION ALL SELECT 'chatbot_conversations', COUNT(*) FROM chatbot_conversations
UNION ALL SELECT 'chatbot_messages', COUNT(*) FROM chatbot_messages
UNION ALL SELECT 'notifications', COUNT(*) FROM notifications
UNION ALL SELECT 'activity_logs', COUNT(*) FROM activity_logs;

-- ----------------------------------------------------------------------------
-- 2. KIỂM TRA TÀI KHOẢN DEMO VÀ PHÂN QUYỀN VAI TRÒ
-- ----------------------------------------------------------------------------
SELECT '2. KIỂM TRA DANH SÁCH TÀI KHOẢN VÀ VAI TRÒ' AS test_name;

SELECT 
    u.id,
    u.email,
    u.full_name,
    r.code AS role_code,
    r.name AS role_name,
    u.tier,
    u.status,
    IF(e.id IS NOT NULL, e.employee_code, 'N/A') AS employee_code,
    IF(e.id IS NOT NULL, e.title, 'N/A') AS employee_title
FROM users u
JOIN roles r ON u.role_id = r.id
LEFT JOIN employees e ON u.id = e.user_id
ORDER BY r.id DESC, u.id ASC;

-- ----------------------------------------------------------------------------
-- 3. KIỂM TRA ĐƠN HÀNG, CHI TIẾT MÓN HÀNG VÀ SNAPSHOT GIÁ
-- ----------------------------------------------------------------------------
SELECT '3. KIỂM TRA SNAPSHOT GIÁ TRONG ĐƠN HÀNG' AS test_name;

SELECT 
    o.order_code,
    o.customer_name,
    o.total_price AS order_total,
    o.payment_method,
    o.payment_status,
    o.status AS order_status,
    oi.product_name,
    oi.product_sku,
    oi.unit_price AS snapshot_unit_price,
    p.price AS current_catalog_price,
    oi.quantity,
    oi.subtotal AS item_subtotal
FROM orders o
JOIN order_items oi ON o.id = oi.order_id
JOIN products p ON oi.product_id = p.id
ORDER BY o.id ASC, oi.id ASC;

-- ----------------------------------------------------------------------------
-- 4. KIỂM TRA LỊCH HẸN, DỊCH VỤ GỘP VÀ THỜI GIAN ĐỆM (BUFFER 15 PHÚT)
-- ----------------------------------------------------------------------------
SELECT '4. KIỂM TRA LỊCH HẸN VÀ THỜI LƯỢNG ĐỆM 15 PHÚT' AS test_name;

SELECT 
    a.appointment_code,
    a.customer_name,
    e.employee_code,
    u.full_name AS therapist_name,
    a.appointment_date,
    a.start_time,
    a.end_time,
    a.total_duration AS service_duration,
    a.buffer_minutes,
    TIMEDIFF(a.end_time, a.start_time) AS total_block_calculated,
    a.status AS appointment_status,
    COUNT(aps.id) AS service_count,
    GROUP_CONCAT(aps.service_name SEPARATOR ' + ') AS booked_services
FROM appointments a
JOIN employees e ON a.employee_id = e.id
JOIN users u ON e.user_id = u.id
JOIN appointment_services aps ON a.id = aps.appointment_id
GROUP BY a.id
ORDER BY a.appointment_date ASC, a.start_time ASC;

-- ----------------------------------------------------------------------------
-- 5. TRUY VẤN MÔ PHỎNG KIỂM TRA TRÙNG LỊCH (ANTI DOUBLE-BOOKING)
-- ----------------------------------------------------------------------------
SELECT '5. TRUY VẤN MÔ PHỎNG KIỂM TRA XUNG ĐỘT KHUNG GIỜ' AS test_name;

-- Kiểm tra xem KTV Mai Phương (employee_id = 1) vào ngày 2026-11-11
-- Khung giờ cần thử nghiệm: 14:00 - 15:00 (Sẽ va chạm với lịch 14:30 - 15:45)
SELECT 
    COUNT(*) AS conflict_count,
    IF(COUNT(*) > 0, 'TRÙNG LỊCH [CHẶN ĐẶT]', 'HỢP LỆ [CHO PHÉP]') AS booking_verdict
FROM appointments
WHERE employee_id = 1
  AND appointment_date = '2026-11-11'
  AND status NOT IN ('cancelled', 'no_show')
  AND (start_time < '15:00:00' AND end_time > '14:00:00');

-- ----------------------------------------------------------------------------
-- 6. KIỂM TRA SẢN PHẨM SẮP HẾT HÀNG (CẢNH BÁO TỒN KHO <= 5)
-- ----------------------------------------------------------------------------
SELECT '6. KIỂM TRA CẢNH BÁO TỒN KHO THẤP' AS test_name;

SELECT 
    p.sku,
    p.name,
    c.name AS category_name,
    p.price,
    p.stock_quantity,
    p.sales_count,
    IF(p.stock_quantity <= 5, 'CẢNH BÁO: TỒN KHO THẤP', 'BÌNH THƯỜNG') AS stock_status
FROM products p
JOIN categories c ON p.category_id = c.id
WHERE p.stock_quantity <= 5
ORDER BY p.stock_quantity ASC;

-- ----------------------------------------------------------------------------
-- 7. KIỂM TRA VOUCHER VÀ LỊCH SỬ SỬ DỤNG
-- ----------------------------------------------------------------------------
SELECT '7. KIỂM TRA MÃ GIẢM GIÁ VÀ LƯỢT ÁP DỤNG' AS test_name;

SELECT 
    v.code,
    v.name,
    v.discount_type,
    v.discount_value,
    v.usage_limit,
    v.used_count,
    v.per_user_limit,
    COUNT(vu.id) AS recorded_usages
FROM vouchers v
LEFT JOIN voucher_usages vu ON v.id = vu.voucher_id
GROUP BY v.id;

-- ----------------------------------------------------------------------------
-- 8. KIỂM TRA ĐÁNH GIÁ XÁC THỰC (VERIFIED REVIEWS)
-- ----------------------------------------------------------------------------
SELECT '8. KIỂM TRA ĐÁNH GIÁ XÁC THỰC (VERIFIED REVIEWS)' AS test_name;

SELECT 
    r.id,
    u.full_name AS reviewer,
    r.reviewable_type,
    COALESCE(p.name, s.name) AS target_name,
    r.rating,
    r.comment,
    r.status,
    IF(r.order_item_id IS NOT NULL, 'ĐÃ MUA HÀNG THÀNH CÔNG', IF(r.appointment_id IS NOT NULL, 'ĐÃ HOÀN TẤT DỊCH VỤ', 'KHÔNG XÁC THỰC')) AS verification_proof
FROM reviews r
JOIN users u ON r.user_id = u.id
LEFT JOIN products p ON r.product_id = p.id
LEFT JOIN services s ON r.service_id = s.id
ORDER BY r.id ASC;

-- ----------------------------------------------------------------------------
-- 9. KIỂM TRA NHẬT KÝ KIỂM TOÁN HỆ THỐNG (ACTIVITY LOGS)
-- ----------------------------------------------------------------------------
SELECT '9. KIỂM TRA NHẬT KÝ KIỂM TOÁN HOẠT ĐỘNG (AUDIT TRAIL)' AS test_name;

SELECT 
    al.id,
    u.full_name AS operator,
    al.action,
    al.module,
    al.record_id,
    al.description,
    al.ip_address,
    al.created_at
FROM activity_logs al
LEFT JOIN users u ON al.user_id = u.id
ORDER BY al.id DESC
LIMIT 5;
