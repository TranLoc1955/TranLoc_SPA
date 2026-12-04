<?php
namespace App\Middlewares;

/**
 * Interface cho toàn bộ các Middleware kiểm soát truy cập
 */
interface MiddlewareInterface {
    /**
     * Xử lý kiểm tra điều kiện trước khi cho phép Request đi tiếp
     * 
     * @return bool True nếu thỏa mãn điều kiện, False nếu bị chặn
     */
    public function handle(): bool;
}
