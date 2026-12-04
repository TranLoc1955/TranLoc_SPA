<?php
namespace App\Core;

/**
 * Lớp đại diện cho một Tuyến đường (Route) trong Router
 */
class RouteItem {
    public string $method;
    public string $pattern;
    public $handler;
    public array $middlewares = [];
    public array $paramNames = [];

    public function __construct(string $method, string $pattern, $handler) {
        $this->method = strtoupper($method);
        $this->pattern = '/' . trim($pattern, '/');
        if ($this->pattern === '') {
            $this->pattern = '/';
        }
        $this->handler = $handler;

        // Trích xuất tên các tham số động {param}
        preg_match_all('#\{([a-zA-Z0-9_]+)\}#', $this->pattern, $matches);
        $this->paramNames = $matches[1] ?? [];
    }

    /**
     * Gắn thêm Middleware cho Route
     */
    public function middleware($middleware): self {
        $this->middlewares[] = $middleware;
        return $this;
    }
}

/**
 * Lớp Router - Quản lý đăng ký và điều hướng các tuyến đường (Routing Engine)
 */
class Router {
    protected array $routes = [];
    protected $notFoundHandler = null;

    /**
     * Đăng ký Route phương thức GET
     */
    public function get(string $pattern, $handler): RouteItem {
        return $this->addRoute('GET', $pattern, $handler);
    }

    /**
     * Đăng ký Route phương thức POST
     */
    public function post(string $pattern, $handler): RouteItem {
        return $this->addRoute('POST', $pattern, $handler);
    }

    /**
     * Đăng ký Route phương thức DELETE
     */
    public function delete(string $pattern, $handler): RouteItem {
        return $this->addRoute('DELETE', $pattern, $handler);
    }

    /**
     * Đăng ký Route phương thức PUT
     */
    public function put(string $pattern, $handler): RouteItem {
        return $this->addRoute('PUT', $pattern, $handler);
    }

    /**
     * Đăng ký Route nội bộ
     */
    protected function addRoute(string $method, string $pattern, $handler): RouteItem {
        $route = new RouteItem($method, $pattern, $handler);
        $this->routes[] = $route;
        return $route;
    }

    /**
     * Thiết lập Custom Handler khi không tìm thấy trang (404)
     */
    public function setNotFound($handler): void {
        $this->notFoundHandler = $handler;
    }

    /**
     * Phân tích và thực thi Route tương ứng với Request hiện tại
     */
    public function dispatch(): void {
        $requestMethod = strtoupper($_POST['_method'] ?? $_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'] ?? $_SERVER['REQUEST_METHOD'] ?? 'GET');
        $requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

        // Chuẩn hóa URI, loại bỏ phần tiền tố thư mục con (ví dụ: /WebSpa/public hoặc /lumiere-spa/public)
        $scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $requestUri = str_replace('\\', '/', (string) $requestUri);
        if ($scriptName !== '/' && $scriptName !== '.' && $scriptName !== '' && strpos($requestUri, $scriptName) === 0) {
            $requestUri = substr($requestUri, strlen($scriptName));
        }

        $requestUri = '/' . trim((string) $requestUri, '/');
        if ($requestUri === '') {
            $requestUri = '/';
        }

        $methodMatched = false;

        foreach ($this->routes as $route) {
            // Chuyển đổi mẫu route /product/{slug} thành regex /product/([^/]+)
            $regex = preg_replace('#\{[a-zA-Z0-9_]+\}#', '([^/]+)', $route->pattern);
            $regex = '#^' . $regex . '$#';

            if (preg_match($regex, $requestUri, $matches)) {
                if ($route->method !== $requestMethod) {
                    $methodMatched = true;
                    continue; // Phương thức không khớp (ví dụ POST thay vì GET)
                }

                array_shift($matches); // Loại bỏ match toàn phần
                $params = [];
                foreach ($route->paramNames as $index => $name) {
                    $params[$name] = $matches[$index] ?? null;
                }

                // Thực thi danh sách Middleware được gán cho Route
                foreach ($route->middlewares as $mw) {
                    $middlewareInstance = is_string($mw) ? new $mw() : $mw;
                    if (method_exists($middlewareInstance, 'handle')) {
                        $passed = $middlewareInstance->handle();
                        if ($passed === false) {
                            return; // Middleware chặn request
                        }
                    }
                }

                // Thực thi Controller Action
                $this->executeHandler($route->handler, $params);
                return;
            }
        }

        // Nếu URI khớp nhưng phương thức HTTP không khớp -> 405 Method Not Allowed
        if ($methodMatched) {
            http_response_code(405);
            View::renderError('default', [
                'code' => 405,
                'title' => 'Phương thức không được hỗ trợ',
                'message' => "Phương thức [{$requestMethod}] không được hỗ trợ trên đường dẫn này."
            ], 405);
            return;
        }

        // Không tìm thấy Route -> 404 Not Found
        if ($this->notFoundHandler) {
            call_user_func($this->notFoundHandler);
        } else {
            View::renderError('404', [
                'message' => 'Trang bạn đang tìm kiếm không tồn tại hoặc đã được di chuyển.'
            ], 404);
        }
    }

    /**
     * Gọi Handler thực thi
     */
    protected function executeHandler($handler, array $params): void {
        $positionalParams = array_values($params);

        if (is_callable($handler)) {
            call_user_func_array($handler, $positionalParams);
            return;
        }

        if (is_array($handler) && count($handler) === 2) {
            [$class, $method] = $handler;
            if (class_exists($class)) {
                $controller = new $class();
                if (method_exists($controller, $method)) {
                    call_user_func_array([$controller, $method], $positionalParams);
                    return;
                }
            }
        }

        throw new \RuntimeException("Handler không hợp lệ hoặc phương thức Controller không tồn tại.");
    }
}
