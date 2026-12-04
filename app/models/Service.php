<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model Service - Quản lý bảng `services` (Dịch vụ spa trị liệu)
 */
class Service extends Model
{
    protected string $table = 'services';

    /**
     * Lấy danh sách dịch vụ kèm phân trang, tìm kiếm, lọc danh mục, trạng thái, sắp xếp
     */
    public function getPaginated(int $page = 1, int $perPage = 10, array $filters = []): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT s.*, sc.name AS category_name, sc.slug AS category_slug
                FROM {$this->table} s
                JOIN service_categories sc ON s.category_id = sc.id
                WHERE 1=1";
        $params = [];

        // Tìm kiếm theo từ khóa (Tên dịch vụ hoặc Mã dịch vụ)
        if (!empty($filters['search'])) {
            $search = '%' . trim($filters['search']) . '%';
            $sql .= " AND (s.name LIKE :search OR s.service_code LIKE :search_code)";
            $params['search'] = $search;
            $params['search_code'] = $search;
        }

        // Lọc theo danh mục
        if (!empty($filters['category_id']) && is_numeric($filters['category_id'])) {
            $sql .= " AND s.category_id = :category_id";
            $params['category_id'] = (int) $filters['category_id'];
        }

        // Lọc theo trạng thái
        if (!empty($filters['status']) && in_array($filters['status'], ['active', 'inactive'], true)) {
            $sql .= " AND s.status = :status";
            $params['status'] = $filters['status'];
        }

        // Lọc theo khoảng thời lượng
        if (!empty($filters['min_duration']) && is_numeric($filters['min_duration'])) {
            $sql .= " AND s.duration_minutes >= :min_duration";
            $params['min_duration'] = (int) $filters['min_duration'];
        }
        if (!empty($filters['max_duration']) && is_numeric($filters['max_duration'])) {
            $sql .= " AND s.duration_minutes <= :max_duration";
            $params['max_duration'] = (int) $filters['max_duration'];
        }

        // Lọc theo khoảng giá
        if (!empty($filters['min_price']) && is_numeric($filters['min_price'])) {
            $sql .= " AND s.price >= :min_price";
            $params['min_price'] = (float) $filters['min_price'];
        }
        if (!empty($filters['max_price']) && is_numeric($filters['max_price'])) {
            $sql .= " AND s.price <= :max_price";
            $params['max_price'] = (float) $filters['max_price'];
        }

        // Lọc dịch vụ nổi bật
        if (isset($filters['is_featured']) && $filters['is_featured'] !== '') {
            $sql .= " AND s.is_featured = :is_featured";
            $params['is_featured'] = (int) $filters['is_featured'];
        }

        // Sắp xếp an toàn theo Whitelist
        $sort = $filters['sort'] ?? 'id-desc';
        switch ($sort) {
            case 'price-asc':
                $sql .= " ORDER BY s.price ASC, s.id DESC";
                break;
            case 'price-desc':
                $sql .= " ORDER BY s.price DESC, s.id DESC";
                break;
            case 'duration-asc':
                $sql .= " ORDER BY s.duration_minutes ASC, s.id DESC";
                break;
            case 'duration-desc':
                $sql .= " ORDER BY s.duration_minutes DESC, s.id DESC";
                break;
            case 'name-asc':
                $sql .= " ORDER BY s.name ASC, s.id DESC";
                break;
            case 'rating':
                $sql .= " ORDER BY s.rating DESC, s.id DESC";
                break;
            case 'bookings':
            case 'popular':
                $sql .= " ORDER BY s.bookings_count DESC, s.id DESC";
                break;
            default:
                $sql .= " ORDER BY s.id DESC";
                break;
        }

