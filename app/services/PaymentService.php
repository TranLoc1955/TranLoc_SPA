<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Payment;
use App\Models\Order;
use App\Services\NotificationService;
use Throwable;

/**
 * Service PaymentService - Xử lý toàn bộ logic nghiệp vụ thanh toán (COD & Chuyển khoản)
 * Đảm bảo tính toàn vẹn dữ liệu, chống Race Condition qua Database Transaction & Pessimistic Locking
 */
class PaymentService
{
    protected Payment $paymentModel;
    protected Order $orderModel;

    public function __construct()
    {
        $this->paymentModel = new Payment();
        $this->orderModel = new Order();
    }

    /**
     * Lấy cấu hình thanh toán chuyển khoản tập trung từ config/payment.php
     */
    public function getBankTransferConfig(): array
    {
        return config('payment.bank_transfer', [
            'bank_name'       => 'VietComBank',
            'bank_code'       => 'VCB',
            'branch'          => 'Đà Nẵng',
            'account_number'  => '1036646124',
            'account_holder'  => 'TRAN VAN LOC',
            'transfer_prefix' => 'Tran Loc SPA',
            'is_demo'         => false,
            'instructions'    => 'Quý khách vui lòng chuyển khoản đúng số tiền và nội dung ghi chú để hệ thống tự động đối soát.'
        ]);
    }

    /**
     * Lấy cấu hình thanh toán COD
     */
    public function getCodConfig(): array
    {
        return config('payment.cod', [
            'enabled'      => true,
            'title'        => 'Thanh toán tiền mặt khi nhận hàng (COD)',
            'description'  => 'Quý khách thanh toán trực tiếp số tiền tương ứng cho nhân viên giao hàng khi nhận sản phẩm.',
            'instructions' => 'Vui lòng chuẩn bị sẵn tiền mặt khi nhận hàng.'
        ]);
    }

    /**
     * Sinh cú pháp chuyển khoản chuẩn liên kết với đơn hàng
     * Ví dụ: Tran Loc SPA ORD-20261109-ABCDE
     */
    public function generateTransferSyntax(string $orderCode): string
    {
        $prefix = config('payment.bank_transfer.transfer_prefix', 'Tran Loc SPA');
        return trim($prefix . ' ' . $orderCode);
    }

    /**
     * Tạo đường dẫn ảnh mã VietQR chuẩn theo định dạng VietQR / Napas 247
     */
    public function generateVietQrUrl(string $orderCode, float $amount): string
    {
        $bankCfg = $this->getBankTransferConfig();
        $bankCode = $bankCfg['bank_code'] ?? 'VCB';
        $accNum = $bankCfg['account_number'] ?? '1036646124';
        $accName = $bankCfg['account_holder'] ?? 'TRAN VAN LOC';
        $syntax = $this->generateTransferSyntax($orderCode);

        // Sử dụng chuẩn định dạng VietQR QuickLink (ảnh tĩnh render tức thì)
        return "https://img.vietqr.io/image/{$bankCode}-{$accNum}-compact2.png?amount=" 
               . (int)$amount 
               . "&addInfo=" . urlencode($syntax) 
               . "&accountName=" . urlencode($accName);
    }

    /**
     * Lấy thông tin chi tiết giao dịch thanh toán kèm đơn hàng
     */
    public function getPaymentDetails(int $id): ?array
    {
        return $this->paymentModel->findById($id);
    }

    /**
     * Lấy thông tin giao dịch theo Order ID
     */
    public function getPaymentByOrderId(int $orderId): ?array
    {
        return $this->paymentModel->findByOrderId($orderId);
    }

