<?php

namespace App\Models;

use App\Core\Model;
use PDO;

/**
 * Model Review - Quản lý CSDL bảng `reviews` (Đánh giá & Xếp hạng sao xác thực)
 */
class Review extends Model
{
    protected string $table = 'reviews';

    /**
     * Thêm mới một bản ghi đánh giá
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (
                    user_id, reviewable_type, product_id, service_id, 
                    order_item_id, appointment_id, rating, comment, 
                    status, is_featured, admin_reply, rejection_reason, replied_at, created_at
                ) VALUES (
                    :user_id, :reviewable_type, :product_id, :service_id, 
                    :order_item_id, :appointment_id, :rating, :comment, 
                    :status, :is_featured, :admin_reply, :rejection_reason, :replied_at, NOW()
                )";

        $params = [
            'user_id'          => (int) $data['user_id'],
            'reviewable_type'  => $data['reviewable_type'], // 'product' hoặc 'service'
            'product_id'       => !empty($data['product_id']) ? (int) $data['product_id'] : null,
            'service_id'       => !empty($data['service_id']) ? (int) $data['service_id'] : null,
            'order_item_id'    => !empty($data['order_item_id']) ? (int) $data['order_item_id'] : null,
            'appointment_id'   => !empty($data['appointment_id']) ? (int) $data['appointment_id'] : null,
            'rating'           => (int) $data['rating'],
            'comment'          => trim((string) ($data['comment'] ?? '')),
            'status'           => $data['status'] ?? 'pending',
            'is_featured'      => !empty($data['is_featured']) ? 1 : 0,
            'admin_reply'      => !empty($data['admin_reply']) ? trim($data['admin_reply']) : null,
            'rejection_reason' => !empty($data['rejection_reason']) ? trim($data['rejection_reason']) : null,
            'replied_at'       => !empty($data['replied_at']) ? $data['replied_at'] : null
        ];

        $this->execute($sql, $params);
        return (int) $this->lastInsertId();
    }

    /**
     * Cập nhật đánh giá
     */
    public function update(int $id, array $data): bool
    {
        $fields = [];
        $params = ['id' => $id];

        $allowed = [
            'rating', 'comment', 'status', 'is_featured', 
            'admin_reply', 'rejection_reason', 'replied_at'
        ];

        foreach ($allowed as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "`{$field}` = :{$field}";
                $params[$field] = $data[$field];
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
     * Xóa đánh giá
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }

    /**
     * Tìm đánh giá theo ID đầy đủ thông tin liên kết
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT r.*, 
                       u.full_name AS customer_name, u.email AS customer_email, u.avatar AS customer_avatar,
                       p.name AS product_name, p.slug AS product_slug, p.thumbnail AS product_thumbnail,
                       s.name AS service_name, s.slug AS service_slug, s.thumbnail AS service_thumbnail,
                       o.order_code, a.appointment_code
                FROM {$this->table} r
                LEFT JOIN users u ON r.user_id = u.id
                LEFT JOIN products p ON r.product_id = p.id
                LEFT JOIN services s ON r.service_id = s.id
                LEFT JOIN order_items oi ON r.order_item_id = oi.id
                LEFT JOIN orders o ON oi.order_id = o.id
                LEFT JOIN appointments a ON r.appointment_id = a.id
                WHERE r.id = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Lấy danh sách đánh giá công khai cho một sản phẩm (chỉ approved)
     */
    public function getByProductId(int $productId, string $status = 'approved', int $limit = 10, int $offset = 0): array
    {
        $sql = "SELECT r.*, u.full_name AS customer_name, u.avatar AS customer_avatar
                FROM {$this->table} r
                JOIN users u ON r.user_id = u.id
                WHERE r.product_id = :product_id 
                  AND r.reviewable_type = 'product'
                  AND r.status = :status
                ORDER BY r.is_featured DESC, r.created_at DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':product_id', $productId, PDO::PARAM_INT);
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Đếm tổng số đánh giá của một sản phẩm theo status
     */
    public function countByProductId(int $productId, string $status = 'approved'): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} 
                WHERE product_id = :product_id 
                  AND reviewable_type = 'product' 
                  AND status = :status";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['product_id' => $productId, 'status' => $status]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Lấy danh sách đánh giá công khai cho một dịch vụ (chỉ approved)
     */
    public function getByServiceId(int $serviceId, string $status = 'approved', int $limit = 10, int $offset = 0): array
    {
        $sql = "SELECT r.*, u.full_name AS customer_name, u.avatar AS customer_avatar
                FROM {$this->table} r
                JOIN users u ON r.user_id = u.id
                WHERE r.service_id = :service_id 
                  AND r.reviewable_type = 'service'
                  AND r.status = :status
                ORDER BY r.is_featured DESC, r.created_at DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':service_id', $serviceId, PDO::PARAM_INT);
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Đếm tổng số đánh giá của một dịch vụ theo status
     */
    public function countByServiceId(int $serviceId, string $status = 'approved'): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} 
                WHERE service_id = :service_id 
                  AND reviewable_type = 'service' 
                  AND status = :status";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['service_id' => $serviceId, 'status' => $status]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Lấy danh sách đánh giá của một khách hàng cụ thể (Customer Account)
     */
    public function getByUserId(int $userId, ?string $type = null, int $limit = 20, int $offset = 0): array
    {
        $sql = "SELECT r.*, 
                       p.name AS product_name, p.slug AS product_slug, p.thumbnail AS product_thumbnail,
                       s.name AS service_name, s.slug AS service_slug, s.thumbnail AS service_thumbnail,
                       o.order_code, a.appointment_code
                FROM {$this->table} r
                LEFT JOIN products p ON r.product_id = p.id
                LEFT JOIN services s ON r.service_id = s.id
                LEFT JOIN order_items oi ON r.order_item_id = oi.id
                LEFT JOIN orders o ON oi.order_id = o.id
                LEFT JOIN appointments a ON r.appointment_id = a.id
                WHERE r.user_id = :user_id";

        $params = ['user_id' => $userId];

        if (!empty($type) && in_array($type, ['product', 'service'], true)) {
            $sql .= " AND r.reviewable_type = :type";
            $params['type'] = $type;
        }

        $sql .= " ORDER BY r.created_at DESC LIMIT :limit OFFSET :offset";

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
     * Đếm số lượng đánh giá của một khách hàng
     */
    public function countByUserId(int $userId, ?string $type = null): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE user_id = :user_id";
        $params = ['user_id' => $userId];

        if (!empty($type) && in_array($type, ['product', 'service'], true)) {
            $sql .= " AND reviewable_type = :type";
            $params['type'] = $type;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Lấy danh sách đánh giá dành cho Admin (Bộ lọc, Tìm kiếm, Phân trang)
     */
    public function getAdminReviews(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $sql = "SELECT r.*, 
                       u.full_name AS customer_name, u.email AS customer_email,
                       p.name AS product_name, p.slug AS product_slug,
                       s.name AS service_name, s.slug AS service_slug,
                       o.order_code, a.appointment_code
                FROM {$this->table} r
                LEFT JOIN users u ON r.user_id = u.id
                LEFT JOIN products p ON r.product_id = p.id
                LEFT JOIN services s ON r.service_id = s.id
                LEFT JOIN order_items oi ON r.order_item_id = oi.id
                LEFT JOIN orders o ON oi.order_id = o.id
                LEFT JOIN appointments a ON r.appointment_id = a.id
                WHERE 1=1";

        $params = [];

        if (!empty($filters['search'])) {
            $search = '%' . trim($filters['search']) . '%';
            $sql .= " AND (u.full_name LIKE :s1 OR u.email LIKE :s2 OR p.name LIKE :s3 OR s.name LIKE :s4 OR o.order_code LIKE :s5 OR a.appointment_code LIKE :s6)";
            $params['s1'] = $search;
            $params['s2'] = $search;
            $params['s3'] = $search;
            $params['s4'] = $search;
            $params['s5'] = $search;
            $params['s6'] = $search;
        }

        if (!empty($filters['type']) && in_array($filters['type'], ['product', 'service'], true)) {
            $sql .= " AND r.reviewable_type = :type";
            $params['type'] = $filters['type'];
        }

        if (!empty($filters['rating']) && (int)$filters['rating'] >= 1 && (int)$filters['rating'] <= 5) {
            $sql .= " AND r.rating = :rating";
            $params['rating'] = (int) $filters['rating'];
        }

        if (!empty($filters['status']) && in_array($filters['status'], ['pending', 'approved', 'rejected', 'hidden'], true)) {
            $sql .= " AND r.status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['from_date'])) {
            $sql .= " AND DATE(r.created_at) >= :from_date";
            $params['from_date'] = $filters['from_date'];
        }

        if (!empty($filters['to_date'])) {
            $sql .= " AND DATE(r.created_at) <= :to_date";
            $params['to_date'] = $filters['to_date'];
        }

        $sql .= " ORDER BY (r.status = 'pending') DESC, r.created_at DESC LIMIT :limit OFFSET :offset";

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
     * Đếm tổng số đánh giá theo bộ lọc Admin
     */
    public function countAdminReviews(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) 
                FROM {$this->table} r
                LEFT JOIN users u ON r.user_id = u.id
                LEFT JOIN products p ON r.product_id = p.id
                LEFT JOIN services s ON r.service_id = s.id
                LEFT JOIN order_items oi ON r.order_item_id = oi.id
                LEFT JOIN orders o ON oi.order_id = o.id
                LEFT JOIN appointments a ON r.appointment_id = a.id
                WHERE 1=1";

        $params = [];

        if (!empty($filters['search'])) {
            $search = '%' . trim($filters['search']) . '%';
            $sql .= " AND (u.full_name LIKE :s1 OR u.email LIKE :s2 OR p.name LIKE :s3 OR s.name LIKE :s4 OR o.order_code LIKE :s5 OR a.appointment_code LIKE :s6)";
            $params['s1'] = $search;
            $params['s2'] = $search;
            $params['s3'] = $search;
            $params['s4'] = $search;
            $params['s5'] = $search;
            $params['s6'] = $search;
        }

        if (!empty($filters['type']) && in_array($filters['type'], ['product', 'service'], true)) {
            $sql .= " AND r.reviewable_type = :type";
            $params['type'] = $filters['type'];
        }

        if (!empty($filters['rating']) && (int)$filters['rating'] >= 1 && (int)$filters['rating'] <= 5) {
            $sql .= " AND r.rating = :rating";
            $params['rating'] = (int) $filters['rating'];
        }

        if (!empty($filters['status']) && in_array($filters['status'], ['pending', 'approved', 'rejected', 'hidden'], true)) {
            $sql .= " AND r.status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['from_date'])) {
            $sql .= " AND DATE(r.created_at) >= :from_date";
            $params['from_date'] = $filters['from_date'];
        }

        if (!empty($filters['to_date'])) {
            $sql .= " AND DATE(r.created_at) <= :to_date";
            $params['to_date'] = $filters['to_date'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Tính toán thống kê điểm trung bình và phân bố số sao 1-5 sao từ các review ĐÃ DUYỆT (approved)
     *
     * @param string $type 'product' hoặc 'service'
     * @param int $targetId product_id hoặc service_id
     * @return array [average_rating, total_reviews, breakdown => [5 => X, 4 => Y...], percentages => [5 => A%, ...]]
     */
    public function getRatingStats(string $type, int $targetId): array
    {
        $idColumn = ($type === 'product') ? 'product_id' : 'service_id';

        $sql = "SELECT rating, COUNT(*) AS count
                FROM {$this->table}
                WHERE {$idColumn} = :target_id 
                  AND reviewable_type = :type 
                  AND status = 'approved'
                GROUP BY rating";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'target_id' => $targetId,
            'type'      => $type
        ]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $breakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $totalReviews = 0;
        $totalPoints = 0;

        foreach ($rows as $r) {
            $stars = (int) $r['rating'];
            $count = (int) $r['count'];
            if (isset($breakdown[$stars])) {
                $breakdown[$stars] = $count;
            }
            $totalReviews += $count;
            $totalPoints += ($stars * $count);
        }

        $avgRating = $totalReviews > 0 ? round($totalPoints / $totalReviews, 1) : 5.0;

        $percentages = [];
        foreach ($breakdown as $star => $cnt) {
            $percentages[$star] = $totalReviews > 0 ? round(($cnt / $totalReviews) * 100) : 0;
        }

        return [
            'average_rating' => $avgRating,
            'total_reviews'  => $totalReviews,
            'breakdown'      => $breakdown,
            'percentages'    => $percentages
        ];
    }

    /**
     * Cập nhật số sao trung bình và số lượng review denormalized vào bảng `products`
     */
    public function updateProductRatingStats(int $productId): void
    {
        $stats = $this->getRatingStats('product', $productId);
        $sql = "UPDATE products 
                SET rating = :rating, review_count = :review_count, updated_at = NOW() 
                WHERE id = :id";
        $this->execute($sql, [
            'rating'       => $stats['average_rating'],
            'review_count' => $stats['total_reviews'],
            'id'           => $productId
        ]);
    }

    /**
     * Cập nhật số sao trung bình và số lượng review denormalized vào bảng `services`
     */
    public function updateServiceRatingStats(int $serviceId): void
    {
        $stats = $this->getRatingStats('service', $serviceId);
        $sql = "UPDATE services 
                SET rating = :rating, review_count = :review_count, updated_at = NOW() 
                WHERE id = :id";
        $this->execute($sql, [
            'rating'       => $stats['average_rating'],
            'review_count' => $stats['total_reviews'],
            'id'           => $serviceId
        ]);
    }

    /**
     * Kiểm tra khách hàng đã đánh giá món hàng cụ thể trong đơn chưa
     */
    public function hasUserReviewedOrderItem(int $userId, int $orderItemId): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} 
                WHERE user_id = :user_id AND order_item_id = :item_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId, 'item_id' => $orderItemId]);
        return ((int) $stmt->fetchColumn()) > 0;
    }

    /**
     * Kiểm tra khách hàng đã đánh giá cuộc hẹn cụ thể chưa
     */
    public function hasUserReviewedAppointment(int $userId, int $appointmentId): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} 
                WHERE user_id = :user_id AND appointment_id = :app_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId, 'app_id' => $appointmentId]);
        return ((int) $stmt->fetchColumn()) > 0;
    }

    /**
     * Tìm đánh giá của người dùng cho một order_item_id
     */
    public function findUserReviewForOrderItem(int $userId, int $orderItemId): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = :user_id AND order_item_id = :item_id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId, 'item_id' => $orderItemId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Tìm đánh giá của người dùng cho một appointment_id
     */
    public function findUserReviewForAppointment(int $userId, int $appointmentId): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = :user_id AND appointment_id = :app_id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId, 'app_id' => $appointmentId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Lấy các mục đơn hàng và lịch hẹn đủ điều kiện nhưng CHƯA đánh giá của khách hàng
     */
    public function getPendingReviewItemsForUser(int $userId): array
    {
        // 1. Sản phẩm từ đơn hàng đã giao (delivered)
        $sqlProd = "SELECT oi.id AS order_item_id, oi.product_id, oi.product_name, oi.unit_price, 
                           p.slug AS product_slug, p.thumbnail, o.order_code, o.created_at AS order_date
                    FROM order_items oi
                    JOIN orders o ON oi.order_id = o.id
                    JOIN products p ON oi.product_id = p.id
                    LEFT JOIN reviews r ON r.order_item_id = oi.id AND r.user_id = :uid_r
                    WHERE o.user_id = :uid_o 
                      AND o.status = 'delivered'
                      AND r.id IS NULL
                    ORDER BY o.created_at DESC";

        $stmtP = $this->db->prepare($sqlProd);
        $stmtP->execute(['uid_r' => $userId, 'uid_o' => $userId]);
        $pendingProducts = $stmtP->fetchAll(PDO::FETCH_ASSOC);

        // 2. Dịch vụ từ lịch hẹn đã hoàn thành (completed)
        $sqlSrv = "SELECT a.id AS appointment_id, a.appointment_code, a.appointment_date, 
                          aps.service_id, COALESCE(aps.service_name, s.name) AS service_name, 
                          s.slug AS service_slug, s.thumbnail
                   FROM appointments a
                   JOIN appointment_services aps ON aps.appointment_id = a.id
                   JOIN services s ON aps.service_id = s.id
                   LEFT JOIN reviews r ON r.appointment_id = a.id AND r.user_id = :uid_r
                   WHERE a.user_id = :uid_a 
                     AND a.status = 'completed'
                     AND r.id IS NULL
                   ORDER BY a.appointment_date DESC";

        $stmtS = $this->db->prepare($sqlSrv);
        $stmtS->execute(['uid_r' => $userId, 'uid_a' => $userId]);
        $pendingServices = $stmtS->fetchAll(PDO::FETCH_ASSOC);

        return [
            'products' => $pendingProducts,
            'services' => $pendingServices
        ];
    }
}
