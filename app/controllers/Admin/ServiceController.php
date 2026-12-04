<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\RoleMiddleware;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Services\SpaService;

/**
 * Controller ServiceController (Admin) - Quản lý Dịch vụ Spa trị liệu
 * Bảo vệ đa tầng bằng AuthMiddleware & RoleMiddleware('admin')
 */
class ServiceController extends Controller
{
    protected Service $serviceModel;
    protected ServiceCategory $categoryModel;
    protected SpaService $spaService;

    public function __construct()
    {
        parent::__construct();
        $this->serviceModel = new Service();
        $this->categoryModel = new ServiceCategory();
        $this->spaService = new SpaService();

        // Kiểm tra phân quyền Admin
        $authMiddleware = new AuthMiddleware();
        $authMiddleware->handle();

        $roleMiddleware = new RoleMiddleware('admin');
        $roleMiddleware->handle();
    }

    /**
     * Danh sách dịch vụ Spa (Kèm bộ lọc, tìm kiếm, phân trang và sắp xếp)
     * Tuyến đường: [GET] /admin/services
     */
    public function index(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;

        $filters = [
            'search'      => trim($_GET['search'] ?? ''),
            'category_id' => trim($_GET['category_id'] ?? ''),
            'status'      => trim($_GET['status'] ?? ''),
            'sort'        => trim($_GET['sort'] ?? 'id-desc')
        ];

        $services = $this->serviceModel->getPaginated($page, $perPage, $filters);
        $total = $this->serviceModel->getTotalCount($filters);
        $totalPages = (int) ceil($total / $perPage);
        $categories = $this->categoryModel->getAllWithServiceCount();

        $this->render('admin/services/index', [
            'services'   => $services,
            'categories' => $categories,
            'filters'    => $filters,
            'page'       => $page,
            'perPage'    => $perPage,
            'total'      => $total,
            'totalPages' => max(1, $totalPages),
            'pageTitle'  => 'Quản Lý Dịch Vụ Spa — ' . config('app.name', 'TranLoc SPA') . ' Admin'
        ], 'admin');
    }

    /**
     * Biểu mẫu thêm dịch vụ mới
     * Tuyến đường: [GET] /admin/services/create
     */
    public function create(): void
    {
        $categories = $this->categoryModel->getAllWithServiceCount(true);
        $nextCode = $this->spaService->generateServiceCode();

        $this->render('admin/services/create', [
            'categories' => $categories,
            'nextCode'   => $nextCode,
            'old'        => ['service_code' => $nextCode, 'duration_minutes' => 60, 'status' => 'active'],
            'errors'     => [],
            'pageTitle'  => 'Thêm Dịch Vụ Mới — ' . config('app.name', 'TranLoc SPA') . ' Admin'
        ], 'admin');
    }

    /**
     * Xử lý lưu dịch vụ mới (POST)
     * Tuyến đường: [POST] /admin/services/store
     */
    public function store(): void
    {
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            flash_set('error', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc đã hết hạn.');
            redirect('admin/services/create');
            return;
        }

        $file = $_FILES['thumbnail_file'] ?? null;
        $result = $this->spaService->create($_POST, $file);

        if (!$result['success']) {
            $categories = $this->categoryModel->getAllWithServiceCount(true);
            $this->render('admin/services/create', [
                'categories' => $categories,
                'nextCode'   => $_POST['service_code'] ?? $this->spaService->generateServiceCode(),
                'old'        => $_POST,
                'errors'     => $result['errors'],
                'pageTitle'  => 'Thêm Dịch Vụ Mới — ' . config('app.name', 'TranLoc SPA') . ' Admin'
            ], 'admin');
            return;
        }

        flash_set('success', 'Đã tạo mới dịch vụ Spa thành công!');
        redirect('admin/services');
    }

