<?php

namespace App\Services;

use App\Models\Service;
use App\Models\ServiceCategory;

/**
 * Service SpaService - Nghiệp vụ quản lý Dịch vụ Spa trị liệu
 * Xử lý kiểm tra dữ liệu, upload ảnh, bảo vệ snapshot lịch hẹn cũ (Safe-Delete)
 */
class SpaService
{
    protected Service $serviceModel;
    protected ServiceCategory $categoryModel;
    protected FileUploader $fileUploader;

    public function __construct()
    {
        $this->serviceModel = new Service();
        $this->categoryModel = new ServiceCategory();
        $this->fileUploader = new FileUploader('services', 5);
    }

    /**
     * Xác thực dữ liệu đầu vào dịch vụ
     */
    public function validate(array $data, ?int $id = null): array
    {
        $errors = [];

        // 1. Tên dịch vụ
        $name = trim($data['name'] ?? '');
        if ($name === '') {
            $errors['name'] = 'Vui lòng nhập tên dịch vụ.';
        } elseif (mb_strlen($name) < 2) {
            $errors['name'] = 'Tên dịch vụ phải có tối thiểu 2 ký tự.';
        } elseif (mb_strlen($name) > 200) {
            $errors['name'] = 'Tên dịch vụ không được vượt quá 200 ký tự.';
        }

        // 2. Danh mục dịch vụ
        $categoryId = (int) ($data['category_id'] ?? 0);
        if ($categoryId <= 0) {
            $errors['category_id'] = 'Vui lòng chọn danh mục cho dịch vụ.';
        } elseif (!$this->categoryModel->findById($categoryId)) {
            $errors['category_id'] = 'Danh mục dịch vụ được chọn không tồn tại trong hệ thống.';
        }

        // 3. Mã dịch vụ
        $code = trim($data['service_code'] ?? '');
        if ($code !== '') {
            if (strlen($code) > 30) {
                $errors['service_code'] = 'Mã dịch vụ không được vượt quá 30 ký tự.';
            } elseif ($this->serviceModel->codeExists($code, $id)) {
                $errors['service_code'] = "Mã dịch vụ [{$code}] đã tồn tại trong hệ thống. Vui lòng chọn mã khác.";
            }
        }

        // 4. Giá dịch vụ
        if (!isset($data['price']) || $data['price'] === '') {
            $errors['price'] = 'Vui lòng nhập giá dịch vụ.';
        } elseif (!is_numeric($data['price'])) {
            $errors['price'] = 'Giá dịch vụ phải là một số hợp lệ.';
        } elseif ((float) $data['price'] <= 0) {
            $errors['price'] = 'Giá dịch vụ phải lớn hơn 0 (> 0).';
        }

        // 5. Thời lượng thực hiện
        if (!isset($data['duration_minutes']) || $data['duration_minutes'] === '') {
            $errors['duration_minutes'] = 'Vui lòng nhập thời lượng thực hiện liệu trình.';
        } elseif (!is_numeric($data['duration_minutes'])) {
            $errors['duration_minutes'] = 'Thời lượng dịch vụ phải là số nguyên hợp lệ.';
        } elseif ((int) $data['duration_minutes'] <= 0) {
            $errors['duration_minutes'] = 'Thời lượng dịch vụ phải lớn hơn 0 (> 0 phút).';
        }

        // 6. Hình ảnh đại diện
        $thumbnail = trim($data['thumbnail'] ?? '');
        if ($thumbnail === '' && empty($data['has_file'])) {
            $errors['thumbnail'] = 'Vui lòng tải lên hoặc cung cấp đường dẫn hình ảnh đại diện cho dịch vụ.';
        }

        return $errors;
    }

    /**
     * Tự động sinh mã dịch vụ tiếp theo nếu để trống (Ví dụ: SRV-009)
     */
    public function generateServiceCode(): string
    {
        $all = $this->serviceModel->getPaginated(1, 100, ['sort' => 'id-desc']);
        $maxNum = 0;
        foreach ($all as $srv) {
            if (preg_match('/SRV-(\d+)/i', $srv['service_code'], $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNum) $maxNum = $num;
            }
        }
        $next = $maxNum + 1;
        return sprintf('SRV-%03d', $next);
    }

