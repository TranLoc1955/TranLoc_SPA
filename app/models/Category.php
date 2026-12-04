<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model Category - Quản lý tương tác CSDL bảng `categories` (Danh mục mỹ phẩm)
 */
class Category extends Model
{
    protected string $table = 'categories';

    /**
     * Lấy toàn bộ danh sách danh mục kèm số lượng sản phẩm liên kết
     */
    public function getAllWithProductCount(bool $activeOnly = false): array
    {
        $sql = "SELECT c.*, COUNT(p.id) AS product_count
                FROM {$this->table} c
                LEFT JOIN products p ON c.id = p.category_id";

        if ($activeOnly) {
            $sql .= " WHERE c.status = 'active'";
        }

        $sql .= " GROUP BY c.id ORDER BY c.display_order ASC, c.id ASC";

        return $this->fetchAll($sql);
    }

    /**
     * Tìm danh mục theo ID kèm số lượng sản phẩm
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT c.*, COUNT(p.id) AS product_count
                FROM {$this->table} c
                LEFT JOIN products p ON c.id = p.category_id
                WHERE c.id = :id
                GROUP BY c.id
                LIMIT 1";

        return $this->fetch($sql, ['id' => $id]);
    }

    /**
     * Tìm danh mục theo Slug
     */
    public function findBySlug(string $slug, ?int $excludeId = null): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE slug = :slug";
        $params = ['slug' => trim($slug)];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        return $this->fetch($sql, $params);
    }

    /**
     * Kiểm tra tên danh mục đã tồn tại hay chưa
     */
    public function nameExists(string $name, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table} WHERE LOWER(name) = LOWER(:name)";
        $params = ['name' => trim($name)];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $res = $this->fetch($sql, $params);
        return ((int) ($res['total'] ?? 0)) > 0;
    }

    /**
     * Đếm số lượng sản phẩm thuộc danh mục
     */
    public function getProductCount(int $categoryId): int
    {
        $sql = "SELECT COUNT(*) AS total FROM products WHERE category_id = :cat_id";
        $res = $this->fetch($sql, ['cat_id' => $categoryId]);
        return (int) ($res['total'] ?? 0);
    }

    /**
     * Thêm danh mục mới
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (
                    name, slug, description, image, display_order, status, created_at, updated_at
                ) VALUES (
                    :name, :slug, :description, :image, :display_order, :status, NOW(), NOW()
                )";

        $this->execute($sql, [
            'name'          => trim($data['name']),
            'slug'          => trim($data['slug']),
            'description'   => !empty($data['description']) ? trim($data['description']) : null,
            'image'         => !empty($data['image']) ? trim($data['image']) : null,
            'display_order' => (int) ($data['display_order'] ?? 0),
            'status'        => in_array($data['status'] ?? 'active', ['active', 'inactive'], true) ? $data['status'] : 'active'
        ]);

        return (int) $this->lastInsertId();
    }

    /**
     * Cập nhật thông tin danh mục
     */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} SET
                    name = :name,
                    slug = :slug,
                    description = :description,
                    image = :image,
                    display_order = :display_order,
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id";

        return $this->execute($sql, [
            'id'            => $id,
            'name'          => trim($data['name']),
            'slug'          => trim($data['slug']),
            'description'   => !empty($data['description']) ? trim($data['description']) : null,
            'image'         => !empty($data['image']) ? trim($data['image']) : null,
            'display_order' => (int) ($data['display_order'] ?? 0),
            'status'        => in_array($data['status'] ?? 'active', ['active', 'inactive'], true) ? $data['status'] : 'active'
        ]);
    }

    /**
     * Cập nhật nhanh trạng thái danh mục (active / inactive)
     */
    public function updateStatus(int $id, string $status): bool
    {
        $status = in_array($status, ['active', 'inactive'], true) ? $status : 'inactive';
        $sql = "UPDATE {$this->table} SET status = :status, updated_at = NOW() WHERE id = :id";
        return $this->execute($sql, ['id' => $id, 'status' => $status]);
    }

    /**
     * Xóa danh mục (Chỉ xóa khi không có sản phẩm liên kết)
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }
}
