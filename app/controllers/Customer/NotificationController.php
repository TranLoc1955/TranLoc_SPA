<?php

namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Models\Notification;
use App\Services\NotificationService;

/**
 * Controller Customer\NotificationController - Trung tâm thông báo nội bộ của Khách hàng
 */
class NotificationController extends Controller
{
    protected Notification $notificationModel;
    protected NotificationService $notificationService;

    public function __construct()
    {
        $this->notificationModel = new Notification();
        $this->notificationService = new NotificationService($this->notificationModel);
    }

    /**
     * Màn hình Trung tâm Thông Báo
     * Tuyến đường: [GET] /account/notifications
     */
    public function index(): void
    {
        if (!is_logged_in()) {
            session_set('intended_url', 'account/notifications');
            flash('warning', 'Vui lòng đăng nhập để xem thông báo cá nhân.');
            $this->redirect('login');
            return;
        }

        $userId = (int) session_get('user_id');
        $filter = trim((string) $this->input('filter', 'all'));
        $page = max(1, (int) $this->input('page', 1));
        $perPage = 12;
        $offset = ($page - 1) * $perPage;

        $notifications = $this->notificationService->getUserNotifications($userId, $filter, $perPage, $offset);
        $total = $this->notificationModel->countByUserId($userId, $filter);
        $unreadCount = $this->notificationService->getUnreadCount($userId);
        $totalPages = (int) ceil($total / $perPage);

        $this->render('customer/notifications/index', [
            'pageTitle'     => 'Trung Tâm Thông Báo — ' . config('app.name', 'TranLoc SPA'),
            'notifications' => $notifications,
            'total'         => $total,
            'unreadCount'   => $unreadCount,
            'currentFilter' => $filter,
            'page'          => $page,
            'perPage'       => $perPage,
            'totalPages'    => $totalPages
        ], 'main');
    }

    /**
     * API lấy số lượng thông báo chưa đọc (Unread Counter Badge)
     * Tuyến đường: [GET] /api/notifications/unread-count
     */
    public function unreadCount(): void
    {
        if (!is_logged_in()) {
            $this->json(['success' => true, 'count' => 0]);
            return;
        }

        $userId = (int) session_get('user_id');
        $count = $this->notificationService->getUnreadCount($userId);

        $this->json([
            'success' => true,
            'count'   => $count
        ]);
    }

    /**
     * API lấy danh sách 5 thông báo mới nhất cho Header Dropdown
     * Tuyến đường: [GET] /api/notifications/latest
     */
    public function latest(): void
    {
        if (!is_logged_in()) {
            $this->json([
                'success'       => true,
                'notifications' => [],
                'unread_count'  => 0
            ]);
            return;
        }

        $userId = (int) session_get('user_id');
        $notifications = $this->notificationService->getUserNotifications($userId, null, 5, 0);
        $unreadCount = $this->notificationService->getUnreadCount($userId);

        $this->json([
            'success'       => true,
            'notifications' => $notifications,
            'unread_count'  => $unreadCount
        ]);
    }

    /**
     * Đánh dấu 1 thông báo là đã đọc
     * Tuyến đường: [POST] /api/notifications/{id}/read
     */
    public function markAsRead(int $id): void
    {
        if (!is_logged_in()) {
            $this->json(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
            return;
        }

        $userId = (int) session_get('user_id');
        $result = $this->notificationService->markAsRead($id, $userId);

        if ($this->isAjax()) {
            $this->json($result, $result['success'] ? 200 : 403);
            return;
        }

        $this->redirect('account/notifications');
    }

    /**
     * Đánh dấu tất cả thông báo của người dùng là đã đọc
     * Tuyến đường: [POST] /api/notifications/read-all
     */
    public function markAllAsRead(): void
    {
        if (!is_logged_in()) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
                return;
            }
            $this->redirect('login');
            return;
        }

        $userId = (int) session_get('user_id');
        $result = $this->notificationService->markAllAsRead($userId);

        if ($this->isAjax()) {
            $this->json($result);
            return;
        }

        flash('success', 'Đã đánh dấu tất cả thông báo là đã đọc.');
        $this->redirect('account/notifications');
    }

    /**
     * Xóa 1 thông báo
     * Tuyến đường: [POST] /api/notifications/{id}/delete
     */
    public function delete(int $id): void
    {
        if (!is_logged_in()) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
                return;
            }
            $this->redirect('login');
            return;
        }

        $userId = (int) session_get('user_id');
        $result = $this->notificationService->deleteNotification($id, $userId);

        if ($this->isAjax()) {
            $this->json($result, $result['success'] ? 200 : 403);
            return;
        }

        flash($result['success'] ? 'success' : 'error', $result['message']);
        $this->redirect('account/notifications');
    }

    /**
     * Kiểm tra yêu cầu Ajax
     */
    protected function isAjax(): bool
    {
        return (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
            || (stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false);
    }
}
