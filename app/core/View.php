<?php
namespace App\Core;

/**
 * Lớp View - Đảm nhiệm vai trò biên dịch và render giao diện HTML kèm Layout
 */
class View {
    /**
     * Render một View kèm Layout cha
     * 
     * @param string $view Tên file view (ví dụ: 'customer/home', 'customer/about')
     * @param array $data Mảng dữ liệu truyền từ Controller sang View
     * @param string|false $layout Tên layout cha (ví dụ: 'main', 'admin', 'staff'), false nếu không dùng layout
     */
    public static function render(string $view, array $data = [], $layout = 'main'): void {
        // Trích xuất mảng dữ liệu thành các biến cục bộ
        extract($data);

        $viewPath = dirname(__DIR__) . '/views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewPath)) {
            throw new \RuntimeException("Không tìm thấy View tệp tin tại: {$viewPath}");
        }

        // Bật bộ đệm đầu ra để gom nội dung View
        ob_start();
        include $viewPath;
        $content = ob_get_clean();

        // Nếu không yêu cầu layout thì xuất trực tiếp nội dung view
        if ($layout === false) {
            echo $content;
            return;
        }

        // Hỗ trợ alias layout 'customer' -> 'main'
        if ($layout === 'customer') {
            $layout = 'main';
        }

        // Nạp layout cha và chèn biến $content vào vùng thân trang
        $layoutPath = dirname(__DIR__) . '/views/layouts/' . $layout . '.php';
        if (!file_exists($layoutPath)) {
            throw new \RuntimeException("Không tìm thấy Layout tệp tin tại: {$layoutPath}");
        }

        include $layoutPath;
    }

    /**
     * Render view dạng thành phần độc lập (không kèm layout)
     */
    public static function renderPartial(string $view, array $data = []): void {
        self::render($view, $data, false);
    }

    /**
     * Render trang lỗi hệ thống (404, 403, 500, db_error)
     */
    public static function renderError(string $errorCode, array $data = [], int $httpStatus = 404): void {
        http_response_code($httpStatus);
        
        $errorView = dirname(__DIR__) . '/views/errors/' . $errorCode . '.php';
        if (!file_exists($errorView)) {
            $errorView = dirname(__DIR__) . '/views/errors/default.php';
        }

        extract($data);
        if (file_exists($errorView)) {
            include $errorView;
        } else {
            echo "<h1>Lỗi {$httpStatus}</h1><p>" . e($data['message'] ?? 'Đã xảy ra sự cố hệ thống.') . "</p>";
        }
    }
}
