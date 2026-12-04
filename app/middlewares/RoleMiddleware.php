<?php
namespace App\Middlewares;

use App\Core\View;

/**
 * Middleware kiểm tra vai trò phân quyền người dùng (RBAC)
 */
class RoleMiddleware implements MiddlewareInterface {
    protected array $allowedRoles;

    /**
     * @param string|array $roles Vai trò hoặc danh sách vai trò được phép truy cập (admin, staff, customer)
     */
    public function __construct($roles = 'customer') {
        if (is_array($roles)) {
            $this->allowedRoles = array_map('strtolower', $roles);
        } else {
            $this->allowedRoles = [strtolower((string) $roles)];
        }
    }

    public function handle(): bool {
        // 1. Kiểm tra trạng thái đăng nhập
        if (!session_has('user_id')) {
            // Lưu URL nội bộ an toàn
            $currentUrl = current_url();
            session_set('intended_url', $currentUrl);
            flash('warning', 'Vui lòng đăng nhập để tiếp tục.');
            redirect('login');
            return false;
        }

        // 2. Lấy vai trò thực tế từ Session (đã được nạp từ DB khi login)
        $userRole = strtolower((string) session_get('user_role', 'customer'));

        // 3. So khớp với danh sách vai trò được phép
        if (!in_array($userRole, $this->allowedRoles, true)) {
            // Không đủ quyền hạn -> Render trang lỗi 403 Forbidden
            http_response_code(403);
            View::renderError('403', [
                'title' => '403 - Quyền Truy Cập Bị Từ Chối',
                'message' => 'Bạn không có quyền truy cập vào phân hệ này với vai trò [' . htmlspecialchars($userRole, ENT_QUOTES, 'UTF-8') . '].'
            ], 403);
            return false;
        }

        return true;
    }
}
