<?php
// app/helpers/auth_helper.php

if (!function_exists('is_logged_in')) {
    /**
     * Kiểm tra người dùng đã đăng nhập hay chưa
     */
    function is_logged_in(): bool {
        return session_has('user_id');
    }
}

if (!function_exists('auth_user')) {
    /**
     * Lấy thông tin cơ bản của người dùng đang đăng nhập trong Session
     */
    function auth_user(): ?array {
        if (!is_logged_in()) {
            return null;
        }

        return [
            'id'     => session_get('user_id'),
            'name'   => session_get('user_name'),
            'email'  => session_get('user_email'),
            'role'   => session_get('user_role'),
            'tier'   => session_get('user_tier', 'standard'),
            'avatar' => session_get('user_avatar')
        ];
    }
}

if (!function_exists('current_user_role')) {
    /**
     * Lấy mã vai trò của người dùng hiện tại (customer, staff, admin)
     */
    function current_user_role(): ?string {
        return session_get('user_role');
    }
}

if (!function_exists('has_role')) {
    /**
     * Kiểm tra người dùng hiện tại có vai trò thuộc danh sách cho phép không
     */
    function has_role($roles): bool {
        if (!is_logged_in()) {
            return false;
        }

        $currentRole = strtolower((string) current_user_role());
        if (is_array($roles)) {
            $allowed = array_map('strtolower', $roles);
            return in_array($currentRole, $allowed, true);
        }

        return $currentRole === strtolower((string) $roles);
    }
}

if (!function_exists('current_user_id')) {
    /**
     * Lấy ID người dùng đang đăng nhập trong Session
     */
    function current_user_id(): ?int {
        return is_logged_in() ? (int) session_get('user_id') : null;
    }
}

