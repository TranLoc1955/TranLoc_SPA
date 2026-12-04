<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\RoleMiddleware;
use App\Models\ServiceCategory;
use App\Services\ServiceCategoryService;

/**
 * Controller ServiceCategoryController (Admin) - Quản lý Danh mục Dịch vụ Spa
 * Bảo vệ đa tầng bằng AuthMiddleware & RoleMiddleware('admin')
 */
class ServiceCategoryController extends Controller
{
    protected ServiceCategory $categoryModel;
    protected ServiceCategoryService $categoryService;

    public function __construct()
    {
        parent::__construct();
        $this->categoryModel = new ServiceCategory();
        $this->categoryService = new ServiceCategoryService();

        // Kiểm tra đăng nhập và quyền Admin
        $authMiddleware = new AuthMiddleware();
        $authMiddleware->handle();

        $roleMiddleware = new RoleMiddleware('admin');
        $roleMiddleware->handle();
    }

    /**
     * Danh sách danh mục dịch vụ
     * Tuyến đường: [GET] /admin/service-categories
     */
    public function index(): void
    {
        $search = trim($_GET['search'] ?? '');
        $categories = $this->categoryModel->getAllWithServiceCount(false, $search ?: null);

        $this->render('admin/service_categories/index', [
            'categories' => $categories,
            'search'     => $search,
            'pageTitle'  => 'Danh Mục Dịch Vụ Spa — ' . config('app.name', 'TranLoc SPA') . ' Admin'
        ], 'admin');
    }

    /**
     * Hiển thị biểu mẫu thêm danh mục dịch vụ
     * Tuyến đường: [GET] /admin/service-categories/create
     */
    public function create(): void
    {
        $this->render('admin/service_categories/create', [
            'pageTitle' => 'Thêm Danh Mục Dịch Vụ Mới — ' . config('app.name', 'TranLoc SPA') . ' Admin',
            'old'       => [],
            'errors'    => []
        ], 'admin');
    }

    /**
     * Xử lý lưu danh mục dịch vụ mới (POST)
     * Tuyến đường: [POST] /admin/service-categories/store
     */
    public function store(): void
    {
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            flash_set('error', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc đã hết hạn.');
            redirect('admin/service-categories/create');
            return;
        }

        $file = $_FILES['image'] ?? null;
        $result = $this->categoryService->create($_POST, $file);

        if (!$result['success']) {
            $this->render('admin/service_categories/create', [
                'pageTitle' => 'Thêm Danh Mục Dịch Vụ Mới — ' . config('app.name', 'TranLoc SPA') . ' Admin',
                'old'       => $_POST,
                'errors'    => $result['errors']
            ], 'admin');
            return;
        }

        flash_set('success', 'Đã thêm mới danh mục dịch vụ thành công!');
        redirect('admin/service-categories');
    }

    /**
     * Hiển thị biểu mẫu chỉnh sửa danh mục dịch vụ
     * Tuyến đường: [GET] /admin/service-categories/edit/{id}
     */
    public function edit(int $id): void
    {
        $category = $this->categoryModel->findById($id);
        if (!$category) {
            flash_set('error', 'Danh mục dịch vụ không tồn tại.');
            redirect('admin/service-categories');
            return;
        }

        $this->render('admin/service_categories/edit', [
            'pageTitle' => "Chỉnh Sửa Danh Mục: {$category['name']} — " . config('app.name', 'TranLoc SPA') . ' Admin',
            'category'  => $category,
            'old'       => $category,
            'errors'    => []
        ], 'admin');
    }

    /**
     * Xử lý cập nhật danh mục dịch vụ (POST)
     * Tuyến đường: [POST] /admin/service-categories/update/{id}
     */
    public function update(int $id): void
    {
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            flash_set('error', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc đã hết hạn.');
            redirect("admin/service-categories/edit/{$id}");
            return;
        }

        $file = $_FILES['image'] ?? null;
        $result = $this->categoryService->update($id, $_POST, $file);

        if (!$result['success']) {
            $category = $this->categoryModel->findById($id);
            $this->render('admin/service_categories/edit', [
                'pageTitle' => "Chỉnh Sửa Danh Mục — " . config('app.name', 'TranLoc SPA') . ' Admin',
                'category'  => $category,
                'old'       => array_merge($category ?? [], $_POST),
                'errors'    => $result['errors']
            ], 'admin');
            return;
        }

        flash_set('success', 'Đã cập nhật danh mục dịch vụ thành công!');
        redirect('admin/service-categories');
    }

    /**
     * Bật/tắt trạng thái hiển thị của danh mục (POST)
     * Tuyến đường: [POST] /admin/service-categories/toggle-status/{id}
     */
    public function toggleStatus(int $id): void
    {
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            flash_set('error', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc đã hết hạn.');
            redirect('admin/service-categories');
            return;
        }

        $result = $this->categoryService->toggleStatus($id);

        if ($result['success']) {
            flash_set('success', $result['message']);
        } else {
            flash_set('error', $result['message']);
        }

        redirect('admin/service-categories');
    }

    /**
     * Xóa danh mục dịch vụ (POST)
     * Tuyến đường: [POST] /admin/service-categories/delete/{id}
     */
    public function delete(int $id): void
    {
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            flash_set('error', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc đã hết hạn.');
            redirect('admin/service-categories');
            return;
        }

        $result = $this->categoryService->delete($id);

        if ($result['success']) {
            flash_set('success', $result['message']);
        } else {
            flash_set('error', $result['message']);
        }

        redirect('admin/service-categories');
    }
}
