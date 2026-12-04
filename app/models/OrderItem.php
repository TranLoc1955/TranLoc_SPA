<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model OrderItem - Quản lý các dòng sản phẩm chi tiết trong đơn hàng (Lưu snapshot dữ liệu)
 */
class OrderItem extends Model
{
    protected string $table = 'order_items';

    /**
     * Tạo một dòng sản phẩm snapshot trong đơn hàng
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (
                    order_id, product_id, product_name, product_sku,
                    unit_price, quantity, subtotal, created_at
                ) VALUES (
                    :order_id, :product_id, :product_name, :product_sku,
                    :unit_price, :quantity, :subtotal, NOW()
                )";

        $this->execute($sql, [
            'order_id'     => (int) $data['order_id'],
            'product_id'   => (int) $data['product_id'],
            'product_name' => trim($data['product_name']),
            'product_sku'  => strtoupper(trim($data['product_sku'])),
            'unit_price'   => (float) $data['unit_price'],
            'quantity'     => (int) $data['quantity'],
            'subtotal'     => (float) $data['subtotal']
        ]);

        return (int) $this->lastInsertId();
    }

    /**
     * Lấy toàn bộ sản phẩm snapshot của một đơn hàng kèm ảnh hiện tại (nếu có)
     */
    public function getByOrderId(int $orderId): array
    {
        $sql = "SELECT oi.*, p.thumbnail, p.slug
                FROM {$this->table} oi
                LEFT JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = :order_id
                ORDER BY oi.id ASC";

        return $this->fetchAll($sql, ['order_id' => $orderId]);
    }
}
