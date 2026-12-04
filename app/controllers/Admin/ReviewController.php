<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\RoleMiddleware;
use App\Models\Review;
use App\Services\ReviewService;

/**
 * Controller Admin\ReviewController - Quản trị và kiểm duyệt đánh giá sản phẩm & dịch vụ
 * Bảo vệ nghiêm ngặt bằng AuthMiddleware và RoleMiddleware('admin')
 */
class ReviewController extends Controller
{
    protected Review $reviewModel;
    protected ReviewService $reviewService;

    public function __construct()
    {
        parent::__construct();
        $this->reviewModel = new Review();
        $this->reviewService = new ReviewService($this->reviewModel);

        // Đảm bảo chỉ Quản trị viên (Admin) mới có quyền truy cập
        $authMiddleware = new AuthMiddleware();
        $authMiddleware->handle();

        $roleMiddleware = new RoleMiddleware('admin');
        $roleMiddleware->handle();
    }

    /**
     * Danh sách đánh giá cần kiểm duyệt & đã kiểm duyệt
     * Tuyến đường: [GET] /admin/reviews
     */
    public function index(): void
    {
        $page = max(1, (int) ($this->input('page', 1)));
        $perPage = 15;
        $offset = ($page - 1) * $perPage;

        $filters = [
            'search'    => trim((string) $this->input('search', '')),
            'type'      => trim((string) $this->input('type', '')),
            'rating'    => $this->input('rating') !== '' && $this->input('rating') !== null ? (int) $this->input('rating') : null,
            'status'    => trim((string) $this->input('status', '')),
            'from_date' => trim((string) $this->input('from_date', '')),
            'to_date'   => trim((string) $this->input('to_date', ''))
        ];

        $reviews = $this->reviewModel->getAdminReviews($filters, $perPage, $offset);
        $total = $this->reviewModel->countAdminReviews($filters);
        $totalPages = (int) ceil($total / $perPage);

        // Thống kê nhanh theo trạng thái để hiển thị badge
        $pendingCount  = $this->reviewModel->countAdminReviews(['status' => 'pending']);
        $approvedCount = $this->reviewModel->countAdminReviews(['status' => 'approved']);
        $rejectedCount = $this->reviewModel->countAdminReviews(['status' => 'rejected']);
        $hiddenCount   = $this->reviewModel->countAdminReviews(['status' => 'hidden']);

        $this->render('admin/reviews/index', [
            'pageTitle'     => 'Quản Lý & Kiểm Duyệt Đánh Giá — ' . config('app.name', 'TranLoc SPA') . ' Admin',
            'reviews'       => $reviews,
            'filters'       => $filters,
            'total'         => $total,
            'page'          => $page,
            'perPage'       => $perPage,
            'totalPages'    => $totalPages,
            'pendingCount'  => $pendingCount,
            'approvedCount' => $approvedCount,
            'rejectedCount' => $rejectedCount,
            'hiddenCount'   => $hiddenCount
        ], 'admin');
    }

    /**
     * Chi tiết một bản ghi đánh giá
     * Tuyến đường: [GET] /admin/reviews/{id}
     */
    public function show(int|string $id): void
    {
        $reviewId = (int) $id;
        $review = $this->reviewModel->findById($reviewId);

        if (!$review) {
            flash_set('error', 'Đánh giá không tồn tại hoặc đã bị xóa khỏi hệ thống.');
            redirect('admin/reviews');
            return;
        }

        $this->render('admin/reviews/show', [
            'pageTitle' => "Chi Tiết Đánh Giá #{$reviewId} — " . config('app.name', 'TranLoc SPA') . ' Admin',
            'review'    => $review
        ], 'admin');
    }

    /**
     * Phê duyệt đánh giá công khai (Approve)
     * Tuyến đường: [POST] /admin/reviews/{id}/approve
     */
    public function approve(int|string $id): void
    {
        $reviewId = (int) $id;
        if (!verify_csrf_token($this->input('csrf_token', ''))) {
            flash_set('error', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc đã hết hạn.');
            $this->smartRedirect($reviewId);
            return;
        }

        $adminId = (int) session_get('user_id');
        $adminReply = $this->input('admin_reply');

        $result = $this->reviewService->approveReview($adminId, $reviewId, $adminReply);

        if ($result['success']) {
            flash_set('success', $result['message']);
        } else {
            flash_set('error', $result['error'] ?? 'Không thể duyệt đánh giá.');
        }

        $this->smartRedirect($reviewId);
    }

    /**
     * Từ chối phê duyệt đánh giá (Reject) kèm lý do
     * Tuyến đường: [POST] /admin/reviews/{id}/reject
     */
    public function reject(int|string $id): void
    {
        $reviewId = (int) $id;
        if (!verify_csrf_token($this->input('csrf_token', ''))) {
            flash_set('error', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc đã hết hạn.');
            $this->smartRedirect($reviewId);
            return;
        }

        $adminId = (int) session_get('user_id');
        $reason = (string) $this->input('rejection_reason', '');

        $result = $this->reviewService->rejectReview($adminId, $reviewId, $reason);

        if ($result['success']) {
            flash_set('success', $result['message']);
        } else {
            flash_set('error', $result['error'] ?? 'Không thể từ chối đánh giá.');
        }

        $this->smartRedirect($reviewId);
    }

    /**
     * Ẩn đánh giá khỏi trang công khai (Hide)
     * Tuyến đường: [POST] /admin/reviews/{id}/hide
     */
    public function hide(int|string $id): void
    {
        $reviewId = (int) $id;
        if (!verify_csrf_token($this->input('csrf_token', ''))) {
            flash_set('error', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc đã hết hạn.');
            $this->smartRedirect($reviewId);
            return;
        }

        $adminId = (int) session_get('user_id');
        $result = $this->reviewService->hideReview($adminId, $reviewId);

        if ($result['success']) {
            flash_set('success', $result['message']);
        } else {
            flash_set('error', $result['error'] ?? 'Không thể ẩn đánh giá.');
        }

        $this->smartRedirect($reviewId);
    }

    /**
     * Gửi phản hồi chính thức từ Ban Quản lý Spa (Reply)
     * Tuyến đường: [POST] /admin/reviews/{id}/reply
     */
    public function reply(int|string $id): void
    {
        $reviewId = (int) $id;
        if (!verify_csrf_token($this->input('csrf_token', ''))) {
            flash_set('error', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc đã hết hạn.');
            $this->smartRedirect($reviewId);
            return;
        }

        $adminId = (int) session_get('user_id');
        $reply = (string) $this->input('admin_reply', '');

        $result = $this->reviewService->replyReview($adminId, $reviewId, $reply);

        if ($result['success']) {
            flash_set('success', $result['message']);
        } else {
            flash_set('error', $result['error'] ?? 'Không thể gửi phản hồi.');
        }

        $this->smartRedirect($reviewId);
    }

    /**
     * Chuyển hướng thông minh về trang chi tiết hoặc danh sách đánh giá
     */
    protected function smartRedirect(int $reviewId): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        if (!empty($referer) && str_contains($referer, 'admin/reviews')) {
            header('Location: ' . $referer);
            exit;
        }
        redirect('admin/reviews/' . $reviewId);
    }
}
