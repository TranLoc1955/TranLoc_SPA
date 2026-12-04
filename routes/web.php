<?php

/**
 * Định nghĩa các Tuyến đường (Routes) của LUMIÈRE SPA
 * 
 * Biến $router là instance của App\Core\Router được truyền từ App::run()
 * Cú pháp đăng ký:
 *   $router->get('/path', [ControllerClass::class, 'methodName']);
 *   $router->post('/path', [ControllerClass::class, 'methodName']);
 *   $router->get('/path/{param}', [ControllerClass::class, 'methodName'])->middleware(AuthMiddleware::class);
 */

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\AdminController;
use App\Controllers\StaffController;
use App\Controllers\Admin\CategoryController;
use App\Controllers\Admin\ProductController;
use App\Controllers\Customer\ProductController as CustomerProductController;
use App\Controllers\Customer\CartController as CustomerCartController;
use App\Controllers\Customer\CheckoutController as CustomerCheckoutController;
use App\Controllers\Customer\OrderController as CustomerOrderController;
use App\Controllers\Admin\OrderController as AdminOrderController;
use App\Controllers\Customer\PaymentController as CustomerPaymentController;
use App\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Controllers\Admin\ServiceCategoryController as AdminServiceCategoryController;
use App\Controllers\Admin\ServiceController as AdminServiceController;
use App\Controllers\Admin\EmployeeController as AdminEmployeeController;
use App\Controllers\Admin\EmployeeScheduleController as AdminEmployeeScheduleController;
use App\Controllers\Admin\EmployeeTimeOffController as AdminEmployeeTimeOffController;
use App\Controllers\Customer\BookingController as CustomerBookingController;
use App\Controllers\Customer\AppointmentController as CustomerAppointmentController;
use App\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Controllers\Staff\AppointmentController as StaffAppointmentController;
use App\Controllers\Staff\ScheduleController as StaffScheduleController;
use App\Controllers\Staff\ProfileController as StaffProfileController;
use App\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Controllers\Admin\ProfileController as AdminProfileController;
use App\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Controllers\Admin\ReportController as AdminReportController;
use App\Controllers\ChatbotController;
use App\Controllers\Customer\ServiceController as CustomerServiceController;
use App\Controllers\Customer\ReviewController as CustomerReviewController;
use App\Controllers\Admin\ReviewController as AdminReviewController;
use App\Controllers\Admin\VoucherController as AdminVoucherController;
use App\Controllers\Customer\VoucherController as CustomerVoucherController;
use App\Controllers\Customer\NotificationController as CustomerNotificationController;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\RoleMiddleware;

/**
 * ============================================================================
 * 1. PUBLIC / FOUNDATION ROUTES (PROMPT 07)
 * ============================================================================
 */

// Điểm vào gốc (/) -> Chuyển hướng /login nếu chưa đăng nhập; đã đăng nhập điều hướng theo vai trò
$router->get('/', [HomeController::class, 'entry']);

// Trang chủ khách hàng (hiển thị sau khi đăng nhập Customer hoặc truy cập trực tiếp /home)
$router->get('/home', [HomeController::class, 'index']);

// Trang giới thiệu câu chuyện thương hiệu & đội ngũ chuyên viên
$router->get('/about', [HomeController::class, 'about']);

// Endpoint kiểm tra kết nối CSDL PDO nội bộ (an toàn trong Local/Debug)
$router->get('/db-test', [HomeController::class, 'dbTest']);

/**
 * ============================================================================
 * 2. AUTHENTICATION & AUTHORIZATION ROUTES (PROMPT 08)
 * ============================================================================
 */

// Đăng nhập (Login)
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);

// Đăng ký (Register - Khách hàng tự đăng ký Customer)
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);

// Đăng xuất (Logout - Bắt buộc phương thức POST kèm CSRF Token)
$router->post('/logout', [AuthController::class, 'logout']);

