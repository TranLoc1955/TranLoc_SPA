<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Notification;
use PDO;
use Exception;

/**
 * Service NotificationService - Xử lý tạo và quản lý thông báo nội bộ người dùng & quản trị
 */
class NotificationService
{
    protected Notification $notificationModel;
    protected PDO $db;

    public function __construct(?Notification $notificationModel = null, ?PDO $db = null)
    {
        $this->notificationModel = $notificationModel ?? new Notification();
        $this->db                = $db ?? Database::getInstance();
    }

    /**
     * Tạo thông báo mới cho User
     */
    public function notifyUser(
        ?int $userId,
        string $title,
        string $message,
        string $type = 'system',
        ?string $refType = null,
        ?int $refId = null,
        ?string $targetRole = 'customer'
    ): ?int {
        try {
            return $this->notificationModel->create([
                'user_id'        => $userId,
                'target_role'    => $targetRole,
                'title'          => $title,
                'message'        => $message,
                'type'           => $type,
                'reference_type' => $refType,
                'reference_id'   => $refId
            ]);
        } catch (Exception $e) {
            error_log('[NotificationService Error] ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Thông báo sự kiện vòng đời đơn hàng (Order Lifecycle Event)
     */
    public function notifyOrderEvent(int $userId, int $orderId, string $orderCode, string $status): ?int
    {
        if ($userId <= 0) {
            return null;
        }

        switch ($status) {
            case 'pending':
                $title = "Đặt hàng thành công #{$orderCode}";
                $msg   = "Đơn hàng mỹ phẩm #{$orderCode} đã được ghi nhận vào hệ thống. " . config('app.name', 'TranLoc SPA') . " đang xử lý.";
                break;
            case 'confirmed':
                $title = "Đơn hàng #{$orderCode} đã được xác nhận";
                $msg   = "Đơn hàng của bạn đã được kiểm duyệt thành công và đang chuẩn bị xuất kho.";
                break;
            case 'processing':
                $title = "Đơn hàng #{$orderCode} đang được đóng gói";
                $msg   = "Chuyên viên kho đang đóng gói cẩn thận các sản phẩm hữu cơ của bạn.";
                break;
            case 'shipping':
                $title = "Đơn hàng #{$orderCode} đang được giao";
                $msg   = "Đơn hàng đã được bàn giao cho đơn vị vận chuyển và đang trên đường giao tới bạn.";
                break;
            case 'delivered':
                $title = "Đơn hàng #{$orderCode} giao thành công";
                $msg   = "Đơn hàng đã được giao thành công. Quý khách vui lòng gửi đánh giá cảm nhận để nhận ưu đãi!";
                break;
            case 'cancelled':
                $title = "Đơn hàng #{$orderCode} đã bị hủy";
                $msg   = "Đơn hàng #{$orderCode} của bạn đã được hủy trên hệ thống.";
                break;
            default:
                $title = "Cập nhật đơn hàng #{$orderCode}";
                $msg   = "Đơn hàng #{$orderCode} của bạn vừa được cập nhật trạng thái: {$status}.";
                break;
        }

        return $this->notifyUser($userId, $title, $msg, 'order', 'order', $orderId, 'customer');
    }

    /**
     * Thông báo sự kiện thanh toán (Payment Event)
     */
    public function notifyPaymentEvent(int $userId, int $paymentId, string $orderCode, string $status): ?int
    {
        if ($userId <= 0) {
            return null;
        }

        if (in_array($status, ['paid', 'completed'], true)) {
            $title = "Xác nhận thanh toán đơn #{$orderCode}";
            $msg   = "Giao dịch thanh toán cho đơn hàng #{$orderCode} đã được Ban Quản lý Spa xác nhận thành công.";
        } else {
            $title = "Thanh toán chưa hoàn tất đơn #{$orderCode}";
            $msg   = "Giao dịch thanh toán cho đơn hàng #{$orderCode} chưa thành công hoặc đã bị từ chối.";
        }

        return $this->notifyUser($userId, $title, $msg, 'order', 'payment', $paymentId, 'customer');
    }

    /**
     * Thông báo sự kiện lịch hẹn dịch vụ Spa (Appointment Event)
     */
    public function notifyAppointmentEvent(int $userId, int $appointmentId, string $appointmentCode, string $status): ?int
    {
        if ($userId <= 0) {
            return null;
        }

        switch ($status) {
            case 'pending':
                $title = "Đặt lịch hẹn #{$appointmentCode} thành công";
                $msg   = "Lịch hẹn trị liệu #{$appointmentCode} đã được ghi nhận. " . config('app.name', 'TranLoc SPA') . " sẽ sớm liên hệ xác nhận khung giờ.";
                break;
            case 'confirmed':
                $title = "Lịch hẹn #{$appointmentCode} đã được xác nhận";
                $msg   = "Lịch hẹn của bạn đã được xác nhận. Rất hân hạnh được đón tiếp Quý khách đúng giờ tại Spa!";
                break;
            case 'completed':
                $title = "Buổi trị liệu #{$appointmentCode} hoàn tất";
                $msg   = "Cảm ơn Quý khách đã trải nghiệm dịch vụ. Bạn hãy gửi đánh giá cảm nhận để giúp Spa hoàn thiện hơn nhé!";
                break;
            case 'cancelled':
                $title = "Lịch hẹn #{$appointmentCode} đã bị hủy";
                $msg   = "Lịch hẹn #{$appointmentCode} của bạn đã được hủy trên hệ thống.";
                break;
            default:
                $title = "Cập nhật lịch hẹn #{$appointmentCode}";
                $msg   = "Lịch hẹn của bạn vừa được cập nhật sang trạng thái: {$status}.";
                break;
        }

        return $this->notifyUser($userId, $title, $msg, 'appointment', 'appointment', $appointmentId, 'customer');
    }

    /**
     * Lấy danh sách thông báo của khách hàng có phân trang và bộ lọc
     */
    public function getUserNotifications(int $userId, ?string $filter = null, int $limit = 15, int $offset = 0): array
    {
        if ($userId <= 0) {
            return [];
        }
        return $this->notificationModel->getByUserId($userId, $limit, $offset, $filter);
    }

    /**
     * Lấy số lượng thông báo chưa đọc của khách hàng
     */
    public function getUnreadCount(int $userId): int
    {
        if ($userId <= 0) {
            return 0;
        }
        return $this->notificationModel->getUnreadCount($userId);
    }

    /**
     * Đánh dấu một thông báo là đã đọc (Có kiểm tra quyền sở hữu chống IDOR)
     */
    public function markAsRead(int $notificationId, int $userId): array
    {
        if ($userId <= 0 || $notificationId <= 0) {
            return ['success' => false, 'message' => 'Tham số không hợp lệ.'];
        }

        $notif = $this->notificationModel->findById($notificationId);
        if (!$notif || (int)$notif['user_id'] !== $userId) {
            return ['success' => false, 'message' => 'Thông báo không tồn tại hoặc bạn không có quyền thao tác.'];
        }

        $res = $this->notificationModel->markAsRead($notificationId, $userId);
        return [
            'success' => $res,
            'message' => $res ? 'Đã đánh dấu thông báo là đã đọc.' : 'Không thể cập nhật trạng thái thông báo.'
        ];
    }

    /**
     * Đánh dấu toàn bộ thông báo là đã đọc
     */
    public function markAllAsRead(int $userId): array
    {
        if ($userId <= 0) {
            return ['success' => false, 'message' => 'Người dùng không hợp lệ.'];
        }
        $res = $this->notificationModel->markAllAsRead($userId);
        return [
            'success' => true,
            'message' => 'Đã đánh dấu tất cả thông báo là đã đọc.'
        ];
    }

    /**
     * Xóa một thông báo (Có kiểm tra quyền sở hữu chống IDOR)
     */
    public function deleteNotification(int $notificationId, int $userId): array
    {
        if ($userId <= 0 || $notificationId <= 0) {
            return ['success' => false, 'message' => 'Tham số không hợp lệ.'];
        }

        $notif = $this->notificationModel->findById($notificationId);
        if (!$notif || (int)$notif['user_id'] !== $userId) {
            return ['success' => false, 'message' => 'Thông báo không tồn tại hoặc bạn không có quyền xóa.'];
        }

        $res = $this->notificationModel->delete($notificationId, $userId);
        return [
            'success' => $res,
            'message' => $res ? 'Xóa thông báo thành công.' : 'Không thể xóa thông báo.'
        ];
    }

    public function getNotificationModel(): Notification
    {
        return $this->notificationModel;
    }
}
