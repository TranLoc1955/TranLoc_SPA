<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model Order - Quản lý đơn hàng mua mỹ phẩm LUMIÈRE SPA
 */
class Order extends Model
{
    protected string $table = 'orders';

    /**
     * Tạo đơn hàng mới
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (
                    order_code, user_id, customer_name, customer_phone, customer_email,
                    shipping_address, subtotal, voucher_id, voucher_code, discount_amount,
                    shipping_fee, total_price, payment_method, payment_status, status,
                    is_stock_deducted, notes, created_at, updated_at
                ) VALUES (
                    :order_code, :user_id, :customer_name, :customer_phone, :customer_email,
                    :shipping_address, :subtotal, :voucher_id, :voucher_code, :discount_amount,
                    :shipping_fee, :total_price, :payment_method, :payment_status, :status,
                    :is_stock_deducted, :notes, NOW(), NOW()
                )";

        $this->execute($sql, [
            'order_code'        => $data['order_code'],
            'user_id'           => !empty($data['user_id']) ? (int) $data['user_id'] : null,
            'customer_name'     => trim($data['customer_name']),
            'customer_phone'    => trim($data['customer_phone']),
            'customer_email'    => !empty($data['customer_email']) ? trim($data['customer_email']) : null,
            'shipping_address'  => trim($data['shipping_address']),
            'subtotal'          => (float) $data['subtotal'],
            'voucher_id'        => !empty($data['voucher_id']) ? (int) $data['voucher_id'] : null,
            'voucher_code'      => !empty($data['voucher_code']) ? trim($data['voucher_code']) : null,
            'discount_amount'   => (float) ($data['discount_amount'] ?? 0.0),
            'shipping_fee'      => (float) ($data['shipping_fee'] ?? 0.0),
            'total_price'       => (float) $data['total_price'],
            'payment_method'    => in_array($data['payment_method'] ?? 'COD', ['COD', 'bank_transfer'], true) ? $data['payment_method'] : 'COD',
            'payment_status'    => in_array($data['payment_status'] ?? 'unpaid', ['unpaid', 'paid', 'refunded'], true) ? $data['payment_status'] : 'unpaid',
            'status'            => in_array($data['status'] ?? 'pending', ['pending', 'confirmed', 'processing', 'shipping', 'delivered', 'cancelled'], true) ? $data['status'] : 'pending',
            'is_stock_deducted' => isset($data['is_stock_deducted']) ? (int) $data['is_stock_deducted'] : 1,
            'notes'             => !empty($data['notes']) ? trim($data['notes']) : null
        ]);

        return (int) $this->lastInsertId();
    }

    /**
     * Tìm đơn hàng theo ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT o.*, u.full_name AS user_full_name, u.email AS user_account_email
                FROM {$this->table} o
                LEFT JOIN users u ON o.user_id = u.id
                WHERE o.id = :id
                LIMIT 1";

        return $this->fetch($sql, ['id' => $id]);
    }

    /**
     * Tìm đơn hàng theo Mã Đơn Hàng (Order Code)
     */
    public function findByOrderCode(string $code): ?array
    {
        $sql = "SELECT o.*, u.full_name AS user_full_name, u.email AS user_account_email
                FROM {$this->table} o
                LEFT JOIN users u ON o.user_id = u.id
                WHERE o.order_code = :code
                LIMIT 1";

        return $this->fetch($sql, ['code' => trim($code)]);
    }