        $sql .= " LIMIT :limit OFFSET :offset";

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
     * Đếm tổng số dịch vụ khớp với bộ lọc
     */
    public function getTotalCount(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) AS total 
                FROM {$this->table} s
                JOIN service_categories sc ON s.category_id = sc.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $search = '%' . trim($filters['search']) . '%';
            $sql .= " AND (s.name LIKE :search OR s.service_code LIKE :search_code)";
            $params['search'] = $search;
            $params['search_code'] = $search;
        }

        if (!empty($filters['category_id']) && is_numeric($filters['category_id'])) {
            $sql .= " AND s.category_id = :category_id";
            $params['category_id'] = (int) $filters['category_id'];
        }

        if (!empty($filters['status']) && in_array($filters['status'], ['active', 'inactive'], true)) {
            $sql .= " AND s.status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['min_duration']) && is_numeric($filters['min_duration'])) {
            $sql .= " AND s.duration_minutes >= :min_duration";
            $params['min_duration'] = (int) $filters['min_duration'];
        }
        if (!empty($filters['max_duration']) && is_numeric($filters['max_duration'])) {
            $sql .= " AND s.duration_minutes <= :max_duration";
            $params['max_duration'] = (int) $filters['max_duration'];
        }

        if (!empty($filters['min_price']) && is_numeric($filters['min_price'])) {
            $sql .= " AND s.price >= :min_price";
            $params['min_price'] = (float) $filters['min_price'];
        }
        if (!empty($filters['max_price']) && is_numeric($filters['max_price'])) {
            $sql .= " AND s.price <= :max_price";
            $params['max_price'] = (float) $filters['max_price'];
        }

        if (isset($filters['is_featured']) && $filters['is_featured'] !== '') {
            $sql .= " AND s.is_featured = :is_featured";
            $params['is_featured'] = (int) $filters['is_featured'];
        }

        $row = $this->fetch($sql, $params);
        return (int) ($row['total'] ?? 0);
    }

    /**
     * Tìm dịch vụ theo ID kèm thông tin danh mục
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT s.*, sc.name AS category_name, sc.slug AS category_slug
                FROM {$this->table} s
                JOIN service_categories sc ON s.category_id = sc.id
                WHERE s.id = :id
                LIMIT 1";

        return $this->fetch($sql, ['id' => $id]);
    }

    /**
     * Tìm dịch vụ theo Mã dịch vụ (service_code)
     */
    public function findByServiceCode(string $code, ?int $excludeId = null): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE service_code = :code";
        $params = ['code' => trim($code)];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        return $this->fetch($sql, $params);
    }

    /**
     * Tìm dịch vụ theo Slug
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
     * Lấy toàn bộ dịch vụ đang hoạt động (dùng cho dropdowns và bộ lọc)
     */
    public function getAllActive(): array
    {
        $sql = "SELECT s.*, sc.name AS category_name 
                FROM {$this->table} s
                JOIN service_categories sc ON s.category_id = sc.id
                WHERE s.status = 'active'
                ORDER BY sc.display_order ASC, s.name ASC";
        return $this->fetchAll($sql);
    }

    /**
     * Kiểm tra Mã dịch vụ đã tồn tại chưa
     */
    public function codeExists(string $code, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table} WHERE service_code = :code";
        $params = ['code' => trim($code)];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $res = $this->fetch($sql, $params);
        return ((int) ($res['total'] ?? 0)) > 0;
    }

    /**
     * Kiểm tra Slug dịch vụ đã tồn tại chưa
     */
    public function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table} WHERE slug = :slug";
        $params = ['slug' => trim($slug)];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $res = $this->fetch($sql, $params);
        return ((int) ($res['total'] ?? 0)) > 0;
    }

    /**
     * Kiểm tra dịch vụ đã có lịch sử đặt lịch trong appointment_services hay chưa
     * Dùng cho Safe Delete Check
     */
    public function hasBookingHistory(int $serviceId): bool
    {
        $sql = "SELECT COUNT(*) AS total FROM appointment_services WHERE service_id = :id";
        $res = $this->fetch($sql, ['id' => $serviceId]);
        return ((int) ($res['total'] ?? 0)) > 0;
    }

    /**
     * Thêm mới dịch vụ Spa
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (
                    category_id, service_code, name, slug, duration_minutes, price,
                    thumbnail, description, steps, benefits, contraindications,
                    rating, review_count, bookings_count, is_featured, status,
                    created_at, updated_at
                ) VALUES (
                    :category_id, :service_code, :name, :slug, :duration_minutes, :price,
                    :thumbnail, :description, :steps, :benefits, :contraindications,
                    :rating, 0, 0, :is_featured, :status,
                    NOW(), NOW()
                )";

        $steps = null;
        if (!empty($data['steps'])) {
            $steps = is_array($data['steps']) ? json_encode($data['steps'], JSON_UNESCAPED_UNICODE) : $data['steps'];
        }

        $this->execute($sql, [
            'category_id'       => (int) $data['category_id'],
            'service_code'      => trim($data['service_code']),
            'name'              => trim($data['name']),
            'slug'              => trim($data['slug']),
            'duration_minutes'  => (int) $data['duration_minutes'],
            'price'             => (float) $data['price'],
            'thumbnail'         => trim($data['thumbnail']),
            'description'       => !empty($data['description']) ? trim($data['description']) : null,
            'steps'             => $steps,
            'benefits'          => !empty($data['benefits']) ? trim($data['benefits']) : null,
            'contraindications' => !empty($data['contraindications']) ? trim($data['contraindications']) : null,
            'rating'            => (float) ($data['rating'] ?? 5.00),
            'is_featured'       => !empty($data['is_featured']) ? 1 : 0,
            'status'            => in_array($data['status'] ?? 'active', ['active', 'inactive'], true) ? $data['status'] : 'active'
        ]);

        return (int) $this->lastInsertId();
    }

    /**
     * Cập nhật thông tin dịch vụ
     */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} SET
                    category_id = :category_id,
                    service_code = :service_code,
                    name = :name,
                    slug = :slug,
                    duration_minutes = :duration_minutes,
                    price = :price,
                    thumbnail = :thumbnail,
                    description = :description,
                    steps = :steps,
                    benefits = :benefits,
                    contraindications = :contraindications,
                    is_featured = :is_featured,
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id";

        $steps = null;
        if (!empty($data['steps'])) {
            $steps = is_array($data['steps']) ? json_encode($data['steps'], JSON_UNESCAPED_UNICODE) : $data['steps'];
        }

        return $this->execute($sql, [
            'category_id'       => (int) $data['category_id'],
            'service_code'      => trim($data['service_code']),
            'name'              => trim($data['name']),
            'slug'              => trim($data['slug']),
            'duration_minutes'  => (int) $data['duration_minutes'],
            'price'             => (float) $data['price'],
            'thumbnail'         => trim($data['thumbnail']),
            'description'       => !empty($data['description']) ? trim($data['description']) : null,
            'steps'             => $steps,
            'benefits'          => !empty($data['benefits']) ? trim($data['benefits']) : null,
            'contraindications' => !empty($data['contraindications']) ? trim($data['contraindications']) : null,
            'is_featured'       => !empty($data['is_featured']) ? 1 : 0,
            'status'            => in_array($data['status'] ?? 'active', ['active', 'inactive'], true) ? $data['status'] : 'active',
            'id'                => $id
        ]);
    }

    /**
     * Bật/tắt trạng thái hiển thị (active/inactive)
     */
    public function updateStatus(int $id, string $status): bool
    {
        $status = in_array($status, ['active', 'inactive'], true) ? $status : 'active';
        $sql = "UPDATE {$this->table} SET status = :status, updated_at = NOW() WHERE id = :id";
        return $this->execute($sql, ['status' => $status, 'id' => $id]);
    }

    /**
     * Xóa dịch vụ khỏi CSDL
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }
}
