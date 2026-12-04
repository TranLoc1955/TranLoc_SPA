<?php

namespace App\Models;

use App\Core\Model;
use PDO;

/**
 * Model VoucherUsage - Quản lý CSDL bảng `voucher_usages` (Lịch sử sử dụng voucher)
 */
class VoucherUsage extends Model
{
    protected string $table = 'voucher_usages';

    /**
     * Ghi nhận lượt sử dụng voucher
     */
    public function record(
        int $voucherId,
        int $userId,
        float $discountAmount,
        ?int $orderId = null,
        ?int $appointmentId = null
    ): int {
        $sql = "INSERT INTO {$this->table} (
                    voucher_id, user_id, order_id, appointment_id, discount_amount, used_at
                ) VALUES (
                    :voucher_id, :user_id, :order_id, :appointment_id, :discount_amount, NOW()
                )";

        $params = [
            'voucher_id'      => $voucherId,
            'user_id'         => $userId,
            'order_id'        => $orderId,
            'appointment_id'  => $appointmentId,
            'discount_amount' => $discountAmount
        ];

        $this->execute($sql, $params);
        return (int) $this->lastInsertId();
    }

    /**
     * Đếm số lần 1 khách hàng đã sử dụng voucher này
     */
    public function getUserUsageCount(int $voucherId, int $userId): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} 
                WHERE voucher_id = :vid AND user_id = :uid";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['vid' => $voucherId, 'uid' => $userId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Lấy lịch sử sử dụng voucher của một khách hàng
     */
    public function getByUserId(int $userId, int $limit = 20, int $offset = 0): array
    {
        $sql = "SELECT vu.*, v.code AS voucher_code, v.name AS voucher_name, v.discount_type,
                       o.order_code, a.appointment_code
                FROM {$this->table} vu
                JOIN vouchers v ON vu.voucher_id = v.id
                LEFT JOIN orders o ON vu.order_id = o.id
                LEFT JOIN appointments a ON vu.appointment_id = a.id
                WHERE vu.user_id = :uid
                ORDER BY vu.used_at DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Đếm tổng số lượt sử dụng voucher của khách hàng
     */
    public function countByUserId(int $userId): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE user_id = :uid";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['uid' => $userId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Xóa lượt sử dụng theo đơn hàng khi đơn hàng bị hủy
     */
    public function deleteByOrderId(int $orderId): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE order_id = :oid";
        return $this->execute($sql, ['oid' => $orderId]);
    }

    /**
     * Xóa lượt sử dụng theo lịch hẹn khi lịch hẹn bị hủy
     */
    public function deleteByAppointmentId(int $appointmentId): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE appointment_id = :aid";
        return $this->execute($sql, ['aid' => $appointmentId]);
    }

    /**
     * Tìm bản ghi sử dụng theo order_id
     */
    public function findByOrderId(int $orderId): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE order_id = :oid LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['oid' => $orderId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
}
