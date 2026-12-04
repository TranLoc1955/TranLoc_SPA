<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Services\ProductService;

/**
 * Controller ProductController - Quản lý Sản phẩm và Kho hàng phía Admin
 */
class ProductController extends Controller
{
    protected Product $productModel;
    protected Category $categoryModel;
    protected ProductService $productService;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->productService = new ProductService();
    }

    /**
     * Danh sách sản phẩm (Hỗ trợ phân trang và bộ lọc)
     */
    public function index(): void
    {
        $page = (int) ($this->input('page', 1));
        $page = max(1, $page);
        $perPage = 10;

        $filters = [
            'search'      => (string) $this->input('search', ''),
            'category_id' => $this->input('category_id'),
            'status'      => $this->input('status')
        ];

        $total = $this->productModel->getTotalCount($filters);
        $totalPages = (int) ceil($total / $perPage);
        $products = $this->productModel->getPaginated($page, $perPage, $filters);
        $categories = $this->categoryModel->getAllWithProductCount();

        $this->render('admin/products/index', [
            'pageTitle'   => 'Quản Lý Sản Phẩm & Kho Hàng — ' . config('app.name', 'TranLoc SPA'),
            'products'    => $products,
            'categories'  => $categories,
            'filters'     => $filters,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
            'totalItems'  => $total,
            'perPage'     => $perPage
        ], 'admin');
    }

    /**
     * Form thêm mới sản phẩm
     */
    public function create(): void
    {
        $categories = $this->categoryModel->getAllWithProductCount();

        $this->render('admin/products/create', [
            'pageTitle'  => 'Thêm Sản Phẩm Mới — ' . config('app.name', 'TranLoc SPA'),
            'categories' => $categories,
            'errors'     => [],
            'old'        => [
                'sku'                => 'PRD-' . strtoupper(substr(uniqid(), -5)),
                'name'               => '',
                'category_id'        => '',
                'price'              => '',
                'original_price'     => '',
                'stock_quantity'     => 10,
                'thumbnail'          => '',
                'description'        => '',
                'ingredients'        => '',
                'usage_instructions' => '',
                'is_featured'        => 0,
                'status'             => 'active'
            ]
        ], 'admin');
    }

    /**
     * Lưu sản phẩm mới (POST)
     */
    public function store(): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect('admin/products');
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            flash('warning', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc phiên làm việc đã hết hạn.');
            $this->redirect('admin/products/create');
            return;
        }

        $data = [
            'sku'                => (string) $this->input('sku', ''),
            'name'               => (string) $this->input('name', ''),
            'category_id'        => (int) $this->input('category_id', 0),
            'price'              => $this->input('price', ''),
            'original_price'     => $this->input('original_price', ''),
            'stock_quantity'     => $this->input('stock_quantity', 0),
            'thumbnail'          => (string) $this->input('thumbnail', ''),
            'image_url'          => (string) $this->input('image_url', ''),
            'description'        => (string) $this->input('description', ''),
            'ingredients'        => (string) $this->input('ingredients', ''),
            'usage_instructions' => (string) $this->input('usage_instructions', ''),
            'is_featured'        => $this->input('is_featured') ? 1 : 0,
            'status'             => (string) $this->input('status', 'active')
        ];

        $file = $_FILES['thumbnail_file'] ?? null;
        $result = $this->productService->create($data, $file);

        if (!$result['success']) {
            $categories = $this->categoryModel->getAllWithProductCount();
            $this->render('admin/products/create', [
                'pageTitle'  => 'Thêm Sản Phẩm Mới — ' . config('app.name', 'TranLoc SPA'),
                'categories' => $categories,
                'errors'     => $result['errors'],
                'old'        => $data
            ], 'admin');
            return;
        }

        flash('success', "Thêm sản phẩm [{$data['name']}] thành công!");
        $this->redirect('admin/products');
    }

    /**
     * Form chỉnh sửa thông tin sản phẩm
     */
    public function edit(int $id): void
    {
        $product = $this->productModel->findById($id);
        if (!$product) {
            flash('warning', 'Không tìm thấy sản phẩm yêu cầu.');
            $this->redirect('admin/products');
            return;
        }

        $categories = $this->categoryModel->getAllWithProductCount();

        $this->render('admin/products/edit', [
            'pageTitle'  => "Chỉnh Sửa Sản Phẩm: {$product['sku']} — " . config('app.name', 'TranLoc SPA'),
            'product'    => $product,
            'categories' => $categories,
            'errors'     => [],
            'old'        => $product
        ], 'admin');
    }

    /**
     * Cập nhật thông tin sản phẩm (POST)
     */
    public function update(int $id): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect("admin/products/edit/{$id}");
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            flash('warning', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc phiên làm việc đã hết hạn.');
            $this->redirect("admin/products/edit/{$id}");
            return;
        }

        $data = [
            'sku'                => (string) $this->input('sku', ''),
            'name'               => (string) $this->input('name', ''),
            'category_id'        => (int) $this->input('category_id', 0),
            'price'              => $this->input('price', ''),
            'original_price'     => $this->input('original_price', ''),
            'stock_quantity'     => $this->input('stock_quantity', 0),
            'thumbnail'          => (string) $this->input('thumbnail', ''),
            'image_url'          => (string) $this->input('image_url', ''),
            'description'        => (string) $this->input('description', ''),
            'ingredients'        => (string) $this->input('ingredients', ''),
            'usage_instructions' => (string) $this->input('usage_instructions', ''),
            'is_featured'        => $this->input('is_featured') ? 1 : 0,
            'status'             => (string) $this->input('status', 'active')
        ];

        $file = $_FILES['thumbnail_file'] ?? null;
        $result = $this->productService->update($id, $data, $file);

        if (!$result['success']) {
            $product = $this->productModel->findById($id) ?? $data;
            $categories = $this->categoryModel->getAllWithProductCount();

            $this->render('admin/products/edit', [
                'pageTitle'  => "Chỉnh Sửa Sản Phẩm — " . config('app.name', 'TranLoc SPA'),
                'product'    => $product,
                'categories' => $categories,
                'errors'     => $result['errors'],
                'old'        => $data
            ], 'admin');
            return;
        }

        flash('success', "Cập nhật sản phẩm [{$data['name']}] thành công!");
        $this->redirect('admin/products');
    }

    /**
     * Xóa hoặc Ẩn sản phẩm (POST)
     */
    public function delete(int $id): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect('admin/products');
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            flash('warning', 'Mã xác thực bảo mật (CSRF) không hợp lệ.');
            $this->redirect('admin/products');
            return;
        }

        $result = $this->productService->delete($id);

        if ($result['is_deactivated']) {
            flash('warning', $result['message']);
        } else {
            flash('success', $result['message']);
        }

        $this->redirect('admin/products');
    }

    /**
     * Đổi nhanh trạng thái sản phẩm (POST)
     */
    public function toggleStatus(int $id): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect('admin/products');
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            flash('warning', 'Mã xác thực bảo mật (CSRF) không hợp lệ.');
            $this->redirect('admin/products');
            return;
        }

        $result = $this->productService->toggleStatus($id);
        if ($result['success']) {
            $stText = $result['status'] === 'active' ? 'Kinh doanh' : 'Tạm ẩn';
            flash('success', "Đã chuyển trạng thái sản phẩm sang [{$stText}]!");
        }

        $this->redirect('admin/products');
    }
}
