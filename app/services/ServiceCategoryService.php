<?php

namespace App\Services;

use App\Models\ServiceCategory;

/**
 * Service ServiceCategoryService - Nghiệp vụ quản lý Danh mục Dịch vụ Spa
 */
class ServiceCategoryService
{
    protected ServiceCategory $categoryModel;
    protected FileUploader $fileUploader;

    public function __construct()
    {
        $this->categoryModel = new ServiceCategory();
        $this->fileUploader = new FileUploader('service_categories', 5);
    }

    /**
     * Xác thực dữ liệu danh mục dịch vụ
     */
    public function validate(array $data, ?int $id = null): array
    {
        $errors = [];

        $name = trim($data['name'] ?? '');
        if ($name === '') {
            $errors['name'] = 'Vui lòng nhập tên danh mục dịch vụ.';
        } elseif (mb_strlen($name) < 2) {
            $errors['name'] = 'Tên danh mục phải có tối thiểu 2 ký tự.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Tên danh mục không được vượt quá 100 ký tự.';
        } elseif ($this->categoryModel->nameExists($name, $id)) {
            $errors['name'] = 'Tên danh mục dịch vụ này đã tồn tại trong hệ thống. Vui lòng chọn tên khác.';
        }

        if (isset($data['display_order']) && $data['display_order'] !== '') {
            if (!is_numeric($data['display_order']) || (int)$data['display_order'] < 0) {
                $errors['display_order'] = 'Thứ tự hiển thị phải là số nguyên không âm (>= 0).';
            }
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
            $baseSlug = 'danh-muc-dich-vu-' . time();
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
     * Thêm mới danh mục dịch vụ
     */
    public function create(array $data, ?array $file = null): array
    {
        $errors = $this->validate($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors, 'id' => null];
        }

        $slug = !empty($data['slug']) ? slugify($data['slug']) : '';
        if ($slug === '' || $this->categoryModel->findBySlug($slug) !== null) {
            $slug = $this->generateUniqueSlug($data['name']);
        }

        // Xử lý upload ảnh nếu có
        $imagePath = trim($data['image_url'] ?? '');
        if (!empty($file) && isset($file['error']) && $file['error'] === UPLOAD_ERR_OK) {
            $uploadRes = $this->fileUploader->upload($file);
            if (!$uploadRes['success']) {
                return ['success' => false, 'errors' => ['image' => $uploadRes['message']], 'id' => null];
            }
            $imagePath = $uploadRes['path'];
        }

        $categoryId = $this->categoryModel->create([
            'name'          => $data['name'],
            'slug'          => $slug,
            'description'   => $data['description'] ?? null,
            'image'         => $imagePath ?: null,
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
     * Cập nhật thông tin danh mục dịch vụ
     */
    public function update(int $id, array $data, ?array $file = null): array
    {
        $category = $this->categoryModel->findById($id);
        if (!$category) {
            return ['success' => false, 'errors' => ['general' => 'Danh mục dịch vụ không tồn tại.']];
        }

        $errors = $this->validate($data, $id);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $slug = !empty($data['slug']) ? slugify($data['slug']) : '';
        if ($slug === '' || $this->categoryModel->findBySlug($slug, $id) !== null) {
            $slug = $this->generateUniqueSlug($data['name'], $id);
        }

        // Bảo toàn ảnh cũ nếu không chọn ảnh mới
        $imagePath = $category['image'];
        if (!empty($data['image_url'])) {
            $imagePath = trim($data['image_url']);
        }

        if (!empty($file) && isset($file['error']) && $file['error'] === UPLOAD_ERR_OK) {
            $uploadRes = $this->fileUploader->upload($file);
            if (!$uploadRes['success']) {
                return ['success' => false, 'errors' => ['image' => $uploadRes['message']]];
            }
            $imagePath = $uploadRes['path'];
        }

        $ok = $this->categoryModel->update($id, [
            'name'          => $data['name'],
            'slug'          => $slug,
            'description'   => $data['description'] ?? null,
            'image'         => $imagePath,
            'display_order' => (int) ($data['display_order'] ?? 0),
            'status'        => $data['status'] ?? 'active'
        ]);

        return [
            'success' => $ok,
            'errors'  => $ok ? [] : ['general' => 'Không thể cập nhật danh mục.']
        ];
    }

    /**
     * Chuyển đổi trạng thái hiển thị (Active/Inactive)
     */
    public function toggleStatus(int $id): array
    {
        $category = $this->categoryModel->findById($id);
        if (!$category) {
            return ['success' => false, 'message' => 'Danh mục không tồn tại.'];
        }

        $newStatus = ($category['status'] === 'active') ? 'inactive' : 'active';
        $this->categoryModel->updateStatus($id, $newStatus);

        return [
            'success'    => true,
            'new_status' => $newStatus,
            'message'    => "Đã chuyển trạng thái danh mục sang [" . ($newStatus === 'active' ? 'Đang hoạt động' : 'Tạm ẩn') . "]."
        ];
    }

    /**
     * Xóa danh mục dịch vụ có kiểm tra an toàn (Safe-Delete Check)
     */
    public function delete(int $id): array
    {
        $category = $this->categoryModel->findById($id);
        if (!$category) {
            return ['success' => false, 'message' => 'Danh mục không tồn tại.'];
        }

        $serviceCount = $this->categoryModel->getServiceCount($id);
        if ($serviceCount > 0) {
            return [
                'success' => false,
                'message' => "Không thể xóa danh mục [{$category['name']}] vì đang có {$serviceCount} dịch vụ liên kết. Để bảo toàn dữ liệu, quý khách vui lòng chuyển trạng thái danh mục sang 'Tạm ẩn' (Inactive) hoặc chuyển các dịch vụ sang danh mục khác trước khi xóa."
            ];
        }

        $this->categoryModel->delete($id);

        return [
            'success' => true,
            'message' => "Đã xóa vĩnh viễn danh mục [{$category['name']}] thành công."
        ];
    }
}
