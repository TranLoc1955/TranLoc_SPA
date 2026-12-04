<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model Payment - Quản lý giao dịch thanh toán đơn hàng (`payments`)
 * Hỗ trợ COD và Chuyển khoản ngân hàng (VietQR)
 */
class Payment extends Model
{
    protected string $table = 'payments';

    /**
     * Tạo giao dịch thanh toán mới cho đơn hàng
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (
                    order_id, payment_code, payment_method, amount,
                    payment_status, bank_reference, proof_image, notes,
                    created_at, updated_at
                ) VALUES (
                    :order_id, :payment_code, :payment_method, :amount,
                    :payment_status, :bank_reference, :proof_image, :notes,
                    NOW(), NOW()
                )";

        $this->execute($sql, [
            'order_id'       => (int) $data['order_id'],
            'payment_code'   => trim($data['payment_code']),
            'payment_method' => in_array($data['payment_method'], ['COD', 'bank_transfer'], true) ? $data['payment_method'] : 'COD',
            'amount'         => (float) $data['amount'],
            'payment_status' => in_array($data['payment_status'] ?? 'pending', ['pending', 'completed', 'failed', 'refunded'], true) ? $data['payment_status'] : 'pending',
            'bank_reference' => !empty($data['bank_reference']) ? trim($data['bank_reference']) : null,
            'proof_image'    => !empty($data['proof_image']) ? trim($data['proof_image']) : null,
            'notes'          => !empty($data['notes']) ? trim($data['notes']) : null
        ]);

        return (int) $this->lastInsertId();
    }

    /**
     * Tìm giao dịch thanh toán theo ID (Kèm thông tin Đơn hàng & Người xác nhận)
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT p.*, 
                       o.order_code, o.customer_name, o.customer_phone, o.customer_email, 
                       o.shipping_address, o.status AS order_status, o.total_price AS order_total_price,
                       o.payment_status AS order_payment_status, o.user_id, o.notes AS order_notes,
                       u.full_name AS confirmed_by_name, u.email AS confirmed_by_email
                FROM {$this->table} p
                JOIN orders o ON p.order_id = o.id
                LEFT JOIN users u ON p.confirmed_by = u.id
                WHERE p.id = :id
                LIMIT 1";

        return $this->fetch($sql, ['id' => $id]);
    }

    /**
     * Tìm giao dịch theo Mã thanh toán (Payment Code)
     */
    public function findByPaymentCode(string $code): ?array
    {
        $sql = "SELECT p.*, 
                       o.order_code, o.customer_name, o.customer_phone, o.customer_email, 
                       o.shipping_address, o.status AS order_status, o.total_price AS order_total_price,
                       o.payment_status AS order_payment_status, o.user_id,
                       u.full_name AS confirmed_by_name, u.email AS confirmed_by_email
                FROM {$this->table} p
                JOIN orders o ON p.order_id = o.id
                LEFT JOIN users u ON p.confirmed_by = u.id
                WHERE p.payment_code = :code
                LIMIT 1";

        return $this->fetch($sql, ['code' => trim($code)]);
    }

    /**
     * Tìm giao dịch thanh toán theo Order ID
     */
    public function findByOrderId(int $orderId): ?array
    {
        $sql = "SELECT p.*, 
                       o.order_code, o.customer_name, o.customer_phone, o.customer_email,
                       o.status AS order_status, o.payment_status AS order_payment_status, o.user_id,
                       u.full_name AS confirmed_by_name, u.email AS confirmed_by_email
                FROM {$this->table} p
                JOIN orders o ON p.order_id = o.id
                LEFT JOIN users u ON p.confirmed_by = u.id
                WHERE p.order_id = :order_id
                ORDER BY p.id DESC
                LIMIT 1";

        return $this->fetch($sql, ['order_id' => $orderId]);
    }

