<?php
namespace App\Middlewares;

use App\Core\View;

/**
 * Middleware kiểm tra trạng thái xác thực đăng nhập
 */
class AuthMiddleware implements MiddlewareInterface {
    public function handle(): bool {
        if (!session_has('user_id')) {
            // Lưu lại URL đang muốn truy cập để điều hướng lại sau khi đăng nhập thành công
            session_set('intended_url', current_url());
            flash('warning', 'Vui lòng đăng nhập để tiếp tục truy cập tính năng này.');
            redirect('login');
            return false;
        }
        return true;
    }
}
