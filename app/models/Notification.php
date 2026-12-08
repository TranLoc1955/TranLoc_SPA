<?php

namespace App\Models;

use App\Core\Model;
use PDO;

/**
 * Model Notification - Quản lý CSDL bảng `notifications` (Thông báo nội bộ website)
 */
class Notification extends Model
{
    protected string $table = 'notifications';

    /**
     * Tạo mới một thông báo
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (
                    user_id, target_role, title, message, type,
                    reference_type, reference_id, is_read, read_at, created_at
                ) VALUES (
                    :user_id, :target_role, :title, :message, :type,
                    :reference_type, :reference_id, 0, NULL, NOW()
                )";

        $params = [
            'user_id'        => !empty($data['user_id']) ? (int) $data['user_id'] : null,
            'target_role'    => in_array($data['target_role'] ?? '', ['customer', 'staff', 'admin'], true) ? $data['target_role'] : 'customer',
            'title'          => mb_substr(trim((string) $data['title']), 0, 150),
            'message'        => mb_substr(trim((string) $data['message']), 0, 255),
            'type'           => in_array($data['type'] ?? '', ['order', 'appointment', 'inventory', 'system', 'promo'], true) ? $data['type'] : 'system',
            'reference_type' => !empty($data['reference_type']) ? mb_substr(trim((string) $data['reference_type']), 0, 50) : null,
            'reference_id'   => !empty($data['reference_id']) ? (int) $data['reference_id'] : null
        ];

        $this->execute($sql, $params);
        return (int) $this->lastInsertId();
    }

    /**
     * Tìm thông báo theo ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Lấy danh sách thông báo của một User (Khách hàng)
     */
    public function getByUserId(int $userId, int $limit = 15, int $offset = 0, ?string $filter = null): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE (user_id = :uid OR (user_id IS NULL AND target_role = 'customer'))";
        $params = ['uid' => $userId];

        if ($filter === 'unread') {
            $sql .= " AND is_read = 0";
        } elseif ($filter === 'read') {
            $sql .= " AND is_read = 1";
        } elseif (in_array($filter, ['order', 'appointment', 'promo'], true)) {
            $sql .= " AND type = :type";
            $params['type'] = $filter;
        }

        $sql .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(":{$k}", $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Đếm tổng số thông báo của User theo bộ lọc
     */
    public function countByUserId(int $userId, ?string $filter = null): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} 
                WHERE (user_id = :uid OR (user_id IS NULL AND target_role = 'customer'))";
        $params = ['uid' => $userId];

        if ($filter === 'unread') {
            $sql .= " AND is_read = 0";
        } elseif ($filter === 'read') {
            $sql .= " AND is_read = 1";
        } elseif (in_array($filter, ['order', 'appointment', 'promo'], true)) {
            $sql .= " AND type = :type";
            $params['type'] = $filter;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Đếm số thông báo CHƯA ĐỌC của User (dùng cho Badge quả chuông)
     */
    public function getUnreadCount(int $userId): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} 
                WHERE (user_id = :uid OR (user_id IS NULL AND target_role = 'customer')) 
                  AND is_read = 0";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['uid' => $userId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Đánh dấu 1 thông báo là đã đọc (Kèm kiểm tra quyền sở hữu chống IDOR)
     */
    public function markAsRead(int $id, int $userId): bool
    {
        $sql = "UPDATE {$this->table} 
                SET is_read = 1, read_at = NOW() 
                WHERE id = :id AND (user_id = :uid OR (user_id IS NULL AND target_role = 'customer'))";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id, 'uid' => $userId]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Đánh dấu toàn bộ thông báo của User là đã đọc
     */
    public function markAllAsRead(int $userId): bool
    {
        $sql = "UPDATE {$this->table} 
                SET is_read = 1, read_at = NOW() 
                WHERE (user_id = :uid OR (user_id IS NULL AND target_role = 'customer')) AND is_read = 0";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['uid' => $userId]);
        return true;
    }

    /**
     * Xóa 1 thông báo của User (Chống IDOR)
     */
    public function delete(int $id, int $userId): bool
    {
        $sql = "DELETE FROM {$this->table} 
                WHERE id = :id AND (user_id = :uid OR (user_id IS NULL AND target_role = 'customer'))";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id, 'uid' => $userId]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Lấy thông báo dành cho Admin / Quản lý
     */
    public function getAdminNotifications(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $sql = "SELECT n.*, u.full_name AS customer_name, u.email AS customer_email
                FROM {$this->table} n
                LEFT JOIN users u ON n.user_id = u.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['type'])) {
            $sql .= " AND n.type = :type";
            $params['type'] = $filters['type'];
        }

        if (isset($filters['is_read']) && $filters['is_read'] !== '') {
            $sql .= " AND n.is_read = :is_read";
            $params['is_read'] = (int)$filters['is_read'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (n.title LIKE :s1 OR n.message LIKE :s2 OR u.full_name LIKE :s3)";
            $params['s1'] = '%' . trim($filters['search']) . '%';
            $params['s2'] = '%' . trim($filters['search']) . '%';
            $params['s3'] = '%' . trim($filters['search']) . '%';
        }

        $sql .= " ORDER BY n.created_at DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(":{$k}", $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Đếm số lượng thông báo Admin theo bộ lọc
     */
    public function countAdminNotifications(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} n
                LEFT JOIN users u ON n.user_id = u.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['type'])) {
            $sql .= " AND n.type = :type";
            $params['type'] = $filters['type'];
        }

        if (isset($filters['is_read']) && $filters['is_read'] !== '') {
            $sql .= " AND n.is_read = :is_read";
            $params['is_read'] = (int)$filters['is_read'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (n.title LIKE :s1 OR n.message LIKE :s2 OR u.full_name LIKE :s3)";
            $params['s1'] = '%' . trim($filters['search']) . '%';
            $params['s2'] = '%' . trim($filters['search']) . '%';
            $params['s3'] = '%' . trim($filters['search']) . '%';
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }
}