// Trang tài khoản khách hàng (Customer Account / Profile)
$router->get('/account', [AuthController::class, 'account'])->middleware(AuthMiddleware::class);
$router->get('/profile', [AuthController::class, 'account'])->middleware(AuthMiddleware::class);
$router->post('/account/avatar', [AuthController::class, 'updateAvatar'])->middleware(AuthMiddleware::class);
$router->post('/profile/avatar', [AuthController::class, 'updateAvatar'])->middleware(AuthMiddleware::class);
$router->post('/account/avatar/remove', [AuthController::class, 'removeAvatar'])->middleware(AuthMiddleware::class);
$router->post('/profile/avatar/remove', [AuthController::class, 'removeAvatar'])->middleware(AuthMiddleware::class);

// Bảng điều khiển Kỹ thuật viên (Staff Portal - Cho phép Staff & Admin)
$router->get('/staff/dashboard', [StaffDashboardController::class, 'index'])->middleware(new RoleMiddleware(['staff', 'admin']));

// Bảng điều khiển Quản trị viên (Admin Portal - Chỉ duy nhất Admin)
$router->get('/admin/dashboard', [AdminDashboardController::class, 'index'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/profile', [AdminProfileController::class, 'index'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/profile/avatar', [AdminProfileController::class, 'updateAvatar'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/profile/avatar/remove', [AdminProfileController::class, 'removeAvatar'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/profile/change-password', [AdminProfileController::class, 'changePassword'])->middleware(new RoleMiddleware('admin'));

/**
 * ============================================================================
 * 3. QUẢN LÝ SẢN PHẨM & DANH MỤC PHÍA ADMIN (PROMPT 09)
 * ============================================================================
 */

// --- Quản lý Danh mục (Categories) ---
$router->get('/admin/categories', [CategoryController::class, 'index'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/categories/create', [CategoryController::class, 'create'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/categories/store', [CategoryController::class, 'store'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/categories/edit/{id}', [CategoryController::class, 'edit'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/categories/update/{id}', [CategoryController::class, 'update'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/categories/delete/{id}', [CategoryController::class, 'delete'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/categories/toggle-status/{id}', [CategoryController::class, 'toggleStatus'])->middleware(new RoleMiddleware('admin'));

// --- Quản lý Sản phẩm & Kho hàng (Products & Inventory) ---
$router->get('/admin/products', [ProductController::class, 'index'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/products/create', [ProductController::class, 'create'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/products/store', [ProductController::class, 'store'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/products/edit/{id}', [ProductController::class, 'edit'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/products/update/{id}', [ProductController::class, 'update'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/products/delete/{id}', [ProductController::class, 'delete'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/products/toggle-status/{id}', [ProductController::class, 'toggleStatus'])->middleware(new RoleMiddleware('admin'));

// --- Quản lý Đơn hàng phía Admin (Orders Management) ---
$router->get('/admin/orders', [AdminOrderController::class, 'index'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/orders/{id}', [AdminOrderController::class, 'show'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/orders/update-status/{id}', [AdminOrderController::class, 'updateStatus'])->middleware(new RoleMiddleware('admin'));

/**
 * ============================================================================
 * 4. CUSTOMER PRODUCT SHOPPING, CART & ORDER ROUTES (PROMPT 10)
 * ============================================================================
 */

// Danh sách & Chi tiết sản phẩm phía Khách hàng
$router->get('/products', [CustomerProductController::class, 'index']);
$router->get('/products/{id}', [CustomerProductController::class, 'show']);

// Giỏ hàng (Guest & Customer)
$router->get('/cart', [CustomerCartController::class, 'index']);
$router->post('/cart/add', [CustomerCartController::class, 'add']);
$router->post('/cart/update', [CustomerCartController::class, 'update']);
$router->post('/cart/remove', [CustomerCartController::class, 'remove']);

// Đặt hàng & Thanh toán (Yêu cầu đăng nhập Customer)
$router->get('/checkout', [CustomerCheckoutController::class, 'index'])->middleware(new AuthMiddleware());
$router->post('/checkout/process', [CustomerCheckoutController::class, 'process'])->middleware(new AuthMiddleware());
$router->get('/checkout/success/{code}', [CustomerCheckoutController::class, 'success'])->middleware(new AuthMiddleware());

// Lịch sử & Chi tiết đơn hàng phía Khách hàng
$router->get('/account/orders', [CustomerOrderController::class, 'index'])->middleware(new AuthMiddleware());
$router->get('/account/orders/{id}', [CustomerOrderController::class, 'show'])->middleware(new AuthMiddleware());
$router->post('/account/orders/cancel/{id}', [CustomerOrderController::class, 'cancel'])->middleware(new AuthMiddleware());

// Tuyến đường alias tiện lợi
$router->get('/orders', [CustomerOrderController::class, 'index'])->middleware(new AuthMiddleware());
$router->get('/orders/{id}', [CustomerOrderController::class, 'show'])->middleware(new AuthMiddleware());

/**
 * ============================================================================
 * 5. PAYMENT MANAGEMENT ROUTES (PROMPT 11)
 * ============================================================================
 */

// Phía Khách hàng (Customer Payment)
$router->get('/account/orders/{id}/payment', [CustomerPaymentController::class, 'show'])->middleware(new AuthMiddleware());
$router->post('/account/orders/{id}/payment/notify', [CustomerPaymentController::class, 'notify'])->middleware(new AuthMiddleware());

// Phía Quản trị viên (Admin Payment & Reconciliation)
$router->get('/admin/payments', [AdminPaymentController::class, 'index'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/payments/{id}', [AdminPaymentController::class, 'show'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/payments/confirm/{id}', [AdminPaymentController::class, 'confirm'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/payments/cancel/{id}', [AdminPaymentController::class, 'cancel'])->middleware(new RoleMiddleware('admin'));

/**
 * ============================================================================
 * 6. SERVICE & SERVICE CATEGORY MANAGEMENT ROUTES (PROMPT 12)
 * ============================================================================
 */

// --- Quản lý Danh mục Dịch vụ (Service Categories) ---
$router->get('/admin/service-categories', [AdminServiceCategoryController::class, 'index'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/service-categories/create', [AdminServiceCategoryController::class, 'create'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/service-categories/store', [AdminServiceCategoryController::class, 'store'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/service-categories/edit/{id}', [AdminServiceCategoryController::class, 'edit'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/service-categories/update/{id}', [AdminServiceCategoryController::class, 'update'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/service-categories/delete/{id}', [AdminServiceCategoryController::class, 'delete'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/service-categories/toggle-status/{id}', [AdminServiceCategoryController::class, 'toggleStatus'])->middleware(new RoleMiddleware('admin'));

// --- Quản lý Dịch vụ Spa (Services) ---
$router->get('/admin/services', [AdminServiceController::class, 'index'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/services/create', [AdminServiceController::class, 'create'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/services/store', [AdminServiceController::class, 'store'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/services/edit/{id}', [AdminServiceController::class, 'edit'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/services/update/{id}', [AdminServiceController::class, 'update'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/services/detail/{id}', [AdminServiceController::class, 'detail'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/services/delete/{id}', [AdminServiceController::class, 'delete'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/services/toggle-status/{id}', [AdminServiceController::class, 'toggleStatus'])->middleware(new RoleMiddleware('admin'));

/**
 * ============================================================================
 * 8. ADMIN EMPLOYEE, SCHEDULE & TIME OFF MANAGEMENT (PROMPT 13)
 * ============================================================================
 */

// --- Quản lý Nhân sự & Kỹ thuật viên (Employee Management) ---
$router->get('/admin/employees', [AdminEmployeeController::class, 'index'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/staff', [AdminEmployeeController::class, 'index'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/employees/create', [AdminEmployeeController::class, 'create'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/employees', [AdminEmployeeController::class, 'store'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/employees/store', [AdminEmployeeController::class, 'store'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/employees/{id}', [AdminEmployeeController::class, 'detail'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/employees/detail/{id}', [AdminEmployeeController::class, 'detail'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/employees/{id}/edit', [AdminEmployeeController::class, 'edit'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/employees/edit/{id}', [AdminEmployeeController::class, 'edit'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/employees/{id}', [AdminEmployeeController::class, 'update'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/employees/update/{id}', [AdminEmployeeController::class, 'update'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/employees/{id}/toggle-status', [AdminEmployeeController::class, 'toggleStatus'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/employees/toggle-status/{id}', [AdminEmployeeController::class, 'toggleStatus'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/employees/{id}/delete', [AdminEmployeeController::class, 'delete'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/employees/delete/{id}', [AdminEmployeeController::class, 'delete'])->middleware(new RoleMiddleware('admin'));

// --- Phân công dịch vụ chuyên môn (Employee Service Assignment) ---
$router->get('/admin/employees/{id}/services', [AdminEmployeeController::class, 'services'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/employees/{id}/services', [AdminEmployeeController::class, 'updateServices'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/employees/{id}/services/update', [AdminEmployeeController::class, 'updateServices'])->middleware(new RoleMiddleware('admin'));

// --- Quản lý Lịch làm việc ca tuần (Employee Schedules) ---
$router->get('/admin/employee-schedules', [AdminEmployeeScheduleController::class, 'index'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/employees/{id}/schedules', [AdminEmployeeScheduleController::class, 'edit'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/employees/{id}/schedules/update', [AdminEmployeeScheduleController::class, 'update'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/employee-schedules/quick-update', [AdminEmployeeScheduleController::class, 'quickUpdate'])->middleware(new RoleMiddleware('admin'));

// --- Quản lý Ngày nghỉ phép (Employee Time Off) ---
$router->get('/admin/employee-time-off', [AdminEmployeeTimeOffController::class, 'index'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/employee-time-off/create', [AdminEmployeeTimeOffController::class, 'create'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/employee-time-off', [AdminEmployeeTimeOffController::class, 'store'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/employee-time-off/store', [AdminEmployeeTimeOffController::class, 'store'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/employee-time-off/{id}/edit', [AdminEmployeeTimeOffController::class, 'edit'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/employee-time-off/edit/{id}', [AdminEmployeeTimeOffController::class, 'edit'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/employee-time-off/{id}', [AdminEmployeeTimeOffController::class, 'update'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/employee-time-off/update/{id}', [AdminEmployeeTimeOffController::class, 'update'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/employee-time-off/{id}/cancel', [AdminEmployeeTimeOffController::class, 'cancel'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/employee-time-off/cancel/{id}', [AdminEmployeeTimeOffController::class, 'cancel'])->middleware(new RoleMiddleware('admin'));

/**
 * ============================================================================
 * 9. APPOINTMENT BOOKING & CUSTOMER APPOINTMENTS (PROMPT 14)
 * ============================================================================
 */

// --- Quy trình Đặt lịch Dịch vụ Spa 6 bước (Booking Flow) ---
$router->get('/booking', [CustomerBookingController::class, 'index']);
$router->get('/booking/services', [CustomerBookingController::class, 'services']);
$router->get('/booking/available-employees', [CustomerBookingController::class, 'availableEmployees']);
$router->get('/booking/available-slots', [CustomerBookingController::class, 'availableSlots']);
$router->post('/booking/confirm', [CustomerBookingController::class, 'confirm']);
$router->get('/booking/complete/{code}', [CustomerBookingController::class, 'complete']);

// --- Quản lý & Lịch sử lịch hẹn phía Khách hàng (Customer Appointments) ---
$router->get('/account/appointments', [CustomerAppointmentController::class, 'index'])->middleware(new AuthMiddleware());
$router->get('/account/appointments/{id}', [CustomerAppointmentController::class, 'show'])->middleware(new AuthMiddleware());
$router->get('/account/appointments/detail/{id}', [CustomerAppointmentController::class, 'show'])->middleware(new AuthMiddleware());
$router->post('/account/appointments/{id}/cancel', [CustomerAppointmentController::class, 'cancel'])->middleware(new AuthMiddleware());

// Tuyến đường alias tiện lợi
$router->get('/appointments', [CustomerAppointmentController::class, 'index'])->middleware(new AuthMiddleware());
$router->get('/appointments/{id}', [CustomerAppointmentController::class, 'show'])->middleware(new AuthMiddleware());

/**
 * ============================================================================
 * 10. STAFF DASHBOARD & APPOINTMENT WORKFLOW (PROMPT 15)
 * ============================================================================
 */

// --- Quản lý & Xem Lịch hẹn của KTV ---
$router->get('/staff/appointments', [StaffAppointmentController::class, 'index'])->middleware(new RoleMiddleware(['staff', 'admin']));
$router->get('/staff/appointments/{id}', [StaffAppointmentController::class, 'detail'])->middleware(new RoleMiddleware(['staff', 'admin']));
$router->get('/staff/appointments/detail/{id}', [StaffAppointmentController::class, 'detail'])->middleware(new RoleMiddleware(['staff', 'admin']));

// --- Thao tác chuyển đổi trạng thái ca phục vụ (State Transitions) ---
$router->post('/staff/appointments/{id}/start', [StaffAppointmentController::class, 'start'])->middleware(new RoleMiddleware(['staff', 'admin']));
$router->post('/staff/appointments/{id}/complete', [StaffAppointmentController::class, 'complete'])->middleware(new RoleMiddleware(['staff', 'admin']));
$router->post('/staff/appointments/{id}/no-show', [StaffAppointmentController::class, 'noShow'])->middleware(new RoleMiddleware(['staff', 'admin']));
$router->post('/staff/appointments/{id}/confirm', [StaffAppointmentController::class, 'confirm'])->middleware(new RoleMiddleware(['staff', 'admin']));

// --- Lịch làm việc cá nhân (Read-only) ---
$router->get('/staff/schedule', [StaffScheduleController::class, 'index'])->middleware(new RoleMiddleware(['staff', 'admin']));

// --- Hồ sơ chuyên viên & Cập nhật thông tin được phép ---
$router->get('/staff/profile', [StaffProfileController::class, 'index'])->middleware(new RoleMiddleware(['staff', 'admin']));
$router->post('/staff/profile/update', [StaffProfileController::class, 'update'])->middleware(new RoleMiddleware(['staff', 'admin']));
$router->post('/staff/profile/avatar', [StaffProfileController::class, 'updateAvatar'])->middleware(new RoleMiddleware(['staff', 'admin']));
$router->post('/staff/profile/avatar/remove', [StaffProfileController::class, 'removeAvatar'])->middleware(new RoleMiddleware(['staff', 'admin']));
$router->post('/staff/profile/change-password', [StaffProfileController::class, 'changePassword'])->middleware(new RoleMiddleware(['staff', 'admin']));

/**
 * ============================================================================
 * 11. ADMIN APPOINTMENT MANAGEMENT & STRATEGIC REPORTS (PROMPT 16)
 * ============================================================================
 */

// --- Quản trị Lịch hẹn Dịch vụ Spa & Điều phối KTV ---
$router->get('/admin/appointments', [AdminAppointmentController::class, 'index'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/appointments/calendar', [AdminAppointmentController::class, 'index'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/appointments/{id}', [AdminAppointmentController::class, 'detail'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/appointments/detail/{id}', [AdminAppointmentController::class, 'detail'])->middleware(new RoleMiddleware('admin'));

$router->post('/admin/appointments/{id}/update-status', [AdminAppointmentController::class, 'updateStatus'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/appointments/{id}/confirm', [AdminAppointmentController::class, 'confirm'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/appointments/{id}/cancel', [AdminAppointmentController::class, 'cancel'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/appointments/{id}/no-show', [AdminAppointmentController::class, 'noShow'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/appointments/{id}/reassign', [AdminAppointmentController::class, 'reassign'])->middleware(new RoleMiddleware('admin'));

// --- Báo cáo Chiến lược & Xuất CSV ---
$router->get('/admin/reports', [AdminReportController::class, 'index'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/reports/export', [AdminReportController::class, 'export'])->middleware(new RoleMiddleware('admin'));

/**
 * ============================================================================
 * 12. GEMINI AI CHATBOT FOUNDATION (PROMPT 17)
 * ============================================================================
 */

// Gửi tin nhắn và nhận phản hồi AI
$router->post('/api/chatbot/send', [ChatbotController::class, 'send']);

// Quản lý hội thoại người dùng & khách
$router->get('/api/chatbot/conversations', [ChatbotController::class, 'conversations']);
$router->get('/api/chatbot/conversations/{id}', [ChatbotController::class, 'showConversation']);
$router->post('/api/chatbot/conversations', [ChatbotController::class, 'createConversation']);
$router->delete('/api/chatbot/conversations/{id}', [ChatbotController::class, 'deleteConversation']);
$router->post('/api/chatbot/conversations/{id}/delete', [ChatbotController::class, 'deleteConversation']);

/**
 * ============================================================================
 * 13. PUBLIC SERVICES & REVIEW / RATING MANAGEMENT (PROMPT 19)
 * ============================================================================
 */

// --- Dịch vụ Spa công khai (Public Services Catalog) ---
$router->get('/services', [CustomerServiceController::class, 'index']);
$router->get('/services/{id}', [CustomerServiceController::class, 'show']);

// --- Đánh giá phía Khách hàng (Customer Reviews) ---
$router->get('/account/reviews', [CustomerReviewController::class, 'index'])->middleware(new AuthMiddleware());
$router->post('/reviews/product', [CustomerReviewController::class, 'storeProductReview'])->middleware(new AuthMiddleware());
$router->post('/reviews/service', [CustomerReviewController::class, 'storeServiceReview'])->middleware(new AuthMiddleware());
$router->post('/reviews/{id}/update', [CustomerReviewController::class, 'update'])->middleware(new AuthMiddleware());
$router->post('/reviews/{id}/delete', [CustomerReviewController::class, 'delete'])->middleware(new AuthMiddleware());

// --- Kiểm duyệt & Quản trị Đánh giá phía Admin (Admin Reviews & Moderation) ---
$router->get('/admin/reviews', [AdminReviewController::class, 'index'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/reviews/{id}', [AdminReviewController::class, 'show'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/reviews/{id}/approve', [AdminReviewController::class, 'approve'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/reviews/{id}/reject', [AdminReviewController::class, 'reject'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/reviews/{id}/hide', [AdminReviewController::class, 'hide'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/reviews/{id}/reply', [AdminReviewController::class, 'reply'])->middleware(new RoleMiddleware('admin'));

/**
 * ============================================================================
 * 14. VOUCHER MANAGEMENT & CUSTOMER NOTIFICATIONS (PROMPT 20)
 * ============================================================================
 */

// --- Quản trị Mã Giảm Giá & Voucher phía Admin ---
$router->get('/admin/vouchers', [AdminVoucherController::class, 'index'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/vouchers/create', [AdminVoucherController::class, 'create'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/vouchers/store', [AdminVoucherController::class, 'store'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/vouchers/{id}/edit', [AdminVoucherController::class, 'edit'])->middleware(new RoleMiddleware('admin'));
$router->get('/admin/vouchers/edit/{id}', [AdminVoucherController::class, 'edit'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/vouchers/{id}/update', [AdminVoucherController::class, 'update'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/vouchers/update/{id}', [AdminVoucherController::class, 'update'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/vouchers/{id}/toggle', [AdminVoucherController::class, 'toggle'])->middleware(new RoleMiddleware('admin'));
$router->post('/admin/vouchers/{id}/delete', [AdminVoucherController::class, 'delete'])->middleware(new RoleMiddleware('admin'));

// --- Khách Hàng: Xem Ưu Đãi, Kiểm Tra Voucher & Lịch Sử Sử Dụng ---
$router->get('/vouchers', [CustomerVoucherController::class, 'index']);
$router->post('/api/vouchers/validate', [CustomerVoucherController::class, 'validate']);
$router->get('/account/vouchers', [CustomerVoucherController::class, 'userHistory'])->middleware(new AuthMiddleware());

// --- Khách Hàng: Trung Tâm Thông Báo (In-App Notification Center & APIs) ---
$router->get('/account/notifications', [CustomerNotificationController::class, 'index'])->middleware(new AuthMiddleware());
$router->get('/api/notifications/unread-count', [CustomerNotificationController::class, 'unreadCount']);
$router->get('/api/notifications/latest', [CustomerNotificationController::class, 'latest']);
$router->post('/api/notifications/{id}/read', [CustomerNotificationController::class, 'markAsRead'])->middleware(new AuthMiddleware());
$router->post('/api/notifications/read-all', [CustomerNotificationController::class, 'markAllAsRead'])->middleware(new AuthMiddleware());
$router->post('/api/notifications/{id}/delete', [CustomerNotificationController::class, 'delete'])->middleware(new AuthMiddleware());







