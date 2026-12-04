<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Category;
use App\Services\CategoryService;

/**
 * Controller CategoryController - Quản lý Danh mục sản phẩm phía Admin
 */
class CategoryController extends Controller
{
    protected Category $categoryModel;
    protected CategoryService $categoryService;

    public function __construct()
    {
        $this->categoryModel = new Category();
        $this->categoryService = new CategoryService();
    }

    /**
     * Danh sách danh mục sản phẩm
     */
    public function index(): void
    {
        $categories = $this->categoryModel->getAllWithProductCount();

        $this->render('admin/categories/index', [
            'pageTitle'  => 'Quản Lý Danh Mục Sản Phẩm — ' . config('app.name', 'TranLoc SPA'),
            'categories' => $categories
        ], 'admin');
    }

    /**
     * Form thêm danh mục mới
     */
    public function create(): void
    {
        $this->render('admin/categories/create', [
            'pageTitle' => 'Thêm Danh Mục Sản Phẩm Mới — ' . config('app.name', 'TranLoc SPA'),
            'errors'    => [],
            'old'       => [
                'name'          => '',
                'description'   => '',
                'display_order' => 0,
                'status'        => 'active'
            ]
        ], 'admin');
    }

    /**
     * Lưu danh mục mới (POST)
     */
    public function store(): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect('admin/categories');
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            flash('warning', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc đã hết hạn.');
            $this->redirect('admin/categories');
            return;
        }

        $data = [
            'name'          => (string) $this->input('name', ''),
            'description'   => (string) $this->input('description', ''),
            'display_order' => (int) $this->input('display_order', 0),
            'status'        => (string) $this->input('status', 'active')
        ];

        $result = $this->categoryService->create($data);

        if (!$result['success']) {
            $this->render('admin/categories/create', [
                'pageTitle' => 'Thêm Danh Mục Sản Phẩm Mới — ' . config('app.name', 'TranLoc SPA'),
                'errors'    => $result['errors'],
                'old'       => $data
            ], 'admin');
            return;
        }

        flash('success', "Thêm danh mục [{$data['name']}] thành công!");
        $this->redirect('admin/categories');
    }

    /**
     * Form chỉnh sửa danh mục
     */
    public function edit(int $id): void
    {
        $category = $this->categoryModel->findById($id);
        if (!$category) {
            flash('warning', 'Không tìm thấy danh mục yêu cầu.');
            $this->redirect('admin/categories');
            return;
        }

        $this->render('admin/categories/edit', [
            'pageTitle' => "Chỉnh Sửa Danh Mục: {$category['name']} — " . config('app.name', 'TranLoc SPA'),
            'category'  => $category,
            'errors'    => [],
            'old'       => $category
        ], 'admin');
    }

    /**
     * Cập nhật thông tin danh mục (POST)
     */
    public function update(int $id): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect("admin/categories/edit/{$id}");
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            flash('warning', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc đã hết hạn.');
            $this->redirect("admin/categories/edit/{$id}");
            return;
        }

        $data = [
            'name'          => (string) $this->input('name', ''),
            'description'   => (string) $this->input('description', ''),
            'display_order' => (int) $this->input('display_order', 0),
            'status'        => (string) $this->input('status', 'active')
        ];

        $result = $this->categoryService->update($id, $data);

        if (!$result['success']) {
            $category = $this->categoryModel->findById($id) ?? $data;
            $this->render('admin/categories/edit', [
                'pageTitle' => "Chỉnh Sửa Danh Mục — " . config('app.name', 'TranLoc SPA'),
                'category'  => $category,
                'errors'    => $result['errors'],
                'old'       => $data
            ], 'admin');
            return;
        }

        flash('success', "Cập nhật danh mục [{$data['name']}] thành công!");
        $this->redirect('admin/categories');
    }

    /**
     * Xóa danh mục (POST)
     */
    public function delete(int $id): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect('admin/categories');
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            flash('warning', 'Mã xác thực bảo mật (CSRF) không hợp lệ.');
            $this->redirect('admin/categories');
            return;
        }

        $result = $this->categoryService->delete($id);

        if (!$result['success']) {
            flash('warning', $result['error']);
        } else {
            flash('success', 'Đã xóa danh mục thành công!');
        }

        $this->redirect('admin/categories');
    }

    /**
     * Đổi nhanh trạng thái danh mục (POST)
     */
    public function toggleStatus(int $id): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect('admin/categories');
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            flash('warning', 'Mã xác thực bảo mật (CSRF) không hợp lệ.');
            $this->redirect('admin/categories');
            return;
        }

        $result = $this->categoryService->toggleStatus($id);
        if ($result['success']) {
            $stText = $result['status'] === 'active' ? 'Kích hoạt' : 'Tạm ẩn';
            flash('success', "Đã chuyển trạng thái danh mục sang [{$stText}]!");
        }

        $this->redirect('admin/categories');
    }
}
