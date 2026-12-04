<?php
// app/helpers/session_helper.php

if (!function_exists('session_start_safe')) {
    /**
     * Khởi tạo Session an toàn với cấu hình cookie HttpOnly & SameSite
     */
    function session_start_safe(): void {
        if (session_status() === PHP_SESSION_NONE) {
            if (!headers_sent()) {
                $sessionName = config('app.session.name', 'LUMIERE_SESSION');
                $lifetime = (int) config('app.session.lifetime', 7200);

                $isHttps = function_exists('is_https_request')
                    ? is_https_request()
                    : ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443));
                $secureCookie = env('SESSION_SECURE_COOKIE') !== null 
                    ? filter_var(env('SESSION_SECURE_COOKIE'), FILTER_VALIDATE_BOOLEAN) 
                    : $isHttps;

                session_name($sessionName);

                session_set_cookie_params([
                    'lifetime' => $lifetime,
                    'path' => '/',
                    'domain' => '',
                    'secure' => $secureCookie,
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);
            }

            @session_start();
        }
    }
}

if (!function_exists('session_set')) {
    /**
     * Lưu giá trị vào Session
     */
    function session_set(string $key, $value): void {
        session_start_safe();
        $_SESSION[$key] = $value;
    }
}

if (!function_exists('session_get')) {
    /**
     * Lấy giá trị từ Session
     */
    function session_get(string $key, $default = null) {
        session_start_safe();
        return $_SESSION[$key] ?? $default;
    }
}

if (!function_exists('session_has')) {
    /**
     * Kiểm tra khóa có tồn tại trong Session hay không
     */
    function session_has(string $key): bool {
        session_start_safe();
        return isset($_SESSION[$key]);
    }
}

if (!function_exists('session_remove')) {
    /**
     * Xóa một khóa khỏi Session
     */
    function session_remove(string $key): void {
        session_start_safe();
        unset($_SESSION[$key]);
    }
}

if (!function_exists('flash')) {
    /**
     * Quản lý Flash messages (Thông báo tạm thời trong 1 request kế tiếp)
     */
    function flash(string $key, $value = null) {
        session_start_safe();

        // Nếu truyền value -> Gán flash message
        if ($value !== null) {
            $_SESSION['_flash'][$key] = $value;
            return null;
        }

        // Nếu không truyền value -> Lấy và xóa khỏi session
        if (isset($_SESSION['_flash'][$key])) {
            $val = $_SESSION['_flash'][$key];
            unset($_SESSION['_flash'][$key]);
            return $val;
        }

        return null;
    }
}

if (!function_exists('flash_set')) {
    /**
     * Alias gán Flash message tương thích cho các Controller gọi flash_set()
     */
    function flash_set(string $key, $value): void {
        flash($key, $value);
    }
}

if (!function_exists('flash_get')) {
    /**
     * Alias đọc và xóa Flash message tương thích cho các View/Controller gọi flash_get()
     */
    function flash_get(string $key) {
        return flash($key);
    }
}