    /**
     * Sinh Slug duy nhất cho dịch vụ
     */
    public function generateUniqueSlug(string $name, ?int $id = null): string
    {
        $baseSlug = slugify($name);
        if ($baseSlug === '') {
            $baseSlug = 'dich-vu-' . time();
        }

        $slug = $baseSlug;
        $counter = 1;

        while ($this->serviceModel->findBySlug($slug, $id) !== null) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Thêm mới dịch vụ
     */
    public function create(array $data, ?array $file = null): array
    {
        $data['has_file'] = (!empty($file) && isset($file['error']) && $file['error'] === UPLOAD_ERR_OK);

        $errors = $this->validate($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors, 'id' => null];
        }

        // Tự động sinh mã dịch vụ nếu không nhập
        $code = trim($data['service_code'] ?? '');
        if ($code === '') {
            $code = $this->generateServiceCode();
        }

        // Tự động sinh Slug
        $slug = !empty($data['slug']) ? slugify($data['slug']) : '';
        if ($slug === '' || $this->serviceModel->findBySlug($slug) !== null) {
            $slug = $this->generateUniqueSlug($data['name']);
        }

        // Xử lý upload ảnh
        $thumbnailPath = trim($data['thumbnail'] ?? '');
        if ($data['has_file']) {
            $uploadRes = $this->fileUploader->upload($file);
            if (!$uploadRes['success']) {
                return ['success' => false, 'errors' => ['thumbnail' => $uploadRes['message']], 'id' => null];
            }
            $thumbnailPath = $uploadRes['path'];
        }

        // Xử lý liệu trình các bước (Steps)
        $steps = null;
        if (!empty($data['steps_raw'])) {
            $steps = $this->parseStepsInput($data['steps_raw']);
        }

        $serviceId = $this->serviceModel->create([
            'category_id'       => (int) $data['category_id'],
            'service_code'      => $code,
            'name'              => $data['name'],
            'slug'              => $slug,
            'duration_minutes'  => (int) $data['duration_minutes'],
            'price'             => (float) $data['price'],
            'thumbnail'         => $thumbnailPath,
            'description'       => $data['description'] ?? null,
            'steps'             => $steps,
            'benefits'          => $data['benefits'] ?? null,
            'contraindications' => $data['contraindications'] ?? null,
            'is_featured'       => !empty($data['is_featured']),
            'status'            => $data['status'] ?? 'active'
        ]);

        return [
            'success' => true,
            'id'      => $serviceId,
            'errors'  => []
        ];
    }

    /**
     * Cập nhật thông tin dịch vụ
     */
    public function update(int $id, array $data, ?array $file = null): array
    {
        $service = $this->serviceModel->findById($id);
        if (!$service) {
            return ['success' => false, 'errors' => ['general' => 'Dịch vụ Spa không tồn tại.']];
        }

        $hasFile = (!empty($file) && isset($file['error']) && $file['error'] === UPLOAD_ERR_OK);
        $data['has_file'] = $hasFile || !empty($service['thumbnail']);

        $errors = $this->validate($data, $id);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $code = trim($data['service_code'] ?? '');
        if ($code === '') {
            $code = $service['service_code'];
        }

        $slug = !empty($data['slug']) ? slugify($data['slug']) : '';
        if ($slug === '' || $this->serviceModel->findBySlug($slug, $id) !== null) {
            $slug = $this->generateUniqueSlug($data['name'], $id);
        }

        // Bảo toàn ảnh cũ nếu không chọn ảnh mới
        $thumbnailPath = $service['thumbnail'];
        if (!empty($data['thumbnail'])) {
            $thumbnailPath = trim($data['thumbnail']);
        }

        if ($hasFile) {
            $uploadRes = $this->fileUploader->upload($file);
            if (!$uploadRes['success']) {
                return ['success' => false, 'errors' => ['thumbnail' => $uploadRes['message']]];
            }
            $thumbnailPath = $uploadRes['path'];
        }

        // Xử lý liệu trình các bước
        $steps = $service['steps'];
        if (isset($data['steps_raw'])) {
            $steps = $this->parseStepsInput($data['steps_raw']);
        }

        $ok = $this->serviceModel->update($id, [
            'category_id'       => (int) $data['category_id'],
            'service_code'      => $code,
            'name'              => $data['name'],
            'slug'              => $slug,
            'duration_minutes'  => (int) $data['duration_minutes'],
            'price'             => (float) $data['price'],
            'thumbnail'         => $thumbnailPath,
            'description'       => $data['description'] ?? null,
            'steps'             => $steps,
            'benefits'          => $data['benefits'] ?? null,
            'contraindications' => $data['contraindications'] ?? null,
            'is_featured'       => !empty($data['is_featured']),
            'status'            => $data['status'] ?? 'active'
        ]);

        return [
            'success' => $ok,
            'errors'  => $ok ? [] : ['general' => 'Không thể cập nhật dịch vụ.']
        ];
    }

