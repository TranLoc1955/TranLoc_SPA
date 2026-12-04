<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model Employee - Quản lý tương tác CSDL bảng `employees` và liên kết `users`
 */
class Employee extends Model
{
    protected string $table = 'employees';

    /**
     * Lấy danh sách nhân viên phân trang kèm bộ lọc và thông tin tài khoản liên kết
     */
    public function getPaginated(int $page = 1, int $perPage = 10, array $filters = []): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT e.*, u.full_name, u.email, u.phone, u.avatar, u.address, u.status AS user_status,
                       COUNT(DISTINCT es.service_id) AS assigned_services_count,
                       COUNT(DISTINCT a.id) AS appointments_count
                FROM {$this->table} e
                JOIN users u ON e.user_id = u.id
                LEFT JOIN employee_services es ON e.id = es.employee_id
                LEFT JOIN appointments a ON e.id = a.employee_id
                WHERE 1=1";
        $params = [];

        // Tìm kiếm theo từ khóa
        if (!empty($filters['search'])) {
            $search = '%' . trim($filters['search']) . '%';
            $sql .= " AND (u.full_name LIKE :search 
                           OR e.employee_code LIKE :search_code 
                           OR u.phone LIKE :search_phone 
                           OR u.email LIKE :search_email 
                           OR e.title LIKE :search_title)";
            $params['search'] = $search;
            $params['search_code'] = $search;
            $params['search_phone'] = $search;
            $params['search_email'] = $search;
            $params['search_title'] = $search;
        }

        // Lọc theo trạng thái làm việc (active, on_leave, resigned)
        if (!empty($filters['status']) && in_array($filters['status'], ['active', 'on_leave', 'resigned'], true)) {
            $sql .= " AND e.status = :status";
            $params['status'] = $filters['status'];
        }

        // Lọc theo dịch vụ đảm nhận
        if (!empty($filters['service_id']) && is_numeric($filters['service_id'])) {
            $sql .= " AND EXISTS (SELECT 1 FROM employee_services es2 WHERE es2.employee_id = e.id AND es2.service_id = :service_id)";
            $params['service_id'] = (int) $filters['service_id'];
        }

        $sql .= " GROUP BY e.id";

        // Sắp xếp
        $sort = $filters['sort'] ?? 'id-asc';
        $sql .= match ($sort) {
            'id-desc'      => " ORDER BY e.id DESC",
            'name-asc'     => " ORDER BY u.full_name ASC",
            'rating-desc'  => " ORDER BY e.rating DESC, e.review_count DESC",
            'exp-desc'     => " ORDER BY e.experience_years DESC",
            default        => " ORDER BY e.id ASC"
        };

        $sql .= " LIMIT :offset, :per_page";

        $db = $this->db;
        $stmt = $db->prepare($sql);

        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->bindValue(':per_page', $perPage, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Đếm tổng số nhân viên khớp bộ lọc
     */
    public function getTotalCount(array $filters = []): int
    {
        $sql = "SELECT COUNT(DISTINCT e.id) AS total
                FROM {$this->table} e
                JOIN users u ON e.user_id = u.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $search = '%' . trim($filters['search']) . '%';
            $sql .= " AND (u.full_name LIKE :search 
                           OR e.employee_code LIKE :search_code 
                           OR u.phone LIKE :search_phone 
                           OR u.email LIKE :search_email 
                           OR e.title LIKE :search_title)";
            $params['search'] = $search;
            $params['search_code'] = $search;
            $params['search_phone'] = $search;
            $params['search_email'] = $search;
            $params['search_title'] = $search;
        }

        if (!empty($filters['status']) && in_array($filters['status'], ['active', 'on_leave', 'resigned'], true)) {
            $sql .= " AND e.status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['service_id']) && is_numeric($filters['service_id'])) {
            $sql .= " AND EXISTS (SELECT 1 FROM employee_services es2 WHERE es2.employee_id = e.id AND es2.service_id = :service_id)";
            $params['service_id'] = (int) $filters['service_id'];
        }

        $result = $this->fetch($sql, $params);
        return (int) ($result['total'] ?? 0);
    }

    /**
     * Tìm nhân viên theo ID kèm thông tin tài khoản và số liệu tổng hợp
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT e.*, u.full_name, u.email, u.phone, u.avatar, u.address, u.status AS user_status,
                       COUNT(DISTINCT es.service_id) AS assigned_services_count,
                       COUNT(DISTINCT a.id) AS appointments_count
                FROM {$this->table} e
                JOIN users u ON e.user_id = u.id
                LEFT JOIN employee_services es ON e.id = es.employee_id
                LEFT JOIN appointments a ON e.id = a.employee_id
                WHERE e.id = :id
                GROUP BY e.id
                LIMIT 1";

        return $this->fetch($sql, ['id' => $id]);
    }

    /**
     * Tìm nhân viên theo User ID
     */
    public function findByUserId(int $userId): ?array
    {
        $sql = "SELECT e.*, u.full_name, u.email, u.phone, u.avatar, u.status AS user_status
                FROM {$this->table} e
                JOIN users u ON e.user_id = u.id
                WHERE e.user_id = :user_id
                LIMIT 1";

        return $this->fetch($sql, ['user_id' => $userId]);
    }

    /**
     * Tìm nhân viên theo Mã nhân viên (employee_code)
     */
    public function findByCode(string $code): ?array
    {
        $sql = "SELECT e.*, u.full_name, u.email, u.phone, u.avatar
                FROM {$this->table} e
                JOIN users u ON e.user_id = u.id
                WHERE UPPER(e.employee_code) = UPPER(:code)
                LIMIT 1";

        return $this->fetch($sql, ['code' => trim($code)]);
    }

    /**
     * Kiểm tra Mã nhân viên đã tồn tại chưa
     */
    public function codeExists(string $code, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table} WHERE UPPER(employee_code) = UPPER(:code)";
        $params = ['code' => trim($code)];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $result = $this->fetch($sql, $params);
        return ((int) ($result['total'] ?? 0)) > 0;
    }

    /**
     * Lấy toàn bộ nhân viên đang hoạt động (dùng cho dropdown chọn KTV và xem lịch ma trận)
     */
    public function getAllActive(): array
    {
        $sql = "SELECT e.*, u.full_name, u.email, u.phone, u.avatar,
                       COUNT(DISTINCT es.service_id) AS assigned_services_count
                FROM {$this->table} e
                JOIN users u ON e.user_id = u.id
                LEFT JOIN employee_services es ON e.id = es.employee_id
                WHERE e.status = 'active'
                GROUP BY e.id
                ORDER BY e.id ASC";

        return $this->fetchAll($sql);
    }

    /**
     * Kiểm tra nhân viên đã có lịch sử đặt hẹn nào trong bảng appointments chưa
     */
    public function hasAppointments(int $id): bool
    {
        $sql = "SELECT COUNT(*) AS total FROM appointments WHERE employee_id = :id";
        $result = $this->fetch($sql, ['id' => $id]);
        return ((int) ($result['total'] ?? 0)) > 0;
    }

    /**
     * Lấy số lượng cuộc hẹn mà nhân viên đã từng phục vụ
     */
    public function getAppointmentsCount(int $id): int
    {
        $sql = "SELECT COUNT(*) AS total FROM appointments WHERE employee_id = :id";
        $result = $this->fetch($sql, ['id' => $id]);
        return (int) ($result['total'] ?? 0);
    }

    /**
     * Thêm bản ghi hồ sơ nhân viên mới
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (
                    user_id, employee_code, title, bio, experience_years, 
                    rating, review_count, status, created_at, updated_at
                ) VALUES (
                    :user_id, :employee_code, :title, :bio, :experience_years,
                    :rating, :review_count, :status, NOW(), NOW()
                )";

        $this->execute($sql, [
            'user_id'          => (int) $data['user_id'],
            'employee_code'    => strtoupper(trim($data['employee_code'])),
            'title'            => trim($data['title']),
            'bio'              => $data['bio'] ?? null,
            'experience_years' => max(0, (int) ($data['experience_years'] ?? 1)),
            'rating'           => (float) ($data['rating'] ?? 5.00),
            'review_count'     => (int) ($data['review_count'] ?? 0),
            'status'           => in_array($data['status'] ?? '', ['active', 'on_leave', 'resigned'], true) ? $data['status'] : 'active'
        ]);

        return (int) $this->lastInsertId();
    }

    /**
     * Cập nhật thông tin hồ sơ nhân viên
     */
    public function update(int $id, array $data): bool
    {
        $fields = [];
        $params = ['id' => $id];

        if (isset($data['employee_code'])) {
            $fields[] = 'employee_code = :employee_code';
            $params['employee_code'] = strtoupper(trim($data['employee_code']));
        }
        if (isset($data['title'])) {
            $fields[] = 'title = :title';
            $params['title'] = trim($data['title']);
        }
        if (array_key_exists('bio', $data)) {
            $fields[] = 'bio = :bio';
            $params['bio'] = $data['bio'];
        }
        if (isset($data['experience_years'])) {
            $fields[] = 'experience_years = :experience_years';
            $params['experience_years'] = max(0, (int) $data['experience_years']);
        }
        if (isset($data['status']) && in_array($data['status'], ['active', 'on_leave', 'resigned'], true)) {
            $fields[] = 'status = :status';
            $params['status'] = $data['status'];
        }

        if (empty($fields)) {
            return false;
        }

        $fields[] = 'updated_at = NOW()';
        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id";
        return $this->execute($sql, $params);
    }

    /**
     * Cập nhật nhanh trạng thái nhân viên
     */
    public function updateStatus(int $id, string $status): bool
    {
        if (!in_array($status, ['active', 'on_leave', 'resigned'], true)) {
            return false;
        }

        $sql = "UPDATE {$this->table} SET status = :status, updated_at = NOW() WHERE id = :id";
        return $this->execute($sql, ['id' => $id, 'status' => $status]);
    }

    /**
     * Xóa nhân viên (chỉ thực hiện khi không có lịch sử cuộc hẹn)
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }
}