    /**
     * Lấy danh sách giao dịch cho Admin (Phân trang, Lọc theo Phương thức, Trạng thái, Tìm kiếm)
     */
    public function getPaginatedForAdmin(int $page = 1, int $perPage = 10, array $filters = []): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT p.*, 
                       o.order_code, o.customer_name, o.customer_phone, 
                       o.status AS order_status, o.payment_status AS order_payment_status,
                       u.full_name AS confirmed_by_name
                FROM {$this->table} p
                JOIN orders o ON p.order_id = o.id
                LEFT JOIN users u ON p.confirmed_by = u.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $search = '%' . strtolower(trim($filters['search'])) . '%';
            $sql .= " AND (LOWER(p.payment_code) LIKE :search 
                        OR LOWER(o.order_code) LIKE :search_order 
                        OR LOWER(o.customer_name) LIKE :search_name 
                        OR LOWER(o.customer_phone) LIKE :search_phone 
                        OR LOWER(p.bank_reference) LIKE :search_ref)";
            $params['search']       = $search;
            $params['search_order'] = $search;
            $params['search_name']  = $search;
            $params['search_phone'] = $search;
            $params['search_ref']   = $search;
        }

        if (!empty($filters['payment_method']) && in_array($filters['payment_method'], ['COD', 'bank_transfer'], true)) {
            $sql .= " AND p.payment_method = :payment_method";
            $params['payment_method'] = $filters['payment_method'];
        }

        if (!empty($filters['payment_status']) && in_array($filters['payment_status'], ['pending', 'completed', 'failed', 'refunded'], true)) {
            $sql .= " AND p.payment_status = :payment_status";
            $params['payment_status'] = $filters['payment_status'];
        }

        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(p.created_at) >= :date_from";
            $params['date_from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(p.created_at) <= :date_to";
            $params['date_to'] = $filters['date_to'];
        }

        $sql .= " ORDER BY p.id DESC LIMIT :limit OFFSET :offset";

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
     * Đếm tổng số giao dịch khớp bộ lọc Admin
     */
    public function getTotalCountForAdmin(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) AS total 
                FROM {$this->table} p
                JOIN orders o ON p.order_id = o.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $search = '%' . strtolower(trim($filters['search'])) . '%';
            $sql .= " AND (LOWER(p.payment_code) LIKE :search 
                        OR LOWER(o.order_code) LIKE :search_order 
                        OR LOWER(o.customer_name) LIKE :search_name 
                        OR LOWER(o.customer_phone) LIKE :search_phone 
                        OR LOWER(p.bank_reference) LIKE :search_ref)";
            $params['search']       = $search;
            $params['search_order'] = $search;
            $params['search_name']  = $search;
            $params['search_phone'] = $search;
            $params['search_ref']   = $search;
        }

        if (!empty($filters['payment_method']) && in_array($filters['payment_method'], ['COD', 'bank_transfer'], true)) {
            $sql .= " AND p.payment_method = :payment_method";
            $params['payment_method'] = $filters['payment_method'];
        }

        if (!empty($filters['payment_status']) && in_array($filters['payment_status'], ['pending', 'completed', 'failed', 'refunded'], true)) {
            $sql .= " AND p.payment_status = :payment_status";
            $params['payment_status'] = $filters['payment_status'];
        }

        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(p.created_at) >= :date_from";
            $params['date_from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(p.created_at) <= :date_to";
            $params['date_to'] = $filters['date_to'];
        }

        $row = $this->fetch($sql, $params);
        return (int) ($row['total'] ?? 0);
    }

    /**
     * Khách hàng gửi thông báo đã chuyển khoản (Cập nhật mã tham chiếu & ảnh chứng từ)
     * Lưu ý: Giao dịch vẫn giữ trạng thái 'pending' chờ Admin đối soát thực tế
     */
    public function updateCustomerNotification(int $paymentId, string $bankReference, ?string $proofImage = null, ?string $customerNote = null): bool
    {
        $appendNote = '';
        if (!empty($customerNote)) {
            $appendNote = "\n[" . date('d/m/Y H:i') . "] Khách ghi chú: " . trim($customerNote);
        }

        $sql = "UPDATE {$this->table} 
                SET bank_reference = :bank_reference,
                    proof_image = COALESCE(:proof_image, proof_image),
                    notes = CONCAT(COALESCE(notes, ''), :append_note),
                    updated_at = NOW()
                WHERE id = :id AND payment_status = 'pending'";

        return $this->execute($sql, [
            'bank_reference' => trim($bankReference),
            'proof_image'    => !empty($proofImage) ? trim($proofImage) : null,
            'append_note'    => $appendNote,
            'id'             => $paymentId
        ]);
    }

    /**
     * Cập nhật trạng thái thanh toán (Xác nhận, hủy, hoàn tiền)
     */
    public function updateStatus(int $paymentId, string $status, ?int $confirmedBy = null, ?string $note = null): bool
    {
        $status = in_array($status, ['pending', 'completed', 'failed', 'refunded'], true) ? $status : 'pending';

        $appendNote = '';
        if (!empty($note)) {
            $appendNote = "\n[" . date('d/m/Y H:i') . "] " . trim($note);
        }

        $sql = "UPDATE {$this->table} 
                SET payment_status = :status,
                    confirmed_by = :confirmed_by,
                    confirmed_at = IF(:status = 'completed', NOW(), confirmed_at),
                    notes = CONCAT(COALESCE(notes, ''), :append_note),
                    updated_at = NOW()
                WHERE id = :id";

        return $this->execute($sql, [
            'status'       => $status,
            'confirmed_by' => $confirmedBy,
            'append_note'  => $appendNote,
            'id'           => $paymentId
        ]);
    }
}