    /**
     * Bật/tắt trạng thái hoạt động (active/inactive)
     */
    public function toggleStatus(int $id): array
    {
        $service = $this->serviceModel->findById($id);
        if (!$service) {
            return ['success' => false, 'message' => 'Dịch vụ không tồn tại.'];
        }

        $newStatus = ($service['status'] === 'active') ? 'inactive' : 'active';
        $this->serviceModel->updateStatus($id, $newStatus);

        return [
            'success'    => true,
            'new_status' => $newStatus,
            'message'    => "Đã chuyển trạng thái dịch vụ sang [" . ($newStatus === 'active' ? 'Đang hoạt động' : 'Tạm ngưng phục vụ') . "]."
        ];
    }

    /**
     * Xóa dịch vụ với cơ chế Bảo toàn lịch sử (Safe-Delete Check)
     * Nếu dịch vụ đã từng được đặt lịch trong appointment_services -> Tự động chuyển inactive thay vì xóa cứng
     */
    public function delete(int $id): array
    {
        $service = $this->serviceModel->findById($id);
        if (!$service) {
            return ['success' => false, 'message' => 'Dịch vụ không tồn tại.'];
        }

        // Kiểm tra xem dịch vụ đã có trong lịch sử đặt hẹn chưa
        if ($this->serviceModel->hasBookingHistory($id)) {
            // Không xóa cứng, tự động chuyển sang inactive
            $this->serviceModel->updateStatus($id, 'inactive');
            return [
                'success'               => true,
                'is_soft_deactivated'   => true,
                'message'               => "Dịch vụ [{$service['name']}] đã có lịch sử đặt hẹn của khách hàng trong hệ thống nên không thể xóa cứng. Để bảo toàn lịch sử kế toán và snapshot dịch vụ, hệ thống đã tự động chuyển trạng thái sang 'Tạm ngưng phục vụ' (Inactive)."
            ];
        }

        // Nếu chưa có lịch hẹn, cho phép xóa vĩnh viễn
        $this->serviceModel->delete($id);

        return [
            'success'             => true,
            'is_soft_deactivated' => false,
            'message'             => "Đã xóa vĩnh viễn dịch vụ [{$service['name']}] thành công khỏi hệ thống."
        ];
    }

    /**
     * Phân tích chuỗi văn bản liệu trình các bước thành cấu trúc JSON array
     * Hỗ trợ định dạng:
     * Bước 1: Tiêu đề | Mô tả
     * Bước 2: Tiêu đề | Mô tả
     */
    protected function parseStepsInput(string $raw): array
    {
        $lines = explode("\n", str_replace("\r", "", trim($raw)));
        $steps = [];
        $stepIndex = 1;

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') continue;

            $parts = explode('|', $line, 2);
            $title = trim($parts[0]);
            $desc = isset($parts[1]) ? trim($parts[1]) : '';

            // Bỏ tiền tố "Bước X:" nếu người dùng gõ
            $title = preg_replace('/^(Bước\s*\d+\s*:\s*)/iu', '', $title);

            $steps[] = [
                'step'  => $stepIndex,
                'title' => $title,
                'desc'  => $desc
            ];
            $stepIndex++;
        }

        return $steps;
    }
}
