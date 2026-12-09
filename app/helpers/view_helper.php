<?php
// app/helpers/view_helper.php

if (!function_exists('format_vnd')) {
    /**
     * Định dạng tiền tệ Việt Nam Đồng (VNĐ)
     * Ví dụ: 1500000 -> 1.500.000 đ
     */
    function format_vnd($amount): string {
        $num = (float) ($amount ?? 0);
        return number_format($num, 0, ',', '.') . ' đ';
    }
}

if (!function_exists('format_currency')) {
    /**
     * Alias định dạng tiền tệ VNĐ tương thích với các view báo cáo/chi tiết
     */
    function format_currency($amount): string {
        return format_vnd($amount);
    }
}

if (!function_exists('format_date')) {
    /**
     * Định dạng ngày tháng hiển thị thân thiện
     */
    function format_date($date, string $format = 'd/m/Y'): string {
        if (empty($date)) {
            return '';
        }
        $timestamp = is_numeric($date) ? (int) $date : strtotime($date);
        return $timestamp ? date($format, $timestamp) : (string) $date;
    }
}

if (!function_exists('component')) {
    /**
     * Render một View Partial / Component dùng chung từ app/views/partials/
     */
    function component(string $name, array $data = []): void {
        $path = dirname(__DIR__) . '/views/partials/' . str_replace('.', '/', $name) . '.php';
        if (file_exists($path)) {
            extract($data);
            include $path;
        } else {
            echo "<!-- Component [{$name}] not found at {$path} -->";
        }
    }
}

if (!function_exists('is_active_route')) {
    /**
     * Kiểm tra URL hiện tại để thêm class active trên thanh menu
     */
    function is_active_route(string $path): string {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        if ($scriptName !== '/' && $scriptName !== '.' && $scriptName !== '' && strpos($uri, $scriptName) === 0) {
            $uri = substr($uri, strlen($scriptName));
        }
        $uri = '/' . trim((string) $uri, '/');
        $path = '/' . trim($path, '/');
        if ($path === '/') {
            return ($uri === '/' || $uri === '') ? 'active' : '';
        }
        return ($uri === $path || str_starts_with($uri, $path . '/')) ? 'active' : '';
    }
}

if (!function_exists('product_image_url')) {
    /**
     * Lấy URL hình ảnh sản phẩm (hỗ trợ file upload nội bộ, external URL và fallback SVG data URL)
     */
    function product_image_url(?string $thumbnail): string {
        if (empty($thumbnail)) {
            return 'data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%2280%22%20height%3D%2280%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2080%2080%22%20fill%3D%22none%22%3E%3Crect%20width%3D%2280%22%20height%3D%2280%22%20fill%3D%22%23F4EBE1%22%2F%3E%3Cpath%20d%3D%22M40%2028C33.3726%2028%2028%2033.3726%2028%2040C28%2046.6274%2033.3726%2052%2040%2052C46.6274%2052%2052%2046.6274%2052%2040C52%2033.3726%2046.6274%2028%2040%2028ZM40%2048C35.5817%2048%2032%2044.4183%2032%2040C32%2035.5817%2035.5817%2032%2040%2032C44.4183%2032%2048%2035.5817%2048%2040C48%2044.4183%2044.4183%2048%2040%2048Z%22%20fill%3D%22%23C4A470%22%2F%3E%3C%2Fsvg%3E';
        }
        if (str_starts_with($thumbnail, 'http://') || str_starts_with($thumbnail, 'https://') || str_starts_with($thumbnail, 'data:')) {
            return $thumbnail;
        }
        return base_url($thumbnail);
    }
}

