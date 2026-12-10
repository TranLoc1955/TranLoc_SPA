<?php
// app/helpers/url_helper.php

if (!function_exists('env')) {
    /**
     * Đọc giá trị biến môi trường
     */
    function env(string $key, $default = null) {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($value === false || $value === null) {
            return $default;
        }

        switch (strtolower((string) $value)) {
            case 'true':
            case '(true)':
                return true;
            case 'false':
            case '(false)':
                return false;
            case 'empty':
            case '(empty)':
                return '';
            case 'null':
            case '(null)':
                return null;
        }

        // Loại bỏ dấu ngoặc kép nếu có
        if (is_string($value) && strlen($value) > 1 && $value[0] === '"' && $value[strlen($value) - 1] === '"') {
            return substr($value, 1, -1);
        }

        return $value;
    }
}

if (!function_exists('config')) {
    /**
     * Đọc giá trị cấu hình theo cú pháp 'file.key' (ví dụ: 'app.name', 'database.host')
     */
    function config(string $key, $default = null) {
        static $configs = [];

        $parts = explode('.', $key);
        $file = $parts[0];

        if (!isset($configs[$file])) {
            $configPath = dirname(__DIR__) . '/config/' . $file . '.php';
            if (file_exists($configPath)) {
                $configs[$file] = require $configPath;
            } else {
                $configs[$file] = [];
            }
        }

        $current = $configs[$file];
        for ($i = 1; $i < count($parts); $i++) {
            if (is_array($current) && array_key_exists($parts[$i], $current)) {
                $current = $current[$parts[$i]];
            } else {
                return $default;
            }
        }

        return $current;
    }
}

if (!function_exists('is_https_request')) {
    /**
     * Kiểm tra request hiện tại có đi qua HTTPS (hỗ trợ reverse proxy & tunnel Cloudflare/SSH)
     */
    function is_https_request(): bool {
        if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
            return true;
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
            $proto = strtolower(trim(explode(',', (string) $_SERVER['HTTP_X_FORWARDED_PROTO'])[0]));
            if ($proto === 'https') {
                return true;
            }
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_SCHEME']) && strtolower(trim((string) $_SERVER['HTTP_X_FORWARDED_SCHEME'])) === 'https') {
            return true;
        }
        if (!empty($_SERVER['HTTP_FORWARDED']) && preg_match('/proto=https/i', (string) $_SERVER['HTTP_FORWARDED'])) {
            return true;
        }
        if (!empty($_SERVER['HTTP_CF_VISITOR']) && str_contains(strtolower((string) $_SERVER['HTTP_CF_VISITOR']), '"scheme":"https"')) {
            return true;
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_SSL']) === 'on') {
            return true;
        }
        if (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) {
            return true;
        }

        // Các dịch vụ tunnel miễn phí (vd: localhost.run) terminates TLS nhưng không luôn gửi X-Forwarded-Proto
        $host = strtolower(explode(':', (string) ($_SERVER['HTTP_HOST'] ?? ''))[0]);
        foreach (['.trycloudflare.com', '.lhr.life', '.loca.lt', '.ngrok-free.app', '.ngrok.io'] as $tunnelSuffix) {
            if ($host !== '' && str_ends_with($host, $tunnelSuffix)) {
                return true;
            }
        }

        return false;
    }
}

if (!function_exists('base_url')) {
    /**
     * Trả về đường dẫn URL gốc của ứng dụng (tự động thích ứng theo HTTP Host & thư mục gốc hiện tại)
     */
    function base_url(string $path = ''): string {
        if (!empty($_SERVER['HTTP_HOST'])) {
            $protocol = is_https_request() ? 'https://' : 'http://';
            $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
            if ($scriptDir === '/' || $scriptDir === '.' || $scriptDir === '') {
                $scriptDir = '';
            }
            $baseUrl = $protocol . $_SERVER['HTTP_HOST'] . $scriptDir;
        } else {
            $baseUrl = config('app.url', 'http://localhost');
        }

        $baseUrl = rtrim((string) $baseUrl, '/');
        $path = ltrim($path, '/');
        return $path === '' ? $baseUrl : $baseUrl . '/' . $path;
    }
}

if (!function_exists('asset_url')) {
    /**
     * Trả về đường dẫn tuyệt đối cho tài nguyên tĩnh (CSS, JS, Images)
     */
    function asset_url(string $path = ''): string {
        $path = ltrim($path, '/');
        return base_url('assets/' . $path);
    }
}

if (!function_exists('redirect')) {
    /**
     * Chuyển hướng trình duyệt đến một URL
     */
    function redirect(string $url, int $statusCode = 302): void {
        if (!preg_match('#^https?://#i', $url)) {
            $url = base_url($url);
        }
        if (!headers_sent()) {
            header("Location: {$url}", true, $statusCode);
        }
        if (!defined('TESTING_MODE')) {
            exit;
        }
    }
}

if (!function_exists('current_url')) {
    /**
     * Lấy URL hiện tại của request
     */
    function current_url(): string {
        $protocol = is_https_request() ? "https://" : "http://";
        return $protocol . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ($_SERVER['REQUEST_URI'] ?? '/');
    }
}

if (!function_exists('slugify')) {
    /**
     * Chuyển đổi chuỗi tiếng Việt có dấu thành slug URL chuẩn SEO
     * Ví dụ: "Chăm Sóc Da Mặt" -> "cham-soc-da-mat"
     */
    function slugify(string $str): string {
        $str = trim(mb_strtolower($str, 'UTF-8'));
        $vietnameseMap = [
            'à'=>'a', 'á'=>'a', 'ả'=>'a', 'ã'=>'a', 'ạ'=>'a',
            'ă'=>'a', 'ằ'=>'a', 'ắ'=>'a', 'ẳ'=>'a', 'ẵ'=>'a', 'ặ'=>'a',
            'â'=>'a', 'ầ'=>'a', 'ấ'=>'a', 'ẩ'=>'a', 'ẫ'=>'a', 'ậ'=>'a',
            'è'=>'e', 'é'=>'e', 'ẻ'=>'e', 'ẽ'=>'e', 'ẹ'=>'e',
            'ê'=>'e', 'ề'=>'e', 'ế'=>'e', 'ể'=>'e', 'ễ'=>'e', 'ệ'=>'e',
            'ì'=>'i', 'í'=>'i', 'ỉ'=>'i', 'ĩ'=>'i', 'ị'=>'i',
            'ò'=>'o', 'ó'=>'o', 'ỏ'=>'o', 'õ'=>'o', 'ọ'=>'o',
            'ô'=>'o', 'ồ'=>'o', 'ố'=>'o', 'ổ'=>'o', 'ỗ'=>'o', 'ộ'=>'o',
            'ơ'=>'o', 'ờ'=>'o', 'ớ'=>'o', 'ở'=>'o', 'ỡ'=>'o', 'ợ'=>'o',
            'ù'=>'u', 'ú'=>'u', 'ủ'=>'u', 'ũ'=>'u', 'ụ'=>'u',
            'ư'=>'u', 'ừ'=>'u', 'ứ'=>'u', 'ử'=>'u', 'ữ'=>'u', 'ự'=>'u',
            'ỳ'=>'y', 'ý'=>'y', 'ỷ'=>'y', 'ỹ'=>'y', 'ỵ'=>'y',
            'đ'=>'d'
        ];
        $str = strtr($str, $vietnameseMap);
        $str = preg_replace('/[^a-z0-9]+/i', '-', $str);
        return trim($str, '-');
    }
}
