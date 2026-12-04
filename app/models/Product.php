<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model Product - Quản lý tương tác CSDL bảng `products` (Sản phẩm mỹ phẩm)
 */
class Product extends Model
{
    protected string $table = 'products';

    /**
     * Lấy danh sách sản phẩm có phân trang và lọc dữ liệu (Hỗ trợ Search, Filter, Sort)
     */
    public function getPaginated(int $page = 1, int $perPage = 10, array $filters = []): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM {$this->table} p
                JOIN categories c ON p.category_id = c.id
                WHERE 1=1";
        $params = [];

        // Lọc từ khóa tìm kiếm (Tên sản phẩm hoặc Mã SKU)
        if (!empty($filters['search'])) {
            $sql .= " AND (LOWER(p.name) LIKE :search OR LOWER(p.sku) LIKE :search_sku)";
            $params['search'] = '%' . strtolower(trim($filters['search'])) . '%';
            $params['search_sku'] = '%' . strtolower(trim($filters['search'])) . '%';
        }

        // Lọc theo Danh mục ID
        if (!empty($filters['category_id']) && is_numeric($filters['category_id'])) {
            $sql .= " AND p.category_id = :category_id";
            $params['category_id'] = (int) $filters['category_id'];
        }

        // Lọc theo Danh mục Slug
        if (!empty($filters['category_slug'])) {
            $sql .= " AND c.slug = :category_slug";
            $params['category_slug'] = trim($filters['category_slug']);
        }

        // Lọc theo khoảng giá (Min Price & Max Price)
        if (isset($filters['min_price']) && is_numeric($filters['min_price']) && (float)$filters['min_price'] >= 0) {
            $sql .= " AND p.price >= :min_price";
            $params['min_price'] = (float) $filters['min_price'];
        }
        if (isset($filters['max_price']) && is_numeric($filters['max_price']) && (float)$filters['max_price'] > 0) {
            $sql .= " AND p.price <= :max_price";
            $params['max_price'] = (float) $filters['max_price'];
        }

        // Lọc theo tình trạng còn hàng (in_stock)
        if (!empty($filters['in_stock'])) {
            $sql .= " AND p.stock_quantity > 0";
        }

        // Lọc theo Trạng thái (active / inactive)
        if (!empty($filters['status']) && in_array($filters['status'], ['active', 'inactive'], true)) {
            $sql .= " AND p.status = :status";
            $params['status'] = $filters['status'];
        }

        // Sắp xếp (Whitelist chống SQL Injection)
        $sortOrder = "p.id DESC"; // Mặc định mới nhất
        $sort = strtolower(trim((string)($filters['sort'] ?? '')));
        switch ($sort) {
            case 'price_asc':
            case 'price-asc':
                $sortOrder = "p.price ASC, p.id DESC";
                break;
            case 'price_desc':
            case 'price-desc':
                $sortOrder = "p.price DESC, p.id DESC";
                break;
            case 'name_asc':
            case 'name-asc':
                $sortOrder = "p.name ASC";
                break;
            case 'rating':
                $sortOrder = "p.rating DESC, p.review_count DESC";
                break;
            case 'featured':
                $sortOrder = "p.is_featured DESC, p.id DESC";
                break;
            case 'sales':
                $sortOrder = "p.sales_count DESC, p.id DESC";
                break;
            default:
                $sortOrder = "p.id DESC";
                break;
        }

