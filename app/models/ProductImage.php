<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model ProductImage - Quản lý hình ảnh thư viện gallery sản phẩm
 */
class ProductImage extends Model
{
    protected string $table = 'product_images';

    /**
     * Lấy danh sách ảnh gallery của một sản phẩm
     */
    public function getByProductId(int $productId): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE product_id = :product_id 
                ORDER BY is_primary DESC, display_order ASC, id ASC";

        return $this->fetchAll($sql, ['product_id' => $productId]);
    }

    /**
     * Thêm ảnh mới vào thư viện sản phẩm
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (
                    product_id, image_url, display_order, is_primary, created_at
                ) VALUES (
                    :product_id, :image_url, :display_order, :is_primary, NOW()
                )";

        $this->execute($sql, [
            'product_id'    => (int) $data['product_id'],
            'image_url'     => trim($data['image_url']),
            'display_order' => (int) ($data['display_order'] ?? 0),
            'is_primary'    => !empty($data['is_primary']) ? 1 : 0
        ]);

        return (int) $this->lastInsertId();
    }

    /**
     * Xóa một ảnh theo ID
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }

    /**
     * Xóa toàn bộ ảnh của một sản phẩm
     */
    public function deleteByProductId(int $productId): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE product_id = :product_id";
        return $this->execute($sql, ['product_id' => $productId]);
    }
}
