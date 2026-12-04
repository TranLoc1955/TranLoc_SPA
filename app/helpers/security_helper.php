<?php
// app/helpers/security_helper.php

if (!function_exists('e')) {
    /**
     * Escape chuỗi ký tự hiển thị an toàn trên HTML (Chống XSS)
     */
    function e($value): string {
        if ($value === null) {
            return '';
        }
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Khởi tạo hoặc lấy CSRF token hiện tại trong Session
     */
    function csrf_token(): string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start_safe();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Render thẻ input ẩn chứa CSRF token chèn vào các biểu mẫu HTML
     */
    function csrf_field(): string {
        $token = csrf_token();
        return '<input type="hidden" name="csrf_token" value="' . e($token) . '">';
    }
}

if (!function_exists('verify_csrf_token')) {
    /**
     * Xác thực CSRF token từ request POST gửi lên
     */
    function verify_csrf_token(?string $token = null): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start_safe();
        }

        if ($token === null) {
            $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        }

        if (empty($token) || empty($_SESSION['csrf_token'])) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $token);
    }
}

if (!function_exists('validate_csrf')) {
    /**
     * Xác thực CSRF token; nếu không hợp lệ sẽ ném ngoại lệ hoặc trả về 403
     */
    function validate_csrf(?string $token = null): void {
        if (!verify_csrf_token($token)) {
            if (defined('TESTING_MODE') && TESTING_MODE) {
                throw new \Exception('403 Invalid CSRF Token', 403);
            }
            http_response_code(403);
            flash('danger', 'Yêu cầu không hợp lệ hoặc phiên làm việc đã hết hạn (CSRF error).');
            redirect('');
            exit;
        }
    }
}

if (!function_exists('sanitize_input')) {
    /**
     * Làm sạch dữ liệu đầu vào chuỗi hoặc mảng
     */
    function sanitize_input($data) {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = sanitize_input($value);
            }
            return $data;
        }
        return is_string($data) ? trim($data) : $data;
    }
}
