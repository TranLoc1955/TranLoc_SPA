<?php

namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Models\Order;
use App\Services\PaymentService;

/**
 * Controller PaymentController (Customer) - Quản lý trang thanh toán & thông báo chuyển khoản khách hàng
 */
class PaymentController extends Controller
{
    protected PaymentService $paymentService;
    protected Order $orderModel;

    public function __construct()
    {
        parent::__construct();
        $this->paymentService = new PaymentService();
        $this->orderModel = new Order();
    }

    /**
     * Trang hiển thị thông tin & hướng dẫn thanh toán chi tiết cho một đơn hàng
     * Tuyến đường: [GET] /account/orders/{id}/payment
     */
    public function show(int $orderId): void
    {
        if (!is_logged_in()) {
            session_set('intended_url', 'account/orders/' . $orderId . '/payment');
            flash_set('error', 'Vui lòng đăng nhập để xem thông tin thanh toán của đơn hàng.');
            redirect('login');
            return;
        }

        $userId = (int) session_get('user_id');
        $order = $this->orderModel->findById($orderId);

        if (!$order) {
            $this->renderError(404, 'Đơn hàng không tồn tại.');
            return;
        }

        // Bảo mật IDOR: Chỉ khách hàng sở hữu đơn hàng mới được phép xem
        if ((int)$order['user_id'] !== $userId) {
            $this->renderError(403, 'Bạn không có quyền truy cập thông tin thanh toán của đơn hàng này.');
            return;
        }

        $payment = $this->paymentService->getPaymentByOrderId($orderId);
        $bankConfig = $this->paymentService->getBankTransferConfig();
        $codConfig = $this->paymentService->getCodConfig();
        $transferSyntax = $this->paymentService->generateTransferSyntax($order['order_code']);
        $vietQrUrl = $this->paymentService->generateVietQrUrl($order['order_code'], (float)$order['total_price']);

        $this->render('customer/payments/show', [
            'order'          => $order,
            'payment'        => $payment,
            'bankConfig'     => $bankConfig,
            'codConfig'      => $codConfig,
            'transferSyntax' => $transferSyntax,
            'vietQrUrl'      => $vietQrUrl,
            'pageTitle'      => "Thanh Toán Đơn Hàng #{$order['order_code']} — " . config('app.name', 'TranLoc SPA')
        ], 'customer');
    }

    /**
     * Khách hàng gửi thông báo đã chuyển khoản kèm mã giao dịch / ảnh ủy nhiệm chi
     * Tuyến đường: [POST] /account/orders/{id}/payment/notify
     */
    public function notify(int $orderId): void
    {
        if (!is_logged_in()) {
            flash_set('error', 'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.');
            redirect('login');
            return;
        }

        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            flash_set('error', 'Yêu cầu không hợp lệ hoặc đã hết hạn bảo mật (CSRF). Vui lòng thử lại.');
            redirect('account/orders/' . $orderId . '/payment');
            return;
        }

        $userId = (int) session_get('user_id');
        $file = $_FILES['proof_image'] ?? null;

        $result = $this->paymentService->customerNotifyTransfer($orderId, $userId, $_POST, $file);

        if ($result['success']) {
            flash_set('success', $result['message']);
        } else {
            flash_set('error', $result['message']);
        }

        redirect('account/orders/' . $orderId . '/payment');
    }
}