        $sql .= " ORDER BY {$sortOrder} LIMIT :limit OFFSET :offset";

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
     * Đếm tổng số lượng sản phẩm khớp điều kiện lọc
     */
    public function getTotalCount(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) AS total
                FROM {$this->table} p
                JOIN categories c ON p.category_id = c.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (LOWER(p.name) LIKE :search OR LOWER(p.sku) LIKE :search_sku)";
            $params['search'] = '%' . strtolower(trim($filters['search'])) . '%';
            $params['search_sku'] = '%' . strtolower(trim($filters['search'])) . '%';
        }

        if (!empty($filters['category_id']) && is_numeric($filters['category_id'])) {
            $sql .= " AND p.category_id = :category_id";
            $params['category_id'] = (int) $filters['category_id'];
        }

        if (!empty($filters['category_slug'])) {
            $sql .= " AND c.slug = :category_slug";
            $params['category_slug'] = trim($filters['category_slug']);
        }

        if (isset($filters['min_price']) && is_numeric($filters['min_price']) && (float)$filters['min_price'] >= 0) {
            $sql .= " AND p.price >= :min_price";
            $params['min_price'] = (float) $filters['min_price'];
        }
        if (isset($filters['max_price']) && is_numeric($filters['max_price']) && (float)$filters['max_price'] > 0) {
            $sql .= " AND p.price <= :max_price";
            $params['max_price'] = (float) $filters['max_price'];
        }

        if (!empty($filters['in_stock'])) {
            $sql .= " AND p.stock_quantity > 0";
        }

        if (!empty($filters['status']) && in_array($filters['status'], ['active', 'inactive'], true)) {
            $sql .= " AND p.status = :status";
            $params['status'] = $filters['status'];
        }

        $res = $this->fetch($sql, $params);
        return (int) ($res['total'] ?? 0);
    }

    /**
     * Tìm sản phẩm theo ID kèm tên danh mục
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM {$this->table} p
                JOIN categories c ON p.category_id = c.id
                WHERE p.id = :id
                LIMIT 1";

        return $this->fetch($sql, ['id' => $id]);
    }

    /**
     * Tìm sản phẩm theo SKU
     */
    public function findBySku(string $sku, ?int $excludeId = null): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE LOWER(sku) = LOWER(:sku)";
        $params = ['sku' => trim($sku)];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        return $this->fetch($sql, $params);
    }

    /**
     * Tìm sản phẩm theo Slug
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
     * Kiểm tra SKU đã tồn tại trong hệ thống hay chưa
     */
    public function skuExists(string $sku, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table} WHERE LOWER(sku) = LOWER(:sku)";
        $params = ['sku' => trim($sku)];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $res = $this->fetch($sql, $params);
        return ((int) ($res['total'] ?? 0)) > 0;
    }

    /**
     * Kiểm tra sản phẩm có lịch sử mua hàng trong đơn hàng hay chưa
     */
    public function hasOrderHistory(int $productId): bool
    {
        $sql = "SELECT COUNT(*) AS total FROM order_items WHERE product_id = :product_id";
        $res = $this->fetch($sql, ['product_id' => $productId]);
        return ((int) ($res['total'] ?? 0)) > 0;
    }

    /**
     * Thêm mới sản phẩm
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (
                    category_id, sku, name, slug, price, original_price,
                    stock_quantity, thumbnail, description, ingredients,
                    usage_instructions, is_featured, status, created_at, updated_at
                ) VALUES (
                    :category_id, :sku, :name, :slug, :price, :original_price,
                    :stock_quantity, :thumbnail, :description, :ingredients,
                    :usage_instructions, :is_featured, :status, NOW(), NOW()
                )";

        $this->execute($sql, [
            'category_id'        => (int) $data['category_id'],
            'sku'                => strtoupper(trim($data['sku'])),
            'name'               => trim($data['name']),
            'slug'               => trim($data['slug']),
            'price'              => (float) $data['price'],
            'original_price'     => !empty($data['original_price']) ? (float) $data['original_price'] : null,
            'stock_quantity'     => (int) ($data['stock_quantity'] ?? 0),
            'thumbnail'          => trim($data['thumbnail']),
            'description'        => !empty($data['description']) ? trim($data['description']) : null,
            'ingredients'        => !empty($data['ingredients']) ? trim($data['ingredients']) : null,
            'usage_instructions' => !empty($data['usage_instructions']) ? trim($data['usage_instructions']) : null,
            'is_featured'        => !empty($data['is_featured']) ? 1 : 0,
            'status'             => in_array($data['status'] ?? 'active', ['active', 'inactive'], true) ? $data['status'] : 'active'
        ]);

        return (int) $this->lastInsertId();
    }

    /**
     * Cập nhật thông tin sản phẩm
     */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} SET
                    category_id = :category_id,
                    sku = :sku,
                    name = :name,
                    slug = :slug,
                    price = :price,
                    original_price = :original_price,
                    stock_quantity = :stock_quantity,
                    thumbnail = :thumbnail,
                    description = :description,
                    ingredients = :ingredients,
                    usage_instructions = :usage_instructions,
                    is_featured = :is_featured,
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id";

        return $this->execute($sql, [
            'id'                 => $id,
            'category_id'        => (int) $data['category_id'],
            'sku'                => strtoupper(trim($data['sku'])),
            'name'               => trim($data['name']),
            'slug'               => trim($data['slug']),
            'price'              => (float) $data['price'],
            'original_price'     => !empty($data['original_price']) ? (float) $data['original_price'] : null,
            'stock_quantity'     => (int) ($data['stock_quantity'] ?? 0),
            'thumbnail'          => trim($data['thumbnail']),
            'description'        => !empty($data['description']) ? trim($data['description']) : null,
            'ingredients'        => !empty($data['ingredients']) ? trim($data['ingredients']) : null,
            'usage_instructions' => !empty($data['usage_instructions']) ? trim($data['usage_instructions']) : null,
            'is_featured'        => !empty($data['is_featured']) ? 1 : 0,
            'status'             => in_array($data['status'] ?? 'active', ['active', 'inactive'], true) ? $data['status'] : 'active'
        ]);
    }

    /**
     * Cập nhật trạng thái sản phẩm
     */
    public function updateStatus(int $id, string $status): bool
    {
        $status = in_array($status, ['active', 'inactive'], true) ? $status : 'inactive';
        $sql = "UPDATE {$this->table} SET status = :status, updated_at = NOW() WHERE id = :id";
        return $this->execute($sql, ['id' => $id, 'status' => $status]);
    }

    /**
     * Xóa sản phẩm (Chỉ xóa cứng khi không có lịch sử đơn hàng)
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }

    /**
     * Tìm sản phẩm theo Slug hoặc ID (Dành cho trang chi tiết phía Customer)
     */
    public function findBySlugOrId(string $slugOrId, bool $activeOnly = true): ?array
    {
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM {$this->table} p
                JOIN categories c ON p.category_id = c.id
                WHERE (p.slug = :slug_or_id";

        $params = ['slug_or_id' => trim($slugOrId)];

        if (is_numeric($slugOrId)) {
            $sql .= " OR p.id = :id_param";
            $params['id_param'] = (int) $slugOrId;
        }

        $sql .= ")";

        if ($activeOnly) {
            $sql .= " AND p.status = 'active'";
        }

        $sql .= " LIMIT 1";

        return $this->fetch($sql, $params);
    }

    /**
     * Lấy danh sách sản phẩm liên quan theo danh mục (chỉ lấy SP đang active)
     */
    public function getRelatedProducts(int $categoryId, int $excludeId, int $limit = 4): array
    {
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM {$this->table} p
                JOIN categories c ON p.category_id = c.id
                WHERE p.category_id = :category_id 
                  AND p.id != :exclude_id 
                  AND p.status = 'active'
                ORDER BY p.sales_count DESC, p.id DESC
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':category_id', $categoryId, \PDO::PARAM_INT);
        $stmt->bindValue(':exclude_id', $excludeId, \PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Trừ tồn kho sản phẩm an toàn (Atomic update)
     */
    public function deductStock(int $productId, int $quantity): bool
    {
        $sql = "UPDATE {$this->table} 
                SET stock_quantity = stock_quantity - :deduct_qty,
                    sales_count = sales_count + :sales_qty,
                    updated_at = NOW()
                WHERE id = :id AND stock_quantity >= :min_qty";

        return $this->execute($sql, [
            'deduct_qty' => $quantity,
            'sales_qty'  => $quantity,
            'id'         => $productId,
            'min_qty'    => $quantity
        ]);
    }

    /**
     * Hoàn lại tồn kho khi đơn hàng bị hủy (Stock restoration)
     */
    public function restoreStock(int $productId, int $quantity): bool
    {
        $sql = "UPDATE {$this->table} 
                SET stock_quantity = stock_quantity + :restore_qty,
                    sales_count = GREATEST(0, CAST(sales_count AS SIGNED) - :reduce_sales_qty),
                    updated_at = NOW()
                WHERE id = :id";

        return $this->execute($sql, [
            'restore_qty'      => $quantity,
            'reduce_sales_qty' => $quantity,
            'id'               => $productId
        ]);
    }
}
