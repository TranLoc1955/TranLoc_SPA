<?php

namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Services\ReviewService;
use App\Models\Review;

/**
 * Controller Customer ReviewController - Quản lý đánh giá phía Khách Hàng
 */
class ReviewController extends Controller
{
    protected ReviewService $reviewService;
    protected Review $reviewModel;

    public function __construct()
    {
        $this->reviewService = new ReviewService();
        $this->reviewModel   = $this->reviewService->getReviewModel();
    }

    /**
     * Trang Trung tâm Đánh giá của khách hàng: /account/reviews
     */
    public function index(): void
    {
        $userId = (int) current_user_id();
        $tab = (string) $this->input('tab', 'my_reviews');
        $type = $this->input('type'); // null, 'product', 'service'
        $page = max(1, (int) $this->input('page', 1));
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $totalMyReviews = $this->reviewModel->countByUserId($userId, $type);
        $myReviews = $this->reviewModel->getByUserId($userId, $type, $perPage, $offset);
        $totalPages = (int) ceil($totalMyReviews / $perPage);

        // Lấy danh sách các đơn hàng và lịch hẹn đã hoàn thành nhưng CHƯA đánh giá
        $pendingItems = $this->reviewModel->getPendingReviewItemsForUser($userId);

        $this->render('customer/reviews/index', [
            'pageTitle'       => 'Đánh Giá & Nhận Xét Của Tôi — ' . config('app.name', 'TranLoc SPA'),
            'tab'             => $tab,
            'type'            => $type,
            'myReviews'       => $myReviews,
            'totalMyReviews'  => $totalMyReviews,
            'pendingItems'    => $pendingItems,
            'currentPage'     => $page,
            'totalPages'      => $totalPages,
            'perPage'         => $perPage
        ], 'customer');
    }

    /**
     * Gửi đánh giá sản phẩm: POST /reviews/product
     */
    public function storeProductReview(): void
    {
        $this->checkCsrf();

        $userId = (int) current_user_id();
        $productId   = (int) $this->input('product_id');
        $orderItemId = (int) $this->input('order_item_id');
        $rating      = (int) $this->input('rating');
        $comment     = (string) $this->input('comment');

        $result = $this->reviewService->submitProductReview($userId, [
            'product_id'    => $productId,
            'order_item_id' => $orderItemId,
            'rating'        => $rating,
            'comment'       => $comment
        ]);

        if ($this->isAjax()) {
            $this->json($result, $result['success'] ? 200 : 422);
            return;
        }

        if ($result['success']) {
            set_flash('success', $result['message']);
        } else {
            set_flash('error', $result['error']);
        }

        $redirect = (string) $this->input('redirect_to', base_url('account/reviews'));
        $this->redirect($redirect);
    }

    /**
     * Gửi đánh giá dịch vụ Spa: POST /reviews/service
     */
    public function storeServiceReview(): void
    {
        $this->checkCsrf();

        $userId = (int) current_user_id();
        $serviceId     = (int) $this->input('service_id');
        $appointmentId = (int) $this->input('appointment_id');
        $rating        = (int) $this->input('rating');
        $comment       = (string) $this->input('comment');

        $result = $this->reviewService->submitServiceReview($userId, [
            'service_id'     => $serviceId,
            'appointment_id' => $appointmentId,
            'rating'         => $rating,
            'comment'        => $comment
        ]);

        if ($this->isAjax()) {
            $this->json($result, $result['success'] ? 200 : 422);
            return;
        }

        if ($result['success']) {
            set_flash('success', $result['message']);
        } else {
            set_flash('error', $result['error']);
        }

        $redirect = (string) $this->input('redirect_to', base_url('account/reviews'));
        $this->redirect($redirect);
    }

    /**
     * Chỉnh sửa đánh giá: POST /reviews/{id}/update
     */
    public function update(string|int $id): void
    {
        $this->checkCsrf();

        $userId = (int) current_user_id();
        $reviewId = (int) $id;
        $rating = (int) $this->input('rating');
        $comment = (string) $this->input('comment');

        $result = $this->reviewService->updateReview($userId, $reviewId, [
            'rating'  => $rating,
            'comment' => $comment
        ]);

        if ($this->isAjax()) {
            $this->json($result, $result['success'] ? 200 : 422);
            return;
        }

        if ($result['success']) {
            set_flash('success', $result['message']);
        } else {
            set_flash('error', $result['error']);
        }

        $this->redirect(base_url('account/reviews'));
    }

    /**
     * Xóa đánh giá: POST /reviews/{id}/delete
     */
    public function delete(string|int $id): void
    {
        $this->checkCsrf();

        $userId = (int) current_user_id();
        $reviewId = (int) $id;

        $result = $this->reviewService->deleteReview($userId, $reviewId);

        if ($this->isAjax()) {
            $this->json($result, $result['success'] ? 200 : 422);
            return;
        }

        if ($result['success']) {
            set_flash('success', $result['message']);
        } else {
            set_flash('error', $result['error']);
        }

        $this->redirect(base_url('account/reviews'));
    }

    /**
     * Kiểm tra bảo mật CSRF Token
     */
    protected function checkCsrf(): void
    {
        if (defined('TESTING_MODE') && TESTING_MODE) {
            return;
        }

        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if (!verify_csrf_token($token)) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'error' => 'Phiên làm việc bảo mật đã hết hạn. Vui lòng tải lại trang.', 'code' => 'CSRF_INVALID'], 403);
                exit;
            }
            set_flash('error', 'Phiên bảo mật (CSRF) đã hết hạn. Vui lòng thử lại.');
            $this->redirect(base_url('account/reviews'));
            exit;
        }
    }

    protected function isAjax(): bool
    {
        return (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
            || (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json'));
    }
}
