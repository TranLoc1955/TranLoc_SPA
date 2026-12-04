<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model ServiceCategory - Quản lý bảng `service_categories` (Danh mục dịch vụ Spa)
 */
class ServiceCategory extends Model
{
    protected string $table = 'service_categories';

    /**
     * Lấy toàn bộ danh mục kèm số lượng dịch vụ liên kết
     */
    public function getAllWithServiceCount(bool $activeOnly = false, ?string $search = null): array
    {
        $sql = "SELECT sc.*, COUNT(s.id) AS service_count
                FROM {$this->table} sc
                LEFT JOIN services s ON sc.id = s.category_id
                WHERE 1=1";
        $params = [];

        if ($activeOnly) {
            $sql .= " AND sc.status = 'active'";
        }

        if (!empty($search)) {
            $sql .= " AND sc.name LIKE :search";
            $params['search'] = '%' . trim($search) . '%';
        }

        $sql .= " GROUP BY sc.id ORDER BY sc.display_order ASC, sc.id ASC";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Tìm danh mục theo ID kèm số lượng dịch vụ
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT sc.*, COUNT(s.id) AS service_count
                FROM {$this->table} sc
                LEFT JOIN services s ON sc.id = s.category_id
                WHERE sc.id = :id
                GROUP BY sc.id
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
     * Đếm số lượng dịch vụ thuộc danh mục
     */
    public function getServiceCount(int $categoryId): int
    {
        $sql = "SELECT COUNT(*) AS total FROM services WHERE category_id = :cat_id";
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
     * Cập nhật danh mục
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
            'name'          => trim($data['name']),
            'slug'          => trim($data['slug']),
            'description'   => !empty($data['description']) ? trim($data['description']) : null,
            'image'         => !empty($data['image']) ? trim($data['image']) : null,
            'display_order' => (int) ($data['display_order'] ?? 0),
            'status'        => in_array($data['status'] ?? 'active', ['active', 'inactive'], true) ? $data['status'] : 'active',
            'id'            => $id
        ]);
    }

    /**
     * Bật/tắt trạng thái hiển thị của danh mục (active/inactive)
     */
    public function updateStatus(int $id, string $status): bool
    {
        $status = in_array($status, ['active', 'inactive'], true) ? $status : 'active';
        $sql = "UPDATE {$this->table} SET status = :status, updated_at = NOW() WHERE id = :id";
        return $this->execute($sql, ['status' => $status, 'id' => $id]);
    }

    /**
     * Xóa danh mục dịch vụ
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }
}
