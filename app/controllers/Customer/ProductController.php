<?php

namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use App\Models\Review;
use App\Core\View;

/**
 * Controller Customer ProductController - Danh sách và Chi tiết Sản Phẩm Phía Khách Hàng
 */
class ProductController extends Controller
{
    protected Product $productModel;
    protected Category $categoryModel;
    protected ProductImage $productImageModel;
    protected Review $reviewModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->productImageModel = new ProductImage();
        $this->reviewModel = new Review();
    }

    /**
     * Danh sách sản phẩm (Tìm kiếm, Lọc theo danh mục, Khoảng giá, Sắp xếp, Phân trang)
     */
    public function index(): void
    {
        $page = max(1, (int) $this->input('page', 1));
        $perPage = 12;

        $filters = [
            'search'        => trim((string) $this->input('search', '')),
            'category_id'   => $this->input('category_id'),
            'category_slug' => $this->input('category'),
            'min_price'     => $this->input('min_price'),
            'max_price'     => $this->input('max_price'),
            'sort'          => (string) $this->input('sort', 'default'),
            'status'        => 'active' // Bắt buộc chỉ hiển thị sản phẩm đang kinh doanh
        ];

        // Lấy danh mục đang active để hiển thị thanh tab/pill lọc
        $categories = $this->categoryModel->getAllWithProductCount(true);

        $total = $this->productModel->getTotalCount($filters);
        $totalPages = (int) ceil($total / $perPage);
        $products = $this->productModel->getPaginated($page, $perPage, $filters);

        $this->render('customer/products/index', [
            'pageTitle'   => 'Cửa Hàng Mỹ Phẩm & Tinh Dầu Hữu Cơ — ' . config('app.name', 'TranLoc SPA'),
            'products'    => $products,
            'categories'  => $categories,
            'filters'     => $filters,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
            'totalItems'  => $total,
            'perPage'     => $perPage
        ], 'customer');
    }

    /**
     * Chi tiết sản phẩm (Hỗ trợ URL theo slug hoặc id)
     */
    public function show(string $slugOrId): void
    {
        $product = $this->productModel->findBySlugOrId($slugOrId, true);

        if (!$product) {
            View::renderError('404', [
                'message' => 'Sản phẩm quý khách đang tìm kiếm không tồn tại hoặc đã tạm dừng kinh doanh.'
            ], 404);
            return;
        }

        // Lấy bộ sưu tập hình ảnh gallery (product_images)
        $gallery = $this->productImageModel->getByProductId((int) $product['id']);

        // Lấy các sản phẩm cùng danh mục liên quan (tối đa 4 sản phẩm)
        $relatedProducts = $this->productModel->getRelatedProducts((int) $product['category_id'], (int) $product['id'], 4);

        $productId = (int) $product['id'];

        // Lấy danh sách đánh giá công khai đã được Admin duyệt
        $reviews = $this->reviewModel->getByProductId($productId, 'approved', 20, 0);

        // Lấy dữ liệu thống kê sao trung bình và tỷ lệ phân bố (1 - 5 sao)
        $ratingStats = $this->reviewModel->getRatingStats('product', $productId);

        // Kiểm tra xem khách hàng hiện tại có món hàng đã giao trong đơn hàng mà chưa đánh giá không
        $eligibleOrderItem = null;
        $userId = (int) session_get('user_id');
        if ($userId > 0) {
            $pendingItems = $this->reviewModel->getPendingReviewItemsForUser($userId);
            foreach ($pendingItems['products'] as $item) {
                if ((int) $item['product_id'] === $productId) {
                    $eligibleOrderItem = $item;
                    break;
                }
            }
        }

        $this->render('customer/products/show', [
            'pageTitle'         => "{$product['name']} — " . config('app.name', 'TranLoc SPA'),
            'product'           => $product,
            'gallery'           => $gallery,
            'relatedProducts'   => $relatedProducts,
            'reviews'           => $reviews,
            'ratingStats'       => $ratingStats,
            'eligibleOrderItem' => $eligibleOrderItem
        ], 'customer');
    }
}