if (!function_exists('service_image_url')) {
    /**
     * Lấy URL hình ảnh dịch vụ Spa (hỗ trợ file upload nội bộ, external URL và fallback SVG data URL)
     */
    function service_image_url(?string $thumbnail): string {
        if (empty($thumbnail)) {
            return 'data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%2280%22%20height%3D%2280%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2080%2080%22%20fill%3D%22none%22%3E%3Crect%20width%3D%2280%22%20height%3D%2280%22%20fill%3D%22%23EFECE6%22%2F%3E%3Ccircle%20cx%3D%2240%22%20cy%3D%2240%22%20r%3D%2218%22%20stroke%3D%22%23586854%22%20stroke-width%3D%222%22%20fill%3D%22none%22%2F%3E%3Cpath%20d%3D%22M40%2028V52M28%2040H52%22%20stroke%3D%22%23C4A470%22%20stroke-width%3D%222%22%2F%3E%3C%2Fsvg%3E';
        }
        if (str_starts_with($thumbnail, 'http://') || str_starts_with($thumbnail, 'https://') || str_starts_with($thumbnail, 'data:')) {
            return $thumbnail;
        }
        return base_url($thumbnail);
    }
}

if (!function_exists('format_duration')) {
    /**
     * Định dạng thời lượng dịch vụ (phút) sang văn bản tiếng Việt
     * Ví dụ: 60 -> "60 phút", 75 -> "75 phút (1h15p)"
     */
    function format_duration(int $minutes): string {
        if ($minutes <= 0) return '0 phút';
        if ($minutes < 60) return "{$minutes} phút";
        $hours = intdiv($minutes, 60);
        $rem = $minutes % 60;
        if ($rem === 0) {
            return "{$minutes} phút ({$hours}h)";
        }
        return "{$minutes} phút ({$hours}h{$rem}p)";
    }
}

if (!function_exists('cart_count')) {
    /**
     * Lấy tổng số lượng món hàng trong giỏ hiện tại
     */
    function cart_count(): int {
        static $count = null;
        if ($count !== null) {
            return $count;
        }

        try {
            $cartService = new \App\Services\CartService();
            $count = $cartService->getTotalQuantity();
        } catch (\Throwable $e) {
            $count = 0;
        }

        return $count;
    }
}

if (!function_exists('payment_status_badge')) {
    /**
     * Render HTML badge hiển thị trạng thái thanh toán (hỗ trợ cả enum bảng payments và orders)
     */
    function payment_status_badge(string $status): string {
        $status = strtolower(trim($status));
        switch ($status) {
            case 'completed':
            case 'paid':
                return '<span class="badge badge-confirmed" style="background:#E6F7ED; color:#1E7E34; border:1px solid #B7EB8F;">✔ Đã thanh toán</span>';
            case 'pending':
            case 'unpaid':
                return '<span class="badge badge-pending" style="background:#FFFBE6; color:#D48806; border:1px solid #FFE58F;">⏳ Chờ thanh toán</span>';
            case 'failed':
                return '<span class="badge badge-cancelled" style="background:#FFF1F0; color:#CF1322; border:1px solid #FFA39E;">✖ Thanh toán lỗi</span>';
            case 'refunded':
                return '<span class="badge badge-refunded" style="background:#F0F5FF; color:#1D39C4; border:1px solid #ADC6FF;">↩ Đã hoàn tiền</span>';
            default:
                return '<span class="badge">' . htmlspecialchars(ucfirst($status)) . '</span>';
        }
    }
}

if (!function_exists('payment_method_label')) {
    /**
     * Render nhãn tiếng Việt chuẩn cho phương thức thanh toán
     */
    function payment_method_label(string $method): string {
        switch ($method) {
            case 'bank_transfer':
                return 'Chuyển khoản VietQR';
            case 'COD':
                return 'Tiền mặt khi nhận hàng (COD)';
            default:
                return htmlspecialchars($method);
        }
    }
}

if (!function_exists('default_avatar_url')) {
    /**
     * Trả về URL ảnh đại diện mặc định nền xám kiểu Facebook khi chưa tải ảnh
     */
    function default_avatar_url(): string {
        return asset_url('images/default-avatar.svg');
    }
}

