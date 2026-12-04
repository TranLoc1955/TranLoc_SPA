<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;

/**
 * Service ProductService - Nghiệp vụ quản lý Sản phẩm và Tồn kho
 */
class ProductService
{
    protected Product $productModel;
    protected Category $categoryModel;
    protected ProductImage $productImageModel;
    protected FileUploader $fileUploader;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->productImageModel = new ProductImage();
        $this->fileUploader = new FileUploader('products', 5);
    }

    /**
     * Xác thực dữ liệu đầu vào sản phẩm
     */
    public function validate(array $data, ?int $id = null): array
    {
        $errors = [];

        // 1. Tên sản phẩm
        $name = trim($data['name'] ?? '');
        if ($name === '') {
            $errors['name'] = 'Vui lòng nhập tên sản phẩm.';
        } elseif (mb_strlen($name) < 2) {
            $errors['name'] = 'Tên sản phẩm phải có tối thiểu 2 ký tự.';
        } elseif (mb_strlen($name) > 200) {
            $errors['name'] = 'Tên sản phẩm không được vượt quá 200 ký tự.';
        }

        // 2. Danh mục sản phẩm
        $categoryId = (int) ($data['category_id'] ?? 0);
        if ($categoryId <= 0) {
            $errors['category_id'] = 'Vui lòng chọn danh mục cho sản phẩm.';
        } elseif (!$this->categoryModel->findById($categoryId)) {
            $errors['category_id'] = 'Danh mục được chọn không tồn tại trong hệ thống.';
        }

        // 3. Mã SKU
        $sku = trim($data['sku'] ?? '');
        if ($sku === '') {
            $errors['sku'] = 'Vui lòng nhập mã SKU sản phẩm.';
        } elseif (strlen($sku) > 50) {
            $errors['sku'] = 'Mã SKU không được vượt quá 50 ký tự.';
        } elseif ($this->productModel->skuExists($sku, $id)) {
            $errors['sku'] = "Mã SKU [{$sku}] đã tồn tại trong hệ thống. Vui lòng chọn mã SKU khác.";
        }

        // 4. Giá bán
        if (!isset($data['price']) || $data['price'] === '') {
            $errors['price'] = 'Vui lòng nhập giá bán sản phẩm.';
        } elseif (!is_numeric($data['price'])) {
            $errors['price'] = 'Giá bán sản phẩm phải là một số hợp lệ.';
        } elseif ((float) $data['price'] < 0) {
            $errors['price'] = 'Giá bán sản phẩm không được là số âm (< 0).';
        }

        // 5. Giá gốc (Nếu có)
        if (!empty($data['original_price'])) {
            if (!is_numeric($data['original_price'])) {
                $errors['original_price'] = 'Giá gốc phải là một số hợp lệ.';
            } elseif ((float) $data['original_price'] < 0) {
                $errors['original_price'] = 'Giá gốc không được là số âm (< 0).';
            }
        }

        // 6. Số lượng tồn kho
        if (!isset($data['stock_quantity']) || $data['stock_quantity'] === '') {
            $errors['stock_quantity'] = 'Vui lòng nhập số lượng tồn kho.';
        } elseif (!is_numeric($data['stock_quantity'])) {
            $errors['stock_quantity'] = 'Số lượng tồn kho phải là số nguyên hợp lệ.';
        } elseif ((int) $data['stock_quantity'] < 0) {
            $errors['stock_quantity'] = 'Số lượng tồn kho không được là số âm (< 0).';
        }

        // 7. Hình ảnh đại diện
        $thumbnail = trim($data['thumbnail'] ?? '');
        if ($thumbnail === '') {
            $errors['thumbnail'] = 'Vui lòng tải lên hoặc cung cấp đường dẫn hình ảnh đại diện cho sản phẩm.';
        }

        return $errors;
    }

    /**
     * Sinh Slug duy nhất cho sản phẩm
     */
    public function generateUniqueSlug(string $name, ?int $id = null): string
    {
        $baseSlug = slugify($name);
        if ($baseSlug === '') {
            $baseSlug = 'san-pham-' . time();
        }

        $slug = $baseSlug;
        $counter = 1;

        while ($this->productModel->findBySlug($slug, $id) !== null) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Thêm mới sản phẩm
     */
    public function create(array $data, ?array $file = null): array
    {
        // Xử lý upload ảnh nếu có file gửi lên
        if ($file && isset($file['error']) && $file['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadRes = $this->fileUploader->uploadImage($file);
            if (!$uploadRes['success']) {
                return ['success' => false, 'errors' => ['thumbnail' => $uploadRes['error']], 'id' => null];
            }
            $data['thumbnail'] = $uploadRes['path'];
        }

        // Nếu người dùng nhập URL ảnh trực tiếp
        if (empty($data['thumbnail']) && !empty($data['image_url'])) {
            $data['thumbnail'] = trim($data['image_url']);
        }

        // Validation
        $errors = $this->validate($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors, 'id' => null];
        }

        // Sinh Slug duy nhất
        $slug = !empty($data['slug']) ? slugify($data['slug']) : '';
        if ($slug === '' || $this->productModel->findBySlug($slug) !== null) {
            $slug = $this->generateUniqueSlug($data['name']);
        }

        $productId = $this->productModel->create([
            'category_id'        => (int) $data['category_id'],
            'sku'                => strtoupper(trim($data['sku'])),
            'name'               => $data['name'],
            'slug'               => $slug,
            'price'              => (float) $data['price'],
            'original_price'     => !empty($data['original_price']) ? (float) $data['original_price'] : null,
            'stock_quantity'     => (int) ($data['stock_quantity'] ?? 0),
            'thumbnail'          => $data['thumbnail'],
            'description'        => $data['description'] ?? null,
            'ingredients'        => $data['ingredients'] ?? null,
            'usage_instructions' => $data['usage_instructions'] ?? null,
            'is_featured'        => !empty($data['is_featured']) ? 1 : 0,
            'status'             => $data['status'] ?? 'active'
        ]);

        // Tự động tạo bản ghi primary trong product_images
        $this->productImageModel->create([
            'product_id'    => $productId,
            'image_url'     => $data['thumbnail'],
            'display_order' => 1,
            'is_primary'    => 1
        ]);

        return [
            'success' => true,
            'id'      => $productId,
            'errors'  => []
        ];
    }

    /**
     * Cập nhật thông tin sản phẩm
     */
    public function update(int $id, array $data, ?array $file = null): array
    {
        $existing = $this->productModel->findById($id);
        if (!$existing) {
            return ['success' => false, 'errors' => ['general' => 'Sản phẩm không tồn tại hoặc đã bị xóa.'], 'id' => $id];
        }

        // Mặc định giữ lại ảnh cũ nếu không tải ảnh mới
        $data['thumbnail'] = $existing['thumbnail'];

        // Xử lý upload ảnh mới
        if ($file && isset($file['error']) && $file['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadRes = $this->fileUploader->uploadImage($file);
            if (!$uploadRes['success']) {
                return ['success' => false, 'errors' => ['thumbnail' => $uploadRes['error']], 'id' => $id];
            }
            $data['thumbnail'] = $uploadRes['path'];

            // Xóa file ảnh cũ nếu là ảnh upload cục bộ
            $this->fileUploader->deleteFile($existing['thumbnail']);
        } elseif (!empty($data['image_url']) && $data['image_url'] !== $existing['thumbnail']) {
            $data['thumbnail'] = trim($data['image_url']);
        }

        $errors = $this->validate($data, $id);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors, 'id' => $id];
        }

        // Sinh Slug nếu thay đổi
        $slug = !empty($data['slug']) ? slugify($data['slug']) : '';
        if ($slug === '' || $this->productModel->findBySlug($slug, $id) !== null) {
            $slug = $this->generateUniqueSlug($data['name'], $id);
        }

        $this->productModel->update($id, [
            'category_id'        => (int) $data['category_id'],
            'sku'                => strtoupper(trim($data['sku'])),
            'name'               => $data['name'],
            'slug'               => $slug,
            'price'              => (float) $data['price'],
            'original_price'     => !empty($data['original_price']) ? (float) $data['original_price'] : null,
            'stock_quantity'     => (int) ($data['stock_quantity'] ?? 0),
            'thumbnail'          => $data['thumbnail'],
            'description'        => $data['description'] ?? null,
            'ingredients'        => $data['ingredients'] ?? null,
            'usage_instructions' => $data['usage_instructions'] ?? null,
            'is_featured'        => !empty($data['is_featured']) ? 1 : 0,
            'status'             => $data['status'] ?? 'active'
        ]);

        return [
            'success' => true,
            'errors'  => [],
            'id'      => $id
        ];
    }

    /**
     * Xóa hoặc Ẩn sản phẩm an toàn (Bảo vệ lịch sử đơn hàng khách)
     */
    public function delete(int $id): array
    {
        $existing = $this->productModel->findById($id);
        if (!$existing) {
            return ['success' => false, 'error' => 'Sản phẩm không tồn tại hoặc đã bị xóa trước đó.'];
        }

        // Kiểm tra xem sản phẩm đã từng được bán trong order_items chưa
        $hasOrders = $this->productModel->hasOrderHistory($id);

        if ($hasOrders) {
            // Không xóa cứng để tránh phá vỡ lịch sử đối soát đơn hàng -> Chuyển sang inactive
            $this->productModel->updateStatus($id, 'inactive');
            return [
                'success'        => true,
                'is_deactivated' => true,
                'message'        => "Sản phẩm [{$existing['name']}] đã có lịch sử trong các đơn hàng đã bán. Hệ thống đã tự động chuyển sản phẩm sang trạng thái 'Tạm ẩn' (Inactive) thay vì xóa vĩnh viễn để bảo tồn dữ liệu kế toán và đối soát đơn hàng."
            ];
        }

        // Nếu chưa từng có đơn hàng, xóa ảnh đại diện cục bộ và xóa cứng an toàn
        $this->fileUploader->deleteFile($existing['thumbnail']);
        $this->productImageModel->deleteByProductId($id);
        $this->productModel->delete($id);

        return [
            'success'        => true,
            'is_deactivated' => false,
            'message'        => "Đã xóa vĩnh viễn sản phẩm [{$existing['name']}] thành công khỏi hệ thống."
        ];
    }

    /**
     * Đổi nhanh trạng thái sản phẩm (active <-> inactive)
     */
    public function toggleStatus(int $id): array
    {
        $existing = $this->productModel->findById($id);
        if (!$existing) {
            return ['success' => false, 'error' => 'Sản phẩm không tồn tại.'];
        }

        $newStatus = $existing['status'] === 'active' ? 'inactive' : 'active';
        $this->productModel->updateStatus($id, $newStatus);

        return ['success' => true, 'status' => $newStatus];
    }
}
