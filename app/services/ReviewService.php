<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Review;
use App\Models\ActivityLog;
use PDO;

/**
 * Service ReviewService - Xử lý toàn bộ logic nghiệp vụ đánh giá, xác thực giao dịch và kiểm duyệt
 */
class ReviewService
{
    protected Review $reviewModel;
    protected ActivityLog $activityLog;
    protected PDO $db;

    public function __construct(?Review $reviewModel = null, ?ActivityLog $activityLog = null, ?PDO $db = null)
    {
        $this->reviewModel = $reviewModel ?? new Review();
        $this->activityLog = $activityLog ?? new ActivityLog();
        $this->db          = $db ?? Database::getInstance();
    }

    /**
     * Kiểm tra điều kiện đánh giá sản phẩm từ đơn hàng thực tế
     * 
     * Điều kiện bắt buộc:
     * 1. Khách hàng đã đăng nhập ($userId > 0)
     * 2. Đơn hàng thuộc quyền sở hữu của chính khách hàng (o.user_id = $userId)
     * 3. Đơn hàng đạt trạng thái 'delivered'
     * 4. Sản phẩm thực sự xuất hiện trong `order_items`
     * 5. Khách hàng chưa từng đánh giá dòng sản phẩm này trong đơn (tránh trùng lặp)
     */
    public function canReviewProduct(int $userId, int $orderItemId, int $productId): array
    {
        if ($userId <= 0) {
            return [
                'allowed' => false,
                'error'   => 'Vui lòng đăng nhập tài khoản để gửi đánh giá sản phẩm.',
                'code'    => 'AUTH_REQUIRED'
            ];
        }

        $sql = "SELECT oi.id, oi.order_id, oi.product_id, oi.product_name, 
                       o.user_id, o.status AS order_status, o.order_code
                FROM order_items oi
                JOIN orders o ON oi.order_id = o.id
                WHERE oi.id = :item_id LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['item_id' => $orderItemId]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$item) {
            return [
                'allowed' => false,
                'error'   => 'Không tìm thấy dữ liệu dòng sản phẩm trong đơn hàng.',
                'code'    => 'NOT_FOUND'
            ];
        }

        // Kiểm tra quyền sở hữu đơn hàng (Chống IDOR)
        if ((int) $item['user_id'] !== $userId) {
            return [
                'allowed' => false,
                'error'   => 'Bạn không có quyền đánh giá sản phẩm thuộc đơn hàng của khách hàng khác.',
                'code'    => 'FORBIDDEN'
            ];
        }

        // Kiểm tra trạng thái đơn hàng (Phải là delivered)
        if ($item['order_status'] !== 'delivered') {
            return [
                'allowed' => false,
                'error'   => 'Quý khách chỉ có thể gửi đánh giá sau khi đơn hàng đã được giao thành công (Delivered).',
                'code'    => 'INVALID_ORDER_STATUS'
            ];
        }

        // Kiểm tra sản phẩm tương ứng
        if ((int) $item['product_id'] !== $productId) {
            return [
                'allowed' => false,
                'error'   => 'Mã sản phẩm không trùng khớp với dữ liệu giao dịch trong đơn hàng.',
                'code'    => 'PRODUCT_MISMATCH'
            ];
        }

        // Kiểm tra đánh giá trùng lặp
        if ($this->reviewModel->hasUserReviewedOrderItem($userId, $orderItemId)) {
            return [
                'allowed' => false,
                'error'   => 'Bạn đã gửi đánh giá cho sản phẩm này trong đơn hàng trước đó.',
                'code'    => 'DUPLICATE_REVIEW'
            ];
        }