if (!function_exists('user_avatar_url')) {
    /**
     * Lấy đường dẫn ảnh đại diện người dùng với fallback nền xám kiểu Facebook
     */
    function user_avatar_url(?string $avatar, string $role = 'customer'): string {
        $avatar = trim((string) ($avatar ?? ''));
        if ($avatar !== '') {
            if (preg_match('#^https?://#i', $avatar) || str_starts_with($avatar, 'data:')) {
                return $avatar;
            }
            return base_url(ltrim($avatar, '/'));
        }

        return default_avatar_url();
    }
}

if (!function_exists('employee_avatar_url')) {
    /**
     * Lấy đường dẫn ảnh đại diện nhân viên / KTV với fallback nền xám mặc định
     */
    function employee_avatar_url(?string $avatar): string {
        return user_avatar_url($avatar, 'staff');
    }
}

if (!function_exists('day_of_week_label')) {
    /**
     * Chuyển đổi số thứ trong tuần (1..7) sang nhãn tiếng Việt
     * 1: Thứ Hai -> 7: Chủ Nhật
     */
    function day_of_week_label(int $day): string {
        $days = [
            1 => 'Thứ Hai',
            2 => 'Thứ Ba',
            3 => 'Thứ Tư',
            4 => 'Thứ Năm',
            5 => 'Thứ Sáu',
            6 => 'Thứ Bảy',
            7 => 'Chủ Nhật'
        ];
        return $days[$day] ?? "Thứ {$day}";
    }
}

if (!function_exists('employee_status_badge')) {
    /**
     * Render HTML badge trạng thái làm việc của nhân viên
     */
    function employee_status_badge(string $status): string {
        $status = strtolower(trim($status));
        return match($status) {
            'active' => '<span class="status-badge status-success" style="background:#E6F7ED; color:#1E7E34; border:1px solid #B7EB8F; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600;">● Đang làm việc</span>',
            'on_leave' => '<span class="status-badge status-warning" style="background:#FFFBE6; color:#D48806; border:1px solid #FFE58F; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600;">⏳ Đang nghỉ phép</span>',
            'resigned' => '<span class="status-badge status-danger" style="background:#FFF1F0; color:#CF1322; border:1px solid #FFA39E; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600;">✕ Đã thôi việc</span>',
            default => '<span class="status-badge">' . htmlspecialchars(ucfirst($status)) . '</span>'
        };
    }
}

if (!function_exists('time_off_status_badge')) {
    /**
     * Render HTML badge trạng thái đơn nghỉ phép
     */
    function time_off_status_badge(string $status): string {
        $status = strtolower(trim($status));
        return match($status) {
            'approved' => '<span class="status-badge status-success" style="background:#E6F7ED; color:#1E7E34; border:1px solid #B7EB8F; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600;">✔ Đã duyệt</span>',
            'pending' => '<span class="status-badge status-warning" style="background:#FFFBE6; color:#D48806; border:1px solid #FFE58F; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600;">⏳ Chờ duyệt</span>',
            'rejected' => '<span class="status-badge status-danger" style="background:#FFF1F0; color:#CF1322; border:1px solid #FFA39E; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600;">✕ Từ chối</span>',
            default => '<span class="status-badge">' . htmlspecialchars(ucfirst($status)) . '</span>'
        };
    }
}

if (!function_exists('format_time_hi')) {
    /**
     * Format giờ HH:MM từ chuỗi HH:MM:SS
     */
    function format_time_hi(?string $time): string {
        if (empty($time)) return '--:--';
        return substr($time, 0, 5);
    }
}

