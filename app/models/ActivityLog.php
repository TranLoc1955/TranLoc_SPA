<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model ActivityLog - Quản lý CSDL bảng `activity_logs` (Nhật ký kiểm toán quản trị)
 */
class ActivityLog extends Model
{
    protected string $table = 'activity_logs';

    /**
     * Ghi nhật ký hành động quản trị
     */
    public function log(
        ?int $userId,
        string $action,
        string $module,
        ?int $recordId,
        string $description,
        ?array $oldValues = null,
        ?array $newValues = null
    ): int {
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? mb_substr($_SERVER['HTTP_USER_AGENT'], 0, 255) : null;

        $sql = "INSERT INTO {$this->table} (
                    user_id, action, module, record_id, 
                    old_values, new_values, description, 
                    ip_address, user_agent, created_at
                ) VALUES (
                    :user_id, :action, :module, :record_id, 
                    :old_values, :new_values, :description, 
                    :ip_address, :user_agent, NOW()
                )";

        $params = [
            'user_id'     => $userId,
            'action'      => mb_substr($action, 0, 50),
            'module'      => mb_substr($module, 0, 50),
            'record_id'   => $recordId,
            'old_values'  => !empty($oldValues) ? json_encode($oldValues, JSON_UNESCAPED_UNICODE) : null,
            'new_values'  => !empty($newValues) ? json_encode($newValues, JSON_UNESCAPED_UNICODE) : null,
            'description' => mb_substr($description, 0, 255),
            'ip_address'  => $ip,
            'user_agent'  => $ua
        ];

        try {
            $this->execute($sql, $params);
            return (int) $this->lastInsertId();
        } catch (\Throwable $e) {
            error_log("[ActivityLog Error] " . $e->getMessage());
            return 0;
        }
    }
}