    /**
     * Lấy danh sách đơn hàng của một Customer (Có phân trang)
     */
    public function getByUserId(int $userId, int $page = 1, int $perPage = 10): array
    {
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT * FROM {$this->table} 
                WHERE user_id = :user_id 
                ORDER BY created_at DESC 
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Đếm tổng số đơn hàng của một Customer
     */
    public function countByUserId(int $userId): int
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table} WHERE user_id = :user_id";
        $row = $this->fetch($sql, ['user_id' => $userId]);
        return (int) ($row['total'] ?? 0);
    }

    /**
     * Lấy danh sách đơn hàng cho Admin (Lọc theo từ khóa, trạng thái, thanh toán, ngày)
     */
    public function getPaginatedForAdmin(int $page = 1, int $perPage = 10, array $filters = []): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT o.*, u.full_name AS user_name, u.email AS user_email
                FROM {$this->table} o
                LEFT JOIN users u ON o.user_id = u.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $search = '%' . strtolower(trim($filters['search'])) . '%';
            $sql .= " AND (LOWER(o.order_code) LIKE :search OR LOWER(o.customer_name) LIKE :search_name OR LOWER(o.customer_phone) LIKE :search_phone)";
            $params['search'] = $search;
            $params['search_name'] = $search;
            $params['search_phone'] = $search;
        }

        if (!empty($filters['status']) && in_array($filters['status'], ['pending', 'confirmed', 'processing', 'shipping', 'delivered', 'cancelled'], true)) {
            $sql .= " AND o.status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['payment_status']) && in_array($filters['payment_status'], ['unpaid', 'paid', 'refunded'], true)) {
            $sql .= " AND o.payment_status = :payment_status";
            $params['payment_status'] = $filters['payment_status'];
        }

        if (!empty($filters['payment_method']) && in_array($filters['payment_method'], ['COD', 'bank_transfer'], true)) {
            $sql .= " AND o.payment_method = :payment_method";
            $params['payment_method'] = $filters['payment_method'];
        }

        $sql .= " ORDER BY o.id DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Đếm tổng số đơn hàng khớp bộ lọc Admin
     */
    public function getTotalCountForAdmin(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table} o WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $search = '%' . strtolower(trim($filters['search'])) . '%';
            $sql .= " AND (LOWER(o.order_code) LIKE :search OR LOWER(o.customer_name) LIKE :search_name OR LOWER(o.customer_phone) LIKE :search_phone)";
            $params['search'] = $search;
            $params['search_name'] = $search;
            $params['search_phone'] = $search;
        }

        if (!empty($filters['status']) && in_array($filters['status'], ['pending', 'confirmed', 'processing', 'shipping', 'delivered', 'cancelled'], true)) {
            $sql .= " AND o.status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['payment_status']) && in_array($filters['payment_status'], ['unpaid', 'paid', 'refunded'], true)) {
            $sql .= " AND o.payment_status = :payment_status";
            $params['payment_status'] = $filters['payment_status'];
        }

        if (!empty($filters['payment_method']) && in_array($filters['payment_method'], ['COD', 'bank_transfer'], true)) {
            $sql .= " AND o.payment_method = :payment_method";
            $params['payment_method'] = $filters['payment_method'];
        }

        $row = $this->fetch($sql, $params);
        return (int) ($row['total'] ?? 0);
    }

    /**
     * Cập nhật trạng thái đơn hàng (và trạng thái thanh toán nếu có)
     */
    public function updateStatus(int $id, string $status, ?string $paymentStatus = null): bool
    {
        $sql = "UPDATE {$this->table} SET status = :status, updated_at = NOW()";
        $params = ['id' => $id, 'status' => $status];

        if ($paymentStatus !== null && in_array($paymentStatus, ['unpaid', 'paid', 'refunded'], true)) {
            $sql .= ", payment_status = :payment_status";
            $params['payment_status'] = $paymentStatus;
        }

        $sql .= " WHERE id = :id";
        return $this->execute($sql, $params);
    }

    /**
     * Đánh dấu hủy đơn hàng và ghi nhận thời gian hủy, lý do hủy
     */
    public function markAsCancelled(int $id, string $reason = ''): bool
    {
        $sql = "UPDATE {$this->table} 
                SET status = 'cancelled', 
                    cancelled_reason = :reason,
                    cancelled_at = NOW(),
                    is_stock_deducted = 0,
                    updated_at = NOW()
                WHERE id = :id";

        return $this->execute($sql, [
            'id'     => $id,
            'reason' => $reason
        ]);
    }
}