    /**
     * Lấy danh sách giao dịch cho Admin kèm phân trang
     */
    public function getAdminPaymentList(int $page = 1, int $perPage = 10, array $filters = []): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));

        $payments = $this->paymentModel->getPaginatedForAdmin($page, $perPage, $filters);
        $total = $this->paymentModel->getTotalCountForAdmin($filters);
        $totalPages = (int) ceil($total / $perPage);

        return [
            'payments'    => $payments,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => max(1, $totalPages)
        ];
    }

    /**
     * Khách hàng gửi thông báo đã chuyển khoản (Cập nhật mã tham chiếu/ảnh biên nhận)
     * Trạng thái thanh toán KHÔNG được tự động chuyển sang 'completed' mà giữ nguyên 'pending'
     */
    public function customerNotifyTransfer(int $orderId, int $userId, array $data, ?array $file = null): array
    {
        $order = $this->orderModel->findById($orderId);
        if (!$order) {
            return ['success' => false, 'message' => 'Đơn hàng không tồn tại.'];
        }

        // Kiểm tra phân quyền sở hữu IDOR
        if ((int)$order['user_id'] !== $userId) {
            return ['success' => false, 'message' => 'Bạn không có quyền thao tác trên đơn hàng này.'];
        }

        if ($order['payment_method'] !== 'bank_transfer') {
            return ['success' => false, 'message' => 'Đơn hàng này không áp dụng hình thức chuyển khoản ngân hàng.'];
        }

        $payment = $this->paymentModel->findByOrderId($orderId);
        if (!$payment) {
            return ['success' => false, 'message' => 'Không tìm thấy bản ghi giao dịch thanh toán của đơn hàng.'];
        }

        if ($payment['payment_status'] === 'completed') {
            return ['success' => false, 'message' => 'Đơn hàng này đã được xác nhận thanh toán thành công trước đó.'];
        }

        if ($order['status'] === 'cancelled') {
            return ['success' => false, 'message' => 'Đơn hàng đã bị hủy, không thể gửi thông báo chuyển khoản.'];
        }

        $bankReference = trim($data['bank_reference'] ?? '');
        if (empty($bankReference)) {
            return [
                'success' => false,
                'message' => 'Vui lòng nhập mã tham chiếu giao dịch hoặc số tài khoản chuyển tiền để Spa đối soát.'
            ];
        }

        $proofImagePath = null;
        if (!empty($file) && isset($file['error']) && $file['error'] === UPLOAD_ERR_OK) {
            $uploader = new FileUploader('payments', 5);
            $uploadRes = $uploader->upload($file);
            if (!$uploadRes['success']) {
                return ['success' => false, 'message' => $uploadRes['message']];
            }
            $proofImagePath = $uploadRes['path'];
        }

        $customerNote = trim($data['customer_notes'] ?? '');
        $ok = $this->paymentModel->updateCustomerNotification(
            (int)$payment['id'],
            $bankReference,
            $proofImagePath,
            $customerNote
        );

        if ($ok) {
            return [
                'success' => true,
                'message' => 'Đã gửi thông tin đối soát chuyển khoản thành công! Bộ phận kế toán ' . config('app.name', 'TranLoc SPA') . ' sẽ kiểm tra sao kê và xác nhận đơn hàng trong vòng 15-30 phút.'
            ];
        }

        return ['success' => false, 'message' => 'Không thể lưu thông tin thông báo chuyển khoản. Vui lòng thử lại.'];
    }

    /**
     * Admin xác nhận thanh toán (Chuyển khoản hoặc Thu tiền COD)
     * Sử dụng Transaction & Pessimistic Locking ngăn chặn Race Condition
     */
    public function confirmPayment(int $paymentId, int $adminId, array $data = []): array
    {
        $db = Database::getInstance();
        $db->beginTransaction();

        try {
            // Khóa dòng giao dịch thanh toán
            $lockPaymentStmt = $db->prepare("SELECT * FROM payments WHERE id = :id FOR UPDATE");
            $lockPaymentStmt->execute(['id' => $paymentId]);
            $payment = $lockPaymentStmt->fetch();

            if (!$payment) {
                $db->rollBack();
                return ['success' => false, 'message' => 'Giao dịch thanh toán không tồn tại.'];
            }

            // Kiểm tra trạng thái thanh toán hiện tại
            if ($payment['payment_status'] === 'completed') {
                $db->rollBack();
                return ['success' => false, 'message' => 'Giao dịch này đã được xác nhận thanh toán trước đó.'];
            }

            if ($payment['payment_status'] !== 'pending') {
                $db->rollBack();
                return ['success' => false, 'message' => 'Chỉ có thể xác nhận giao dịch đang ở trạng thái Chờ thanh toán (Pending).'];
            }

            // Khóa dòng đơn hàng liên quan
            $lockOrderStmt = $db->prepare("SELECT * FROM orders WHERE id = :id FOR UPDATE");
            $lockOrderStmt->execute(['id' => (int)$payment['order_id']]);
            $order = $lockOrderStmt->fetch();

            if (!$order) {
                $db->rollBack();
                return ['success' => false, 'message' => 'Không tìm thấy đơn hàng liên kết với giao dịch này.'];
            }

            if ($order['status'] === 'cancelled') {
                $db->rollBack();
                return ['success' => false, 'message' => 'Không thể xác nhận thanh toán cho đơn hàng đã bị hủy.'];
            }

            // Kiểm tra số tiền xác nhận nếu Admin có nhập
            if (isset($data['confirm_amount']) && is_numeric($data['confirm_amount'])) {
                $enteredAmount = (float) $data['confirm_amount'];
                if (abs($enteredAmount - (float)$payment['amount']) > 0.01) {
                    $db->rollBack();
                    return [
                        'success' => false,
                        'message' => "Số tiền xác nhận (" . format_vnd($enteredAmount) . ") không khớp với số tiền đơn hàng (" . format_vnd($payment['amount']) . ")."
                    ];
                }
            }

            $adminNote = trim($data['admin_note'] ?? '');
            $appendNote = "\n[" . date('d/m/Y H:i') . "] Admin #" . $adminId . " xác nhận thanh toán" . ($adminNote ? ": " . $adminNote : ".");

            // 1. Cập nhật bảng payments
            $updatePaymentStmt = $db->prepare("UPDATE payments 
                SET payment_status = 'completed',
                    confirmed_by = :confirmed_by,
                    confirmed_at = NOW(),
                    notes = CONCAT(COALESCE(notes, ''), :append_note),
                    updated_at = NOW()
                WHERE id = :id");

            $updatePaymentStmt->execute([
                'confirmed_by' => $adminId,
                'append_note'  => $appendNote,
                'id'           => $paymentId
            ]);

            // 2. Cập nhật bảng orders
            // Nếu phương thức là Chuyển khoản và đơn đang pending -> tự động xác nhận đơn hàng (confirmed)
            // Nếu phương thức là COD và đơn đã delivered -> giữ nguyên delivered, cập nhật payment_status = 'paid'
            $newOrderStatus = $order['status'];
            if ($payment['payment_method'] === 'bank_transfer' && $order['status'] === 'pending') {
                $newOrderStatus = 'confirmed';
            }

            $updateOrderStmt = $db->prepare("UPDATE orders 
                SET payment_status = 'paid',
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id");

            $updateOrderStmt->execute([
                'status' => $newOrderStatus,
                'id'     => (int)$order['id']
            ]);

            $db->commit();

            if (!empty($order['user_id'])) {
                $notifService = new NotificationService();
                $notifService->notifyPaymentEvent((int)$order['user_id'], $paymentId, $order['order_code'], 'paid');
                if ($newOrderStatus === 'confirmed' && $order['status'] === 'pending') {
                    $notifService->notifyOrderEvent((int)$order['user_id'], (int)$order['id'], $order['order_code'], 'confirmed');
                }
            }

            return [
                'success' => true,
                'message' => "Đã xác nhận thanh toán thành công cho đơn hàng [{$order['order_code']}]. Số tiền: " . format_vnd($payment['amount']) . "."
            ];

        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            return [
                'success' => false,
                'message' => 'Lỗi hệ thống khi xác nhận thanh toán: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Admin hủy giao dịch thanh toán hoặc ghi nhận hoàn tiền
     */
    public function cancelOrRefundPayment(int $paymentId, int $adminId, string $targetStatus, string $reason): array
    {
        if (!in_array($targetStatus, ['failed', 'refunded'], true)) {
            return ['success' => false, 'message' => 'Trạng thái chuyển đổi không hợp lệ (Chỉ chấp nhận Thất bại hoặc Hoàn tiền).'];
        }

        $reason = trim($reason);
        if (empty($reason)) {
            return ['success' => false, 'message' => 'Vui lòng nhập lý do hủy/hoàn tiền giao dịch.'];
        }

        $db = Database::getInstance();
        $db->beginTransaction();

        try {
            $lockPaymentStmt = $db->prepare("SELECT * FROM payments WHERE id = :id FOR UPDATE");
            $lockPaymentStmt->execute(['id' => $paymentId]);
            $payment = $lockPaymentStmt->fetch();

            if (!$payment) {
                $db->rollBack();
                return ['success' => false, 'message' => 'Giao dịch thanh toán không tồn tại.'];
            }

            if ($targetStatus === 'refunded' && $payment['payment_status'] !== 'completed') {
                $db->rollBack();
                return ['success' => false, 'message' => 'Chỉ có thể hoàn tiền cho giao dịch đã thanh toán thành công (Completed).'];
            }

            if ($targetStatus === 'failed' && $payment['payment_status'] !== 'pending') {
                $db->rollBack();
                return ['success' => false, 'message' => 'Chỉ có thể đánh dấu Thất bại cho giao dịch đang Chờ thanh toán (Pending).'];
            }

            $appendNote = "\n[" . date('d/m/Y H:i') . "] Admin #" . $adminId . " " . ($targetStatus === 'refunded' ? 'hoàn tiền' : 'hủy giao dịch') . ": " . $reason;

            // 1. Cập nhật payments
            $updatePaymentStmt = $db->prepare("UPDATE payments 
                SET payment_status = :status,
                    notes = CONCAT(COALESCE(notes, ''), :append_note),
                    updated_at = NOW()
                WHERE id = :id");

            $updatePaymentStmt->execute([
                'status'      => $targetStatus,
                'append_note' => $appendNote,
                'id'          => $paymentId
            ]);

            // 2. Cập nhật orders
            $orderPaymentStatus = ($targetStatus === 'refunded') ? 'refunded' : 'unpaid';
            $updateOrderStmt = $db->prepare("UPDATE orders 
                SET payment_status = :payment_status,
                    updated_at = NOW()
                WHERE id = :id");

            $updateOrderStmt->execute([
                'payment_status' => $orderPaymentStatus,
                'id'             => (int)$payment['order_id']
            ]);

            $db->commit();

            $order = $this->orderModel->findById((int)$payment['order_id']);
            if ($order && !empty($order['user_id'])) {
                $notifService = new NotificationService();
                $notifService->notifyPaymentEvent((int)$order['user_id'], $paymentId, $order['order_code'], 'failed');
            }

            return [
                'success' => true,
                'message' => "Đã chuyển trạng thái giao dịch sang [" . strtoupper($targetStatus) . "] thành công."
            ];

        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            return [
                'success' => false,
                'message' => 'Lỗi khi cập nhật giao dịch: ' . $e->getMessage()
            ];
        }
    }
}