    /**
     * Xem chi tiết dịch vụ Spa
     * Tuyến đường: [GET] /admin/services/detail/{id}
     */
    public function detail(int $id): void
    {
        $service = $this->serviceModel->findById($id);
        if (!$service) {
            flash_set('error', 'Dịch vụ Spa không tồn tại.');
            redirect('admin/services');
            return;
        }

        $hasBookingHistory = $this->serviceModel->hasBookingHistory($id);

        $this->render('admin/services/show', [
            'service'           => $service,
            'hasBookingHistory' => $hasBookingHistory,
            'pageTitle'         => "Chi Tiết Dịch Vụ: {$service['name']} — " . config('app.name', 'TranLoc SPA') . ' Admin'
        ], 'admin');
    }

    /**
     * Biểu mẫu chỉnh sửa dịch vụ
     * Tuyến đường: [GET] /admin/services/edit/{id}
     */
    public function edit(int $id): void
    {
        $service = $this->serviceModel->findById($id);
        if (!$service) {
            flash_set('error', 'Dịch vụ Spa không tồn tại.');
            redirect('admin/services');
            return;
        }

        $categories = $this->categoryModel->getAllWithServiceCount();

        // Chuyển đổi mảng steps thành văn bản nếu có
        $stepsRaw = '';
        if (!empty($service['steps'])) {
            $stepsArr = is_string($service['steps']) ? json_decode($service['steps'], true) : $service['steps'];
            if (is_array($stepsArr)) {
                $lines = [];
                foreach ($stepsArr as $st) {
                    $lines[] = "Bước {$st['step']}: {$st['title']} | {$st['desc']}";
                }
                $stepsRaw = implode("\n", $lines);
            }
        }
        $service['steps_raw'] = $stepsRaw;

        $this->render('admin/services/edit', [
            'service'    => $service,
            'categories' => $categories,
            'old'        => $service,
            'errors'     => [],
            'pageTitle'  => "Chỉnh Sửa Dịch Vụ: {$service['name']} — " . config('app.name', 'TranLoc SPA') . ' Admin'
        ], 'admin');
    }

    /**
     * Xử lý cập nhật dịch vụ (POST)
     * Tuyến đường: [POST] /admin/services/update/{id}
     */
    public function update(int $id): void
    {
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            flash_set('error', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc đã hết hạn.');
            redirect("admin/services/edit/{$id}");
            return;
        }

        $file = $_FILES['thumbnail_file'] ?? null;
        $result = $this->spaService->update($id, $_POST, $file);

        if (!$result['success']) {
            $service = $this->serviceModel->findById($id);
            $categories = $this->categoryModel->getAllWithServiceCount();
            $this->render('admin/services/edit', [
                'service'    => $service,
                'categories' => $categories,
                'old'        => array_merge($service ?? [], $_POST),
                'errors'     => $result['errors'],
                'pageTitle'  => "Chỉnh Sửa Dịch Vụ — " . config('app.name', 'TranLoc SPA') . ' Admin'
            ], 'admin');
            return;
        }

        flash_set('success', 'Đã cập nhật dịch vụ Spa thành công!');
        redirect('admin/services');
    }

    /**
     * Bật/tắt trạng thái hoạt động của dịch vụ (POST)
     * Tuyến đường: [POST] /admin/services/toggle-status/{id}
     */
    public function toggleStatus(int $id): void
    {
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            flash_set('error', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc đã hết hạn.');
            redirect('admin/services');
            return;
        }

        $result = $this->spaService->toggleStatus($id);

        if ($result['success']) {
            flash_set('success', $result['message']);
        } else {
            flash_set('error', $result['message']);
        }

        redirect('admin/services');
    }

    /**
     * Xóa dịch vụ Spa (POST - Kèm kiểm tra Safe-Delete)
     * Tuyến đường: [POST] /admin/services/delete/{id}
     */
    public function delete(int $id): void
    {
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            flash_set('error', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc đã hết hạn.');
            redirect('admin/services');
            return;
        }

        $result = $this->spaService->delete($id);

        if ($result['success']) {
            if ($result['is_soft_deactivated']) {
                flash_set('warning', $result['message']);
            } else {
                flash_set('success', $result['message']);
            }
        } else {
            flash_set('error', $result['message']);
        }

        redirect('admin/services');
    }
}
