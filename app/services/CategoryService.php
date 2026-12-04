<?php

namespace App\Services;

use App\Models\Category;

/**
 * Service CategoryService - Nghiệp vụ quản lý Danh mục sản phẩm
 */
class CategoryService
{
    protected Category $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new Category();
    }

    /**
     * Xác thực dữ liệu danh mục
     */
    public function validate(array $data, ?int $id = null): array
    {
        $errors = [];

        $name = trim($data['name'] ?? '');
        if ($name === '') {
            $errors['name'] = 'Vui lòng nhập tên danh mục.';
        } elseif (mb_strlen($name) < 2) {
            $errors['name'] = 'Tên danh mục phải có tối thiểu 2 ký tự.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Tên danh mục không được vượt quá 100 ký tự.';
        } elseif ($this->categoryModel->nameExists($name, $id)) {
            $errors['name'] = 'Tên danh mục này đã tồn tại trong hệ thống. Vui lòng chọn tên khác.';
        }

        if (isset($data['display_order']) && (!is_numeric($data['display_order']) || (int)$data['display_order'] < 0)) {
            $errors['display_order'] = 'Thứ tự hiển thị phải là số nguyên không âm (>= 0).';
        }

        return $errors;
    }

    /**
     * Sinh Slug duy nhất cho danh mục
     */
    public function generateUniqueSlug(string $name, ?int $id = null): string
    {
        $baseSlug = slugify($name);
        if ($baseSlug === '') {
            $baseSlug = 'danh-muc-' . time();
        }

        $slug = $baseSlug;
        $counter = 1;

        while ($this->categoryModel->findBySlug($slug, $id) !== null) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Thêm mới danh mục
     */
    public function create(array $data): array
    {
        $errors = $this->validate($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors, 'id' => null];
        }

        $slug = !empty($data['slug']) ? slugify($data['slug']) : '';
        if ($slug === '' || $this->categoryModel->findBySlug($slug) !== null) {
            $slug = $this->generateUniqueSlug($data['name']);
        }

        $categoryId = $this->categoryModel->create([
            'name'          => $data['name'],
            'slug'          => $slug,
            'description'   => $data['description'] ?? null,
            'image'         => $data['image'] ?? null,
            'display_order' => (int) ($data['display_order'] ?? 0),
            'status'        => $data['status'] ?? 'active'
        ]);

        return [
            'success' => true,
            'id'      => $categoryId,
            'errors'  => []
        ];
    }

    /**
     * Cập nhật danh mục
     */
    public function update(int $id, array $data): array
    {
        $existing = $this->categoryModel->findById($id);
        if (!$existing) {
            return ['success' => false, 'errors' => ['general' => 'Danh mục không tồn tại hoặc đã bị xóa.'], 'id' => $id];
        }

        $errors = $this->validate($data, $id);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors, 'id' => $id];
        }

        $slug = !empty($data['slug']) ? slugify($data['slug']) : '';
        if ($slug === '' || $this->categoryModel->findBySlug($slug, $id) !== null) {
            $slug = $this->generateUniqueSlug($data['name'], $id);
        }

        $this->categoryModel->update($id, [
            'name'          => $data['name'],
            'slug'          => $slug,
            'description'   => $data['description'] ?? null,
            'image'         => $data['image'] ?? null,
            'display_order' => (int) ($data['display_order'] ?? 0),
            'status'        => $data['status'] ?? 'active'
        ]);

        return [
            'success' => true,
            'errors'  => [],
            'id'      => $id
        ];
    }

    /**
     * Xóa danh mục an toàn (Bảo vệ tính toàn vẹn khóa ngoại dữ liệu)
     */
    public function delete(int $id): array
    {
        $existing = $this->categoryModel->findById($id);
        if (!$existing) {
            return ['success' => false, 'error' => 'Danh mục không tồn tại hoặc đã bị xóa trước đó.'];
        }

        // Kiểm tra số lượng sản phẩm liên kết
        $productCount = $this->categoryModel->getProductCount($id);
        if ($productCount > 0) {
            return [
                'success' => false,
                'error'   => "Không thể xóa danh mục [{$existing['name']}] vì đang có {$productCount} sản phẩm liên kết. Để bảo toàn dữ liệu, quý khách vui lòng chuyển trạng thái danh mục sang 'Tạm ẩn' (Inactive) hoặc chuyển các sản phẩm sang danh mục khác trước khi xóa."
            ];
        }

        $this->categoryModel->delete($id);
        return ['success' => true, 'error' => null];
    }

    /**
     * Đổi nhanh trạng thái danh mục (active <-> inactive)
     */
    public function toggleStatus(int $id): array
    {
        $existing = $this->categoryModel->findById($id);
        if (!$existing) {
            return ['success' => false, 'error' => 'Danh mục không tồn tại.'];
        }

        $newStatus = $existing['status'] === 'active' ? 'inactive' : 'active';
        $this->categoryModel->updateStatus($id, $newStatus);

        return ['success' => true, 'status' => $newStatus];
    }
}