        return [
            'allowed'    => true,
            'order_item' => $item
        ];
    }

    /**
     * Kiểm tra điều kiện đánh giá dịch vụ Spa từ lịch hẹn thực tế
     * 
     * Điều kiện bắt buộc:
     * 1. Khách hàng đã đăng nhập ($userId > 0)
     * 2. Lịch hẹn thuộc chính khách hàng đó (a.user_id = $userId)
     * 3. Lịch hẹn đạt trạng thái 'completed'
     * 4. Dịch vụ thực sự xuất hiện trong `appointment_services`
     * 5. Khách hàng chưa từng đánh giá lịch hẹn này (tránh trùng lặp)
     */
    public function canReviewService(int $userId, int $appointmentId, int $serviceId): array
    {
        if ($userId <= 0) {
            return [
                'allowed' => false,
                'error'   => 'Vui lòng đăng nhập tài khoản để gửi đánh giá dịch vụ.',
                'code'    => 'AUTH_REQUIRED'
            ];
        }

        $sql = "SELECT a.id, a.user_id, a.status AS appointment_status, a.appointment_code
                FROM appointments a
                WHERE a.id = :app_id LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['app_id' => $appointmentId]);
        $app = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$app) {
            return [
                'allowed' => false,
                'error'   => 'Không tìm thấy dữ liệu lịch hẹn dịch vụ.',
                'code'    => 'NOT_FOUND'
            ];
        }

        // Kiểm tra quyền sở hữu lịch hẹn (Chống IDOR)
        if ((int) $app['user_id'] !== $userId) {
            return [
                'allowed' => false,
                'error'   => 'Bạn không có quyền đánh giá lịch hẹn của khách hàng khác.',
                'code'    => 'FORBIDDEN'
            ];
        }

        // Kiểm tra trạng thái lịch hẹn (Bắt buộc phải là completed)
        if ($app['appointment_status'] !== 'completed') {
            return [
                'allowed' => false,
                'error'   => 'Quý khách chỉ có thể gửi đánh giá sau khi buổi trị liệu Spa đã hoàn thành (Completed).',
                'code'    => 'INVALID_APPOINTMENT_STATUS'
            ];
        }

        // Kiểm tra dịch vụ có trong lịch hẹn không
        $srvCheck = "SELECT COUNT(*) FROM appointment_services 
                     WHERE appointment_id = :app_id AND service_id = :service_id";
        $sStmt = $this->db->prepare($srvCheck);
        $sStmt->execute(['app_id' => $appointmentId, 'service_id' => $serviceId]);
        if (((int) $sStmt->fetchColumn()) === 0) {
            return [
                'allowed' => false,
                'error'   => 'Dịch vụ này không nằm trong danh sách trị liệu của buổi hẹn.',
                'code'    => 'SERVICE_MISMATCH'
            ];
        }

        // Kiểm tra đánh giá trùng lặp
        if ($this->reviewModel->hasUserReviewedAppointment($userId, $appointmentId)) {
            return [
                'allowed' => false,
                'error'   => 'Bạn đã gửi đánh giá cho buổi trị liệu này trước đó.',
                'code'    => 'DUPLICATE_REVIEW'
            ];
        }

        return [
            'allowed'     => true,
            'appointment' => $app
        ];
    }

    /**
     * Gửi đánh giá Sản phẩm
     */
    public function submitProductReview(int $userId, array $data): array
    {
        $productId   = (int) ($data['product_id'] ?? 0);
        $orderItemId = (int) ($data['order_item_id'] ?? 0);
        $rating      = (int) ($data['rating'] ?? 0);
        $comment     = trim((string) ($data['comment'] ?? ''));

        // 1. Validate đầu vào
        $val = $this->validateReviewData($rating, $comment);
        if (!$val['valid']) {
            return ['success' => false, 'error' => $val['error'], 'code' => 'VALIDATION_FAILED'];
        }

        // 2. Kiểm tra điều kiện giao dịch và chống đánh giá trùng
        $check = $this->canReviewProduct($userId, $orderItemId, $productId);
        if (!$check['allowed']) {
            return ['success' => false, 'error' => $check['error'], 'code' => $check['code']];
        }

        // 3. Tạo bản ghi review mới (status = 'pending' để Admin duyệt)
        try {
            $cleanComment = strip_tags($comment);
            $reviewId = $this->reviewModel->create([
                'user_id'         => $userId,
                'reviewable_type' => 'product',
                'product_id'      => $productId,
                'service_id'      => null,
                'order_item_id'   => $orderItemId,
                'appointment_id'  => null,
                'rating'          => $rating,
                'comment'         => $cleanComment,
                'status'          => 'pending' // Chờ duyệt theo quy trình kiểm duyệt
            ]);

            return [
                'success'   => true,
                'review_id' => $reviewId,
                'message'   => 'Cảm ơn Quý khách đã gửi đánh giá! Nhận xét của bạn đang được Ban Quản lý Spa tiếp nhận và kiểm duyệt.'
            ];
        } catch (\PDOException $e) {
            // Xử lý xung đột unique key uk_review_user_order_item
            if ($e->getCode() == 23000 || str_contains($e->getMessage(), 'Duplicate')) {
                return [
                    'success' => false,
                    'error'   => 'Bạn đã gửi đánh giá cho sản phẩm này rồi.',
                    'code'    => 'DUPLICATE_REVIEW'
                ];
            }
            error_log("[Review Error] " . $e->getMessage());
            return ['success' => false, 'error' => 'Không thể lưu đánh giá lúc này. Vui lòng thử lại sau.', 'code' => 'DB_ERROR'];
        }
    }

    /**
     * Gửi đánh giá Dịch vụ Spa
     */
    public function submitServiceReview(int $userId, array $data): array
    {
        $serviceId     = (int) ($data['service_id'] ?? 0);
        $appointmentId = (int) ($data['appointment_id'] ?? 0);
        $rating        = (int) ($data['rating'] ?? 0);
        $comment       = trim((string) ($data['comment'] ?? ''));

        // 1. Validate đầu vào
        $val = $this->validateReviewData($rating, $comment);
        if (!$val['valid']) {
            return ['success' => false, 'error' => $val['error'], 'code' => 'VALIDATION_FAILED'];
        }

        // 2. Kiểm tra điều kiện giao dịch và chống trùng
        $check = $this->canReviewService($userId, $appointmentId, $serviceId);
        if (!$check['allowed']) {
            return ['success' => false, 'error' => $check['error'], 'code' => $check['code']];
        }

        // 3. Tạo bản ghi review mới (status = 'pending')
        try {
            $cleanComment = strip_tags($comment);
            $reviewId = $this->reviewModel->create([
                'user_id'         => $userId,
                'reviewable_type' => 'service',
                'product_id'      => null,
                'service_id'      => $serviceId,
                'order_item_id'   => null,
                'appointment_id'  => $appointmentId,
                'rating'          => $rating,
                'comment'         => $cleanComment,
                'status'          => 'pending'
            ]);

            return [
                'success'   => true,
                'review_id' => $reviewId,
                'message'   => 'Cảm ơn Quý khách đã chia sẻ cảm nhận! Đánh giá trải nghiệm dịch vụ của bạn đã được gửi tới Ban Quản lý Spa.'
            ];
        } catch (\PDOException $e) {
            if ($e->getCode() == 23000 || str_contains($e->getMessage(), 'Duplicate')) {
                return [
                    'success' => false,
                    'error'   => 'Bạn đã gửi đánh giá cho buổi trị liệu này rồi.',
                    'code'    => 'DUPLICATE_REVIEW'
                ];
            }
            error_log("[Review Error] " . $e->getMessage());
            return ['success' => false, 'error' => 'Không thể lưu đánh giá lúc này. Vui lòng thử lại sau.', 'code' => 'DB_ERROR'];
        }
    }

    /**
     * Khách hàng cập nhật lại đánh giá cũ của mình
     */
    public function updateReview(int $userId, int $reviewId, array $data): array
    {
        $review = $this->reviewModel->findById($reviewId);
        if (!$review) {
            return ['success' => false, 'error' => 'Không tìm thấy thông tin đánh giá.', 'code' => 'NOT_FOUND'];
        }

        // Chống IDOR: Chỉ chủ sở hữu đánh giá mới được sửa
        if ((int) $review['user_id'] !== $userId) {
            return ['success' => false, 'error' => 'Bạn không có quyền chỉnh sửa đánh giá này.', 'code' => 'FORBIDDEN'];
        }

        $rating  = (int) ($data['rating'] ?? $review['rating']);
        $comment = trim((string) ($data['comment'] ?? $review['comment']));

        $val = $this->validateReviewData($rating, $comment);
        if (!$val['valid']) {
            return ['success' => false, 'error' => $val['error'], 'code' => 'VALIDATION_FAILED'];
        }

        $cleanComment = strip_tags($comment);
        // Sau khi chỉnh sửa, đánh giá quay về trạng thái 'pending' để Admin kiểm duyệt lại
        $this->reviewModel->update($reviewId, [
            'rating'  => $rating,
            'comment' => $cleanComment,
            'status'  => 'pending'
        ]);

        // Cập nhật lại số sao trung bình trên trang công khai (vì review vừa chuyển sang pending)
        $this->recalculateTargetRating($review['reviewable_type'], $review['product_id'] ?? $review['service_id']);

        return [
            'success' => true,
            'message' => 'Cập nhật đánh giá thành công. Đánh giá của bạn sẽ hiển thị lại sau khi Ban Quản lý kiểm duyệt.'
        ];
    }

    /**
     * Khách hàng xóa đánh giá của chính mình
     */
    public function deleteReview(int $userId, int $reviewId): array
    {
        $review = $this->reviewModel->findById($reviewId);
        if (!$review) {
            return ['success' => false, 'error' => 'Không tìm thấy đánh giá cần xóa.', 'code' => 'NOT_FOUND'];
        }

        // Chống IDOR
        if ((int) $review['user_id'] !== $userId) {
            return ['success' => false, 'error' => 'Bạn không có quyền xóa đánh giá của khách hàng khác.', 'code' => 'FORBIDDEN'];
        }

        $this->reviewModel->delete($reviewId);
        $this->recalculateTargetRating($review['reviewable_type'], $review['product_id'] ?? $review['service_id']);

        return [
            'success' => true,
            'message' => 'Đã xóa đánh giá thành công.'
        ];
    }

    /**
     * Admin duyệt đánh giá (Approve)
     */
    public function approveReview(int $adminId, int $reviewId, ?string $adminReply = null): array
    {
        $review = $this->reviewModel->findById($reviewId);
        if (!$review) {
            return ['success' => false, 'error' => 'Không tìm thấy đánh giá.', 'code' => 'NOT_FOUND'];
        }

        $updateData = [
            'status'           => 'approved',
            'rejection_reason' => null
        ];

        if ($adminReply !== null && trim($adminReply) !== '') {
            $updateData['admin_reply'] = trim(strip_tags($adminReply));
            $updateData['replied_at']  = date('Y-m-d H:i:s');
        }

        $this->reviewModel->update($reviewId, $updateData);

        // Tính toán lại số sao và số lượt đánh giá công khai
        $targetId = $review['reviewable_type'] === 'product' ? $review['product_id'] : $review['service_id'];
        $this->recalculateTargetRating($review['reviewable_type'], $targetId);

        // Ghi Audit Trail
        $this->activityLog->log(
            $adminId,
            'approve',
            'reviews',
            $reviewId,
            "Admin duyệt đánh giá #{$reviewId} ({$review['reviewable_type']})",
            ['status' => $review['status']],
            ['status' => 'approved']
        );

        return [
            'success' => true,
            'message' => 'Đã duyệt đánh giá thành công và cập nhật điểm số công khai.'
        ];
    }

    /**
     * Admin từ chối đánh giá (Reject)
     */
    public function rejectReview(int $adminId, int $reviewId, string $reason): array
    {
        $review = $this->reviewModel->findById($reviewId);
        if (!$review) {
            return ['success' => false, 'error' => 'Không tìm thấy đánh giá.', 'code' => 'NOT_FOUND'];
        }

        $cleanReason = trim(strip_tags($reason));
        if ($cleanReason === '') {
            return ['success' => false, 'error' => 'Vui lòng nhập lý do từ chối đánh giá.', 'code' => 'REASON_REQUIRED'];
        }

        $this->reviewModel->update($reviewId, [
            'status'           => 'rejected',
            'rejection_reason' => $cleanReason
        ]);

        $targetId = $review['reviewable_type'] === 'product' ? $review['product_id'] : $review['service_id'];
        $this->recalculateTargetRating($review['reviewable_type'], $targetId);

        $this->activityLog->log(
            $adminId,
            'reject',
            'reviews',
            $reviewId,
            "Admin từ chối đánh giá #{$reviewId}. Lý do: {$cleanReason}",
            ['status' => $review['status']],
            ['status' => 'rejected', 'reason' => $cleanReason]
        );

        return [
            'success' => true,
            'message' => 'Đã từ chối đánh giá thành công.'
        ];
    }

    /**
     * Admin ẩn đánh giá khỏi hiển thị công khai (Hide)
     */
    public function hideReview(int $adminId, int $reviewId): array
    {
        $review = $this->reviewModel->findById($reviewId);
        if (!$review) {
            return ['success' => false, 'error' => 'Không tìm thấy đánh giá.', 'code' => 'NOT_FOUND'];
        }

        $this->reviewModel->update($reviewId, [
            'status' => 'hidden'
        ]);

        $targetId = $review['reviewable_type'] === 'product' ? $review['product_id'] : $review['service_id'];
        $this->recalculateTargetRating($review['reviewable_type'], $targetId);

        $this->activityLog->log(
            $adminId,
            'hide',
            'reviews',
            $reviewId,
            "Admin ẩn đánh giá #{$reviewId} khỏi trang công khai",
            ['status' => $review['status']],
            ['status' => 'hidden']
        );

        return [
            'success' => true,
            'message' => 'Đã ẩn đánh giá khỏi giao diện người dùng.'
        ];
    }

    /**
     * Admin phản hồi đánh giá
     */
    public function replyReview(int $adminId, int $reviewId, string $reply): array
    {
        $review = $this->reviewModel->findById($reviewId);
        if (!$review) {
            return ['success' => false, 'error' => 'Không tìm thấy đánh giá.', 'code' => 'NOT_FOUND'];
        }

        $cleanReply = trim(strip_tags($reply));
        if ($cleanReply === '') {
            return ['success' => false, 'error' => 'Nội dung phản hồi không được để trống.', 'code' => 'REPLY_EMPTY'];
        }

        $this->reviewModel->update($reviewId, [
            'admin_reply' => $cleanReply,
            'replied_at'  => date('Y-m-d H:i:s')
        ]);

        $this->activityLog->log(
            $adminId,
            'reply',
            'reviews',
            $reviewId,
            "Admin gửi phản hồi cho đánh giá #{$reviewId}",
            ['admin_reply' => $review['admin_reply']],
            ['admin_reply' => $cleanReply]
        );

        return [
            'success' => true,
            'message' => 'Đã gửi phản hồi thành công.'
        ];
    }

    /**
     * Tính toán và đồng bộ lại rating và review_count trong CSDL
     */
    public function recalculateTargetRating(string $type, ?int $targetId): void
    {
        if (!$targetId || $targetId <= 0) {
            return;
        }

        if ($type === 'product') {
            $this->reviewModel->updateProductRatingStats($targetId);
        } elseif ($type === 'service') {
            $this->reviewModel->updateServiceRatingStats($targetId);
        }
    }

    /**
     * Kiểm tra tính hợp lệ của dữ liệu đánh giá
     */
    protected function validateReviewData(int $rating, string $comment): array
    {
        if ($rating < 1 || $rating > 5) {
            return [
                'valid' => false,
                'error' => 'Điểm xếp hạng sao phải nằm trong khoảng từ 1 đến 5 sao.'
            ];
        }

        if (mb_strlen($comment) === 0) {
            return [
                'valid' => false,
                'error' => 'Vui lòng nhập nội dung nhận xét của bạn.'
            ];
        }

        if (mb_strlen($comment) < 5) {
            return [
                'valid' => false,
                'error' => 'Nội dung đánh giá phải có độ dài tối thiểu từ 5 ký tự.'
            ];
        }

        if (mb_strlen($comment) > 1000) {
            return [
                'valid' => false,
                'error' => 'Nội dung nhận xét không được vượt quá 1000 ký tự.'
            ];
        }

        return ['valid' => true];
    }

    public function getReviewModel(): Review
    {
        return $this->reviewModel;
    }
}
