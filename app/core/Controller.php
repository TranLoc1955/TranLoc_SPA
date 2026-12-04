<?php
namespace App\Core;

/**
 * Lớp Controller cơ sở - Cung cấp các phương thức điều phối View, Request và JSON
 */
abstract class Controller {
    /**
     * Khởi tạo cơ sở để các Controller con gọi parent::__construct() an toàn
     */
    public function __construct()
    {
    }

    /**
     * Render một View kèm Layout
     */
    protected function render(string $view, array $data = [], $layout = 'main'): void {
        View::render($view, $data, $layout);
    }

    /**
     * Render một View thành phần không có Layout
     */
    protected function renderPartial(string $view, array $data = []): void {
        View::renderPartial($view, $data);
    }

    /**
     * Render trang lỗi HTTP (403, 404, 500...) với thông điệp tùy chỉnh
     */
    protected function renderError(int|string $statusCode, string $message = ''): void {
        View::renderError((string) $statusCode, ['message' => $message], (int) $statusCode);
    }

    /**
     * Trả về phản hồi dạng JSON cho các yêu cầu AJAX
     */
    protected function json($data, int $statusCode = 200): void {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Chuyển hướng trình duyệt
     */
    protected function redirect(string $url, int $statusCode = 302): void {
        redirect($url, $statusCode);
    }

    /**
     * Lấy dữ liệu an toàn từ Request (GET, POST hoặc JSON Payload)
     */
    protected function input(?string $key = null, $default = null) {
        // Tự động giải mã JSON nếu Content-Type là application/json
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        $data = [];

        if (stripos($contentType, 'application/json') !== false) {
            $rawInput = file_get_contents('php://input');
            $data = json_decode($rawInput, true) ?? [];
        } else {
            $data = array_merge($_GET, $_POST);
        }

        $data = sanitize_input($data);

        if ($key === null) {
            return $data;
        }

        return $data[$key] ?? $default;
    }

    /**
     * Kiểm tra phương thức HTTP hiện tại
     */
    protected function isMethod(string $method): bool {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === strtoupper($method);
    }

    protected function isPost(): bool {
        return $this->isMethod('POST');
    }

    protected function isGet(): bool {
        return $this->isMethod('GET');
    }
}
