<?php

namespace App\Models;

use App\Core\Model;
use PDO;

/**
 * Model Voucher - Quản lý CSDL bảng `vouchers` (Mã khuyến mãi & Ưu đãi)
 */
class Voucher extends Model
{
    protected string $table = 'vouchers';

    /**
     * Tạo mới voucher
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (
                    code, name, discount_type, discount_value, max_discount_amount,
                    min_order_value, start_date, end_date, usage_limit, used_count,
                    per_user_limit, applicable_to, is_active, created_at, updated_at
                ) VALUES (
                    :code, :name, :discount_type, :discount_value, :max_discount_amount,
                    :min_order_value, :start_date, :end_date, :usage_limit, 0,
                    :per_user_limit, :applicable_to, :is_active, NOW(), NOW()
                )";

        $params = [
            'code'                => strtoupper(trim((string) $data['code'])),
            'name'                => trim((string) $data['name']),
            'discount_type'       => in_array($data['discount_type'] ?? '', ['percentage', 'fixed'], true) ? $data['discount_type'] : 'percentage',
            'discount_value'      => (float) ($data['discount_value'] ?? 0),
            'max_discount_amount' => !empty($data['max_discount_amount']) ? (float) $data['max_discount_amount'] : null,
            'min_order_value'     => !empty($data['min_order_value']) ? (float) $data['min_order_value'] : 0.0,
            'start_date'          => $data['start_date'],
            'end_date'            => $data['end_date'],
            'usage_limit'         => max(1, (int) ($data['usage_limit'] ?? 100)),
            'per_user_limit'      => max(1, (int) ($data['per_user_limit'] ?? 1)),
            'applicable_to'       => in_array($data['applicable_to'] ?? '', ['all', 'product', 'service'], true) ? $data['applicable_to'] : 'all',
            'is_active'           => isset($data['is_active']) ? (int)(bool)$data['is_active'] : 1
        ];

        $this->execute($sql, $params);
        return (int) $this->lastInsertId();
    }

    /**
     * Cập nhật thông tin voucher
     */
    public function update(int $id, array $data): bool
    {
        $fields = [];
        $params = ['id' => $id];

        $allowed = [
            'code', 'name', 'discount_type', 'discount_value', 'max_discount_amount',
            'min_order_value', 'start_date', 'end_date', 'usage_limit', 'per_user_limit',
            'applicable_to', 'is_active'
        ];

        foreach ($allowed as $f) {
            if (array_key_exists($f, $data)) {
                $fields[] = "`{$f}` = :{$f}";
                if ($f === 'code') {
                    $params[$f] = strtoupper(trim((string) $data[$f]));
                } elseif ($f === 'max_discount_amount') {
                    $params[$f] = !empty($data[$f]) ? (float) $data[$f] : null;
                } elseif ($f === 'is_active') {
                    $params[$f] = (int)(bool)$data[$f];
                } else {
                    $params[$f] = $data[$f];
                }
            }
        }

        if (empty($fields)) {
            return false;
        }

        $fields[] = "`updated_at` = NOW()";
        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id";
        return $this->execute($sql, $params);
    }

    /**
     * Tìm voucher theo ID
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
     * Tìm voucher theo Mã code (case-insensitive)
     */
    public function findByCode(string $code): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE UPPER(code) = UPPER(:code) LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['code' => trim($code)]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Kiểm tra mã voucher đã tồn tại chưa (phục vụ validate unique)
     */
    public function codeExists(string $code, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE UPPER(code) = UPPER(:code)";
        $params = ['code' => trim($code)];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return ((int) $stmt->fetchColumn()) > 0;
    }

    /**
     * Kiểm tra voucher đã có lịch sử sử dụng trong `voucher_usages`, `orders` hoặc `appointments` chưa
     */
    public function hasUsageHistory(int $id): bool
    {
        $sql1 = "SELECT COUNT(*) FROM voucher_usages WHERE voucher_id = :id";
        $stmt1 = $this->db->prepare($sql1);
        $stmt1->execute(['id' => $id]);
        if (((int) $stmt1->fetchColumn()) > 0) {
            return true;
        }

        $sql2 = "SELECT COUNT(*) FROM orders WHERE voucher_id = :id";
        $stmt2 = $this->db->prepare($sql2);
        $stmt2->execute(['id' => $id]);
        if (((int) $stmt2->fetchColumn()) > 0) {
            return true;
        }

        $sql3 = "SELECT COUNT(*) FROM appointments WHERE voucher_id = :id";
        $stmt3 = $this->db->prepare($sql3);
        $stmt3->execute(['id' => $id]);
        return ((int) $stmt3->fetchColumn()) > 0;
    }

    /**
     * Xóa vĩnh viễn voucher (chỉ khi chưa từng có lịch sử sử dụng)
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }

    /**
     * Bật/Tắt trạng thái hoạt động (Active/Inactive)
     */
    public function toggleActive(int $id): bool
    {
        $sql = "UPDATE {$this->table} 
                SET is_active = IF(is_active = 1, 0, 1), updated_at = NOW() 
                WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }

    /**
     * Lấy danh sách voucher phía Admin (kèm bộ lọc, tìm kiếm, phân trang)
     */
    public function getAdminVouchers(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (code LIKE :search_c OR name LIKE :search_n)";
            $params['search_c'] = '%' . trim($filters['search']) . '%';
            $params['search_n'] = '%' . trim($filters['search']) . '%';
        }

        if (!empty($filters['discount_type']) && in_array($filters['discount_type'], ['percentage', 'fixed'], true)) {
            $sql .= " AND discount_type = :discount_type";
            $params['discount_type'] = $filters['discount_type'];
        }

        if (!empty($filters['applicable_to']) && in_array($filters['applicable_to'], ['all', 'product', 'service'], true)) {
            $sql .= " AND applicable_to = :applicable_to";
            $params['applicable_to'] = $filters['applicable_to'];
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $now = date('Y-m-d H:i:s');
            switch ($filters['status']) {
                case 'active':
                    $sql .= " AND is_active = 1 AND start_date <= :now1 AND end_date >= :now2 AND used_count < usage_limit";
                    $params['now1'] = $now;
                    $params['now2'] = $now;
                    break;
                case 'inactive':
                    $sql .= " AND is_active = 0";
                    break;
                case 'expired':
                    $sql .= " AND end_date < :now_exp";
                    $params['now_exp'] = $now;
                    break;
                case 'depleted':
                    $sql .= " AND used_count >= usage_limit";
                    break;
                case 'scheduled':
                    $sql .= " AND is_active = 1 AND start_date > :now_sch";
                    $params['now_sch'] = $now;
                    break;
            }
        }

        $sql .= " ORDER BY id DESC LIMIT :limit OFFSET :offset";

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
     * Đếm tổng số voucher theo bộ lọc Admin
     */
    public function countAdminVouchers(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (code LIKE :search_c OR name LIKE :search_n)";
            $params['search_c'] = '%' . trim($filters['search']) . '%';
            $params['search_n'] = '%' . trim($filters['search']) . '%';
        }

        if (!empty($filters['discount_type']) && in_array($filters['discount_type'], ['percentage', 'fixed'], true)) {
            $sql .= " AND discount_type = :discount_type";
            $params['discount_type'] = $filters['discount_type'];
        }

        if (!empty($filters['applicable_to']) && in_array($filters['applicable_to'], ['all', 'product', 'service'], true)) {
            $sql .= " AND applicable_to = :applicable_to";
            $params['applicable_to'] = $filters['applicable_to'];
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $now = date('Y-m-d H:i:s');
            switch ($filters['status']) {
                case 'active':
                    $sql .= " AND is_active = 1 AND start_date <= :now1 AND end_date >= :now2 AND used_count < usage_limit";
                    $params['now1'] = $now;
                    $params['now2'] = $now;
                    break;
                case 'inactive':
                    $sql .= " AND is_active = 0";
                    break;
                case 'expired':
                    $sql .= " AND end_date < :now_exp";
                    $params['now_exp'] = $now;
                    break;
                case 'depleted':
                    $sql .= " AND used_count >= usage_limit";
                    break;
                case 'scheduled':
                    $sql .= " AND is_active = 1 AND start_date > :now_sch";
                    $params['now_sch'] = $now;
                    break;
            }
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Lấy danh sách voucher công khai đang có hiệu lực (cho khách hàng)
     */
    public function getActivePublicVouchers(?string $applicableTo = null, int $limit = 20): array
    {
        $now = date('Y-m-d H:i:s');
        $sql = "SELECT * FROM {$this->table}
                WHERE is_active = 1 
                  AND start_date <= :now1 
                  AND end_date >= :now2 
                  AND used_count < usage_limit";
        $params = ['now1' => $now, 'now2' => $now];

        if (!empty($applicableTo) && in_array($applicableTo, ['product', 'service'], true)) {
            $sql .= " AND (applicable_to = 'all' OR applicable_to = :app_to)";
            $params['app_to'] = $applicableTo;
        }

        $sql .= " ORDER BY discount_value DESC, id DESC LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(":{$k}", $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Tăng số lượt sử dụng voucher (Kèm điều kiện chống vượt giới hạn race condition)
     */
    public function incrementUsedCount(int $id): bool
    {
        $sql = "UPDATE {$this->table} 
                SET used_count = used_count + 1, updated_at = NOW() 
                WHERE id = :id AND used_count < usage_limit";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Giảm số lượt sử dụng voucher khi đơn hàng bị hủy
     */
    public function decrementUsedCount(int $id): bool
    {
        $sql = "UPDATE {$this->table} 
                SET used_count = GREATEST(0, CAST(used_count AS SIGNED) - 1), updated_at = NOW() 
                WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }
}
