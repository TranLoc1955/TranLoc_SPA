<?php

namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Review;
use App\Core\View;

/**
 * Controller ServiceController (Customer) - Danh mục và Chi tiết Dịch Vụ Spa Công Khai
 */
class ServiceController extends Controller
{
    protected Service $serviceModel;
    protected ServiceCategory $serviceCategoryModel;
    protected Review $reviewModel;

    public function __construct()
    {
        parent::__construct();
        $this->serviceModel = new Service();
        $this->serviceCategoryModel = new ServiceCategory();
        $this->reviewModel = new Review();
    }

    /**
     * Danh sách dịch vụ Spa trị liệu (Lọc theo danh mục, mức giá, thời lượng, sắp xếp)
     * Tuyến đường: [GET] /services
     */
    public function index(): void
    {
        $page = max(1, (int) $this->input('page', 1));
        $perPage = 12;

        $filters = [
            'search'       => trim((string) $this->input('search', '')),
            'category_id'  => $this->input('category_id'),
            'min_price'    => $this->input('min_price'),
            'max_price'    => $this->input('max_price'),
            'min_duration' => $this->input('min_duration'),
            'max_duration' => $this->input('max_duration'),
            'sort'         => (string) $this->input('sort', 'default'),
            'status'       => 'active' // Bắt buộc chỉ hiển thị dịch vụ đang hoạt động
        ];

        // Lấy danh mục dịch vụ đang active để hiển thị menu tabs/filter
        $categories = $this->serviceCategoryModel->getAllWithServiceCount(true);

        $total = $this->serviceModel->getTotalCount($filters);
        $totalPages = (int) ceil($total / $perPage);
        $services = $this->serviceModel->getPaginated($page, $perPage, $filters);

        $this->render('customer/services/index', [
            'pageTitle'   => 'Dịch Vụ Trị Liệu & Chăm Sóc Sức Khỏe — ' . config('app.name', 'TranLoc SPA'),
            'services'    => $services,
            'categories'  => $categories,
            'filters'     => $filters,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
            'totalItems'  => $total,
            'perPage'     => $perPage
        ], 'customer');
    }

    /**
     * Chi tiết dịch vụ Spa kèm đánh giá đã duyệt và thống kê xếp hạng
     * Tuyến đường: [GET] /services/{slug} hoặc [GET] /services/{id}
     */
    public function show(string $slugOrId): void
    {
        $service = null;
        if (is_numeric($slugOrId)) {
            $service = $this->serviceModel->findById((int) $slugOrId);
        }
        if (!$service) {
            $service = $this->serviceModel->findBySlug($slugOrId);
        }

        if (!$service || ($service['status'] ?? '') !== 'active') {
            View::renderError('404', [
                'message' => 'Dịch vụ quý khách đang tìm kiếm không tồn tại hoặc đã tạm dừng cung cấp.'
            ], 404);
            return;
        }

        $serviceId = (int) $service['id'];

        // Lấy danh sách đánh giá công khai đã được Admin duyệt
        $reviews = $this->reviewModel->getByServiceId($serviceId, 'approved', 20, 0);

        // Lấy dữ liệu thống kê sao trung bình và tỷ lệ phân bố (1 - 5 sao)
        $ratingStats = $this->reviewModel->getRatingStats('service', $serviceId);

        // Kiểm tra xem khách hàng hiện tại có lịch hẹn hoàn thành cho dịch vụ này mà chưa đánh giá không
        $eligibleAppointment = null;
        $userId = (int) session_get('user_id');
        if ($userId > 0) {
            $pendingItems = $this->reviewModel->getPendingReviewItemsForUser($userId);
            foreach ($pendingItems['services'] as $item) {
                if ((int) $item['service_id'] === $serviceId) {
                    $eligibleAppointment = $item;
                    break;
                }
            }
        }

        $this->render('customer/services/show', [
            'pageTitle'           => "{$service['name']} — " . config('app.name', 'TranLoc SPA'),
            'service'             => $service,
            'reviews'             => $reviews,
            'ratingStats'         => $ratingStats,
            'eligibleAppointment' => $eligibleAppointment
        ], 'customer');
    }
}