if (!function_exists('appointment_status_badge')) {
    /**
     * Render HTML badge trạng thái cuộc hẹn Spa
     */
    function appointment_status_badge(string $status): string {
        $status = strtolower(trim($status));
        return match($status) {
            'pending'     => '<span class="status-badge status-warning" style="background:#FFFBE6; color:#D48806; border:1px solid #FFE58F; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600;">⏳ Chờ xác nhận</span>',
            'confirmed'   => '<span class="status-badge status-success" style="background:#E6F7ED; color:#1E7E34; border:1px solid #B7EB8F; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600;">✔ Đã xác nhận</span>',
            'in_progress' => '<span class="status-badge status-info" style="background:#E6F4FF; color:#0958D9; border:1px solid #91CAFF; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600;">💆‍♀️ Đang trị liệu</span>',
            'completed'   => '<span class="status-badge status-secondary" style="background:#F6FFED; color:#389E0D; border:1px solid #B7EB8F; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600;">✧ Hoàn thành</span>',
            'cancelled'   => '<span class="status-badge status-danger" style="background:#FFF1F0; color:#CF1322; border:1px solid #FFA39E; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600;">✕ Đã hủy</span>',
            'no_show'     => '<span class="status-badge status-dark" style="background:#F5F5F5; color:#595959; border:1px solid #D9D9D9; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600;">🚫 Vắng mặt</span>',
            default       => '<span class="status-badge">' . htmlspecialchars(ucfirst($status)) . '</span>'
        };
    }
}

if (!function_exists('simple_cart_icon')) {
    /**
     * Render icon giỏ hàng nét mảnh tối giản dùng chung (inline SVG)
     */
    function simple_cart_icon(int $size = 18): string {
        $size = max(12, $size);
        return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display: block; flex-shrink: 0;">'
            . '<path d="M3 4h2.2l2.1 10h9.4l2.1-6.5H5.95"/>'
            . '<circle cx="9.5" cy="19" r="1.25"/>'
            . '<circle cx="16" cy="19" r="1.25"/>'
            . '</svg>';
    }
}

if (!function_exists('password_toggle_button')) {
    /**
     * Render nút ẩn/hiện mật khẩu với icon mắt nét mảnh tối giản
     */
    function password_toggle_button(string $fieldId, string $ariaLabel = 'Hiện mật khẩu'): string {
        $escapedId = htmlspecialchars($fieldId, ENT_QUOTES, 'UTF-8');
        $escapedLabel = htmlspecialchars($ariaLabel, ENT_QUOTES, 'UTF-8');
        return '<button type="button" class="password-toggle-btn" data-password-toggle="' . $escapedId . '" aria-label="' . $escapedLabel . '" aria-pressed="false" title="Hiện / ẩn mật khẩu">'
            . '<span class="password-eye-icon" data-eye-icon="show" aria-hidden="true">'
            . '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">'
            . '<path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/>'
            . '<circle cx="12" cy="12" r="2.5"/>'
            . '</svg>'
            . '</span>'
            . '<span class="password-eye-icon" data-eye-icon="hide" aria-hidden="true" hidden>'
            . '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">'
            . '<path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/>'
            . '<circle cx="12" cy="12" r="2.5"/>'
            . '<path d="M4 4l16 16"/>'
            . '</svg>'
            . '</span>'
            . '</button>';
    }
}

if (!function_exists('admin_search_input')) {
    /**
     * Render ô nhập tìm kiếm có khung viền rõ và icon kính lúp tối giản dùng chung cho Admin
     */
    function admin_search_input(
        string $name = 'search',
        string $value = '',
        string $placeholder = 'Tìm kiếm...',
        string $id = ''
    ): string {
        $idAttr = $id !== '' ? ' id="' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '"' : '';
        $nameEsc = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $valEsc = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        $phEsc = htmlspecialchars($placeholder, ENT_QUOTES, 'UTF-8');
        return '<div class="admin-search-field">'
            . '<span class="admin-search-icon" aria-hidden="true">'
            . '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">'
            . '<circle cx="11" cy="11" r="7"/>'
            . '<path d="m20 20-3.5-3.5"/>'
            . '</svg>'
            . '</span>'
            . '<input type="text"' . $idAttr . ' name="' . $nameEsc . '" class="form-input admin-search-input" placeholder="' . $phEsc . '" value="' . $valEsc . '">'
            . '</div>';
    }
}


